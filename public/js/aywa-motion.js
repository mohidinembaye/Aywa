/**
 * AYWA — Moteur de mouvement (GSAP 3 + ScrollTrigger + Lenis, via CDN)
 * ---------------------------------------------------------------------------
 * Aucun plugin payant : les titres sont découpés en .line-mask/.line dans le
 * markup, les tracés SVG s'animent par stroke-dashoffset calculé en JS.
 * N'anime que transform/opacity. Tout est neutralisé si l'utilisateur demande
 * un mouvement réduit ou si sa connexion est économe.
 *
 * Attributs reconnus :
 *   [data-reveal]            révélation au scroll ("up" | "fade" | "left" | "right" | "scale")
 *   [data-reveal-group]      parent qui séquence ses enfants [data-reveal]
 *   [data-split]             titre à .line-mask/.line, révélé mot à mot au chargement
 *   [data-count]             compteur roll-up (valeur cible dans data-count)
 *   [data-kenburns]          plan large qui respire (héro)
 *   [data-parallax]          décalage vertical (vitesse dans data-parallax, ex -0.04)
 *   [data-video-scrub]       vidéo dont la timecode suit le scroll
 *   [data-hscroll]           piste épinglée défilant horizontalement
 *   [data-magnetic]          bouton attiré par le curseur
 *   [data-spotlight]         halo qui suit le curseur (pose --mx/--my)
 *   [data-beats]             synchronisation copie/vidéo en 3 temps
 *   [data-gauge]             jauge radiale (data-gauge="0..100")
 *   [data-marquee]             duplication pour boucle sans raccord
 *   [data-media-gate]        vidéo/media coupée hors écran
 */
