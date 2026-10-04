<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>AYWA — Gestion Intelligente de File d'Attente | Plateforme SaaS</title>
  <meta name="description" content="Plateforme SaaS professionnelle de gestion de file d'attente multi-rôles : Usager, Hôte, Agent et Administrateur.">
  <meta name="theme-color" content="#0B3D5C">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <style>

/* ==========================================================================
   AYWA PRO — MASTER DESIGN SYSTEM & TOKENS (UI/UX PRO MAX)
   ========================================================================== */

:root {
  /* Brand Core Palette */
  --primary: #4F46E5;
  --primary-hover: #4338CA;
  --primary-active: #3730A3;
  --primary-light: #EEF2FF;
  --primary-50: #F5F3FF;
  --primary-glow: rgba(79, 70, 229, 0.22);
  
  --secondary: #0EA5E9;
  --secondary-hover: #0284C7;
  --secondary-light: #F0F9FF;
  --secondary-glow: rgba(14, 165, 233, 0.22);

  /* Status Signals */
  --emerald: #10B981;
  --emerald-hover: #059669;
  --emerald-light: #ECFDF5;
  --emerald-dark: #065F46;
  --emerald-glow: rgba(16, 185, 129, 0.25);

  --amber: #F59E0B;
  --amber-hover: #D97706;
  --amber-light: #FFFBEB;
  --amber-dark: #92400E;

  --rose: #F43F5E;
  --rose-hover: #E11D48;
  --rose-light: #FFF1F2;
  --rose-dark: #9F1239;
  --rose-glow: rgba(244, 63, 94, 0.25);

  /* Neutral Modern Slate Palette */
  --slate-950: #0B0F19;
  --slate-900: #0F172A;
  --slate-800: #1E293B;
  --slate-700: #334155;
  --slate-600: #475569;
  --slate-500: #64748B;
  --slate-400: #94A3B8;
  --slate-300: #CBD5E1;
  --slate-200: #E2E8F0;
  --slate-100: #F1F5F9;
  --slate-50:  #F8FAFC;
  --white:     #FFFFFF;

  /* Surfaces & Canvas */
  --bg-canvas: #F8FAFC;
  --bg-card:   #FFFFFF;
  --bg-card-alt: #F1F5F9;
  --bg-glass:  rgba(255, 255, 255, 0.88);
  --border-subtle: #E2E8F0;
  --border-hover:  #CBD5E1;
  --border-focus:  #4F46E5;

  /* Typography */
  --font-sans: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  --font-mono: 'JetBrains Mono', 'SF Mono', monospace;

  /* Spacing Scale */
  --sp-1: 4px;
  --sp-2: 8px;
  --sp-3: 12px;
  --sp-4: 16px;
  --sp-5: 20px;
  --sp-6: 24px;
  --sp-8: 32px;
  --sp-10: 40px;
  --sp-12: 48px;
  --sp-16: 64px;
  --sp-20: 80px;

  /* Border Radiuses */
  --radius-xs: 6px;
  --radius-sm: 10px;
  --radius-md: 14px;
  --radius-lg: 20px;
  --radius-xl: 28px;
  --radius-full: 9999px;

  /* Elevation Shadows */
  --shadow-xs: 0 1px 2px rgba(15, 23, 42, 0.04);
  --shadow-sm: 0 2px 8px -1px rgba(15, 23, 42, 0.05), 0 1px 3px rgba(15, 23, 42, 0.03);
  --shadow-md: 0 8px 24px -4px rgba(15, 23, 42, 0.07), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
  --shadow-lg: 0 16px 40px -8px rgba(15, 23, 42, 0.1), 0 4px 12px -2px rgba(15, 23, 42, 0.05);
  --shadow-xl: 0 24px 60px -12px rgba(15, 23, 42, 0.16);

  /* Easing curves */
  --ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
  --ease-smooth: cubic-bezier(0.16, 1, 0.3, 1);
}

*, *::before, *::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

html {
  scroll-behavior: smooth;
  -webkit-text-size-adjust: 100%;
}

body {
  font-family: var(--font-sans);
  color: var(--slate-900);
  background-color: var(--bg-canvas);
  background-image: radial-gradient(rgba(226, 232, 240, 0.75) 1px, transparent 1px);
  background-size: 28px 28px;
  line-height: 1.55;
  min-height: 100vh;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  overflow-x: hidden;
}

img, svg {
  display: block;
  max-width: 100%;
}

button {
  font: inherit;
  cursor: pointer;
  border: none;
  background: none;
  color: inherit;
  user-select: none;
}

input, select, textarea {
  font: inherit;
  color: inherit;
}

a {
  color: inherit;
  text-decoration: none;
}

:focus-visible {
  outline: 2px solid var(--primary);
  outline-offset: 3px;
  border-radius: var(--radius-xs);
}

/* Typography Helpers */
.display-xl {
  font-size: clamp(2.4rem, 5.2vw, 4.2rem);
  font-weight: 800;
  line-height: 1.05;
  letter-spacing: -0.035em;
  color: var(--slate-950);
}

.display-lg {
  font-size: clamp(1.85rem, 3.6vw, 2.75rem);
  font-weight: 700;
  line-height: 1.12;
  letter-spacing: -0.025em;
  color: var(--slate-950);
}

.display-md {
  font-size: clamp(1.35rem, 2.4vw, 1.85rem);
  font-weight: 700;
  line-height: 1.2;
  letter-spacing: -0.02em;
  color: var(--slate-900);
}

.gradient-text {
  background: linear-gradient(135deg, var(--primary) 0%, #06B6D4 60%, var(--emerald) 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  display: inline-block;
}

.eyebrow {
  font-size: 0.76rem;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--primary);
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.lead {
  font-size: 1.125rem;
  color: var(--slate-600);
  line-height: 1.65;
}

.muted { color: var(--slate-500); }
.small { font-size: 0.875rem; }
.tiny { font-size: 0.75rem; }
.mono { font-family: var(--font-mono); }

/* Containers */
.container { max-width: 1240px; margin: 0 auto; padding: 0 var(--sp-6); }
.container-narrow { max-width: 780px; margin: 0 auto; padding: 0 var(--sp-6); }
.container-ticket { max-width: 720px; margin: 0 auto; padding: 0 var(--sp-5); }
.cluster { display: flex; flex-wrap: wrap; gap: var(--sp-3); align-items: center; }
.grid { display: grid; gap: var(--sp-5); }

/* Buttons */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: var(--sp-2);
  padding: 12px 22px;
  border-radius: var(--radius-full);
  font-weight: 600;
  font-size: 0.925rem;
  transition: all 0.2s var(--ease-smooth);
  min-height: 46px;
  white-space: nowrap;
  position: relative;
  outline: none;
}
.btn:active {
  transform: scale(0.97);
}
.btn-primary {
  background: var(--primary);
  color: var(--white);
  box-shadow: 0 4px 14px var(--primary-glow);
}
.btn-primary:hover {
  background: var(--primary-hover);
  transform: translateY(-1px);
  box-shadow: 0 6px 20px var(--primary-glow);
}
.btn-emerald {
  background: var(--emerald);
  color: var(--white);
  box-shadow: 0 4px 14px var(--emerald-glow);
}
.btn-emerald:hover {
  background: var(--emerald-hover);
  transform: translateY(-1px);
  box-shadow: 0 6px 20px var(--emerald-glow);
}
.btn-coral {
  background: var(--rose);
  color: var(--white);
  box-shadow: 0 4px 14px var(--rose-glow);
}
.btn-coral:hover {
  background: var(--rose-hover);
  transform: translateY(-1px);
  box-shadow: 0 6px 20px var(--rose-glow);
}
.btn-outline {
  background: var(--white);
  color: var(--slate-700);
  border: 1.5px solid var(--border-subtle);
  box-shadow: var(--shadow-xs);
}
.btn-outline:hover {
  border-color: var(--slate-300);
  background: var(--slate-50);
  color: var(--slate-900);
  transform: translateY(-1px);
}
.btn-ghost {
  background: transparent;
  color: var(--slate-700);
}
.btn-ghost:hover {
  background: var(--slate-100);
  color: var(--slate-900);
}
.btn-lg {
  padding: 16px 30px;
  font-size: 1.05rem;
  min-height: 52px;
}
.btn-sm {
  padding: 8px 16px;
  font-size: 0.84rem;
  min-height: 38px;
}
.btn-block { width: 100%; }
.btn-icon {
  width: 42px;
  height: 42px;
  padding: 0;
  border-radius: var(--radius-full);
  display: inline-grid;
  place-items: center;
}

/* Badges & Chips */
.badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4px 12px;
  border-radius: var(--radius-full);
  font-size: 0.75rem;
  font-weight: 700;
  letter-spacing: 0.02em;
}
.badge-ocean, .badge-primary { background: var(--primary-light); color: var(--primary); }
.badge-emerald, .badge-sage { background: var(--emerald-light); color: var(--emerald-dark); }
.badge-amber, .badge-sun { background: var(--amber-light); color: var(--amber-dark); }
.badge-rose, .badge-coral { background: var(--rose-light); color: var(--rose-dark); }
.badge-slate, .badge-ink { background: var(--slate-100); color: var(--slate-700); }
.badge .dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: currentColor;
}

.chip {
  padding: 9px 18px;
  border-radius: var(--radius-full);
  background: var(--white);
  border: 1.5px solid var(--border-subtle);
  font-size: 0.875rem;
  font-weight: 600;
  color: var(--slate-600);
  cursor: pointer;
  transition: all 0.2s var(--ease-smooth);
}
.chip:hover {
  border-color: var(--primary);
  color: var(--primary);
}
.chip.active {
  background: var(--primary);
  border-color: var(--primary);
  color: var(--white);
  box-shadow: 0 4px 14px var(--primary-glow);
}

/* Cards System */
.card {
  background: var(--bg-card);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-sm);
  border: 1px solid var(--border-subtle);
  transition: transform 0.25s var(--ease-smooth), box-shadow 0.25s var(--ease-smooth), border-color 0.25s;
}
.card-hover:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-lg);
  border-color: var(--slate-300);
}

/* Inputs */
.input {
  width: 100%;
  padding: 13px 18px;
  border-radius: var(--radius-md);
  border: 1.5px solid var(--border-subtle);
  background: var(--white);
  color: var(--slate-900);
  font-size: 0.95rem;
  transition: all 0.2s var(--ease-smooth);
  box-shadow: var(--shadow-xs);
}
.input:hover {
  border-color: var(--slate-300);
}
.input:focus {
  border-color: var(--primary);
  outline: none;
  box-shadow: 0 0 0 4px var(--primary-light);
}

.field {
  display: flex;
  flex-direction: column;
  gap: 7px;
}
.field label {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--slate-700);
}
.field .hint {
  font-size: 0.78rem;
  color: var(--slate-500);
}

/* ==========================================================================
   HEADER & NAVIGATION
   ========================================================================== */
.topbar {
  position: sticky;
  top: 0;
  z-index: 100;
  background: var(--bg-glass);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  border-bottom: 1px solid rgba(226, 232, 240, 0.85);
  transition: background 0.3s var(--ease-smooth);
}
.topbar-inner {
  max-width: 1240px;
  margin: 0 auto;
  padding: 0 var(--sp-6);
  height: 72px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.brand {
  display: flex;
  align-items: center;
  gap: 12px;
  cursor: pointer;
  user-select: none;
}
.brand-mark {
  width: 42px;
  height: 42px;
  border-radius: var(--radius-md);
  background: linear-gradient(135deg, var(--primary) 0%, #06B6D4 100%);
  display: grid;
  place-items: center;
  box-shadow: 0 4px 14px var(--primary-glow);
  position: relative;
}
.brand-name {
  font-size: 1.45rem;
  font-weight: 800;
  letter-spacing: -0.04em;
  color: var(--slate-950);
}
.brand-name em {
  font-style: normal;
  color: var(--primary);
}
.brand-badge {
  font-size: 0.65rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  padding: 2px 7px;
  border-radius: var(--radius-full);
  background: var(--primary-light);
  color: var(--primary);
  margin-left: 2px;
}

/* Quick Role Switcher in Topbar */
.role-switcher {
  display: flex;
  background: var(--slate-100);
  padding: 3px;
  border-radius: var(--radius-full);
  border: 1px solid var(--border-subtle);
}
.role-pill {
  padding: 4px 12px;
  border-radius: var(--radius-full);
  font-size: 0.76rem;
  font-weight: 700;
  color: var(--slate-600);
  transition: all 0.2s;
}
.role-pill:hover {
  color: var(--primary);
}
.role-pill.active {
  background: var(--white);
  color: var(--primary);
  box-shadow: var(--shadow-xs);
}

.nav-links {
  display: flex;
  align-items: center;
  gap: 10px;
}

/* Mobile Bottom Navigation */
.bottom-nav {
  display: none;
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  z-index: 100;
  background: var(--bg-glass);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border-top: 1px solid rgba(226, 232, 240, 0.9);
  padding: 6px 12px calc(6px + env(safe-area-inset-bottom));
}
.bottom-nav-inner {
  display: flex;
  justify-content: space-around;
  align-items: center;
}
.bottom-nav-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 4px;
  font-size: 0.72rem;
  font-weight: 600;
  color: var(--slate-500);
  padding: 6px 12px;
  border-radius: var(--radius-md);
  position: relative;
  transition: all 0.2s;
}
.bottom-nav-item.active {
  color: var(--primary);
  background: var(--primary-light);
}
.bottom-nav-item .count {
  position: absolute;
  top: 3px;
  right: 10px;
  background: var(--rose);
  color: var(--white);
  font-size: 0.62rem;
  font-weight: 700;
  min-width: 16px;
  height: 16px;
  border-radius: 8px;
  display: grid;
  place-items: center;
  padding: 0 4px;
}

/* Views Architecture */
.view {
  display: none;
  opacity: 0;
  padding-bottom: var(--sp-16);
}
.view.active {
  display: block;
  opacity: 1;
}

/* Hero Section */
.hero {
  padding: var(--sp-12) 0 var(--sp-16);
  position: relative;
  overflow: hidden;
}
.hero-grid {
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  gap: var(--sp-12);
  align-items: center;
}
.hero-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 6px 16px;
  border-radius: var(--radius-full);
  background: var(--white);
  border: 1px solid var(--border-subtle);
  box-shadow: var(--shadow-xs);
  margin-bottom: var(--sp-5);
}
.hero-eyebrow .pulse {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: var(--emerald);
  box-shadow: 0 0 0 3px var(--emerald-light);
}
.hero-cta {
  display: flex;
  flex-wrap: wrap;
  gap: var(--sp-4);
  margin: var(--sp-8) 0 var(--sp-8);
}
.hero-trust {
  display: flex;
  gap: var(--sp-8);
  padding-top: var(--sp-6);
  border-top: 1px solid var(--border-subtle);
}
.hero-trust div strong {
  display: block;
  font-family: var(--font-mono);
  font-size: 1.7rem;
  font-weight: 800;
  color: var(--slate-900);
  line-height: 1.1;
}
.hero-trust div span {
  font-size: 0.8rem;
  color: var(--slate-500);
  font-weight: 500;
}

/* Interactive Hero Preview Card */
.hero-visual {
  position: relative;
}
.hero-preview-card {
  background: var(--white);
  border-radius: var(--radius-xl);
  border: 1px solid var(--border-subtle);
  box-shadow: var(--shadow-xl);
  padding: 30px;
  position: relative;
  overflow: hidden;
  transition: transform 0.3s var(--ease-smooth);
}
.hero-preview-card:hover {
  transform: translateY(-4px);
}
.hpc-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}
.hpc-ticket {
  font-family: var(--font-mono);
  font-size: 4rem;
  font-weight: 800;
  line-height: 1;
  color: var(--slate-900);
  margin-bottom: 8px;
}
.hpc-meta {
  display: flex;
  gap: 16px;
  margin: 20px 0;
  padding: 16px;
  background: var(--slate-50);
  border-radius: var(--radius-md);
  border: 1px solid var(--border-subtle);
}
.hpc-meta-item strong {
  display: block;
  font-size: 1.15rem;
  font-weight: 700;
  color: var(--slate-900);
}
.hpc-meta-item span {
  font-size: 0.78rem;
  color: var(--slate-500);
}

/* Steps Section */
.section {
  padding: var(--sp-16) 0;
}
.section-head {
  text-align: center;
  max-width: 680px;
  margin: 0 auto var(--sp-12);
}
.section-head h2 {
  margin: var(--sp-2) 0 var(--sp-3);
}

.flow-steps {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: var(--sp-4);
}
.flow-step {
  background: var(--white);
  border-radius: var(--radius-lg);
  padding: var(--sp-6) var(--sp-5);
  border: 1px solid var(--border-subtle);
  box-shadow: var(--shadow-sm);
  transition: all 0.25s var(--ease-smooth);
  position: relative;
}
.flow-step:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-md);
  border-color: var(--primary);
}
.flow-step-num {
  font-family: var(--font-mono);
  font-size: 0.85rem;
  font-weight: 800;
  color: var(--primary);
  margin-bottom: var(--sp-3);
  display: inline-block;
}
.flow-step-icon {
  width: 44px;
  height: 44px;
  border-radius: var(--radius-md);
  background: var(--primary-light);
  color: var(--primary);
  display: grid;
  place-items: center;
  margin-bottom: var(--sp-4);
}
.flow-step h3 {
  font-size: 1.15rem;
  font-weight: 700;
  margin-bottom: var(--sp-2);
  color: var(--slate-900);
}
.flow-step p {
  font-size: 0.85rem;
  color: var(--slate-600);
  line-height: 1.5;
}

/* Value Prop Split */
.wa-section {
  background: var(--white);
  border-top: 1px solid var(--border-subtle);
  border-bottom: 1px solid var(--border-subtle);
}
.wa-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: var(--sp-12);
  align-items: center;
}
.wa-visual {
  position: relative;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}
.wa-img {
  border-radius: var(--radius-lg);
  overflow: hidden;
  box-shadow: var(--shadow-md);
  height: 280px;
}
.wa-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.wa-item {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  margin-bottom: var(--sp-4);
}
.wa-item .check {
  width: 24px;
  height: 24px;
  border-radius: 50%;
  background: var(--emerald-light);
  color: var(--emerald);
  display: grid;
  place-items: center;
  flex-shrink: 0;
  margin-top: 2px;
}

/* ==========================================================================
   CARDS SYSTEM (ORGANISATIONS 4:5 & SERVICES 2-COLUMNS)
   ========================================================================== */
.page-hero {
  padding: var(--sp-10) 0 var(--sp-6);
  text-align: center;
}
.search-wrap {
  position: relative;
  max-width: 580px;
  margin: var(--sp-6) auto var(--sp-5);
}
.search-wrap svg {
  position: absolute;
  left: 18px;
  top: 50%;
  transform: translateY(-50%);
  color: var(--slate-400);
}
.search-wrap .input {
  padding-left: 48px;
  font-size: 1.05rem;
  border-radius: var(--radius-full);
}
.chips {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  justify-content: center;
  margin-bottom: var(--sp-8);
}

.orgs-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: var(--sp-6);
  padding-bottom: var(--sp-12);
}

