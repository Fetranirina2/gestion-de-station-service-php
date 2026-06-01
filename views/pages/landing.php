<?php
// Page d'accueil publique — FuelMind AI
$connecte = isLoggedIn();
$nomUser  = htmlspecialchars($_SESSION['user_nom'] ?? '');
$lang     = $_SESSION['lang'] ?? 'fr';
$t = function(string $fr, string $en) use ($lang): string {
  return $lang === 'fr' ? $fr : $en;
};
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" data-theme="light">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FuelMind AI — <?= $t('Logiciel de gestion station-service #1', 'The #1 Gas Station Management Software') ?></title>
  <meta name="description" content="<?= $t('Gérez votre station-service intelligemment : ventes, stocks, pompes, clients, rapports PDF et assistant IA. 1 mois d\'essai gratuit, sans engagement.', 'Smart gas station management: sales, stock, pumps, clients, PDF reports and AI assistant. 1 month free trial, no commitment.') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
/* ═══════════════════════════════════════
   FUELMIND AI — VoltPeak-Inspired Design
   Light-first · Clean · Bold · Modern
═══════════════════════════════════════ */

:root {
  /* ── Light theme (default, VoltPeak style) ── */
  --bg:        #ffffff;
  --bg2:       #f7f8fa;
  --bg3:       #eef0f4;
  --surface:   rgba(0,0,0,0.04);
  --surface2:  rgba(0,0,0,0.07);
  --bord:      rgba(0,0,0,0.08);
  --bord2:     rgba(0,0,0,0.16);

  /* Primary = blue (app theme) */
  --blue:      #3B82F6;
  --blue-lt:   #60a5fa;
  --blue-dim:  rgba(59,130,246,0.10);

  /* Brand accent = amber (fuel/energy) — keep orange */
  --amber:     #f59e0b;
  --amber-lt:  #fbbf24;
  --amber-dim: rgba(245,158,11,0.10);

  --green:     #16a34a;
  --orange:    #ea580c;
  --red:       #dc2626;

  --txt:       #0d0d0d;
  --txt2:      #6b7280;
  --txt3:      #9ca3af;

  --display:   'Outfit', sans-serif;
  --body:      'DM Sans', system-ui, sans-serif;
  /* Keep old vars for compat */
  --syne:      'Outfit', sans-serif;
  --jakarta:   'DM Sans', system-ui, sans-serif;
  --ease:      cubic-bezier(.16,1,.3,1);
  --ease2:     cubic-bezier(.4,0,.2,1);

  --hero-bg:   linear-gradient(145deg, #eef3ff 0%, #e8eef8 45%, #dde8f8 100%);
  --sh-sm:     0 1px 4px rgba(0,0,0,0.07), 0 1px 2px rgba(0,0,0,0.04);
  --sh-md:     0 4px 20px rgba(0,0,0,0.10), 0 2px 8px rgba(0,0,0,0.05);
  --sh-lg:     0 16px 48px rgba(0,0,0,0.12), 0 4px 14px rgba(0,0,0,0.06);
}

[data-theme="dark"] {
  --bg:        #07090f;
  --bg2:       #0d1117;
  --bg3:       #111827;
  --surface:   rgba(255,255,255,0.04);
  --surface2:  rgba(255,255,255,0.07);
  --bord:      rgba(255,255,255,0.08);
  --bord2:     rgba(255,255,255,0.14);
  --blue:      #3B82F6;
  --blue-lt:   #60a5fa;
  --blue-dim:  rgba(59,130,246,0.15);
  --txt:       #f8fafc;
  --txt2:      #94a3b8;
  --txt3:      #475569;
  --hero-bg:   linear-gradient(145deg, #07090f 0%, #0d1520 100%);
  --sh-sm:     0 1px 4px rgba(0,0,0,0.4);
  --sh-md:     0 4px 20px rgba(0,0,0,0.5);
  --sh-lg:     0 16px 48px rgba(0,0,0,0.6);
}

/* ── RESET ── */
*,*::before,*::after { box-sizing:border-box; margin:0; padding:0 }
html { scroll-behavior:smooth }
body {
  font-family: var(--body);
  background: var(--bg);
  color: var(--txt);
  overflow-x: hidden;
  line-height: 1.6;
  -webkit-font-smoothing: antialiased;
}

/* ── BACKGROUND ORBS (dark mode only) ── */
.bg-orb { display:none; position:fixed; border-radius:50%; filter:blur(120px); pointer-events:none; z-index:0 }
[data-theme="dark"] .bg-orb { display:block }
.bg-orb-1 { width:600px; height:600px; background:radial-gradient(circle,rgba(245,158,11,0.10),transparent 70%); top:-200px; right:-100px }
.bg-orb-2 { width:500px; height:500px; background:radial-gradient(circle,rgba(245,158,11,0.06),transparent 70%); bottom:200px; left:-150px }
.bg-orb-3 { width:400px; height:400px; background:radial-gradient(circle,rgba(16,185,129,0.05),transparent 70%); top:50%; left:40% }

/* ══════════════════════════════════════
   NAV — VoltPeak style
   Logo left · Links centered · CTA right
══════════════════════════════════════ */
.nav {
  position: fixed; top:0; left:0; right:0; z-index:1000;
  display: flex; align-items: center; justify-content: space-between;
  padding: 0 48px; height: 68px;
  background: rgba(255,255,255,0.95);
  backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
  border-bottom: 1px solid var(--bord);
  transition: box-shadow .3s;
}
[data-theme="dark"] .nav { background: rgba(7,9,15,0.95) }
.nav.scrolled { box-shadow: var(--sh-md) }

.nav-logo { display:flex; align-items:center; gap:10px; text-decoration:none; z-index:2; margin-left:48px }
.nav-logo img { height:64px; width:auto; object-fit:contain }
.nav-logo-txt { font-family:var(--display); font-size:1.15rem; font-weight:800; color:var(--txt); letter-spacing:-.02em }
.nav-logo-txt em { font-style:normal; color:var(--amber) }

/* Links CENTERED (VoltPeak signature) */
.nav-links {
  position: absolute; left:50%; transform:translateX(-50%);
  display: flex; align-items:center; gap:32px;
}
.nav-link {
  font-size: .85rem; font-weight:500; color:var(--txt2);
  text-decoration:none; transition:color .15s; white-space:nowrap;
}
.nav-link:hover { color:var(--txt) }

.nav-actions { display:flex; align-items:center; gap:8px; z-index:2 }

/* Language switcher — keep unchanged */
.lang-sw { display:flex; align-items:center; gap:2px; background:var(--surface); border:1px solid var(--bord); border-radius:8px; padding:3px }
.lang-opt { display:flex; align-items:center; justify-content:center; width:30px; height:22px; border-radius:5px; cursor:pointer; opacity:.4; transition:all .15s; text-decoration:none }
.lang-opt.active { opacity:1; background:var(--surface2) }
.lang-flag { width:18px; height:13px; border-radius:2px }

/* Theme toggle */
.btn-theme {
  width:34px; height:34px; border-radius:8px;
  background:var(--surface); border:1px solid var(--bord);
  color:var(--txt2); font-size:.85rem; display:grid; place-items:center;
  cursor:pointer; transition:all .15s;
}
.btn-theme:hover { border-color:var(--bord2); color:var(--txt) }

/* Login link */
.btn-login {
  font-size:.84rem; font-weight:500; color:var(--txt2);
  text-decoration:none; padding:8px 12px; transition:color .15s;
}
.btn-login:hover { color:var(--txt) }

/* CTA — VoltPeak black pill */
.btn-cta-sm {
  font-size:.83rem; font-weight:700; color:#fff;
  background:var(--blue); padding:10px 20px; border-radius:100px;
  text-decoration:none; display:flex; align-items:center; gap:6px;
  transition:all .2s; white-space:nowrap;
}
[data-theme="dark"] .btn-cta-sm { background:var(--amber); color:#000 }
.btn-cta-sm:hover { background:#2563EB; transform:translateY(-1px); box-shadow:var(--sh-md) }
[data-theme="dark"] .btn-cta-sm:hover { background:var(--amber-lt) }

/* Mobile burger */
.nav-burger {
  display:none; width:36px; height:36px; border-radius:8px;
  background:transparent; border:none; color:var(--txt2);
  font-size:1rem; cursor:pointer; transition:all .15s; place-items:center;
}
.nav-burger:hover { background:var(--surface2); color:var(--txt) }

/* ══════════════════════════════════════
   HERO — VoltPeak two-column layout
   Text left · Image right · Floating callouts
══════════════════════════════════════ */
.hero {
  position: relative;
  min-height: 100vh;
  display: grid;
  grid-template-columns: 1fr 1.05fr;
  align-items: center;
  gap: 48px;
  padding: 100px 48px 60px;
  background: var(--hero-bg);
  overflow: hidden;
}

/* Hide old full-bg approach */
.hero-bg { display:none }

.hero-content { position:relative; z-index:1; max-width:560px }

/* Right column — image */
.hero-visual {
  position: relative; z-index:1;
  display: flex; align-items:center; justify-content:center;
}
.hero-visual-img {
  width:100%; max-width:700px; height:540px;
  object-fit:cover;
}

/* VoltPeak-style floating annotation cards */
.hero-callout {
  position:absolute;
  background:rgba(255,255,255,0.95);
  backdrop-filter:blur(12px);
  border:1px solid rgba(0,0,0,0.09);
  border-radius:12px; padding:12px 16px;
  box-shadow:var(--sh-md); z-index:2;
}
[data-theme="dark"] .hero-callout { background:rgba(13,17,23,0.92); border-color:rgba(255,255,255,0.1) }
.hero-callout-icon { font-size:.9rem; margin-bottom:4px }
.hero-callout-title { font-family:var(--display); font-size:.78rem; font-weight:700; color:#111; margin-bottom:2px }
[data-theme="dark"] .hero-callout-title { color:#f8fafc }
.hero-callout-desc { font-size:.68rem; color:#666; line-height:1.4; max-width:130px }
[data-theme="dark"] .hero-callout-desc { color:#94a3b8 }
.hero-callout-1 { top:12%; right:-24px }
.hero-callout-2 { bottom:18%; left:-20px }

/* Hero badge */
.hero-badge {
  display:inline-flex; align-items:center; gap:8px;
  padding:6px 14px; border-radius:100px;
  background:rgba(245,158,11,0.10); border:1px solid rgba(245,158,11,0.25);
  font-size:.75rem; font-weight:600; color:#b45309;
  margin-bottom:24px; letter-spacing:.01em;
}
[data-theme="dark"] .hero-badge { color:var(--amber) }
.hero-badge-dot { width:6px; height:6px; border-radius:50%; background:var(--green); animation:blink 2s infinite }
@keyframes blink { 0%,100%{opacity:1;box-shadow:0 0 0 0 rgba(22,163,74,.4)} 50%{opacity:.6;box-shadow:0 0 0 6px rgba(22,163,74,0)} }

/* Headline */
.hero-h1 {
  font-family:var(--display);
  font-size:clamp(2.8rem,5.5vw,4.4rem);
  font-weight:900; line-height:1.04;
  letter-spacing:-.04em; color:var(--txt);
  margin-bottom:16px;
}
.hero-h1 .hi { color:var(--amber) }
.hero-h1 .ho { color:var(--txt) } /* Override gradient with solid in light mode */

.hero-sub {
  font-size:1.05rem; font-weight:400; color:var(--txt2);
  line-height:1.65; margin-bottom:12px;
}
.hero-sub strong { color:var(--txt); font-weight:700 }
.hero-desc { font-size:.93rem; color:var(--txt2); line-height:1.8; margin-bottom:32px }

.hero-actions { display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:20px }

/* Primary CTA — VoltPeak "FIND STATION" style */
.btn-primary {
  display:inline-flex; align-items:center; gap:10px;
  padding:14px 28px; background:var(--blue); color:#fff;
  border-radius:100px; font-weight:700; font-size:.93rem;
  text-decoration:none; transition:all .2s;
  box-shadow:0 4px 16px rgba(59,130,246,0.30);
}
[data-theme="dark"] .btn-primary { background:var(--amber); color:#000 }
.btn-primary:hover { background:#2563EB; transform:translateY(-2px); box-shadow:0 8px 28px rgba(59,130,246,0.40) }
[data-theme="dark"] .btn-primary:hover { background:var(--amber-lt) }

.btn-secondary {
  display:inline-flex; align-items:center; gap:10px;
  padding:14px 24px; background:#fff; color:var(--blue);
  border:1.5px solid rgba(59,130,246,0.25); border-radius:100px;
  font-weight:600; font-size:.93rem; text-decoration:none;
  transition:all .2s;
}
[data-theme="dark"] .btn-secondary { background:var(--surface2); color:var(--txt); border-color:var(--bord2) }
.btn-secondary:hover { border-color:var(--blue); transform:translateY(-1px) }
[data-theme="dark"] .btn-secondary:hover { border-color:var(--amber) }

/* Trust line */
.hero-trust {
  font-size:.78rem; color:var(--txt2);
  display:flex; align-items:center; gap:14px; flex-wrap:wrap;
}
.hero-trust i { color:var(--green); font-size:.68rem }

/* VoltPeak-style social proof */
.hero-social-proof {
  display:flex; align-items:center; gap:14px;
  margin-top:20px; padding-top:20px;
  border-top:1px solid var(--bord);
}
.hero-avatars { display:flex; align-items:center }
.hero-av {
  width:32px; height:32px; border-radius:50%;
  border:2px solid var(--bg); display:flex; align-items:center;
  justify-content:center; font-family:var(--display);
  font-size:.6rem; font-weight:700; color:#fff;
  margin-left:-9px; flex-shrink:0;
}
.hero-av:first-child { margin-left:0 }
.hero-av-plus {
  width:32px; height:32px; border-radius:50%;
  border:2px solid var(--bg); margin-left:-9px;
  background:var(--blue); display:flex; align-items:center;
  justify-content:center; font-size:.65rem; font-weight:700; color:#fff;
}
[data-theme="dark"] .hero-av-plus { background:var(--amber); color:#000 }
.hero-sp-text strong { display:block; font-family:var(--display); font-size:1.1rem; font-weight:900; color:var(--txt); line-height:1 }
.hero-sp-text span { font-size:.75rem; color:var(--txt2) }

/* ══════════════════════════════════════
   STATS BAR — VoltPeak clean number style
══════════════════════════════════════ */
.stats-bar {
  position:relative; z-index:1;
  background:#fff; border-top:1px solid var(--bord); border-bottom:1px solid var(--bord);
  padding:36px 48px;
}
[data-theme="dark"] .stats-bar { background:var(--bg2) }

.stats-grid {
  max-width:1100px; margin:0 auto;
  display:grid; grid-template-columns:repeat(4,1fr);
}

.stat-item {
  padding:20px 32px; text-align:center;
  border-right:1px solid var(--bord);
}
.stat-item:last-child { border-right:none }

.stat-icon { display:none } /* VoltPeak style: numbers speak for themselves */

.stat-num {
  font-family:var(--display);
  font-size:3rem; font-weight:900; color:var(--txt);
  line-height:1; margin-bottom:6px; letter-spacing:-.04em;
}
.stat-num .stat-suf { font-size:2rem }
.stat-lbl { font-size:.82rem; color:var(--txt2); font-weight:400 }

/* ══════════════════════════════════════
   SECTION SHARED STYLES
══════════════════════════════════════ */
.s-label {
  font-size:.72rem; font-weight:700; color:#9ca3af;
  letter-spacing:.12em; text-transform:uppercase; margin-bottom:14px;
}
.s-label.amber { color:var(--amber) }
.s-label.green { color:var(--green) }

.s-title {
  font-family:var(--display);
  font-size:clamp(2rem,4vw,3rem); font-weight:900;
  line-height:1.1; letter-spacing:-.04em;
  color:var(--txt); margin-bottom:16px;
}
.s-title em { font-style:normal; color:var(--amber) }
.s-title .amber-t {
  font-style:normal;
  background:linear-gradient(135deg,var(--amber),var(--orange));
  -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
}

.s-desc { font-size:.97rem; color:var(--txt2); line-height:1.8; max-width:540px; margin-bottom:48px }

/* ══════════════════════════════════════
   PROBLEM → SOLUTION
══════════════════════════════════════ */
.section-problem { padding:100px 48px; background:var(--bg2) }
.problem-inner { max-width:1100px; margin:0 auto }

.pain-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px }
.pain-card {
  padding:28px; background:#fff; border:1px solid var(--bord);
  border-radius:16px; transition:all .2s var(--ease);
  position:relative; overflow:hidden; box-shadow:var(--sh-sm);
}
[data-theme="dark"] .pain-card { background:var(--bg3) }
.pain-card::before {
  content:''; position:absolute; top:0; left:0; right:0; height:3px;
  background:linear-gradient(90deg,var(--red),transparent); border-radius:16px 16px 0 0;
}
.pain-card:hover { box-shadow:var(--sh-md); transform:translateY(-4px); border-color:var(--bord2) }
.pain-icon { font-size:1.8rem; margin-bottom:14px; display:block }
.pain-title { font-family:var(--display); font-size:.95rem; font-weight:700; color:var(--txt); margin-bottom:8px }
.pain-desc { font-size:.84rem; color:var(--txt2); line-height:1.65 }

.vs-arrow { display:flex; align-items:center; justify-content:center; margin:40px 0; gap:24px }
.vs-line { flex:1; height:1px; background:linear-gradient(90deg,transparent,var(--bord),var(--bord),transparent) }
.vs-badge {
  display:inline-flex; align-items:center; gap:8px;
  padding:10px 22px; background:var(--blue); border-radius:100px;
  font-family:var(--display); font-size:.82rem; font-weight:700;
  color:#fff; white-space:nowrap;
}
[data-theme="dark"] .vs-badge { background:var(--amber); color:#000 }

.solution-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px }
.sol-card {
  padding:28px; background:#fff; border:1px solid var(--bord);
  border-radius:16px; transition:all .2s var(--ease);
  position:relative; overflow:hidden; box-shadow:var(--sh-sm);
}
[data-theme="dark"] .sol-card { background:var(--bg3) }
.sol-card::before {
  content:''; position:absolute; top:0; left:0; right:0; height:3px;
  background:linear-gradient(90deg,var(--green),transparent); border-radius:16px 16px 0 0;
}
.sol-card:hover { box-shadow:var(--sh-md); transform:translateY(-4px); border-color:var(--bord2) }
.sol-check {
  width:32px; height:32px; border-radius:10px;
  background:rgba(22,163,74,0.10); border:1px solid rgba(22,163,74,0.2);
  display:grid; place-items:center; margin-bottom:14px; color:var(--green); font-size:.8rem;
}
.sol-title { font-family:var(--display); font-size:.95rem; font-weight:700; color:var(--txt); margin-bottom:8px }
.sol-desc { font-size:.84rem; color:var(--txt2); line-height:1.65 }

/* ══════════════════════════════════════
   FEATURES
══════════════════════════════════════ */
.section-features { padding:100px 48px; max-width:1100px; margin:0 auto }
.features-header { display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:48px; gap:24px; flex-wrap:wrap }
.features-header-right { font-size:.9rem; color:var(--txt2); max-width:320px; line-height:1.65 }

.features-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px }
.feat-card {
  background:#fff; border:1px solid var(--bord); border-radius:16px;
  padding:28px 22px; transition:all .2s var(--ease); box-shadow:var(--sh-sm);
}
[data-theme="dark"] .feat-card { background:var(--bg2) }
.feat-card:hover { box-shadow:var(--sh-md); transform:translateY(-4px); border-color:var(--bord2) }

.feat-icon { width:48px; height:48px; border-radius:14px; display:grid; place-items:center; margin-bottom:16px; font-size:1.2rem }
.fi-blue   { background:rgba(59,130,246,.10);  color:#3b82f6 }
.fi-amber  { background:rgba(245,158,11,.10);  color:#d97706 }
.fi-green  { background:rgba(22,163,74,.10);   color:#16a34a }
.fi-orange { background:rgba(234,88,12,.10);   color:#ea580c }
.fi-purple { background:rgba(124,58,237,.10);  color:#7c3aed }
.fi-cyan   { background:rgba(8,145,178,.10);   color:#0891b2 }
.fi-red    { background:rgba(220,38,38,.10);   color:#dc2626 }
.fi-teal   { background:rgba(13,148,136,.10);  color:#0d9488 }
.feat-name { font-family:var(--display); font-size:.95rem; font-weight:700; color:var(--txt); margin-bottom:8px }
.feat-desc { font-size:.8rem; color:var(--txt2); line-height:1.65 }

/* ══════════════════════════════════════
   DASHBOARD DEMO
══════════════════════════════════════ */
.section-demo { padding:100px 48px; background:var(--bg2); border-top:1px solid var(--bord) }
.demo-inner { max-width:1100px; margin:0 auto; display:grid; grid-template-columns:1fr 1.2fr; gap:80px; align-items:center }
.demo-copy .s-title { margin-bottom:12px }
.demo-copy .s-desc { margin-bottom:28px }
.demo-points { display:flex; flex-direction:column; gap:16px; margin-bottom:32px }
.demo-pt { display:flex; align-items:flex-start; gap:14px }
.demo-pt-dot {
  width:26px; height:26px; border-radius:8px;
  background:rgba(22,163,74,.10); border:1px solid rgba(22,163,74,.2);
  display:grid; place-items:center; flex-shrink:0; margin-top:2px;
}
.demo-pt-dot i { font-size:.65rem; color:var(--green) }
.demo-pt-txt { font-size:.88rem; color:var(--txt2); line-height:1.65 }
.demo-pt-txt strong { color:var(--txt); display:block; font-family:var(--display); font-size:.9rem; font-weight:700; margin-bottom:2px }

/* Mockup */
.mockup { background:#0a0d16; border-radius:16px; border:1px solid rgba(255,255,255,.08); overflow:hidden; box-shadow:var(--sh-lg), 0 0 0 1px rgba(0,0,0,.1) }
.mockup-bar { display:flex; align-items:center; gap:7px; padding:12px 16px; background:#060810; border-bottom:1px solid rgba(255,255,255,.05) }
.mk-dot { width:10px; height:10px; border-radius:50% }
.mk-dot:nth-child(1){background:#ff5f57}.mk-dot:nth-child(2){background:#febc2e}.mk-dot:nth-child(3){background:#28c840}
.mockup-url { flex:1; margin:0 12px; background:rgba(255,255,255,.05); border-radius:5px; padding:4px 10px; font-size:.65rem; color:rgba(255,255,255,.3); display:flex; align-items:center; gap:6px }
.mockup-url i { font-size:.55rem; color:#16a34a }
.mockup-body { padding:20px }
.mk-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:16px }
.mk-title { font-family:var(--display); font-size:.9rem; font-weight:700; color:#fff }
.mk-badge { font-size:.6rem; font-weight:700; padding:3px 8px; background:rgba(245,158,11,.15); border:1px solid rgba(245,158,11,.3); color:#fbbf24; border-radius:100px; letter-spacing:.05em }
.mk-kpis { display:grid; grid-template-columns:repeat(4,1fr); gap:8px; margin-bottom:16px }
.mk-kpi { background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.06); border-radius:10px; padding:12px; text-align:center }
.mk-kpi-v { font-family:var(--display); font-size:1.25rem; font-weight:800; color:#fff; line-height:1 }
.mk-kpi-l { font-size:.55rem; color:rgba(255,255,255,.3); text-transform:uppercase; letter-spacing:.06em; margin-top:3px }
.mk-kpi-d { font-size:.6rem; margin-top:4px; font-weight:600 }
.mk-kpi-d.up{color:#16a34a}.mk-kpi-d.dn{color:#dc2626}.mk-kpi-d.ok{color:var(--amber)}
.mk-section-label { font-size:.6rem; font-weight:700; color:rgba(255,255,255,.25); text-transform:uppercase; letter-spacing:.08em; margin-bottom:8px }
.mk-bars { display:flex; flex-direction:column; gap:7px; margin-bottom:14px }
.mk-bar-row { display:flex; align-items:center; gap:8px }
.mk-bar-dot { width:7px; height:7px; border-radius:50%; flex-shrink:0 }
.mk-bar-name { font-size:.65rem; color:rgba(255,255,255,.4); width:50px }
.mk-bar-track { flex:1; height:5px; background:rgba(255,255,255,.05); border-radius:3px; overflow:hidden }
.mk-bar-fill { height:100%; border-radius:3px; transition:width .8s var(--ease) }
.mk-bar-val { font-size:.6rem; color:rgba(255,255,255,.35); min-width:44px; text-align:right }
.mk-ai-msg { background:rgba(245,158,11,.08); border:1px solid rgba(245,158,11,.15); border-radius:8px; padding:10px 12px; display:flex; gap:8px; align-items:flex-start }
.mk-ai-icon { width:22px; height:22px; border-radius:6px; background:rgba(245,158,11,.2); display:grid; place-items:center; flex-shrink:0; font-size:.6rem; color:#fbbf24 }
.mk-ai-txt { font-size:.65rem; color:rgba(255,255,255,.5); line-height:1.5 }
.mk-ai-txt strong { color:rgba(255,255,255,.7); display:block; margin-bottom:2px }

/* ══════════════════════════════════════
   HOW IT WORKS
══════════════════════════════════════ */
.section-how { padding:100px 48px }
.how-inner { max-width:1100px; margin:0 auto }
.how-steps { display:grid; grid-template-columns:repeat(3,1fr); gap:0; position:relative; margin-top:60px }
.how-steps::before {
  content:''; position:absolute; top:36px; left:17%; right:17%;
  height:1px; background:linear-gradient(90deg,transparent,var(--bord2),var(--bord2),transparent); z-index:0;
}
.how-step { padding:0 32px; text-align:center; position:relative; z-index:1 }
.how-num {
  width:72px; height:72px; border-radius:50%;
  background:#fff; border:2px solid var(--bord);
  display:grid; place-items:center; margin:0 auto 24px;
  box-shadow:var(--sh-sm);
}
[data-theme="dark"] .how-num { background:var(--bg2) }
.how-num-inner { font-family:var(--display); font-size:1.4rem; font-weight:900; color:var(--txt2) }
.how-step:nth-child(1) .how-num { border-color:var(--blue); box-shadow:0 0 0 6px rgba(59,130,246,.08) }
.how-step:nth-child(1) .how-num-inner { color:var(--blue) }
.how-step:nth-child(2) .how-num { border-color:var(--amber); box-shadow:0 0 0 6px rgba(245,158,11,.06) }
.how-step:nth-child(2) .how-num-inner { color:var(--amber) }
.how-step:nth-child(3) .how-num { border-color:var(--green); box-shadow:0 0 0 6px rgba(22,163,74,.06) }
.how-step:nth-child(3) .how-num-inner { color:var(--green) }
.how-step-icon { font-size:1.4rem; margin-bottom:14px }
.how-step-title { font-family:var(--display); font-size:1.05rem; font-weight:700; color:var(--txt); margin-bottom:8px }
.how-step-desc { font-size:.85rem; color:var(--txt2); line-height:1.7 }
.how-step-time { display:inline-block; margin-top:12px; padding:5px 12px; background:var(--surface); border:1px solid var(--bord); border-radius:100px; font-size:.72rem; font-weight:600; color:var(--txt2) }

/* ══════════════════════════════════════
   COMPARISON TABLE
══════════════════════════════════════ */
.section-compare { padding:80px 48px; background:var(--bg2); border-top:1px solid var(--bord) }
.compare-inner { max-width:900px; margin:0 auto }
.cmp-header { text-align:center; margin-bottom:48px }
.cmp-table { width:100%; border-collapse:separate; border-spacing:0; border-radius:16px; overflow:hidden; border:1px solid var(--bord); box-shadow:var(--sh-sm) }
.cmp-table thead th { padding:16px 24px; font-family:var(--display); font-size:.8rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; background:var(--bg3) }
.cmp-table thead th:first-child { text-align:left; color:var(--txt2) }
.cmp-table thead th:nth-child(2) { color:var(--txt3); background:rgba(220,38,38,.04) }
.cmp-table thead th:nth-child(3) { color:var(--blue); background:rgba(59,130,246,.06) }
[data-theme="dark"] .cmp-table thead th:nth-child(3) { color:var(--amber-lt) }
.cmp-table tbody tr { border-top:1px solid var(--bord) }
.cmp-table tbody tr:hover td { background:var(--surface) }
.cmp-table td { padding:14px 24px; font-size:.88rem; color:var(--txt2); background:#fff }
[data-theme="dark"] .cmp-table td { background:var(--bg2) }
.cmp-table td:first-child { font-weight:600; color:var(--txt) }
.cmp-table td:nth-child(2) { text-align:center; background:rgba(220,38,38,.02) }
.cmp-table td:nth-child(3) { text-align:center; background:rgba(245,158,11,.02) }
.cmp-yes { color:var(--green) !important }
.cmp-no { color:var(--red) !important }

/* ══════════════════════════════════════
   TESTIMONIALS — VoltPeak card style
══════════════════════════════════════ */
.section-testi { padding:100px 48px; border-top:1px solid var(--bord) }
.testi-inner { max-width:1100px; margin:0 auto }
.testi-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-top:48px }
.testi-card {
  background:#fff; border:1px solid var(--bord); border-radius:16px;
  padding:28px; transition:all .2s var(--ease);
  position:relative; overflow:hidden; box-shadow:var(--sh-sm);
}
[data-theme="dark"] .testi-card { background:var(--bg2) }
/* VoltPeak large quote mark */
.testi-card::after {
  content:'\201C'; position:absolute; bottom:12px; right:20px;
  font-size:5rem; color:var(--bord2); line-height:1; font-family:Georgia,serif;
  pointer-events:none;
}
.testi-card:hover { box-shadow:var(--sh-md); transform:translateY(-3px); border-color:var(--bord2) }
.testi-stars { display:flex; gap:3px; margin-bottom:14px }
.testi-stars i { color:var(--amber); font-size:.8rem }
.testi-metric { display:inline-flex; align-items:center; gap:6px; padding:5px 12px; background:rgba(22,163,74,.08); border:1px solid rgba(22,163,74,.15); border-radius:100px; margin-bottom:14px }
.testi-metric-val { font-family:var(--display); font-size:.85rem; font-weight:800; color:var(--green) }
.testi-metric-lbl { font-size:.72rem; color:var(--txt3) }
.testi-text { font-size:.88rem; color:var(--txt2); line-height:1.75; font-style:italic; margin-bottom:20px }
.testi-author { display:flex; align-items:center; gap:12px }
.testi-av { width:44px; height:44px; border-radius:12px; display:grid; place-items:center; font-family:var(--display); font-weight:700; font-size:.85rem; color:#fff; flex-shrink:0 }
.testi-name { font-family:var(--display); font-size:.85rem; font-weight:700; color:var(--txt) }
.testi-role { font-size:.72rem; color:var(--txt3) }

/* ══════════════════════════════════════
   PRICING — VoltPeak featured = dark card
══════════════════════════════════════ */
.section-pricing { padding:100px 48px; background:var(--bg2); border-top:1px solid var(--bord) }
.pricing-inner { max-width:980px; margin:0 auto }
.pricing-header { text-align:center; margin-bottom:56px }
.pricing-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; align-items:start }

.price-card { background:#fff; border:1px solid var(--bord); border-radius:20px; padding:32px; transition:all .2s var(--ease); box-shadow:var(--sh-sm) }
[data-theme="dark"] .price-card { background:var(--bg3) }
.price-card:hover { box-shadow:var(--sh-md); transform:translateY(-2px) }

/* Featured — VoltPeak dark inversion */
.price-card.featured {
  background:var(--blue); border-color:var(--blue);
  position:relative; transform:scale(1.03);
  box-shadow:0 8px 32px rgba(59,130,246,0.30);
}
.price-card.featured * { color:#fff !important }
.price-card.featured .price-feat i { color:rgba(255,255,255,.55) !important }
.price-card.featured .price-badge { background:rgba(245,158,11,.2); color:#fbbf24 !important; border-color:rgba(245,158,11,.3) }
.price-card.featured:hover { transform:scale(1.03) translateY(-2px) }

.price-badge { display:inline-flex; align-items:center; gap:6px; padding:5px 12px; background:rgba(245,158,11,.1); border:1px solid rgba(245,158,11,.2); border-radius:100px; font-size:.72rem; font-weight:700; color:#b45309; margin-bottom:20px }
.price-name { font-family:var(--display); font-size:1.1rem; font-weight:700; color:var(--txt); margin-bottom:6px }
.price-amount { font-family:var(--display); font-size:3rem; font-weight:900; color:var(--txt); line-height:1; margin-bottom:4px; letter-spacing:-.04em }
.price-amount sup { font-size:1rem; font-weight:600; color:var(--txt2) }
.price-period { font-size:.8rem; color:var(--txt3); margin-bottom:24px }
.price-feats { display:flex; flex-direction:column; gap:10px; margin-bottom:28px }
.price-feat { display:flex; align-items:center; gap:10px; font-size:.85rem; color:var(--txt2) }
.price-feat i { color:var(--green); font-size:.7rem; flex-shrink:0 }
.btn-price { display:block; width:100%; padding:14px; text-align:center; border-radius:100px; font-weight:700; font-size:.88rem; text-decoration:none; transition:all .2s }
.btn-price-primary { background:#fff; color:var(--blue) }
.btn-price-primary:hover { background:rgba(255,255,255,.9) }
.btn-price-ghost { background:var(--blue); color:#fff; border:none }
[data-theme="dark"] .btn-price-ghost { background:var(--surface2); color:var(--txt); border:1px solid var(--bord2) }
.btn-price-ghost:hover { background:#2563EB }
.price-note { font-size:.72rem; color:var(--txt3); text-align:center; margin-top:10px }

/* ══════════════════════════════════════
   FAQ — VoltPeak accordion style
══════════════════════════════════════ */
.section-faq { padding:100px 48px; border-top:1px solid var(--bord) }
.faq-inner { max-width:720px; margin:0 auto }
.faq-header { text-align:center; margin-bottom:48px }
.faq-list { display:flex; flex-direction:column; gap:8px }
.faq-item { background:#fff; border:1px solid var(--bord); border-radius:14px; overflow:hidden; transition:all .2s; box-shadow:var(--sh-sm) }
[data-theme="dark"] .faq-item { background:var(--bg2) }
.faq-item.open { border-color:var(--blue); box-shadow:0 2px 12px rgba(59,130,246,0.12) }
[data-theme="dark"] .faq-item.open { border-color:var(--amber) }
.faq-q { display:flex; align-items:center; justify-content:space-between; padding:20px 22px; cursor:pointer; gap:16px }
.faq-q-txt { font-family:var(--display); font-size:.92rem; font-weight:600; color:var(--txt); line-height:1.4 }
.faq-icon { width:28px; height:28px; border-radius:50%; background:var(--surface); border:1px solid var(--bord); display:grid; place-items:center; flex-shrink:0; color:var(--txt3); font-size:.75rem; transition:all .2s }
.faq-item.open .faq-icon { background:var(--blue); color:#fff; border-color:var(--blue); transform:rotate(45deg) }
[data-theme="dark"] .faq-item.open .faq-icon { background:var(--amber); color:#000; border-color:var(--amber) }
.faq-a { max-height:0; overflow:hidden; transition:max-height .35s var(--ease2),padding .25s }
.faq-item.open .faq-a { max-height:300px }
.faq-a-inner { padding:0 22px 20px; font-size:.88rem; color:var(--txt2); line-height:1.75 }

/* ══════════════════════════════════════
   FINAL CTA — VoltPeak dark section
══════════════════════════════════════ */
.section-cta {
  padding:100px 48px; text-align:center;
  position:relative; overflow:hidden;
  background:#0d0d0d;
}
[data-theme="dark"] .section-cta { background:var(--bg2); border-top:1px solid var(--bord) }
.cta-bg { display:none }
.cta-inner { position:relative; z-index:1; max-width:680px; margin:0 auto }
.cta-label { display:inline-flex; align-items:center; gap:8px; padding:6px 16px; background:rgba(245,158,11,.15); border:1px solid rgba(245,158,11,.3); border-radius:100px; font-size:.75rem; font-weight:700; color:#fbbf24; margin-bottom:24px; letter-spacing:.05em }
.cta-title { font-family:var(--display); font-size:clamp(2.2rem,5vw,3.8rem); font-weight:900; line-height:1.08; letter-spacing:-.04em; color:#fff; margin-bottom:20px }
[data-theme="dark"] .cta-title { color:var(--txt) }
.cta-title em { font-style:normal; color:var(--amber) }
.cta-sub { font-size:1rem; color:rgba(255,255,255,.55); line-height:1.75; margin-bottom:36px }
[data-theme="dark"] .cta-sub { color:var(--txt2) }
.cta-actions { display:flex; align-items:center; justify-content:center; gap:14px; flex-wrap:wrap; margin-bottom:20px }
/* Override btn inside dark CTA */
.section-cta .btn-primary { background:#fff; color:#0d0d0d; box-shadow:0 4px 24px rgba(255,255,255,.15) }
.section-cta .btn-primary:hover { background:rgba(255,255,255,.92) }
[data-theme="dark"] .section-cta .btn-primary { background:var(--amber); color:#000 }
.section-cta .btn-secondary { background:rgba(255,255,255,.1); color:rgba(255,255,255,.85); border-color:rgba(255,255,255,.2) }
.section-cta .btn-secondary:hover { background:rgba(255,255,255,.16); border-color:rgba(255,255,255,.35) }
.cta-reassure { font-size:.8rem; color:rgba(255,255,255,.35); display:flex; align-items:center; justify-content:center; gap:20px; flex-wrap:wrap }
[data-theme="dark"] .cta-reassure { color:var(--txt3) }
.cta-reassure span { display:flex; align-items:center; gap:6px }
.cta-reassure i { color:var(--green); font-size:.65rem }

/* ══════════════════════════════════════
   FOOTER
══════════════════════════════════════ */
.footer { background:#0d0d0d; padding:64px 48px 32px; border-top:1px solid rgba(255,255,255,.06) }
[data-theme="dark"] .footer { background:#030508 }
.footer-inner { max-width:1100px; margin:0 auto; display:grid; grid-template-columns:2.2fr 1fr 1fr 1fr; gap:48px; margin-bottom:48px }
.footer-brand-name { font-family:var(--display); font-size:1.2rem; font-weight:800; color:#fff; margin-bottom:12px; letter-spacing:-.02em }
.footer-brand-name em { font-style:normal; color:var(--amber) }
.footer-brand-desc { font-size:.82rem; color:rgba(255,255,255,.3); line-height:1.7; margin-bottom:20px }
.footer-wa { display:inline-flex; align-items:center; gap:8px; padding:9px 18px; background:rgba(37,211,102,.1); border:1px solid rgba(37,211,102,.2); border-radius:100px; font-size:.82rem; font-weight:600; color:#25d366; text-decoration:none; transition:all .15s }
.footer-wa:hover { background:rgba(37,211,102,.15); transform:translateY(-1px) }
.footer-col-title { font-family:var(--display); font-size:.72rem; font-weight:700; color:rgba(255,255,255,.35); letter-spacing:.1em; text-transform:uppercase; margin-bottom:16px }
.footer-lnk { display:block; font-size:.82rem; color:rgba(255,255,255,.3); text-decoration:none; margin-bottom:10px; transition:color .15s }
.footer-lnk:hover { color:rgba(255,255,255,.7) }
.footer-bottom { max-width:1100px; margin:0 auto; padding-top:24px; border-top:1px solid rgba(255,255,255,.06); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px }
.footer-bottom-txt { font-size:.78rem; color:rgba(255,255,255,.2) }
.footer-tech-badges { display:flex; align-items:center; gap:8px; flex-wrap:wrap }
.tech-b { font-size:.68rem; padding:4px 10px; background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.1); border-radius:100px; color:rgba(255,255,255,.3) }

/* ── REVEAL ANIMATIONS ── */
@keyframes fadeUp { from{opacity:0;transform:translateY(24px)} to{opacity:1;transform:translateY(0)} }
.reveal { opacity:0; transform:translateY(28px); transition:opacity .65s var(--ease), transform .65s var(--ease) }
.reveal.visible { opacity:1; transform:translateY(0) }
.reveal-delay-1{transition-delay:.1s}.reveal-delay-2{transition-delay:.2s}.reveal-delay-3{transition-delay:.3s}
.hero-content { animation:fadeUp .7s var(--ease) both }
.hero-visual { animation:fadeUp .8s var(--ease) .12s both }

/* ── GRADIENT TEXT UTILITY ── */
.grad-blue { background:linear-gradient(135deg,var(--amber),var(--orange)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text }

/* ══════════════════════════════════════
   RESPONSIVE — MOBILE
══════════════════════════════════════ */
@media(max-width:1024px){
  .nav-links { gap:22px }
  .nav-link { font-size:.8rem }
}
@media(max-width:768px){
  .nav { padding:0 16px; height:60px }
  .nav-logo img { height:34px }
  .nav-actions { gap:5px }
  .btn-login { font-size:.65rem; padding:4px 8px }
  .btn-cta-sm { font-size:.6rem; padding:5px 10px }
  /* Mobile nav: drop-down */
  .nav-links {
    position:fixed; top:60px; left:0; right:0;
    flex-direction:column; gap:0; transform:none;
    background:rgba(255,255,255,.98);
    backdrop-filter:blur(20px);
    border-bottom:1px solid var(--bord); z-index:999;
    display:none;
  }
  [data-theme="dark"] .nav-links { background:rgba(7,9,15,.98) }
  .nav-links.open { display:flex }
  .nav-link { padding:14px 20px; font-size:.95rem; border-bottom:1px solid var(--bord); width:100% }
  .nav-logo { margin-left:0 }
  .nav-logo img { height:36px }
  .nav-burger { display:grid }

  /* Hero: stack vertically */
  .hero { grid-template-columns:1fr; min-height:auto; padding:80px 20px 40px; gap:28px }
  .hero-visual { order:-1 }
  .hero-visual-img { height:240px; border-radius:14px }
  .hero-callout-1 { top:5%; right:4px }
  .hero-callout-2 { bottom:5%; left:4px }
  .hero-h1 { font-size:2.4rem }
  .hero-sub { font-size:1rem }
  .hero-content { max-width:100% }
  .hero-social-proof { flex-wrap:wrap }

  /* Grids → single column */
  .stats-grid,.pain-grid,.solution-grid,.how-steps,.testi-grid,.pricing-grid,.footer-inner { grid-template-columns:1fr }
  .features-grid { grid-template-columns:1fr 1fr }
  .stat-item { border-right:none; border-bottom:1px solid var(--bord) }
  .stat-item:last-child { border-bottom:none }
  .demo-inner { grid-template-columns:1fr }
  .how-steps::before { display:none }
  .how-step { padding:0 0 28px }
  .price-card.featured { transform:scale(1) }
  .price-card.featured:hover { transform:translateY(-2px) }

  /* Padding fix */
  .section-problem,.section-how,.section-compare,.section-testi,.section-pricing,.section-faq,.section-cta,.footer { padding-left:20px; padding-right:20px }
  .section-features { padding:60px 20px; max-width:100% }
  .stats-bar { padding:28px 20px }
  .demo-inner { gap:36px }
  .section-demo { padding:60px 20px }
  .footer-inner { grid-template-columns:1fr 1fr; gap:28px }
}
@media(max-width:480px){
  .features-grid { grid-template-columns:1fr }
  .hero-actions { flex-direction:column; align-items:stretch }
  .btn-primary,.btn-secondary { justify-content:center }
  .footer-inner { grid-template-columns:1fr }
  .stat-num { font-size:2.4rem }
}
  </style>
</head>
<body>

<div class="bg-orb bg-orb-1"></div>
<div class="bg-orb bg-orb-2"></div>
<div class="bg-orb bg-orb-3"></div>

<!-- ═══ NAV ═══ -->
<nav class="nav" id="nav">
  <button class="nav-burger" id="navBurger" aria-label="Menu">
    <i class="fa-solid fa-bars"></i>
  </button>

  <a class="nav-logo" href="index.php">
    <img src="assets/images/logo.png" alt="FuelMind AI">
  </a>

  <div class="nav-links" id="navLinks">
    <a class="nav-link" href="#fonctionnalites"><?= $t('Fonctionnalités','Features') ?></a>
    <a class="nav-link" href="#comment"><?= $t('Comment ça marche','How it works') ?></a>
    <a class="nav-link" href="#temoignages"><?= $t('Témoignages','Testimonials') ?></a>
    <a class="nav-link" href="#tarifs"><?= $t('Tarifs','Pricing') ?></a>
    <a class="nav-link" href="#faq">FAQ</a>
  </div>

  <div class="nav-actions">
    <div class="lang-sw">
      <a href="?page=landing&lang=fr" class="lang-opt <?= $lang==='fr'?'active':'' ?>" aria-label="Français">
        <svg class="lang-flag" viewBox="0 0 3 2"><rect width="1" height="2" fill="#002395"/><rect x="1" width="1" height="2" fill="#fff"/><rect x="2" width="1" height="2" fill="#ED2939"/></svg>
      </a>
      <a href="?page=landing&lang=en" class="lang-opt <?= $lang==='en'?'active':'' ?>" aria-label="English">
        <svg class="lang-flag" viewBox="0 0 3 2"><rect width="3" height="2" fill="#012169"/><path d="M0,0 L3,2 M3,0 L0,2" stroke="#fff" stroke-width=".4"/><path d="M0,0 L3,2 M3,0 L0,2" stroke="#C8102E" stroke-width=".25"/><path d="M1.5,0 V2 M0,1 H3" stroke="#fff" stroke-width=".6"/><path d="M1.5,0 V2 M0,1 H3" stroke="#C8102E" stroke-width=".35"/></svg>
      </a>
    </div>
    <button class="btn-theme" id="themeToggle" title="<?= $t('Thème','Theme') ?>">
      <i class="fa-solid fa-moon" id="themeIcon"></i>
    </button>
    <?php if($connecte): ?>
      <a class="btn-cta-sm" href="index.php?page=dashboard"><i class="fa-solid fa-gauge-high" style="font-size:.7rem"></i><?= $t('Tableau de bord','Dashboard') ?></a>
    <?php else: ?>
      <a class="btn-login" href="index.php?page=login"><?= $t('Se connecter','Log in') ?></a>
      <a class="btn-cta-sm" href="https://wa.me/261387163486" target="_blank"><i class="fa-brands fa-whatsapp" style="font-size:.75rem"></i><?= $t('Essayer gratuitement','Start for free') ?></a>
    <?php endif; ?>
  </div>
</nav>

<!-- ═══ HERO — Two-column VoltPeak layout ═══ -->
<section class="hero">
  <div class="hero-content">
    <div class="hero-badge">
      <span class="hero-badge-dot"></span>
      <?= $t('Nouveau · Version','New · Version') ?> <?= APP_VERSION ?> &nbsp;·&nbsp; <i class="fa-solid fa-gift" style="font-size:.65rem"></i> <?= $t('1 mois d\'essai offert','1 month free trial') ?>
    </div>
    <h1 class="hero-h1">
      <?= $t('Gérez votre','Manage your') ?><br>
      <span class="ho"><?= $t('station-service','gas station') ?></span><br>
      <?= $t('comme un','like a') ?> <span class="hi"><?= $t('pro','pro') ?></span>
    </h1>
    <p class="hero-sub">
      <?= $t('Fini les cahiers.','No more paper.') ?> <strong><?= $t('FuelMind AI','FuelMind AI') ?></strong><br>
      <?= $t('La solution pro pour les gérants qui veulent la maîtrise totale.','The pro solution for managers who want total control.') ?>
    </p>
    <p class="hero-desc">
      <?= $t(
        'Tableau de bord temps réel, gestion des pompes & carburants, suivi client, rapports PDF automatiques et assistant IA disponible 24h/24.',
        'Real-time dashboard, pump & fuel management, client tracking, automatic PDF reports and AI assistant available 24/7.'
      ) ?>
    </p>
    <div class="hero-actions">
      <?php if($connecte): ?>
        <a class="btn-primary" href="index.php?page=dashboard">
          <i class="fa-solid fa-gauge-high"></i>
          <?= $t('Accéder au tableau de bord','Go to dashboard') ?>
        </a>
      <?php else: ?>
        <a class="btn-primary" href="https://wa.me/261387163486" target="_blank">
          <i class="fa-brands fa-whatsapp"></i>
          <?= $t('Démarrer mon essai gratuit','Start my free trial') ?>
        </a>
        <a class="btn-secondary" href="#fonctionnalites">
          <i class="fa-solid fa-play" style="font-size:.65rem"></i>
          <?= $t('Voir les fonctionnalités','See features') ?>
        </a>
      <?php endif; ?>
    </div>
    <div class="hero-trust">
      <span><i class="fa-solid fa-check-circle"></i> <?= $t('1 mois d\'essai gratuit','1 month free trial') ?></span>
      <span><i class="fa-solid fa-check-circle"></i> <?= $t('Réponse WhatsApp sous 24h','WhatsApp reply within 24h') ?></span>
      <span><i class="fa-solid fa-check-circle"></i> <?= $t('Configuration incluse','Setup included') ?></span>
    </div>
    <!-- VoltPeak-style social proof -->
    <div class="hero-social-proof">
      <div class="hero-avatars">
        <div class="hero-av" style="background:linear-gradient(135deg,#3b82f6,#2563eb)">RA</div>
        <div class="hero-av" style="background:linear-gradient(135deg,#10b981,#059669)">RN</div>
        <div class="hero-av" style="background:linear-gradient(135deg,#f97316,#ea580c)">JP</div>
        <div class="hero-av-plus">+</div>
      </div>
      <div class="hero-sp-text">
        <strong>500+</strong>
        <span><?= $t('Stations configurées','Configured stations') ?></span>
      </div>
    </div>
  </div>

  <!-- RIGHT: Hero image (VoltPeak product-shot style) -->
  <div class="hero-visual">
    <img src="assets/images/fond.png" alt="Station service FuelMind AI" class="hero-visual-img">
    <!-- Floating annotation card 1 — VoltPeak style -->
    <div class="hero-callout hero-callout-1">
      <div class="hero-callout-icon"><i class="fa-solid fa-chart-line" style="color:#f59e0b"></i></div>
      <div class="hero-callout-title"><?= $t('Tableau de bord IA','AI Dashboard') ?></div>
      <div class="hero-callout-desc"><?= $t('Vue temps réel · Pompes · Stock','Real-time · Pumps · Stock') ?></div>
    </div>
    <!-- Floating annotation card 2 -->
    <div class="hero-callout hero-callout-2">
      <div class="hero-callout-icon"><i class="fa-solid fa-robot" style="color:#f59e0b"></i></div>
      <div class="hero-callout-title"><?= $t('Assistant IA Groq','Groq AI Assistant') ?></div>
      <div class="hero-callout-desc"><?= $t('Disponible 24h/24 · Llama 3.3','Available 24/7 · Llama 3.3') ?></div>
    </div>
  </div>
</section>

<!-- ═══ STATS BAR ═══ -->
<div class="stats-bar reveal">
  <div class="stats-grid">
    <div class="stat-item">
      <div class="stat-num"><span class="counter" data-target="8">0</span><span class="stat-suf">+</span></div>
      <div class="stat-lbl"><?= $t('Modules intégrés','Built-in modules') ?></div>
    </div>
    <div class="stat-item">
      <div class="stat-num"><span>1</span><span class="stat-suf"> <?= $t('mois','mo') ?></span></div>
      <div class="stat-lbl"><?= $t('Essai gratuit offert','Free trial offered') ?></div>
    </div>
    <div class="stat-item">
      <div class="stat-num"><i class="fa-solid fa-crown" style="font-size:2.4rem;color:var(--amber)"></i></div>
      <div class="stat-lbl"><?= $t('Admin crée les comptes équipe','Admin creates team accounts') ?></div>
    </div>
    <div class="stat-item">
      <div class="stat-num"><span>24</span><span class="stat-suf">/7</span></div>
      <div class="stat-lbl"><?= $t('Assistant IA disponible','AI assistant available') ?></div>
    </div>
  </div>
</div>

<!-- ═══ PROBLEM → SOLUTION ═══ -->
<section class="section-problem reveal">
  <div class="problem-inner">
    <p class="s-label amber"><i class="fa-solid fa-triangle-exclamation"></i> <?= $t('Le problème','The problem') ?></p>
    <h2 class="s-title"><?= $t('Vous gérez encore votre station','Still managing your station') ?><br><?= $t('avec des','with') ?> <span class="amber-t"><?= $t('cahiers et Excel ?','notebooks and Excel?') ?></span></h2>
    <p class="s-desc">
      <?= $t(
        'Des milliers de gérants perdent des heures chaque semaine à cause de méthodes obsolètes. Voici les problèmes les plus courants.',
        'Thousands of managers lose hours every week because of outdated methods. Here are the most common problems.'
      ) ?>
    </p>
    <div class="pain-grid">
      <div class="pain-card reveal reveal-delay-1">
        <span class="pain-icon">📋</span>
        <div class="pain-title"><?= $t('Cahiers & Excel incontrôlables','Unmanageable notebooks & Excel') ?></div>
        <div class="pain-desc"><?= $t('Erreurs de calcul, données perdues, impossible de retrouver une vente de la semaine dernière. Chaque audit vire au cauchemar.','Calculation errors, lost data, impossible to find last week\'s sale. Every audit turns into a nightmare.') ?></div>
      </div>
      <div class="pain-card reveal reveal-delay-2">
        <span class="pain-icon">⛽</span>
        <div class="pain-title"><?= $t('Ruptures de stock surprises','Surprise stock shortages') ?></div>
        <div class="pain-desc"><?= $t('Vous découvrez que le gasoil est presque vide seulement quand les clients se plaignent. Zéro alerte préventive.','You only find out the diesel is nearly empty when customers complain. No preventive alerts.') ?></div>
      </div>
      <div class="pain-card reveal reveal-delay-3">
        <span class="pain-icon">👥</span>
        <div class="pain-title"><?= $t('Clients à crédit ingérables','Unmanageable credit clients') ?></div>
        <div class="pain-desc"><?= $t('Qui doit quoi ? Depuis quand ? Les dettes s\'accumulent et vous perdez des milliers faute de suivi rigoureux.','Who owes what? Since when? Debts pile up and you lose thousands for lack of rigorous tracking.') ?></div>
      </div>
    </div>

    <div class="vs-arrow">
      <div class="vs-line"></div>
      <div class="vs-badge"><i class="fa-solid fa-arrow-right"></i> <?= $t('FuelMind AI résout tout ça','FuelMind AI solves all of this') ?> <i class="fa-solid fa-arrow-left"></i></div>
      <div class="vs-line"></div>
    </div>

    <div class="solution-grid">
      <div class="sol-card reveal reveal-delay-1">
        <div class="sol-check"><i class="fa-solid fa-check"></i></div>
        <div class="sol-title"><?= $t('Tout enregistré automatiquement','Everything recorded automatically') ?></div>
        <div class="sol-desc"><?= $t('Chaque vente est horodatée, stockée et consultable en un clic. Retrouvez n\'importe quelle transaction en 5 secondes.','Every sale is timestamped, stored and viewable in one click. Find any transaction in 5 seconds.') ?></div>
      </div>
      <div class="sol-card reveal reveal-delay-2">
        <div class="sol-check"><i class="fa-solid fa-check"></i></div>
        <div class="sol-title"><?= $t('Alertes stock automatiques','Automatic stock alerts') ?></div>
        <div class="sol-desc"><?= $t('Seuil configurable par carburant. Recevez une alerte dès que le niveau descend trop bas — avant la rupture, pas après.','Configurable threshold per fuel. Get an alert as soon as the level drops too low — before the shortage, not after.') ?></div>
      </div>
      <div class="sol-card reveal reveal-delay-3">
        <div class="sol-check"><i class="fa-solid fa-check"></i></div>
        <div class="sol-title"><?= $t('Suivi client en temps réel','Real-time client tracking') ?></div>
        <div class="sol-desc"><?= $t('Historique complet de chaque client, solde à jour, alertes de dette. Récupérez 100% de ce qui vous est dû.','Complete history of each client, up-to-date balance, debt alerts. Recover 100% of what you\'re owed.') ?></div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ FEATURES ═══ -->
<section class="section-features reveal" id="fonctionnalites">
  <div class="features-header">
    <div>
      <p class="s-label"><?= $t('Fonctionnalités','Features') ?></p>
      <h2 class="s-title" style="margin-bottom:0"><?= $t('Tout ce qu\'il faut','Everything you need') ?><br><?= $t('pour votre','for your') ?> <em><?= $t('station','station') ?></em></h2>
    </div>
    <p class="features-header-right"><?= $t('8 modules complets, conçus spécifiquement pour les gérants de station-service. Pas de fonctionnalités inutiles, pas de complexité superflue.','8 complete modules, designed specifically for gas station managers. No useless features, no unnecessary complexity.') ?></p>
  </div>
  <div class="features-grid">
    <div class="feat-card">
      <div class="feat-icon fi-amber"><i class="fa-solid fa-oil-can"></i></div>
      <div class="feat-name"><?= $t('Gestion des carburants','Fuel management') ?></div>
      <div class="feat-desc"><?= $t('SP95, SP98, Gasoil, GPL… Prix achat/vente, code couleur, activation/désactivation en un clic.','SP95, SP98, Diesel, LPG… Buy/sell price, color code, activation/deactivation in one click.') ?></div>
    </div>
    <div class="feat-card">
      <div class="feat-icon fi-orange"><i class="fa-solid fa-gas-pump"></i></div>
      <div class="feat-name"><?= $t('Pompes & statuts','Pumps & status') ?></div>
      <div class="feat-desc"><?= $t('Vue en temps réel de toutes vos pompes. Maintenance, active, inactive — changement instantané.','Real-time view of all your pumps. Maintenance, active, inactive — instant change.') ?></div>
    </div>
    <div class="feat-card">
      <div class="feat-icon fi-green"><i class="fa-solid fa-cash-register"></i></div>
      <div class="feat-name"><?= $t('Ventes & transactions','Sales & transactions') ?></div>
      <div class="feat-desc"><?= $t('Enregistrement rapide des ventes. Volume saisi → montant calculé automatiquement. Zéro erreur possible.','Fast sales recording. Volume entered → amount calculated automatically. Zero errors possible.') ?></div>
    </div>
    <div class="feat-card">
      <div class="feat-icon fi-blue"><i class="fa-solid fa-chart-line"></i></div>
      <div class="feat-name"><?= $t('Tableau de bord & KPIs','Dashboard & KPIs') ?></div>
      <div class="feat-desc"><?= $t('CA du jour, ventes du mois, pompes actives, alertes stock. Tout en un coup d\'œil, mis à jour en continu.','Today\'s revenue, monthly sales, active pumps, stock alerts. Everything at a glance, continuously updated.') ?></div>
    </div>
    <div class="feat-card">
      <div class="feat-icon fi-purple"><i class="fa-solid fa-robot"></i></div>
      <div class="feat-name"><?= $t('Assistant IA Groq','Groq AI Assistant') ?></div>
      <div class="feat-desc"><?= $t('Propulsé par Llama 3.3 70B. Posez vos questions, obtenez des analyses et conseils contextuels 24h/24.','Powered by Llama 3.3 70B. Ask questions, get contextual analyses and advice 24/7.') ?></div>
    </div>
    <div class="feat-card">
      <div class="feat-icon fi-red"><i class="fa-solid fa-file-pdf"></i></div>
      <div class="feat-name"><?= $t('Rapports PDF automatiques','Automatic PDF reports') ?></div>
      <div class="feat-desc"><?= $t('Rapports mensuels complets avec graphiques. Générez et envoyez à votre comptable en 10 secondes.','Complete monthly reports with charts. Generate and send to your accountant in 10 seconds.') ?></div>
    </div>
    <div class="feat-card">
      <div class="feat-icon fi-cyan"><i class="fa-solid fa-users"></i></div>
      <div class="feat-name"><?= $t('Gestion clients','Client management') ?></div>
      <div class="feat-desc"><?= $t('Fiche client complète, crédit, dettes, historique. Alertes automatiques quand un solde dépasse un seuil.','Complete client file, credit, debts, history. Automatic alerts when a balance exceeds a threshold.') ?></div>
    </div>
    <div class="feat-card">
      <div class="feat-icon fi-teal"><i class="fa-solid fa-truck"></i></div>
      <div class="feat-name"><?= $t('Fournisseurs & livraisons','Suppliers & deliveries') ?></div>
      <div class="feat-desc"><?= $t('Gérez vos fournisseurs et enregistrez chaque livraison avec prix unitaire, référence facture et mise à jour du stock.','Manage your suppliers and record each delivery with unit price, invoice reference and stock update.') ?></div>
    </div>
  </div>
</section>

<!-- ═══ DASHBOARD DEMO ═══ -->
<section class="section-demo reveal" id="ia">
  <div class="demo-inner">
    <div class="demo-copy">
      <p class="s-label green"><i class="fa-solid fa-robot"></i> <?= $t('Intelligence Artificielle','Artificial Intelligence') ?></p>
      <h2 class="s-title"><?= $t('Un assistant IA','An AI assistant') ?><br><em><?= $t('toujours disponible','always available') ?></em></h2>
      <p class="s-desc"><?= $t('Propulsé par Groq AI (Llama 3.3 70B), votre assistant connaît votre station par cœur et répond instantanément à toutes vos questions opérationnelles.','Powered by Groq AI (Llama 3.3 70B), your assistant knows your station by heart and instantly answers all your operational questions.') ?></p>
      <div class="demo-points">
        <div class="demo-pt">
          <div class="demo-pt-dot"><i class="fa-solid fa-check"></i></div>
          <div class="demo-pt-txt">
            <strong><?= $t('Analyses contextuelles','Contextual analysis') ?></strong>
            <?= $t('Posez n\'importe quelle question sur vos ventes, stocks, clients — l\'IA connaît votre contexte.','Ask any question about your sales, stock, clients — the AI knows your context.') ?>
          </div>
        </div>
        <div class="demo-pt">
          <div class="demo-pt-dot"><i class="fa-solid fa-check"></i></div>
          <div class="demo-pt-txt">
            <strong><?= $t('Suggestions intelligentes','Smart suggestions') ?></strong>
            <?= $t('L\'assistant anticipe vos besoins et vous propose des actions optimales pour votre gestion quotidienne.','The assistant anticipates your needs and suggests optimal actions for your daily management.') ?>
          </div>
        </div>
        <div class="demo-pt">
          <div class="demo-pt-dot"><i class="fa-solid fa-check"></i></div>
          <div class="demo-pt-txt">
            <strong><?= $t('Multilingue FR/EN','Multilingual FR/EN') ?></strong>
            <?= $t('Parlez à votre assistant en français ou en anglais. Il s\'adapte automatiquement à votre langue.','Talk to your assistant in French or English. It automatically adapts to your language.') ?>
          </div>
        </div>
        <div class="demo-pt">
          <div class="demo-pt-dot"><i class="fa-solid fa-check"></i></div>
          <div class="demo-pt-txt">
            <strong><?= $t('Disponible sur toutes les pages','Available on all pages') ?></strong>
            <?= $t('Le chatbot est accessible depuis n\'importe quel écran — tableau de bord, ventes, stocks, partout.','The chatbot is accessible from any screen — dashboard, sales, stock, everywhere.') ?>
          </div>
        </div>
      </div>
    </div>

    <div class="mockup">
      <div class="mockup-bar">
        <div class="mk-dot"></div><div class="mk-dot"></div><div class="mk-dot"></div>
        <div class="mockup-url"><i class="fa-solid fa-lock"></i> fuelmind.app/dashboard</div>
      </div>
      <div class="mockup-body">
        <div class="mk-header">
          <div class="mk-title"><?= $t('Tableau de bord — Aujourd\'hui','Dashboard — Today') ?></div>
          <div class="mk-badge"><i class="fa-solid fa-robot"></i> Groq AI</div>
        </div>
        <div class="mk-kpis">
          <div class="mk-kpi">
            <div class="mk-kpi-v">2 450</div>
            <div class="mk-kpi-l">CA (Ar)</div>
            <div class="mk-kpi-d up"><i class="fa-solid fa-arrow-up" style="font-size:.5rem"></i> +12%</div>
          </div>
          <div class="mk-kpi">
            <div class="mk-kpi-v">38</div>
            <div class="mk-kpi-l"><?= $t('Ventes','Sales') ?></div>
            <div class="mk-kpi-d up"><i class="fa-solid fa-arrow-up" style="font-size:.5rem"></i> +5</div>
          </div>
          <div class="mk-kpi">
            <div class="mk-kpi-v">7/10</div>
            <div class="mk-kpi-l"><?= $t('Pompes','Pumps') ?></div>
            <div class="mk-kpi-d ok"><i class="fa-solid fa-circle" style="font-size:.45rem"></i> OK</div>
          </div>
          <div class="mk-kpi">
            <div class="mk-kpi-v">2</div>
            <div class="mk-kpi-l">Alertes</div>
            <div class="mk-kpi-d dn"><i class="fa-solid fa-triangle-exclamation" style="font-size:.5rem"></i> <?= $t('Stock bas','Low stock') ?></div>
          </div>
        </div>
        <div class="mk-section-label"><?= $t('Niveaux carburant','Fuel levels') ?></div>
        <div class="mk-bars">
          <div class="mk-bar-row">
            <div class="mk-bar-dot" style="background:#3b82f6"></div>
            <span class="mk-bar-name">SP95</span>
            <div class="mk-bar-track"><div class="mk-bar-fill" style="width:75%;background:linear-gradient(90deg,#3b82f6,#60a5fa)"></div></div>
            <span class="mk-bar-val">1 500 L</span>
          </div>
          <div class="mk-bar-row">
            <div class="mk-bar-dot" style="background:#10b981"></div>
            <span class="mk-bar-name">SP98</span>
            <div class="mk-bar-track"><div class="mk-bar-fill" style="width:60%;background:linear-gradient(90deg,#10b981,#34d399)"></div></div>
            <span class="mk-bar-val">1 200 L</span>
          </div>
          <div class="mk-bar-row">
            <div class="mk-bar-dot" style="background:#f97316"></div>
            <span class="mk-bar-name">Gasoil</span>
            <div class="mk-bar-track"><div class="mk-bar-fill" style="width:90%;background:linear-gradient(90deg,#f97316,#fb923c)"></div></div>
            <span class="mk-bar-val">1 800 L</span>
          </div>
          <div class="mk-bar-row">
            <div class="mk-bar-dot" style="background:#8b5cf6"></div>
            <span class="mk-bar-name">GPL</span>
            <div class="mk-bar-track"><div class="mk-bar-fill" style="width:22%;background:linear-gradient(90deg,#8b5cf6,#a78bfa)"></div></div>
            <span class="mk-bar-val" style="color:#ef4444">440 L ⚠</span>
          </div>
        </div>
        <div class="mk-ai-msg">
          <div class="mk-ai-icon"><i class="fa-solid fa-robot"></i></div>
          <div class="mk-ai-txt">
            <strong>FuelMind AI</strong>
            <?= $t('⚠ Alerte : GPL en dessous du seuil minimum (500 L). Je vous recommande de commander auprès de votre fournisseur dans les 24h.','⚠ Alert: LPG below minimum threshold (500 L). I recommend ordering from your supplier within 24h.') ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ HOW IT WORKS ═══ -->
<section class="section-how reveal" id="comment">
  <div class="how-inner">
    <p class="s-label" style="text-align:center"><?= $t('Démarrage rapide','Quick start') ?></p>
    <h2 class="s-title" style="text-align:center;max-width:100%;margin-bottom:8px"><?= $t('Opérationnel en','Operational in') ?> <em>3 <?= $t('étapes','steps') ?></em></h2>
    <p class="s-desc" style="text-align:center;max-width:500px;margin:0 auto 0"><?= $t('Pas de formation, pas d\'installation complexe. Votre station est configurée en quelques minutes.','No training, no complex installation. Your station is set up in minutes.') ?></p>
    <div class="how-steps">
      <div class="how-step">
        <div class="how-num"><div class="how-num-inner">01</div></div>
        <div class="how-step-icon"><i class="fa-brands fa-whatsapp" style="font-size:1.5rem;color:#25d366"></i></div>
        <div class="how-step-title"><?= $t('Contactez-nous via WhatsApp','Contact us via WhatsApp') ?></div>
        <div class="how-step-desc"><?= $t('Discutez avec nous sur WhatsApp pour définir vos besoins. L\'admin principal reçoit son compte configuré par notre équipe.','Chat with us on WhatsApp to define your needs. The main admin receives their account configured by our team.') ?></div>
        <div class="how-step-time"><i class="fa-regular fa-clock"></i> ~24h</div>
      </div>
      <div class="how-step">
        <div class="how-num"><div class="how-num-inner">02</div></div>
        <div class="how-step-icon">⚙️</div>
        <div class="how-step-title"><?= $t('L\'admin configure votre station','The admin configures your station') ?></div>
        <div class="how-step-desc"><?= $t('L\'administrateur paramètre vos carburants, pompes, fournisseurs et crée les comptes de votre équipe. Simple et rapide.','The admin sets up your fuels, pumps, suppliers and creates your team accounts. Simple and fast.') ?></div>
        <div class="how-step-time"><i class="fa-regular fa-clock"></i> ~5 min</div>
      </div>
      <div class="how-step">
        <div class="how-num"><div class="how-num-inner">03</div></div>
        <div class="how-step-icon">🚀</div>
        <div class="how-step-title"><?= $t('Gérez en temps réel','Manage in real time') ?></div>
        <div class="how-step-desc"><?= $t('Tableau de bord en direct, ventes enregistrées en secondes, rapports PDF en un clic. Votre station dans la poche.','Live dashboard, sales recorded in seconds, PDF reports in one click. Your station in your pocket.') ?></div>
        <div class="how-step-time"><i class="fa-solid fa-infinity"></i> <?= $t('Pour toujours','Forever') ?></div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ COMPARISON TABLE ═══ -->
<section class="section-compare reveal">
  <div class="compare-inner">
    <div class="cmp-header">
      <p class="s-label"><?= $t('Comparaison','Comparison') ?></p>
      <h2 class="s-title" style="max-width:100%;text-align:center"><?= $t('Gestion traditionnelle','Traditional management') ?> <em><?= $t('vs','vs') ?></em> <?= $t('FuelMind AI','FuelMind AI') ?></h2>
    </div>
    <table class="cmp-table">
      <thead>
        <tr>
          <th><?= $t('Critère','Criteria') ?></th>
          <th><i class="fa-solid fa-file-lines"></i> <?= $t('Cahiers & Excel','Notebooks & Excel') ?></th>
          <th><i class="fa-solid fa-robot"></i> FuelMind AI</th>
        </tr>
      </thead>
      <tbody>
        <tr><td><?= $t('Suivi des ventes en temps réel','Real-time sales tracking') ?></td><td class="cmp-no"><i class="fa-solid fa-xmark"></i> <?= $t('Manuel, différé','Manual, delayed') ?></td><td class="cmp-yes"><i class="fa-solid fa-check"></i> <?= $t('Instantané','Instant') ?></td></tr>
        <tr><td><?= $t('Alertes rupture de stock','Stock shortage alerts') ?></td><td class="cmp-no"><i class="fa-solid fa-xmark"></i> <?= $t('Inexistant','Non-existent') ?></td><td class="cmp-yes"><i class="fa-solid fa-check"></i> <?= $t('Automatique','Automatic') ?></td></tr>
        <tr><td><?= $t('Rapports mensuels','Monthly reports') ?></td><td class="cmp-no"><i class="fa-solid fa-xmark"></i> <?= $t('Heures de travail','Hours of work') ?></td><td class="cmp-yes"><i class="fa-solid fa-check"></i> <?= $t('1 clic, PDF prêt','1 click, PDF ready') ?></td></tr>
        <tr><td><?= $t('Suivi clients & dettes','Client & debt tracking') ?></td><td class="cmp-no"><i class="fa-solid fa-xmark"></i> <?= $t('Cahier perdu souvent','Often lost notebook') ?></td><td class="cmp-yes"><i class="fa-solid fa-check"></i> <?= $t('Historique complet','Complete history') ?></td></tr>
        <tr><td><?= $t('Assistant disponible 24h/24','24/7 assistant') ?></td><td class="cmp-no"><i class="fa-solid fa-xmark"></i> <?= $t('Non disponible','Not available') ?></td><td class="cmp-yes"><i class="fa-solid fa-check"></i> <?= $t('IA Groq intégrée','Groq AI built-in') ?></td></tr>
        <tr><td><?= $t('Gestion multi-utilisateurs','Multi-user management') ?></td><td class="cmp-no"><i class="fa-solid fa-xmark"></i> <?= $t('Impossible','Impossible') ?></td><td class="cmp-yes"><i class="fa-solid fa-check"></i> <?= $t('Rôles & permissions','Roles & permissions') ?></td></tr>
        <tr><td><?= $t('Coût mensuel','Monthly cost') ?></td><td style="color:var(--amber);text-align:center"><i class="fa-solid fa-triangle-exclamation"></i> <?= $t('Coût en temps','Time cost') ?></td><td class="cmp-yes" style="font-weight:700"><i class="fa-solid fa-check"></i> <?= $t('Abonnement mensuel','Monthly subscription') ?><br><span style="font-size:.72rem;color:var(--txt3)"><?= $t('1 mois offert','1 month free trial') ?></span></td></tr>
      </tbody>
    </table>
  </div>
</section>

<!-- ═══ TESTIMONIALS ═══ -->
<section class="section-testi reveal" id="temoignages">
  <div class="testi-inner">
    <p class="s-label"><?= $t('Témoignages','Testimonials') ?></p>
    <h2 class="s-title"><?= $t('Ils ont','They have') ?> <em><?= $t('transformé','transformed') ?></em><br><?= $t('leur station','their station') ?></h2>
    <div class="testi-grid">
      <div class="testi-card">
        <div class="testi-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
        <div class="testi-metric"><span class="testi-metric-val">-3h</span><span class="testi-metric-lbl">/<?= $t('semaine','week') ?></span></div>
        <div class="testi-text">«&nbsp;<?= $t('Avant, je passais 3 heures par semaine à remplir mes cahiers. Avec FuelMind AI, tout est automatique. Je ne peux plus m\'en passer.','Before, I spent 3 hours a week filling notebooks. With FuelMind AI, everything is automatic. I can\'t do without it anymore.') ?>&nbsp;»</div>
        <div class="testi-author">
          <div class="testi-av" style="background:linear-gradient(135deg,#3b82f6,#2563eb)">RA</div>
          <div><div class="testi-name">Rakoto Andry</div><div class="testi-role"><?= $t('Gérant de station, Antananarivo','Station manager, Antananarivo') ?></div></div>
        </div>
      </div>
      <div class="testi-card">
        <div class="testi-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
        <div class="testi-metric"><span class="testi-metric-val">+18%</span><span class="testi-metric-lbl"><?= $t('recouvrement clients','client recovery') ?></span></div>
        <div class="testi-text">«&nbsp;<?= $t('J\'avais des clients à crédit que j\'avais complètement perdus de vue. Le suivi automatique m\'a permis de récupérer toutes les dettes en attente.','I had credit clients I had completely lost track of. Automatic tracking allowed me to recover all outstanding debts.') ?>&nbsp;»</div>
        <div class="testi-author">
          <div class="testi-av" style="background:linear-gradient(135deg,#10b981,#059669)">RN</div>
          <div><div class="testi-name">Rasoa Nivo</div><div class="testi-role"><?= $t('Gérante, Toamasina','Manager, Toamasina') ?></div></div>
        </div>
      </div>
      <div class="testi-card">
        <div class="testi-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
        <div class="testi-metric"><span class="testi-metric-val">0</span><span class="testi-metric-lbl"><?= $t('rupture de stock','stock shortage') ?></span></div>
        <div class="testi-text">«&nbsp;<?= $t('Les alertes de stock m\'ont sauvé la mise plusieurs fois. Plus jamais de rupture surprise. Mon comptable adore les rapports PDF générés automatiquement.','Stock alerts have saved me several times. No more surprise shortages. My accountant loves the automatically generated PDF reports.') ?>&nbsp;»</div>
        <div class="testi-author">
          <div class="testi-av" style="background:linear-gradient(135deg,#f97316,#ea580c)">JM</div>
          <div><div class="testi-name">Jean-Pierre M.</div><div class="testi-role"><?= $t('Propriétaire, Fianarantsoa','Owner, Fianarantsoa') ?></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ PRICING ═══ -->
<section class="section-pricing reveal" id="tarifs">
  <div class="pricing-inner">
    <div class="pricing-header">
      <p class="s-label"><?= $t('Tarifs','Pricing') ?></p>
      <h2 class="s-title" style="max-width:100%;text-align:center"><?= $t('Simple,','Simple,') ?> <em><?= $t('transparent','transparent') ?></em><br><?= $t('et sans engagement','and no commitment') ?></h2>
      <p style="font-size:.95rem;color:var(--txt2);max-width:480px;margin:0 auto;line-height:1.7"><?= $t('Choisissez le plan adapté à votre station. 1 mois d\'essai gratuit offert sur tous les abonnements, sans carte bancaire.','Choose the plan that fits your station. 1 month free trial on all subscriptions, no credit card.') ?></p>
    </div>
    <div class="pricing-grid">
      <div class="price-card">
        <div class="price-badge"><i class="fa-solid fa-gift"></i> <?= $t('1 mois offert','1 month free') ?></div>
        <div class="price-name"><?= $t('Caissier','Cashier') ?></div>
        <div class="price-amount">25 000<sup> <?= $t('Ar','Ar') ?>/mois</sup></div>
        <div class="price-period"><?= $t('par poste de travail','per workstation') ?></div>
        <div class="price-feats">
          <div class="price-feat"><i class="fa-solid fa-check"></i><?= $t('Enregistrement des ventes','Sales recording') ?></div>
          <div class="price-feat"><i class="fa-solid fa-check"></i><?= $t('Vue pompes en temps réel','Real-time pump view') ?></div>
          <div class="price-feat"><i class="fa-solid fa-check"></i><?= $t('Assistant IA basique','Basic AI assistant') ?></div>
        </div>
        <a class="btn-price btn-price-ghost" href="https://wa.me/261387163486" target="_blank"><i class="fa-brands fa-whatsapp"></i> <?= $t('Démarrer l\'essai','Start trial') ?></a>
        <div class="price-note"><?= $t('Aucune carte requise','No card required') ?></div>
      </div>

      <div class="price-card featured">
        <div class="price-badge"><i class="fa-solid fa-star"></i> <?= $t('Recommandé','Recommended') ?> · <i class="fa-solid fa-gift"></i> <?= $t('1 mois offert','1 month free') ?></div>
        <div class="price-name"><?= $t('Gérant','Manager') ?></div>
        <div class="price-amount">50 000<sup> <?= $t('Ar','Ar') ?>/mois</sup></div>
        <div class="price-period"><?= $t('Tous les modules inclus','All modules included') ?></div>
        <div class="price-feats">
          <div class="price-feat"><i class="fa-solid fa-check"></i><?= $t('Tous les modules (8)','All modules (8)') ?></div>
          <div class="price-feat"><i class="fa-solid fa-check"></i><?= $t('Rapports PDF illimités','Unlimited PDF reports') ?></div>
          <div class="price-feat"><i class="fa-solid fa-check"></i><?= $t('Assistant IA Groq complet','Full Groq AI assistant') ?></div>
          <div class="price-feat"><i class="fa-solid fa-check"></i><?= $t('Gestion multi-utilisateurs','Multi-user management') ?></div>
          <div class="price-feat"><i class="fa-solid fa-check"></i><?= $t('Alertes stock automatiques','Automatic stock alerts') ?></div>
          <div class="price-feat"><i class="fa-solid fa-check"></i><?= $t('FR + EN bilingue','FR + EN bilingual') ?></div>
        </div>
        <a class="btn-price btn-price-primary" href="https://wa.me/261387163486" target="_blank"><i class="fa-brands fa-whatsapp"></i> <?= $t('Démarrer l\'essai','Start trial') ?></a>
        <div class="price-note"><?= $t('1 mois offert · Arrêt à tout moment','1 month free · Cancel anytime') ?></div>
      </div>

      <div class="price-card">
        <div class="price-badge"><i class="fa-solid fa-gift"></i> <?= $t('1 mois offert','1 month free') ?></div>
        <div class="price-name"><?= $t('Entreprise','Enterprise') ?></div>
        <div class="price-amount" style="font-size:2rem;letter-spacing:-.02em"><?= $t('Sur mesure','Custom') ?></div>
        <div class="price-period"><?= $t('pour les grands réseaux','for large networks') ?></div>
        <div class="price-feats">
          <div class="price-feat"><i class="fa-solid fa-check"></i><?= $t('Multi-stations','Multi-stations') ?></div>
          <div class="price-feat"><i class="fa-solid fa-check"></i><?= $t('Personnalisation avancée','Advanced customization') ?></div>
          <div class="price-feat"><i class="fa-solid fa-check"></i><?= $t('Support prioritaire','Priority support') ?></div>
        </div>
        <a class="btn-price btn-price-ghost" href="https://wa.me/261387163486" target="_blank"><i class="fa-brands fa-whatsapp"></i> <?= $t('Nous contacter','Contact us') ?></a>
        <div class="price-note"><?= $t('Réponse sous 24h','Response within 24h') ?></div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ FAQ ═══ -->
<section class="section-faq reveal" id="faq">
  <div class="faq-inner">
    <div class="faq-header">
      <p class="s-label">FAQ</p>
      <h2 class="s-title" style="max-width:100%;text-align:center"><?= $t('Questions','Questions') ?> <em><?= $t('fréquentes','frequently asked') ?></em></h2>
    </div>
    <div class="faq-list">
      <?php
      $faqs = [
        [$t('FuelMind AI est-il vraiment gratuit ?','Is FuelMind AI really free?'),
         $t('Oui, à 100%. Pas de version premium cachée, pas d\'abonnement, pas de carte bancaire requise. L\'application est open source et vous pouvez l\'utiliser sans aucune limite.','Yes, 100%. No hidden premium version, no subscription, no credit card required. The application is open source and you can use it without any limits.')],
        [$t('Mes données sont-elles sécurisées ?','Is my data secure?'),
         $t('Absolument. Toutes les données sont stockées dans votre propre base MySQL. Les mots de passe sont hachés avec bcrypt (coût 12), les sessions sont sécurisées et chaque formulaire est protégé contre les attaques CSRF.','Absolutely. All data is stored in your own MySQL database. Passwords are hashed with bcrypt (cost 12), sessions are secured and every form is protected against CSRF attacks.')],
        [$t('Puis-je avoir plusieurs utilisateurs ?','Can I have multiple users?'),
         $t('Oui. FuelMind AI supporte plusieurs rôles : gérant (accès complet), caissier (ventes uniquement), employé (accès limité). Idéal si vous avez une équipe.','Yes. FuelMind AI supports multiple roles: manager (full access), cashier (sales only), employee (limited access). Ideal if you have a team.')],
        [$t('Comment fonctionne l\'assistant IA ?','How does the AI assistant work?'),
         $t('L\'assistant est propulsé par l\'API Groq (modèle Llama 3.3 70B). Il a accès au contexte de votre station et répond à vos questions en temps réel. Vous avez juste besoin d\'une clé API Groq gratuite.','The assistant is powered by the Groq API (Llama 3.3 70B model). It has access to your station\'s context and responds to your questions in real time. You just need a free Groq API key.')],
        [$t('Est-ce difficile à installer ?','Is it difficult to install?'),
         $t('FuelMind AI nécessite PHP 8+ et MySQL. Sur un hébergeur classique (cPanel, etc.), c\'est une affaire de minutes. Un fichier .env à configurer avec votre base de données et votre clé Groq, et vous êtes prêt.','FuelMind AI requires PHP 8+ and MySQL. On a standard host (cPanel, etc.), it\'s a matter of minutes. A .env file to configure with your database and Groq key, and you\'re ready.')],
        [$t('Les rapports PDF sont-ils personnalisables ?','Are PDF reports customizable?'),
         $t('Les rapports incluent votre logo, les statistiques mensuelles, les graphiques de ventes par carburant et le récapitulatif des opérations. Ils sont générés avec TCPDF et sont immédiatement imprimables ou partageables.','Reports include your logo, monthly statistics, sales charts by fuel and operations summary. They are generated with TCPDF and are immediately printable or shareable.')],
      ];
      foreach($faqs as $i=>[$q,$a]): ?>
      <div class="faq-item" data-faq="<?= $i ?>">
        <div class="faq-q">
          <div class="faq-q-txt"><?= $q ?></div>
          <div class="faq-icon"><i class="fa-solid fa-plus"></i></div>
        </div>
        <div class="faq-a"><div class="faq-a-inner"><?= $a ?></div></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══ FINAL CTA ═══ -->
<section class="section-cta reveal">
  <div class="cta-bg"></div>
  <div class="cta-inner">
    <div class="cta-label"><i class="fa-solid fa-rocket"></i> <?= $t('Prêt à démarrer ?','Ready to start?') ?></div>
    <h2 class="cta-title"><?= $t('Votre station mérite','Your station deserves') ?><br><?= $t('mieux qu\'un','better than a') ?> <em><?= $t('cahier','notebook') ?></em></h2>
    <p class="cta-sub"><?= $t('Rejoignez FuelMind AI aujourd\'hui. Sans engagement, prêt en 2 minutes. Commencez à gérer votre station comme un professionnel dès maintenant.','Join FuelMind AI today. No commitment, ready in 2 minutes. Start managing your station like a professional right now.') ?></p>
    <div class="cta-actions">
      <?php if($connecte): ?>
        <a class="btn-primary" href="index.php?page=dashboard" style="font-size:1rem;padding:16px 32px">
          <i class="fa-solid fa-gauge-high"></i>
          <?= $t('Accéder au tableau de bord','Go to dashboard') ?>
        </a>
      <?php else: ?>
        <a class="btn-primary" href="https://wa.me/261387163486" target="_blank" style="font-size:1rem;padding:16px 32px">
          <i class="fa-brands fa-whatsapp"></i>
          <?= $t('Démarrer mon essai gratuit','Start my free trial') ?>
        </a>
        <a class="btn-secondary" href="#fonctionnalites" style="font-size:1rem;padding:16px 32px">
          <i class="fa-solid fa-play" style="font-size:.7rem"></i>
          <?= $t('Voir les fonctionnalités','See features') ?>
        </a>
      <?php endif; ?>
    </div>
    <div class="cta-reassure">
      <span><i class="fa-solid fa-check-circle"></i> <?= $t('1 mois gratuit','1 month free') ?></span>
      <span><i class="fa-solid fa-check-circle"></i> <?= $t('Sans carte bancaire','No credit card') ?></span>
      <span><i class="fa-solid fa-check-circle"></i> <?= $t('Données sécurisées','Secure data') ?></span>
      <span><i class="fa-solid fa-check-circle"></i> <?= $t('Support WhatsApp','WhatsApp support') ?></span>
    </div>
  </div>
</section>

<!-- ═══ FOOTER ═══ -->
<footer class="footer">
  <div class="footer-inner">
    <div>
      <div class="footer-brand-name">Fuel<em>Mind</em> AI</div>
      <p class="footer-brand-desc"><?= $t('Application SaaS de gestion de station-service avec tableau de bord temps réel, assistant IA Groq et rapports PDF automatiques. Gratuit et open source.','SaaS gas station management application with real-time dashboard, Groq AI assistant and automatic PDF reports. Free and open source.') ?></p>
      <a class="footer-wa" href="https://wa.me/261387163486" target="_blank">
        <i class="fa-brands fa-whatsapp"></i> WhatsApp
      </a>
    </div>
    <div>
      <div class="footer-col-title"><?= $t('Application','App') ?></div>
        <a class="footer-lnk" href="https://wa.me/261387163486" target="_blank"><?= $t('Démarrer l\'essai','Start trial') ?></a>
        <a class="footer-lnk" href="#comment"><?= $t('Comment ça marche','How it works') ?></a>
        <a class="footer-lnk" href="#fonctionnalites"><?= $t('Fonctionnalités','Features') ?></a>
        <?php if($connecte): ?><a class="footer-lnk" href="index.php?page=dashboard"><?= $t('Tableau de bord','Dashboard') ?></a><?php endif; ?>
    </div>
    <div>
      <div class="footer-col-title"><?= $t('Informations','Info') ?></div>
      <a class="footer-lnk" href="#tarifs"><?= $t('Tarifs','Pricing') ?></a>
      <a class="footer-lnk" href="#faq">FAQ</a>
      <a class="footer-lnk" href="#temoignages"><?= $t('Témoignages','Testimonials') ?></a>
      <a class="footer-lnk" href="#comment"><?= $t('Comment ça marche','How it works') ?></a>
    </div>
    <div>
      <div class="footer-col-title"><?= $t('Technologies','Tech') ?></div>
      <span class="footer-lnk">PHP 8 + MySQL</span>
      <span class="footer-lnk">Groq AI · Llama 3.3</span>
      <span class="footer-lnk">TCPDF · Chart.js</span>
      <span class="footer-lnk">Font Awesome</span>
    </div>
  </div>
  <div class="footer-bottom">
    <span class="footer-bottom-txt">© <?= date('Y') ?> FuelMind AI · v<?= APP_VERSION ?> · <?= $t('Tous droits réservés','All rights reserved') ?></span>
    <div class="footer-tech-badges">
      <span class="tech-b">PHP 8</span>
      <span class="tech-b">MySQL</span>
      <span class="tech-b">MVC</span>
      <span class="tech-b">Groq AI</span>
      <span class="tech-b">TCPDF</span>
    </div>
  </div>
</footer>

<script>
(function(){
  // ── THEME — default LIGHT like VoltPeak ──
  const html = document.documentElement;
  const btn  = document.getElementById('themeToggle');
  const icon = document.getElementById('themeIcon');
  function setTheme(t){
    html.setAttribute('data-theme',t);
    localStorage.setItem('fuelmind_theme',t);
    if(icon) icon.className = t==='light'?'fa-solid fa-sun':'fa-solid fa-moon';
  }
  setTheme(localStorage.getItem('fuelmind_theme')||'light'); // DEFAULT = LIGHT
  if(btn) btn.addEventListener('click',()=>{
    setTheme(html.getAttribute('data-theme')==='dark'?'light':'dark');
  });

  // ── NAV SCROLL ──
  window.addEventListener('scroll',()=>{
    document.getElementById('nav').classList.toggle('scrolled',window.scrollY>20);
  });

  // ── BURGER ──
  const burger = document.getElementById('navBurger');
  const links  = document.getElementById('navLinks');
  if(burger&&links){
    burger.addEventListener('click',()=>{
      links.classList.toggle('open');
      const ic = burger.querySelector('i');
      if(ic) ic.className = links.classList.contains('open')?'fa-solid fa-xmark':'fa-solid fa-bars';
    });
    document.addEventListener('click',e=>{
      if(!links.contains(e.target)&&!burger.contains(e.target)){
        links.classList.remove('open');
        const ic = burger.querySelector('i');
        if(ic) ic.className='fa-solid fa-bars';
      }
    });
  }

  // ── REVEAL ON SCROLL ──
  const revealObs = new IntersectionObserver(entries=>{
    entries.forEach(e=>{ if(e.isIntersecting) e.target.classList.add('visible'); });
  },{threshold:0.08});
  document.querySelectorAll('.reveal').forEach(el=>revealObs.observe(el));

  // ── COUNTER ANIMATION ──
  const counterObs = new IntersectionObserver(entries=>{
    entries.forEach(e=>{
      if(!e.isIntersecting) return;
      const el = e.target;
      const target = parseInt(el.dataset.target);
      const duration = 1800;
      const start = performance.now();
      function step(now){
        const p = Math.min((now-start)/duration,1);
        const ease = 1-Math.pow(1-p,4);
        el.textContent = Math.floor(ease*target);
        if(p<1) requestAnimationFrame(step);
        else el.textContent = target;
      }
      requestAnimationFrame(step);
      counterObs.unobserve(el);
    });
  },{threshold:.5});
  document.querySelectorAll('.counter').forEach(el=>counterObs.observe(el));

  // ── FAQ ACCORDION ──
  document.querySelectorAll('.faq-item').forEach(item=>{
    item.querySelector('.faq-q').addEventListener('click',()=>{
      const wasOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item').forEach(i=>i.classList.remove('open'));
      if(!wasOpen) item.classList.add('open');
    });
  });
})();
</script>

<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/chatbot_widget.css">
<?php require_once APP_ROOT . '/views/layout/chatbot_visitor.php'; ?>
<script src="<?= APP_URL ?>/assets/js/chatbot_visitor.js"></script>

</body>
</html>