(function () {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const saveData = navigator.connection && navigator.connection.saveData === true;
  const slowNetwork = saveData || /(^|\s)(2g|slow-2g)(\s|$)/.test((navigator.connection || {}).effectiveType || '');

  const hasGsap = typeof window.gsap !== 'undefined';
  const hasST = hasGsap && typeof window.ScrollTrigger !== 'undefined';

  if (hasST) {
    gsap.registerPlugin(ScrollTrigger);
  }

  /* ------------------------------------------------- Défilement fluide Lenis */
  let lenis = null;
  if (typeof window.Lenis !== 'undefined' && !reduceMotion) {
    lenis = new window.Lenis({ duration: 1.05, smoothWheel: true, wheelMultiplier: 0.95, touchMultiplier: 1.6 });
    if (hasST) {
      lenis.on('scroll', ScrollTrigger.update);
      gsap.ticker.add((time) => lenis.raf(time * 1000));
      gsap.ticker.lagSmoothing(0);
    } else {
      const raf = (time) => {
        lenis.raf(time * 1000);
        requestAnimationFrame(raf);
      };
      requestAnimationFrame(raf);
    }
  }

  const scrollToTarget = (selector) => {
    const el = typeof selector === 'string' ? document.querySelector(selector) : selector;
    if (!el) {
      return;
    }
    if (lenis) {
      lenis.scrollTo(el, { offset: -80, duration: 1.2 });
    } else {
      el.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
    }
  };

  document.addEventListener('click', (event) => {
    const link = event.target.closest('[data-scroll-to]');
    if (!link) {
      return;
    }
    event.preventDefault();
    scrollToTarget(link.dataset.scrollTo);
  });

  /* ------------------------------------------------- Repli sans mouvement */
  if (!hasGsap || reduceMotion) {
    // Les blocs cachés par [data-reveal] doivent apparaître quand même.
    document.querySelectorAll('[data-reveal]').forEach((el) => el.classList.add('is-in'));
    document.querySelectorAll('[data-count]').forEach((el) => {
      el.textContent = new Intl.NumberFormat('fr-FR').format(Number(el.dataset.count) || 0);
    });
    if (reduceMotion) {
      document.querySelectorAll('video[data-src-fallback]').forEach((v) => v.removeAttribute('src'));
    }
    return;
  }

  /* -------------------------------------------------- Révélations au scroll */
  const revealGroups = document.querySelectorAll('[data-reveal-group]');
  revealGroups.forEach((group) => {
    const children = group.querySelectorAll('[data-reveal]');
    if (!children.length) {
      return;
    }
    gsap.set(children, { opacity: 0, y: 24 });
    group.classList.add('has-group');
    ScrollTrigger.create({
      trigger: group,
      start: 'top 84%',
      once: true,
      onEnter: () => {
        gsap.to(children, {
          opacity: 1,
          y: 0,
          duration: 0.62,
          ease: 'expo.out',
          stagger: 0.075,
          onComplete: () => children.forEach((c) => c.classList.add('is-in')),
        });
      },
    });
  });

  document.querySelectorAll('[data-reveal]').forEach((el) => {
    if (el.closest('[data-reveal-group]')) {
      return; // déjà séquencé par le parent
    }
    const kind = el.dataset.reveal || 'up';
    const from = { opacity: 0 };
    if (kind === 'up') {
      from.y = 24;
    } else if (kind === 'left') {
      from.x = -24;
    } else if (kind === 'right') {
      from.x = 24;
    } else if (kind === 'scale') {
      from.scale = 0.96;
    }
    gsap.set(el, from);
    ScrollTrigger.create({
      trigger: el,
      start: 'top 86%',
      once: true,
      onEnter: () => {
        gsap.to(el, {
          opacity: 1,
          x: 0,
          y: 0,
          scale: 1,
          duration: 0.8,
          ease: 'expo.out',
          onComplete: () => el.classList.add('is-in'),
        });
      },
    });
  });

  /* ------------------------------------------- Titre révélé ligne par ligne */
  document.querySelectorAll('[data-split]').forEach((title) => {
    const lines = title.querySelectorAll('.line');
    if (!lines.length) {
      return;
    }
    gsap.set(lines, { yPercent: 110, opacity: 0 });
    gsap.to(lines, {
      yPercent: 0,
      opacity: 1,
      duration: 0.62,
      ease: 'expo.out',
      stagger: 0.055,
      delay: 0.18,
    });
  });

  /* ------------------------------------------------------ Compteurs roll-up */
  document.querySelectorAll('[data-count]').forEach((el) => {
    const target = Number(el.dataset.count);
    if (!Number.isFinite(target)) {
      return;
    }
    const decimals = Number(el.dataset.countDecimals || 0);
    const suffix = el.dataset.countSuffix || '';
    const state = { value: 0 };
    const fmt = (v) => new Intl.NumberFormat('fr-FR', { minimumFractionDigits: decimals, maximumFractionDigits: decimals }).format(v) + suffix;
    el.textContent = fmt(0);
    ScrollTrigger.create({
      trigger: el,
      start: 'top 90%',
      once: true,
      onEnter: () => {
        gsap.to(state, {
          value: target,
          duration: 1.2,
          ease: 'power2.out',
          onUpdate: () => {
            el.textContent = fmt(state.value);
          },
        });
      },
    });
  });

  /* ------------------------------------------------------ Ken Burns du héro */
  document.querySelectorAll('[data-kenburns]').forEach((el) => {
    gsap.fromTo(el, { scale: 1.06 }, { scale: 1, duration: 18, ease: 'sine.inOut', yoyo: true, repeat: -1 });
  });

  /* --------------------------------------------------------- Parallaxes 3D */
  document.querySelectorAll('[data-parallax]').forEach((el) => {
    const speed = Number(el.dataset.parallax) || 0.06;
    gsap.to(el, {
      yPercent: speed * 100,
      ease: 'none',
      scrollTrigger: { trigger: el.closest('[data-parallax-scope]') || el, start: 'top bottom', end: 'bottom top', scrub: 1 },
    });
  });

  /* ------------------------------------------- Vidéo pilotée par le scroll */
  document.querySelectorAll('[data-video-scrub]').forEach((el) => {
    const video = el.matches('video') ? el : el.querySelector('video');
    if (!video || slowNetwork) {
      return;
    }
    const section = el.closest('section') || el;
    video.muted = true;
    video.autoplay = false;
    video.dataset.scrubbed = '1';
    video.pause();

    const apply = (progress) => {
      const duration = Number.isFinite(video.duration) ? video.duration : 0;
      if (!duration) {
        return;
      }
      video.currentTime = Math.min(duration - 0.05, Math.max(0, progress * duration));
    };

    video.addEventListener('loadedmetadata', () => {
      ScrollTrigger.create({
        trigger: section,
        start: 'top bottom',
        end: 'bottom top',
        scrub: 0.6,
        onUpdate: (self) => apply(self.progress),
      });
      apply(0);
    }, { once: true });

    // Repli image si la vidéo ne peut pas être décodée.
    video.addEventListener('error', () => el.classList.add('media-failed'), { once: true });
  });

  /* ------------------------------------------- Piste épinglée horizontale */
  document.querySelectorAll('[data-hscroll]').forEach((el) => {
    const track = el.querySelector('[data-hscroll-track]') || el.firstElementChild;
    if (!track) {
      return;
    }
    const distance = () => Math.max(0, track.scrollWidth - window.innerWidth + 48);
    gsap.to(track, {
      x: () => -distance(),
      ease: 'none',
      scrollTrigger: {
        trigger: el,
        start: 'top top',
        end: () => '+=' + distance(),
        pin: true,
        scrub: 0.8,
        invalidateOnRefresh: true,
        anticipatePin: 1,
      },
    });
  });

  /* ------------------------------------------------- Boutons magnétiques */
  if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    document.querySelectorAll('[data-magnetic]').forEach((el) => {
      const strength = Number(el.dataset.magnetic) || 6;
      const xTo = gsap.quickTo(el, 'x', { duration: 0.5, ease: 'expo.out' });
      const yTo = gsap.quickTo(el, 'y', { duration: 0.5, ease: 'expo.out' });
      el.addEventListener('pointermove', (event) => {
        const box = el.getBoundingClientRect();
        xTo(((event.clientX - box.left) / box.width - 0.5) * strength * 2);
        yTo(((event.clientY - box.top) / box.height - 0.5) * strength * 2);
      });
      el.addEventListener('pointerleave', () => {
        xTo(0);
        yTo(0);
      });
    });

    /* ------------------------------------------------- Halo suivant le curseur */
    document.querySelectorAll('[data-spotlight]').forEach((el) => {
      el.addEventListener('pointermove', (event) => {
        const box = el.getBoundingClientRect();
        el.style.setProperty('--mx', ((event.clientX - box.left) / box.width) * 100 + '%');
        el.style.setProperty('--my', ((event.clientY - box.top) / box.height) * 100 + '%');
      });
    });
  }

  /* ---------------------------------- Trois temps synchronisés sur la vidéo */
  document.querySelectorAll('[data-beats]').forEach((block) => {
    const video = document.querySelector(block.dataset.beats) || block.querySelector('video');
    const beats = Array.from(block.querySelectorAll('[data-beat]'));
    const copies = document.querySelectorAll('[data-beat-copy]');
    if (!video || !beats.length) {
      return;
    }
    const thresholds = [0.3, 0.72];
    let index = -1;

    const paint = (next) => {
      if (next === index) {
        return;
      }
      index = next;
      beats.forEach((b, i) => b.classList.toggle('active', i === next));
      const active = document.querySelector(`[data-beat-copy="${next}"]`);
      copies.forEach((c) => {
        if (c === active) {
          c.hidden = false;
          gsap.fromTo(c, { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.55, ease: 'expo.out' });
        } else if (!c.hidden) {
          gsap.to(c, {
            opacity: 0,
            y: -10,
            duration: 0.22,
            ease: 'power2.in',
            onComplete: () => {
              c.hidden = true;
            },
          });
        }
      });
    };

    video.addEventListener('timeupdate', () => {
      const duration = video.duration || 14.3;
      const progress = video.currentTime / duration;
      paint(progress < thresholds[0] ? 0 : progress < thresholds[1] ? 1 : 2);
    });

    beats.forEach((b, i) => {
      b.addEventListener('click', () => {
        const times = [1, 5.5, 11];
        if (video.duration) {
          video.currentTime = times[i];
        }
        paint(i);
      });
    });

    paint(0);
  });

  /* ------------------------------------- Coupure des médias hors écran LCP */
  if ('IntersectionObserver' in window) {
    const gate = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          const video = entry.target.matches('video') ? entry.target : entry.target.querySelector('video');
          if (!video) {
            return;
          }
          if (entry.isIntersecting) {
            if (!video.dataset.scrubbed) {
              video.play().catch(() => {});
            }
          } else {
            video.pause();
          }
        });
      },
      { rootMargin: '120px' }
    );
    document.querySelectorAll('[data-media-gate]').forEach((el) => gate.observe(el));
    document.querySelectorAll('video').forEach((video) => {
      video.addEventListener('loadeddata', () => video.classList.add('is-live'), { once: true });
      if (video.readyState >= 2) {
        video.classList.add('is-live');
      }
      if (slowNetwork) {
        video.remove();
      }
    });
  }

  /* ------------------------------------------------------ Jauge radiale SVG */
  document.querySelectorAll('[data-gauge]').forEach((el) => {
    const bar = el.querySelector('.gauge-bar');
    const value = Math.max(0, Math.min(100, Number(el.dataset.gauge) || 0));
    if (!bar) {
      return;
    }
    const radius = Number(bar.r.baseVal.value) || 60;
    const circumference = 2 * Math.PI * radius;
    bar.style.strokeDasharray = String(circumference);
    bar.style.strokeDashoffset = String(circumference);
    ScrollTrigger.create({
      trigger: el,
      start: 'top 88%',
      once: true,
      onEnter: () => {
        gsap.to(bar, {
          strokeDashoffset: circumference * (1 - value / 100),
          duration: 0.9,
          ease: 'power2.out',
        });
      },
    });
  });

  /* ------------------------------------------------- Boucle sans raccord */
  document.querySelectorAll('[data-marquee]').forEach((el) => {
    const track = el.querySelector('.marquee-track');
    if (!track) {
      return;
    }
    track.innerHTML += track.innerHTML; // duplication pour défilement infini
  });

  /* ----------------------------------------------- Transition de vue entrante */
  const main = document.querySelector('main[data-view-enter]');
  if (main) {
    gsap.fromTo(main, { opacity: 0, y: 12 }, { opacity: 1, y: 0, duration: 0.34, ease: 'power2.out' });
  }

  /* ---------------------------------------------- Chronomètre de prise en charge */
  document.querySelectorAll('[data-timer]').forEach((el) => {
    const start = new Date(el.dataset.timer).getTime();
    if (!Number.isFinite(start)) {
      return;
    }
    const tick = () => {
      const seconds = Math.max(0, Math.floor((Date.now() - start) / 1000));
      const m = String(Math.floor(seconds / 60)).padStart(2, '0');
      const s = String(seconds % 60).padStart(2, '0');
      el.textContent = `${m}:${s}`;
    };
    tick();
    setInterval(tick, 1000);
  });

  window.addEventListener('load', () => ScrollTrigger && ScrollTrigger.refresh());
})();