/* Immersive 4:5 Organisation Card */
.org-card {
  position: relative;
  border-radius: var(--radius-lg);
  overflow: hidden;
  cursor: pointer;
  aspect-ratio: 4/5;
  background: var(--slate-900);
  border: 1px solid var(--border-subtle);
  box-shadow: var(--shadow-sm);
  transition: all 0.3s var(--ease-smooth);
}
.org-card img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.4s var(--ease-smooth);
}
.org-card::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(15, 23, 42, 0.15) 0%, rgba(15, 23, 42, 0.45) 40%, rgba(15, 23, 42, 0.95) 100%);
  z-index: 1;
  transition: opacity 0.3s var(--ease-smooth);
}
.org-card:hover {
  transform: translateY(-6px);
  box-shadow: var(--shadow-xl);
  border-color: var(--primary);
}
.org-card:hover img {
  transform: scale(1.06);
}
.org-card-content {
  position: absolute;
  inset: 0;
  padding: var(--sp-5);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  color: var(--white);
  z-index: 2;
}
.org-card-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.org-card-cat {
  padding: 4px 12px;
  background: rgba(255, 255, 255, 0.2);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  border-radius: var(--radius-full);
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.06em;
  text-transform: uppercase;
}
.org-card-status {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 10px;
  border-radius: var(--radius-full);
  font-size: 0.72rem;
  font-weight: 700;
  background: rgba(16, 185, 129, 0.9);
  color: var(--white);
}
.org-card-status.closed {
  background: rgba(244, 63, 94, 0.9);
}
.org-card-status .dot {
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: currentColor;
}
.org-card-bottom h3 {
  font-size: 1.35rem;
  font-weight: 700;
  color: var(--white);
  margin-bottom: 3px;
}
.org-card-loc {
  font-size: 0.82rem;
  opacity: 0.85;
  display: flex;
  align-items: center;
  gap: 5px;
  margin-bottom: 12px;
}
.org-card-stats {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  background: rgba(255, 255, 255, 0.12);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  border: 1px solid rgba(255, 255, 255, 0.16);
  border-radius: var(--radius-md);
  padding: 8px 10px;
  text-align: center;
}
.org-card-stats strong {
  display: block;
  font-size: 0.95rem;
  font-weight: 800;
  font-family: var(--font-mono);
}
.org-card-stats span {
  font-size: 0.68rem;
  opacity: 0.85;
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

/* Organisation Hero */
.org-detail-hero {
  background: linear-gradient(135deg, var(--slate-900) 0%, var(--slate-800) 100%);
  color: var(--white);
  padding: var(--sp-10) 0;
  margin-bottom: var(--sp-8);
}
.breadcrumb {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.85rem;
  color: var(--slate-400);
  margin-bottom: var(--sp-4);
}
.breadcrumb a:hover {
  color: var(--primary-light);
}
.breadcrumb .sep {
  opacity: 0.5;
}
.breadcrumb .current {
  color: var(--white);
  font-weight: 600;
}

/* 2-Columns Service Card */
.services-list {
  display: grid;
  grid-template-columns: 1fr;
  gap: var(--sp-4);
  margin-top: var(--sp-4);
  max-width: 900px;
}
.service-card {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 20px;
  align-items: center;
  padding: 22px 28px;
  background: var(--white);
  border: 1px solid var(--border-subtle);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-sm);
  transition: all 0.25s var(--ease-smooth);
}
.service-card:hover {
  border-color: var(--primary);
  transform: translateY(-2px);
  box-shadow: var(--shadow-md);
}
.service-info h3 {
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--slate-950);
  margin-bottom: 8px;
}
.service-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  align-items: center;
  font-size: 0.85rem;
  color: var(--slate-600);
}
.service-action {
  display: flex;
  align-items: center;
  gap: 20px;
}
.service-time {
  text-align: right;
  min-width: 100px;
}
.service-time strong {
  display: block;
  font-family: var(--font-mono);
  font-size: 1.65rem;
  font-weight: 800;
  color: var(--primary);
  line-height: 1.1;
}
.service-time span {
  font-size: 0.72rem;
  font-weight: 600;
  color: var(--slate-400);
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

/* ==========================================================================
   TICKET BOARDING-PASS PRO
   ========================================================================== */
.ticket-scene {
  padding: var(--sp-8) 0;
}
.ticket-wrap {
  max-width: 520px;
  margin: 0 auto;
}
.ticket-pro {
  background: var(--white);
  border-radius: var(--radius-xl);
  border: 1px solid var(--border-subtle);
  box-shadow: var(--shadow-xl);
  overflow: hidden;
  position: relative;
  transition: all 0.3s var(--ease-smooth);
}
.ticket-pro-top {
  padding: 24px 28px 16px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px dashed var(--slate-200);
}
.ticket-pro-body {
  padding: 30px 28px;
  text-align: center;
}
.ticket-pro-eyebrow {
  font-size: 0.82rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: var(--slate-500);
  margin-bottom: 4px;
}
.ticket-pro-number {
  font-family: var(--font-mono);
  font-size: 4.8rem;
  font-weight: 800;
  letter-spacing: -0.04em;
  line-height: 1;
  color: var(--slate-950);
  margin: 8px 0;
}
.ticket-pro-context {
  margin-bottom: 24px;
}
.ticket-pro-context .org {
  font-size: 1.15rem;
  font-weight: 700;
  color: var(--slate-900);
}
.ticket-pro-context .svc {
  font-size: 0.95rem;
  color: var(--primary);
  font-weight: 600;
}

/* Radial Gauge */
.radial-gauge-container {
  display: flex;
  justify-content: center;
  align-items: center;
  margin: 16px 0 24px;
  position: relative;
}
.radial-gauge-svg {
  width: 144px;
  height: 144px;
  transform: rotate(-90deg);
}
.radial-gauge-bg {
  fill: none;
  stroke: var(--slate-100);
  stroke-width: 9;
}
.radial-gauge-bar {
  fill: none;
  stroke: var(--primary);
  stroke-width: 9;
  stroke-linecap: round;
  transition: stroke-dashoffset 0.8s var(--ease-smooth);
}
.radial-gauge-content {
  position: absolute;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}
.radial-gauge-pos {
  font-family: var(--font-mono);
  font-size: 2.3rem;
  font-weight: 800;
  color: var(--slate-950);
  line-height: 1;
}
.radial-gauge-label {
  font-size: 0.72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: var(--slate-500);
  margin-top: 3px;
}

/* Perforation Divider */
.ticket-perforation {
  position: relative;
  display: flex;
  align-items: center;
  margin: 0 -1px;
}
.ticket-perforation .notch {
  width: 24px;
  height: 24px;
  background: var(--bg-canvas);
  border-radius: 50%;
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  border: 1px solid var(--border-subtle);
  z-index: 2;
}
.ticket-perforation .notch.left { left: -12px; }
.ticket-perforation .notch.right { right: -12px; }
.ticket-perforation .dash-line {
  flex: 1;
  border-bottom: 2px dashed var(--slate-200);
  height: 0;
  margin: 0 16px;
}

.ticket-pro-bottom {
  padding: 24px 28px;
  background: #FCFCFD;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 16px;
}
.ticket-code-pill {
  font-family: var(--font-mono);
  font-size: 1.05rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  background: var(--slate-100);
  color: var(--slate-800);
  padding: 8px 18px;
  border-radius: var(--radius-full);
  border: 1px solid var(--border-subtle);
  display: inline-flex;
  align-items: center;
  gap: 10px;
}
.ticket-qr-wrap {
  width: 130px;
  height: 130px;
  padding: 8px;
  background: var(--white);
  border-radius: var(--radius-md);
  border: 1px solid var(--border-subtle);
  box-shadow: var(--shadow-sm);
}

/* Stepper Timeline */
.queue-stepper {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  margin: 16px 0;
}
.step-node {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  display: grid;
  place-items: center;
  font-size: 0.72rem;
  font-weight: 700;
  background: var(--slate-100);
  color: var(--slate-400);
}
.step-node.done {
  background: var(--emerald-light);
  color: var(--emerald);
}
.step-node.active {
  background: var(--primary);
  color: var(--white);
  box-shadow: 0 0 0 4px var(--primary-light);
}

/* Floating Simulation Dock */
.sim-dock {
  background: rgba(15, 23, 42, 0.94);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  color: var(--white);
  border-radius: var(--radius-full);
  padding: 8px 16px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  box-shadow: 0 12px 36px -4px rgba(15, 23, 42, 0.4);
  border: 1px solid rgba(255, 255, 255, 0.15);
  margin-top: 20px;
  width: 100%;
}
.sim-dock-title {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--slate-300);
}
.sim-dock-controls {
  display: flex;
  align-items: center;
  gap: 6px;
}
.sim-dock-btn {
  background: rgba(255, 255, 255, 0.12);
  color: var(--white);
  border: none;
  padding: 6px 12px;
  border-radius: var(--radius-full);
  font-size: 0.78rem;
  font-weight: 600;
  transition: all 0.2s;
}
.sim-dock-btn:hover {
  background: var(--primary);
}

/* ==========================================================================
   URGENT STATE SCENES (CALLED, LOST, SERVED)
   ========================================================================== */
.state-scene {
  padding: var(--sp-12) var(--sp-4);
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 70vh;
}
.state-card {
  background: var(--white);
  border-radius: var(--radius-xl);
  border: 1px solid var(--border-subtle);
  box-shadow: var(--shadow-xl);
  padding: 44px 36px;
  max-width: 520px;
  width: 100%;
  text-align: center;
  position: relative;
}
.state-scene.called .state-card {
  border: 2px solid var(--rose);
  box-shadow: 0 20px 60px -10px var(--rose-glow);
}
.state-icon {
  width: 76px;
  height: 76px;
  border-radius: 50%;
  display: grid;
  place-items: center;
  margin: 0 auto 20px;
}
.state-icon.called {
  background: var(--rose-light);
  color: var(--rose);
  box-shadow: 0 0 0 8px rgba(244, 63, 94, 0.12);
  animation: pulseCalling 1.8s infinite var(--ease-smooth);
}
@keyframes pulseCalling {
  0% { transform: scale(0.96); box-shadow: 0 0 0 0 rgba(244, 63, 94, 0.4); }
  70% { transform: scale(1.04); box-shadow: 0 0 0 16px rgba(244, 63, 94, 0); }
  100% { transform: scale(0.96); box-shadow: 0 0 0 0 rgba(244, 63, 94, 0); }
}
.state-icon.served {
  background: var(--emerald-light);
  color: var(--emerald);
  box-shadow: 0 0 0 8px rgba(16, 185, 129, 0.12);
}
.state-icon.lost {
  background: var(--slate-100);
  color: var(--slate-500);
}
.state-num {
  font-family: var(--font-mono);
  font-size: 4rem;
  font-weight: 800;
  line-height: 1;
  margin: 12px 0 16px;
  color: var(--slate-950);
}
.countdown {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 20px;
  border-radius: var(--radius-full);
  background: var(--rose-light);
  color: var(--rose-dark);
  font-weight: 700;
  font-size: 0.95rem;
  margin: 18px 0 28px;
}

/* ==========================================================================
   ESPACE HÔTE, AGENT & ADMIN SHELL
   ========================================================================== */
.shell {
  display: flex;
  min-height: calc(100vh - 72px);
  background: var(--slate-50);
}
.sidebar {
  width: 270px;
  background: var(--white);
  border-right: 1px solid var(--border-subtle);
  display: flex;
  flex-direction: column;
  padding: 24px 18px;
  flex-shrink: 0;
}
.sidebar-user {
  padding: 14px 16px;
  background: var(--slate-50);
  border-radius: var(--radius-md);
  margin-bottom: 24px;
}
.sidebar-user .name {
  font-weight: 700;
  font-size: 0.95rem;
  color: var(--slate-900);
}
.sidebar-user .role {
  font-size: 0.78rem;
  color: var(--slate-500);
}
.side-section {
  margin-bottom: 24px;
}
.side-label {
  font-size: 0.72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: var(--slate-400);
  padding: 0 12px;
  margin-bottom: 8px;
}
.side-link {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 10px 14px;
  border-radius: var(--radius-md);
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--slate-600);
  cursor: pointer;
  transition: all 0.2s;
  margin-bottom: 2px;
}
.side-link:hover {
  background: var(--slate-100);
  color: var(--slate-900);
}
.side-link.active {
  background: var(--primary);
  color: var(--white);
  box-shadow: 0 4px 12px var(--primary-glow);
}
.side-link .badge {
  margin-left: auto;
}

.main-panel {
  flex: 1;
  padding: 32px;
  overflow-y: auto;
}
.panel-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 28px;
}
.panel-head h1 {
  font-size: 1.75rem;
  font-weight: 800;
  color: var(--slate-950);
}

/* Agent Station POS Hero Card */
.station-hero-card {
  background: linear-gradient(135deg, var(--slate-900) 0%, var(--slate-800) 100%);
  color: var(--white);
  border-radius: var(--radius-xl);
  padding: 32px;
  box-shadow: var(--shadow-lg);
  margin-bottom: 28px;
}
.station-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}
.station-ticket {
  font-family: var(--font-mono);
  font-size: 4.5rem;
  font-weight: 800;
  line-height: 1;
  color: var(--white);
  margin: 10px 0;
}
.station-timer {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-family: var(--font-mono);
  font-size: 1.1rem;
  font-weight: 700;
  background: rgba(255, 255, 255, 0.12);
  padding: 6px 14px;
  border-radius: var(--radius-full);
}
.station-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-top: 24px;
}

/* Host QR Scanner Viewfinder */
.scanner-viewfinder {
  width: 280px;
  height: 280px;
  border-radius: var(--radius-lg);
  border: 2px solid var(--primary);
  background: var(--slate-950);
  position: relative;
  overflow: hidden;
  margin: 0 auto 24px;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 10px 30px rgba(0,0,0,0.25);
}
.scanner-laser {
  position: absolute;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, transparent, var(--emerald), transparent);
  box-shadow: 0 0 12px var(--emerald);
  animation: laserScan 2.4s infinite ease-in-out;
}
@keyframes laserScan {
  0% { top: 6%; opacity: 0.8; }
  50% { top: 92%; opacity: 1; }
  100% { top: 6%; opacity: 0.8; }
}

/* Stats Cards */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
  gap: 18px;
  margin-bottom: 28px;
}
.stat-card {
  background: var(--white);
  border-radius: var(--radius-lg);
  border: 1px solid var(--border-subtle);
  padding: 20px;
  box-shadow: var(--shadow-xs);
  transition: all 0.2s var(--ease-smooth);
}
.stat-card:hover {
  transform: translateY(-2px);
  box-shadow: var(--shadow-md);
}
.stat-icon-wrap {
  width: 44px;
  height: 44px;
  border-radius: var(--radius-md);
  display: grid;
  place-items: center;
  font-size: 1.25rem;
  margin-bottom: 14px;
}
.stat-label {
  font-size: 0.78rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--slate-500);
  margin-bottom: 6px;
}
.stat-value {
  font-family: var(--font-mono);
  font-size: 2rem;
  font-weight: 800;
  color: var(--slate-900);
}
.stat-delta {
  font-size: 0.75rem;
  font-weight: 600;
  color: var(--emerald-dark);
  margin-top: 4px;
}

/* Data Tables */
.table-wrap {
  background: var(--white);
  border-radius: var(--radius-lg);
  border: 1px solid var(--border-subtle);
  box-shadow: var(--shadow-xs);
  overflow-x: auto;
}
.table {
  width: 100%;
  border-collapse: collapse;
  text-align: left;
  font-size: 0.9rem;
}
.table th {
  background: var(--slate-50);
  padding: 14px 18px;
  font-weight: 700;
  font-size: 0.78rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--slate-500);
  border-bottom: 1px solid var(--border-subtle);
}
.table td {
  padding: 14px 18px;
  border-bottom: 1px solid var(--border-subtle);
  color: var(--slate-800);
}
.table tr:last-child td {
  border-bottom: none;
}
.table tr:hover td {
  background: var(--slate-50);
}

/* Modals & Toasts & Drawer */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.6);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.25s var(--ease-smooth);
}
.modal-overlay.open {
  opacity: 1;
  pointer-events: auto;
}
.modal {
  background: var(--white);
  border-radius: var(--radius-xl);
  max-width: 480px;
  width: 100%;
  padding: 32px;
  box-shadow: var(--shadow-xl);
  transform: scale(0.94);
  transition: transform 0.25s var(--ease-smooth);
}
.modal-overlay.open .modal {
  transform: scale(1);
}
.modal h3 {
  font-size: 1.35rem;
  font-weight: 700;
  color: var(--slate-950);
  margin-bottom: 8px;
}
.modal p {
  color: var(--slate-600);
  font-size: 0.92rem;
  margin-bottom: 20px;
}
.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  margin-top: 24px;
}

.toast-container {
  position: fixed;
  bottom: 24px;
  right: 24px;
  z-index: 2000;
  display: flex;
  flex-direction: column;
  gap: 10px;
  pointer-events: none;
}
.toast {
  pointer-events: auto;
  background: var(--slate-900);
  color: var(--white);
  border-radius: var(--radius-md);
  padding: 14px 20px;
  box-shadow: var(--shadow-lg);
  display: flex;
  align-items: center;
  gap: 12px;
  min-width: 280px;
  max-width: 400px;
  font-size: 0.88rem;
  border-left: 4px solid var(--primary);
  animation: slideToast 0.3s var(--ease-smooth);
}
.toast.success { border-left-color: var(--emerald); }
.toast.warn { border-left-color: var(--amber); }
.toast.error { border-left-color: var(--rose); }
@keyframes slideToast {
  from { opacity: 0; transform: translateY(16px); }
  to { opacity: 1; transform: translateY(0); }
}

