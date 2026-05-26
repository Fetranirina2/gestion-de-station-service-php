<?php
// Page d'accueil publique — FuelMind AI
// Design adapté du thème SymétrieLab
$connecte = isLoggedIn();
$nomUser  = htmlspecialchars($_SESSION['user_nom'] ?? '');
$lang     = $_SESSION['lang'] ?? 'fr';

// Traductions landing
$t = function(string $fr, string $en) use ($lang): string {
  return $lang === 'fr' ? $fr : $en;
};
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" data-theme="dark">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FuelMind AI — <?= $t('Gestion intelligente de station-service', 'Smart gas station management') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    :root {
      --bg:         #0b1121;
      --nav-bg:     rgba(11,17,33,0.88);
      --surface:    rgba(255,255,255,0.45);
      --surface2:   rgba(255,255,255,0.30);
      --bord:       rgba(255,255,255,0.15);
      --bord2:      rgba(255,255,255,0.25);
      --bleu:       #3b82f6;
      --bleu-dim:   rgba(59,130,246,0.1);
      --txt:        #f1f5f9;
      --txt2:       #94a3b8;
      --txt3:       #64748b;
      --noir:       #0a0a0f;
      --accent:     #3b82f6;
      --vert:       #10b981;
      --orange:     #f97316;
      --cyan:       #06b6d4;
      --footer-bg:  rgba(15,10,5,0.72);
      --logos-bg:   transparent;
      --ombre:      0 8px 32px rgba(100,60,20,0.12), 0 2px 8px rgba(0,0,0,0.08);
      --ombre-lg:   0 16px 48px rgba(100,60,20,0.18), 0 4px 16px rgba(0,0,0,0.10);
      --ease:       cubic-bezier(.16,1,.3,1);
      --serif:      'Instrument Serif', Georgia, serif;
      --sans:       'Inter', sans-serif;
    }

    [data-theme="light"] {
      --bg:         #f0f2f5;
      --nav-bg:     rgba(240,242,245,0.88);
      --surface:    rgba(255,255,255,0.55);
      --surface2:   rgba(255,255,255,0.35);
      --bord:       rgba(255,255,255,0.50);
      --bord2:      rgba(255,255,255,0.65);
      --bleu:       #3b82f6;
      --bleu-dim:   rgba(59,130,246,0.06);
      --txt:        #111827;
      --txt2:       #4b5563;
      --txt3:       #9ca3af;
      --noir:       #0b1121;
      --vert:       #10b981;
      --orange:     #f97316;
      --cyan:       #06b6d4;
      --footer-bg:  rgba(15,10,5,0.85);
      --logos-bg:   transparent;
      --ombre:      0 8px 32px rgba(100,60,20,0.08), 0 2px 8px rgba(0,0,0,0.04);
      --ombre-lg:   0 16px 48px rgba(100,60,20,0.12), 0 4px 16px rgba(0,0,0,0.06);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; font-size: 16px; }

    body {
      font-family: var(--sans);
      background: radial-gradient(ellipse at top left, #d4a96a 0%, #c8956a 20%, #e8d5b0 50%, #b8906a 80%, #8b6040 100%);
      background-attachment: fixed;
      color: var(--txt);
      overflow-x: hidden;
      line-height: 1.6;
      position: relative;
    }

    [data-theme="dark"] body {
      background: radial-gradient(ellipse at top left, #2c1a0e 0%, #1a0f07 40%, #3d2410 70%, #1a0f07 100%);
      background-attachment: fixed;
    }

    body::before {
      content: '';
      position: fixed; inset: 0; z-index: 0;
      background: rgba(255, 248, 240, 0.58);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      pointer-events: none;
    }

    [data-theme="dark"] body::before {
      background: rgba(15, 10, 5, 0.65);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
    }

    body > * {
      position: relative;
      z-index: 1;
    }

    .nav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 40px; height: 58px;
      background: rgba(255, 255, 255, 0.50);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.40);
      transition: box-shadow .3s;
    }
    [data-theme="dark"] .nav {
      background: rgba(20, 12, 5, 0.70);
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .nav.scrolled { box-shadow: 0 8px 32px rgba(100,60,20,0.12); }

    .nav-logo { display: flex; align-items: center; text-decoration: none; }
    .nav-logo img { height: 80px; width: auto; object-fit: contain; display: block; }

    .nav-liens { display: flex; align-items: center; gap: 28px; }
    .nav-lien {
      font-size: .82rem; font-weight: 500; color: var(--txt2);
      text-decoration: none; transition: color .15s;
    }
    .nav-lien:hover { color: var(--txt); }

    .nav-actions { display: flex; align-items: center; gap: 6px; }

    .nav-burger {
      display: none; width: 34px; height: 34px; border-radius: 7px;
      background: transparent; border: none;
      color: var(--txt2); font-size: 1.1rem; cursor: pointer;
      transition: all .15s; flex-shrink: 0;
    }
    .nav-burger:hover { background: rgba(255,255,255,0.06); color: var(--txt); }
    [data-theme="light"] .nav-burger:hover { background: rgba(0,0,0,0.05); }
    .nav-btn-icon {
      width: 34px; height: 34px; border-radius: 7px;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      border: 1px solid rgba(255, 255, 255, 0.20);
      color: var(--txt2); font-size: .95rem;
      display: grid; place-items: center; cursor: pointer;
      transition: all .15s; flex-shrink: 0;
    }
    .nav-btn-icon:hover { background: rgba(255,255,255,0.25); color: var(--txt); }
    [data-theme="dark"] .nav-btn-icon { background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.08); }
    [data-theme="dark"] .nav-btn-icon:hover { background: rgba(255,255,255,0.10); }

    .lang-switcher {
      position: relative;
      display: flex; align-items: center; gap: 2px;
      background: rgba(255, 255, 255, 0.20);
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      border-radius: 7px; padding: 3px;
      transition: background .2s;
    }
    .lang-switcher:hover { background: rgba(255,255,255,0.30); }
    [data-theme="dark"] .lang-switcher { background: rgba(255,255,255,0.06); }
    [data-theme="dark"] .lang-switcher:hover { background: rgba(255,255,255,0.10); }
    .lang-option {
      position: relative; z-index: 1;
      display: flex; align-items: center; justify-content: center;
      width: 28px; height: 22px; border-radius: 5px;
      cursor: pointer; transition: all .15s;
      opacity: .5;
    }
    .lang-option.active { opacity: 1; }
    .lang-option .lang-flag { width: 18px; height: 13px; border-radius: 2px; display: block; }
    .lang-slider {
      position: absolute; top: 3px; left: 3px;
      width: 28px; height: 22px; border-radius: 5px;
      background: rgba(255,255,255,0.08);
      transition: transform .2s var(--ease); z-index: 0;
    }
    [data-theme="light"] .lang-slider { background: rgba(0,0,0,0.06); }
    .lang-option[data-lang="en"].active ~ .lang-slider { transform: translateX(30px); }

    .btn-nav-login {
      font-size: .82rem; font-weight: 600; color: var(--txt);
      text-decoration: none; padding: 7px 14px;
      border-radius: 7px;
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      border: 1px solid rgba(255, 255, 255, 0.15);
      transition: background .15s;
    }
    .btn-nav-login:hover { background: rgba(255,255,255,0.25); }
    [data-theme="dark"] .btn-nav-login { background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.08); }
    [data-theme="dark"] .btn-nav-login:hover { background: rgba(255,255,255,0.10); }
    .btn-nav-cta {
      font-size: .82rem; font-weight: 700; color: #fff;
      text-decoration: none; padding: 7px 16px;
      background: var(--bleu); border-radius: 7px;
      transition: all .15s; letter-spacing: -.01em;
    }
    .btn-nav-cta:hover { background: #2563eb; transform: translateY(-1px); }

    .hero {
      min-height: auto;
      padding: 140px 60px 100px;
      position: relative;
      background: url('assets/images/fond.png') center/cover no-repeat;
    }
    [data-theme="light"] .hero .hero-titre,
    [data-theme="light"] .hero .hero-titre-saas,
    [data-theme="light"] .hero .hero-titre-saas strong,
    [data-theme="light"] .hero .hero-sous-titre,
    [data-theme="light"] .hero .hero-note,
    [data-theme="light"] .hero .hero-badge-label,
    [data-theme="light"] .hero .hero-badge { color: #fff; }
    [data-theme="light"] .hero .hero-badge { background: rgba(0,0,0,0.20); border-color: rgba(255,255,255,0.15); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); }
    [data-theme="light"] .hero .btn-hero-secondary { background: rgba(255,255,255,0.12); border-color: rgba(255,255,255,0.2); color: #fff; backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); }
    [data-theme="light"] .hero .btn-hero-secondary:hover { background: rgba(255,255,255,0.25); }
    [data-theme="dark"] .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(15, 10, 5, 0.10);
      backdrop-filter: blur(2px);
      -webkit-backdrop-filter: blur(2px);
      z-index: 0;
    }
    [data-theme="dark"] .hero::before {
      background: rgba(15, 10, 5, 0.10);
      backdrop-filter: blur(2px);
      -webkit-backdrop-filter: blur(4px);
    }
    .hero-inner,
    .hero-gauche {
      position: relative;
      z-index: 1;
    }

    .hero-inner {
      max-width: 700px;
      display: flex;
      flex-direction: column;
    }

    .hero-gauche {
      display: flex; flex-direction: column;
      animation: fadeUp .6s var(--ease) both;
    }

    .hero-badge {
      display: inline-flex; align-items: center; gap: 7px;
      padding: 5px 12px; border-radius: 999px;
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      border: 1px solid rgba(255, 255, 255, 0.30);
      font-size: .75rem; font-weight: 600; color: var(--txt2);
      margin-bottom: 24px; box-shadow: var(--ombre);
      width: fit-content;
    }
    [data-theme="dark"] .hero-badge {
      background: rgba(0,0,0,0.25);
      border-color: rgba(255,255,255,0.12);
    }
    .hero-badge-dot {
      width: 6px; height: 6px; border-radius: 50%;
      background: var(--vert); animation: pulse 2s infinite;
    }
    @keyframes pulse {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: .6; transform: scale(1.3); }
    }

    .hero-badge-label {
      font-size: .82rem; font-weight: 500; color: var(--txt2);
      letter-spacing: .01em; margin-bottom: 12px;
    }

    .hero-titre {
      font-family: var(--serif);
      font-size: clamp(2.8rem, 4.5vw, 4rem);
      line-height: 1.08;
      color: var(--txt);
      letter-spacing: -.04em;
      margin-bottom: 6px;
    }
    .hero-titre em { font-style: italic; color: var(--bleu); }

    .hero-titre-saas {
      font-family: var(--serif);
      font-size: clamp(1.4rem, 2.5vw, 1.9rem);
      line-height: 1.3;
      color: var(--txt2);
      letter-spacing: -.02em;
      margin-bottom: 20px;
      font-weight: 400;
    }
    .hero-titre-saas strong { color: var(--txt); font-weight: 700; }

    .hero-sous-titre {
      font-size: .95rem; font-weight: 400;
      color: var(--txt2); line-height: 1.7;
      margin-bottom: 32px; max-width: 440px;
    }

    .hero-actions {
      display: flex; align-items: center; gap: 12px;
      flex-wrap: wrap; margin-bottom: 16px;
    }
    .btn-hero-primary {
      display: flex; align-items: center; gap: 8px;
      padding: 12px 22px; background: var(--bleu);
      color: #fff; border-radius: 9px; font-weight: 700;
      font-size: .88rem; text-decoration: none;
      transition: all .18s var(--ease); letter-spacing: -.01em;
      box-shadow: 0 2px 8px rgba(59,130,246,0.3);
    }
    .btn-hero-primary:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(59,130,246,0.4); }
    .btn-hero-secondary {
      display: flex; align-items: center; gap: 8px;
      padding: 12px 22px; background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      color: var(--txt); border: 1px solid rgba(255, 255, 255, 0.35);
      border-radius: 9px; font-weight: 600;
      font-size: .88rem; text-decoration: none;
      transition: all .18s var(--ease);
      box-shadow: var(--ombre);
    }
    .btn-hero-secondary:hover { background: rgba(255,255,255,0.35); border-color: rgba(255,255,255,0.50); transform: translateY(-2px); box-shadow: var(--ombre-lg); }
    [data-theme="dark"] .btn-hero-secondary {
      background: rgba(255,255,255,0.08);
      border-color: rgba(255,255,255,0.12);
    }
    [data-theme="dark"] .btn-hero-secondary:hover {
      background: rgba(255,255,255,0.12);
    }

    .hero-note {
      font-size: .75rem; color: var(--txt3); font-weight: 500;
    }
    .hero-note span { margin: 0 6px; opacity: .4; }

    .hero-titre br { display: none; }
    .hero-sous-titre { max-width: 560px; }

    .section-logos {
      padding: 36px 0;
      text-align: center;
      border-top: 1px solid rgba(255,255,255,0.20);
      border-bottom: 1px solid rgba(255,255,255,0.20);
      background: rgba(255, 255, 255, 0.20);
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      overflow: hidden;
    }
    [data-theme="dark"] .section-logos {
      background: rgba(255,255,255,0.03);
      border-color: rgba(255,255,255,0.06);
    }
    .logos-titre {
      font-size: .75rem; font-weight: 600; color: var(--txt3);
      letter-spacing: .1em; text-transform: uppercase; margin-bottom: 20px;
    }
    .logos-carousel {
      position: relative; overflow: hidden;
      -webkit-mask-image: linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%);
      mask-image: linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%);
    }
    .logos-track {
      display: flex; align-items: center;
      width: max-content;
      animation: ticker 28s linear infinite;
    }
    .logos-track:hover { animation-play-state: paused; }
    @keyframes ticker {
      0%   { transform: translateX(0); }
      100% { transform: translateX(-16.666%); }
    }
    .logo-item {
      display: flex; flex-direction: column; align-items: center; gap: 7px;
      flex-shrink: 0; cursor: default; padding: 0 32px;
      transition: transform .2s var(--ease);
    }
    .logo-item:hover { transform: translateY(-3px); }
    .logo-item img { width: 36px; height: 36px; object-fit: contain; filter: brightness(0.8); }
    .logo-item span {
      font-size: .7rem; font-weight: 600; color: var(--txt3);
      white-space: nowrap; transition: color .15s;
    }
    .logo-item:hover span { color: var(--txt2); }

    .section { padding: 100px 40px; max-width: 1100px; margin: 0 auto; }
    .section-label {
      font-size: .75rem; font-weight: 700; color: var(--bleu);
      letter-spacing: .1em; text-transform: uppercase;
      margin-bottom: 12px;
    }
    .section-titre {
      font-family: var(--serif);
      font-size: clamp(2rem, 4vw, 3rem);
      line-height: 1.15; color: var(--txt);
      letter-spacing: -.03em; margin-bottom: 16px;
      max-width: 600px;
    }
    .section-titre em { font-style: italic; color: var(--bleu); }
    .section-sous-titre {
      font-size: 1rem; color: var(--txt2);
      max-width: 480px; line-height: 1.7; margin-bottom: 60px;
    }

    .grille-features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 1px;
      background: rgba(255,255,255,0.30);
      border: 1px solid rgba(255,255,255,0.35);
      border-radius: 18px;
      overflow: hidden;
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
    }
    [data-theme="dark"] .grille-features {
      background: rgba(255,255,255,0.08);
      border-color: rgba(255,255,255,0.10);
    }
    .feature-card {
      background: rgba(255, 255, 255, 0.40);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      padding: 32px 28px;
      transition: background .2s;
    }
    .feature-card:hover { background: rgba(255,255,255,0.55); }
    [data-theme="dark"] .feature-card {
      background: rgba(255,255,255,0.06);
    }
    [data-theme="dark"] .feature-card:hover {
      background: rgba(255,255,255,0.10);
    }
    .feature-icone {
      width: 40px; height: 40px; border-radius: 10px;
      display: grid; place-items: center;
      margin-bottom: 16px; font-size: 1.3rem;
    }
    .feature-icone.bleu  { background: rgba(59,130,246,0.12); }
    .feature-icone.vert  { background: rgba(16,185,129,0.12); }
    .feature-icone.orange{ background: rgba(249,115,22,0.12); }
    .feature-icone.cyan  { background: rgba(6,182,212,0.12); }
    .feature-icone.violet{ background: rgba(139,92,246,0.12); }
    .feature-titre {
      font-size: .95rem; font-weight: 700; color: var(--txt);
      margin-bottom: 8px; letter-spacing: -.01em;
    }
    .feature-desc {
      font-size: .84rem; color: var(--txt2); line-height: 1.6;
    }

    .etapes {
      display: grid; grid-template-columns: repeat(3, 1fr);
      gap: 40px; margin-top: 60px;
    }
    .etape { position: relative; }
    .etape-num {
      font-family: var(--serif); font-size: 3rem;
      color: rgba(255,255,255,0.06); font-weight: 400;
      line-height: 1; margin-bottom: 16px;
    }
    .etape-titre {
      font-size: 1rem; font-weight: 700; color: var(--txt);
      margin-bottom: 8px; letter-spacing: -.01em;
    }
    .etape-desc { font-size: .84rem; color: var(--txt2); line-height: 1.6; }
    .etape-ligne {
      position: absolute; top: 24px; right: -20px;
      width: 40px; height: 1px; background: var(--bord);
    }

    .section-fonc {
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      border-top: 1px solid rgba(255,255,255,0.20);
      border-bottom: 1px solid rgba(255,255,255,0.20);
    }
    [data-theme="dark"] .section-fonc {
      background: rgba(255,255,255,0.04);
      border-color: rgba(255,255,255,0.06);
    }
    .demo-card {
      background: rgba(255, 255, 255, 0.35);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border-radius: 14px;
      border: 1px solid rgba(255, 255, 255, 0.40);
    }
    [data-theme="dark"] .demo-card {
      background: rgba(15, 10, 5, 0.55);
      border-color: rgba(255,255,255,0.08);
    }
    .demo-barre {
      background: rgba(255,255,255,0.15);
      border-bottom: 1px solid rgba(255,255,255,0.10);
    }
    [data-theme="dark"] .demo-barre {
      background: rgba(0,0,0,0.20);
    }
    .footer { background: rgba(15, 10, 5, 0.72);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }
    .demo-stat { background: rgba(128,128,128,0.04); }
    .section-fonc-inner {
      max-width: 1100px; margin: 0 auto;
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 80px; align-items: center;
      padding: 100px 40px;
    }
    .fonc-titre {
      font-family: var(--serif);
      font-size: clamp(2rem, 3.5vw, 2.8rem);
      line-height: 1.15; letter-spacing: -.03em;
      margin-bottom: 16px; color: var(--txt);
    }
    .fonc-titre em { font-style: italic; color: var(--bleu); }
    .fonc-desc { font-size: .95rem; color: var(--txt2); line-height: 1.7; margin-bottom: 28px; }
    .fonc-features { display: flex; flex-direction: column; gap: 12px; }
    .fonc-feature {
      display: flex; align-items: flex-start; gap: 12px;
    }
    .fonc-feature-check {
      width: 20px; height: 20px; border-radius: 50%;
      background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.4);
      display: grid; place-items: center; flex-shrink: 0; margin-top: 2px;
    }
    .fonc-feature-check svg { width: 10px; height: 10px; stroke: #60a5fa; stroke-width: 2.5; fill: none; }
    .fonc-feature-texte { font-size: .88rem; color: var(--txt2); line-height: 1.5; }

    .demo-card {
      background: #0f172a; border-radius: 14px;
      border: 1px solid rgba(255,255,255,0.06);
      overflow: hidden;
      box-shadow: 0 24px 60px rgba(0,0,0,0.4);
    }
    .demo-barre {
      display: flex; align-items: center; gap: 7px;
      padding: 11px 14px; background: #0a0f1e;
      border-bottom: 1px solid rgba(255,255,255,0.04);
    }
    .demo-point { width: 9px; height: 9px; border-radius: 50%; }
    .demo-point:nth-child(1) { background: #ff5f57; }
    .demo-point:nth-child(2) { background: #febc2e; }
    .demo-point:nth-child(3) { background: #28c840; }
    .demo-content { padding: 20px; }
    .demo-header-ligne {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 14px;
    }
    .demo-titre-mock { font-size: .95rem; font-weight: 700; color: #fff; }
    .demo-badge-ia {
      font-size: .65rem; font-weight: 700; padding: 3px 8px;
      background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.4);
      color: #60a5fa; border-radius: 999px; letter-spacing: .05em;
    }
    .demo-stats {
      display: grid; grid-template-columns: repeat(4, 1fr);
      gap: 8px; margin-bottom: 14px;
    }
    .demo-stat {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(4px);
      -webkit-backdrop-filter: blur(4px);
      border-radius: 8px;
      padding: 10px; text-align: center;
      border: 1px solid rgba(255, 255, 255, 0.20);
    }
    [data-theme="dark"] .demo-stat {
      background: rgba(0,0,0,0.15);
      border-color: rgba(255,255,255,0.06);
    }
    .demo-stat-num {
      font-family: var(--serif); font-size: 1.3rem;
      color: #fff; line-height: 1; margin-bottom: 2px;
    }
    .demo-stat-label {
      font-size: .6rem; color: rgba(255,255,255,.4);
      text-transform: uppercase; letter-spacing: .04em;
    }
    .demo-barres { display: flex; flex-direction: column; gap: 8px; margin-bottom: 14px; }
    .demo-barre-row { display: flex; align-items: center; gap: 8px; }
    .demo-barre-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
    .demo-barre-track {
      flex: 1; height: 6px; background: rgba(255,255,255,0.06);
      border-radius: 3px; overflow: hidden;
    }
    .demo-barre-fill {
      height: 100%; border-radius: 3px;
      transition: width .6s var(--ease);
    }
    .demo-barre-label { font-size: .65rem; color: rgba(255,255,255,.4); min-width: 28px; text-align: right; }

    .section-apropos {
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      border-top: 1px solid rgba(255,255,255,0.20);
    }
    [data-theme="dark"] .section-apropos {
      background: rgba(255,255,255,0.04);
      border-top-color: rgba(255,255,255,0.06);
    }
    .apropos-inner {
      max-width: 1100px; margin: 0 auto;
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 80px; align-items: center;
      padding: 100px 40px;
    }
    .apropos-avatar {
      width: 72px; height: 72px; border-radius: 18px;
      background: linear-gradient(135deg, rgba(59,130,246,0.30), rgba(6,182,212,0.30));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid rgba(255,255,255,0.30);
      display: grid; place-items: center;
      margin-bottom: 24px; font-size: 2rem;
      box-shadow: 0 8px 24px rgba(59,130,246,0.15);
    }
    [data-theme="dark"] .apropos-avatar {
      background: linear-gradient(135deg, rgba(59,130,246,0.15), rgba(6,182,212,0.15));
      border-color: rgba(255,255,255,0.08);
    }
    .apropos-titre {
      font-family: var(--serif);
      font-size: clamp(1.8rem, 3vw, 2.4rem);
      line-height: 1.2; letter-spacing: -.03em;
      margin-bottom: 16px; color: var(--txt);
    }
    .apropos-titre em { font-style: italic; color: var(--bleu); }
    .apropos-texte {
      font-size: .93rem; color: var(--txt2);
      line-height: 1.8; margin-bottom: 24px;
    }
    .apropos-badges { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 28px; }
    .tech-badge {
      font-family: var(--sans); font-size: .72rem; font-weight: 500;
      padding: 5px 11px; border-radius: 6px;
      background: rgba(255, 255, 255, 0.20);
      backdrop-filter: blur(4px);
      -webkit-backdrop-filter: blur(4px);
      border: 1px solid rgba(255, 255, 255, 0.25);
      color: var(--txt2); transition: all .15s;
    }
    .tech-badge:hover { border-color: var(--bleu); color: var(--bleu); background: var(--bleu-dim); }
    [data-theme="dark"] .tech-badge { background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.08); }
    [data-theme="dark"] .tech-badge:hover { background: rgba(59,130,246,0.12); }
    .btn-contact {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 12px 22px; background: var(--bleu);
      color: #fff; border-radius: 9px; font-weight: 700;
      font-size: .88rem; text-decoration: none;
      transition: all .18s var(--ease);
      box-shadow: 0 2px 12px rgba(59,130,246,0.25);
    }
    .btn-contact:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(59,130,246,0.3); }

    .apropos-stats {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 16px;
    }
    .stat-card {
      background: rgba(255, 255, 255, 0.40);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid rgba(255, 255, 255, 0.40);
      border-radius: 14px; padding: 20px;
      text-align: center;
    }
    [data-theme="dark"] .stat-card {
      background: rgba(20, 12, 5, 0.50);
      border-color: rgba(255,255,255,0.08);
    }
    .stat-num {
      font-family: var(--serif); font-size: 2.4rem;
      color: var(--txt); line-height: 1; margin-bottom: 4px;
    }
    .stat-label { font-size: .75rem; color: var(--txt3); font-weight: 500; }

    .section-cta {
      padding: 120px 40px;
      text-align: center;
    }
    .cta-inner { max-width: 600px; margin: 0 auto; }
    .cta-titre {
      font-family: var(--serif);
      font-size: clamp(2.5rem, 5vw, 4rem);
      line-height: 1.1; letter-spacing: -.04em;
      color: var(--txt); margin-bottom: 20px;
    }
    .cta-titre em { font-style: italic; color: var(--bleu); }
    .cta-sous-titre {
      font-size: 1rem; color: var(--txt2); line-height: 1.7; margin-bottom: 36px;
    }
    .cta-actions { display: flex; align-items: center; justify-content: center; gap: 12px; flex-wrap: wrap; }

    .footer {
      background: #05080f; color: rgba(255,255,255,.5);
      padding: 60px 40px 32px;
      border-top: 1px solid var(--bord);
    }
    .footer-inner {
      max-width: 1100px; margin: 0 auto;
      display: grid; grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 48px; margin-bottom: 48px;
    }
    .footer-logo-nom { font-size: 1rem; font-weight: 700; color: #fff; margin-bottom: 10px; }
    .footer-logo-nom em { font-style: normal; color: #60a5fa; }
    .footer-desc { font-size: .82rem; line-height: 1.6; color: rgba(255,255,255,.35); }
    .footer-col-titre { font-size: .75rem; font-weight: 700; color: #fff; letter-spacing: .08em; text-transform: uppercase; margin-bottom: 14px; }
    .footer-lien {
      display: block; font-size: .82rem; color: rgba(255,255,255,.45);
      text-decoration: none; margin-bottom: 8px; transition: color .15s;
    }
    .footer-lien:hover { color: #fff; }
    .footer-bas {
      max-width: 1100px; margin: 0 auto;
      padding-top: 24px; border-top: 1px solid rgba(255,255,255,.04);
      display: flex; align-items: center; justify-content: space-between;
      font-size: .78rem; color: rgba(255,255,255,.25);
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .reveal {
      opacity: 0; transform: translateY(24px);
      transition: opacity .6s var(--ease), transform .6s var(--ease);
    }
    .reveal.visible { opacity: 1; transform: translateY(0); }

    @media (max-width: 1024px) {
      .nav-logo { order: 3; }
      .nav-actions { order: 2; }
      .nav { justify-content: space-between; }
    }

    @media (max-width: 768px) {
      .nav-burger { display: grid; place-items: center; }
      .nav-logo { display: none; }
      .nav-liens {
        display: none; position: fixed; top: 58px; left: 0; right: 0;
        flex-direction: column; gap: 0;
        background: rgba(255, 255, 255, 0.50);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.30);
        box-shadow: var(--ombre-lg); z-index: 999;
      }
      [data-theme="dark"] .nav-liens {
        background: rgba(20, 12, 5, 0.75);
        border-bottom-color: rgba(255,255,255,0.08);
      }
      .nav-liens.open { display: flex; }
      .nav-lien {
        padding: 14px 20px; font-size: .95rem; border-bottom: 1px solid rgba(255,255,255,0.15);
      }
      [data-theme="dark"] .nav-lien {
        border-bottom-color: rgba(255,255,255,0.06);
      }
      .nav { padding: 0 12px; height: 54px; }
      .nav-actions { gap: 4px; }
      .nav-logo img { height: 60px; }
      .nav-btn-icon { width: 30px; height: 30px; font-size: .85rem; }
      .lang-option { width: 24px; height: 18px; }
      .lang-option .lang-flag { width: 15px; height: 10px; }
      .lang-slider { width: 24px; height: 18px; }
      .lang-switcher { padding: 2px; gap: 1px; }
      .btn-nav-login { padding: 6px 8px; font-size: .72rem; }
      .btn-nav-cta { padding: 6px 8px; font-size: .72rem; white-space: nowrap; }
      .hero {
        grid-template-columns: 1fr;
        padding: 100px 24px 60px;
        gap: 40px; text-align: center;
      }
      .hero-badge { margin: 0 auto 24px; }
      .hero-contacts { justify-content: center; }
      .hero-actions { justify-content: center; }
      .hero-note { text-align: center; }
      .hero { padding: 120px 24px 80px; }
      .hero-titre br { display: inline; }
      .section { padding: 60px 20px; }
      .section-fonc-inner,
      .apropos-inner,
      .footer-inner { grid-template-columns: 1fr; gap: 40px; }
      .etapes { grid-template-columns: 1fr; gap: 32px; }
      .etape-ligne { display: none; }
      .footer-inner { grid-template-columns: 1fr 1fr; }
      .demo-stats { grid-template-columns: repeat(2, 1fr); }
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<nav class="nav" id="nav">
  <button class="nav-burger" id="navBurger" aria-label="Menu">
    <i class="fa-solid fa-bars"></i>
  </button>

  <a class="nav-logo" href="index.php">
    <img src="assets/images/logo.png" alt="FuelMind AI">
  </a>

  <div class="nav-liens" id="navLiens">
    <a class="nav-lien" href="#fonctionnalites"><?= $lang === 'fr' ? 'Fonctionnalités' : 'Features' ?></a>
    <a class="nav-lien" href="#comment"><?= $lang === 'fr' ? 'Comment ça marche' : 'How it works' ?></a>
    <a class="nav-lien" href="#ia"><?= $lang === 'fr' ? 'IA & Rapports' : 'AI & Reports' ?></a>
    <a class="nav-lien" href="#apropos"><?= $lang === 'fr' ? 'À propos' : 'About' ?></a>
  </div>

  <div class="nav-actions">
    <div class="lang-switcher" title="<?= $lang === 'fr' ? 'Français' : 'English' ?>">
      <a href="?page=landing&amp;lang=fr" class="lang-option <?= $lang === 'fr' ? 'active' : '' ?>" data-lang="fr" aria-label="Français">
        <svg class="lang-flag" viewBox="0 0 3 2" xmlns="http://www.w3.org/2000/svg"><rect width="1" height="2" fill="#002395"/><rect x="1" width="1" height="2" fill="#fff"/><rect x="2" width="1" height="2" fill="#ED2939"/></svg>
      </a>
      <a href="?page=landing&amp;lang=en" class="lang-option <?= $lang === 'en' ? 'active' : '' ?>" data-lang="en" aria-label="English">
        <svg class="lang-flag" viewBox="0 0 3 2" xmlns="http://www.w3.org/2000/svg"><rect width="3" height="2" fill="#fff"/><rect width="3" height="0.4" y="0.8" fill="#B22234"/><rect width="3" height="0.4" y="1.6" fill="#B22234"/><rect width="3" height="0.4" y="0" fill="#B22234"/><rect width="1.2" height="2" fill="#3C3B6E"/><g fill="#fff"><rect width="0.2" height="0.15" x="0.1" y="0.1"/><rect width="0.2" height="0.15" x="0.45" y="0.1"/><rect width="0.2" height="0.15" x="0.8" y="0.1"/><rect width="0.2" height="0.15" x="0.1" y="0.35"/><rect width="0.2" height="0.15" x="0.45" y="0.35"/><rect width="0.2" height="0.15" x="0.8" y="0.35"/><rect width="0.2" height="0.15" x="0.1" y="0.6"/><rect width="0.2" height="0.15" x="0.45" y="0.6"/><rect width="0.2" height="0.15" x="0.8" y="0.6"/><rect width="0.2" height="0.15" x="0.1" y="0.85"/><rect width="0.2" height="0.15" x="0.45" y="0.85"/><rect width="0.2" height="0.15" x="0.8" y="0.85"/><rect width="0.2" height="0.15" x="0.1" y="1.1"/><rect width="0.2" height="0.15" x="0.45" y="1.1"/><rect width="0.2" height="0.15" x="0.8" y="1.1"/><rect width="0.2" height="0.15" x="0.1" y="1.35"/><rect width="0.2" height="0.15" x="0.45" y="1.35"/><rect width="0.2" height="0.15" x="0.8" y="1.35"/><rect width="0.2" height="0.15" x="0.1" y="1.6"/><rect width="0.2" height="0.15" x="0.45" y="1.6"/><rect width="0.2" height="0.15" x="0.8" y="1.6"/></g></svg>
      </a>
      <div class="lang-slider"></div>
    </div>

    <button class="nav-btn-icon" id="themeToggle" title="<?= $lang === 'fr' ? 'Changer le thème' : 'Toggle theme' ?>">
      <i class="fa-solid fa-moon" id="themeIcon"></i>
    </button>

    <?php if ($connecte): ?>
      <a class="btn-nav-cta" href="index.php?page=dashboard"><i class="fa-solid fa-gauge-high" style="margin-right:6px;font-size:.75rem;"></i><?= $lang === 'fr' ? 'Tableau de bord' : 'Dashboard' ?></a>
    <?php else: ?>
      <a class="btn-nav-login" href="index.php?page=login"><?= $lang === 'fr' ? 'Se connecter' : 'Login' ?></a>
      <a class="btn-nav-cta" href="index.php?page=register"><?= $lang === 'fr' ? 'Commencer gratuitement' : 'Get started free' ?></a>
    <?php endif; ?>
  </div>
</nav>

<section class="hero">
  <div class="hero-inner">
  <div class="hero-gauche">
    <div class="hero-badge">
      <span class="hero-badge-dot"></span>
      <?= $t('Nouveau · Version', 'New · Version') ?> <?= APP_VERSION ?>
    </div>

    <p class="hero-badge-label">FuelMind AI</p>
    <h1 class="hero-titre">Fueling<br><em>Efficiency.</em><br>Driving Results.</h1>
    <p class="hero-titre-saas">
      <?= $t('La gestion intelligente', 'Smart management') ?><br>
      <strong><?= $t('de votre station-service', 'for your gas station') ?></strong>
    </p>

    <p class="hero-sous-titre">
      <?= $t(
        'Gérez vos carburants, pompes, ventes et stocks en temps réel. Un tableau de bord complet avec rapports PDF, analyses IA et suivi client — le tout dans une interface moderne et intuitive.',
        'Manage your fuels, pumps, sales and stock in real time. A complete dashboard with PDF reports, AI analysis and client tracking — all in a modern, intuitive interface.'
      ) ?>
    </p>

    <div class="hero-actions">
      <?php if ($connecte): ?>
        <a class="btn-hero-primary" href="index.php?page=dashboard">
          <i class="fa-solid fa-gauge-high"></i>
          <?= $t('Accéder au tableau de bord', 'Go to dashboard') ?>
        </a>
      <?php else: ?>
        <a class="btn-hero-primary" href="index.php?page=register">
          <?= $t('Essayer gratuitement', 'Try for free') ?>
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a class="btn-hero-secondary" href="index.php?page=login">
          <?= $t('Se connecter', 'Login') ?>
        </a>
      <?php endif; ?>
    </div>

    <p class="hero-note">
      <?= $t('Gratuit', 'Free') ?> <span>·</span> <?= $t('Sans carte bancaire', 'No credit card') ?> <span>·</span> <?= $t('Accès immédiat', 'Instant access') ?>
    </p>
  </div>
  </div>
</section>

<div class="section-logos">
  <p class="logos-titre"><?= $t('Technologies utilisées', 'Technologies used') ?></p>
  <div class="logos-carousel">
    <div class="logos-track" id="logos-track">
      <?php
      $logos = [
        ['icon' => 'fa-brands fa-php', 'label' => 'PHP 8'],
        ['icon' => 'fa-solid fa-database', 'label' => 'MySQL'],
        ['icon' => 'fa-brands fa-js', 'label' => 'JavaScript'],
        ['icon' => 'fa-solid fa-chart-simple', 'label' => 'Chart.js'],
        ['icon' => 'fa-solid fa-brain', 'label' => 'Groq AI'],
        ['icon' => 'fa-solid fa-file-pdf', 'label' => 'TCPDF'],
        ['icon' => 'fa-solid fa-cubes', 'label' => 'Composer'],
        ['icon' => 'fa-brands fa-html5', 'label' => 'HTML/CSS'],
      ];
      for ($s = 0; $s < 6; $s++):
        foreach ($logos as $l):
      ?>
      <div class="logo-item">
        <i class="<?= $l['icon'] ?>" style="font-size:28px;color:var(--txt3);"></i>
        <span><?= $l['label'] ?></span>
      </div>
      <?php endforeach; endfor; ?>
    </div>
  </div>
</div>

<section class="section reveal" id="fonctionnalites">
  <p class="section-label"><?= $t('Fonctionnalités', 'Features') ?></p>
  <h2 class="section-titre"><?= $t('Tout pour gérer', 'Everything to manage') ?><br><?= $t('votre', 'your') ?> <em><?= $t('station', 'station') ?></em></h2>
  <p class="section-sous-titre">
    <?= $t(
      'Un tableau de bord complet avec des outils puissants pour suivre vos carburants, pompes, ventes et stocks en temps réel.',
      'A complete dashboard with powerful tools to track your fuels, pumps, sales and stock in real time.'
    ) ?>
  </p>

  <div class="grille-features">
    <div class="feature-card">
      <div class="feature-icone bleu"><i class="fa-solid fa-oil-can"></i></div>
      <div class="feature-titre"><?= $t('Gestion des carburants', 'Fuel management') ?></div>
      <div class="feature-desc"><?= $t('Ajoutez, modifiez et gérez vos carburants (SP95, SP98, Gasoil, GPL…) avec prix d\'achat/vente, code couleur et activation/désactivation.', 'Add, edit and manage your fuels (SP95, SP98, Diesel, LPG…) with buy/sell price, color code and activation.') ?></div>
    </div>
    <div class="feature-card">
      <div class="feature-icone orange"><i class="fa-solid fa-gas-pump"></i></div>
      <div class="feature-titre"><?= $t('Pompes & statuts', 'Pumps & status') ?></div>
      <div class="feature-desc"><?= $t('Visualisez l\'état de vos pompes en temps réel. Passez une pompe en maintenance, active ou inactive d\'un simple clic.', 'View pump status in real time. Switch a pump to maintenance, active or inactive with one click.') ?></div>
    </div>
    <div class="feature-card">
      <div class="feature-icone vert"><i class="fa-solid fa-cash-register"></i></div>
      <div class="feature-titre"><?= $t('Ventes & transactions', 'Sales & transactions') ?></div>
      <div class="feature-desc"><?= $t('Enregistrez les ventes par pompe, sélectionnez le carburant, saisissez le volume — le montant est calculé automatiquement.', 'Record sales by pump, select fuel, enter volume — the amount is calculated automatically.') ?></div>
    </div>
    <div class="feature-card">
      <div class="feature-icone cyan"><i class="fa-solid fa-chart-line"></i></div>
      <div class="feature-titre"><?= $t('Tableau de bord & KPIs', 'Dashboard & KPIs') ?></div>
      <div class="feature-desc"><?= $t('Suivez en temps réel le chiffre d\'affaires du jour, les ventes du mois, les pompes actives et les alertes de stock bas.', 'Track daily revenue, monthly sales, active pumps and low stock alerts in real time.') ?></div>
    </div>
    <div class="feature-card">
      <div class="feature-icone violet"><i class="fa-solid fa-robot"></i></div>
      <div class="feature-titre"><?= $t('Assistant IA', 'AI Assistant') ?></div>
      <div class="feature-desc"><?= $t('Un chatbot intelligent propulsé par Groq AI pour répondre à vos questions sur la gestion, les ventes et les opérations.', 'A smart chatbot powered by Groq AI to answer your questions about management, sales and operations.') ?></div>
    </div>
    <div class="feature-card">
      <div class="feature-icone bleu"><i class="fa-solid fa-file-pdf"></i></div>
      <div class="feature-titre"><?= $t('Rapports PDF', 'PDF Reports') ?></div>
      <div class="feature-desc"><?= $t('Générez des rapports mensuels complets avec analyses, graphiques et export PDF prêts à imprimer ou partager.', 'Generate complete monthly reports with analysis, charts and PDF export ready to print or share.') ?></div>
    </div>
    <div class="feature-card">
      <div class="feature-icone vert"><i class="fa-solid fa-users"></i></div>
      <div class="feature-titre"><?= $t('Gestion clients', 'Client management') ?></div>
      <div class="feature-desc"><?= $t('Suivez vos clients, leurs crédits et leurs paiements. Gérez les dettes avec alertes et historique des transactions.', 'Track your clients, their credits and payments. Manage debts with alerts and transaction history.') ?></div>
    </div>
    <div class="feature-card">
      <div class="feature-icone orange"><i class="fa-solid fa-truck"></i></div>
      <div class="feature-titre"><?= $t('Fournisseurs & livraisons', 'Suppliers & deliveries') ?></div>
      <div class="feature-desc"><?= $t('Gérez vos fournisseurs et enregistrez les livraisons de carburant avec prix unitaire et référence facture.', 'Manage your suppliers and record fuel deliveries with unit price and invoice reference.') ?></div>
    </div>
  </div>
</section>

<section class="section reveal" id="comment" style="max-width:100%; padding: 100px 0;">
  <div style="max-width:1100px; margin:0 auto; padding: 0 40px;">
    <p class="section-label"><?= $t('Simple et rapide', 'Simple & fast') ?></p>
    <h2 class="section-titre"><?= $t('Prêt en', 'Ready in') ?> <em>3 <?= $t('étapes', 'steps') ?></em></h2>
    <p class="section-sous-titre"><?= $t('Créez votre compte, configurez votre station et commencez à gérer vos opérations.', 'Create your account, set up your station and start managing your operations.') ?></p>

    <div class="etapes">
      <div class="etape">
        <div class="etape-num">01</div>
        <div class="etape-titre"><?= $t('Créez votre compte', 'Create your account') ?></div>
        <div class="etape-desc"><?= $t('Inscrivez-vous gratuitement en moins de 30 secondes. Choisissez votre rôle : gérant, caissier ou employé.', 'Sign up free in under 30 seconds. Choose your role: manager, cashier or employee.') ?></div>
        <div class="etape-ligne"></div>
      </div>
      <div class="etape">
        <div class="etape-num">02</div>
        <div class="etape-titre"><?= $t('Configurez votre station', 'Set up your station') ?></div>
        <div class="etape-desc"><?= $t('Ajoutez vos carburants, pompes, fournisseurs et clients. Tout est prêt en quelques minutes.', 'Add your fuels, pumps, suppliers and clients. Everything is ready in minutes.') ?></div>
        <div class="etape-ligne"></div>
      </div>
      <div class="etape">
        <div class="etape-num">03</div>
        <div class="etape-titre"><?= $t('Gérez en temps réel', 'Manage in real time') ?></div>
        <div class="etape-desc"><?= $t('Suivez vos ventes, stocks et revenus sur le tableau de bord. Exportez des rapports et analysez avec l\'IA.', 'Track your sales, stock and revenue on the dashboard. Export reports and analyze with AI.') ?></div>
      </div>
    </div>
  </div>
</section>

<section class="section-fonc reveal" id="ia">
  <div class="section-fonc-inner">
    <div>
      <p class="section-label" style="color:#60a5fa;"><?= $t('Intelligence Artificielle', 'Artificial Intelligence') ?></p>
      <h2 class="fonc-titre"><?= $t('Assistant IA', 'AI Assistant') ?><br><em>Groq AI</em><br><?= $t('intégré', 'integrated') ?></h2>
      <p class="fonc-desc">
        <?= $t(
          'Un chatbot intelligent disponible sur chaque page pour vous assister dans vos opérations quotidiennes — propulsé par Llama 3.3 70B.',
          'A smart chatbot available on every page to assist you in your daily operations — powered by Llama 3.3 70B.'
        ) ?>
      </p>
      <div class="fonc-features">
        <div class="fonc-feature">
          <div class="fonc-feature-check"><svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg></div>
          <div class="fonc-feature-texte"><?= $t('Réponses contextuelles sur vos ventes, stocks et clients', 'Contextual answers about your sales, stock and clients') ?></div>
        </div>
        <div class="fonc-feature">
          <div class="fonc-feature-check"><svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg></div>
          <div class="fonc-feature-texte"><?= $t('Suggestions intelligentes pour les opérations courantes', 'Smart suggestions for common operations') ?></div>
        </div>
        <div class="fonc-feature">
          <div class="fonc-feature-check"><svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg></div>
          <div class="fonc-feature-texte"><?= $t('Analyse des données et génération de rapports', 'Data analysis and report generation') ?></div>
        </div>
        <div class="fonc-feature">
          <div class="fonc-feature-check"><svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg></div>
          <div class="fonc-feature-texte"><?= $t('Assistant multilingue (français et anglais)', 'Multilingual assistant (French and English)') ?></div>
        </div>
      </div>
    </div>

    <div class="demo-card">
      <div class="demo-barre">
        <div class="demo-point"></div>
        <div class="demo-point"></div>
        <div class="demo-point"></div>
      </div>
      <div class="demo-content">
        <div class="demo-header-ligne">
          <div class="demo-titre-mock">Tableau de bord — Aujourd'hui</div>
          <div class="demo-badge-ia">Groq AI</div>
        </div>
        <div class="demo-stats">
          <div class="demo-stat">
            <div class="demo-stat-num">2 450</div>
            <div class="demo-stat-label">CA Journalier</div>
          </div>
          <div class="demo-stat">
            <div class="demo-stat-num">38</div>
            <div class="demo-stat-label">Ventes</div>
          </div>
          <div class="demo-stat">
            <div class="demo-stat-num">7/10</div>
            <div class="demo-stat-label">Pompes actives</div>
          </div>
          <div class="demo-stat">
            <div class="demo-stat-num">2</div>
            <div class="demo-stat-label">Alertes stock</div>
          </div>
        </div>
        <div class="demo-barres">
          <div class="demo-barre-row">
            <div class="demo-barre-dot" style="background:#3b82f6;"></div>
            <span style="font-size:.7rem;color:var(--txt2);flex:1;">SP95</span>
            <div class="demo-barre-track"><div class="demo-barre-fill" style="width:75%;background:linear-gradient(90deg,#3b82f6,#60a5fa);"></div></div>
            <span class="demo-barre-label">1 500 L</span>
          </div>
          <div class="demo-barre-row">
            <div class="demo-barre-dot" style="background:#10b981;"></div>
            <span style="font-size:.7rem;color:var(--txt2);flex:1;">SP98</span>
            <div class="demo-barre-track"><div class="demo-barre-fill" style="width:60%;background:linear-gradient(90deg,#10b981,#34d399);"></div></div>
            <span class="demo-barre-label">1 200 L</span>
          </div>
          <div class="demo-barre-row">
            <div class="demo-barre-dot" style="background:#f97316;"></div>
            <span style="font-size:.7rem;color:var(--txt2);flex:1;">Gasoil</span>
            <div class="demo-barre-track"><div class="demo-barre-fill" style="width:90%;background:linear-gradient(90deg,#f97316,#fb923c);"></div></div>
            <span class="demo-barre-label">1 800 L</span>
          </div>
          <div class="demo-barre-row">
            <div class="demo-barre-dot" style="background:#8b5cf6;"></div>
            <span style="font-size:.7rem;color:var(--txt2);flex:1;">GPL</span>
            <div class="demo-barre-track"><div class="demo-barre-fill" style="width:30%;background:linear-gradient(90deg,#8b5cf6,#a78bfa);"></div></div>
            <span class="demo-barre-label">600 L</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section-apropos reveal" id="apropos">
  <div class="apropos-inner">
    <div>
      <div class="apropos-avatar"><i class="fa-solid fa-gas-pump" style="color:#fff;font-size:1.8rem;"></i></div>
      <h2 class="apropos-titre"><?= $t('À propos', 'About') ?><br><?= $t('du', 'the') ?> <em><?= $t('projet', 'project') ?></em></h2>
      <p class="apropos-texte">
        <?= $t(
          '<strong>FuelMind AI</strong> est une application SaaS de gestion de station-service développée avec PHP 8, MySQL et des technologies modernes. Elle permet aux gérants de stations de suivre leurs opérations en temps réel.',
          '<strong>FuelMind AI</strong> is a SaaS gas station management application built with PHP 8, MySQL and modern technologies. It allows station managers to track their operations in real time.'
        ) ?>
      </p>
      <p class="apropos-texte">
        <?= $t(
          'Ce projet a été conçu avec une architecture MVC propre, une sécurité renforcée (CSRF, bcrypt, sessions), une interface glassmorphique dark/light et une intégration IA via Groq API pour l\'assistant conversationnel.',
          'This project was built with a clean MVC architecture, enhanced security (CSRF, bcrypt, sessions), a glassmorphic dark/light interface and AI integration via Groq API for the conversational assistant.'
        ) ?>
      </p>
      <div class="apropos-badges">
        <span class="tech-badge">PHP 8</span>
        <span class="tech-badge">MySQL</span>
        <span class="tech-badge">JavaScript</span>
        <span class="tech-badge">Chart.js</span>
        <span class="tech-badge">Groq AI</span>
        <span class="tech-badge">TCPDF</span>
        <span class="tech-badge">Font Awesome</span>
      </div>
      <a class="btn-contact" href="https://wa.me/261387163486" target="_blank">
        <i class="fa-brands fa-whatsapp"></i>
        <?= $t('Contactez-nous', 'Contact us') ?>
      </a>
    </div>

    <div class="apropos-stats">
      <div class="stat-card">
        <div class="stat-num">7+</div>
        <div class="stat-label"><?= $t('Technologies utilisées', 'Technologies used') ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-num">8</div>
        <div class="stat-label"><?= $t('Modules fonctionnels', 'Functional modules') ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-num">4</div>
        <div class="stat-label"><?= $t("Niveaux d'accès", 'Access levels') ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-num">100%</div>
        <div class="stat-label"><?= $t('Gratuit', 'Free') ?></div>
      </div>
    </div>
  </div>
</section>

<section class="section-cta reveal">
  <div class="cta-inner">
    <h2 class="cta-titre"><?= $t('Prêt à optimiser', 'Ready to optimize') ?><br><?= $t('votre', 'your') ?> <em><?= $t('station ?', 'station?') ?></em></h2>
    <p class="cta-sous-titre">
      <?= $t(
        'Rejoignez FuelMind AI gratuitement et commencez à gérer votre station-service de manière intelligente dès aujourd\'hui.',
        'Join FuelMind AI for free and start managing your gas station intelligently today.'
      ) ?>
    </p>
    <div class="cta-actions">
      <?php if ($connecte): ?>
        <a class="btn-hero-primary" href="index.php?page=dashboard">
          <i class="fa-solid fa-gauge-high"></i>
          <?= $t('Accéder au tableau de bord', 'Go to dashboard') ?>
        </a>
      <?php else: ?>
        <a class="btn-hero-primary" href="index.php?page=register">
          <?= $t('Commencer gratuitement', 'Get started free') ?>
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a class="btn-hero-secondary" href="index.php?page=login"><?= $t('Se connecter', 'Login') ?></a>
      <?php endif; ?>
    </div>
    <p style="margin-top:14px; font-size:.78rem; color:var(--txt3);"><?= $t('Gratuit', 'Free') ?> · <?= $t('Sans engagement', 'No commitment') ?> · <?= $t('Accès immédiat', 'Instant access') ?></p>
  </div>
</section>

<footer class="footer">
  <div class="footer-inner">
    <div>
      <div class="footer-logo-nom">Fuel<em>Mind</em> AI</div>
      <p class="footer-desc">
        <?= $t(
          'Application SaaS de gestion de station-service avec tableau de bord, rapports IA et gestion multi-utilisateurs.',
          'SaaS gas station management application with dashboard, AI reports and multi-user management.'
        ) ?>
      </p>
    </div>
    <div>
      <div class="footer-col-titre"><?= $t('Application', 'App') ?></div>
      <a class="footer-lien" href="index.php?page=register"><?= $t("S'inscrire", 'Sign up') ?></a>
      <a class="footer-lien" href="index.php?page=login"><?= $t('Se connecter', 'Login') ?></a>
      <?php if ($connecte): ?>
        <a class="footer-lien" href="index.php?page=dashboard"><?= $t('Tableau de bord', 'Dashboard') ?></a>
      <?php endif; ?>
    </div>
    <div>
      <div class="footer-col-titre"><?= $t('Technologies', 'Tech') ?></div>
      <span class="footer-lien">PHP 8</span>
      <span class="footer-lien">MySQL</span>
      <span class="footer-lien">Groq AI</span>
      <span class="footer-lien">TCPDF</span>
    </div>
    <div>
      <div class="footer-col-titre"><?= $t('Contact', 'Contact') ?></div>
      <a class="footer-lien" href="https://wa.me/261387163486" target="_blank">WhatsApp</a>
    </div>
  </div>
  <div class="footer-bas">
    <span>© <?= date('Y') ?> FuelMind AI · v<?= APP_VERSION ?></span>
  </div>
</footer>

<script>
(function() {
  const KEY = 'fuelmind_theme';
  const html = document.documentElement;
  const btn  = document.getElementById('themeToggle');
  const icon = document.getElementById('themeIcon');

  function setTheme(theme) {
    html.setAttribute('data-theme', theme);
    localStorage.setItem(KEY, theme);
    if (icon) {
      icon.className = theme === 'light' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }
  }

  const saved = localStorage.getItem(KEY) || 'dark';
  setTheme(saved);

  if (btn) {
    btn.addEventListener('click', function() {
      const current = html.getAttribute('data-theme') || 'dark';
      setTheme(current === 'dark' ? 'light' : 'dark');
    });
  }

  const langOptions = document.querySelectorAll('.lang-option');
  const slider = document.querySelector('.lang-slider');
  if (langOptions.length && slider) {
    const active = document.querySelector('.lang-option.active');
    if (active && active.dataset.lang === 'en') {
      slider.style.transform = 'translateX(30px)';
    }
  }
})();

window.addEventListener('scroll', () => {
  document.getElementById('nav').classList.toggle('scrolled', window.scrollY > 20);
});

const observer = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

const burger = document.getElementById('navBurger');
const navLiens = document.getElementById('navLiens');
if (burger && navLiens) {
  burger.addEventListener('click', () => {
    navLiens.classList.toggle('open');
    const icon = burger.querySelector('i');
    if (icon) {
      icon.className = navLiens.classList.contains('open')
        ? 'fa-solid fa-xmark'
        : 'fa-solid fa-bars';
    }
  });
  document.addEventListener('click', (e) => {
    if (!navLiens.contains(e.target) && !burger.contains(e.target)) {
      navLiens.classList.remove('open');
      const icon = burger.querySelector('i');
      if (icon) icon.className = 'fa-solid fa-bars';
    }
  });
}
</script>

</body>
</html>
