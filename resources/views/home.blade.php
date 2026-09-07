<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>إدراك | Idraak — منصة تعليمية مصغّرة</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    /* ═══════════════════════════════════════
       RESET & VARIABLES
    ═══════════════════════════════════════ */
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }

    :root {
      --ink: #0A1628;
      --primary: #1E6FD9;
      --primary-hover: #1559B2;
      --primary-light: #E8F1FD;
      --primary-mist: rgba(30,111,217,0.04);
      --surface: #F7F9FC;
      --surface-alt: #EEF2F9;
      --surface-blue: #E4ECF7;
      --text: #1E293B;
      --text-secondary: #546580;
      --text-muted: #8696AD;
      --border: #D4DEE8;
      --border-light: #E2EAF2;
      --card-bg: #FFFFFF;
      --radius: 12px;
      --radius-lg: 20px;
      --radius-full: 9999px;
      --shadow-sm: 0 1px 3px rgba(10,22,40,0.05);
      --shadow-md: 0 4px 12px rgba(10,22,40,0.06), 0 1px 3px rgba(10,22,40,0.04);
      --shadow-lg: 0 12px 32px rgba(10,22,40,0.08), 0 4px 8px rgba(10,22,40,0.04);
      --shadow-xl: 0 20px 48px rgba(30,111,217,0.12), 0 8px 16px rgba(10,22,40,0.06);
      --transition: 0.2s ease;
      --max-w: 1200px;
      --font-ar: 'IBM Plex Sans Arabic', 'Noto Sans Arabic', system-ui, sans-serif;
      --font-en: 'Inter', system-ui, sans-serif;
      --nav-bg-scroll: rgba(247,249,252,0.88);
    }

    /* ── DARK THEME ──────────────── */
    [data-theme="dark"] {
      --ink: #F1F5F9;
      --primary: #60A5FA;
      --primary-hover: #93C5FD;
      --primary-light: rgba(96,165,250,0.1);
      --primary-mist: rgba(96,165,250,0.03);
      --surface: #0B1120;
      --surface-alt: #111827;
      --surface-blue: #0F1A2E;
      --text: #E2E8F0;
      --text-secondary: #94A3B8;
      --text-muted: #64748B;
      --border: #1E293B;
      --border-light: #1E293B;
      --card-bg: #151F32;
      --shadow-sm: 0 1px 2px rgba(0,0,0,0.2);
      --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.3), 0 2px 4px -1px rgba(0,0,0,0.2);
      --shadow-lg: 0 10px 25px -3px rgba(0,0,0,0.4), 0 4px 6px -2px rgba(0,0,0,0.2);
      --shadow-xl: 0 20px 48px rgba(0,0,0,0.4), 0 8px 16px rgba(0,0,0,0.3);
      --nav-bg-scroll: rgba(11,17,32,0.92);
    }

    body {
      background: var(--surface);
      color: var(--text);
      line-height: 1.6;
      font-family: var(--font-ar);
      transition: background 0.4s ease, color 0.4s ease;
    }
    [data-lang="en"] body,
    body.lang-en { font-family: var(--font-en); }

    .container { max-width: var(--max-w); margin: 0 auto; padding: 0 24px; }

    a { text-decoration: none; color: inherit; }

    /* ═══════════════════════════════════════
       NAVIGATION
    ═══════════════════════════════════════ */
    .nav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      padding: 16px 0;
      transition: all 0.3s ease;
      background: transparent;
    }
    .nav.scrolled {
      background: var(--nav-bg-scroll);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border-light);
      padding: 12px 0;
    }
    .nav-inner {
      display: flex; align-items: center; justify-content: space-between;
      max-width: var(--max-w); margin: 0 auto; padding: 0 24px;
    }
    .nav-brand {
      font-size: 22px; font-weight: 700; color: var(--ink);
      letter-spacing: -0.02em;
    }
    .nav-links { display: flex; align-items: center; gap: 32px; }
    .nav-link {
      font-size: 14px; font-weight: 500; color: var(--text-secondary);
      transition: color var(--transition);
    }
    .nav-link:hover { color: var(--text); }
    .nav-actions { display: flex; align-items: center; gap: 10px; }

    /* ── THEME TOGGLE ────────────── */
    .theme-toggle {
      width: 56px; height: 30px; border-radius: 15px;
      background: var(--border); border: 1.5px solid var(--border);
      cursor: pointer; position: relative;
      transition: all 0.35s ease; flex-shrink: 0;
    }
    [data-theme="dark"] .theme-toggle {
      background: #1E3A5F; border-color: #2D4A6F;
    }
    .theme-knob {
      position: absolute; top: 3px;
      width: 22px; height: 22px; border-radius: 50%;
      background: white;
      box-shadow: 0 1px 4px rgba(0,0,0,0.18);
      transition: all 0.35s cubic-bezier(0.68, -0.15, 0.265, 1.35);
      display: flex; align-items: center; justify-content: center;
      font-size: 12px; line-height: 1;
    }
    .theme-knob.is-light { left: 3px; }
    .theme-knob.is-dark { left: 29px; background: #1E3A5F; box-shadow: 0 1px 4px rgba(0,0,0,0.4); }

    /* ── LANG TOGGLE ─────────────── */
    .lang-toggle {
      display: flex; align-items: center;
      background: var(--card-bg); border: 1px solid var(--border);
      border-radius: var(--radius-full); padding: 3px;
      cursor: pointer; user-select: none;
    }
    .lang-opt {
      font-size: 12px; font-weight: 600; padding: 6px 14px;
      border-radius: var(--radius-full); transition: all 0.25s ease;
      color: var(--text-muted); line-height: 1;
    }
    .lang-opt.active {
      color: var(--primary); background: var(--surface); box-shadow: var(--shadow-sm);
    }
    [data-theme="dark"] .lang-opt.active { background: var(--surface-alt); }

    /* ── BUTTONS ──────────────────── */
    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: 8px;
      font-weight: 600; font-size: 14px; border-radius: var(--radius);
      padding: 12px 24px; border: none; cursor: pointer;
      transition: all var(--transition); font-family: inherit; line-height: 1;
    }
    .btn-primary {
      background: var(--primary); color: white;
      box-shadow: 0 1px 2px rgba(30,111,217,0.3);
    }
    .btn-primary:hover { background: var(--primary-hover); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(30,111,217,0.3); }
    .btn-ghost { background: var(--card-bg); color: var(--text); border: 1.5px solid var(--border); }
    .btn-ghost:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-light); }
    .btn-lg { padding: 16px 32px; font-size: 16px; border-radius: 14px; }
    .btn-nav { padding: 8px 18px; font-size: 13px; }
    .btn-white {
      background: white; color: #0A1628;
      padding: 16px 40px; font-size: 16px; font-weight: 600;
      border-radius: 14px; border: none; cursor: pointer;
      display: inline-flex; align-items: center; gap: 8px;
      transition: all var(--transition); font-family: inherit;
    }
    .btn-white:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.2); }
    [data-theme="dark"] .btn-white { background: #60A5FA; color: #0B1120; }
    [data-theme="dark"] .btn-white:hover { background: #93C5FD; }

    /* Arrow helper */
    .arrow-icon { display: inline-flex; transition: transform 0.2s ease; }
    [dir="rtl"] .arrow-icon { transform: scaleX(-1); }

    /* ═══════════════════════════════════════
       HERO
    ═══════════════════════════════════════ */
    .hero {
      min-height: 100vh; display: flex; flex-direction: column;
      justify-content: center; position: relative; overflow: hidden;
      padding: 120px 0 80px;
      background: linear-gradient(180deg, var(--surface) 0%, var(--surface-alt) 50%, var(--surface-blue) 100%);
    }
    .hero::before {
      content: ''; position: absolute; top: -30%; right: -15%;
      width: 800px; height: 800px; border-radius: 50%;
      background: radial-gradient(circle, rgba(30,111,217,0.10) 0%, transparent 65%);
      pointer-events: none;
    }
    [data-theme="dark"] .hero::before {
      background: radial-gradient(circle, rgba(96,165,250,0.08) 0%, transparent 70%);
    }
    .hero::after {
      content: ''; position: absolute; bottom: -25%; left: -10%;
      width: 600px; height: 600px; border-radius: 50%;
      background: radial-gradient(circle, rgba(30,111,217,0.07) 0%, transparent 65%);
      pointer-events: none;
    }
    [data-theme="dark"] .hero { background: linear-gradient(180deg, var(--surface) 0%, var(--surface-alt) 100%); }
    .hero-content { position: relative; z-index: 1; max-width: 720px; }
    .hero-eyebrow {
      display: inline-flex; align-items: center; gap: 8px;
      font-size: 13px; font-weight: 600; color: var(--primary);
      letter-spacing: 0.05em;
      margin-bottom: 24px; background: var(--primary-light);
      padding: 8px 16px; border-radius: var(--radius-full);
    }
    .hero-eyebrow-dot {
      width: 6px; height: 6px; border-radius: 50%;
      background: var(--primary); display: inline-block;
    }
    .hero-title {
      font-size: clamp(40px, 6vw, 64px); font-weight: 700;
      color: var(--ink); line-height: 1.1; letter-spacing: -0.03em;
      margin-bottom: 24px;
    }
    .hero-title-accent { color: var(--primary); }
    .hero-subtitle {
      font-size: 18px; line-height: 1.7; color: var(--text-secondary);
      max-width: 560px; margin-bottom: 40px;
    }
    .hero-actions { display: flex; gap: 16px; flex-wrap: wrap; }

    /* ── STATS BAR ────────────────── */
    .stats-bar {
      display: grid; grid-template-columns: repeat(3, 1fr);
      gap: 1px; background: var(--border); border-radius: var(--radius-lg);
      overflow: hidden; margin-top: 80px; position: relative; z-index: 1;
      box-shadow: var(--shadow-md);
    }
    .stat-item { background: var(--card-bg); padding: 32px 24px; text-align: center; }
    [data-theme="dark"] .stat-item { background: var(--card-bg); }
    .stat-value { font-size: 36px; font-weight: 700; color: var(--ink); line-height: 1; }
    .stat-emoji { font-size: 40px; line-height: 1; }
    .stat-label { font-size: 13px; color: var(--text-muted); margin-top: 8px; }

    /* ═══════════════════════════════════════
       SECTIONS COMMON
    ═══════════════════════════════════════ */
    .section { padding: 100px 0; }
    .section-alt { background: var(--surface-alt); }
    .section-blue {
      background: var(--surface-blue);
      position: relative;
    }
    .section-blue::before {
      content: ''; position: absolute; inset: 0;
      background: linear-gradient(135deg, rgba(30,111,217,0.03) 0%, transparent 60%);
      pointer-events: none;
    }
    [data-theme="dark"] .section-blue::before { background: none; }
    .section-label {
      font-size: 13px; font-weight: 600; color: var(--primary);
      letter-spacing: 0.05em; margin-bottom: 12px;
    }
    .section-title {
      font-size: clamp(28px, 4vw, 40px); font-weight: 700;
      color: var(--ink); line-height: 1.2; letter-spacing: -0.02em;
      margin-bottom: 16px;
    }
    .section-desc {
      font-size: 16px; color: var(--text-secondary); line-height: 1.7;
      max-width: 600px; margin-bottom: 48px;
    }
    .section-center { text-align: center; max-width: 600px; margin: 0 auto 56px; }
    .section-center .section-desc { margin: 0 auto; }

    /* ═══════════════════════════════════════
       ABOUT
    ═══════════════════════════════════════ */
    .about-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: start; }
    .about-points { display: grid; gap: 20px; }
    .about-point {
      display: flex; gap: 16px; align-items: flex-start;
      padding: 20px; border-radius: var(--radius);
      background: var(--card-bg);
      border: 1px solid transparent;
      transition: all 0.3s ease;
    }
    .about-point:hover {
      border-color: var(--border);
      box-shadow: var(--shadow-md);
      transform: translateY(-2px);
    }
    [data-theme="dark"] .about-point { background: var(--card-bg); }
    [data-theme="dark"] .about-point:hover { border-color: var(--border); }
    .about-icon { font-size: 28px; width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .about-point-title { font-size: 15px; font-weight: 600; color: var(--ink); margin-bottom: 4px; }
    .about-point-desc { font-size: 14px; color: var(--text-secondary); line-height: 1.6; }

    /* ═══════════════════════════════════════
       FEATURES
    ═══════════════════════════════════════ */
    .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .feature-card {
      padding: 36px 30px; border-radius: var(--radius-lg);
      background: var(--card-bg); border: 1px solid var(--border-light);
      transition: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      position: relative;
    }
    .feature-card::after {
      content: ''; position: absolute; inset: 0; border-radius: var(--radius-lg);
      box-shadow: 0 20px 48px rgba(30,111,217,0.0), 0 8px 20px rgba(10,22,40,0.0);
      transition: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      pointer-events: none;
    }
    [data-theme="dark"] .feature-card { background: var(--card-bg); }
    .feature-card:hover {
      transform: translateY(-8px);
      border-color: var(--primary);
      box-shadow: 0 8px 24px rgba(30,111,217,0.10);
    }
    .feature-card:hover::after {
      box-shadow: 0 24px 56px rgba(30,111,217,0.12), 0 8px 20px rgba(10,22,40,0.06);
    }
    [data-theme="dark"] .feature-card:hover {
      box-shadow: 0 8px 24px rgba(96,165,250,0.08);
    }
    [data-theme="dark"] .feature-card:hover::after {
      box-shadow: 0 24px 56px rgba(96,165,250,0.06), 0 8px 20px rgba(0,0,0,0.3);
    }
    .feature-icon {
      width: 48px; height: 48px; border-radius: 12px;
      background: var(--primary-light); color: var(--primary);
      display: flex; align-items: center; justify-content: center; margin-bottom: 20px;
    }
    .feature-icon svg { width: 22px; height: 22px; }
    .feature-title { font-size: 16px; font-weight: 600; color: var(--ink); margin-bottom: 8px; }
    .feature-desc { font-size: 14px; color: var(--text-secondary); line-height: 1.6; }

    /* ═══════════════════════════════════════
       HOW IT WORKS
    ═══════════════════════════════════════ */
    .steps-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0; position: relative; }
    .steps-row::before {
      content: ''; position: absolute; top: 36px; left: 12.5%; right: 12.5%;
      height: 2px; background: var(--border);
    }
    .step-item { text-align: center; position: relative; padding: 0 16px; }
    .step-num {
      width: 72px; height: 72px; border-radius: 50%;
      background: var(--card-bg); border: 2px solid var(--primary);
      color: var(--primary); font-size: 28px; font-weight: 700;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 20px; position: relative; z-index: 1;
      transition: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      box-shadow: var(--shadow-sm);
    }
    [data-theme="dark"] .step-num { background: var(--card-bg); }
    .step-item:hover .step-num {
      background: var(--primary); color: white;
      transform: translateY(-4px) scale(1.05);
      box-shadow: 0 8px 24px rgba(30,111,217,0.25);
    }
    .step-title { font-size: 18px; font-weight: 600; color: var(--ink); margin-bottom: 8px; }
    .step-desc { font-size: 14px; color: var(--text-secondary); line-height: 1.6; }

    /* ═══════════════════════════════════════
       MISSION
    ═══════════════════════════════════════ */
    .mission-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .mission-card {
      padding: 44px 32px; border-radius: var(--radius-lg);
      background: var(--card-bg);
      border: 1px solid var(--border-light);
      text-align: center;
      transition: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      position: relative; overflow: hidden;
    }
    [data-theme="dark"] .mission-card { background: var(--card-bg); }
    .mission-card::before {
      content: ''; position: absolute; top: 0; left: 0; right: 0;
      height: 4px; background: linear-gradient(90deg, var(--primary), #60a5fa);
      opacity: 0; transition: opacity 0.3s ease;
    }
    .mission-card:hover::before { opacity: 1; }
    .mission-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-xl); border-color: var(--primary); }
    .mission-emoji { font-size: 48px; margin-bottom: 20px; }
    .mission-card-title { font-size: 20px; font-weight: 700; color: var(--ink); margin-bottom: 12px; line-height: 1.3; }
    .mission-card-desc { font-size: 15px; color: var(--text-secondary); line-height: 1.75; max-width: 320px; margin: 0 auto; }

    /* ═══════════════════════════════════════
       CTA BANNER
    ═══════════════════════════════════════ */
    .cta-banner {
      background: #0A1628; border-radius: var(--radius-lg);
      padding: 64px; text-align: center; position: relative; overflow: hidden;
    }
    [data-theme="dark"] .cta-banner { background: #1E293B; }
    .cta-banner::before {
      content: ''; position: absolute; top: -50%; right: -20%;
      width: 400px; height: 400px; border-radius: 50%;
      background: radial-gradient(circle, rgba(30,111,217,0.3) 0%, transparent 70%);
    }
    .cta-banner::after {
      content: ''; position: absolute; bottom: -40%; left: -10%;
      width: 300px; height: 300px; border-radius: 50%;
      background: radial-gradient(circle, rgba(30,111,217,0.15) 0%, transparent 70%);
    }
    .cta-banner > * { position: relative; z-index: 1; }
    .cta-title { font-size: clamp(28px, 4vw, 40px); font-weight: 700; color: white; margin-bottom: 12px; letter-spacing: -0.02em; }
    .cta-subtitle { font-size: 16px; color: rgba(255,255,255,0.6); margin-bottom: 32px; }

    /* ═══════════════════════════════════════
       FOOTER
    ═══════════════════════════════════════ */
    .footer { padding: 64px 0 32px; border-top: 1px solid var(--border-light); }
    .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 48px; margin-bottom: 48px; }
    .footer-brand { font-size: 22px; font-weight: 700; color: var(--ink); margin-bottom: 12px; }
    .footer-tagline { font-size: 14px; color: var(--text-muted); line-height: 1.6; margin-bottom: 24px; }
    .footer-social { display: flex; gap: 12px; }
    .footer-social a {
      width: 36px; height: 36px; border-radius: 50%;
      background: var(--card-bg); border: 1px solid var(--border);
      display: flex; align-items: center; justify-content: center;
      color: var(--text-secondary); transition: all var(--transition);
    }
    .footer-social a:hover { background: var(--primary-light); color: var(--primary); border-color: var(--primary); }
    .footer-social a svg { width: 16px; height: 16px; }
    .footer-col-title { font-size: 13px; font-weight: 600; color: var(--ink); margin-bottom: 16px; }
    .footer-link { display: block; font-size: 14px; color: var(--text-secondary); padding: 4px 0; transition: color var(--transition); }
    .footer-link:hover { color: var(--primary); }
    .footer-bottom { padding-top: 32px; border-top: 1px solid var(--border-light); text-align: center; font-size: 13px; color: var(--text-muted); }

    /* ═══════════════════════════════════════
       MOBILE MENU
    ═══════════════════════════════════════ */
    .mobile-btn { display: none; background: none; border: none; cursor: pointer; color: var(--text); padding: 4px; }
    .mobile-btn svg { width: 24px; height: 24px; }
    .mobile-overlay {
      position: fixed; inset: 0; z-index: 200;
      background: rgba(0,0,0,0.4); backdrop-filter: blur(4px);
      opacity: 0; pointer-events: none; transition: opacity 0.3s ease;
    }
    .mobile-overlay.open { opacity: 1; pointer-events: auto; }
    .mobile-drawer {
      position: fixed; top: 0; bottom: 0; z-index: 201;
      width: 300px; background: var(--surface); padding: 24px;
      display: flex; flex-direction: column; gap: 8px;
      box-shadow: -4px 0 24px rgba(0,0,0,0.1);
      transition: transform 0.35s cubic-bezier(0.4,0,0.2,1);
    }
    [dir="rtl"] .mobile-drawer { right: 0; transform: translateX(100%); }
    [dir="ltr"] .mobile-drawer { left: 0; transform: translateX(-100%); }
    .mobile-drawer.open { transform: translateX(0); }
    .mobile-close { align-self: flex-end; background: none; border: none; cursor: pointer; color: var(--text); padding: 4px; margin-bottom: 16px; }
    .mobile-close svg { width: 24px; height: 24px; }
    .mobile-link { font-size: 16px; font-weight: 500; color: var(--text); padding: 12px 0; border-bottom: 1px solid var(--border-light); display: block; }
    .mobile-controls { display: flex; align-items: center; gap: 12px; margin-top: 16px; justify-content: center; }

    /* ═══════════════════════════════════════
       RESPONSIVE
    ═══════════════════════════════════════ */
    @media (max-width: 1024px) {
      .features-grid { grid-template-columns: repeat(2, 1fr); }
      .footer-grid { grid-template-columns: 1fr 1fr; gap: 32px; }
    }
    @media (max-width: 768px) {
      .nav-links, .nav-actions .btn-nav { display: none; }
      .mobile-btn { display: block; }
      .hero { min-height: auto; padding: 120px 0 60px; }
      .hero-title { font-size: 36px; }
      .hero-subtitle { font-size: 16px; }
      .stats-bar { grid-template-columns: 1fr; }
      .about-layout { grid-template-columns: 1fr; gap: 40px; }
      .features-grid { grid-template-columns: 1fr; }
      .steps-row { grid-template-columns: repeat(2, 1fr); gap: 32px; }
      .steps-row::before { display: none; }
      .mission-grid { grid-template-columns: 1fr; }
      .cta-banner { padding: 40px 24px; }
      .footer-grid { grid-template-columns: 1fr; gap: 32px; }
      .section { padding: 64px 0; }
      .btn-lg { padding: 14px 24px; font-size: 15px; }
    }
    @media (max-width: 480px) {
      .hero-actions { flex-direction: column; }
      .hero-actions .btn { width: 100%; justify-content: center; }
      .steps-row { grid-template-columns: 1fr; gap: 24px; }
    }

    /* utility to hide text for a language */
    [data-lang="ar"] .en-only { display: none !important; }
    [data-lang="en"] .ar-only { display: none !important; }
  </style>