.notif-panel {
  position: fixed;
  top: 0;
  right: 0;
  bottom: 0;
  width: 360px;
  background: var(--white);
  border-left: 1px solid var(--border-subtle);
  box-shadow: var(--shadow-xl);
  z-index: 1100;
  transform: translateX(100%);
  transition: transform 0.3s var(--ease-smooth);
  display: flex;
  flex-direction: column;
}
.notif-panel.open {
  transform: translateX(0);
}
.notif-head {
  padding: 20px 24px;
  border-bottom: 1px solid var(--border-subtle);
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.notif-list {
  flex: 1;
  overflow-y: auto;
  padding: 16px;
}
.notif-item {
  padding: 14px;
  border-radius: var(--radius-md);
  background: var(--slate-50);
  border: 1px solid var(--border-subtle);
  margin-bottom: 10px;
  font-size: 0.85rem;
}
.notif-item.unread {
  border-color: var(--primary-light);
  background: var(--primary-50);
}
.notif-item .title {
  font-weight: 700;
  color: var(--slate-900);
  margin-bottom: 3px;
}
.notif-item .time {
  font-size: 0.72rem;
  color: var(--slate-400);
  margin-top: 6px;
}

/* Responsive Rules */
@media (max-width: 900px) {
  .hero-grid { grid-template-columns: 1fr; }
  .wa-grid { grid-template-columns: 1fr; }
  .flow-steps { grid-template-columns: repeat(2, 1fr); }
  .shell { flex-direction: column; }
  .sidebar { width: 100%; border-right: none; border-bottom: 1px solid var(--border-subtle); }
  .service-card { grid-template-columns: 1fr; }
  .service-action { justify-content: space-between; margin-top: 12px; }
  .service-time { text-align: left; }
}
@media (max-width: 640px) {
  .topbar-inner { height: 64px; }
  .hide-mobile { display: none !important; }
  .bottom-nav { display: block; }
  .flow-steps { grid-template-columns: 1fr; }
  .hero-cta { flex-direction: column; }
  .hero-cta .btn { width: 100%; }
}

  </style>
</head>
<body>


<!-- TOPBAR -->
<header class="topbar" id="topbar">
  <div class="topbar-inner">
    <div class="brand" onclick="navigate('landing')" role="button" tabindex="0" aria-label="Accueil AYWA">
      <div class="brand-mark">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
          <path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/>
          <circle cx="12" cy="8" r="2" fill="#38BDF8"/>
        </svg>
      </div>
      <div class="brand-name">ayw<em>a</em> <span class="brand-badge">PRO</span></div>
    </div>

    <!-- Quick Role Switcher -->
    <div class="role-switcher hide-mobile">
      <button class="role-pill active" id="rolePillUser" onclick="navigate('landing')">Usager</button>
      <button class="role-pill" id="rolePillHost" onclick="navigate('host')">Hôte</button>
      <button class="role-pill" id="rolePillAgent" onclick="navigate('agent')">Agent</button>
      <button class="role-pill" id="rolePillAdmin" onclick="navigate('admin')">Admin</button>
    </div>

    <nav class="nav-links" id="navLinks">
      <button class="btn btn-ghost btn-sm hide-mobile" onclick="navigate('orgs')">Organisations</button>
      <button class="btn btn-ghost btn-sm hide-mobile" onclick="navigate('track')">Suivre un ticket</button>
      
      <!-- Audio Chime Toggle Button -->
      <button class="btn btn-ghost btn-icon" id="soundToggleBtn" onclick="AywaAudio.toggle()" title="Activer / Couper les sons audio" aria-label="Toggle audio chime">
        <svg id="soundIconOn" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
        <svg id="soundIconOff" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none;"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/></svg>
      </button>

      <!-- Notifications Bell -->
      <button class="btn btn-ghost btn-icon" onclick="openNotifPanel()" id="navNotifBtn" style="position:relative;" title="Notifications" aria-label="Notifications">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <span id="navNotifCount" class="hidden" style="position:absolute;top:5px;right:5px;background:var(--rose);color:white;font-size:.65rem;font-weight:700;min-width:16px;height:16px;border-radius:8px;display:grid;place-items:center;padding:0 4px;">0</span>
      </button>

      <button class="btn btn-primary btn-sm" onclick="navigate('orgs')">Prendre un ticket</button>
    </nav>
  </div>
</header>

<!-- BOTTOM NAVIGATION MOBILE -->
<nav class="bottom-nav" id="bottomNav">
  <div class="bottom-nav-inner">
    <button class="bottom-nav-item active" data-route="landing" onclick="navigate('landing')">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
      Accueil
    </button>
    <button class="bottom-nav-item" data-route="orgs" onclick="navigate('orgs')">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg>
      Lieux
    </button>
    <button class="bottom-nav-item" data-route="ticket" onclick="navigate('ticket')" id="bnTicket">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z"/></svg>
      <span id="bnTicketCount" class="count hidden">0</span>
      Ticket
    </button>
    <button class="bottom-nav-item" data-route="host" onclick="navigate('host')">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
      Hôte
    </button>
    <button class="bottom-nav-item" onclick="openNotifPanel()" id="bnNotif">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
      <span id="bnNotifCount" class="count hidden">0</span>
      Alertes
    </button>
  </div>
</nav>

<!-- NOTIFICATIONS DRAWER -->
<aside class="notif-panel" id="notifPanel" aria-hidden="true">
  <div class="notif-head">
    <div style="font-weight:700;font-size:1.05rem;color:var(--slate-950);">Centre de notifications</div>
    <button class="btn btn-ghost btn-sm" onclick="closeNotifPanel()">✕</button>
  </div>
  <div class="notif-list" id="notifList"></div>
</aside>

<!-- TOASTS CONTAINER -->
<div class="toast-container" id="toastContainer" aria-live="polite"></div>

<!-- MODAL OVERLAY -->
<div class="modal-overlay" id="modalOverlay" onclick="if(event.target===this)closeModal()">
  <div class="modal" id="modalContent" role="dialog" aria-modal="true"></div>
</div>

<!-- SIDEBAR OVERLAY -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- MAIN APPLICATION ROUTER VIEWS -->
<main id="app">

  <!-- 1. LANDING VIEW -->
  <section class="view active" id="view-landing">
    <div class="hero">
      <div class="container">
        <div class="hero-grid">
          <div class="hero-content">
            <div class="hero-eyebrow">
              <span class="pulse"></span>
              <span class="small" style="font-weight:700;color:var(--primary);">L'attente change de rythme · v2.0 SaaS</span>
            </div>
            <h1 class="display-xl">Votre tour avance.<br><span class="gradient-text">Votre tour approche.</span></h1>
            <p class="lead">Prenez un ticket instantané, suivez votre rang en direct et présentez-vous au bon moment. Zéro attente immobile.</p>
            <div class="hero-cta">
              <button class="btn btn-primary btn-lg" onclick="navigate('orgs')">
                Prendre un ticket
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
              </button>
              <button class="btn btn-outline btn-lg" onclick="navigate('track')">
                Suivre mon ticket
              </button>
            </div>
            <div class="hero-trust">
              <div><strong>0</strong><span>Compte requis</span></div>
              <div><strong>1</strong><span>Code de suivi</span></div>
              <div><strong>100%</strong><span>Règle FIFO</span></div>
            </div>
          </div>
          
          <div class="hero-visual">
            <div class="hero-preview-card">
              <div class="hpc-top">
                <div class="badge badge-emerald"><span class="dot"></span>File en direct</div>
                <div class="small muted mono">Dakar Plateau</div>
              </div>
              <div class="small muted" style="text-transform:uppercase;letter-spacing:0.08em;font-weight:700;">Votre ticket en cours</div>
              <div class="hpc-ticket">A42</div>
              <div style="font-weight:700;color:var(--slate-800);">Banque Horizon · Caisse Principale</div>
              <div class="hpc-meta">
                <div class="hpc-meta-item">
                  <strong>3ᵉ</strong>
                  <span>Dans la file</span>
                </div>
                <div class="hpc-meta-item" style="border-left:1px solid var(--border-subtle);padding-left:16px;">
                  <strong>~9 min</strong>
                  <span>Estimation</span>
                </div>
                <div class="hpc-meta-item" style="border-left:1px solid var(--border-subtle);padding-left:16px;">
                  <strong style="color:var(--emerald);">Actif</strong>
                  <span>Guichet 2</span>
                </div>
              </div>
              <button class="btn btn-primary btn-sm btn-block" onclick="loadDemoTicket()">
                Tester la démo en direct
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Process Steps -->
    <div class="section">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow">Parcours fluide</span>
          <h2 class="display-lg">Cinq étapes. Zéro attente immobile.</h2>
          <p class="muted">Une architecture conçue pour redonner la liberté de son temps à chaque usager.</p>
        </div>
        <div class="flow-steps">
          <div class="flow-step">
            <div class="flow-step-num">01</div>
            <div class="flow-step-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z"/></svg>
            </div>
            <h3>Prenez</h3>
            <p>Choisissez votre établissement et obtenez immédiatement votre ticket avec code secret.</p>
          </div>
          <div class="flow-step">
            <div class="flow-step-num">02</div>
            <div class="flow-step-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            </div>
            <h3>Suivez</h3>
            <p>Visualisez votre position et l'estimation mise à jour en temps réel sur la jauge GSAP.</p>
          </div>
          <div class="flow-step">
            <div class="flow-step-num">03</div>
            <div class="flow-step-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 8h1a4 4 0 0 1 0 8h-1M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4z"/></svg>
            </div>
            <h3>Vivez</h3>
            <p>Café, travail, déplacements : votre place est strictement garantie dans la file FIFO.</p>
          </div>
          <div class="flow-step">
            <div class="flow-step-num">04</div>
            <div class="flow-step-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/></svg>
            </div>
            <h3>Recevez</h3>
            <p>Une notification automatique vous prévient lorsque votre tour approche.</p>
          </div>
          <div class="flow-step">
            <div class="flow-step-num">05</div>
            <div class="flow-step-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <h3>Venez</h3>
            <p>Présentez-vous directement au guichet assigné, prêt à être immédiatement servi.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Sectors Section (Partout avec vous) -->
    <div class="section" style="padding-top:0;">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow">Partout avec vous</span>
          <h2 class="display-lg">Là où il y a une file, il y a AYWA.</h2>
          <p class="muted">Une solution universelle pensée pour tous les secteurs d'activité.</p>
        </div>
        <div class="orgs-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
          <div class="org-card" onclick="navigate('orgs')">
            <img src="https://images.unsplash.com/photo-1565514020179-026b92b84bb6?auto=format&fit=crop&w=600&q=80" alt="Banques">
            <div class="org-card-content">
              <div class="org-card-top"><span class="org-card-cat">FINANCE</span><span class="org-card-status"><span class="dot"></span>Actif</span></div>
              <div class="org-card-bottom"><h3>Banques</h3><p class="small" style="color:var(--slate-200);">Opérations de caisse, conseillers</p></div>
            </div>
          </div>
          <div class="org-card" onclick="navigate('orgs')">
            <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=600&q=80" alt="Universités">
            <div class="org-card-content">
              <div class="org-card-top"><span class="org-card-cat">ÉDUCATION</span><span class="org-card-status"><span class="dot"></span>Actif</span></div>
              <div class="org-card-bottom"><h3>Universités</h3><p class="small" style="color:var(--slate-200);">Inscriptions, scolarité, retraits</p></div>
            </div>
          </div>
          <div class="org-card" onclick="navigate('orgs')">
            <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=600&q=80" alt="Cliniques">
            <div class="org-card-content">
              <div class="org-card-top"><span class="org-card-cat">SANTÉ</span><span class="org-card-status"><span class="dot"></span>Actif</span></div>
              <div class="org-card-bottom"><h3>Cliniques</h3><p class="small" style="color:var(--slate-200);">Consultations, laboratoire, accueil</p></div>
            </div>
          </div>
          <div class="org-card" onclick="navigate('orgs')">
            <img src="https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=600&q=80" alt="Administrations">
            <div class="org-card-content">
              <div class="org-card-top"><span class="org-card-cat">PUBLIC</span><span class="org-card-status"><span class="dot"></span>Actif</span></div>
              <div class="org-card-bottom"><h3>Administrations</h3><p class="small" style="color:var(--slate-200);">État civil, pièces d'identité</p></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Value Prop Section -->
    <div class="section wa-section">
      <div class="container">
        <div class="wa-grid">
          <div class="wa-visual">
            <div class="wa-img">
              <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=600&q=80" alt="Au travail">
            </div>
            <div class="wa-img">
              <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=600&q=80" alt="Dans un café">
            </div>
          </div>
          <div class="wa-content">
            <span class="eyebrow">Liberté totale</span>
            <h2 class="display-lg" style="margin:var(--sp-2) 0 var(--sp-4);">Votre place avance. Où que vous soyez.</h2>
            <p class="lead" style="margin-bottom:var(--sp-6);">Une file réelle unique, accessible indifféremment en ligne ou via borne sur place selon la règle FIFO.</p>
            <div class="wa-list">
              <div class="wa-item">
                <div class="check"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg></div>
                <div><strong>Aucune application à installer</strong><div class="small muted">Fonctionne instantanément dans n'importe quel navigateur.</div></div>
              </div>
              <div class="wa-item">
                <div class="check"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg></div>
                <div><strong>Suivi en temps réel</strong><div class="small muted">Calcul dynamique de la vitesse réelle des guichetiers.</div></div>
              </div>
              <div class="wa-item">
                <div class="check"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg></div>
                <div><strong>Alertes multicanales intelligentes</strong><div class="small muted">Choix libre entre WhatsApp, SMS ou Email.</div></div>
              </div>
            </div>
            <button class="btn btn-primary btn-lg" onclick="navigate('orgs')" style="margin-top:var(--sp-4);">Découvrir les lieux</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Dark Banner -->
    <div class="section" style="background:var(--slate-950);color:var(--white);text-align:center;">
      <div class="container-narrow">
        <h2 class="display-lg" style="color:var(--white);margin-bottom:var(--sp-3);">Prêt à transformer l'expérience d'attente ?</h2>
        <p style="color:var(--slate-400);font-size:1.1rem;margin-bottom:var(--sp-8);">Prenez un ticket usager, connectez-vous comme hôte d'accueil, guichetier ou administrateur.</p>
        <div class="cluster" style="justify-content:center;">
          <button class="btn btn-primary btn-lg" onclick="navigate('orgs')">Prendre un ticket</button>
          <button class="btn btn-outline btn-lg" style="background:transparent;color:var(--white);border-color:rgba(255,255,255,0.25);" onclick="navigate('host')">Espace Hôte</button>
          <button class="btn btn-outline btn-lg" style="background:transparent;color:var(--white);border-color:rgba(255,255,255,0.25);" onclick="navigate('agent')">Espace Agent Guichet</button>
          <button class="btn btn-outline btn-lg" style="background:transparent;color:var(--white);border-color:rgba(255,255,255,0.25);" onclick="navigate('admin')">Administration</button>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. ORGS DIRECTORY VIEW -->
  <section class="view" id="view-orgs">
    <div class="page-hero">
      <div class="container-narrow">
        <h1 class="display-lg">Où souhaitez-vous être servi ?</h1>
        <p class="muted">Sélectionnez votre établissement et rejoignez la file en un clic.</p>
        <div class="search-wrap">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
          <input type="text" class="input" id="orgSearch" placeholder="Rechercher par nom, service ou catégorie..." oninput="renderOrgs()">
        </div>
        <div class="chips" id="orgChips"></div>
      </div>
    </div>
    <div class="container">
      <div class="orgs-grid" id="orgGrid"></div>
    </div>
  </section>

  <!-- 3. SINGLE ORG VIEW -->
  <section class="view" id="view-org">
    <div class="org-detail-hero">
      <div class="container">
        <div class="breadcrumb">
          <a href="#/orgs" onclick="event.preventDefault();navigate('orgs')">Organisations</a>
          <span class="sep">›</span>
          <span class="current" id="bcOrgName"></span>
        </div>
        <h1 id="orgName" class="display-lg" style="color:var(--white);margin-bottom:var(--sp-2);"></h1>
        <div class="meta cluster" style="color:var(--slate-300);">
          <span id="orgLoc"></span>
          <span class="sep">•</span>
          <span id="orgCat"></span>
          <span class="sep">•</span>
          <span class="badge badge-emerald"><span class="dot"></span>Ouvert</span>
        </div>
      </div>
    </div>
    <div class="container">
      <div style="padding:var(--sp-6) 0 var(--sp-4);">
        <h2 class="display-md">Services disponibles</h2>
        <p class="muted">Chaque service dispose d'une file réelle unique.</p>
      </div>
      <div class="services-list" id="servicesList"></div>
    </div>
  </section>

  <!-- 4. CREATE TICKET VIEW -->
  <section class="view" id="view-create">
    <div class="ticket-scene">
      <div class="container-ticket">
        <div class="breadcrumb" style="margin-bottom:var(--sp-4);">
          <a href="#/orgs" onclick="event.preventDefault();navigate('orgs')">Organisations</a>
          <span class="sep">›</span>
          <a href="#" id="bcCreateOrg" onclick="event.preventDefault();">Organisation</a>
          <span class="sep">›</span>
          <span class="current" style="color:var(--slate-800);">Prendre un ticket</span>
        </div>
      </div>
      <div class="ticket-wrap">
        <div id="createContent"></div>
      </div>
    </div>
  </section>

  <!-- 5. TICKET TRACKING VIEW -->
  <section class="view" id="view-ticket">
    <div class="ticket-scene">
      <div class="ticket-wrap" id="ticketContent"></div>
    </div>
  </section>

  <!-- 6. LOOKUP TRACK VIEW -->
  <section class="view" id="view-track">
    <div class="state-scene">
      <div class="state-card" style="text-align:left;">
        <div class="brand" style="justify-content:center;margin-bottom:var(--sp-6);">
          <div class="brand-mark">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/></svg>
          </div>
          <div class="brand-name">ayw<em>a</em> <span class="brand-badge">PRO</span></div>
        </div>
        <h2 style="font-size:1.6rem;font-weight:800;color:var(--slate-950);text-align:center;">Retrouver mon ticket</h2>
        <p class="muted" style="text-align:center;margin-bottom:var(--sp-6);">Saisissez votre code unique de suivi reçu lors de la réservation.</p>
        <div class="field" style="margin-bottom:var(--sp-4);">
          <label>Code de suivi</label>
          <input type="text" class="input mono" id="trackCodeInput" placeholder="AYWA-A42-X7P" style="text-transform:uppercase;letter-spacing:0.1em;text-align:center;font-size:1.15rem;font-weight:700;">
          <div class="hint" style="text-align:center;">Exemple : AYWA-A42-X7P</div>
        </div>
        <button class="btn btn-primary btn-block btn-lg" onclick="lookupTicket()">Accéder à mon ticket</button>
        <button class="btn btn-ghost btn-block mt-4" onclick="navigate('landing')" style="margin-top:12px;">← Retour à l'accueil</button>
        <div style="margin-top:24px;padding-top:16px;border-top:1px solid var(--border-subtle);text-align:center;">
          <span class="small muted">Démo rapide :</span>
          <button class="btn btn-ghost btn-sm" onclick="loadDemoTicket()" style="color:var(--primary);font-weight:700;">Charger le ticket démo A42</button>
        </div>
      </div>
    </div>
  </section>

  <!-- 7. CALLED VIEW -->
  <section class="view" id="view-called">
    <div class="state-scene called">
      <div class="state-card">
        <div class="state-icon called">
          <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        </div>
        <div class="badge badge-rose" style="margin-bottom:12px;"><span class="dot"></span>APPEL EN COURS</div>
        <h2 style="font-size:2rem;font-weight:800;color:var(--slate-950);">C'est votre tour !</h2>
        <div class="state-num" id="calledNum">A42</div>
        <p id="calledService" class="lead" style="font-weight:600;color:var(--slate-800);margin-bottom:16px;">Présentez-vous immédiatement au Guichet Conseiller.</p>
        <div class="countdown" id="calledCountdown">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          <span id="countdownText">5:00 pour vous présenter</span>
        </div>
        <div class="cluster" style="justify-content:center;gap:14px;">
          <button class="btn btn-emerald btn-lg" onclick="markPresent()">✓ Je suis présent au guichet</button>
          <button class="btn btn-outline btn-lg" onclick="markCannotCome()">Je ne peux pas venir</button>
        </div>
      </div>
    </div>
  </section>

  <!-- 8. LOST VIEW -->
  <section class="view" id="view-lost">
    <div class="state-scene lost">
      <div class="state-card">
        <div class="state-icon lost">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
        </div>
        <h2 style="font-size:1.8rem;font-weight:800;color:var(--slate-900);">Votre tour est passé</h2>
        <div class="state-num" id="lostNum" style="color:var(--slate-400);text-decoration:line-through;">A42</div>
        <p class="muted" style="margin-bottom:24px;">Le délai de présence est écoulé. Conformément à la règle FIFO, vous pouvez reprendre immédiatement un nouveau ticket placé en fin de file.</p>
        <div class="cluster" style="justify-content:center;gap:12px;">
          <button class="btn btn-primary btn-lg" onclick="retakeTicket()">Prendre un nouveau ticket</button>
          <button class="btn btn-outline btn-lg" onclick="navigate('landing')">Retour à l'accueil</button>
        </div>
      </div>
    </div>
  </section>

  <!-- 9. SERVED VIEW -->
  <section class="view" id="view-served">
    <div class="state-scene served">
      <div class="state-card">
        <div class="state-icon served">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>
        </div>
        <h2 style="font-size:1.85rem;font-weight:800;color:var(--slate-900);">Vous avez été servi</h2>
        <div class="state-num" id="servedNum" style="color:var(--emerald);">A42</div>
        <p class="lead" style="margin-bottom:24px;">Merci d'avoir fait confiance à AYWA. Votre avis nous intéresse :</p>
        <div class="cluster" style="justify-content:center;font-size:1.5rem;color:#F59E0B;margin-bottom:28px;cursor:pointer;">
          ★ ★ ★ ★ ★
        </div>
        <div class="cluster" style="justify-content:center;gap:12px;">
          <button class="btn btn-primary btn-lg" onclick="navigate('landing')">Terminer</button>
          <button class="btn btn-outline btn-lg" onclick="navigate('orgs')">Nouveau ticket</button>
        </div>
      </div>
    </div>
  </section>

  <!-- 10. HOST LOGIN VIEW (NEW) -->
  <section class="view" id="view-host-login">
    <div class="state-scene">
      <div class="state-card" style="text-align:left;">
        <div class="brand" style="justify-content:center;margin-bottom:var(--sp-6);">
          <div class="brand-mark">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/></svg>
          </div>
          <div class="brand-name">ayw<em>a</em> <span class="brand-badge" style="background:#0EA5E9;color:white;">HÔTE</span></div>
        </div>
        <h2 style="font-size:1.6rem;font-weight:800;color:var(--slate-950);text-align:center;">Espace Hôte d'accueil</h2>
        <p class="muted" style="text-align:center;margin-bottom:var(--sp-6);">Accueil des usagers, émission de tickets sur place et scan QR code.</p>
        <div class="field" style="margin-bottom:16px;">
          <label>Email de l'hôte</label>
          <input type="email" class="input" id="hostEmail" value="hote@horizon.aywa">
        </div>
        <div class="field" style="margin-bottom:24px;">
          <label>Mot de passe</label>
          <input type="password" class="input" id="hostPassword" value="demo1234">
        </div>
        <button class="btn btn-primary btn-block btn-lg" onclick="hostLogin()">Connexion au poste d'accueil</button>
        <div style="margin-top:20px;padding:12px;background:var(--slate-50);border-radius:var(--radius-md);text-align:center;">
          <span class="small muted">Compte démo pré-rempli : <strong>hote@horizon.aywa</strong></span>
        </div>
      </div>
    </div>
  </section>

  <!-- 11. HOST WORKSTATION VIEW (NEW) -->
  <section class="view" id="view-host">
    <div class="shell">
      <aside class="sidebar" id="hostSidebar">
        <div class="brand" onclick="navigate('landing')" style="margin-bottom:20px;">
          <div class="brand-mark">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/></svg>
          </div>
          <div class="brand-name">ayw<em>a</em> <span class="brand-badge" style="background:#0EA5E9;color:white;">HÔTE</span></div>
        </div>
        <div class="sidebar-user">
          <div class="name">Fatou Diagne</div>
          <div class="role">Hôte d'accueil · Banque Horizon (Plateau)</div>
        </div>
        <div class="side-section">
          <div class="side-label">Accueil & Borne</div>
          <div class="side-link active" data-host-tab="queue" onclick="hostNav('queue')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            État de la file (Direct)
            <span class="badge badge-primary" id="hostQueueBadge">0</span>
          </div>
          <div class="side-link" data-host-tab="onsite" onclick="hostNav('onsite')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z"/></svg>
            Prendre ticket sur place
          </div>
          <div class="side-link" data-host-tab="scan" onclick="hostNav('scan')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><circle cx="12" cy="12" r="3"/></svg>
            Scanner un QR code
          </div>
        </div>
        <div style="margin-top:auto;padding-top:16px;border-top:1px solid var(--border-subtle);">
          <button class="btn btn-ghost btn-sm btn-block" onclick="logout()" style="justify-content:flex-start;color:var(--rose);">Déconnexion</button>
        </div>
      </aside>

      <main class="main-panel">
        <div class="panel-head">
          <div>
            <h1 id="hostTitle">État de la file d'attente</h1>
            <p class="muted" id="hostSub">Banque Horizon — Site Plateau (Lecture seule)</p>
          </div>
          <div class="cluster">
            <button class="btn btn-primary btn-sm" onclick="hostNav('onsite')">
              + Émettre un ticket sur place
            </button>
          </div>
        </div>
        <div id="hostContent"></div>
      </main>
    </div>
  </section>

  <!-- 12. AGENT LOGIN VIEW -->
  <section class="view" id="view-agent-login">
    <div class="state-scene">
      <div class="state-card" style="text-align:left;">
        <div class="brand" style="justify-content:center;margin-bottom:var(--sp-6);">
          <div class="brand-mark">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/></svg>
          </div>
          <div class="brand-name">ayw<em>a</em> <span class="brand-badge">AGENT</span></div>
        </div>
        <h2 style="font-size:1.6rem;font-weight:800;color:var(--slate-950);text-align:center;">Poste Guichetier</h2>
        <p class="muted" style="text-align:center;margin-bottom:var(--sp-6);">Pilotage de file et prise en charge des usagers.</p>
        <div class="field" style="margin-bottom:16px;">
          <label>Email professionnel</label>
          <input type="email" class="input" id="agentEmail" value="agent@horizon.aywa">
        </div>
        <div class="field" style="margin-bottom:24px;">
          <label>Mot de passe</label>
          <input type="password" class="input" id="agentPassword" value="demo1234">
        </div>
        <button class="btn btn-primary btn-block btn-lg" onclick="agentLogin()">Connexion au guichet</button>
        <div style="margin-top:20px;padding:12px;background:var(--slate-50);border-radius:var(--radius-md);text-align:center;">
          <span class="small muted">Compte démo pré-rempli : <strong>agent@horizon.aywa</strong></span>
        </div>
      </div>
    </div>
  </section>

  <!-- 13. AGENT WORKSTATION VIEW -->
  <section class="view" id="view-agent">
    <div class="shell">
      <aside class="sidebar" id="agentSidebar">
        <div class="brand" onclick="navigate('landing')" style="margin-bottom:20px;">
          <div class="brand-mark">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/></svg>
          </div>
          <div class="brand-name">ayw<em>a</em> <span class="brand-badge">AGENT</span></div>
        </div>
        <div class="sidebar-user">
          <div class="name">Aminata Diop</div>
          <div class="role">Guichet 2 · Banque Horizon (Plateau)</div>
        </div>
        <div class="side-section">
          <div class="side-label">Opérations Guichet</div>
          <div class="side-link active" data-page="dashboard" onclick="agentNav('dashboard')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            Poste d'appel
          </div>
          <div class="side-link" data-page="queue" onclick="agentNav('queue')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            File en direct
            <span class="badge badge-primary" id="agentQueueBadge">0</span>
          </div>
          <div class="side-link" data-page="tickets" onclick="agentNav('tickets')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z"/></svg>
            Tickets du jour
          </div>
          <div class="side-link" data-page="stats" onclick="agentNav('stats')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            Statistiques
          </div>
        </div>
        <div class="side-section">
          <div class="side-label">Organisation</div>
          <div class="side-link" data-page="services" onclick="agentNav('services')">Services & Guichets</div>
          <div class="side-link" data-page="agents" onclick="agentNav('agents')">Hôtes & Agents</div>
          <div class="side-link" data-page="settings" onclick="agentNav('settings')">Paramètres & Seuils</div>
        </div>
        <div style="margin-top:auto;padding-top:16px;border-top:1px solid var(--border-subtle);">
          <button class="btn btn-ghost btn-sm btn-block" onclick="logout()" style="justify-content:flex-start;color:var(--rose);">Déconnexion</button>
        </div>
      </aside>
      
      <main class="main-panel">
        <div class="panel-head">
          <div>
            <h1 id="agentTitle">Poste d'appel</h1>
            <p class="muted" id="agentSub">Guichet 2 — Service Conseiller</p>
          </div>
          <div class="cluster">
            <button class="btn btn-emerald btn-sm" onclick="openModal('onsite')">
              + Ticket Borne (Sur place)
            </button>
          </div>
        </div>
        <div id="agentContent"></div>
      </main>
    </div>
  </section>

  <!-- 14. ADMIN LOGIN VIEW -->
  <section class="view" id="view-admin-login">
    <div class="state-scene">
      <div class="state-card" style="text-align:left;">
        <div class="brand" style="justify-content:center;margin-bottom:var(--sp-6);">
          <div class="brand-mark">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/></svg>
          </div>
          <div class="brand-name">ayw<em>a</em> <span class="brand-badge" style="background:#0F172A;color:white;">SUPERVISION</span></div>
        </div>
        <h2 style="font-size:1.6rem;font-weight:800;color:var(--slate-950);text-align:center;">Administration Centrale</h2>
        <p class="muted" style="text-align:center;margin-bottom:var(--sp-6);">Supervision des organisations, guichets et métriques.</p>
        <div class="field" style="margin-bottom:16px;">
          <label>Email administrateur</label>
          <input type="email" class="input" id="adminEmail" value="admin@aywa.app">
        </div>
        <div class="field" style="margin-bottom:24px;">
          <label>Mot de passe</label>
          <input type="password" class="input" id="adminPassword" value="admin1234">
        </div>
        <button class="btn btn-primary btn-block btn-lg" onclick="adminLogin()">Connexion Superviseur</button>
      </div>
    </div>
  </section>

  <!-- 15. ADMIN SUPERVISION VIEW -->
  <section class="view" id="view-admin">
    <div class="shell">
      <aside class="sidebar" id="adminSidebar">
        <div class="brand" onclick="navigate('landing')" style="margin-bottom:20px;">
          <div class="brand-mark">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/></svg>
          </div>
          <div class="brand-name">ayw<em>a</em> <span class="brand-badge" style="background:#0F172A;color:white;">ADMIN</span></div>
        </div>
        <div class="sidebar-user">
          <div class="name">Moussa Ndoye</div>
          <div class="role">Super-administrateur AYWA</div>
        </div>
        <div class="side-section">
          <div class="side-label">Supervision Globale</div>
          <div class="side-link active" data-page="dashboard" onclick="adminNav('dashboard')">Vue d'ensemble</div>
          <div class="side-link" data-page="orgs" onclick="adminNav('orgs')">Organisations</div>
          <div class="side-link" data-page="agents" onclick="adminNav('agents')">Comptes Utilisateurs</div>
          <div class="side-link" data-page="activity" onclick="adminNav('activity')">Flux d'activité</div>
          <div class="side-link" data-page="audit" onclick="adminNav('audit')">Journal d'audit</div>
        </div>
        <div style="margin-top:auto;padding-top:16px;border-top:1px solid var(--border-subtle);">
          <button class="btn btn-ghost btn-sm btn-block" onclick="logout()" style="justify-content:flex-start;color:var(--rose);">Déconnexion</button>
        </div>
      </aside>
      
      <main class="main-panel">
        <div class="panel-head">
          <div>
            <h1 id="adminTitle">Supervision Plateforme</h1>
            <p class="muted" id="adminSub">Indicateurs temps réel de l'ensemble du réseau</p>
          </div>
        </div>
        <div id="adminContent"></div>
      </main>
    </div>
  </section>

</main>


  <script>
// ============================================================================
// AYWA PRO - CORE JAVASCRIPT APPLICATION ENGINE
// Compliant with docs/cahier-des-charges.md (Usager, Hôte, Agent, Admin)
// ============================================================================

const STORAGE_KEY = 'aywa_store_v2';

// --- Web Audio API Synthesizer (Zero-dependency acoustic chimes) ---
const AywaAudio = {
  ctx: null,
  muted: false,
  init() {
    if (!this.ctx && typeof AudioContext !== 'undefined') {
      try {
        this.ctx = new (window.AudioContext || window.webkitAudioContext)();
      } catch (e) {}
    }
  },
  toggle() {
    this.muted = !this.muted;
    const iconOn = document.getElementById('soundIconOn');
    const iconOff = document.getElementById('soundIconOff');
    if (iconOn && iconOff) {
      iconOn.style.display = this.muted ? 'none' : 'block';
      iconOff.style.display = this.muted ? 'block' : 'none';
    }
    toast('info', this.muted ? 'Sons désactivés' : 'Sons activés', this.muted ? 'Carillons d\'appel coupés.' : 'Carillons d\'appel actifs.');
    if (!this.muted) this.playTone(523.25, 0.1, 'sine');
  },
  playTone(freq, duration = 0.2, type = 'sine', startTime = 0, gainVal = 0.15) {
    if (this.muted) return;
    try {
      this.init();
      if (!this.ctx) return;
      if (this.ctx.state === 'suspended') this.ctx.resume();
      const osc = this.ctx.createOscillator();
      const gain = this.ctx.createGain();
      osc.type = type;
      osc.frequency.setValueAtTime(freq, this.ctx.currentTime + startTime);
      gain.gain.setValueAtTime(gainVal, this.ctx.currentTime + startTime);
      gain.gain.exponentialRampToValueAtTime(0.0001, this.ctx.currentTime + startTime + duration);
      osc.connect(gain);
      gain.connect(this.ctx.destination);
      osc.start(this.ctx.currentTime + startTime);
      osc.stop(this.ctx.currentTime + startTime + duration);
    } catch (e) {}
  },
  playChime() {
    // 3-note harmonic announcement chime (C5 -> E5 -> G5)
    if (this.muted) return;
    this.playTone(523.25, 0.45, 'sine', 0, 0.16);
    this.playTone(659.25, 0.45, 'sine', 0.18, 0.16);
    this.playTone(783.99, 0.65, 'sine', 0.36, 0.18);
  },
  playSuccess() {
    if (this.muted) return;
    this.playTone(587.33, 0.2, 'sine', 0, 0.14);
    this.playTone(880.00, 0.35, 'sine', 0.14, 0.16);
  },
  playAlert() {
    if (this.muted) return;
    this.playTone(698.46, 0.25, 'triangle', 0, 0.18);
    this.playTone(880.00, 0.35, 'triangle', 0.2, 0.2);
  },
  playClick() {
    if (this.muted) return;
    this.playTone(900, 0.04, 'sine', 0, 0.06);
  }
};

// --- GSAP Animation Helpers with graceful fallbacks ---
function animateView(viewEl) {
  if (typeof gsap !== 'undefined' && viewEl) {
    gsap.fromTo(viewEl, { opacity: 0, y: 12 }, { opacity: 1, y: 0, duration: 0.32, ease: 'power2.out' });
  }
}

function animateGauge(circleEl, percent) {
  if (!circleEl) return;
  const circumference = 364.4; // 2 * PI * 58
  const offset = Math.max(0, Math.min(circumference, circumference - (percent / 100) * circumference));
  if (typeof gsap !== 'undefined') {
    gsap.to(circleEl, { strokeDashoffset: offset, duration: 0.8, ease: 'power2.out' });
  } else {
    circleEl.style.strokeDashoffset = offset;
  }
}

// --- Default Data Store ---
const DEFAULT_STORE = {
  organizations: [
    { id: 'horizon', name: 'Banque Horizon', cat: 'Banque', loc: 'Dakar Plateau', open: true,
      img: 'https://images.unsplash.com/photo-1541354329998-f4d9a9f9297f?auto=format&fit=crop&w=800&q=80',
      establishments: [{ id: 'main', name: 'Siège Plateau' }, { id: 'almadies', name: 'Agence Almadies' }],
      services: [
        { id: 'caisse', name: 'Caisse & Versements', avg: 6 },
        { id: 'ouverture', name: 'Ouverture de compte', avg: 12 },
        { id: 'conseiller', name: 'Conseiller clientèle', avg: 15 }
      ]
    },
    { id: 'centrale', name: 'Université Centrale', cat: 'Université', loc: 'Campus Principal', open: true,
      img: 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=800&q=80',
      establishments: [{ id: 'campus', name: 'Campus principal' }],
      services: [
        { id: 'inscription', name: 'Inscription administrative', avg: 8 },
        { id: 'scolarite', name: 'Scolarité & Examens', avg: 5 },
        { id: 'retrait', name: 'Retrait de diplômes', avg: 3 }
      ]
    },
    { id: 'orange', name: 'Orange Services', cat: 'Télécom', loc: 'Dakar Médina', open: true,
      img: 'https://images.unsplash.com/photo-1614064641938-3bbee52942c7?auto=format&fit=crop&w=800&q=80',
      establishments: [{ id: 'main', name: 'Agence Médina' }],
      services: [
        { id: 'accueil', name: 'Accueil & Renseignements', avg: 7 },
        { id: 'sim', name: 'Changement carte SIM & E-SIM', avg: 4 },
        { id: 'reclamation', name: 'Réclamations & Facturation', avg: 10 }
      ]
    },
    { id: 'mairie', name: 'Mairie de Dakar', cat: 'Administration', loc: 'Hôtel de Ville', open: true,
      img: 'https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=800&q=80',
      establishments: [{ id: 'hotel', name: 'Hôtel de ville' }],
      services: [
        { id: 'etat-civil', name: 'État civil & Naissances', avg: 9 },
        { id: 'docs', name: 'Légalisation & Documents', avg: 11 }
      ]
    },
    { id: 'nova', name: 'Clinique Nova', cat: 'Santé', loc: 'Almadies', open: true,
      img: 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=800&q=80',
      establishments: [{ id: 'main', name: 'Site principal' }],
      services: [
        { id: 'consultation', name: 'Consultations générales', avg: 18 },
        { id: 'accueil', name: 'Admissions & Formalités', avg: 4 },
        { id: 'labo', name: 'Laboratoire d\'analyses', avg: 6 }
      ]
    },
    { id: 'tech', name: 'Tech Store Dakar', cat: 'Commerce', loc: 'Point E', open: true,
      img: 'https://images.unsplash.com/photo-1531259683007-016a7b628f3e?auto=format&fit=crop&w=800&q=80',
      establishments: [{ id: 'main', name: 'Boutique Point E' }],
      services: [
        { id: 'vente', name: 'Conseil & Vente appareils', avg: 8 },
        { id: 'sav', name: 'SAV & Diagnostic technique', avg: 15 }
      ]
    },
    { id: 'auto', name: 'Auto Service Express', cat: 'Automobile', loc: 'Zone Industrielle', open: true,
      img: 'https://images.unsplash.com/photo-1486754765639-307833534371?auto=format&fit=crop&w=800&q=80',
      establishments: [{ id: 'garage', name: 'Atelier Central' }],
      services: [
        { id: 'accueil', name: 'Prise en charge véhicule', avg: 10 },
        { id: 'atelier', name: 'Vidange & Contrôle express', avg: 25 }
      ]
    }
  ],
  queues: {},
  counters: {},
  myTickets: {},
  notifications: [],
  agent: {
    currentUser: 'Aminata Diop',
    currentTicket: null,
    settings: { queueName: 'File Conseiller', presenceDelay: 5, thresholds: [20, 5, 2] },
    stats: { served: 124, absent: 8 }
  },
  host: {
    currentUser: 'Fatou Diagne',
    orgId: 'horizon',
    etabId: 'main'
  },
  audit: [
    { id: 1, who: 'Aminata Diop (Agent)', action: 'Appel de ticket', target: 'A41', time: Date.now() - 45000 },
    { id: 2, who: 'Fatou Diagne (Hôte)', action: 'Création ticket sur place', target: 'A40', time: Date.now() - 180000 },
    { id: 3, who: 'Système', action: 'Validation de présence par QR code', target: 'A39', time: Date.now() - 360000 },
    { id: 4, who: 'Aminata Diop (Agent)', action: 'Fin de prise en charge', target: 'A38', time: Date.now() - 600000 }
  ]
};

function seedQueue(prefix, start, count) {
  const tickets = [];
  for (let i = 0; i < count; i++) {
    const n = start + i;
    tickets.push({
      id: `${prefix}${n}`,
      number: `${prefix}${n}`,
      code: generateCode(prefix, n),
      source: i % 2 === 0 ? 'online' : 'onsite',
      status: 'waiting',
      joinedAt: Date.now() - (count - i) * 60000,
      checkedIn: i % 3 === 0,
      serviceTime: null
    });
  }
  return tickets;
}

function generateCode(prefix, n) {
  const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
  let r = '';
  for (let i = 0; i < 3; i++) r += chars[Math.floor(Math.random() * chars.length)];
  return `AYWA-${prefix}${n}-${r}`;
}

// Initialise queues and counters for all default orgs and services
(function initDefaultQueues() {
  const defaults = {
    'horizon:caisse': 8, 'horizon:ouverture': 4, 'horizon:conseiller': 25,
    'centrale:inscription': 23, 'centrale:scolarite': 11, 'centrale:retrait': 6,
    'orange:accueil': 14, 'orange:sim': 5, 'orange:reclamation': 9,
    'mairie:etat-civil': 31, 'mairie:docs': 18,
    'nova:consultation': 7, 'nova:accueil': 3, 'nova:labo': 12,
    'tech:vente': 5, 'tech:sav': 2,
    'auto:accueil': 4, 'auto:atelier': 6
  };
  for (const k in defaults) {
    const count = defaults[k];
    DEFAULT_STORE.queues[k] = seedQueue('A', 1, count);
    DEFAULT_STORE.counters[k] = count + 1;
  }
})();

let store;
try {
  const saved = typeof localStorage !== 'undefined' ? localStorage.getItem(STORAGE_KEY) : null;
  store = saved ? JSON.parse(saved) : JSON.parse(JSON.stringify(DEFAULT_STORE));
  for (const k in DEFAULT_STORE) {
    if (!(k in store)) store[k] = DEFAULT_STORE[k];
  }
} catch (e) {
  store = JSON.parse(JSON.stringify(DEFAULT_STORE));
}

function saveStore() {
  try {
    if (typeof localStorage !== 'undefined') {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(store));
    }
  } catch (e) {}
}

