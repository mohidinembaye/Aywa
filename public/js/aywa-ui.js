/**
 * AYWA — Couche UI partagée (audio, voix, toasts, modale, tiroir, sidebar, langue)
 * Aucune dépendance npm. Les icônes viennent du sprite /icons.svg (zéro emoji).
 */

/* ------------------------------------------------------------------ Audio */
const AywaAudio = {
  ctx: null,
  muted: localStorage.getItem('aywa-muted') === '1',

  init() {
    if (!this.ctx && typeof AudioContext !== 'undefined') {
      try {
        this.ctx = new (window.AudioContext || window.webkitAudioContext)();
      } catch (e) {
        this.ctx = null;
      }
    }
  },

  /** Bascule le carillon et synchronise tous les boutons data-action="toggle-sound". */
  toggle() {
    this.muted = !this.muted;
    localStorage.setItem('aywa-muted', this.muted ? '1' : '0');
    document.querySelectorAll('[data-action="toggle-sound"]').forEach((btn) => {
      btn.classList.toggle('is-muted', this.muted);
      btn.setAttribute('aria-pressed', this.muted ? 'true' : 'false');
      const label = btn.querySelector('[data-sound-label]');
      if (label) {
        label.textContent = this.muted ? 'Notifications sonores coupées' : 'Notifications sonores actives';
      }
    });
    showToast('info', this.muted ? 'Sons coupés' : 'Sons activés', this.muted ? "Les carillons d'appel sont désactivés." : "Les carillons d'appel sont actifs.");
    if (!this.muted) {
      this.playTone(523.25, 0.1, 'sine');
    }
  },

  playTone(freq, duration = 0.2, type = 'sine', startTime = 0, gainVal = 0.15) {
    if (this.muted) {
      return;
    }
    try {
      this.init();
      if (!this.ctx) {
        return;
      }
      if (this.ctx.state === 'suspended') {
        this.ctx.resume();
      }
      const t = this.ctx.currentTime + startTime;
      const osc = this.ctx.createOscillator();
      const gain = this.ctx.createGain();
      osc.type = type;
      osc.frequency.setValueAtTime(freq, t);
      gain.gain.setValueAtTime(gainVal, t);
      gain.gain.exponentialRampToValueAtTime(0.0001, t + duration);
      osc.connect(gain);
      gain.connect(this.ctx.destination);
      osc.start(t);
      osc.stop(t + duration);
    } catch (e) {
      /* silencieux : l'audio n'est jamais bloquant */
    }
  },

  /** Carillon d'annonce en 3 notes (Do5 → Mi5 → Sol5). */
  playChime() {
    if (this.muted) {
      return;
    }
    this.playTone(523.25, 0.45, 'sine', 0, 0.16);
    this.playTone(659.25, 0.45, 'sine', 0.18, 0.16);
    this.playTone(783.99, 0.65, 'sine', 0.36, 0.18);
  },

  playSuccess() {
    if (this.muted) {
      return;
    }
    this.playTone(587.33, 0.2, 'sine', 0, 0.14);
    this.playTone(880.0, 0.35, 'sine', 0.14, 0.16);
  },

  playAlert() {
    if (this.muted) {
      return;
    }
    this.playTone(698.46, 0.25, 'triangle', 0, 0.18);
    this.playTone(880.0, 0.35, 'triangle', 0.2, 0.2);
  },

  playClick() {
    if (this.muted) {
      return;
    }
    this.playTone(900, 0.04, 'sine', 0, 0.06);
  },
};

/* ------------------------------------------------------------------- Voix */
const AywaVoice = {
  enabled: localStorage.getItem('aywa-voice') === '1',
  language: localStorage.getItem('aywa-lang') || 'fr',

  enable() {
    this.enabled = true;
    localStorage.setItem('aywa-voice', '1');
    AywaAudio.init();
    showToast('success', 'Voix activée', 'Les annonces seront lues à voix haute.');
  },

  disable() {
    this.enabled = false;
    localStorage.setItem('aywa-voice', '0');
  },

  setLanguage(code) {
    this.language = code;
    localStorage.setItem('aywa-lang', code);
  },

  speak(text) {
    if (!this.enabled || !('speechSynthesis' in window)) {
      return;
    }
    AywaAudio.playChime();
    setTimeout(() => {
      window.speechSynthesis.cancel();
      const utterance = new SpeechSynthesisUtterance(text);
      utterance.lang = this.language === 'wo' ? 'fr-FR' : 'fr-FR';
      utterance.rate = 0.95;
      utterance.pitch = 1.05;
      window.speechSynthesis.speak(utterance);
    }, 600);
  },
};