<style>
html, body { color-scheme: light dark; }
:root { --btn-text: #FFFFFF; --btn-bg: var(--primary); }
[data-theme="dark"] { --btn-text: #0B1120; --btn-bg: var(--primary); }
</style>

</head>
<body data-lang="ar" data-theme="light">

  <!-- ═══ NAVIGATION ═══ -->
  <nav class="nav" id="navbar">
    <div class="nav-inner">
      <a href="/" class="nav-brand">
        <span class="ar-only">إدراك</span>
        <span class="en-only">Idraak</span>
      </a>
      <div class="nav-links">
        <a href="/courses" class="nav-link"><span class="ar-only">الكورسات</span><span class="en-only">Courses</span></a>
        <a href="/lessons" class="nav-link"><span class="ar-only">الدروس</span><span class="en-only">Lessons</span></a>
        <a href="/login" class="nav-link"><span class="ar-only">تسجيل دخول</span><span class="en-only">Log in</span></a>
      </div>
      <div class="nav-actions">
        <!-- Theme Toggle -->
        <div class="theme-toggle" id="themeToggle" title="Dark / Light">
          <div class="theme-knob is-light" id="themeKnob">☀️</div>
        </div>
        <!-- Lang Toggle -->
        <div class="lang-toggle" id="langToggle">
          <span class="lang-opt active" data-l="ar">ع</span>
          <span class="lang-opt" data-l="en">En</span>
        </div>
        <a href="/register" class="btn btn-primary btn-nav"><span class="ar-only">حساب جديد</span><span class="en-only">Sign up</span></a>
        <button class="mobile-btn" id="mobileOpen">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
      </div>
    </div>
  </nav>

  <!-- Mobile Drawer -->
  <div class="mobile-overlay" id="mobileOverlay"></div>
  <div class="mobile-drawer" id="mobileDrawer">
    <button class="mobile-close" id="mobileClose">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>
    <a href="/courses" class="mobile-link"><span class="ar-only">الكورسات</span><span class="en-only">Courses</span></a>
    <a href="/lessons" class="mobile-link"><span class="ar-only">الدروس</span><span class="en-only">Lessons</span></a>
    <a href="/login" class="mobile-link"><span class="ar-only">تسجيل دخول</span><span class="en-only">Log in</span></a>
    <div style="margin-top:16px;">
      <a href="/register" class="btn btn-primary" style="width:100%;justify-content:center;">
        <span class="ar-only">حساب جديد</span><span class="en-only">Sign up</span>
      </a>
    </div>
    <div class="mobile-controls">
      <div class="theme-toggle" id="themeToggleMobile">
        <div class="theme-knob is-light" id="themeKnobMobile">☀️</div>
      </div>
      <div class="lang-toggle" id="langToggleMobile" style="flex:1;">
        <span class="lang-opt active" data-l="ar">عربي</span>
        <span class="lang-opt" data-l="en">English</span>
      </div>
    </div>
  </div>

  <!-- ═══ HERO ═══ -->
  <section class="hero">
    <div class="container">
      <div class="hero-content">
        <div class="hero-eyebrow">
          <span class="hero-eyebrow-dot"></span>
          <span class="ar-only">منصة تعليمية مصغّرة</span>
          <span class="en-only">Micro-learning marketplace</span>
        </div>
        <h1 class="hero-title">
          <span class="ar-only">تعلّم اللي محتاجه.<br><span class="hero-title-accent">بس.</span></span>
          <span class="en-only">Learn what you need.<br><span class="hero-title-accent">Only.</span></span>
        </h1>
        <p class="hero-subtitle">
          <span class="ar-only">إدراك سوق تعليمي مبني على فكرة بسيطة: مش لازم تشتري كورس كامل عشان تتعلم حاجة واحدة. اختار الدرس، ادفع، واتفرج فورًا.</span>
          <span class="en-only">Idraak is a learning marketplace built on a simple idea: you shouldn't have to buy a full course to learn one thing. Pick a lesson, pay, and watch instantly.</span>
        </p>
        <div class="hero-actions">
          <a href="/courses" class="btn btn-primary btn-lg">
            <span class="ar-only">تصفّح الدروس</span>
            <span class="en-only">Browse Lessons</span>
            <span class="arrow-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg></span>
          </a>
          <a href="/register" class="btn btn-ghost btn-lg">
            <span class="ar-only">سجّل مجانًا</span>
            <span class="en-only">Sign up free</span>
          </a>
        </div>
      </div>

      <div class="stats-bar">
        <div class="stat-item">
          <div class="stat-value">١٠٠٪<span class="en-only" style="display:none;">100%</span></div>
          <div class="stat-label"><span class="ar-only">وصول فوري بعد الدفع</span><span class="en-only">Instant access after payment</span></div>
        </div>
        <div class="stat-item">
          <div class="stat-emoji">💬</div>
          <div class="stat-label"><span class="ar-only">متابعة عبر الواتساب</span><span class="en-only">WhatsApp support</span></div>
        </div>
        <div class="stat-item">
          <div class="stat-emoji">🇪🇬</div>
          <div class="stat-label"><span class="ar-only">ادفع بالجنيه المصري</span><span class="en-only">Pay in Egyptian Pounds</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══ ABOUT ═══ -->
  <section class="section section-alt" id="about">
    <div class="container">
      <div class="about-layout">
        <div>
          <div class="section-label"><span class="ar-only">عن إدراك</span><span class="en-only">About Idraak</span></div>
          <h2 class="section-title"><span class="ar-only">تعليم مبني على الفهم، مش الكمية</span><span class="en-only">Learning built on understanding, not volume</span></h2>
          <p class="section-desc"><span class="ar-only">إدراك مش مجرد منصة كورسات. إحنا سوق تعليمي بيخلّي المعلم ينشر درس واحد ويبدأ يكسب، والطالب يدفع بس على اللي محتاجه. بدون تعقيد، بدون اشتراكات، بدون إجبار.</span><span class="en-only">Idraak isn't just another course platform. It's a learning marketplace where teachers publish a single lesson and start earning, and students pay only for what they need. No complexity, no subscriptions, no lock-in.</span></p>
        </div>
        <div class="about-points">
          <div class="about-point">
            <div class="about-icon">📖</div>
            <div>
              <div class="about-point-title"><span class="ar-only">كل درس منتج مستقل</span><span class="en-only">Every lesson is a product</span></div>
              <div class="about-point-desc"><span class="ar-only">الدرس ليه سعره وصفحته. مش لازم يكون جزء من كورس.</span><span class="en-only">Each lesson has its own price and page. No course required.</span></div>
            </div>
          </div>
          <div class="about-point">
            <div class="about-icon">⚡</div>
            <div>
              <div class="about-point-title"><span class="ar-only">وصول فوري بعد الدفع</span><span class="en-only">Instant access after payment</span></div>
              <div class="about-point-desc"><span class="ar-only">لحظة ما الدفع يتأكد، المحتوى يفتح تلقائيًا. بدون انتظار.</span><span class="en-only">The moment payment is confirmed, content unlocks automatically.</span></div>
            </div>
          </div>
          <div class="about-point">
            <div class="about-icon">💳</div>
            <div>
              <div class="about-point-title"><span class="ar-only">ادفع بطريقتك</span><span class="en-only">Pay your way</span></div>
              <div class="about-point-desc"><span class="ar-only">انستا باي، محفظة إلكترونية، أو فيزا. اختار اللي يريّحك.</span><span class="en-only">InstaPay, e-wallet, or Visa. Choose what works for you.</span></div>
            </div>
          </div>
          <div class="about-point">
            <div class="about-icon">💬</div>
            <div>
              <div class="about-point-title"><span class="ar-only">دعم عبر واتساب</span><span class="en-only">WhatsApp support</span></div>
              <div class="about-point-desc"><span class="ar-only">أي مشكلة؟ تواصل معانا مباشرة على واتساب.</span><span class="en-only">Any issue? Reach us directly on WhatsApp.</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══ FEATURES ═══ -->
  <section class="section section-blue" id="features">
    <div class="container">
      <div class="section-center">
        <div class="section-label"><span class="ar-only">المميزات</span><span class="en-only">Features</span></div>
        <h2 class="section-title"><span class="ar-only">كل اللي محتاجه في مكان واحد</span><span class="en-only">Everything you need, nothing you don't</span></h2>
      </div>
      <div class="features-grid">
        <div class="feature-card">
          <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polygon points="10,8 16,12 10,16" fill="currentColor" stroke="none"/></svg></div>
          <div class="feature-title"><span class="ar-only">دروس مستقلة</span><span class="en-only">Standalone lessons</span></div>
          <div class="feature-desc"><span class="ar-only">كل درس فيديو واحد بسعر واحد. اشتري بس اللي عايزه.</span><span class="en-only">One video, one price. Buy only what you want to learn.</span></div>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M16.5 9.4l-9-5.19M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/><polyline points="3.27,6.96 12,12.01 20.73,6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg></div>
          <div class="feature-title"><span class="ar-only">كورسات كحزم</span><span class="en-only">Course bundles</span></div>
          <div class="feature-desc"><span class="ar-only">المعلم يقدر يجمّع دروس في كورس بسعر مخفض.</span><span class="en-only">Teachers can group lessons into courses at a discount.</span></div>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/><line x1="6" y1="15" x2="10" y2="15"/></svg></div>
          <div class="feature-title"><span class="ar-only">طرق دفع متعددة</span><span class="en-only">Multiple payment methods</span></div>
          <div class="feature-desc"><span class="ar-only">انستا باي، محفظة إلكترونية (فودافون كاش وغيرها)، أو فيزا.</span><span class="en-only">InstaPay, e-wallets (Vodafone Cash &amp; more), or Visa.</span></div>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polygon points="13,2 3,14 12,14 11,22 21,10 12,10"/></svg></div>
          <div class="feature-title"><span class="ar-only">فتح فوري</span><span class="en-only">Instant unlock</span></div>
          <div class="feature-desc"><span class="ar-only">الدفع يتأكد والمحتوى يفتح في ثواني. بدون انتظار.</span><span class="en-only">Payment confirms and content opens in seconds. No waiting.</span></div>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg></div>
          <div class="feature-title"><span class="ar-only">اتفرج من أي مكان</span><span class="en-only">Watch from anywhere</span></div>
          <div class="feature-desc"><span class="ar-only">من الموبايل أو الكمبيوتر. في البيت أو المواصلات.</span><span class="en-only">Phone or computer. At home or on the go.</span></div>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/><line x1="9" y1="10" x2="15" y2="10"/></svg></div>
          <div class="feature-title"><span class="ar-only">دعم مباشر</span><span class="en-only">Direct support</span></div>
          <div class="feature-desc"><span class="ar-only">محتاج مساعدة؟ كلمنا على واتساب وهنرد عليك.</span><span class="en-only">Need help? Message us on WhatsApp and we'll respond.</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══ HOW IT WORKS ═══ -->
  <section class="section section-alt" id="how">
    <div class="container">
      <div class="section-center">
        <div class="section-label"><span class="ar-only">إزاي بيشتغل</span><span class="en-only">How it works</span></div>
        <h2 class="section-title"><span class="ar-only">٤ خطوات وبس</span><span class="en-only">4 steps. That's it.</span></h2>
      </div>
      <div class="steps-row">
        <div class="step-item">
          <div class="step-num"><span class="ar-only">١</span><span class="en-only">1</span></div>
          <div class="step-title"><span class="ar-only">تصفّح</span><span class="en-only">Browse</span></div>
          <div class="step-desc"><span class="ar-only">افتح الكتالوج وابحث عن الموضوع اللي عايز تتعلمه.</span><span class="en-only">Open the catalog and search for what you want to learn.</span></div>
        </div>
        <div class="step-item">
          <div class="step-num"><span class="ar-only">٢</span><span class="en-only">2</span></div>
          <div class="step-title"><span class="ar-only">اختار</span><span class="en-only">Choose</span></div>
          <div class="step-desc"><span class="ar-only">درس واحد أو كورس كامل. السعر واضح من الأول.</span><span class="en-only">A single lesson or a full course. Price is clear upfront.</span></div>
        </div>
        <div class="step-item">
          <div class="step-num"><span class="ar-only">٣</span><span class="en-only">3</span></div>
          <div class="step-title"><span class="ar-only">ادفع</span><span class="en-only">Pay</span></div>
          <div class="step-desc"><span class="ar-only">انستا باي، محفظة إلكترونية، أو فيزا. اللي يناسبك.</span><span class="en-only">InstaPay, e-wallet, or Visa. Whatever works for you.</span></div>
        </div>
        <div class="step-item">
          <div class="step-num"><span class="ar-only">٤</span><span class="en-only">4</span></div>
          <div class="step-title"><span class="ar-only">اتفرّج</span><span class="en-only">Watch</span></div>
          <div class="step-desc"><span class="ar-only">المحتوى يفتح فورًا. ابدأ التعلم في نفس اللحظة.</span><span class="en-only">Content unlocks instantly. Start learning right now.</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══ MISSION ═══ -->
  <section class="section section-blue" id="mission">
    <div class="container">
      <div class="section-center">
        <div class="section-label"><span class="ar-only">ليه إدراك</span><span class="en-only">Why Idraak</span></div>
        <h2 class="section-title"><span class="ar-only">عشان كل طالب يستاهل فرصة</span><span class="en-only">Because every student deserves a chance</span></h2>
        <p class="section-desc"><span class="ar-only">إحنا مؤمنين إن التعليم مش رفاهية. كل واحد عنده حلم وعايز يتعلم يستحق منصة تساعده يوصل — مش تعقّده.</span><span class="en-only">We believe education isn't a luxury. Everyone with a dream and a desire to learn deserves a platform that helps them get there — not one that complicates things.</span></p>
      </div>
      <div class="mission-grid">
        <div class="mission-card">
          <div class="mission-emoji">🎓</div>
          <div class="mission-card-title"><span class="ar-only">تعلّم وارفع راسك</span><span class="en-only">Learn and hold your head high</span></div>
          <div class="mission-card-desc"><span class="ar-only">مش لازم تبقى في أحسن جامعة عشان تتعلم حاجة قيمة. درس واحد ممكن يغيّر مسارك المهني بالكامل.</span><span class="en-only">You don't need to be at the best university to learn something valuable. One lesson can change your entire career path.</span></div>
        </div>
        <div class="mission-card">
          <div class="mission-emoji">💪</div>
          <div class="mission-card-title"><span class="ar-only">ابني نفسك خطوة خطوة</span><span class="en-only">Build yourself step by step</span></div>
          <div class="mission-card-desc"><span class="ar-only">مش لازم تتعلم كل حاجة مرة واحدة. اتعلم اللي محتاجه النهاردة، وبكره ارجع اتعلم حاجة تانية.</span><span class="en-only">You don't have to learn everything at once. Learn what you need today, and come back tomorrow for something new.</span></div>
        </div>
        <div class="mission-card">
          <div class="mission-emoji">🌍</div>
          <div class="mission-card-title"><span class="ar-only">التعليم حق مش امتياز</span><span class="en-only">Education is a right, not a privilege</span></div>
          <div class="mission-card-desc"><span class="ar-only">بأقل سعر ممكن، بلغتك، ومن موبايلك. إدراك موجود عشان يخلّي التعليم في إيدك فعلًا.</span><span class="en-only">At the lowest possible price, in your language, from your phone. Idraak exists to put education in your hands.</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══ CTA ═══ -->
  <section class="section">
    <div class="container">
      <div class="cta-banner">
        <h2 class="cta-title"><span class="ar-only">جاهز تبدأ؟</span><span class="en-only">Ready to start?</span></h2>
        <p class="cta-subtitle"><span class="ar-only">سجّل دلوقتي وابدأ رحلة التعلم.</span><span class="en-only">Sign up now and begin your learning journey.</span></p>
        <a href="/register" class="btn-white">
          <span class="ar-only">ابدأ مجانًا</span>
          <span class="en-only">Get started free</span>
          <span class="arrow-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg></span>
        </a>
      </div>
    </div>
  </section>

  <!-- ═══ FOOTER ═══ -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand"><span class="ar-only">إدراك</span><span class="en-only">Idraak</span></div>
          <div class="footer-tagline"><span class="ar-only">درس واحد. دفعة واحدة. وصول فوري.</span><span class="en-only">One lesson. One payment. Instant access.</span></div>
          <div class="footer-social">
            <a href="#" aria-label="Twitter"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
            <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg></a>
            <a href="#" aria-label="YouTube"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33A2.78 2.78 0 003.4 19.13C5.12 19.56 12 19.56 12 19.56s6.88 0 8.6-.46a2.78 2.78 0 001.94-1.93 29 29 0 00.46-5.33 29 29 0 00-.46-5.42z"/><polygon points="9.75,15.02 15.5,11.75 9.75,8.48"/></svg></a>
          </div>
        </div>
        <div>
          <div class="footer-col-title"><span class="ar-only">المنصة</span><span class="en-only">Platform</span></div>
          <a href="/courses" class="footer-link"><span class="ar-only">الكورسات</span><span class="en-only">Courses</span></a>
          <a href="/lessons" class="footer-link"><span class="ar-only">الدروس</span><span class="en-only">Lessons</span></a>
          <a href="/categories" class="footer-link"><span class="ar-only">التصنيفات</span><span class="en-only">Categories</span></a>
        </div>
        <div>
          <div class="footer-col-title"><span class="ar-only">الحساب</span><span class="en-only">Account</span></div>
          <a href="/profile" class="footer-link"><span class="ar-only">البروفايل</span><span class="en-only">Profile</span></a>
          <a href="/payments" class="footer-link"><span class="ar-only">سجل المدفوعات</span><span class="en-only">Payment History</span></a>
          <a href="/my-lessons" class="footer-link"><span class="ar-only">مشترياتي</span><span class="en-only">My Lessons</span></a>
        </div>
        <div>
          <div class="footer-col-title"><span class="ar-only">الدعم</span><span class="en-only">Support</span></div>
          <a href="/contact" class="footer-link"><span class="ar-only">تواصل معنا</span><span class="en-only">Contact Us</span></a>
          <a href="/faq" class="footer-link"><span class="ar-only">الأسئلة الشائعة</span><span class="en-only">FAQ</span></a>
          <a href="https://wa.me/" class="footer-link"><span class="ar-only">واتساب</span><span class="en-only">WhatsApp</span></a>
        </div>
      </div>
      <div class="footer-bottom"><span class="ar-only">© ٢٠٢٦ إدراك. كل الحقوق محفوظة.</span><span class="en-only">© 2026 Idraak. All rights reserved.</span></div>
    </div>
  </footer>

  <!-- ═══════════════════════════════════════
       JAVASCRIPT
  ═══════════════════════════════════════ -->
  <script>
    (function () {
      const $ = (s) => document.querySelector(s);
      const $$ = (s) => document.querySelectorAll(s);

      // ── STATE ──
      let currentLang = "ar";
      let currentTheme = "light";

      // ── THEME TOGGLE ──
      function setTheme(theme) {
        currentTheme = theme;
        document.body.setAttribute("data-theme", theme);
        const isDark = theme === "dark";
        $$(".theme-knob").forEach((knob) => {
          knob.className = "theme-knob " + (isDark ? "is-dark" : "is-light");
          knob.textContent = isDark ? "🌙" : "☀️";
        });
      }

      function toggleTheme() {
        setTheme(currentTheme === "light" ? "dark" : "light");
      }

      $("#themeToggle").addEventListener("click", toggleTheme);
      $("#themeToggleMobile").addEventListener("click", toggleTheme);

      // ── LANGUAGE TOGGLE ──
      function setLang(lang) {
        currentLang = lang;
        const html = document.documentElement;
        document.body.setAttribute("data-lang", lang);
        html.setAttribute("lang", lang === "ar" ? "ar" : "en");
        html.setAttribute("dir", lang === "ar" ? "rtl" : "ltr");
        document.body.style.fontFamily = lang === "ar"
          ? "var(--font-ar)" : "var(--font-en)";

        // Update stat value for 100%
        const statVal = $(".stat-value");
        if (statVal) statVal.textContent = lang === "ar" ? "١٠٠٪" : "100%";

        // Update active states on all lang toggles
        $$(".lang-opt").forEach((opt) => {
          opt.classList.toggle("active", opt.getAttribute("data-l") === lang);
        });

        // Close mobile menu on lang change
        closeMobile();
      }

      function toggleLang() {
        setLang(currentLang === "ar" ? "en" : "ar");
      }

      $("#langToggle").addEventListener("click", toggleLang);
      $("#langToggleMobile").addEventListener("click", toggleLang);

      // ── NAV SCROLL ──
      window.addEventListener("scroll", function () {
        $("#navbar").classList.toggle("scrolled", window.scrollY > 20);
      });

      // ── MOBILE MENU ──
      function openMobile() {
        $("#mobileOverlay").classList.add("open");
        $("#mobileDrawer").classList.add("open");
      }
      function closeMobile() {
        $("#mobileOverlay").classList.remove("open");
        $("#mobileDrawer").classList.remove("open");
      }

      $("#mobileOpen").addEventListener("click", openMobile);
      $("#mobileClose").addEventListener("click", closeMobile);
      $("#mobileOverlay").addEventListener("click", closeMobile);
    })();
  </script>
</body>
</html>