function resetStore() {
  store = JSON.parse(JSON.stringify(DEFAULT_STORE));
  saveStore();
  navigate('landing');
  toast('success', 'Plateforme réinitialisée', 'Toutes les files de démonstration ont été rechargées.');
}

// --- Store Helper Functions ---
function queueKey(orgId, serviceId) { return `${orgId}:${serviceId}`; }
function myTicketKey(orgId, serviceId) { return `${orgId}:${serviceId}`; }

function getQueue(orgId, serviceId) {
  const k = queueKey(orgId, serviceId);
  if (!store.queues[k]) store.queues[k] = [];
  return store.queues[k];
}

function getActiveTickets(orgId, serviceId) {
  return getQueue(orgId, serviceId).filter(t => ['waiting', 'called', 'serving'].includes(t.status));
}

function getPosition(orgId, serviceId, ticketId) {
  const active = getActiveTickets(orgId, serviceId);
  const idx = active.findIndex(t => t.id === ticketId);
  return idx === -1 ? null : idx + 1;
}

function getEstimate(orgId, serviceId, ticketId) {
  const org = store.organizations.find(o => o.id === orgId);
  const svc = org?.services.find(s => s.id === serviceId);
  if (!svc) return 0;
  const pos = getPosition(orgId, serviceId, ticketId);
  if (pos === null) return 0;
  return (pos - 1) * svc.avg;
}

function getNextNumber(orgId, serviceId) {
  const k = queueKey(orgId, serviceId);
  if (!store.counters[k]) store.counters[k] = 1;
  const n = store.counters[k];
  store.counters[k] = n + 1;
  return `A${n}`;
}

function createTicket(orgId, serviceId, source = 'online', extra = {}) {
  const number = getNextNumber(orgId, serviceId);
  const ticket = {
    id: number,
    number,
    code: generateCode('A', number.substring(1)),
    source, // 'online' or 'onsite'
    name: extra.name || '',
    contact: extra.contact || '',
    channel: extra.channel || 'email',
    status: 'waiting',
    joinedAt: Date.now(),
    checkedIn: source === 'onsite',
    checkedInAt: source === 'onsite' ? Date.now() : null,
    serviceTime: null
  };
  getQueue(orgId, serviceId).push(ticket);
  saveStore();
  return ticket;
}

function addNotification(type, title, text, orgId, serviceId, ticketId) {
  const notif = {
    id: Date.now() + Math.random(),
    type,
    title,
    text,
    orgId,
    serviceId,
    ticketId,
    time: Date.now(),
    read: false
  };
  store.notifications.unshift(notif);
  if (store.notifications.length > 60) store.notifications.pop();
  saveStore();
  renderNotifCounts();
  showToast(type === 'urgent' ? 'warn' : type === 'success' ? 'success' : 'info', title, text);
  return notif;
}

function addAudit(who, action, target) {
  store.audit.unshift({
    id: Date.now() + Math.random(),
    who,
    action,
    target: target || '—',
    time: Date.now()
  });
  if (store.audit.length > 150) store.audit.pop();
  saveStore();
}

// --- Application Router (15 Routes) ---
const routes = {
  'landing': 'view-landing',
  'orgs': 'view-orgs',
  'org': 'view-org',
  'create': 'view-create',
  'ticket': 'view-ticket',
  'track': 'view-track',
  'called': 'view-called',
  'lost': 'view-lost',
  'served': 'view-served',
  'host-login': 'view-host-login',
  'host': 'view-host',
  'agent-login': 'view-agent-login',
  'agent': 'view-agent',
  'admin-login': 'view-admin-login',
  'admin': 'view-admin'
};

let currentRoute = 'landing';
let routeParams = {};

function navigate(route, params = {}) {
  currentRoute = route;
  routeParams = params;
  let hash = '#/' + route;
  if (params.orgId) hash += '/' + params.orgId;
  if (params.serviceId) hash += '/' + params.serviceId;
  if (params.ticketId) hash += '/' + params.ticketId;
  if (typeof location !== 'undefined' && location.hash !== hash) {
    history.pushState({ route, params }, '', hash);
  }
  render();
  if (typeof window !== 'undefined') {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
}

function parseHash() {
  if (typeof location === 'undefined') return { route: 'landing', params: {} };
  const hash = location.hash.replace(/^#\/?/, '');
  const parts = hash.split('/').filter(Boolean);
  const route = parts[0] || 'landing';
  const params = {};
  if (parts[1]) params.orgId = parts[1];
  if (parts[2]) params.serviceId = parts[2];
  if (parts[3]) params.ticketId = parts[3];
  return { route: routes[route] ? route : 'landing', params };
}

if (typeof window !== 'undefined') {
  window.addEventListener('popstate', () => {
    const parsed = parseHash();
    currentRoute = parsed.route;
    routeParams = parsed.params;
    render();
  });
}

function updateRolePills() {
  const userPill = document.getElementById('rolePillUser');
  const hostPill = document.getElementById('rolePillHost');
  const agentPill = document.getElementById('rolePillAgent');
  const adminPill = document.getElementById('rolePillAdmin');

  const isUser = ['landing', 'orgs', 'org', 'create', 'ticket', 'track', 'called', 'lost', 'served'].includes(currentRoute);
  const isHost = ['host-login', 'host'].includes(currentRoute);
  const isAgent = ['agent-login', 'agent'].includes(currentRoute);
  const isAdmin = ['admin-login', 'admin'].includes(currentRoute);

  if (userPill) userPill.classList.toggle('active', isUser);
  if (hostPill) hostPill.classList.toggle('active', isHost);
  if (agentPill) agentPill.classList.toggle('active', isAgent);
  if (adminPill) adminPill.classList.toggle('active', isAdmin);
}

function render() {
  if (typeof document === 'undefined') return;
  const targetId = routes[currentRoute] || 'view-landing';

  document.querySelectorAll('.view').forEach(el => {
    if (el.id === targetId) {
      el.classList.add('active');
      animateView(el);
    } else {
      el.classList.remove('active');
    }
  });

  // Topbar and role pill updates
  updateRolePills();

  // Bottom navigation updates
  document.querySelectorAll('.bottom-nav-item').forEach(el => {
    el.classList.toggle('active', el.dataset ? el.dataset.route === currentRoute : el.getAttribute('data-route') === currentRoute);
  });

  // Active tickets badge count
  const activeCount = Object.keys(store.myTickets).filter(k => {
    const ref = store.myTickets[k];
    const ticket = getQueue(ref.orgId, ref.serviceId).find(t => t.id === ref.ticketId);
    return ticket && ['waiting', 'called', 'serving'].includes(ticket.status);
  }).length;
  const bnCount = document.getElementById('bnTicketCount');
  if (bnCount) {
    if (activeCount > 0) {
      bnCount.textContent = activeCount;
      bnCount.classList.remove('hidden');
    } else {
      bnCount.classList.add('hidden');
    }
  }

  renderNotifCounts();

  // Route-specific renderers
  if (currentRoute === 'orgs') renderOrgs();
  if (currentRoute === 'org') renderOrg();
  if (currentRoute === 'create') renderCreate();
  if (currentRoute === 'ticket') renderTicket();
  if (currentRoute === 'called') renderCalled();
  if (currentRoute === 'lost') renderLost();
  if (currentRoute === 'served') renderServed();
  if (currentRoute === 'host') renderHost();
  if (currentRoute === 'agent') renderAgent();
  if (currentRoute === 'admin') renderAdmin();
}

function renderNotifCounts() {
  if (typeof document === 'undefined') return;
  const unread = store.notifications.filter(n => !n.read).length;
  ['navNotifCount', 'bnNotifCount'].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    if (unread > 0) {
      el.textContent = unread > 9 ? '9+' : unread;
      el.classList.remove('hidden');
    } else {
      el.classList.add('hidden');
    }
  });
}

// ============================================================================
// USAGER (CITIZEN / USER) JOURNEY
// ============================================================================

let orgFilter = 'Tous';
const categories = ['Tous', 'Banque', 'Université', 'Télécom', 'Administration', 'Santé', 'Commerce', 'Automobile'];

function renderOrgs() {
  const searchInput = document.getElementById('orgSearch');
  const q = (searchInput ? searchInput.value : '').toLowerCase().trim();
  const chips = document.getElementById('orgChips');
  const grid = document.getElementById('orgGrid');
  if (!chips || !grid) return;

  chips.innerHTML = categories.map(c => `
    <button class="chip ${orgFilter === c ? 'active' : ''}" onclick="setOrgFilter('${c}')">
      ${c}
    </button>
  `).join('');

  const filtered = store.organizations.filter(o => {
    const matchCat = orgFilter === 'Tous' || o.cat === orgFilter;
    const matchSearch = !q || o.name.toLowerCase().includes(q) || o.cat.toLowerCase().includes(q) || o.loc.toLowerCase().includes(q);
    return matchCat && matchSearch;
  });

  if (filtered.length === 0) {
    grid.innerHTML = `
      <div class="empty" style="grid-column: 1 / -1; padding: 48px 24px;">
        <div class="empty-icon">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>
          </svg>
        </div>
        <h3 style="font-size:1.25rem;font-weight:700;margin-top:12px;">Aucun établissement trouvé</h3>
        <p class="muted">Essayez d'ajuster votre recherche ou filtre thématique.</p>
        <button class="btn btn-outline btn-sm mt-4" onclick="setOrgFilter('Tous')">Réinitialiser les filtres</button>
      </div>`;
    return;
  }

  grid.innerHTML = filtered.map(o => {
    const totalWait = o.services.reduce((s, svc) => s + getActiveTickets(o.id, svc.id).length, 0);
    const avgWait = o.services.length > 0 ? Math.round(o.services.reduce((s, svc) => s + svc.avg, 0) / o.services.length) : 0;
    return `
      <div class="org-card" onclick="openOrg('${o.id}')" role="button" tabindex="0" aria-label="Consulter ${o.name}">
        <img src="${o.img}" alt="${o.name}" onerror="this.style.display='none'">
        <div class="org-card-content">
          <div class="org-card-top">
            <span class="org-card-cat">${o.cat}</span>
            <span class="org-card-status ${o.open ? '' : 'closed'}">
              <span class="dot"></span>${o.open ? 'Ouvert' : 'Fermé'}
            </span>
          </div>
          <div class="org-card-bottom">
            <h3>${o.name}</h3>
            <div class="org-card-loc">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
              </svg>
              ${o.loc}
            </div>
            <div class="org-card-stats">
              <div><strong>${o.services.length}</strong><span>Services</span></div>
              <div><strong>${totalWait}</strong><span>En attente</span></div>
              <div><strong>~${avgWait}<small style="font-size:.7rem;font-weight:400;margin-left:2px;">min</small></strong><span>Moyenne</span></div>
            </div>
          </div>
        </div>
      </div>
    `;
  }).join('');
}