/* ----------------------------------------------------------------- Toasts */
const TOAST_ICONS = {
  success: 'check-circle',
  info: 'info',
  warn: 'alert-triangle',
  error: 'circle-alert',
};

/**
 * Affiche un toast au format du design system.
 * @param {'success'|'info'|'warn'|'error'} type
 */
function showToast(type, title, message) {
  let stack = document.querySelector('.toast-stack');
  if (!stack) {
    stack = document.createElement('div');
    stack.className = 'toast-stack';
    stack.setAttribute('role', 'status');
    stack.setAttribute('aria-live', 'polite');
    document.body.appendChild(stack);
  }

  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  const icon = TOAST_ICONS[type] || TOAST_ICONS.info;
  toast.innerHTML =
    `<svg class="icon" aria-hidden="true"><use href="/icons.svg#${icon}"></use></svg>` +
    `<div><strong>${title}</strong>${message ? `<p>${message}</p>` : ''}</div>`;

  stack.appendChild(toast);
  setTimeout(() => dismissToast(toast), 4500);
}

function dismissToast(toast) {
  if (!toast || toast.classList.contains('is-leaving')) {
    return;
  }
  toast.classList.add('is-leaving');
  setTimeout(() => toast.remove(), 300);
}

/* ------------------------------------------------------------------ Modale */
/**
 * Ouvre la modale globale.
 * @param {string|Node} [content] id d'un <template>, noeud DOM, ou chaîne HTML.
 */
function openModal(content) {
  const overlay = document.getElementById('modalOverlay');
  const box = document.getElementById('modalBox');
  if (!overlay || !box) {
    return;
  }
  if (content) {
    box.innerHTML = '';
    if (typeof content === 'string') {
      const tpl = document.getElementById(content);
      if (tpl) {
        box.appendChild(tpl.content.cloneNode(true));
      } else {
        box.innerHTML = content;
      }
    } else if (content.nodeType) {
      box.appendChild(content);
    }
  }
  overlay.classList.add('open');
  overlay.setAttribute('aria-hidden', 'false');
  const focusable = box.querySelector('input, select, textarea, button');
  if (focusable) {
    setTimeout(() => focusable.focus(), 120);
  }
}

function closeModal() {
  const overlay = document.getElementById('modalOverlay');
  if (!overlay) {
    return;
  }
  overlay.classList.remove('open');
  overlay.setAttribute('aria-hidden', 'true');
}

/* ------------------------------------------------- Tiroir de notifications */
function openDrawer(id = 'notifDrawer') {
  const drawer = document.getElementById(id);
  if (!drawer) {
    return;
  }
  drawer.classList.add('open');
  drawer.setAttribute('aria-hidden', 'false');
}

function closeDrawer(id = 'notifDrawer') {
  const drawer = document.getElementById(id);
  if (!drawer) {
    return;
  }
  drawer.classList.remove('open');
  drawer.setAttribute('aria-hidden', 'true');
}

/* ------------------------------------------------------ Sidebar (mobile) */
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');
  const toggle = document.querySelector('.sidebar-toggle');
  if (!sidebar) {
    return;
  }
  const open = sidebar.classList.toggle('open');
  if (overlay) {
    overlay.classList.toggle('open', open);
    overlay.setAttribute('aria-hidden', open ? 'false' : 'true');
  }
  toggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
  toggle?.setAttribute('aria-label', open ? 'Fermer le menu de navigation' : 'Ouvrir le menu de navigation');
  sidebar.setAttribute('aria-hidden', open ? 'false' : 'true');
  sidebar.inert = !open && window.matchMedia('(max-width: 900px)').matches;
}

function closeSidebar() {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');
  const isMobile = window.matchMedia('(max-width: 900px)').matches;
  sidebar?.classList.remove('open');
  overlay?.classList.remove('open');
  sidebar?.setAttribute('aria-hidden', isMobile ? 'true' : 'false');
  if (sidebar) {
    sidebar.inert = isMobile;
  }
  overlay?.setAttribute('aria-hidden', 'true');
  document.querySelector('.sidebar-toggle')?.setAttribute('aria-expanded', 'false');
  document.querySelector('.sidebar-toggle')?.setAttribute('aria-label', 'Ouvrir le menu de navigation');
}