function setOrgFilter(c) {
  orgFilter = c;
  renderOrgs();
}

function openOrg(id) {
  navigate('org', { orgId: id });
}

function renderOrg() {
  const org = store.organizations.find(o => o.id === routeParams.orgId);
  if (!org) { navigate('orgs'); return; }

  const bcEl = document.getElementById('bcOrgName');
  const nameEl = document.getElementById('orgName');
  const locEl = document.getElementById('orgLoc');
  const catEl = document.getElementById('orgCat');
  const list = document.getElementById('servicesList');

  if (bcEl) bcEl.textContent = org.name;
  if (nameEl) nameEl.textContent = org.name;
  if (locEl) locEl.textContent = org.loc;
  if (catEl) catEl.textContent = org.cat;
  if (!list) return;

  list.innerHTML = org.services.map(svc => {
    const active = getActiveTickets(org.id, svc.id).length;
    const estimate = active * svc.avg;
    const myTicket = store.myTickets[myTicketKey(org.id, svc.id)];
    const hasTicket = !!myTicket && ['waiting', 'called', 'serving'].includes(myTicket.status);

    return `
      <div class="service-card">
        <div class="service-info">
          <h3>${svc.name}</h3>
          <div class="service-meta">
            <span><strong>${active}</strong> personne${active > 1 ? 's' : ''} en attente</span>
            <span>•</span>
            <span>Durée moyenne <strong>${svc.avg} min</strong></span>
            ${hasTicket ? `<span>•</span><span class="badge badge-coral"><span class="dot"></span>Ticket actif #${myTicket.ticketId}</span>` : ''}
          </div>
        </div>
        <div class="service-action">
          <div class="service-time">
            <strong>~${estimate}</strong>
            <span>Attente estimée</span>
          </div>
          <button class="btn ${hasTicket ? 'btn-outline' : 'btn-primary'}" onclick="startCreate('${org.id}','${svc.id}')">
            ${hasTicket ? 'Voir mon ticket' : 'Prendre un ticket'}
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
          </button>
        </div>
      </div>
    `;
  }).join('');
}

let pendingCreate = null;

function startCreate(orgId, serviceId) {
  const myTicket = store.myTickets[myTicketKey(orgId, serviceId)];
  if (myTicket && ['waiting', 'called', 'serving'].includes(myTicket.status)) {
    navigate('ticket', { orgId, serviceId });
    return;
  }
  pendingCreate = { orgId, serviceId };
  navigate('create', { orgId, serviceId });
}

function renderCreate() {
  const org = store.organizations.find(o => o.id === routeParams.orgId);
  const svc = org?.services.find(s => s.id === routeParams.serviceId);
  if (!org || !svc) { navigate('orgs'); return; }

  const bcCreate = document.getElementById('bcCreateOrg');
  if (bcCreate) {
    bcCreate.textContent = org.name;
    bcCreate.onclick = () => navigate('org', { orgId: org.id });
  }

  const active = getActiveTickets(org.id, svc.id);
  const nextNum = getNextNumber(org.id, svc.id);
  store.counters[queueKey(org.id, svc.id)]--; // preview only
  saveStore();
  const waitTime = active.length * svc.avg;

  const content = document.getElementById('createContent');
  if (!content) return;

  content.innerHTML = `
    <div class="ticket-pro">
      <div class="ticket-pro-top">
        <div class="brand">
          <div class="brand-mark" style="width:28px;height:28px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/></svg>
          </div>
          <div class="brand-name" style="font-size:1.15rem;">ayw<em>a</em></div>
        </div>
        <span class="badge badge-ocean"><span class="dot"></span>Génération de ticket</span>
      </div>

      <div class="ticket-pro-body">
        <div class="ticket-pro-context">
          <div class="org">${org.name}</div>
          <div class="svc">${svc.name}</div>
        </div>

        <div class="stats-grid" style="grid-template-columns:1fr 1fr;gap:12px;margin:16px 0 24px;">
          <div class="stat-card" style="padding:14px;text-align:center;">
            <div class="stat-label">Personnes devant</div>
            <div class="stat-value" style="font-size:1.8rem;color:var(--primary);">${active.length}</div>
          </div>
          <div class="stat-card" style="padding:14px;text-align:center;">
            <div class="stat-label">Temps estimé</div>
            <div class="stat-value" style="font-size:1.8rem;color:var(--emerald);">~${waitTime}<small style="font-size:.9rem;font-weight:500;"> min</small></div>
          </div>
        </div>

        <div class="ticket-pro-eyebrow">Votre numéro attribué</div>
        <div class="ticket-pro-number" style="font-size:5.5rem;color:var(--slate-950);">${nextNum}</div>
        <p class="muted small mb-6">Ce ticket rejoindra immédiatement la file prioritaire FIFO.</p>

        <div class="field mb-4" style="text-align:left;">
          <label class="field-label">Canal de notification souhaité</label>
          <select class="input" id="createChannel">
            <option value="whatsapp" selected>📱 WhatsApp (Recommandé)</option>
            <option value="sms">💬 SMS Direct</option>
            <option value="email">✉️ E-mail</option>
            <option value="none">Ne pas recevoir de notification (Suivi web uniquement)</option>
          </select>
        </div>

        <div class="field mb-6" style="text-align:left;">
          <label class="field-label">Votre contact (Téléphone ou E-mail)</label>
          <input type="text" class="input" id="createContact" placeholder="+221 77 000 00 00 ou vous@exemple.sn">
        </div>

        <button class="btn btn-primary btn-block btn-lg" onclick="confirmCreate()">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6L9 17l-5-5"/></svg>
          Confirmer & Obtenir mon ticket
        </button>
        <button class="btn btn-ghost btn-block mt-3" onclick="navigate('org', {orgId:'${org.id}'})">
          ← Retour aux services
        </button>
      </div>
    </div>
  `;
}

function confirmCreate() {
  if (!pendingCreate) return;
  const { orgId, serviceId } = pendingCreate;
  const channelEl = document.getElementById('createChannel');
  const contactEl = document.getElementById('createContact');
  const channel = channelEl ? channelEl.value : 'whatsapp';
  const contact = contactEl ? contactEl.value.trim() : '';

  const ticket = createTicket(orgId, serviceId, 'online', { channel, contact });
  store.myTickets[myTicketKey(orgId, serviceId)] = {
    orgId,
    serviceId,
    ticketId: ticket.id,
    channel,
    contact,
    lastAlertThreshold: null,
    status: 'waiting'
  };
  saveStore();

  addNotification('success', 'Ticket créé avec succès', `Votre ticket ${ticket.number} est enregistré dans la file.`, orgId, serviceId, ticket.id);
  addAudit('Visiteur Web', 'Création de ticket en ligne', ticket.number);
  AywaAudio.playSuccess();

  pendingCreate = null;
  navigate('ticket', { orgId, serviceId });
}

let simInterval = null;

function renderTicket() {
  if (simInterval) { clearInterval(simInterval); simInterval = null; }
  const { orgId, serviceId } = routeParams;

  if (!orgId || !serviceId) {
    renderTicketList();
    return;
  }

  const org = store.organizations.find(o => o.id === orgId);
  const svc = org?.services.find(s => s.id === serviceId);
  const myRef = store.myTickets[myTicketKey(orgId, serviceId)];

  if (!org || !svc || !myRef) {
    navigate('orgs');
    return;
  }

  const ticket = getQueue(orgId, serviceId).find(t => t.id === myRef.ticketId);
  if (!ticket) {
    delete store.myTickets[myTicketKey(orgId, serviceId)];
    saveStore();
    navigate('orgs');
    return;
  }

  // Update status sync
  myRef.status = ticket.status;
  saveStore();

  if (ticket.status === 'called') {
    navigate('called', { orgId, serviceId });
    return;
  }
  if (ticket.status === 'served') {
    navigate('served', { orgId, serviceId });
    return;
  }
  if (ticket.status === 'lost') {
    navigate('lost', { orgId, serviceId });
    return;
  }

  const pos = getPosition(orgId, serviceId, ticket.id) || 1;
  const total = Math.max(pos, getActiveTickets(orgId, serviceId).length);
  const est = getEstimate(orgId, serviceId, ticket.id);
  const percentDone = Math.max(5, Math.min(100, Math.round(((total - pos + 1) / total) * 100)));

  checkAlerts(orgId, serviceId, ticket.id, pos);
  const alertHtml = getAlertHtml(pos, ticket.status);

  const container = document.getElementById('ticketContent');
  if (!container) return;

  container.innerHTML = `
    <div class="breadcrumb mb-4">
      <a href="#/orgs" onclick="event.preventDefault();navigate('orgs')">Organisations</a>
      <span class="sep">›</span>
      <a href="#/org/${org.id}" onclick="event.preventDefault();navigate('org',{orgId:'${org.id}'})">${org.name}</a>
      <span class="sep">›</span>
      <span class="current">Ticket #${ticket.number}</span>
    </div>

    <!-- AYWA BOARDING PASS PRO -->
    <div class="ticket-pro" id="ticketProCard">
      <div class="ticket-pro-top">
        <div class="brand">
          <div class="brand-mark" style="width:30px;height:30px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/></svg>
          </div>
          <div class="brand-name" style="font-size:1.15rem;">ayw<em>a</em> <span class="brand-badge">PASS</span></div>
        </div>
        <div class="badge badge-ocean"><span class="dot"></span>En attente dans la file</div>
      </div>

      <div class="ticket-pro-body">
        <div class="ticket-pro-context">
          <div class="org">${org.name}</div>
          <div class="svc">${svc.name} · Site Plateau</div>
        </div>

        <!-- RADIAL GAUGE OF QUEUE POSITION -->
        <div class="radial-gauge-container">
          <svg class="radial-gauge-svg" viewBox="0 0 144 144">
            <circle class="radial-gauge-bg" cx="72" cy="72" r="58"></circle>
            <circle class="radial-gauge-bar" id="ticketGaugeBar" cx="72" cy="72" r="58"
              style="stroke-dasharray: 364.4; stroke-dashoffset: 364.4;"></circle>
          </svg>
          <div class="radial-gauge-content">
            <div class="radial-gauge-pos" id="gaugePosVal">${pos}<sup>${pos === 1 ? 'er' : 'e'}</sup></div>
            <div class="radial-gauge-label">Position</div>
          </div>
        </div>

        <div class="ticket-pro-eyebrow">Votre numéro de ticket</div>
        <div class="ticket-pro-number">${ticket.number}</div>

        <div class="stats-grid" style="grid-template-columns:1fr 1fr;gap:12px;margin:20px 0 16px;">
          <div class="stat-card" style="padding:12px;text-align:center;">
            <div class="stat-label">Personnes devant</div>
            <div class="stat-value" style="font-size:1.6rem;color:var(--slate-950);">${pos - 1}</div>
          </div>
          <div class="stat-card" style="padding:12px;text-align:center;">
            <div class="stat-label">Temps estimé</div>
            <div class="stat-value" style="font-size:1.6rem;color:var(--primary);">~${est}<small style="font-size:.85rem;font-weight:500;"> min</small></div>
          </div>
        </div>

        ${alertHtml}
      </div>

      <!-- Concave Notches and Perforation Line -->
      <div class="ticket-perforation">
        <div class="notch left"></div>
        <div class="dash-line"></div>
        <div class="notch right"></div>
      </div>

      <!-- Bottom Card: QR Code & Security -->
      <div class="ticket-pro-bottom">
        <div class="ticket-code-pill" style="display:inline-flex;align-items:center;gap:8px;background:var(--slate-100);padding:8px 16px;border-radius:var(--radius-full);font-family:var(--font-mono);font-size:1.05rem;font-weight:700;color:var(--slate-900);">
          <span>${ticket.code}</span>
          <button class="btn btn-ghost btn-icon" onclick="copyCode('${ticket.code}')" title="Copier le code" style="width:28px;height:28px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
          </button>
        </div>

        <div class="qr-box" style="margin:6px auto;background:white;padding:12px;border-radius:12px;box-shadow:var(--shadow-sm);border:1px solid var(--border-subtle);max-width:180px;">
          ${generateQRSvg(ticket.code)}
          <div class="small muted mt-2" style="font-size:.72rem;">Scannable à la borne d'accueil</div>
        </div>

        <div class="cluster mt-2" style="justify-content:center;gap:10px;">
          <button class="btn btn-outline btn-sm" onclick="window.print()">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Imprimer
          </button>
          <button class="btn btn-ghost btn-sm" style="color:var(--rose);" onclick="cancelMyTicket('${orgId}','${serviceId}')">
            Annuler mon ticket
          </button>
        </div>
      </div>
    </div>

    <!-- LIVE DEMO SIMULATION DOCK -->
    <div class="sim-dock">
      <div class="sim-dock-title">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg>
        <span class="hide-mobile">Simulateur de file :</span>
      </div>
      <div class="sim-dock-controls">
        <button class="sim-dock-btn" onclick="simStep('${orgId}','${serviceId}')" title="Avancer d'un rang">
          ▶ Avancer 1 rang
        </button>
        <button class="sim-dock-btn" id="simAutoBtn" onclick="simAuto('${orgId}','${serviceId}')" title="Lecture automatique">
          ⏩ Auto
        </button>
        <button class="sim-dock-btn" onclick="simReset('${orgId}','${serviceId}')" title="Réinitialiser la file" style="opacity:0.8;">
          ↺ Reset
        </button>
      </div>
    </div>
  `;

  // Animate the radial gauge with calculated percentage
  setTimeout(() => {
    const gaugeBar = document.getElementById('ticketGaugeBar');
    if (gaugeBar) animateGauge(gaugeBar, percentDone);
  }, 100);
}

function renderTicketList() {
  const container = document.getElementById('ticketContent');
  if (!container) return;

  const myTickets = Object.entries(store.myTickets).map(([k, v]) => {
    const [orgId, serviceId] = k.split(':');
    const ticket = getQueue(orgId, serviceId).find(t => t.id === v.ticketId);
    const org = store.organizations.find(o => o.id === orgId);
    const svc = org?.services.find(s => s.id === serviceId);
    return { orgId, serviceId, org, svc, ticket, ref: v };
  }).filter(x => x.ticket && ['waiting', 'called', 'serving'].includes(x.ticket.status));

  if (myTickets.length === 0) {
    container.innerHTML = `
      <div class="ticket-pro" style="padding:48px 24px;text-align:center;">
        <div class="empty-icon" style="margin:0 auto 16px;">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z"/>
          </svg>
        </div>
        <h3 style="font-size:1.3rem;font-weight:700;">Aucun ticket actif</h3>
        <p class="muted mt-2">Choisissez une organisation pour prendre un ticket et suivre votre rang en temps réel.</p>
        <button class="btn btn-primary mt-6" onclick="navigate('orgs')">Prendre un ticket</button>
      </div>
    `;
    return;
  }

  container.innerHTML = `
    <div class="breadcrumb mb-4">
      <a href="#/orgs" onclick="event.preventDefault();navigate('orgs')">Organisations</a>
      <span class="sep">›</span>
      <span class="current">Mes tickets</span>
    </div>
    <h2 style="font-size:1.6rem;font-weight:800;color:var(--slate-950);margin-bottom:20px;">Mes tickets en cours (${myTickets.length})</h2>
    <div class="stack" style="gap:16px;">
      ${myTickets.map(({ orgId, serviceId, org, svc, ticket }) => {
        const pos = getPosition(orgId, serviceId, ticket.id);
        const est = getEstimate(orgId, serviceId, ticket.id);
        return `
          <div class="service-card" onclick="navigate('ticket',{orgId:'${orgId}',serviceId:'${serviceId}'})" style="cursor:pointer;">
            <div class="service-info">
              <div class="badge badge-ocean mb-2"><span class="dot"></span>${ticket.status === 'waiting' ? 'En attente' : ticket.status === 'called' ? 'Appelé' : 'En cours'}</div>
              <h3>${ticket.number} · ${svc.name}</h3>
              <div class="service-meta">
                <span><strong>${org.name}</strong></span>
                <span>•</span>
                <span>Code <strong>${ticket.code}</strong></span>
              </div>
            </div>
            <div class="service-action">
              <div class="service-time">
                <strong>${pos}<sup>e</sup></strong>
                <span>~${est} min</span>
              </div>
              <button class="btn btn-outline btn-sm">Ouvrir le pass →</button>
            </div>
          </div>
        `;
      }).join('')}
    </div>
    <div class="text-center mt-6">
      <button class="btn btn-outline" onclick="navigate('orgs')">+ Prendre un autre ticket</button>
    </div>
  `;
}

function checkAlerts(orgId, serviceId, ticketId, pos) {
  const myRef = store.myTickets[myTicketKey(orgId, serviceId)];
  if (!myRef) return;
  const thresholds = store.agent.settings.thresholds;
  for (const t of thresholds) {
    if (pos <= t && pos > 0 && myRef.lastAlertThreshold !== t) {
      myRef.lastAlertThreshold = t;
      saveStore();
      let msg = '';
      if (t === 20) msg = 'Votre tour commence à approcher.';
      else if (t === 5) msg = 'Préparez-vous, votre tour est imminent.';
      else if (t === 2) msg = 'Présentez-vous sans attendre devant le guichet.';
      addNotification('info', `Plus que ${pos} personne${pos > 1 ? 's' : ''}`, msg, orgId, serviceId, ticketId);
      AywaAudio.playAlert();
    }
  }
}

function getAlertHtml(pos, status) {
  if (status !== 'waiting') return '';
  if (pos <= 2) {
    return `
      <div class="ticket-alert urgent" style="display:flex;gap:12px;background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.25);border-radius:12px;padding:12px 16px;text-align:left;margin-top:16px;">
        <div style="color:var(--rose);flex-shrink:0;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        </div>
        <div>
          <div style="font-weight:700;color:var(--rose);font-size:.9rem;">Présentez-vous immédiatement</div>
          <div class="small muted" style="color:var(--slate-700);">Votre tour est imminent. Rapprochez-vous du guichet de prise en charge.</div>
        </div>
      </div>`;
  }
  if (pos <= 5) {
    return `
      <div class="ticket-alert warn" style="display:flex;gap:12px;background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.25);border-radius:12px;padding:12px 16px;text-align:left;margin-top:16px;">
        <div style="color:var(--amber);flex-shrink:0;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
        </div>
        <div>
          <div style="font-weight:700;color:var(--amber);font-size:.9rem;">Préparez-vous à entrer</div>
          <div class="small muted" style="color:var(--slate-700);">Votre tour approche. Pensez à vous diriger vers le hall d'accueil.</div>
        </div>
      </div>`;
  }
  return `
    <div class="ticket-alert info" style="display:flex;gap:12px;background:rgba(14,165,233,0.08);border:1px solid rgba(14,165,233,0.25);border-radius:12px;padding:12px 16px;text-align:left;margin-top:16px;">
      <div style="color:var(--primary);flex-shrink:0;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
      </div>
      <div>
        <div style="font-weight:700;color:var(--primary);font-size:.9rem;">Tout est en ordre</div>
        <div class="small muted" style="color:var(--slate-700);">Votre rang dans la file est garanti. Vous recevrez une alerte sonore et visuelle à votre tour.</div>
      </div>
    </div>`;
}

function generateQRSvg(text) {
  const size = 21;
  let rects = '';
  const seed = text.split('').reduce((a, c) => a + c.charCodeAt(0), 0);
  for (let y = 0; y < size; y++) {
    for (let x = 0; x < size; x++) {
      const v = (seed * (x + 1) * (y + 1) + x * 7 + y * 13) % 100;
      if (v < 40) rects += `<rect x="${x}" y="${y}" width="1" height="1" fill="#0F172A"/>`;
    }
  }
  const marker = (cx, cy) => `
    <rect x="${cx}" y="${cy}" width="7" height="7" fill="none" stroke="#0F172A" stroke-width="1"/>
    <rect x="${cx + 2}" y="${cy + 2}" width="3" height="3" fill="#0F172A"/>
  `;
  return `
    <svg viewBox="0 0 ${size} ${size}" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:auto;display:block;">
      ${rects}
      ${marker(0, 0)}
      ${marker(14, 0)}
      ${marker(0, 14)}
    </svg>`;
}

function copyCode(code) {
  if (typeof navigator !== 'undefined' && navigator.clipboard) {
    navigator.clipboard.writeText(code).catch(() => {});
  }
  toast('success', 'Code copié', code);
  AywaAudio.playClick();
}

function cancelMyTicket(orgId, serviceId) {
  openModal('cancel', { orgId, serviceId });
}

function confirmCancel(orgId, serviceId) {
  const myRef = store.myTickets[myTicketKey(orgId, serviceId)];
  if (!myRef) return;
  const q = getQueue(orgId, serviceId);
  const t = q.find(x => x.id === myRef.ticketId);
  if (t) t.status = 'cancelled';
  delete store.myTickets[myTicketKey(orgId, serviceId)];
  saveStore();
  closeModal();
  addNotification('info', 'Ticket annulé', 'Vous avez quitté la file d\'attente.', orgId, serviceId, myRef.ticketId);
  addAudit('Visiteur Web', 'Annulation de ticket', t?.number);
  navigate('orgs');
}

// --- Simulation Controls ---
function simStep(orgId, serviceId) {
  const myRef = store.myTickets[myTicketKey(orgId, serviceId)];
  if (!myRef) return;
  const q = getQueue(orgId, serviceId);
  const first = q.find(t => t.status === 'waiting');
  if (!first) return;

  if (first.id === myRef.ticketId) {
    first.status = 'called';
    saveStore();
    addNotification('urgent', `${first.number} est appelé !`, 'Présentez-vous immédiatement au guichet.', orgId, serviceId, first.id);
    AywaAudio.playChime();
    navigate('called', { orgId, serviceId });
    return;
  }

  first.status = 'served';
  first.serviceTime = Date.now();
  saveStore();
  AywaAudio.playClick();
  renderTicket();
}

function simAuto(orgId, serviceId) {
  const btn = document.getElementById('simAutoBtn');
  if (simInterval) {
    clearInterval(simInterval);
    simInterval = null;
    if (btn) btn.textContent = '⏩ Auto';
    return;
  }
  if (btn) btn.textContent = '⏸ Pause';

  simInterval = setInterval(() => {
    const myRef = store.myTickets[myTicketKey(orgId, serviceId)];
    if (!myRef) {
      clearInterval(simInterval);
      simInterval = null;
      return;
    }
    const pos = getPosition(orgId, serviceId, myRef.ticketId);
    if (pos === null || pos === 1) {
      const q = getQueue(orgId, serviceId);
      const t = q.find(x => x.id === myRef.ticketId);
      if (t && t.status === 'waiting') {
        t.status = 'called';
        saveStore();
        addNotification('urgent', `${t.number} est appelé !`, 'Présentez-vous maintenant au guichet.', orgId, serviceId, t.id);
        AywaAudio.playChime();
      }
      clearInterval(simInterval);
      simInterval = null;
      if (btn) btn.textContent = '⏩ Auto';
      renderTicket();
      return;
    }
    simStep(orgId, serviceId);
  }, 1600);
}

function simReset(orgId, serviceId) {
  if (simInterval) { clearInterval(simInterval); simInterval = null; }
  const myRef = store.myTickets[myTicketKey(orgId, serviceId)];
  if (!myRef) return;
  const q = getQueue(orgId, serviceId);
  const myIdx = q.findIndex(t => t.id === myRef.ticketId);
  for (let i = 0; i < myIdx; i++) {
    if (q[i].status === 'served' || q[i].status === 'cancelled') {
      q[i].status = 'waiting';
      q[i].serviceTime = null;
    }
  }
  if (q[myIdx]) q[myIdx].status = 'waiting';
  myRef.lastAlertThreshold = null;
  saveStore();
  toast('info', 'File réinitialisée', 'Les tickets précédents ont été replacés en attente.');
  renderTicket();
}

// --- Called, Lost & Served Screens ---
let countdownInterval = null;

function renderCalled() {
  if (countdownInterval) clearInterval(countdownInterval);
  const { orgId, serviceId } = routeParams;
  const myRef = store.myTickets[myTicketKey(orgId, serviceId)];
  if (!myRef) { navigate('orgs'); return; }

  const ticket = getQueue(orgId, serviceId).find(t => t.id === myRef.ticketId);
  if (!ticket) { navigate('orgs'); return; }

  const org = store.organizations.find(o => o.id === orgId);
  const svc = org?.services.find(s => s.id === serviceId);

  const numEl = document.getElementById('calledNum');
  const svcEl = document.getElementById('calledService');
  const countEl = document.getElementById('countdownText');

  if (numEl) numEl.textContent = ticket.number;
  if (svcEl) svcEl.textContent = `Présentez-vous au guichet ${svc?.name || ''} · ${org?.name || ''}.`;

  let remaining = (store.agent.settings.presenceDelay || 5) * 60;
  const updateCountdown = () => {
    const m = Math.floor(remaining / 60);
    const s = remaining % 60;
    if (countEl) countEl.textContent = `${m}:${s.toString().padStart(2, '0')} pour vous présenter`;
  };
  updateCountdown();

  AywaAudio.playChime();

  countdownInterval = setInterval(() => {
    remaining--;
    if (remaining <= 0) {
      clearInterval(countdownInterval);
      markAbsentFromCalled(orgId, serviceId);
      return;
    }
    updateCountdown();
  }, 1000);
}

function markPresent() {
  if (countdownInterval) clearInterval(countdownInterval);
  const { orgId, serviceId } = routeParams;
  const myRef = store.myTickets[myTicketKey(orgId, serviceId)];
  if (!myRef) return;
  const ticket = getQueue(orgId, serviceId).find(t => t.id === myRef.ticketId);
  if (ticket) {
    ticket.status = 'serving';
    ticket.checkedIn = true;
    saveStore();
  }
  addAudit('Visiteur Web', 'Confirmation de présence', ticket?.number);
  AywaAudio.playSuccess();
  toast('success', 'Présence confirmée', 'Le guichetier vous prend en charge.');

  // After 2.5s simulate completed service
  setTimeout(() => {
    if (ticket && ticket.status === 'serving') {
      ticket.status = 'served';
      ticket.serviceTime = Date.now();
      store.agent.stats.served++;
      saveStore();
      navigate('served', { orgId, serviceId });
      const sNum = document.getElementById('servedNum');
      if (sNum) sNum.textContent = ticket.number;
    }
  }, 2500);
}

function markCannotCome() {
  if (countdownInterval) clearInterval(countdownInterval);
  const { orgId, serviceId } = routeParams;
  markAbsentFromCalled(orgId, serviceId);
}

function markAbsentFromCalled(orgId, serviceId) {
  const myRef = store.myTickets[myTicketKey(orgId, serviceId)];
  if (!myRef) return;
  const ticket = getQueue(orgId, serviceId).find(t => t.id === myRef.ticketId);
  if (ticket) {
    ticket.status = 'lost';
    store.agent.stats.absent++;
    saveStore();
    addAudit('Système (Délai expiré)', 'Ticket marqué absent', ticket.number);
  }
  navigate('lost', { orgId, serviceId });
  const lNum = document.getElementById('lostNum');
  if (lNum) lNum.textContent = ticket?.number || '';
}

function retakeTicket() {
  const { orgId, serviceId } = routeParams;
  const myRef = store.myTickets[myTicketKey(orgId, serviceId)];
  if (!myRef) { navigate('orgs'); return; }

  const newTicket = createTicket(orgId, serviceId, 'online');
  store.myTickets[myTicketKey(orgId, serviceId)] = {
    ...myRef,
    ticketId: newTicket.id,
    lastAlertThreshold: null,
    status: 'waiting'
  };
  saveStore();

  addNotification('info', 'Nouveau ticket', `${newTicket.number} ajouté en fin de file.`, orgId, serviceId, newTicket.id);
  addAudit('Visiteur Web', 'Reprise de ticket après absence', newTicket.number);
  navigate('ticket', { orgId, serviceId });
}

function renderLost() {
  const { orgId, serviceId } = routeParams;
  const myRef = store.myTickets[myTicketKey(orgId, serviceId)];
  const lNum = document.getElementById('lostNum');
  if (lNum && myRef) lNum.textContent = myRef.ticketId;
}

function renderServed() {
  const { orgId, serviceId } = routeParams;
  const myRef = store.myTickets[myTicketKey(orgId, serviceId)];
  const sNum = document.getElementById('servedNum');
  if (sNum && myRef) sNum.textContent = myRef.ticketId;
}

function lookupTicket() {
  const input = document.getElementById('trackCodeInput');
  const code = (input ? input.value : '').trim().toUpperCase();
  if (!code) {
    toast('warn', 'Code requis', 'Veuillez saisir votre code de suivi (ex: AYWA-A42-X7P).');
    return;
  }
  for (const org of store.organizations) {
    for (const svc of org.services) {
      const q = getQueue(org.id, svc.id);
      const ticket = q.find(t => t.code === code || t.number === code);
      if (ticket) {
        store.myTickets[myTicketKey(org.id, svc.id)] = {
          orgId: org.id,
          serviceId: svc.id,
          ticketId: ticket.id,
          channel: ticket.channel || 'none',
          contact: ticket.contact || '',
          lastAlertThreshold: null,
          status: ticket.status
        };
        saveStore();
        toast('success', 'Ticket trouvé', `Redirection vers le ticket ${ticket.number}.`);
        navigate('ticket', { orgId: org.id, serviceId: svc.id });
        return;
      }
    }
  }
  if (code.startsWith('AYWA-')) {
    window.location.href = '/tickets/tracking/' + encodeURIComponent(code);
    return;
  }
  toast('error', 'Ticket introuvable', 'Aucun ticket ne correspond au code saisi.');
}

function loadDemoTicket() {
  const orgId = 'horizon';
  const serviceId = 'conseiller';
  const key = myTicketKey(orgId, serviceId);
  const q = getQueue(orgId, serviceId);

  let t = q.find(x => x.number === 'A42');
  if (!t) {
    t = {
      id: 'A42',
      number: 'A42',
      code: 'AYWA-A42-X7P',
      source: 'online',
      status: 'waiting',
      joinedAt: Date.now() - 20 * 60000,
      checkedIn: false
    };
    q.splice(Math.min(15, q.length), 0, t);
  } else {
    t.status = 'waiting';
  }

  store.myTickets[key] = {
    orgId,
    serviceId,
    ticketId: 'A42',
    channel: 'email',
    contact: 'demo@aywa.app',
    lastAlertThreshold: null,
    status: 'waiting'
  };
  saveStore();

  toast('success', 'Démo prête', 'Ticket A42 chargé à la Banque Horizon.');
  navigate('ticket', { orgId, serviceId });
}

// ============================================================================
// ESPACE HÔTE (RECEPTIONIST / KIOSK / CHECK-IN)
// Compliant with Cahier des Charges (Increment 1 & 7: Read-only queue,
// Onsite ticket creation, QR Scanner check-in & presence confirmation)
// ============================================================================

let hostTab = 'queue'; // 'queue', 'onsite', 'scan'

function hostLogin() {
  navigate('host');
  addAudit('Fatou Diagne (Hôte)', 'Connexion au poste d\'accueil', 'Banque Horizon Plateau');
  AywaAudio.playSuccess();
  toast('success', 'Poste d\'accueil actif', 'Bienvenue Fatou Diagne (Banque Horizon - Plateau).');
}

function hostNav(tab) {
  hostTab = tab;
  document.querySelectorAll('#hostSidebar .side-link').forEach(el => {
    el.classList.toggle('active', el.dataset ? el.dataset.hostTab === tab : el.getAttribute('data-host-tab') === tab);
  });
  renderHost();
}

function renderHost() {
  const org = store.organizations.find(o => o.id === store.host.orgId) || store.organizations[0];
  const totalWait = org.services.reduce((s, svc) => s + getActiveTickets(org.id, svc.id).length, 0);

  const badge = document.getElementById('hostQueueBadge');
  if (badge) badge.textContent = totalWait;

  const titleEl = document.getElementById('hostTitle');
  const subEl = document.getElementById('hostSub');
  const content = document.getElementById('hostContent');
  if (!content) return;

  const titles = {
    queue: ['État de la file d\'attente en direct', `${org.name} — Site Plateau (Vue lecture seule guichet)`],
    onsite: ['Borne d\'accueil & Ticket sur place', 'Émettez des tickets physiques pour les usagers présents'],
    scan: ['Scanner de QR code & Pointage d\'arrivée', 'Confirmez la présence des usagers ou validez leur appel']
  };

  const [t, s] = titles[hostTab] || titles.queue;
  if (titleEl) titleEl.textContent = t;
  if (subEl) subEl.textContent = s;

  if (hostTab === 'queue') renderHostQueue(content, org);
  else if (hostTab === 'onsite') renderHostCreate(content, org);
  else if (hostTab === 'scan') renderHostScan(content, org);
}

function renderHostQueue(c, org) {
  const totalWait = org.services.reduce((s, svc) => s + getActiveTickets(org.id, svc.id).length, 0);
  const avgWait = Math.round(org.services.reduce((s, svc) => s + svc.avg, 0) / org.services.length);

  c.innerHTML = `
    <!-- Top Host Summary Cards -->
    <div class="stats-grid mb-6">
      <div class="stat-card">
        <div class="stat-icon ocean">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <div class="stat-label">Présents en attente</div>
        <div class="stat-value">${totalWait}</div>
        <div class="stat-delta">Tous guichets confondus</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon coral">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
        </div>
        <div class="stat-label">Attente moyenne</div>
        <div class="stat-value">${avgWait}<small style="font-size:1rem;color:var(--slate-500);"> min</small></div>
        <div class="stat-delta">Estimation continue</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon sage">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
        </div>
        <div class="stat-label">Tickets traités</div>
        <div class="stat-value">${store.agent.stats.served}</div>
        <div class="stat-delta">Par les agents aujourd'hui</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon sun">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/></svg>
        </div>
        <div class="stat-label">Rôle d'accueil</div>
        <div class="stat-value" style="font-size:1.15rem;padding-top:4px;color:var(--slate-800);">Borne & Scan</div>
        <div class="stat-delta">File unique FIFO partagée</div>
      </div>
    </div>

    <!-- Banner explaining Host role constraints -->
    <div style="background:rgba(14,165,233,0.06);border:1px solid rgba(14,165,233,0.2);border-radius:12px;padding:12px 18px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;gap:12px;">
      <div style="display:flex;align-items:center;gap:12px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
        <span style="font-size:.9rem;color:var(--slate-800);"><strong>Vue Hôte d'accueil</strong> : Vous visualisez les files en temps réel. Pour appeler ou servir un ticket, seul l'Agent guichetier est habilité.</span>
      </div>
      <button class="btn btn-outline btn-sm" onclick="hostNav('onsite')">Nouveau ticket sur place</button>
    </div>

    <!-- Live Queue by Service -->
    <div class="stack" style="gap:20px;">
      ${org.services.map(svc => {
        const q = getActiveTickets(org.id, svc.id);
        const onlineCount = q.filter(t => t.source === 'online').length;
        const onsiteCount = q.filter(t => t.source === 'onsite').length;
        const nextFive = q.slice(0, 5);

        return `
          <div class="table-card">
            <div class="table-head" style="flex-wrap:wrap;gap:12px;">
              <div>
                <h3 style="font-size:1.2rem;font-weight:700;">${svc.name}</h3>
                <div class="small muted mt-1">${q.length} ticket${q.length > 1 ? 's' : ''} dans la file unique · ~${q.length * svc.avg} min d'attente</div>
              </div>
              <div class="cluster" style="gap:8px;">
                <span class="badge badge-ocean"><span class="dot"></span>${onlineCount} en ligne</span>
                <span class="badge badge-sage"><span class="dot"></span>${onsiteCount} sur place</span>
                <button class="btn btn-primary btn-sm" onclick="hostQuickCreate('${svc.id}')">+ Ticket ${svc.name}</button>
              </div>
            </div>

            <div class="table-scroll">
              <table>
                <thead>
                  <tr>
                    <th>Rang</th>
                    <th>Ticket</th>
                    <th>Statut</th>
                    <th>Canal</th>
                    <th>Présence sur place</th>
                    <th>Heure d'arrivée</th>
                  </tr>
                </thead>
                <tbody>
                  ${nextFive.length === 0 ? `
                    <tr><td colspan="6" class="text-center muted" style="padding:24px;">Aucun ticket en attente sur ce service.</td></tr>
                  ` : nextFive.map((t, idx) => `
                    <tr>
                      <td><span class="badge ${idx === 0 ? 'badge-coral' : 'badge-ink'}">${idx === 0 ? 'Prochain' : `#${idx + 1}`}</span></td>
                      <td><strong style="font-family:var(--font-mono);font-size:1.1rem;color:var(--slate-950);">${t.number}</strong></td>
                      <td>
                        <span class="badge ${t.status === 'called' ? 'badge-coral' : t.status === 'serving' ? 'badge-sun' : 'badge-ocean'}">
                          <span class="dot"></span>${t.status === 'called' ? 'Appelé au guichet' : t.status === 'serving' ? 'En service' : 'En attente'}
                        </span>
                      </td>
                      <td>${t.source === 'online' ? '🌐 Web' : '🏢 Sur place'}</td>
                      <td>
                        ${t.checkedIn ? `
                          <span class="badge badge-sage"><span class="dot"></span>Présence confirmée</span>
                        ` : `
                          <span class="badge badge-ink">En route / Non pointé</span>
                        `}
                      </td>
                      <td class="small muted">${new Date(t.joinedAt).toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })}</td>
                    </tr>
                  `).join('')}
                </tbody>
              </table>
            </div>
          </div>
        `;
      }).join('')}
    </div>
  `;
}

function hostQuickCreate(serviceId) {
  hostTab = 'onsite';
  renderHost();
  setTimeout(() => {
    const sel = document.getElementById('hostServiceSel');
    if (sel) sel.value = serviceId;
  }, 50);
}

function renderHostCreate(c, org) {
  c.innerHTML = `
    <div style="max-width:680px;margin:0 auto;">
      <div class="ticket-pro" style="padding:32px 36px;">
        <div class="ticket-pro-top" style="padding:0 0 16px;border-bottom:1px solid var(--border-subtle);">
          <div class="brand">
            <div class="brand-mark" style="width:28px;height:28px;">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/></svg>
            </div>
            <div class="brand-name" style="font-size:1.15rem;">ayw<em>a</em> <span class="brand-badge" style="background:#0EA5E9;color:white;">BORNE</span></div>
          </div>
          <span class="badge badge-sage"><span class="dot"></span>Émission directe</span>
        </div>

        <div style="text-align:left;margin-top:20px;">
          <h2 style="font-size:1.4rem;font-weight:800;color:var(--slate-950);margin-bottom:6px;">Création de ticket sur place (Borne Hôte)</h2>
          <p class="muted small mb-6">Le ticket créé rejoindra automatiquement la même file FIFO que les usagers ayant réservé en ligne.</p>

          <div class="field mb-4">
            <label class="field-label">Service demandé</label>
            <select class="input" id="hostServiceSel">
              ${org.services.map(s => `
                <option value="${s.id}">${s.name} (~${getActiveTickets(org.id, s.id).length * s.avg} min d'attente)</option>
              `).join('')}
            </select>
          </div>

          <div class="grid grid-2 mb-4" style="gap:16px;">
            <div class="field">
              <label class="field-label">Nom du visiteur (Facultatif)</label>
              <input type="text" class="input" id="hostVisitorName" placeholder="Ex: M. Ndiaye">
            </div>
            <div class="field">
              <label class="field-label">Téléphone (Facultatif)</label>
              <input type="tel" class="input" id="hostVisitorPhone" placeholder="+221 77 000 00 00">
            </div>
          </div>

          <div class="field mb-6">
            <label class="field-label">Mode de réception du ticket</label>
            <select class="input" id="hostChannelSel">
              <option value="none">📄 Impression ticket papier uniquement</option>
              <option value="sms">💬 SMS + Ticket papier</option>
              <option value="whatsapp">📱 WhatsApp + Ticket papier</option>
              <option value="email">✉️ E-mail</option>
            </select>
          </div>

          <div class="cluster" style="justify-content:flex-end;gap:12px;">
            <button class="btn btn-ghost" onclick="hostNav('queue')">Annuler</button>
            <button class="btn btn-primary btn-lg" onclick="confirmHostCreate()">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
              Générer & Imprimer le ticket
            </button>
          </div>
        </div>
      </div>

      <div id="hostRecentTickets" class="mt-8"></div>
    </div>
  `;
}

function confirmHostCreate() {
  const org = store.organizations.find(o => o.id === store.host.orgId) || store.organizations[0];
  const serviceSel = document.getElementById('hostServiceSel');
  const nameInput = document.getElementById('hostVisitorName');
  const phoneInput = document.getElementById('hostVisitorPhone');
  const channelSel = document.getElementById('hostChannelSel');

  const serviceId = serviceSel ? serviceSel.value : org.services[0].id;
  const name = nameInput ? nameInput.value.trim() : '';
  const contact = phoneInput ? phoneInput.value.trim() : '';
  const channel = channelSel ? channelSel.value : 'none';

  const ticket = createTicket(org.id, serviceId, 'onsite', { name, contact, channel });
  addAudit('Fatou Diagne (Hôte)', 'Création de ticket sur place', `${ticket.number} (${name || 'Anonyme'})`);
  AywaAudio.playSuccess();

  toast('success', 'Ticket émis', `Ticket ${ticket.number} créé avec succès et imprimé.`);

  // Display receipt
  const svc = org.services.find(s => s.id === serviceId);
  const pos = getPosition(org.id, serviceId, ticket.id);
  const est = getEstimate(org.id, serviceId, ticket.id);

  const recentContainer = document.getElementById('hostRecentTickets');
  if (recentContainer) {
    recentContainer.innerHTML = `
      <div class="ticket-pro" style="padding:24px;border:2px solid var(--emerald);background:#F0FDF4;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <span class="badge badge-sage"><span class="dot"></span>Ticket imprimé avec succès</span>
          <span class="small muted">${new Date().toLocaleTimeString('fr-FR')}</span>
        </div>
        <div class="ticket-pro-number" style="color:var(--emerald);font-size:4rem;margin:12px 0;">${ticket.number}</div>
        <div style="font-weight:700;color:var(--slate-900);font-size:1.1rem;">${svc.name}</div>
        <div class="small muted mt-1">Code : <strong>${ticket.code}</strong> · Position : ${pos}e · Attente : ~${est} min</div>
        <div class="cluster mt-4" style="justify-content:center;gap:12px;">
          <button class="btn btn-outline btn-sm" onclick="window.print()">Réimprimer le ticket</button>
          <button class="btn btn-primary btn-sm" onclick="hostNav('queue')">Voir la file d'attente</button>
        </div>
      </div>
    `;
  }
}

function renderHostScan(c, org) {
  c.innerHTML = `
    <div style="max-width:640px;margin:0 auto;text-align:center;">
      <div class="table-card" style="padding:32px 28px;">
        <h2 style="font-size:1.4rem;font-weight:800;color:var(--slate-950);margin-bottom:6px;">Scanner d'arrivée & Confirmation de présence</h2>
        <p class="muted small mb-6">Pointez la caméra vers le QR code de l'usager ou saisissez son code de suivi AYWA.</p>

        <!-- Interactive Animated Laser Scanner -->
        <div class="scanner-viewfinder">
          <div class="scanner-laser"></div>
          <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.25)" stroke-width="1.5">
            <rect x="3" y="3" width="7" height="7"/>
            <rect x="14" y="3" width="7" height="7"/>
            <rect x="3" y="14" width="7" height="7"/>
            <rect x="14" y="14" width="7" height="7"/>
          </svg>
        </div>

        <div class="field mb-4" style="text-align:left;">
          <label class="field-label">Saisie manuelle du code ticket (ex: AYWA-A42-X7P ou A42)</label>
          <div style="display:flex;gap:10px;">
            <input type="text" class="input" id="hostScanInput" placeholder="AYWA-..." style="font-family:var(--font-mono);font-size:1.1rem;text-transform:uppercase;">
            <button class="btn btn-primary" onclick="hostScanSubmit()">Valider</button>
          </div>
        </div>

        <div class="cluster mb-6" style="justify-content:center;gap:8px;">
          <button class="btn btn-outline btn-sm" onclick="hostScanDemo('A42')">Scanner le ticket démo A42</button>
          <button class="btn btn-outline btn-sm" onclick="hostScanNextWaiting()">Scanner le 1er en attente</button>
        </div>

        <div id="hostScanResult" style="text-align:left;"></div>
      </div>
    </div>
  `;
}

function hostScanSubmit() {
  const input = document.getElementById('hostScanInput');
  const code = (input ? input.value : '').trim().toUpperCase();
  if (!code) {
    toast('warn', 'Code requis', 'Veuillez saisir ou scanner un code.');
    return;
  }
  hostCheckInTicket(code);
}

function hostScanDemo(num) {
  const input = document.getElementById('hostScanInput');
  if (input) input.value = 'AYWA-A42-X7P';
  hostCheckInTicket('AYWA-A42-X7P');
}

function hostScanNextWaiting() {
  const org = store.organizations.find(o => o.id === store.host.orgId) || store.organizations[0];
  const q = getActiveTickets(org.id, 'conseiller');
  const next = q.find(t => t.status === 'waiting');
  if (next) {
    const input = document.getElementById('hostScanInput');
    if (input) input.value = next.code;
    hostCheckInTicket(next.code);
  } else {
    toast('info', 'File vide', 'Aucun ticket en attente sur ce service.');
  }
}

function hostCheckInTicket(code) {
  const resEl = document.getElementById('hostScanResult');
  let found = null;
  let foundOrg = null;
  let foundSvc = null;

  for (const org of store.organizations) {
    for (const svc of org.services) {
      const q = getQueue(org.id, svc.id);
      const t = q.find(x => x.code === code || x.number === code);
      if (t) {
        found = t;
        foundOrg = org;
        foundSvc = svc;
        break;
      }
    }
    if (found) break;
  }

  if (!found) {
    AywaAudio.playAlert();
    toast('error', 'Ticket non reconnu', `Aucun ticket ne correspond au code ${code}.`);
    if (resEl) {
      resEl.innerHTML = `
        <div style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.25);border-radius:12px;padding:16px;">
          <div style="font-weight:700;color:var(--rose);">❌ Ticket introuvable</div>
          <div class="small muted mt-1">Le code ${code} n'existe pas dans le système ou a été annulé.</div>
        </div>
      `;
    }
    return;
  }

  // Handle status
  if (found.status === 'waiting') {
    found.checkedIn = true;
    found.checkedInAt = Date.now();
    saveStore();
    addAudit('Fatou Diagne (Hôte)', 'Pointage d\'arrivée en salle', found.number);
    AywaAudio.playSuccess();
    toast('success', 'Arrivée validée', `Ticket ${found.number} enregistré dans la salle d'attente.`);

    const pos = getPosition(foundOrg.id, foundSvc.id, found.id);
    const est = getEstimate(foundOrg.id, foundSvc.id, found.id);

    if (resEl) {
      resEl.innerHTML = `
        <div style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.25);border-radius:12px;padding:20px;">
          <div class="cluster" style="justify-content:space-between;margin-bottom:8px;">
            <span class="badge badge-sage"><span class="dot"></span>Arrivée enregistrée avec succès</span>
            <strong style="font-family:var(--font-mono);font-size:1.4rem;color:var(--emerald);">${found.number}</strong>
          </div>
          <div style="font-weight:700;color:var(--slate-950);font-size:1.15rem;">${foundSvc.name} · ${foundOrg.name}</div>
          <div class="small muted mt-1">Position actuelle : <strong>${pos}e</strong> (attente estimée : ~${est} min)</div>
          <div class="mt-4" style="font-size:.85rem;color:var(--slate-700);">Le visiteur est bien installé en salle d'attente. L'agent verra la confirmation de présence lors de l'appel.</div>
        </div>
      `;
    }
  } else if (found.status === 'called') {
    // Ticket was called by agent! Confirm immediate presentation!
    found.status = 'serving';
    found.checkedIn = true;
    saveStore();
    addAudit('Fatou Diagne (Hôte)', 'Présence confirmée au guichet', found.number);
    AywaAudio.playChime();
    toast('success', 'Présence confirmée', `Ticket ${found.number} envoyé au guichet pour prise en charge immédiate.`);

    if (resEl) {
      resEl.innerHTML = `
        <div style="background:rgba(14,165,233,0.08);border:1px solid rgba(14,165,233,0.25);border-radius:12px;padding:20px;">
          <div class="cluster" style="justify-content:space-between;margin-bottom:8px;">
            <span class="badge badge-coral"><span class="dot"></span>Ticket appelé au guichet !</span>
            <strong style="font-family:var(--font-mono);font-size:1.4rem;color:var(--primary);">${found.number}</strong>
          </div>
          <div style="font-weight:700;color:var(--slate-950);font-size:1.15rem;">Orientez le visiteur vers le guichet ${foundSvc.name}</div>
          <div class="small muted mt-2">Le statut est passé à <strong>En cours de traitement</strong> chez l'agent.</div>
        </div>
      `;
    }
  } else {
    toast('info', 'Statut du ticket', `Ce ticket est actuellement : ${found.status}.`);
    if (resEl) {
      resEl.innerHTML = `
        <div style="background:var(--slate-100);border-radius:12px;padding:16px;">
          <div style="font-weight:700;color:var(--slate-800);">Ticket #${found.number} (Statut : ${found.status})</div>
          <div class="small muted mt-1">Service : ${foundSvc.name} · Source : ${found.source}</div>
        </div>
      `;
    }
  }
}

// ============================================================================
// ESPACE AGENT (GUICHETIER)
// ============================================================================

let agentPage = 'dashboard';

function agentLogin() {
  navigate('agent');
  addAudit('Aminata Diop (Agent)', 'Connexion au poste guichet', 'Banque Horizon');
  AywaAudio.playSuccess();
  toast('success', 'Poste guichet connecté', 'Bienvenue Aminata Diop.');
}

function agentNav(page) {
  agentPage = page;
  document.querySelectorAll('#agentSidebar .side-link').forEach(el => {
    el.classList.toggle('active', el.dataset ? el.dataset.page === page : el.getAttribute('data-page') === page);
  });
  renderAgent();
  closeSidebar();
}

function renderAgent() {
  const titles = {
    dashboard: ['Tableau de bord guichet', 'Bonjour, Aminata 👋 Gérez vos appels et votre file en direct.'],
    queue: ['File d\'attente en direct', 'Visualisation complète et ordonnancement de la file unique.'],
    tickets: ['Historique des tickets', 'Registre d\'audit des tickets traités et servis.'],
    etab: ['Établissements', 'Sites physiques de votre organisation.'],
    services: ['Gestion des services', 'Configurez les guichets et durées moyennes de service.'],
    agents: ['Équipe des agents', 'Agents habilités sur votre établissement.'],
    stats: ['Statistiques de performance', 'Indicateurs de flux, temps de service et absentéisme.'],
    settings: ['Paramètres du poste', 'Configuration des délais de présence et seuils d\'alerte.']
  };

  const [t, s] = titles[agentPage] || titles.dashboard;
  const titleEl = document.getElementById('agentTitle');
  const subEl = document.getElementById('agentSub');
  const c = document.getElementById('agentContent');
  if (titleEl) titleEl.textContent = t;
  if (subEl) subEl.textContent = s;
  if (!c) return;

  const renderers = {
    dashboard: renderAgentDashboard,
    queue: renderAgentQueue,
    tickets: renderAgentTickets,
    etab: renderAgentEtab,
    services: renderAgentServices,
    agents: renderAgentAgents,
    stats: renderAgentStats,
    settings: renderAgentSettings
  };

  (renderers[agentPage] || renderAgentDashboard)(c);

  const org = store.organizations[0];
  const totalWait = org.services.reduce((acc, svc) => acc + getActiveTickets(org.id, svc.id).length, 0);
  const badge = document.getElementById('agentQueueBadge');
  if (badge) badge.textContent = totalWait;
}