/* -------------------------------------------------- Suivi (modale public) */
function openTrackModal() {
  openModal('tpl-track-modal');
  const input = document.getElementById('modalTrackingInput');
  if (input) {
    setTimeout(() => input.focus(), 120);
  }
}

function closeTrackModal() {
  closeModal();
}

function handleTrackSubmit(event) {
  event.preventDefault();
  const input = document.getElementById('modalTrackingInput');
  const code = input ? input.value.trim().toUpperCase() : '';
  if (code) {
    window.location.href = `/tickets/${encodeURIComponent(code)}`;
  }
}

/* ----------------------------------------------------- Sélecteur de langue */
function toggleLangMenu(event) {
  event?.stopPropagation();
  const menu = document.getElementById('langMenu');
  if (menu) {
    menu.classList.toggle('open');
  }
}

function chooseLanguage(code, label) {
  AywaVoice.setLanguage(code);
  document.querySelectorAll('[data-lang-current]').forEach((el) => {
    el.textContent = label;
  });
  document.querySelectorAll('.lang-option').forEach((btn) => {
    btn.classList.toggle('active', btn.dataset.lang === code);
    btn.setAttribute('aria-selected', btn.dataset.lang === code ? 'true' : 'false');
  });
  document.getElementById('langMenu')?.classList.remove('open');
  showToast('info', 'Langue des annonces', `Les annonces vocales passent en ${label.toLowerCase()}.`);
}

/* ------------------------------------------------------------ Initialisation */
document.addEventListener('DOMContentLoaded', () => {
  document.documentElement.classList.remove('no-js');

  const sidebar = document.getElementById('sidebar');
  if (sidebar) {
    const syncSidebarAccessibility = () => {
      const isMobile = window.matchMedia('(max-width: 900px)').matches;
      const isOpen = sidebar.classList.contains('open');
      sidebar.setAttribute('aria-hidden', isMobile && !isOpen ? 'true' : 'false');
      sidebar.inert = isMobile && !isOpen;
      document.querySelector('.sidebar-toggle')?.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    };
    syncSidebarAccessibility();
    window.addEventListener('resize', syncSidebarAccessibility, { passive: true });
  }

  // Synchronise l'état du bouton sonore et de la langue au chargement.
  const soundBtns = document.querySelectorAll('[data-action="toggle-sound"]');
  soundBtns.forEach((btn) => {
    btn.classList.toggle('is-muted', AywaAudio.muted);
    btn.setAttribute('aria-pressed', AywaAudio.muted ? 'true' : 'false');
  });
  document.querySelectorAll('.lang-option').forEach((btn) => {
    btn.classList.toggle('active', btn.dataset.lang === AywaVoice.language);
  });

  // Topbar compacte au scroll.
  const topbar = document.querySelector('.topbar');
  if (topbar) {
    const onScroll = () => topbar.classList.toggle('is-compact', window.scrollY > 24);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  // Fermeture clavier + clic hors contenu.
  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
      return;
    }
    closeModal();
    closeDrawer();
    closeSidebar();
    document.getElementById('langMenu')?.classList.remove('open');
  });

  document.addEventListener('click', (event) => {
    if (!document.getElementById('langMenu')?.contains(event.target)) {
      document.getElementById('langMenu')?.classList.remove('open');
    }
    const overlay = document.getElementById('modalOverlay');
    if (overlay?.classList.contains('open') && event.target === overlay) {
      closeModal();
    }
    if (event.target.closest('[data-close="modal"]')) {
      closeModal();
    }
    if (event.target.closest('[data-close="drawer"]')) {
      closeDrawer();
    }
    if (event.target.closest('[data-close="sidebar"]')) {
      closeSidebar();
    }
  });

  // Les toasts émis côté serveur (flash) se retirent comme les autres.
  document.querySelectorAll('.toast-stack .toast').forEach((toast) => {
    setTimeout(() => dismissToast(toast), 5200);
  });

  // Préchargement du sprite : évite une icône manquante au premier rendu.
  if (window.fetch) {
    fetch('/icons.svg', { method: 'HEAD', cache: 'force-cache' }).catch(() => {});
  }
});