function renderAgentDashboard(c) {
  const org = store.organizations[0];
  const conseillerQueue = getActiveTickets(org.id, 'conseiller');
  const totalWait = org.services.reduce((s, svc) => s + getActiveTickets(org.id, svc.id).length, 0);
  const avgTime = Math.round(org.services.reduce((s, svc) => s + svc.avg, 0) / org.services.length);

  const current = store.agent.currentTicket;
  let currentTicket = null;
  if (current) currentTicket = getQueue(current.orgId, current.serviceId).find(t => t.id === current.ticketId);

  const next = conseillerQueue.find(t => t.status === 'waiting' && (!currentTicket || t.id !== currentTicket.id));
  const upcoming = conseillerQueue.filter(t => t.status === 'waiting' && (!currentTicket || t.id !== currentTicket.id)).slice(0, 4);

  c.innerHTML = `
    <div class="stats-grid mb-6">
      <div class="stat-card">
        <div class="stat-icon ocean">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <div class="stat-label">En attente globale</div>
        <div class="stat-value">${totalWait}</div>
        <div class="stat-delta">Tous guichets</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon coral">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
        </div>
        <div class="stat-label">Durée moyenne</div>
        <div class="stat-value">${avgTime}<small style="font-size:1rem;color:var(--slate-500);"> min</small></div>
        <div class="stat-delta">Par visiteur</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon sage">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
        </div>
        <div class="stat-label">Servis aujourd'hui</div>
        <div class="stat-value">${store.agent.stats.served}</div>
        <div class="stat-delta">+14 cette heure</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon sun">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
        </div>
        <div class="stat-label">Absents / Perdus</div>
        <div class="stat-value">${store.agent.stats.absent}</div>
        <div class="stat-delta">Délai dépassé</div>
      </div>
    </div>

    <!-- Active Call & Next in Line Grid -->
    <div class="live-queue">
      <div class="lq-card current">
        <div class="lq-label">Guichet en cours d'appel</div>
        ${currentTicket ? `
          <div class="lq-number">${currentTicket.number}</div>
          <div class="lq-service">Conseiller Clientèle · ${currentTicket.source === 'online' ? '🌐 Réservation Web' : '🏢 Ticket Borne'}</div>
          <div class="lq-status ${currentTicket.status}">
            <span class="dot"></span>
            ${currentTicket.status === 'called' ? 'Appelé — en attente de présentation au guichet' : 'En cours de traitement'}
          </div>
          <div class="lq-actions">
            ${currentTicket.status === 'called' ? `
              <button class="btn btn-primary" onclick="agentStartServing()">▶ Commencer le service</button>
              <button class="btn btn-outline" onclick="agentMarkAbsent()">✗ Marquer absent</button>
              <button class="btn btn-outline" onclick="agentRecall()">🔔 Rappeler</button>
            ` : ''}
            ${currentTicket.status === 'serving' ? `
              <button class="btn btn-primary" onclick="agentFinish()">✓ Terminer la prise en charge</button>
              <button class="btn btn-outline" onclick="agentMarkAbsent()">✗ Abandonner / Absent</button>
            ` : ''}
          </div>
        ` : `
          <div class="lq-number" style="color:rgba(255,255,255,0.4);">—</div>
          <div class="lq-service" style="opacity:0.8;">Aucun ticket en traitement actuellement</div>
          <div class="lq-actions">
            ${next ? `
              <button class="btn btn-primary btn-lg" onclick="agentCallNext()">
                🔔 Appeler le prochain (${next.number})
              </button>
            ` : `
              <span class="muted small" style="color:white;">File Conseiller vide</span>
            `}
          </div>
        `}
      </div>

      <div class="lq-card lq-next">
        <div class="lq-label">Prochain ticket dans la file</div>
        ${next ? `
          <div class="lq-number">${next.number}</div>
          <div class="lq-service">Conseiller · ${next.source === 'online' ? '🌐 Réservation Web' : '🏢 Borne Accueil'}</div>
          ${next.checkedIn ? `
            <div class="badge badge-sage mb-4"><span class="dot"></span>Présence confirmée par l'Hôte</div>
          ` : `
            <div class="badge badge-ocean mb-4"><span class="dot"></span>En attente de notification</div>
          `}
          <button class="btn btn-coral btn-block btn-lg mt-3" onclick="agentCallNext()" ${currentTicket ? 'disabled title="Terminez le ticket en cours d\'abord"' : ''}>
            Appeler ${next.number} au guichet
          </button>
        ` : `
          <div class="lq-number" style="color:var(--slate-300);">—</div>
          <div class="lq-service">File d'attente épuisée</div>
        `}

        <div class="upcoming-list">
          <div class="side-label" style="margin-top:16px;">À suivre ensuite dans la file FIFO</div>
          ${upcoming.slice(next ? 1 : 0, (next ? 1 : 0) + 4).map(t => `
            <div class="upcoming-item">
              <div class="num">${t.number}</div>
              <div class="eta">${t.source === 'online' ? '🌐 Web' : '🏢 Borne'} ${t.checkedIn ? '· Présent' : ''}</div>
            </div>
          `).join('') || '<div class="small muted" style="padding:8px 0;">Aucun autre ticket en attente</div>'}
        </div>
      </div>
    </div>
  `;
}

function agentCallNext() {
  const org = store.organizations[0];
  const q = getQueue(org.id, 'conseiller');
  const next = q.find(t => t.status === 'waiting');

  if (!next) {
    toast('info', 'File vide', 'Aucun ticket en attente à appeler.');
    return;
  }

  next.status = 'called';
  store.agent.currentTicket = { orgId: org.id, serviceId: 'conseiller', ticketId: next.id };
  saveStore();

  addAudit('Aminata Diop (Agent)', 'Appel de ticket au guichet', next.number);
  notifyUserForTicket(org.id, 'conseiller', next.id, 'urgent', `${next.number} est appelé !`, 'Présentez-vous immédiatement au guichet Conseiller.');
  AywaAudio.playChime();

  toast('success', 'Ticket appelé', `${next.number} a été appelé au guichet.`);
  renderAgent();
}

function agentStartServing() {
  const c = store.agent.currentTicket;
  if (!c) return;
  const t = getQueue(c.orgId, c.serviceId).find(x => x.id === c.ticketId);
  if (t) {
    t.status = 'serving';
    saveStore();
    addAudit('Aminata Diop (Agent)', 'Début de prise en charge', t.number);
    AywaAudio.playSuccess();
    toast('success', 'Prise en charge démarrée', `Service en cours pour ${t.number}.`);
    renderAgent();
  }
}

function agentFinish() {
  const c = store.agent.currentTicket;
  if (!c) return;
  const t = getQueue(c.orgId, c.serviceId).find(x => x.id === c.ticketId);
  if (t) {
    t.status = 'served';
    t.serviceTime = Date.now();
  }
  store.agent.stats.served++;
  store.agent.currentTicket = null;
  saveStore();

  addAudit('Aminata Diop (Agent)', 'Ticket terminé & servi', t?.number);
  AywaAudio.playSuccess();
  toast('success', 'Ticket clôturé', `${t?.number} a été servi avec succès.`);
  renderAgent();
}

function agentMarkAbsent() {
  const c = store.agent.currentTicket;
  if (!c) return;
  const t = getQueue(c.orgId, c.serviceId).find(x => x.id === c.ticketId);
  if (t) {
    t.status = 'lost';
    notifyUserForTicket(c.orgId, c.serviceId, t.id, 'warn', 'Tour perdu', 'Vous ne vous êtes pas présenté dans les délais impartis.');
  }
  store.agent.stats.absent++;
  store.agent.currentTicket = null;
  saveStore();

  addAudit('Aminata Diop (Agent)', 'Ticket marqué absent', t?.number);
  AywaAudio.playAlert();
  toast('warn', 'Usager absent', `${t?.number} marqué absent. La file avance.`);
  renderAgent();
}

function agentRecall() {
  const c = store.agent.currentTicket;
  if (!c) return;
  const t = getQueue(c.orgId, c.serviceId).find(x => x.id === c.ticketId);
  notifyUserForTicket(c.orgId, c.serviceId, t?.id, 'urgent', 'Rappel au guichet', `${t?.number} est toujours attendu au guichet.`);
  AywaAudio.playChime();
  toast('info', 'Rappel envoyé', `Signal sonore et notification renvoyés pour ${t?.number}.`);
}

function notifyUserForTicket(orgId, serviceId, ticketId, type, title, text) {
  const key = myTicketKey(orgId, serviceId);
  const myRef = store.myTickets[key];
  if (myRef && myRef.ticketId === ticketId) {
    addNotification(type, title, text, orgId, serviceId, ticketId);
  }
}

function renderAgentQueue(c) {
  const org = store.organizations[0];
  c.innerHTML = `
    <div class="stack" style="gap:20px;">
      ${org.services.map(svc => {
        const q = getActiveTickets(org.id, svc.id);
        return `
          <div class="card" style="padding:22px 26px;">
            <div class="cluster" style="justify-content:space-between;margin-bottom:16px;">
              <div>
                <h3 style="font-size:1.25rem;font-weight:700;color:var(--slate-950);">${svc.name}</h3>
                <div class="small muted">${q.length} ticket${q.length > 1 ? 's' : ''} dans la file unique · Durée moyenne : ${svc.avg} min</div>
              </div>
              <span class="badge badge-ocean"><span class="dot"></span>File active</span>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              ${q.slice(0, 14).map((t, idx) => `
                <div style="padding:8px 14px;background:${idx === 0 ? 'var(--coral)' : idx < 3 ? 'var(--sky-100)' : 'var(--slate-100)'};color:${idx === 0 ? 'white' : 'var(--slate-900)'};border-radius:var(--radius-full);font-family:var(--font-mono);font-weight:700;font-size:.9rem;">
                  ${t.number}${idx === 0 ? ' <small style="font-size:.65rem;opacity:.9;">1ER</small>' : ''}
                </div>
              `).join('')}
              ${q.length > 14 ? `<div style="padding:8px 14px;color:var(--slate-500);font-size:.85rem;">+${q.length - 14} autres</div>` : ''}
            </div>
          </div>
        `;
      }).join('')}
    </div>
  `;
}

function renderAgentTickets(c) {
  const org = store.organizations[0];
  const allTickets = [];
  org.services.forEach(svc => {
    getQueue(org.id, svc.id).forEach(t => allTickets.push({ ...t, service: svc.name }));
  });
  allTickets.sort((a, b) => b.joinedAt - a.joinedAt);

  c.innerHTML = `
    <div class="table-card">
      <div class="table-head">
        <h3>Registre des tickets traités (${allTickets.length})</h3>
        <button class="btn btn-outline btn-sm" onclick="toast('info','Export','Génération du rapport CSV...')">Exporter CSV</button>
      </div>
      <div class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>Numéro</th>
              <th>Service</th>
              <th>Statut</th>
              <th>Origine</th>
              <th>Présence</th>
              <th>Heure</th>
            </tr>
          </thead>
          <tbody>
            ${allTickets.slice(0, 25).map(t => {
              const statusBadge = {
                waiting: 'badge-ocean',
                called: 'badge-coral',
                serving: 'badge-sun',
                served: 'badge-sage',
                lost: 'badge-ink',
                cancelled: 'badge-ink'
              }[t.status] || 'badge-ink';
              const statusLabel = {
                waiting: 'En attente',
                called: 'Appelé',
                serving: 'En cours',
                served: 'Servi',
                lost: 'Absent',
                cancelled: 'Annulé'
              }[t.status] || t.status;

              return `
                <tr>
                  <td><strong style="font-family:var(--font-mono);font-size:1.05rem;">${t.number}</strong></td>
                  <td>${t.service}</td>
                  <td><span class="badge ${statusBadge}"><span class="dot"></span>${statusLabel}</span></td>
                  <td>${t.source === 'online' ? '🌐 Web' : '🏢 Borne'}</td>
                  <td>${t.checkedIn ? '<span class="badge badge-sage">Confirmé</span>' : '<span class="muted small">—</span>'}</td>
                  <td class="small muted">${new Date(t.joinedAt).toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })}</td>
                </tr>
              `;
            }).join('')}
          </tbody>
        </table>
      </div>
    </div>
  `;
}

function renderAgentEtab(c) {
  const org = store.organizations[0];
  c.innerHTML = `
    <div class="cluster mb-4" style="justify-content:space-between;">
      <div class="muted">${org.establishments.length} sites actifs</div>
      <button class="btn btn-primary btn-sm" onclick="openModal('addEtab')">+ Nouvel établissement</button>
    </div>
    <div class="stats-grid">
      ${org.establishments.map(e => `
        <div class="stat-card">
          <div class="cluster" style="justify-content:space-between;margin-bottom:8px;">
            <span class="badge badge-sage"><span class="dot"></span>Ouvert</span>
            <span class="small muted">Site physique</span>
          </div>
          <div class="stat-value" style="font-size:1.25rem;">${e.name}</div>
          <div class="small muted mt-1">${org.name}</div>
          <button class="btn btn-ghost btn-sm mt-4" onclick="toast('info','Gestion site','Configuration du site ${e.name}')">Gérer les guichets →</button>
        </div>
      `).join('')}
    </div>
  `;
}

function renderAgentServices(c) {
  const org = store.organizations[0];
  c.innerHTML = `
    <div class="cluster mb-4" style="justify-content:space-between;">
      <div class="muted">${org.services.length} services configurés</div>
      <button class="btn btn-primary btn-sm" onclick="openModal('addService')">+ Nouveau service</button>
    </div>
    <div class="stack" style="gap:16px;">
      ${org.services.map(svc => `
        <div class="service-card">
          <div class="service-info">
            <h3>${svc.name}</h3>
            <div class="service-meta">
              <span>Durée standard : <strong>${svc.avg} min / client</strong></span>
              <span>•</span>
              <span>File unique dédiée</span>
            </div>
          </div>
          <div class="service-action">
            <button class="btn btn-outline btn-sm" onclick="toast('info','Édition','Modification de ${svc.name}')">Configurer</button>
          </div>
        </div>
      `).join('')}
    </div>
  `;
}

function renderAgentAgents(c) {
  const agents = [
    { name: 'Aminata Diop', role: 'Guichetier Principal', status: 'En ligne' },
    { name: 'Fatou Diagne', role: 'Hôte d\'accueil & Borne', status: 'En ligne' },
    { name: 'Ibrahima Fall', role: 'Conseiller Clientèle', status: 'En pause' },
    { name: 'Mariama Kane', role: 'Agent Caisse', status: 'Hors ligne' }
  ];
  c.innerHTML = `
    <div class="cluster mb-4" style="justify-content:space-between;">
      <div class="muted">Personnel affecté à Banque Horizon (Plateau)</div>
      <button class="btn btn-primary btn-sm" onclick="openModal('addAgent')">+ Inviter un agent</button>
    </div>
    <div class="table-card">
      <div class="table-scroll">
        <table>
          <thead>
            <tr><th>Nom</th><th>Rôle</th><th>Statut</th><th>Action</th></tr>
          </thead>
          <tbody>
            ${agents.map(a => `
              <tr>
                <td><strong>${a.name}</strong></td>
                <td>${a.role}</td>
                <td><span class="badge ${a.status === 'En ligne' ? 'badge-sage' : a.status === 'En pause' ? 'badge-sun' : 'badge-ink'}"><span class="dot"></span>${a.status}</span></td>
                <td><button class="btn btn-ghost btn-sm" onclick="toast('info','Détail','Fiche de ${a.name}')">Gérer</button></td>
              </tr>
            `).join('')}
          </tbody>
        </table>
      </div>
    </div>
  `;
}

function renderAgentStats(c) {
  c.innerHTML = `
    <div class="stats-grid mb-6">
      <div class="stat-card">
        <div class="stat-label">Total servis ce mois</div>
        <div class="stat-value">1 842</div>
        <div class="stat-delta">+18% vs mois précédent</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Temps d'attente moyen réel</div>
        <div class="stat-value">11.4<small style="font-size:1rem;color:var(--slate-500);"> min</small></div>
        <div class="stat-delta">Objectif : < 15 min</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Taux d'abandon / absence</div>
        <div class="stat-value">4.2%</div>
        <div class="stat-delta">En baisse (-1.2%)</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Satisfaction usagers</div>
        <div class="stat-value">4.8<small style="font-size:1rem;color:var(--amber);"> / 5</small></div>
        <div class="stat-delta">Sur 412 avis vérifiés</div>
      </div>
    </div>
  `;
}

function renderAgentSettings(c) {
  c.innerHTML = `
    <div class="table-card" style="padding:28px;max-width:640px;">
      <h3 style="font-size:1.3rem;font-weight:700;margin-bottom:20px;">Paramètres du guichet</h3>
      <div class="field mb-4">
        <label class="field-label">Nom du guichet / file</label>
        <input type="text" class="input" id="agentQueueName" value="${store.agent.settings.queueName}">
      </div>
      <div class="field mb-4">
        <label class="field-label">Délai de présentation après appel (minutes)</label>
        <input type="number" class="input" id="agentDelay" value="${store.agent.settings.presenceDelay}">
      </div>
      <div class="field mb-6">
        <label class="field-label">Seuils d'alertes notifications (positions)</label>
        <input type="text" class="input" id="agentThresholds" value="${store.agent.settings.thresholds.join(', ')}">
      </div>
      <button class="btn btn-primary" onclick="saveAgentSettings()">Enregistrer les paramètres</button>
    </div>
  `;
}

function saveAgentSettings() {
  const nameEl = document.getElementById('agentQueueName');
  const delayEl = document.getElementById('agentDelay');
  const threshEl = document.getElementById('agentThresholds');

  if (nameEl) store.agent.settings.queueName = nameEl.value;
  if (delayEl) store.agent.settings.presenceDelay = parseInt(delayEl.value, 10) || 5;
  if (threshEl) {
    store.agent.settings.thresholds = threshEl.value.split(',').map(s => parseInt(s.trim(), 10)).filter(n => !isNaN(n));
  }
  saveStore();
  toast('success', 'Paramètres mis à jour', 'La configuration a été enregistrée.');
}

// ============================================================================
// ESPACE ADMINISTRATEUR
// ============================================================================

let adminPage = 'dashboard';

function adminLogin() {
  navigate('admin');
  addAudit('Moussa Diouf (Super Admin)', 'Connexion au tableau de bord administrateur', 'Plateforme AYWA');
  AywaAudio.playSuccess();
  toast('success', 'Administration AYWA', 'Bienvenue sur la console centrale.');
}

function adminNav(page) {
  adminPage = page;
  document.querySelectorAll('#adminSidebar .side-link').forEach(el => {
    el.classList.toggle('active', el.dataset ? el.dataset.page === page : el.getAttribute('data-page') === page);
  });
  renderAdmin();
  closeAdminSidebar();
}

function renderAdmin() {
  const titles = {
    dashboard: ['Superviseur AYWA Global', 'Surveillance multi-organisations et flux en direct.'],
    orgs: ['Organisations adhérentes', 'Gestion des entités et licences SaaS.'],
    agents: ['Comptes Utilisateurs & Agents', 'Supervision des accès et habilitations.'],
    activity: ['Journal d\'activité temps réel', 'Flux des événements système et appels.'],
    audit: ['Audit réglementaire & Traçabilité', 'Historique inaltérable conforme aux normes.'],
    settings: ['Configuration Plateforme SaaS', 'Paramètres d\'infrastructure et quotas API.']
  };

  const [t, s] = titles[adminPage] || titles.dashboard;
  const titleEl = document.getElementById('adminTitle');
  const subEl = document.getElementById('adminSub');
  const c = document.getElementById('adminContent');
  if (titleEl) titleEl.textContent = t;
  if (subEl) subEl.textContent = s;
  if (!c) return;

  const renderers = {
    dashboard: renderAdminDashboard,
    orgs: renderAdminOrgs,
    agents: renderAdminAgents,
    activity: renderAdminActivity,
    audit: renderAdminAudit,
    settings: renderAdminSettings
  };

  (renderers[adminPage] || renderAdminDashboard)(c);
}

function renderAdminDashboard(c) {
  const totalOrgs = store.organizations.length;
  const totalServices = store.organizations.reduce((acc, o) => acc + o.services.length, 0);
  const totalTicketsWait = store.organizations.reduce((acc, o) => acc + o.services.reduce((sacc, s) => sacc + getActiveTickets(o.id, s.id).length, 0), 0);

  c.innerHTML = `
    <div class="stats-grid mb-6">
      <div class="stat-card">
        <div class="stat-icon ocean"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg></div>
        <div class="stat-label">Organisations</div>
        <div class="stat-value">${totalOrgs}</div>
        <div class="stat-delta">Toutes actives</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon coral"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div>
        <div class="stat-label">Services actifs</div>
        <div class="stat-value">${totalServices}</div>
        <div class="stat-delta">Files uniques</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon sage"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
        <div class="stat-label">Usagers en file</div>
        <div class="stat-value">${totalTicketsWait}</div>
        <div class="stat-delta">En temps réel</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon sun"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></div>
        <div class="stat-label">Disponibilité</div>
        <div class="stat-value">99.98%</div>
        <div class="stat-delta">SLA garanti</div>
      </div>
    </div>

    <div class="table-card">
      <div class="table-head">
        <h3>Organisations & Charge des files</h3>
        <button class="btn btn-outline btn-sm" onclick="adminNav('orgs')">Voir tout</button>
      </div>
      <div class="table-scroll">
        <table>
          <thead>
            <tr><th>Organisation</th><th>Secteur</th><th>Services</th><th>En attente</th><th>Statut</th></tr>
          </thead>
          <tbody>
            ${store.organizations.map(o => {
              const wait = o.services.reduce((acc, s) => acc + getActiveTickets(o.id, s.id).length, 0);
              return `
                <tr>
                  <td><strong>${o.name}</strong></td>
                  <td>${o.cat}</td>
                  <td>${o.services.length}</td>
                  <td><strong style="color:var(--primary);">${wait}</strong></td>
                  <td><span class="badge badge-sage"><span class="dot"></span>En service</span></td>
                </tr>
              `;
            }).join('')}
          </tbody>
        </table>
      </div>
    </div>
  `;
}

function renderAdminOrgs(c) {
  c.innerHTML = `
    <div class="table-card">
      <div class="table-head">
        <h3>${store.organizations.length} organisations enregistrées</h3>
        <button class="btn btn-primary btn-sm" onclick="toast('info','À venir','Création nouvelle organisation')">+ Ajouter</button>
      </div>
      <div class="table-scroll">
        <table>
          <thead>
            <tr><th>Organisation</th><th>Catégorie</th><th>Établissements</th><th>Services</th><th>Statut</th><th>Action</th></tr>
          </thead>
          <tbody>
            ${store.organizations.map(o => `
              <tr>
                <td><strong>${o.name}</strong></td>
                <td>${o.cat}</td>
                <td>${o.establishments.length}</td>
                <td>${o.services.length}</td>
                <td><span class="badge badge-sage"><span class="dot"></span>Active</span></td>
                <td><button class="btn btn-ghost btn-sm" onclick="openOrg('${o.id}')">Consulter</button></td>
              </tr>
            `).join('')}
          </tbody>
        </table>
      </div>
    </div>
  `;
}

function renderAdminAgents(c) {
  const agents = [
    { name: 'Aminata Diop', org: 'Banque Horizon', role: 'Agent Guichetier', status: 'En ligne' },
    { name: 'Fatou Diagne', org: 'Banque Horizon', role: 'Hôte d\'accueil', status: 'En ligne' },
    { name: 'Cheikh Ndiaye', org: 'Mairie de Dakar', role: 'Agent Guichetier', status: 'En ligne' },
    { name: 'Mariama Kane', org: 'Université Centrale', role: 'Agent Guichetier', status: 'En ligne' },
    { name: 'Awa Diop', org: 'Clinique Nova', role: 'Agent Accueil', status: 'Hors ligne' }
  ];
  c.innerHTML = `
    <div class="table-card">
      <div class="table-head">
        <h3>Tous les comptes opérationnels</h3>
      </div>
      <div class="table-scroll">
        <table>
          <thead>
            <tr><th>Nom</th><th>Organisation</th><th>Rôle</th><th>Statut</th></tr>
          </thead>
          <tbody>
            ${agents.map(a => `
              <tr>
                <td><strong>${a.name}</strong></td>
                <td>${a.org}</td>
                <td>${a.role}</td>
                <td><span class="badge ${a.status === 'En ligne' ? 'badge-sage' : 'badge-ink'}"><span class="dot"></span>${a.status}</span></td>
              </tr>
            `).join('')}
          </tbody>
        </table>
      </div>
    </div>
  `;
}

function renderAdminActivity(c) {
  const acts = [
    { who: 'Fatou Diagne (Hôte)', action: 'a validé l\'arrivée par QR code de A42', time: 'Il y a 30s', icon: '📷' },
    { who: 'Aminata Diop (Agent)', action: 'a appelé le ticket A41', time: 'Il y a 1 min', icon: '🔔' },
    { who: 'Système', action: 'a émis une alerte WhatsApp pour le ticket A40', time: 'Il y a 2 min', icon: '💬' },
    { who: 'Cheikh Ndiaye', action: 'a clôturé la prise en charge de A124', time: 'Il y a 5 min', icon: '✓' }
  ];
  c.innerHTML = `
    <div class="card" style="padding:24px;">
      <h3 style="font-size:1.2rem;font-weight:700;margin-bottom:16px;">Événements récents en temps réel</h3>
      <div class="stack" style="gap:12px;">
        ${acts.map(a => `
          <div style="display:flex;align-items:center;gap:14px;padding:12px 16px;background:var(--slate-50);border-radius:var(--radius-md);">
            <div style="font-size:1.2rem;width:36px;height:36px;background:white;border-radius:8px;display:grid;place-items:center;box-shadow:var(--shadow-sm);">${a.icon}</div>
            <div style="flex:1;">
              <div><strong>${a.who}</strong> ${a.action}</div>
              <div class="small muted mt-1">${a.time}</div>
            </div>
          </div>
        `).join('')}
      </div>
    </div>
  `;
}

function renderAdminAudit(c) {
  c.innerHTML = `
    <div class="table-card">
      <div class="table-head">
        <h3>Journal d'audit réglementaire (${store.audit.length} entrées)</h3>
        <button class="btn btn-outline btn-sm" onclick="toast('info','Export','Téléchargement du journal signé...')">Exporter CSV</button>
      </div>
      <div class="table-scroll">
        <table>
          <thead>
            <tr><th>Acteur</th><th>Action</th><th>Cible</th><th>Horodatage</th></tr>
          </thead>
          <tbody>
            ${store.audit.map(l => `
              <tr>
                <td><strong>${l.who}</strong></td>
                <td>${l.action}</td>
                <td><span class="badge badge-ocean">${l.target || '—'}</span></td>
                <td class="small muted">${new Date(l.time).toLocaleString('fr-FR')}</td>
              </tr>
            `).join('')}
          </tbody>
        </table>
      </div>
    </div>
  `;
}

function renderAdminSettings(c) {
  c.innerHTML = `
    <div class="table-card" style="padding:28px;max-width:640px;">
      <h3 style="font-size:1.3rem;font-weight:700;margin-bottom:20px;">Paramètres SaaS globaux</h3>
      <div class="field mb-4">
        <label class="field-label">Nom de l'instance</label>
        <input type="text" class="input" value="AYWA Cloud Sénégal">
      </div>
      <div class="field mb-4">
        <label class="field-label">Délai d'expiration automatique par défaut (min)</label>
        <input type="number" class="input" value="5">
      </div>
      <div class="field mb-6">
        <label class="field-label">Fournisseur SMS / WhatsApp</label>
        <select class="input">
          <option>Orange API Sénégal (Actif)</option>
          <option>Twilio Gateway</option>
        </select>
      </div>
      <button class="btn btn-primary" onclick="toast('success','Enregistré','Paramètres globaux sauvegardés.')">Enregistrer</button>
    </div>
  `;
}

// ============================================================================
// MODALS, TOASTS, PANELS & HELPERS
// ============================================================================

function openModal(type, data = {}) {
  const m = document.getElementById('modalOverlay');
  const c = document.getElementById('modalContent');
  if (!m || !c) return;
  let html = '';

  if (type === 'cancel') {
    html = `
      <h3 style="font-size:1.3rem;font-weight:800;color:var(--slate-950);margin-bottom:8px;">Quitter la file d'attente ?</h3>
      <p class="muted">Cette action annulera définitivement votre ticket et libérera votre position.</p>
      <div class="modal-actions mt-6">
        <button class="btn btn-ghost" onclick="closeModal()">Non, conserver ma place</button>
        <button class="btn btn-primary" style="background:var(--rose);" onclick="confirmCancel('${data.orgId}','${data.serviceId}')">Oui, quitter la file</button>
      </div>
    `;
  } else if (type === 'onsite') {
    const org = store.organizations[0];
    html = `
      <h3 style="font-size:1.3rem;font-weight:800;color:var(--slate-950);margin-bottom:8px;">Créer un ticket sur place</h3>
      <p class="muted small mb-4">Ce ticket rejoindra la file FIFO commune.</p>
      <div class="field mb-4">
        <label class="field-label">Service</label>
        <select class="input" id="onsiteService">${org.services.map(s => `<option value="${s.id}">${s.name}</option>`).join('')}</select>
      </div>
      <div class="modal-actions">
        <button class="btn btn-ghost" onclick="closeModal()">Annuler</button>
        <button class="btn btn-primary" onclick="confirmOnsite()">Valider</button>
      </div>
    `;
  } else if (type === 'addEtab') {
    html = `
      <h3 style="font-size:1.3rem;font-weight:800;">Ajouter un établissement</h3>
      <div class="field mb-4"><label class="field-label">Nom du site</label><input type="text" class="input" placeholder="Ex: Point E"></div>
      <div class="modal-actions"><button class="btn btn-ghost" onclick="closeModal()">Annuler</button><button class="btn btn-primary" onclick="closeModal();toast('success','Créé','Établissement ajouté.')">Créer</button></div>
    `;
  } else if (type === 'addService') {
    html = `
      <h3 style="font-size:1.3rem;font-weight:800;">Ajouter un service</h3>
      <div class="field mb-4"><label class="field-label">Nom du service</label><input type="text" class="input" placeholder="Ex: Caisse Prioritaire"></div>
      <div class="field mb-4"><label class="field-label">Durée moyenne (min)</label><input type="number" class="input" value="8"></div>
      <div class="modal-actions"><button class="btn btn-ghost" onclick="closeModal()">Annuler</button><button class="btn btn-primary" onclick="closeModal();toast('success','Créé','Service configuré.')">Créer</button></div>
    `;
  } else if (type === 'addAgent') {
    html = `
      <h3 style="font-size:1.3rem;font-weight:800;">Inviter un agent</h3>
      <div class="field mb-4"><label class="field-label">Nom complet</label><input type="text" class="input" placeholder="Ex: Mariama Sy"></div>
      <div class="field mb-4"><label class="field-label">Rôle</label><select class="input"><option>Agent Guichetier</option><option>Hôte d'accueil</option></select></div>
      <div class="modal-actions"><button class="btn btn-ghost" onclick="closeModal()">Annuler</button><button class="btn btn-primary" onclick="closeModal();toast('success','Invité','Invitation envoyée.')">Envoyer</button></div>
    `;
  }

  c.innerHTML = html;
  m.classList.add('open');
}

function closeModal() {
  const m = document.getElementById('modalOverlay');
  if (m) m.classList.remove('open');
}

function confirmOnsite() {
  const org = store.organizations[0];
  const serviceSel = document.getElementById('onsiteService');
  const serviceId = serviceSel ? serviceSel.value : org.services[0].id;
  const ticket = createTicket(org.id, serviceId, 'onsite');
  addAudit('Aminata Diop (Agent)', 'Création ticket sur place', ticket.number);
  closeModal();
  toast('success', 'Ticket créé', `${ticket.number} a rejoint la file d'attente.`);
  renderAgent();
}

function toast(type, title, text) {
  const c = document.getElementById('toastContainer');
  if (!c) return;
  const t = document.createElement('div');
  t.className = `toast ${type}`;

  const icons = {
    success: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>',
    info: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>',
    warn: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4M12 17h.01"/></svg>',
    error: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6M9 9l6 6"/></svg>'
  };

  t.innerHTML = `
    <div class="toast-icon">${icons[type] || icons.info}</div>
    <div class="toast-body">
      <div class="toast-title">${title}</div>
      ${text ? `<div class="toast-text">${text}</div>` : ''}
    </div>
  `;
  c.appendChild(t);

  setTimeout(() => {
    t.style.opacity = '0';
    t.style.transform = 'translateX(24px)';
    t.style.transition = 'all 300ms ease';
    setTimeout(() => t.remove(), 300);
  }, 4200);
}

function showToast(type, title, text) { toast(type, title, text); }

function openNotifPanel() {
  const panel = document.getElementById('notifPanel');
  if (!panel) return;
  panel.classList.add('open');
  renderNotifList();
  store.notifications.forEach(n => n.read = true);
  saveStore();
  setTimeout(renderNotifCounts, 400);
}

function closeNotifPanel() {
  const panel = document.getElementById('notifPanel');
  if (panel) panel.classList.remove('open');
}

function renderNotifList() {
  const list = document.getElementById('notifList');
  if (!list) return;

  if (store.notifications.length === 0) {
    list.innerHTML = `
      <div class="empty" style="padding:48px 16px;">
        <div class="empty-icon">🔔</div>
        <h3 style="font-size:1.15rem;font-weight:700;">Aucune notification</h3>
        <p class="muted">Vous recevrez des alertes quand votre tour approchera.</p>
      </div>`;
    return;
  }

  list.innerHTML = store.notifications.map(n => `
    <div class="notif-item ${n.read ? '' : 'unread'}">
      <div class="notif-icon">
        ${n.type === 'urgent' ? '🚨' : n.type === 'success' ? '✓' : n.type === 'warn' ? '⚠️' : 'ℹ️'}
      </div>
      <div class="notif-body">
        <div class="notif-title">${n.title}</div>
        <div class="notif-text">${n.text}</div>
        <div class="notif-time">${timeAgo(n.time)}</div>
      </div>
    </div>
  `).join('');
}

function timeAgo(ts) {
  const s = Math.floor((Date.now() - ts) / 1000);
  if (s < 60) return 'À l\'instant';
  if (s < 3600) return `Il y a ${Math.floor(s / 60)} min`;
  if (s < 86400) return `Il y a ${Math.floor(s / 3600)} h`;
  return `Il y a ${Math.floor(s / 86400)} j`;
}

function toggleSidebar() {
  const s = document.getElementById('agentSidebar');
  const o = document.getElementById('sidebarOverlay');
  if (s) s.classList.toggle('open');
  if (o) o.classList.toggle('open');
}

function closeSidebar() {
  const s = document.getElementById('agentSidebar');
  const o = document.getElementById('sidebarOverlay');
  if (s) s.classList.remove('open');
  if (o) o.classList.remove('open');
}

function toggleAdminSidebar() {
  const s = document.getElementById('adminSidebar');
  const o = document.getElementById('sidebarOverlay');
  if (s) s.classList.toggle('open');
  if (o) o.classList.toggle('open');
}

function closeAdminSidebar() {
  const s = document.getElementById('adminSidebar');
  const o = document.getElementById('sidebarOverlay');
  if (s) s.classList.remove('open');
  if (o) o.classList.remove('open');
}

function logout() {
  AywaAudio.playClick();
  toast('info', 'Déconnexion', 'Session terminée.');
  navigate('landing');
}

// Initialise application on load
if (typeof window !== 'undefined') {
  window.addEventListener('DOMContentLoaded', () => {
    const { route, params } = parseHash();
    currentRoute = route;
    routeParams = params;
    render();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeModal();
      closeNotifPanel();
      closeSidebar();
      closeAdminSidebar();
    }
  });
}

  </script>
</body>
</html>