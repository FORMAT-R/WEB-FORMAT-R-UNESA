{{--
========================================================================
[DINAMIS] Daftar materi diambil dari database (admin: Materi Soskam).
FORMAT-R UNESA · Halaman Panduan Ke-UNESA-an & Soskam 2027
------------------------------------------------------------------------
CATATAN UNTUK ADMIN LARAVEL:
1. Letakkan file ini di: resources/views/soskam-guide.blade.php
2. Pastikan @extends('layouts.app') sesuai nama layout utama project
   (cek di resources/views/event/show.blade.php atau layouts/).
3. Seluruh CSS sudah di-scope ke .soskam-page dan mendukung body.dark.
========================================================================
--}}
@extends('layouts.app')

@section('title', 'Panduan Ke-UNESA-an & Soskam 2027 | FORMAT-R UNESA')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Nunito+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

  /* =========================================================
     FORMAT-R UNESA · Panduan Ke-UNESA-an & Soskam 2027
     Selaras visual halaman /event/* formatrunesa.my.id
     Semua selector di-scope ke .soskam-page agar aman 100%
     dengan navbar, footer, dan dark mode layout utama Laravel
     ========================================================= */
  .soskam-page {
    --sk-bg: #EEF3FB;
    --sk-card: #FFFFFF;
    --sk-card-soft: #F6F9FE;
    --sk-navy: #0E2340;
    --sk-navy-soft: #3C5372;
    --sk-blue: #2A5CDB;
    --sk-blue-dark: #1B3E9E;
    --sk-sky: #D9E5FA;
    --sk-sky-line: #A9C2EF;
    --sk-gold: #D4930A;
    --sk-gold-bg: #FEF6E2;
    --sk-gold-line: #F1D38A;
    --sk-green: #16794F;
    --sk-green-bg: #E8F7F0;
    --sk-red: #C43B2F;
    --sk-red-bg: #FDECEB;
    --sk-line: rgba(14, 35, 64, 0.12);
    --sk-shadow: 0 18px 34px -22px rgba(14, 35, 64, 0.28);

    background: var(--sk-bg);
    color: var(--sk-navy);
    font-family: 'Nunito Sans', 'Inter', system-ui, -apple-system, sans-serif;
    line-height: 1.62;
    overflow-x: clip;
  }

  /* Dukungan penuh Dark Mode bawaan formatrunesa.my.id (body.dark) */
  body.dark .soskam-page {
    --sk-bg: #0A182D;
    --sk-card: #10233F;
    --sk-card-soft: #142B4D;
    --sk-navy: #EEF4FF;
    --sk-navy-soft: #AFC2DF;
    --sk-blue: #6094FA;
    --sk-blue-dark: #8CB4FF;
    --sk-sky: #163056;
    --sk-sky-line: rgba(169, 194, 239, 0.28);
    --sk-gold: #FFC730;
    --sk-gold-bg: rgba(255, 199, 48, 0.13);
    --sk-gold-line: rgba(255, 199, 48, 0.34);
    --sk-green: #4ADE9B;
    --sk-green-bg: rgba(22, 121, 79, 0.22);
    --sk-red: #F87171;
    --sk-red-bg: rgba(196, 59, 47, 0.22);
    --sk-line: rgba(234, 241, 252, 0.14);
    --sk-shadow: 0 20px 36px -22px rgba(0, 0, 0, 0.55);
  }

  .soskam-page *, .soskam-page *::before, .soskam-page *::after {
    box-sizing: border-box;
  }

  .soskam-page h1,
  .soskam-page h2,
  .soskam-page h3,
  .soskam-page h4,
  .soskam-page .sk-serif {
    font-family: 'Fraunces', Georgia, serif;
    font-weight: 600;
    color: var(--sk-navy);
    letter-spacing: -0.01em;
    margin: 0;
  }

  .soskam-page p { margin: 0; }
  .soskam-page a { text-decoration: none; color: inherit; }

  .soskam-page .sk-wrap {
    max-width: 1180px;
    margin: 0 auto;
    padding: 0 32px;
  }

  /* ===== SIGNATURE DIVIDER (dari /event/*) ===== */
  .soskam-page .sk-divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    margin: 0 auto 18px;
  }
  .soskam-page .sk-divider .sk-stem {
    width: 64px;
    height: 1px;
    background: var(--sk-line);
  }
  .soskam-page .sk-divider svg {
    width: 24px;
    height: 24px;
    color: var(--sk-blue);
  }

  /* ===== HERO (identik struktur .event-hero) ===== */
  .soskam-page .sk-hero {
    padding: 36px 0 68px;
    background:
      radial-gradient(ellipse 900px 500px at 15% 0%, rgba(42, 92, 219, 0.16), transparent 60%),
      radial-gradient(ellipse 700px 500px at 100% 10%, rgba(27, 62, 158, 0.14), transparent 55%),
      var(--sk-bg);
  }

  .soskam-page .sk-breadcrumb {
    font-size: 13px;
    color: var(--sk-navy-soft);
    margin-bottom: 22px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
  }
  .soskam-page .sk-breadcrumb a {
    color: var(--sk-blue-dark);
    font-weight: 700;
  }
  .soskam-page .sk-breadcrumb a:hover {
    text-decoration: underline;
  }
  .soskam-page .sk-breadcrumb .sk-sep {
    color: var(--sk-sky-line);
  }

  .soskam-page .sk-banner {
    position: relative;
    min-height: 320px;
    border-radius: 26px;
    overflow: hidden;
    margin-bottom: 40px;
    background:
      radial-gradient(circle at 22% 20%, rgba(255, 255, 255, 0.22), transparent 46%),
      radial-gradient(circle at 82% 82%, rgba(13, 28, 58, 0.38), transparent 55%),
      linear-gradient(150deg, #4C7EF0 0%, #1B3E9E 54%, #0E2340 100%);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 24px 28px 26px;
    box-shadow: 0 30px 60px -28px rgba(14, 35, 64, 0.42);
    color: #F4F8FF;
  }
  .soskam-page .sk-banner-watermark {
    position: absolute;
    right: 36px;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0.12;
    pointer-events: none;
  }
  .soskam-page .sk-banner-watermark svg {
    width: 170px;
    height: 170px;
    color: #FFFFFF;
  }
  .soskam-page .sk-banner-top {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
  }
  .soskam-page .sk-brand-chip {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(14, 35, 64, 0.62);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.18);
    padding: 7px 14px 7px 9px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 700;
    color: #EAF1FE;
  }
  .soskam-page .sk-brand-chip img {
    width: 24px;
    height: 24px;
    object-fit: contain;
    display: block;
  }
  .soskam-page .sk-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #0E2340;
    color: #EAF1FE;
    padding: 9px 16px 9px 13px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 700;
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow: 0 12px 22px -10px rgba(6, 15, 28, 0.5);
  }
  .soskam-page .sk-badge-pill svg { width: 15px; height: 15px; color: #FFC730; }

  .soskam-page .sk-banner-cap {
    position: relative;
    z-index: 2;
    max-width: 780px;
    padding-top: 36px;
  }
  .soskam-page .sk-banner-cap .sk-eb {
    font-size: 11.5px;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: #BFD3F7;
    font-weight: 800;
    margin-bottom: 8px;
  }
  .soskam-page .sk-banner-cap .sk-ti {
    font-family: 'Fraunces', Georgia, serif;
    font-weight: 600;
    font-size: clamp(24px, 3.2vw, 34px);
    line-height: 1.16;
    color: #FFFFFF;
    margin-bottom: 10px;
  }
  .soskam-page .sk-banner-cap .sk-sub {
    font-size: 14.5px;
    color: #D9E6FB;
    max-width: 640px;
  }

  /* 2-Column Hero Details */
  .soskam-page .sk-hero-grid {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    gap: 52px;
    align-items: start;
  }
  .soskam-page .sk-hero-copy h1 {
    font-size: clamp(30px, 4vw, 44px);
    line-height: 1.08;
    margin-bottom: 14px;
  }
  .soskam-page .sk-hero-copy h1 em {
    font-style: italic;
    color: var(--sk-blue);
  }
  .soskam-page .sk-credit-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--sk-card);
    border: 1px solid var(--sk-sky-line);
    color: var(--sk-navy);
    padding: 7px 14px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 18px;
    box-shadow: 0 6px 16px -10px rgba(14, 35, 64, 0.25);
  }
  .soskam-page .sk-credit-pill svg {
    width: 15px;
    height: 15px;
    color: var(--sk-blue);
  }
  .soskam-page .sk-credit-pill span.sk-credit-by {
    color: var(--sk-blue-dark);
  }
  .soskam-page .sk-lede {
    color: var(--sk-navy-soft);
    font-size: 15.5px;
    max-width: 520px;
    margin-bottom: 26px;
  }

  /* Buttons */
  .soskam-page .sk-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: center;
  }
  .soskam-page .sk-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 22px;
    border-radius: 999px;
    font-family: 'Nunito Sans', sans-serif;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    border: 1.5px solid transparent;
    transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease;
    line-height: 1.2;
  }
  .soskam-page .sk-btn svg { width: 16px; height: 16px; flex: none; }
  .soskam-page .sk-btn-primary {
    background: var(--sk-blue);
    color: #FFFFFF;
    box-shadow: 0 12px 22px -12px rgba(42, 92, 219, 0.65);
  }
  .soskam-page .sk-btn-primary:hover {
    background: var(--sk-blue-dark);
    transform: translateY(-2px);
  }
  body.dark .soskam-page .sk-btn-primary {
    background: #2A5CDB;
    color: #FFFFFF;
  }
  .soskam-page .sk-btn-ghost {
    background: var(--sk-card);
    color: var(--sk-navy);
    border-color: var(--sk-sky-line);
  }
  .soskam-page .sk-btn-ghost:hover {
    border-color: var(--sk-blue);
    color: var(--sk-blue);
    transform: translateY(-2px);
  }
  .soskam-page .sk-btn-sm {
    padding: 8px 14px;
    font-size: 12.5px;
  }

  /* Info List (identik .info-list /event/*) */
  .soskam-page .sk-info-list {
    display: flex;
    flex-direction: column;
    background: var(--sk-card);
    border: 1px solid var(--sk-line);
    border-radius: 22px;
    padding: 22px 24px;
    box-shadow: var(--sk-shadow);
  }
  .soskam-page .sk-info-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 13px 0;
    border-bottom: 1px solid var(--sk-line);
  }
  .soskam-page .sk-info-item:first-child { padding-top: 0; }
  .soskam-page .sk-info-item:last-child { padding-bottom: 0; border-bottom: none; }
  .soskam-page .sk-info-icon {
    width: 20px;
    height: 20px;
    flex: none;
    margin-top: 2px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--sk-blue-dark);
  }
  .soskam-page .sk-info-text {
    display: flex;
    align-items: baseline;
    gap: 8px;
    flex-wrap: wrap;
    width: 100%;
  }
  .soskam-page .sk-info-text .sk-lbl {
    font-size: 11px;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--sk-navy-soft);
    font-weight: 800;
    min-width: 128px;
  }
  .soskam-page .sk-info-text .sk-val {
    font-weight: 700;
    font-size: 14px;
    color: var(--sk-navy);
    flex: 1;
  }
  .soskam-page .sk-info-text .sk-val.accent { color: var(--sk-blue-dark); }

  /* ===== QUICK JUMP NAV ===== */
  .soskam-page .sk-subnav-wrap {
    position: sticky;
    top: 72px;
    z-index: 30;
    padding: 12px 0;
    background: rgba(238, 243, 251, 0.88);
    backdrop-filter: blur(12px);
    border-top: 1px solid var(--sk-line);
    border-bottom: 1px solid var(--sk-line);
  }
  body.dark .soskam-page .sk-subnav-wrap {
    background: rgba(10, 24, 45, 0.88);
  }
  .soskam-page .sk-subnav {
    display: flex;
    align-items: center;
    gap: 8px;
    overflow-x: auto;
    scrollbar-width: none;
    padding-bottom: 2px;
  }
  .soskam-page .sk-subnav::-webkit-scrollbar { display: none; }
  .soskam-page .sk-subnav a {
    flex: none;
    padding: 7px 14px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    color: var(--sk-navy-soft);
    background: var(--sk-card);
    border: 1px solid var(--sk-line);
    transition: all 0.18s ease;
  }
  .soskam-page .sk-subnav a:hover,
  .soskam-page .sk-subnav a.active {
    background: var(--sk-blue);
    border-color: var(--sk-blue);
    color: #FFFFFF;
  }

  /* ===== SECTION FRAMEWORK ===== */
  .soskam-page .sk-section {
    padding: 72px 0;
    scroll-margin-top: 130px;
  }
  .soskam-page .sk-section-alt {
    background: var(--sk-card-soft);
    border-top: 1px solid var(--sk-line);
    border-bottom: 1px solid var(--sk-line);
  }
  .soskam-page .sk-head {
    text-align: center;
    max-width: 680px;
    margin: 0 auto 44px;
  }
  .soskam-page .sk-eyebrow {
    display: inline-block;
    font-size: 11.5px;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    font-weight: 800;
    color: var(--sk-blue);
    margin-bottom: 8px;
  }
  .soskam-page .sk-head h2 {
    font-size: clamp(26px, 3.4vw, 38px);
    line-height: 1.15;
    margin-bottom: 12px;
  }
  .soskam-page .sk-head p {
    color: var(--sk-navy-soft);
    font-size: 15.5px;
  }

  /* ===== GRIDS & CARDS ===== */
  .soskam-page .sk-grid-3 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }
  .soskam-page .sk-grid-4 {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
  }
  .soskam-page .sk-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
  }
  .soskam-page .sk-card {
    background: var(--sk-card);
    border: 1px solid var(--sk-line);
    border-radius: 22px;
    padding: 26px 24px;
    transition: transform 0.24s ease, box-shadow 0.24s ease;
  }
  .soskam-page .sk-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--sk-shadow);
  }
  .soskam-page .sk-card-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: linear-gradient(150deg, #5B89F2, var(--sk-blue));
    display: flex;
    align-items: center;
    justify-content: center;
    color: #FFFFFF;
    margin-bottom: 16px;
  }
  .soskam-page .sk-card-icon svg { width: 22px; height: 22px; }
  .soskam-page .sk-card h3 {
    font-size: 19px;
    margin-bottom: 8px;
  }
  .soskam-page .sk-card p {
    font-size: 14px;
    color: var(--sk-navy-soft);
  }
  .soskam-page .sk-list {
    list-style: none;
    padding: 0;
    margin: 14px 0 0;
    display: flex;
    flex-direction: column;
    gap: 9px;
  }
  .soskam-page .sk-list li {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    font-size: 13.8px;
    color: var(--sk-navy-soft);
  }
  .soskam-page .sk-list li svg {
    width: 16px;
    height: 16px;
    flex: none;
    margin-top: 3px;
    color: var(--sk-blue);
  }
  .soskam-page .sk-list li strong { color: var(--sk-navy); }

  /* Stat Cards */
  .soskam-page .sk-stat-card {
    background: var(--sk-card);
    border: 1px solid var(--sk-line);
    border-radius: 22px;
    padding: 26px 22px;
  }
  .soskam-page .sk-stat-num {
    font-family: 'Fraunces', Georgia, serif;
    font-weight: 700;
    font-size: 38px;
    color: var(--sk-blue-dark);
    line-height: 1;
    margin-bottom: 10px;
  }
  .soskam-page .sk-stat-lbl {
    font-weight: 800;
    font-size: 14.5px;
    color: var(--sk-navy);
    margin-bottom: 6px;
  }
  .soskam-page .sk-stat-desc {
    font-size: 13px;
    color: var(--sk-navy-soft);
  }

  /* Timeline */
  .soskam-page .sk-timeline {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 28px;
  }
  .soskam-page .sk-time-card {
    background: var(--sk-card);
    border: 1px solid var(--sk-line);
    border-radius: 18px;
    padding: 20px;
  }
  .soskam-page .sk-year {
    display: inline-block;
    font-family: 'Fraunces', Georgia, serif;
    font-weight: 700;
    font-size: 15px;
    color: #FFFFFF;
    background: var(--sk-blue-dark);
    padding: 4px 12px;
    border-radius: 999px;
    margin-bottom: 10px;
  }
  .soskam-page .sk-time-card h4 {
    font-size: 16.5px;
    margin-bottom: 6px;
  }
  .soskam-page .sk-time-card p {
    font-size: 13.5px;
    color: var(--sk-navy-soft);
  }

  /* Filter Pills & Tabs */
  .soskam-page .sk-tabs {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    margin-bottom: 28px;
  }
  .soskam-page .sk-tab-btn {
    padding: 9px 18px;
    border-radius: 999px;
    border: 1.5px solid var(--sk-sky-line);
    background: var(--sk-card);
    color: var(--sk-navy-soft);
    font-family: 'Nunito Sans', sans-serif;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.18s ease;
  }
  .soskam-page .sk-tab-btn:hover {
    border-color: var(--sk-blue);
    color: var(--sk-blue);
  }
  .soskam-page .sk-tab-btn.active {
    background: var(--sk-navy);
    border-color: var(--sk-navy);
    color: #FFFFFF;
  }
  body.dark .soskam-page .sk-tab-btn.active {
    background: #2A5CDB;
    border-color: #2A5CDB;
    color: #FFFFFF;
  }
  .soskam-page .sk-tab-panel { display: none; }
  .soskam-page .sk-tab-panel.active { display: block; }

  /* Faculty Cards */
  .soskam-page .sk-fac-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 34px;
  }
  .soskam-page .sk-fac-card {
    background: var(--sk-card);
    border: 1px solid var(--sk-line);
    border-radius: 16px;
    padding: 16px 18px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 10px;
    transition: opacity 0.2s ease, transform 0.2s ease, border-color 0.2s ease;
  }
  .soskam-page .sk-fac-card.is-new {
    border-color: var(--sk-gold-line);
    background: linear-gradient(180deg, var(--sk-gold-bg) 0%, var(--sk-card) 48%);
  }
  .soskam-page .sk-fac-card.is-hidden {
    display: none;
  }
  .soskam-page .sk-fac-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }
  .soskam-page .sk-fac-abbr {
    font-family: 'Fraunces', Georgia, serif;
    font-weight: 700;
    font-size: 16px;
    color: var(--sk-blue-dark);
  }
  .soskam-page .sk-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    padding: 3px 9px;
    border-radius: 999px;
    background: var(--sk-sky);
    color: var(--sk-blue-dark);
  }
  .soskam-page .sk-tag.gold {
    background: var(--sk-gold-bg);
    color: var(--sk-gold);
    border: 1px solid var(--sk-gold-line);
  }
  .soskam-page .sk-fac-name {
    font-weight: 700;
    font-size: 14px;
    color: var(--sk-navy);
    line-height: 1.35;
  }
  .soskam-page .sk-fac-loc {
    font-size: 12px;
    color: var(--sk-navy-soft);
    display: flex;
    align-items: center;
    gap: 5px;
  }
  .soskam-page .sk-fac-loc svg { width: 13px; height: 13px; color: var(--sk-blue); }

  /* Campus Cards */
  .soskam-page .sk-campus-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
  }
  .soskam-page .sk-campus-card {
    background: var(--sk-card);
    border: 1px solid var(--sk-line);
    border-radius: 20px;
    padding: 22px;
  }
  .soskam-page .sk-campus-card.is-hidden { display: none; }
  .soskam-page .sk-campus-card.highlight {
    border-color: var(--sk-blue);
    box-shadow: 0 14px 26px -18px rgba(42, 92, 219, 0.35);
  }
  .soskam-page .sk-campus-card .sk-addr {
    font-size: 12.5px;
    color: var(--sk-blue-dark);
    font-weight: 700;
    margin: 6px 0 10px;
    display: flex;
    align-items: flex-start;
    gap: 6px;
  }
  .soskam-page .sk-campus-card .sk-addr svg { width: 14px; height: 14px; flex: none; margin-top: 3px; }

  /* Bar Chart (identik .bar-row di /event/*) */
  .soskam-page .sk-chart-box {
    background: var(--sk-card);
    border: 1px solid var(--sk-line);
    border-radius: 24px;
    padding: 30px 28px;
    max-width: 880px;
    margin: 0 auto;
  }
  .soskam-page .sk-bar-row {
    display: grid;
    grid-template-columns: 220px 1fr 78px;
    align-items: center;
    gap: 14px;
    margin-bottom: 14px;
    font-size: 14px;
  }
  .soskam-page .sk-bar-row:last-child { margin-bottom: 0; }
  .soskam-page .sk-bar-label {
    font-weight: 700;
    color: var(--sk-navy);
  }
  .soskam-page .sk-bar-track {
    height: 11px;
    background: var(--sk-sky);
    border-radius: 999px;
    overflow: hidden;
  }
  .soskam-page .sk-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--sk-blue), var(--sk-blue-dark));
    border-radius: 999px;
  }
  .soskam-page .sk-bar-val {
    text-align: right;
    font-family: 'Fraunces', Georgia, serif;
    font-weight: 700;
    color: var(--sk-blue-dark);
  }

  /* Callout & Highlight Banner */
  .soskam-page .sk-callout {
    background: var(--sk-sky);
    border: 1px solid var(--sk-sky-line);
    border-radius: 22px;
    padding: 24px 26px;
    margin-top: 24px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
  }
  .soskam-page .sk-callout.gold {
    background: var(--sk-gold-bg);
    border-color: var(--sk-gold-line);
  }
  .soskam-page .sk-callout h4 {
    font-size: 17px;
    margin-bottom: 6px;
  }
  .soskam-page .sk-callout p {
    font-size: 14px;
    color: var(--sk-navy-soft);
    max-width: 720px;
  }

  /* Mindset Comparison Table */
  .soskam-page .sk-table-wrap {
    background: var(--sk-card);
    border: 1px solid var(--sk-line);
    border-radius: 22px;
    overflow: hidden;
    margin-bottom: 24px;
  }
  .soskam-page .sk-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
  }
  .soskam-page .sk-table th {
    text-align: left;
    padding: 14px 20px;
    background: var(--sk-sky);
    color: var(--sk-navy);
    font-size: 12px;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-weight: 800;
  }
  .soskam-page .sk-table td {
    padding: 15px 20px;
    border-top: 1px solid var(--sk-line);
    color: var(--sk-navy-soft);
    vertical-align: top;
  }
  .soskam-page .sk-table td:first-child {
    font-weight: 800;
    color: var(--sk-navy);
    width: 22%;
  }
  .soskam-page .sk-table td:last-child {
    color: var(--sk-navy);
    font-weight: 600;
  }

  /* Do's & Don'ts */
  .soskam-page .sk-do-card {
    background: var(--sk-card);
    border: 1px solid var(--sk-line);
    border-top: 4px solid var(--sk-green);
    border-radius: 22px;
    padding: 26px 24px;
  }
  .soskam-page .sk-dont-card {
    background: var(--sk-card);
    border: 1px solid var(--sk-line);
    border-top: 4px solid var(--sk-red);
    border-radius: 22px;
    padding: 26px 24px;
  }
  .soskam-page .sk-pill-head {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 11.5px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 5px 12px;
    border-radius: 999px;
    margin-bottom: 12px;
  }
  .soskam-page .sk-pill-head.ok { background: var(--sk-green-bg); color: var(--sk-green); }
  .soskam-page .sk-pill-head.no { background: var(--sk-red-bg); color: var(--sk-red); }
  .soskam-page .sk-do-card .sk-list li svg { color: var(--sk-green); }
  .soskam-page .sk-dont-card .sk-list li svg { color: var(--sk-red); }

  /* FAQ Accordion */
  .soskam-page .sk-faq-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
    max-width: 880px;
    margin: 0 auto;
  }
  .soskam-page .sk-faq-item {
    background: var(--sk-card);
    border: 1px solid var(--sk-line);
    border-radius: 18px;
    overflow: hidden;
    transition: border-color 0.2s ease;
  }
  .soskam-page .sk-faq-item.open {
    border-color: var(--sk-blue);
  }
  .soskam-page .sk-faq-q {
    width: 100%;
    text-align: left;
    background: none;
    border: none;
    padding: 20px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    cursor: pointer;
    font-family: 'Fraunces', Georgia, serif;
    font-size: 17.5px;
    font-weight: 600;
    color: var(--sk-navy);
  }
  .soskam-page .sk-faq-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 10px;
    background: var(--sk-sky);
    color: var(--sk-blue-dark);
    font-family: 'Nunito Sans', sans-serif;
    font-size: 12.5px;
    font-weight: 800;
    flex: none;
    margin-right: 12px;
  }
  .soskam-page .sk-faq-q-left {
    display: flex;
    align-items: center;
  }
  .soskam-page .sk-faq-chev {
    flex: none;
    color: var(--sk-blue-dark);
    transition: transform 0.22s ease;
  }
  .soskam-page .sk-faq-item.open .sk-faq-chev {
    transform: rotate(180deg);
  }
  .soskam-page .sk-faq-a {
    display: none;
    padding: 0 22px 20px 66px;
    font-size: 14.5px;
    color: var(--sk-navy-soft);
  }
  .soskam-page .sk-faq-item.open .sk-faq-a {
    display: block;
  }
  .soskam-page .sk-faq-tools {
    margin-top: 12px;
    display: flex;
    gap: 10px;
  }

  /* Resource Library Cards */
  .soskam-page .sk-res-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
  }
  .soskam-page .sk-res-card {
    background: var(--sk-card);
    border: 1px solid var(--sk-line);
    border-radius: 18px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 14px;
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
  }
  .soskam-page .sk-res-card:hover {
    transform: translateY(-3px);
    border-color: var(--sk-blue);
    box-shadow: var(--sk-shadow);
  }
  .soskam-page .sk-res-card.featured {
    background: linear-gradient(155deg, #1B3E9E 0%, #0E2340 100%);
    color: #F4F8FF;
    border-color: transparent;
  }
  .soskam-page .sk-res-card.featured h4 { color: #FFFFFF; }
  .soskam-page .sk-res-card.featured p { color: #C5D7F7; }
  .soskam-page .sk-res-card.featured .sk-tag {
    background: rgba(255, 199, 48, 0.2);
    color: #FFC730;
  }
  .soskam-page .sk-res-card.featured .sk-res-link { color: #FFFFFF; }
  .soskam-page .sk-res-card h4 { font-size: 16.5px; margin: 8px 0 6px; }
  .soskam-page .sk-res-card p { font-size: 13.3px; color: var(--sk-navy-soft); }
  .soskam-page .sk-res-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 800;
    color: var(--sk-blue-dark);
  }

  /* Official Channels Bar */
  .soskam-page .sk-channel-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-top: 28px;
  }
  .soskam-page .sk-channel-card {
    background: var(--sk-card);
    border: 1px solid var(--sk-line);
    border-radius: 16px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }
  .soskam-page .sk-channel-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
  }
  .soskam-page .sk-channel-ico {
    width: 38px;
    height: 38px;
    border-radius: 11px;
    background: var(--sk-sky);
    color: var(--sk-blue-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    flex: none;
  }
  .soskam-page .sk-channel-lbl {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    font-weight: 800;
    color: var(--sk-navy-soft);
  }
  .soskam-page .sk-channel-val {
    font-size: 13.8px;
    font-weight: 700;
    color: var(--sk-navy);
    word-break: break-word;
  }

  /* CTA Strip (identik .cta-strip /event/*) */
  .soskam-page .sk-cta-strip {
    background: linear-gradient(155deg, #163578 0%, #0E2340 100%);
    color: #EAF1FE;
    border-radius: 30px;
    padding: 52px 44px;
    text-align: center;
    margin-bottom: 40px;
  }
  .soskam-page .sk-cta-strip h2 {
    color: #FFFFFF;
    font-size: clamp(24px, 3.2vw, 34px);
    max-width: 740px;
    margin: 0 auto 14px;
    line-height: 1.24;
  }
  .soskam-page .sk-cta-strip p {
    color: #BFD3F7;
    max-width: 580px;
    margin: 0 auto 24px;
    font-size: 15px;
  }
  .soskam-page .sk-cta-credit {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 16px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.18);
    font-size: 13px;
    font-weight: 700;
    color: #FFE49A;
    margin-bottom: 24px;
  }
  .soskam-page .sk-cta-strip .sk-actions {
    justify-content: center;
  }
  .soskam-page .sk-cta-strip .sk-btn-ghost {
    background: rgba(255, 255, 255, 0.1);
    color: #FFFFFF;
    border-color: rgba(255, 255, 255, 0.28);
  }
  .soskam-page .sk-cta-strip .sk-btn-ghost:hover {
    background: rgba(255, 255, 255, 0.18);
    color: #FFFFFF;
    border-color: #FFFFFF;
  }

  /* Toast Feedback */
  .soskam-page .sk-toast {
    position: fixed;
    right: 24px;
    bottom: 24px;
    z-index: 999;
    background: #0E2340;
    color: #FFFFFF;
    padding: 12px 18px;
    border-radius: 14px;
    font-size: 13.5px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 18px 34px -12px rgba(6, 15, 28, 0.55);
    opacity: 0;
    transform: translateY(14px);
    pointer-events: none;
    transition: opacity 0.22s ease, transform 0.22s ease;
  }
  .soskam-page .sk-toast.show {
    opacity: 1;
    transform: translateY(0);
  }
  .soskam-page .sk-toast svg { color: #4ADE9B; }

  /* ===== RESPONSIVE ===== */
  @media (max-width: 1024px) {
    .soskam-page .sk-grid-4,
    .soskam-page .sk-timeline,
    .soskam-page .sk-fac-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .soskam-page .sk-grid-3,
    .soskam-page .sk-campus-grid,
    .soskam-page .sk-res-grid,
    .soskam-page .sk-channel-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }
  @media (max-width: 900px) {
    .soskam-page .sk-hero-grid {
      grid-template-columns: 1fr;
      gap: 32px;
    }
    .soskam-page .sk-grid-2 {
      grid-template-columns: 1fr;
    }
  }
  @media (max-width: 640px) {
    .soskam-page .sk-wrap { padding: 0 18px; }
    .soskam-page .sk-banner { min-height: 240px; padding: 18px 18px 20px; border-radius: 20px; }
    .soskam-page .sk-banner-watermark { display: none; }
    .soskam-page .sk-section { padding: 52px 0; }
    .soskam-page .sk-grid-4,
    .soskam-page .sk-grid-3,
    .soskam-page .sk-timeline,
    .soskam-page .sk-fac-grid,
    .soskam-page .sk-campus-grid,
    .soskam-page .sk-res-grid,
    .soskam-page .sk-channel-grid {
      grid-template-columns: 1fr;
    }
    .soskam-page .sk-bar-row {
      grid-template-columns: 1fr 64px;
      gap: 6px 10px;
    }
    .soskam-page .sk-bar-track {
      grid-column: 1 / -1;
      order: 3;
    }
    .soskam-page .sk-info-text {
      flex-direction: column;
      gap: 2px;
    }
    .soskam-page .sk-info-text .sk-lbl { min-width: 0; }
    .soskam-page .sk-faq-a { padding: 0 18px 18px 18px; }
    .soskam-page .sk-cta-strip { padding: 36px 22px; border-radius: 22px; }
    .soskam-page .sk-table th, .soskam-page .sk-table td { padding: 12px 14px; font-size: 13px; }
  }


  /* Materi dinamis: riwayat versi */
  .soskam-page .sk-res-item { display: flex; flex-direction: column; gap: 8px; }
  .soskam-page .sk-res-item > .sk-res-card { flex: 1; }
  .soskam-page .sk-year { font-size: 12px; font-weight: 800; color: var(--sk-gold); margin-left: 4px; }
  .soskam-page .sk-res-card.featured .sk-year { color: #FFC730; }
  .soskam-page .sk-res-meta { font-size: 11.5px !important; opacity: 0.8; margin-top: 8px; }
  .soskam-page .sk-hist { background: var(--sk-card-soft); border: 1px solid var(--sk-line); border-radius: 12px; padding: 8px 14px; font-size: 12.5px; }
  .soskam-page .sk-hist summary { cursor: pointer; font-weight: 800; color: var(--sk-blue-dark); }
  .soskam-page .sk-hist ul { list-style: none; margin: 8px 0 2px; padding: 0; display: flex; flex-direction: column; gap: 6px; }
  .soskam-page .sk-hist li { display: flex; flex-direction: column; }
  .soskam-page .sk-hist li a { font-weight: 700; color: var(--sk-blue-dark); text-decoration: underline; }
  .soskam-page .sk-hist li span { color: var(--sk-navy-soft); font-size: 11.5px; }

  .soskam-page .sk-fac-extra { font-size: 11.5px; line-height: 1.45; color: var(--sk-navy-soft); margin-top: 6px; }
  .soskam-page .sk-fac-extra b { color: var(--sk-blue-dark); }
  .soskam-page .sk-fac-empty { margin: 0 0 18px; padding: 14px 18px; border: 1px dashed var(--sk-sky-line); border-radius: 14px; color: var(--sk-navy-soft); font-size: 14px; }
</style>


<div class="soskam-page" id="soskamTop">
  <!-- ===== HERO (Selaras /event/* formatrunesa.my.id) ===== -->
  <section class="sk-hero">
    <div class="sk-wrap">
      <nav class="sk-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <span class="sk-sep">/</span>
        <span>Panduan Soskam 2027</span>
      </nav>

      <div class="sk-banner">
        <div class="sk-banner-watermark"><svg width="170" height="170" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 10 A8 8 0 1 0 18 10 A8 8 0 1 0 2 10 Z"/><path d="M12.38 8.48 L11.30 11.01 A0.55 0.55 0 0 1 11.01 11.30 L8.48 12.38 A0.66 0.66 0 0 1 7.61 11.51 L8.69 8.98 A0.55 0.55 0 0 1 8.98 8.69 L11.51 7.61 A0.66 0.66 0 0 1 12.38 8.48 Z"/></svg></div>
        <div class="sk-banner-top">
          <div class="sk-brand-chip">
            <img src="{{ asset('images/logo_format.png') }}" alt="Logo FORMAT-R UNESA">
            <span>FORMAT-R UNESA · Ronggolawe Tuban</span>
          </div>
          <div class="sk-badge-pill">
            <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4.52 7.26 A5.74 5.74 0 1 0 16.02 7.26 A5.74 5.74 0 1 0 4.52 7.26 Z"/><path d="M6.99 11.98 L6.10 16.19 A1.09 1.09 0 0 0 7.68 17.39 L9.63 16.35 A1.36 1.36 0 0 1 10.91 16.35 L12.86 17.39 A1.09 1.09 0 0 0 14.44 16.19 L13.55 11.98"/></svg>
            <span>Pegangan Resmi · Soskam 2027</span>
          </div>
        </div>
        <div class="sk-banner-cap">
          <div class="sk-eb">Panduan Delegasi Sosialisasi Kampus FORMAT-R UNESA 2027</div>
          <div class="sk-ti">Ke-UNESA-an &amp; Playbook Sosialisasi Kampus (SOSKAM) 2027</div>
          <p class="sk-sub">Pusat informasi ringkas, faktual, dan siap buka di ponsel bagi rekan-rekan FORMAT-R saat turun ke SMA/SMK/MA serta Expo Campus Kabupaten Tuban.</p>
        </div>
      </div>

      <div class="sk-hero-grid">
        <div class="sk-hero-copy">
          <div class="sk-credit-pill">
            <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 16 L4 4.87 A2.83 2.83 0 0 1 6.75 2 L15 2 A1.03 1.03 0 0 1 16 3.04 L16 14 L6 14 A2.06 2.06 0 0 0 4 16 Z"/><path d="M16 14 L16 17 A1.03 1.03 0 0 1 15 18 L6 18 A2.06 2.06 0 0 1 4 16"/><path d="M7.5 8.26 L8.46 9.26 C8.89 9.71 9.60 9.71 10.03 9.26 L13 6.17"/></svg>
            <span>Materi Pembekalan Soskam 2027 · FORMAT-R UNESA</span>
          </div>
          <h1>Panduan Ke-UNESA-an &amp; <em>Soskam 2027</em></h1>
          <p class="sk-lede">
            Seluruh rangkuman data resmi UNESA, jalur masuk SPMB, strategi Roadshow Kelas Korwil, jaga stand Expo Campus, hingga contekan jawaban FAQ siswa kelas XII dalam satu halaman yang mudah dibagikan.
          </p>
          <div class="sk-actions">
            @if($mainMaterial && $mainMaterial->url)
<a href="{{ $mainMaterial->url }}" target="_blank" rel="noopener noreferrer" class="sk-btn sk-btn-primary">
              <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M11.10 2 L7.87 2 C4.55 2 4 2.59 4 6.16 L4 13.35 C4 17.34 4.68 18 8.8 18 L11.58 18 C15.37 18 16 17.34 16 13.35 L16 7.55 A1.5 1.5 0 0 0 15.58 6.51 L12.17 2.48 A1.5 1.5 0 0 0 11.10 2 Z"/><path d="M12 2.55 L12 4.77 A2 2 0 0 0 13.88 7 L15.52 7"/><path d="M7.61 11 L12.70 11 M7.61 14 L10.71 14"/></svg>
              <span>Buka Slide Materi {{ $mainMaterial->year }}</span>
            </a>
@endif
            <button type="button" class="sk-btn sk-btn-ghost" id="skShareBtn">
              <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 3.32 L10 11.88 M6 6.32 L8.38 3.98 C9.27 3.10 10.72 3.10 11.61 3.98 L14 6.32"/><path d="M6.85 8 L5.42 8 C4.20 8 4 8.19 4 9.38 L4 13 C4 17.29 4.73 18 9.14 18 L10.85 18 C15.27 18 16 17.29 16 13 L16 9.38 C16 8.19 15.79 8 14.57 8 L13.14 8"/></svg>
              <span>Salin Link Halaman</span>
            </button>
          </div>
        </div>

        <div class="sk-info-list">
          <div class="sk-info-item">
            <div class="sk-info-icon"><svg width="19" height="19" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 3.18 L4 17.86"/><path d="M4 3.44 C7.18 1.86 9.83 5.54 13.02 3.96 C14.61 3.18 15.93 2.91 17 3.18 L17 11.31 C15.93 11.04 14.61 11.31 13.02 12.09 C9.83 13.67 7.18 10 4 11.57"/></svg></div>
            <div class="sk-info-text">
              <span class="sk-lbl">Program</span>
              <span class="sk-val accent">Sosialisasi Kampus (SOSKAM) &amp; Expo Campus 2027</span>
            </div>
          </div>
          <div class="sk-info-item">
            <div class="sk-info-icon"><svg width="19" height="19" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.48 2 L11.51 2 C15.36 2 16 2.64 16 6.47 L16 13.20 C16 17.31 15.36 18 11.51 18 L8.48 18 C4.63 18 4 17.31 4 13.20 L4 6.47 C4 2.64 4.63 2 8.48 2 Z"/><path d="M7.42 6 L8.73 6 M11.26 6 L12.57 6 M7.42 9 L8.73 9 M11.26 9 L12.57 9"/><path d="M9 18 L9 14.90 A1.33 1.33 0 0 1 11 14.90 L11 18"/></svg></div>
            <div class="sk-info-text">
              <span class="sk-lbl">Organisasi</span>
              <span class="sk-val">FORMAT-R UNESA (Forum Mahasiswa Tuban Ronggolawe)</span>
            </div>
          </div>
          <div class="sk-info-item">
            <div class="sk-info-icon"><svg width="19" height="19" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg></div>
            <div class="sk-info-text">
              <span class="sk-lbl">Wilayah Sasaran</span>
              <span class="sk-val">SMA / SMK / MA &amp; Expo Campus se-Kabupaten Tuban</span>
            </div>
          </div>
          <div class="sk-info-item">
            <div class="sk-info-icon"><svg width="19" height="19" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 16 L4 4.75 A2.83 2.83 0 0 1 6.75 2 L15 2 A1.03 1.03 0 0 1 16 3 L16 14 L6 14 A2.06 2.06 0 0 0 4 16 Z"/><path d="M16 14 L16 17 A1.03 1.03 0 0 1 15 18 L6 18 A2.06 2.06 0 0 1 4 16"/><path d="M8 6 L12.5 6"/></svg></div>
            <div class="sk-info-text">
              <span class="sk-lbl">Isi Pegangan</span>
              <span class="sk-val">Profil UNESA, 12 Fakultas, 5 Kampus, SPMB, Taktik &amp; 5 FAQ</span>
            </div>
          </div>
          <div class="sk-info-item">
            <div class="sk-info-icon"><svg width="19" height="19" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M11.10 2 L7.87 2 C4.55 2 4 2.59 4 6.16 L4 13.35 C4 17.34 4.68 18 8.8 18 L11.58 18 C15.37 18 16 17.34 16 13.35 L16 7.55 A1.5 1.5 0 0 0 15.58 6.51 L12.17 2.48 A1.5 1.5 0 0 0 11.10 2 Z"/><path d="M12 2.55 L12 4.77 A2 2 0 0 0 13.88 7 L15.52 7"/><path d="M7.61 11 L12.70 11 M7.61 14 L10.71 14"/></svg></div>
            <div class="sk-info-text">
              <span class="sk-lbl">Lampiran Slide</span>
              <span class="sk-val">
                @if($mainMaterial && $mainMaterial->url)<a href="{{ $mainMaterial->url }}" target="_blank" rel="noopener noreferrer" style="color:var(--sk-blue-dark);text-decoration:underline;">{{ $mainMaterial->is_uploaded ? $mainMaterial->file_name : $mainMaterial->title }}</a>@else<span>Belum tersedia</span>@endif
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== STICKY QUICK-JUMP SUBNAV ===== -->
  <div class="sk-subnav-wrap">
    <div class="sk-wrap">
      <div class="sk-subnav" role="navigation" aria-label="Navigasi Materi">
        <a href="#profil-unesa">Profil &amp; Angka</a>
        <a href="#fakultas-kampus">12 Fakultas &amp; 5 Kampus</a>
        <a href="#jalur-masuk">Jalur Masuk &amp; SNBT</a>
        <a href="#mindset-formatr">Mindset &amp; FORMAT-R</a>
        <a href="#taktik-soskam">Playbook Soskam</a>
        <a href="#faq-maut">5 FAQ Maut</a>
        <a href="#pustaka-resmi">Pustaka &amp; Link Resmi</a>
      </div>
    </div>
  </div>

  <!-- ===== SECTION 1: PETA MISI & PROFIL UNESA ===== -->
  <section class="sk-section" id="profil-unesa">
    <div class="sk-wrap">
      <div class="sk-head">
        <div class="sk-divider"><div class="sk-stem"></div><svg width="22" height="22" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 16 L4 4.87 A2.83 2.83 0 0 1 6.75 2 L15 2 A1.03 1.03 0 0 1 16 3.04 L16 14 L6 14 A2.06 2.06 0 0 0 4 16 Z"/><path d="M16 14 L16 17 A1.03 1.03 0 0 1 15 18 L6 18 A2.06 2.06 0 0 1 4 16"/><path d="M7.5 8.26 L8.46 9.26 C8.89 9.71 9.60 9.71 10.03 9.26 L13 6.17"/></svg><div class="sk-stem"></div></div>
        <span class="sk-eyebrow">Amunisi Ke-UNESA-an</span>
        <h2>UNESA dalam 60 Detik &amp; Peta Misi Soskam</h2>
        <p>Memahami profil kampus secara utuh adalah modal utama bagi delegasi FORMAT-R agar mampu menjelaskan dengan akurat dan percaya diri di sekolah asal.</p>
      </div>

      <div class="sk-grid-3" style="margin-bottom:40px;">
        <div class="sk-card">
          <div class="sk-card-icon"><svg width="22" height="22" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 16 L4 4.75 A2.83 2.83 0 0 1 6.75 2 L15 2 A1.03 1.03 0 0 1 16 3 L16 14 L6 14 A2.06 2.06 0 0 0 4 16 Z"/><path d="M16 14 L16 17 A1.03 1.03 0 0 1 15 18 L6 18 A2.06 2.06 0 0 1 4 16"/><path d="M8 6 L12.5 6"/></svg></div>
          <span class="sk-tag" style="margin-bottom:8px;">01 · Amunisi</span>
          <h3>Ke-UNESA-an Terbaru</h3>
          <ul class="sk-list">
            <li><svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span>Transformasi IKIP menuju <strong>PTN-BH Terakreditasi Unggul</strong>.</span></li>
            <li><svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span>Data lengkap <strong>12 Fakultas, 5 Kampus</strong>, dan Program Berdampak.</span></li>
            <li><svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span>Peta SNBP, SNBT, 7 Jalur Mandiri, dan Golden Ticket.</span></li>
          </ul>
        </div>
        <div class="sk-card">
          <div class="sk-card-icon"><svg width="22" height="22" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="7.41" cy="6.16" r="3.09"/><path d="M4.06 17 L10.77 17 A1.80 1.80 0 0 0 12.58 15.19 C12.37 13.85 10.10 12.87 7.41 12.87 C4.73 12.87 2.46 13.85 2.25 15.19 A1.80 1.80 0 0 0 4.06 17 Z"/><path d="M13.09 7.96 L14.09 8.96 C14.53 9.41 15.26 9.41 15.71 8.96 L18.25 6.41"/></svg></div>
          <span class="sk-tag" style="margin-bottom:8px;">02 · Rumah &amp; Tim</span>
          <h3>Solidaritas FORMAT-R</h3>
          <ul class="sk-list">
            <li><svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span>Peran organisasi daerah sebagai <strong>rumah di perantauan</strong>.</span></li>
            <li><svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span>Ruang belajar organisasi, kepanitiaan, dan kerja tim lintas prodi.</span></li>
            <li><svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span>Soskam adalah misi bersama keluarga besar Ronggolawe.</span></li>
          </ul>
        </div>
        <div class="sk-card">
          <div class="sk-card-icon"><svg width="22" height="22" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 10 A8 8 0 1 0 18 10 A8 8 0 1 0 2 10 Z"/><circle cx="10" cy="10" r="4.13"/><circle cx="10" cy="10" r="1.37" fill="currentColor" stroke="none"/></svg></div>
          <span class="sk-tag" style="margin-bottom:8px;">03 · Senjata Lapangan</span>
          <h3>Strategi Soskam 2027</h3>
          <ul class="sk-list">
            <li><svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span>Pemetaan <strong>4 kebutuhan utama</strong> siswa kelas XII di Tuban.</span></li>
            <li><svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span>Taktik 2 medan: Roadshow Kelas (Korwil) &amp; Stand Expo Campus.</span></li>
            <li><svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span>Aturan Do&rsquo;s/Don&rsquo;ts serta cheat sheet 5 FAQ lapangan.</span></li>
          </ul>
        </div>
      </div>

      <h3 class="sk-serif" style="font-size:22px;margin-bottom:16px;">Linimasa Transformasi UNESA</h3>
      <div class="sk-timeline">
        <div class="sk-time-card">
          <span class="sk-year">1964</span>
          <h4>Lahir: IKIP Surabaya</h4>
          <p>Berdiri 19 Desember 1964 sebagai kampus pencetak tenaga pendidik unggulan di Jawa Timur.</p>
        </div>
        <div class="sk-time-card">
          <span class="sk-year">1999</span>
          <h4>Menjadi UNESA</h4>
          <p>Perluasan mandat resmi ke bidang nonkependidikan: teknik, ekonomi, sosial, hukum, dan sains.</p>
        </div>
        <div class="sk-time-card">
          <span class="sk-year">2022</span>
          <h4>Status PTN-BH</h4>
          <p>Perguruan Tinggi Negeri Berbadan Hukum yang mandiri, adaptif, dan cepat membuka prodi baru.</p>
        </div>
        <div class="sk-time-card">
          <span class="sk-year">Kini</span>
          <h4>Terakreditasi UNGGUL</h4>
          <p>Dikenal sebagai &ldquo;Rumah Para Juara&rdquo; dengan slogan <em>Growing with Character</em> dan &ldquo;Satu Langkah di Depan&rdquo;.</p>
        </div>
      </div>

      <div class="sk-grid-3" style="margin-bottom:36px;">
        <div class="sk-card" style="padding:20px 22px;">
          <span class="sk-tag gold" style="margin-bottom:8px;">Pilar Unggulan 01</span>
          <h4 style="font-size:17px;margin-bottom:6px;">Keolahragaan &amp; Sport Science</h4>
          <p>Pusat pembinaan atlet nasional serta fasilitas olahraga berstandar internasional hingga lapangan berkuda.</p>
        </div>
        <div class="sk-card" style="padding:20px 22px;">
          <span class="sk-tag gold" style="margin-bottom:8px;">Pilar Unggulan 02</span>
          <h4 style="font-size:17px;margin-bottom:6px;">Seni, Bahasa &amp; Budaya</h4>
          <p>Ekosistem kreatif kuat mulai dari seni rupa, DKV, desain grafis, musik, film dan animasi, hingga sendratasik.</p>
        </div>
        <div class="sk-card" style="padding:20px 22px;">
          <span class="sk-tag gold" style="margin-bottom:8px;">Pilar Unggulan 03</span>
          <h4 style="font-size:17px;margin-bottom:6px;">Disabilitas &amp; Kampus Inklusi</h4>
          <p>Pelopor layanan disabilitas (PSLD) dan jalur penerimaan mahasiswa inklusif bertaraf nasional.</p>
        </div>
      </div>

      <div class="sk-grid-4">
        <div class="sk-stat-card">
          <div class="sk-stat-num">14</div>
          <div class="sk-stat-lbl">Unit Akademik</div>
          <div class="sk-stat-desc">12 Fakultas + Sekolah Pascasarjana + PSDKU Kampus Magetan.</div>
        </div>
        <div class="sk-stat-card">
          <div class="sk-stat-num">115</div>
          <div class="sk-stat-lbl">Prodi S1 &amp; Vokasi D4</div>
          <div class="sk-stat-desc">Terdiri dari 100 Program Sarjana (S1) dan 15 Sarjana Terapan (D4).</div>
        </div>
        <div class="sk-stat-card">
          <div class="sk-stat-num">63</div>
          <div class="sk-stat-lbl">Program Pascasarjana</div>
          <div class="sk-stat-desc">44 Program Magister (S2) dan 19 Program Doktor (S3) lintas disiplin.</div>
        </div>
        <div class="sk-stat-card">
          <div class="sk-stat-num">1.808</div>
          <div class="sk-stat-lbl">Dosen Profesional</div>
          <div class="sk-stat-desc">1.051 Magister (S2), 611 Doktor (S3), dan 146 Guru Besar / Profesor.</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== SECTION 2: 12 FAKULTAS & 5 KAMPUS ===== -->
  <section class="sk-section sk-section-alt" id="fakultas-kampus">
    <div class="sk-wrap">
      <div class="sk-head">
        <div class="sk-divider"><div class="sk-stem"></div><svg width="22" height="22" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.48 2 L11.51 2 C15.36 2 16 2.64 16 6.47 L16 13.20 C16 17.31 15.36 18 11.51 18 L8.48 18 C4.63 18 4 17.31 4 13.20 L4 6.47 C4 2.64 4.63 2 8.48 2 Z"/><path d="M7.42 6 L8.73 6 M11.26 6 L12.57 6 M7.42 9 L8.73 9 M11.26 9 L12.57 9"/><path d="M9 18 L9 14.90 A1.33 1.33 0 0 1 11 14.90 L11 18"/></svg><div class="sk-stem"></div></div>
        <span class="sk-eyebrow">Peta Akademik &amp; Geografis</span>
        <h2>12 Fakultas &amp; 5 Lokasi Kampus UNESA</h2>
        <p>Filter berdasarkan lokasi kampus untuk mengecek cepat posisi fakultas incaran siswa. Kartu bertanda emas adalah fakultas baru yang wajib diketahui delegasi.</p>
      </div>

      <div class="sk-tabs" id="skCampusFilter" role="tablist" aria-label="Filter Lokasi Kampus">
        <button type="button" class="sk-tab-btn active" data-filter="all">Semua Lokasi (5 Kampus)</button>
        <button type="button" class="sk-tab-btn" data-filter="ketintang">Kampus 1 · Ketintang</button>
        <button type="button" class="sk-tab-btn" data-filter="lidah">Kampus 2 · Lidah Wetan</button>
        <button type="button" class="sk-tab-btn" data-filter="mustopo">Kampus 3 · Mustopo</button>
        <button type="button" class="sk-tab-btn" data-filter="gedangan">Kampus 4 · Gedangan</button>
        <button type="button" class="sk-tab-btn" data-filter="magetan">Kampus 5 · PSDKU Magetan</button>
      </div>

      <div class="sk-fac-grid" id="skFacGrid">
        
        <article class="sk-fac-card is-new" data-campus="lidah">
          <div>
            <div class="sk-fac-top">
              <span class="sk-fac-abbr">FK</span>
              <span class="sk-tag gold">Fakultas Baru</span>
            </div>
            <div class="sk-fac-name" style="margin-top:8px;">Fakultas Kedokteran</div>
          </div>
          <div class="sk-fac-loc"><svg width="13" height="13" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Kampus 2 Lidah Wetan</span></div>
        </article>

        <article class="sk-fac-card is-new" data-campus="ketintang magetan">
          <div>
            <div class="sk-fac-top">
              <span class="sk-fac-abbr">FH</span>
              <span class="sk-tag gold">Fakultas Baru</span>
            </div>
            <div class="sk-fac-name" style="margin-top:8px;">Fakultas Hukum</div>
            <div class="sk-fac-extra"><b>Kampus 5 Magetan:</b> Ilmu Hukum</div>
          </div>
          <div class="sk-fac-loc"><svg width="13" height="13" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Kampus 1 Ketintang</span></div>
        </article>

        <article class="sk-fac-card is-new" data-campus="lidah">
          <div>
            <div class="sk-fac-top">
              <span class="sk-fac-abbr">FPSi</span>
              <span class="sk-tag gold">Fakultas Baru</span>
            </div>
            <div class="sk-fac-name" style="margin-top:8px;">Fakultas Psikologi</div>
          </div>
          <div class="sk-fac-loc"><svg width="13" height="13" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Kampus 2 Lidah Wetan</span></div>
        </article>

        <article class="sk-fac-card is-new" data-campus="mustopo">
          <div>
            <div class="sk-fac-top">
              <span class="sk-fac-abbr">FKP</span>
              <span class="sk-tag gold">Fakultas Baru</span>
            </div>
            <div class="sk-fac-name" style="margin-top:8px;">Fakultas Ketahanan Pangan</div>
            <div class="sk-fac-extra"><b>5 prodi:</b> Agribisnis Digital, Akuakultur, Bioteknologi, Biosains Hewan, Teknologi Pangan &amp; Hasil Pertanian</div>
          </div>
          <div class="sk-fac-loc"><svg width="13" height="13" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Kampus 3 Mustopo</span></div>
        </article>

        <article class="sk-fac-card" data-campus="ketintang magetan">
          <div>
            <div class="sk-fac-top">
              <span class="sk-fac-abbr">FT</span>
              <span class="sk-tag">Fakultas</span>
            </div>
            <div class="sk-fac-name" style="margin-top:8px;">Fakultas Teknik</div>
            <div class="sk-fac-extra"><b>Kampus 5 Magetan:</b> Pendidikan Tata Rias</div>
          </div>
          <div class="sk-fac-loc"><svg width="13" height="13" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Kampus 1 Ketintang</span></div>
        </article>

        <article class="sk-fac-card" data-campus="ketintang magetan">
          <div>
            <div class="sk-fac-top">
              <span class="sk-fac-abbr">FMIPA</span>
              <span class="sk-tag">Fakultas</span>
            </div>
            <div class="sk-fac-name" style="margin-top:8px;">Fakultas Matematika & IPA</div>
            <div class="sk-fac-extra"><b>Kampus 5 Magetan:</b> Pendidikan Matematika</div>
          </div>
          <div class="sk-fac-loc"><svg width="13" height="13" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Kampus 1 Ketintang</span></div>
        </article>

        <article class="sk-fac-card" data-campus="ketintang magetan">
          <div>
            <div class="sk-fac-top">
              <span class="sk-fac-abbr">FEB</span>
              <span class="sk-tag">Fakultas</span>
            </div>
            <div class="sk-fac-name" style="margin-top:8px;">Fakultas Ekonomi & Bisnis</div>
            <div class="sk-fac-extra"><b>Kampus 5 Magetan:</b> Manajemen, Akuntansi</div>
          </div>
          <div class="sk-fac-loc"><svg width="13" height="13" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Kampus 1 Ketintang</span></div>
        </article>

        <article class="sk-fac-card" data-campus="ketintang magetan">
          <div>
            <div class="sk-fac-top">
              <span class="sk-fac-abbr">FISIPOL</span>
              <span class="sk-tag">Fakultas</span>
            </div>
            <div class="sk-fac-name" style="margin-top:8px;">Fakultas Ilmu Sosial & Politik</div>
            <div class="sk-fac-extra"><b>Kampus 5 Magetan:</b> Ilmu Komunikasi, Ilmu Administrasi Negara</div>
          </div>
          <div class="sk-fac-loc"><svg width="13" height="13" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Kampus 1 Ketintang</span></div>
        </article>

        <article class="sk-fac-card" data-campus="lidah magetan">
          <div>
            <div class="sk-fac-top">
              <span class="sk-fac-abbr">FIP</span>
              <span class="sk-tag">Fakultas</span>
            </div>
            <div class="sk-fac-name" style="margin-top:8px;">Fakultas Ilmu Pendidikan</div>
            <div class="sk-fac-extra"><b>Kampus 5 Magetan:</b> PGSD, PG-PAUD, Teknologi Pendidikan, Bimbingan Konseling</div>
          </div>
          <div class="sk-fac-loc"><svg width="13" height="13" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Kampus 2 Lidah Wetan</span></div>
        </article>

        <article class="sk-fac-card" data-campus="lidah magetan">
          <div>
            <div class="sk-fac-top">
              <span class="sk-fac-abbr">FBS</span>
              <span class="sk-tag">Fakultas</span>
            </div>
            <div class="sk-fac-name" style="margin-top:8px;">Fakultas Bahasa & Seni</div>
            <div class="sk-fac-extra"><b>Kampus 5 Magetan:</b> Sastra Inggris, Pendidikan Bahasa &amp; Sastra Indonesia</div>
          </div>
          <div class="sk-fac-loc"><svg width="13" height="13" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Kampus 2 Lidah Wetan</span></div>
        </article>

        <article class="sk-fac-card" data-campus="lidah magetan">
          <div>
            <div class="sk-fac-top">
              <span class="sk-fac-abbr">FIKK</span>
              <span class="sk-tag">Fakultas</span>
            </div>
            <div class="sk-fac-name" style="margin-top:8px;">Fakultas Ilmu Keolahragaan & Kesehatan</div>
            <div class="sk-fac-extra"><b>Kampus 5 Magetan:</b> PJKR, Pendidikan Kepelatihan Olahraga</div>
          </div>
          <div class="sk-fac-loc"><svg width="13" height="13" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Kampus 2 Lidah Wetan</span></div>
        </article>

        <article class="sk-fac-card" data-campus="ketintang">
          <div>
            <div class="sk-fac-top">
              <span class="sk-fac-abbr">FV</span>
              <span class="sk-tag">Fakultas</span>
            </div>
            <div class="sk-fac-name" style="margin-top:8px;">Fakultas Vokasi (Sarjana Terapan D4)</div>
          </div>
          <div class="sk-fac-loc"><svg width="13" height="13" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Kampus 1 Ketintang</span></div>
        </article>
      </div>

      <p id="skFacEmpty" class="sk-fac-empty" hidden>Belum ada fakultas yang berkuliah di lokasi ini. Lihat keterangan kampus di bawah.</p>

      <div class="sk-campus-grid" id="skCampusGrid">
        
        <article class="sk-campus-card" data-campus="ketintang">
          
          <h4 style="font-size:18px;">Kampus 1 · Ketintang</h4>
          <div class="sk-addr"><svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Jl. Ketintang, Surabaya 60231</span></div>
          <p style="font-size:13.8px;color:var(--sk-navy-soft);">Pusat rumpun sains, teknik, hukum, ekonomi, sosial-politik, dan vokasi (FT, FMIPA, FEB, FISIPOL, FH, Vokasi). Strategis di Surabaya Selatan, dekat Stasiun Wonokromo dan Royal Plaza.</p>
        </article>

        <article class="sk-campus-card" data-campus="lidah">
          
          <h4 style="font-size:18px;">Kampus 2 · Lidah Wetan</h4>
          <div class="sk-addr"><svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Jl. Raya Kampus Unesa, Lidah Wetan, Surabaya 60213</span></div>
          <p style="font-size:13.8px;color:var(--sk-navy-soft);">Pusat Rektorat, pendidikan, seni, olahraga, kesehatan, dan psikologi serta Pascasarjana (FIP, FBS, FIKK, FK, FPSi). Lahan luas dengan stadion olahraga dan danau kampus.</p>
        </article>

        <article class="sk-campus-card" data-campus="mustopo">
          
          <h4 style="font-size:18px;">Kampus 3 · Mustopo</h4>
          <div class="sk-addr"><svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Jl. Prof. Dr. Moestopo No. 4, Pacar Keling, Tambaksari, Surabaya 60286</span></div>
          <p style="font-size:13.8px;color:var(--sk-navy-soft);">Kampus Fakultas Ketahanan Pangan (FKP) dengan 5 prodi S1: Agribisnis Digital, Akuakultur, Bioteknologi, Biosains Hewan, dan Teknologi Pangan &amp; Hasil Pertanian. Di lokasi ini juga terdapat pusat bahasa (Confucius Institute / Pusat Bahasa Mandarin).</p>
        </article>

        <article class="sk-campus-card" data-campus="gedangan">
          
          <h4 style="font-size:18px;">Kampus 4 · Gedangan</h4>
          <div class="sk-addr"><svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Kecamatan Gedangan, Kabupaten Sidoarjo</span></div>
          <p style="font-size:13.8px;color:var(--sk-navy-soft);">Kampus pendukung di Sidoarjo yang <strong>saat ini tidak menjadi lokasi kuliah fakultas/prodi</strong>. Prodi Pendidikan Luar Biasa (FIP) yang dulu identik dengan Gedangan kini berkegiatan di FIP Kampus 2 Lidah Wetan. Asetnya berupa lahan ±17.415 m&sup2; yang pernah dipakai sebagai Sheltered Workshop disabilitas (2023) dan disiapkan UNESA untuk Sekolah Rakyat (rencana 2025). Penggunaannya bisa berubah, jadi cek info terbaru ke Humas UNESA.</p>
        </article>

        <article class="sk-campus-card highlight" data-campus="magetan">
          <span class="sk-tag gold" style="margin-bottom:8px;">Dekat dari Tuban</span>
          <h4 style="font-size:18px;">Kampus 5 · PSDKU Magetan</h4>
          <div class="sk-addr"><svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.87 17.33 C10.35 17.79 9.64 17.79 9.12 17.33 C6.51 14.97 3.59 11.64 3.59 8.20 A6.41 6.41 0 0 1 16.41 8.20 C16.41 11.64 13.48 14.97 10.87 17.33 Z"/><circle cx="10" cy="8.20" r="2.30"/></svg> <span>Jl. Maospati-Barat No. 358-360, Maospati, Kabupaten Magetan 63392</span></div>
          <p style="font-size:13.8px;color:var(--sk-navy-soft);">Kampus PSDKU (di luar kampus utama) tanpa fakultas sendiri: 15 prodi dari 8 fakultas (FIP, FBS, FMIPA, FISIPOL, FT, FIKK, FEB, FH), antara lain PGSD, Ilmu Hukum, Ilmu Komunikasi, Manajemen, Akuntansi, dan Sastra Inggris. Terjangkau bagi calon mahasiswa jalur barat Jawa Timur, termasuk dari Tuban.</p>
        </article>
      </div>

      <div class="sk-callout" style="margin-top:34px;">
        <div>
          <h4>3 Program Unggulan &ldquo;Berdampak&rdquo; (Daya Tarik Utama Stand Expo)</h4>
          <ul class="sk-list" style="margin-top:10px;">
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 10 A8 8 0 1 0 18 10 A8 8 0 1 0 2 10 Z"/><path d="M10 2 C6.57 5.14 6.57 14.85 10 18 C13.42 14.85 13.42 5.14 10 2"/><path d="M2 10 L18 10"/></svg> <span><strong>Mobility Program Berdampak (Luar Negeri):</strong> Pertukaran mahasiswa didukung Pemerintah &amp; Kampus. Awardee IISMA UNESA tembus Spanyol, Selandia Baru, Lithuania, Hungaria, Taiwan, dan Malaysia.</span></li>
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 10 A8 8 0 1 0 18 10 A8 8 0 1 0 2 10 Z"/><path d="M12.38 8.48 L11.30 11.01 A0.55 0.55 0 0 1 11.01 11.30 L8.48 12.38 A0.66 0.66 0 0 1 7.61 11.51 L8.69 8.98 A0.55 0.55 0 0 1 8.98 8.69 L11.51 7.61 A0.66 0.66 0 0 1 12.38 8.48 Z"/></svg> <span><strong>Pertukaran Mahasiswa Berdampak (Dalam Negeri):</strong> Merasakan atmosfer belajar di PTN/PTS unggulan se-Indonesia selama satu semester penuh.</span></li>
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7.75 6 L12.25 6 C16.85 6 17.62 6.78 17.62 11.52 L17.62 11.52 C17.62 16.22 16.85 17 12.25 17 L7.75 17 C3.14 17 2.37 16.22 2.37 11.52 L2.37 11.52 C2.37 6.78 3.14 6 7.75 6 Z"/><path d="M7 6 L7 5.18 A2.05 2.05 0 0 1 9 3 L11 3 A2.05 2.05 0 0 1 13 5.18 L13 6"/><path d="M8.75 11 L11.25 11"/></svg> <span><strong>Magang Berdampak (Konversi SKS):</strong> Persiapan karier langsung di perusahaan nasional/multinasional dengan pengakuan konversi SKS, ditambah fasilitas UKM, Pusat Bahasa, dan pembinaan prestasi berjenjang.</span></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== SECTION 3: JALUR MASUK, PORTOFOLIO & SNBT ===== -->
  <section class="sk-section" id="jalur-masuk">
    <div class="sk-wrap">
      <div class="sk-head">
        <div class="sk-divider"><div class="sk-stem"></div><svg width="22" height="22" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M11.00 2 L7.54 2 C4.49 2 4 2.59 4 6.16 L4 13.55 C4 17.36 4.60 18 8.52 18 L11.54 18 C15.39 18 16 17.36 16 13.55 L16 7.59 A1.5 1.5 0 0 0 15.59 6.51 L12.18 2.48 A1.5 1.5 0 0 0 11.00 2 Z"/><path d="M12 2.55 L12 4.77 A2 2 0 0 0 13.92 7 L15.53 7"/><path d="M7 14.89 L7 12.5 M10 14.89 L10 9.87 M13 14.89 L13 11.30"/></svg><div class="sk-stem"></div></div>
        <span class="sk-eyebrow">Amunisi SPMB UNESA</span>
        <h2>Jalur Masuk, Portofolio &amp; Tren Keketatan</h2>
        <p>Acuan resmi SPMB UNESA. Saat turun Soskam 2027, pastikan tetap mengarahkan siswa mengecek jadwal dan daya tampung terbaru di <strong>admisi.unesa.ac.id</strong>.</p>
      </div>

      <div class="sk-tabs" id="skSpmbTabs" role="tablist">
        <button type="button" class="sk-tab-btn active" data-tab="spmb-utama">3 Jalur Utama &amp; 16 Portofolio</button>
        <button type="button" class="sk-tab-btn" data-tab="spmb-mandiri">7 Jalur Mandiri &amp; Golden Ticket</button>
        <button type="button" class="sk-tab-btn" data-tab="spmb-snbt">Tren Prodi Favorit SNBT</button>
      </div>

      <!-- TAB 1: JALUR UTAMA & PORTOFOLIO -->
      <div class="sk-tab-panel active" id="spmb-utama">
        <div class="sk-grid-3" style="margin-bottom:28px;">
          <div class="sk-card">
            <span class="sk-tag" style="margin-bottom:10px;">Jalur 01 · Nasional</span>
            <h3>SNBP</h3>
            <p style="margin-bottom:8px;font-weight:700;color:var(--sk-navy);">Seleksi Nasional Berdasarkan Prestasi</p>
            <p>Menggunakan nilai rapor serta prestasi akademik dan nonakademik. Tanpa tes tulis.</p>
          </div>
          <div class="sk-card">
            <span class="sk-tag" style="margin-bottom:10px;">Jalur 02 · Nasional</span>
            <h3>SNBT</h3>
            <p style="margin-bottom:8px;font-weight:700;color:var(--sk-navy);">Seleksi Nasional Berdasarkan Tes</p>
            <p>Menggunakan skor UTBK berbasis komputer tingkat nasional. Terbuka lintas jurusan.</p>
          </div>
          <div class="sk-card">
            <span class="sk-tag gold" style="margin-bottom:10px;">Jalur 03 · Mandiri UNESA</span>
            <h3>SPMB Mandiri</h3>
            <p style="margin-bottom:8px;font-weight:700;color:var(--sk-navy);">Seleksi Mandiri Dikelola UNESA</p>
            <p>Memiliki 7 pintu masuk: Nontes Rapor/UTBK, 11 Kategori Prestasi, Disabilitas, hingga TMUBK.</p>
          </div>
        </div>

        <div class="sk-card">
          <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
            <h3 style="font-size:21px;">Info Wajib Tahu: 16 Prodi UNESA Wajib Portofolio</h3>
            <span class="sk-tag gold">Berlaku di SNBP, SNBT &amp; Mandiri</span>
          </div>
          <div class="sk-grid-2">
            <div style="background:var(--sk-card-soft);border:1px solid var(--sk-line);border-radius:14px;padding:16px;">
              <div class="sk-eyebrow" style="margin-bottom:4px;">Olahraga (9 Prodi)</div>
              <p style="font-size:13.8px;color:var(--sk-navy-soft);">Ilmu Keolahragaan (S1), Kepelatihan Olahraga (D4), PJKR (Surabaya &amp; Magetan), PKO (Surabaya &amp; Magetan), Manajemen Olahraga, Masase, dan Analisis Performa Olahraga (D4).</p>
            </div>
            <div style="background:var(--sk-card-soft);border:1px solid var(--sk-line);border-radius:14px;padding:16px;">
              <div class="sk-eyebrow" style="margin-bottom:4px;">Seni Rupa, Desain &amp; Kriya (4 Prodi)</div>
              <p style="font-size:13.8px;color:var(--sk-navy-soft);">S1 Pendidikan Seni Rupa, S1 Desain Komunikasi Visual (DKV), S1 Seni Rupa Murni, dan D4 Desain Grafis.</p>
            </div>
            <div style="background:var(--sk-card-soft);border:1px solid var(--sk-line);border-radius:14px;padding:16px;">
              <div class="sk-eyebrow" style="margin-bottom:4px;">Musik &amp; Sendratasik (2 Prodi)</div>
              <p style="font-size:13.8px;color:var(--sk-navy-soft);">S1 Musik (Portofolio Musik) serta S1 Pendidikan Seni Drama, Tari, dan Musik (Portofolio Sendratasik).</p>
            </div>
            <div style="background:var(--sk-card-soft);border:1px solid var(--sk-line);border-radius:14px;padding:16px;">
              <div class="sk-eyebrow" style="margin-bottom:4px;">Film &amp; Televisi (1 Prodi)</div>
              <p style="font-size:13.8px;color:var(--sk-navy-soft);">S1 Film dan Animasi (Portofolio Film dan Televisi). Wajib disiapkan jauh hari sebelum pendaftaran.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 2: 7 JALUR MANDIRI & GOLDEN TICKET -->
      <div class="sk-tab-panel" id="spmb-mandiri">
        <div class="sk-grid-3">
          <div class="sk-card">
            <span class="sk-tag" style="margin-bottom:8px;">01 · Tanpa Tes Tulis</span>
            <h3>Jalur Nontes</h3>
            <p><strong>Nontes Rapor:</strong> rata-rata rapor semester 1-4 plus mapel khusus (tidak wajib ikut SNBP). <strong>Nontes UTBK:</strong> memakai skor UTBK plus portofolio untuk prodi seni/olahraga.</p>
          </div>
          <div class="sk-card">
            <span class="sk-tag gold" style="margin-bottom:8px;">02 · 11 Kategori</span>
            <h3>Jalur Prestasi</h3>
            <p>Terbuka untuk semua prodi (tes tulis + wawancara): Seni, Olahraga, MTQ, Tahfidz, Pesantren, Keagamaan (Protestan/Katolik/Hindu/Buddha), Kepemimpinan (OSIS), dan Soshum-Saintek.</p>
          </div>
          <div class="sk-card">
            <span class="sk-tag" style="margin-bottom:8px;">03 · Kampus Inklusi</span>
            <h3>Jalur Disabilitas</h3>
            <p>Pelopor kampus inklusi nasional. Seleksi melalui tes tulis dan wawancara khusus bersama tim PSLD serta Wakil Dekan 1.</p>
          </div>
          <div class="sk-card">
            <span class="sk-tag" style="margin-bottom:8px;">04 · Tes Komputer</span>
            <h3>Jalur TMUBK</h3>
            <p>Tes Masuk UNESA Berbasis Komputer menggunakan soal resmi UNESA, ditambah portofolio bagi prodi seni dan olahraga.</p>
          </div>
          <div class="sk-card">
            <span class="sk-tag" style="margin-bottom:8px;">05 · Kemendikbud</span>
            <h3>Afirmasi (ADIK)</h3>
            <p>Program Puslapdik bagi putra-putri daerah 3T, Papua &amp; Papua Barat, serta anak TKI berdasarkan rapor dan kondisi ekonomi.</p>
          </div>
          <div class="sk-card">
            <span class="sk-tag" style="margin-bottom:8px;">06 &amp; 07 · Khusus</span>
            <h3>Kerja Sama &amp; Luar Negeri</h3>
            <p><strong>Kerja Sama:</strong> seleksi internal berbasis MoU pendaftaran UTBK-SNBT. <strong>Luar Negeri:</strong> seleksi langsung oleh Tim Urusan Internasional.</p>
          </div>
        </div>

        <div class="sk-callout gold">
          <div>
            <h4>Bonus Amunisi Expo: Golden Ticket &amp; Silver Ticket UNESA</h4>
            <p>Khusus siswa kelas XII SLTA dengan prestasi minimal tingkat Provinsi, Nasional, hingga Internasional. Mekanisme berupa seleksi berkas dan wawancara daring (Zoom).</p>
          </div>
          <a href="https://goldenticket.unesa.ac.id/" target="_blank" rel="noopener noreferrer" class="sk-btn sk-btn-primary sk-btn-sm">
            <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6.05 3 L13.94 3 A1.03 1.03 0 0 1 15 3.57 L15 7.05 A4.90 4.90 0 0 1 5 7.05 L5 3.57 A1.03 1.03 0 0 1 6.05 3 Z"/><path d="M5 4 L3.71 4 A1.80 1.80 0 0 0 1.90 5.78 C1.90 7.62 3.24 9.09 5.6 9.35 M15 4 L16.29 4 A1.80 1.80 0 0 1 18.09 5.78 C18.09 7.62 16.75 9.09 14.4 9.35"/><path d="M10 11.90 L10 17 M6.31 17 L13.68 17"/></svg>
            <span>goldenticket.unesa.ac.id</span>
          </a>
        </div>
      </div>

      <!-- TAB 3: TREN SNBT 2025 -->
      <div class="sk-tab-panel" id="spmb-snbt">
        <div class="sk-chart-box">
          <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:22px;">
            <div>
              <span class="sk-eyebrow" style="margin-bottom:2px;">Acuan Resmi · Total 66.673 Pendaftar SNBT 2025</span>
              <h3 style="font-size:22px;" id="skChartTitle">Top 8 Prodi S1 Terfavorit (Acuan SNBT 2025)</h3>
            </div>
            <div style="display:flex;gap:8px;">
              <button type="button" class="sk-tab-btn active" id="skBtnS1" style="padding:7px 14px;font-size:12.5px;">Jenjang S1 (Top 8)</button>
              <button type="button" class="sk-tab-btn" id="skBtnD4" style="padding:7px 14px;font-size:12.5px;">Vokasi D4 (Top 6)</button>
            </div>
          </div>

          <div id="skChartS1">
            
        <div class="sk-bar-row">
          <div class="sk-bar-label">S1 Psikologi</div>
          <div class="sk-bar-track"><div class="sk-bar-fill" style="width:100.0%;"></div></div>
          <div class="sk-bar-val">2.633</div>
        </div>

        <div class="sk-bar-row">
          <div class="sk-bar-label">S1 Manajemen</div>
          <div class="sk-bar-track"><div class="sk-bar-fill" style="width:74.8%;"></div></div>
          <div class="sk-bar-val">1.970</div>
        </div>

        <div class="sk-bar-row">
          <div class="sk-bar-label">S1 Ilmu Hukum</div>
          <div class="sk-bar-track"><div class="sk-bar-fill" style="width:70.0%;"></div></div>
          <div class="sk-bar-val">1.842</div>
        </div>

        <div class="sk-bar-row">
          <div class="sk-bar-label">S1 PGSD</div>
          <div class="sk-bar-track"><div class="sk-bar-fill" style="width:67.3%;"></div></div>
          <div class="sk-bar-val">1.772</div>
        </div>

        <div class="sk-bar-row">
          <div class="sk-bar-label">S1 Ilmu Komunikasi</div>
          <div class="sk-bar-track"><div class="sk-bar-fill" style="width:65.0%;"></div></div>
          <div class="sk-bar-val">1.712</div>
        </div>

        <div class="sk-bar-row">
          <div class="sk-bar-label">S1 Bisnis Digital</div>
          <div class="sk-bar-track"><div class="sk-bar-fill" style="width:61.6%;"></div></div>
          <div class="sk-bar-val">1.621</div>
        </div>

        <div class="sk-bar-row">
          <div class="sk-bar-label">S1 Akuntansi</div>
          <div class="sk-bar-track"><div class="sk-bar-fill" style="width:58.9%;"></div></div>
          <div class="sk-bar-val">1.552</div>
        </div>

        <div class="sk-bar-row">
          <div class="sk-bar-label">S1 Gizi</div>
          <div class="sk-bar-track"><div class="sk-bar-fill" style="width:53.1%;"></div></div>
          <div class="sk-bar-val">1.399</div>
        </div>
          </div>
          <div id="skChartD4" style="display:none;">
            
        <div class="sk-bar-row">
          <div class="sk-bar-label">D4 Administrasi Negara</div>
          <div class="sk-bar-track"><div class="sk-bar-fill" style="width:100.0%;"></div></div>
          <div class="sk-bar-val">4.281</div>
        </div>

        <div class="sk-bar-row">
          <div class="sk-bar-label">D4 Tata Boga</div>
          <div class="sk-bar-track"><div class="sk-bar-fill" style="width:43.1%;"></div></div>
          <div class="sk-bar-val">1.847</div>
        </div>

        <div class="sk-bar-row">
          <div class="sk-bar-label">D4 Teknik Sipil</div>
          <div class="sk-bar-track"><div class="sk-bar-fill" style="width:40.1%;"></div></div>
          <div class="sk-bar-val">1.715</div>
        </div>

        <div class="sk-bar-row">
          <div class="sk-bar-label">D4 Manajemen Informatika</div>
          <div class="sk-bar-track"><div class="sk-bar-fill" style="width:39.0%;"></div></div>
          <div class="sk-bar-val">1.668</div>
        </div>

        <div class="sk-bar-row">
          <div class="sk-bar-label">D4 Produksi Media</div>
          <div class="sk-bar-track"><div class="sk-bar-fill" style="width:25.5%;"></div></div>
          <div class="sk-bar-val">1.090</div>
        </div>

        <div class="sk-bar-row">
          <div class="sk-bar-label">D4 Teknik Mesin</div>
          <div class="sk-bar-track"><div class="sk-bar-fill" style="width:23.1%;"></div></div>
          <div class="sk-bar-val">991</div>
        </div>
          </div>

          <div class="sk-callout" style="margin-top:22px;padding:16px 18px;">
            <p style="font-size:13.5px;">
              <strong>Fun Fact buat Stand Expo:</strong> S1 Keperawatan (984 peminat) dan S1 Kedokteran (767 peminat) sudah menembus Top 20 peminat UNESA, sementara Vokasi D4 makin diburu karena porsi praktik kerja yang kuat. <em>(Data acuan resmi SNBT 2025; selalu cek daya tampung terbaru 2027 di admisi.unesa.ac.id.)</em>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== SECTION 4: UPGRADE MINDSET & FORMAT-R ===== -->
  <section class="sk-section sk-section-alt" id="mindset-formatr">
    <div class="sk-wrap">
      <div class="sk-head">
        <div class="sk-divider"><div class="sk-stem"></div><svg width="22" height="22" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.76 2.69 C9.49 2.21 10.50 2.21 11.23 2.69 C12.52 3.54 13.75 4.08 14.92 4.24 A2.13 2.13 0 0 1 17 6.37 L17 10 C17 13.84 14.36 16.4 11.23 17.84 C10.44 18.21 9.55 18.21 8.76 17.84 C5.63 16.4 3 13.84 3 10 L3 6.37 A2.13 2.13 0 0 1 5.07 4.24 C6.24 4.08 7.48 3.54 8.76 2.69 Z"/><path d="M7.2 10 L8.27 11.02 C8.76 11.49 9.55 11.49 10.04 11.02 L12.8 8.4"/></svg><div class="sk-stem"></div></div>
        <span class="sk-eyebrow">Karakter Mahasiswa &amp; Kebersamaan</span>
        <h2>Upgrade Mindset &amp; Peran FORMAT-R UNESA</h2>
        <p>Gambaran transisi dunia perkuliahan sekaligus peran FORMAT-R sebagai rumah bertumbuh bagi mahasiswa asal Tuban di UNESA.</p>
      </div>

      <div class="sk-table-wrap">
        <table class="sk-table">
          <thead>
            <tr>
              <th>Aspek</th>
              <th>Pola Lama (Siswa SMA)</th>
              <th>Mindset Baru (Civitas Akademika UNESA)</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Cara Belajar</td>
              <td>Menunggu jadwal dan diingatkan guru setiap saat</td>
              <td>Inisiatif mandiri, atur SKS, aktif diskusi, dan manajemen waktu</td>
            </tr>
            <tr>
              <td>Lingkungan Hidup</td>
              <td>Berada di zona nyaman rumah dan lingkaran lama</td>
              <td>Mandiri di perantauan, adaptif, dan membangun relasi positif lintas daerah</td>
            </tr>
            <tr>
              <td>Peran &amp; Kontribusi</td>
              <td>Sekadar penonton kegiatan sekolah</td>
              <td>Aktif berkarya, berorganisasi, dan menjaga nama baik almamater UNESA</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="sk-grid-3">
        <div class="sk-card">
          <span class="sk-tag" style="margin-bottom:8px;">FORMAT-R · Pilar 01</span>
          <h3>Rumah &amp; Solidaritas Tuban</h3>
          <p>Tempat pulang di Surabaya untuk berbagi info kos, perkuliahan, beasiswa, dan saling menguatkan lintas fakultas maupun angkatan.</p>
        </div>
        <div class="sk-card">
          <span class="sk-tag" style="margin-bottom:8px;">FORMAT-R · Pilar 02</span>
          <h3>Ruang Belajar &amp; Kaderisasi</h3>
          <p>Ruang aman belajar organisasi dari nol: kepanitiaan, kepemimpinan, kreativitas desain/PDD, hingga kerja tim lintas karakter.</p>
        </div>
        <div class="sk-card">
          <span class="sk-tag" style="margin-bottom:8px;">FORMAT-R · Pilar 03</span>
          <h3>Jembatan Kontribusi Tuban</h3>
          <p>Menghubungkan mahasiswa UNESA kembali ke daerah asal lewat program nyata, termasuk Sosialisasi Kampus (SOSKAM) dan Expo Campus.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== SECTION 5: PLAYBOOK TOT SOSKAM ===== -->
  <section class="sk-section" id="taktik-soskam">
    <div class="sk-wrap">
      <div class="sk-head">
        <div class="sk-divider"><div class="sk-stem"></div><svg width="22" height="22" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 10 A8 8 0 1 0 18 10 A8 8 0 1 0 2 10 Z"/><path d="M12.38 8.48 L11.30 11.01 A0.55 0.55 0 0 1 11.01 11.30 L8.48 12.38 A0.66 0.66 0 0 1 7.61 11.51 L8.69 8.98 A0.55 0.55 0 0 1 8.98 8.69 L11.51 7.61 A0.66 0.66 0 0 1 12.38 8.48 Z"/></svg><div class="sk-stem"></div></div>
        <span class="sk-eyebrow">Playbook Lapangan Tuban 2027</span>
        <h2>Taktik 2 Medan &amp; Etika Delegasi Soskam</h2>
        <p>Panduan praktis menghadapi dua situasi lapangan utama di Tuban: masuk kelas bersama tim Korwil serta menjaga stand Expo Campus di sekolah.</p>
      </div>

      <h3 class="sk-serif" style="font-size:21px;margin-bottom:16px;">Kenali 4 Kebutuhan Utama Siswa Kelas XII</h3>
      <div class="sk-grid-4" style="margin-bottom:36px;">
        <div class="sk-card" style="padding:20px;">
          <span class="sk-tag" style="margin-bottom:8px;">Kebutuhan 01</span>
          <h4 style="font-size:16.5px;margin-bottom:6px;">Arah Jurusan &amp; Kuliah</h4>
          <p style="font-size:13.5px;">Ceritakan realitas dunia perkuliahan secara jujur dan ringan, bukan sekadar membacakan daftar prodi.</p>
        </div>
        <div class="sk-card" style="padding:20px;">
          <span class="sk-tag" style="margin-bottom:8px;">Kebutuhan 02</span>
          <h4 style="font-size:16.5px;margin-bottom:6px;">Biaya, UKT &amp; Beasiswa</h4>
          <p style="font-size:13.5px;">Tenangkan siswa dengan informasi KIP-Kuliah, golongan UKT proporsional, serta peluang beasiswa kampus.</p>
        </div>
        <div class="sk-card" style="padding:20px;">
          <span class="sk-tag" style="margin-bottom:8px;">Kebutuhan 03</span>
          <h4 style="font-size:16.5px;margin-bottom:6px;">Peluang &amp; Percaya Diri</h4>
          <p style="font-size:13.5px;">Buka wawasan soal beragam pintu UNESA: SNBT, Vokasi D4, Nontes, hingga 11 Jalur Prestasi.</p>
        </div>
        <div class="sk-card" style="padding:20px;">
          <span class="sk-tag" style="margin-bottom:8px;">Kebutuhan 04</span>
          <h4 style="font-size:16.5px;margin-bottom:6px;">Hangat &amp; Anti Kaku</h4>
          <p style="font-size:13.5px;">Hindari ceramah satu arah. Bawa materi secara ekspresif, santai, jujur, dan libatkan siswa berdialog.</p>
        </div>
      </div>

      <div class="sk-grid-2" style="margin-bottom:28px;">
        <div class="sk-card">
          <span class="sk-tag" style="margin-bottom:10px;">Medan 1 · Per Korwil</span>
          <h3>Roadshow Masuk Kelas</h3>
          <ul class="sk-list">
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span><strong>Hook 30 Detik Pertama:</strong> Sapa penuh energi, kenalkan diri sebagai alumni atau anak Tuban, buka dengan sapaan akrab.</span></li>
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span><strong>Alur Padat 15-20 Menit:</strong> Kenalan (2m) -> Fakta UNESA (6m) -> Jalur Masuk (6m) -> Tanya Jawab &amp; Foto (5m).</span></li>
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span><strong>Pembagian Peran Tim:</strong> Tetapkan jelas pemateri utama, operator slide, penjaga waktu, dan tim PDD.</span></li>
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span><strong>Kontak Mata &amp; Mobilitas:</strong> Jangan terpaku di balik podium; bergerak mendekat ke area bangku siswa.</span></li>
          </ul>
        </div>
        <div class="sk-card">
          <span class="sk-tag gold" style="margin-bottom:10px;">Medan 2 · Sekolah Masing-Masing</span>
          <h3>Jaga Stand Expo Campus</h3>
          <ul class="sk-list">
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span><strong>Jemput Bola &amp; Proaktif:</strong> Berdiri ramah menyambut pengunjung. Hindari bermain ponsel atau mengobrol sendiri di balik meja.</span></li>
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span><strong>Pitch 30 Detik Berbasis Minat:</strong> Gali minat siswa lebih dulu, lalu hubungkan langsung dengan prodi dan jalur masuk UNESA.</span></li>
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span><strong>Media Visual Siap Pakai:</strong> Siapkan brosur, QR admisi, atau halaman web ini di HP/tablet agar siswa tertarik singgah.</span></li>
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span><strong>Tindak Lanjut Informasi:</strong> Arahkan siswa memfoto link <code>admisi.unesa.ac.id</code> dan mengikuti IG FORMAT-R.</span></li>
          </ul>
        </div>
      </div>

      <div class="sk-grid-2">
        <div class="sk-do-card">
          <div class="sk-pill-head ok"><svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M11.30 2.78 L12.23 3.44 C12.55 3.66 12.67 3.71 13.05 3.77 L14.17 3.97 C15.52 4.21 15.78 4.47 16.02 5.82 L16.22 6.94 C16.28 7.32 16.33 7.44 16.56 7.76 L17.21 8.69 C18 9.81 18 10.18 17.21 11.30 L16.56 12.23 C16.33 12.55 16.28 12.67 16.22 13.05 L16.02 14.17 C15.78 15.52 15.52 15.78 14.17 16.02 L13.05 16.22 C12.67 16.28 12.55 16.33 12.23 16.56 L11.30 17.21 C10.18 18 9.81 18 8.69 17.21 L7.76 16.56 C7.44 16.33 7.32 16.28 6.94 16.22 L5.82 16.02 C4.47 15.78 4.21 15.52 3.97 14.17 L3.77 13.05 C3.71 12.67 3.66 12.55 3.44 12.23 L2.78 11.30 C2 10.18 2 9.81 2.78 8.69 L3.44 7.76 C3.66 7.44 3.71 7.32 3.77 6.94 L3.97 5.82 C4.21 4.47 4.47 4.21 5.82 3.97 L6.94 3.77 C7.32 3.71 7.44 3.66 7.76 3.44 L8.69 2.78 C9.81 2 10.18 2 11.30 2.78 Z"/><path d="M7.11 10 L8.26 11.15 C8.79 11.67 9.63 11.67 10.15 11.15 L12.88 8.42"/></svg> Wajib Dilakukan (Do&rsquo;s)</div>
          <ul class="sk-list">
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span><strong>Rapi &amp; Tepat Waktu:</strong> Kenakan jas almamater rapi dan bersikap santun kepada guru BK maupun pihak sekolah.</span></li>
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span><strong>Komunikasi Dua Arah:</strong> Simak setiap pertanyaan siswa sampai tuntas tanpa memotong.</span></li>
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span><strong>Jujur &amp; Objektif:</strong> Sampaikan keunggulan UNESA secara faktual tanpa merendahkan kampus lain.</span></li>
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg> <span><strong>Rujuk Sumber Resmi:</strong> Jika detail teknis belum hafal, langsung arahkan ke <code>admisi.unesa.ac.id</code>.</span></li>
          </ul>
        </div>
        <div class="sk-dont-card">
          <div class="sk-pill-head no"><svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M11.30 2.78 L12.23 3.44 C12.55 3.66 12.67 3.71 13.05 3.77 L14.17 3.97 C15.52 4.21 15.78 4.47 16.02 5.82 L16.22 6.94 C16.28 7.32 16.33 7.44 16.56 7.76 L17.21 8.69 C18 9.81 18 10.18 17.21 11.30 L16.56 12.23 C16.33 12.55 16.28 12.67 16.22 13.05 L16.02 14.17 C15.78 15.52 15.52 15.78 14.17 16.02 L13.05 16.22 C12.67 16.28 12.55 16.33 12.23 16.56 L11.30 17.21 C10.18 18 9.81 18 8.69 17.21 L7.76 16.56 C7.44 16.33 7.32 16.28 6.94 16.22 L5.82 16.02 C4.47 15.78 4.21 15.52 3.97 14.17 L3.77 13.05 C3.71 12.67 3.66 12.55 3.44 12.23 L2.78 11.30 C2 10.18 2 9.81 2.78 8.69 L3.44 7.76 C3.66 7.44 3.71 7.32 3.77 6.94 L3.97 5.82 C4.21 4.47 4.47 4.21 5.82 3.97 L6.94 3.77 C7.32 3.71 7.44 3.66 7.76 3.44 L8.69 2.78 C9.81 2 10.18 2 11.30 2.78 Z"/><path d="M7.90 7.90 L12.09 12.09 M12.09 7.90 L7.90 12.09"/></svg> Hindari Total (Don&rsquo;ts)</div>
          <ul class="sk-list">
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4.8 4.8 L15.2 15.2 M15.2 4.8 L4.8 15.2"/></svg> <span><strong>Dilarang Mengarang Data:</strong> Jangan menebak nominal UKT, daya tampung 2027, atau skor UTBK aman.</span></li>
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4.8 4.8 L15.2 15.2 M15.2 4.8 L4.8 15.2"/></svg> <span><strong>Memunggungi Audiens:</strong> Terpaku membaca teks panjang di layar proyektor terus-menerus.</span></li>
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4.8 4.8 L15.2 15.2 M15.2 4.8 L4.8 15.2"/></svg> <span><strong>Merendahkan Kampus Lain:</strong> Membandingkan PTN/PTS lain secara negatif merusak citra delegasi.</span></li>
            <li><svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4.8 4.8 L15.2 15.2 M15.2 4.8 L4.8 15.2"/></svg> <span><strong>Pasif di Stand Expo:</strong> Bermain ponsel, duduk lesu, atau asyik sendiri saat siswa melintas.</span></li>
          </ul>
        </div>
      </div>

      <div class="sk-callout">
        <div>
          <h4>Prinsip Penyelamat Saat Ditanya Hal Teknis yang Belum Hafal</h4>
          <p style="font-family:'Fraunces',Georgia,serif;font-size:16.5px;color:var(--sk-navy);margin-top:4px;">
            &ldquo;Pertanyaan bagus! Biar infonya akurat, yuk kita cek bersama di admisi.unesa.ac.id atau nanti kakak bantu carikan jawabannya ya!&rdquo;
          </p>
        </div>
        <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-copy-btn" data-copy="Pertanyaan bagus! Biar infonya akurat, yuk kita cek bersama di admisi.unesa.ac.id atau nanti kakak bantu carikan jawabannya ya!">
          <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><mask id="hl-copy-0" maskUnits="userSpaceOnUse" x="0" y="0" stroke="none"><rect fill="#fff"/><path d="M11.65 7 L12.35 7 C17.17 7 18 7.66 18 11.65 L18 12.35 C18 17.17 17.17 18 12.35 18 L11.65 18 C7.66 18 7 17.17 7 12.35 L7 11.65 C7 7.66 7.66 7 11.65 7 Z" fill="#000" stroke="#000" stroke-width="4.75" stroke-linejoin="round"/></mask><g mask="url(#hl-copy-0)"><path d="M7.65 2 L8.35 2 C12.34 2 13 2.82 13 7.65 L13 8.35 C13 12.34 12.34 13 8.35 13 L7.65 13 C2.82 13 2 12.34 2 8.35 L2 7.65 C2 2.82 2.82 2 7.65 2 Z"/></g><path d="M11.65 7 L12.35 7 C17.17 7 18 7.66 18 11.65 L18 12.35 C18 17.17 17.17 18 12.35 18 L11.65 18 C7.66 18 7 17.17 7 12.35 L7 11.65 C7 7.66 7.66 7 11.65 7 Z"/></svg>
          <span>Salin Kalimat</span>
        </button>
      </div>
    </div>
  </section>

  <!-- ===== SECTION 6: CHEAT SHEET 5 FAQ MAUT ===== -->
  <section class="sk-section sk-section-alt" id="faq-maut">
    <div class="sk-wrap">
      <div class="sk-head">
        <div class="sk-divider"><div class="sk-stem"></div><svg width="22" height="22" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2.83 13.38 A7.92 7.92 0 1 1 6.61 17.16 L3.16 18.03 A0.92 0.92 0 0 1 1.96 16.83 Z"/></svg><div class="sk-stem"></div></div>
        <span class="sk-eyebrow">Contekan Lapangan Siap Pakai</span>
        <h2>&ldquo;Cheat Sheet&rdquo; 5 FAQ Maut Anak SMA</h2>
        <p>Lima pertanyaan yang hampir selalu muncul saat Roadshow Kelas dan jaga Stand Expo Campus. Klik untuk melihat jawaban dan salin langsung bila perlu.</p>
      </div>

      <div class="sk-faq-list" id="skFaqList">
        
        <div class="sk-faq-item open">
          <button type="button" class="sk-faq-q" aria-expanded="true">
            <span class="sk-faq-q-left">
              <span class="sk-faq-num">Q1</span>
              <span>&ldquo;UNESA bukannya cuma buat jadi guru ya?&rdquo;</span>
            </span>
            <span class="sk-faq-chev"><svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5.32 7.66 L8.52 10.86 C9.34 11.68 10.65 11.68 11.47 10.86 L14.68 7.66"/></svg></span>
          </button>
          <div class="sk-faq-a">
            <p>Kini UNESA adalah PTN-BH Terakreditasi Unggul dengan 12 Fakultas: ada Kedokteran, Hukum, Psikologi, Teknik, Bisnis Digital, Ilmu Komunikasi, hingga Ketahanan Pangan!</p>
            <div class="sk-faq-tools">
              <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-copy-btn" data-copy="UNESA bukannya cuma buat jadi guru ya? -> Kini UNESA adalah PTN-BH Terakreditasi Unggul dengan 12 Fakultas: ada Kedokteran, Hukum, Psikologi, Teknik, Bisnis Digital, Ilmu Komunikasi, hingga Ketahanan Pangan!">
                <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><mask id="hl-copy-0" maskUnits="userSpaceOnUse" x="0" y="0" stroke="none"><rect fill="#fff"/><path d="M11.65 7 L12.35 7 C17.17 7 18 7.66 18 11.65 L18 12.35 C18 17.17 17.17 18 12.35 18 L11.65 18 C7.66 18 7 17.17 7 12.35 L7 11.65 C7 7.66 7.66 7 11.65 7 Z" fill="#000" stroke="#000" stroke-width="4.75" stroke-linejoin="round"/></mask><g mask="url(#hl-copy-0)"><path d="M7.65 2 L8.35 2 C12.34 2 13 2.82 13 7.65 L13 8.35 C13 12.34 12.34 13 8.35 13 L7.65 13 C2.82 13 2 12.34 2 8.35 L2 7.65 C2 2.82 2.82 2 7.65 2 Z"/></g><path d="M11.65 7 L12.35 7 C17.17 7 18 7.66 18 11.65 L18 12.35 C18 17.17 17.17 18 12.35 18 L11.65 18 C7.66 18 7 17.17 7 12.35 L7 11.65 C7 7.66 7.66 7 11.65 7 Z"/></svg> <span>Salin Jawaban</span>
              </button>
            </div>
          </div>
        </div>

        <div class="sk-faq-item">
          <button type="button" class="sk-faq-q" aria-expanded="false">
            <span class="sk-faq-q-left">
              <span class="sk-faq-num">Q2</span>
              <span>&ldquo;Biayanya mahal gak? Ada KIP-K atau beasiswa?&rdquo;</span>
            </span>
            <span class="sk-faq-chev"><svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5.32 7.66 L8.52 10.86 C9.34 11.68 10.65 11.68 11.47 10.86 L14.68 7.66"/></svg></span>
          </button>
          <div class="sk-faq-a">
            <p>UKT ditetapkan proporsional sesuai kondisi ekonomi keluarga. UNESA terbuka penuh untuk KIP-Kuliah serta banyak pilihan beasiswa pemerintah, swasta, dan prestasi.</p>
            <div class="sk-faq-tools">
              <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-copy-btn" data-copy="Biayanya mahal gak? Ada KIP-K atau beasiswa? -> UKT ditetapkan proporsional sesuai kondisi ekonomi keluarga. UNESA terbuka penuh untuk KIP-Kuliah serta banyak pilihan beasiswa pemerintah, swasta, dan prestasi.">
                <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><mask id="hl-copy-0" maskUnits="userSpaceOnUse" x="0" y="0" stroke="none"><rect fill="#fff"/><path d="M11.65 7 L12.35 7 C17.17 7 18 7.66 18 11.65 L18 12.35 C18 17.17 17.17 18 12.35 18 L11.65 18 C7.66 18 7 17.17 7 12.35 L7 11.65 C7 7.66 7.66 7 11.65 7 Z" fill="#000" stroke="#000" stroke-width="4.75" stroke-linejoin="round"/></mask><g mask="url(#hl-copy-0)"><path d="M7.65 2 L8.35 2 C12.34 2 13 2.82 13 7.65 L13 8.35 C13 12.34 12.34 13 8.35 13 L7.65 13 C2.82 13 2 12.34 2 8.35 L2 7.65 C2 2.82 2.82 2 7.65 2 Z"/></g><path d="M11.65 7 L12.35 7 C17.17 7 18 7.66 18 11.65 L18 12.35 C18 17.17 17.17 18 12.35 18 L11.65 18 C7.66 18 7 17.17 7 12.35 L7 11.65 C7 7.66 7.66 7 11.65 7 Z"/></svg> <span>Salin Jawaban</span>
              </button>
            </div>
          </div>
        </div>

        <div class="sk-faq-item">
          <button type="button" class="sk-faq-q" aria-expanded="false">
            <span class="sk-faq-q-left">
              <span class="sk-faq-num">Q3</span>
              <span>&ldquo;Nilai raporku biasa saja, masih ada peluang lolos?&rdquo;</span>
            </span>
            <span class="sk-faq-chev"><svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5.32 7.66 L8.52 10.86 C9.34 11.68 10.65 11.68 11.47 10.86 L14.68 7.66"/></svg></span>
          </button>
          <div class="sk-faq-a">
            <p>Sangat ada! Selain SNBP dan SNBT, tersedia Vokasi D4, Mandiri Nontes UTBK, TMUBK, serta 11 Jalur Prestasi (OSIS, olahraga, seni, tahfidz, pesantren, dan lainnya).</p>
            <div class="sk-faq-tools">
              <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-copy-btn" data-copy="Nilai raporku biasa saja, masih ada peluang lolos? -> Sangat ada! Selain SNBP dan SNBT, tersedia Vokasi D4, Mandiri Nontes UTBK, TMUBK, serta 11 Jalur Prestasi (OSIS, olahraga, seni, tahfidz, pesantren, dan lainnya).">
                <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><mask id="hl-copy-0" maskUnits="userSpaceOnUse" x="0" y="0" stroke="none"><rect fill="#fff"/><path d="M11.65 7 L12.35 7 C17.17 7 18 7.66 18 11.65 L18 12.35 C18 17.17 17.17 18 12.35 18 L11.65 18 C7.66 18 7 17.17 7 12.35 L7 11.65 C7 7.66 7.66 7 11.65 7 Z" fill="#000" stroke="#000" stroke-width="4.75" stroke-linejoin="round"/></mask><g mask="url(#hl-copy-0)"><path d="M7.65 2 L8.35 2 C12.34 2 13 2.82 13 7.65 L13 8.35 C13 12.34 12.34 13 8.35 13 L7.65 13 C2.82 13 2 12.34 2 8.35 L2 7.65 C2 2.82 2.82 2 7.65 2 Z"/></g><path d="M11.65 7 L12.35 7 C17.17 7 18 7.66 18 11.65 L18 12.35 C18 17.17 17.17 18 12.35 18 L11.65 18 C7.66 18 7 17.17 7 12.35 L7 11.65 C7 7.66 7.66 7 11.65 7 Z"/></svg> <span>Salin Jawaban</span>
              </button>
            </div>
          </div>
        </div>

        <div class="sk-faq-item">
          <button type="button" class="sk-faq-q" aria-expanded="false">
            <span class="sk-faq-q-left">
              <span class="sk-faq-num">Q4</span>
              <span>&ldquo;Lokasi kampus UNESA jauh dari pusat kota?&rdquo;</span>
            </span>
            <span class="sk-faq-chev"><svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5.32 7.66 L8.52 10.86 C9.34 11.68 10.65 11.68 11.47 10.86 L14.68 7.66"/></svg></span>
          </button>
          <div class="sk-faq-a">
            <p>UNESA memiliki 5 lokasi kampus: Ketintang dekat tengah kota dan Stasiun Wonokromo, Lidah Wetan di Surabaya Barat, Mustopo, Gedangan, hingga Kampus 5 PSDKU di Magetan.</p>
            <div class="sk-faq-tools">
              <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-copy-btn" data-copy="Lokasi kampus UNESA jauh dari pusat kota? -> UNESA memiliki 5 lokasi kampus: Ketintang dekat tengah kota dan Stasiun Wonokromo, Lidah Wetan di Surabaya Barat, Mustopo, Gedangan, hingga Kampus 5 PSDKU di Magetan.">
                <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><mask id="hl-copy-0" maskUnits="userSpaceOnUse" x="0" y="0" stroke="none"><rect fill="#fff"/><path d="M11.65 7 L12.35 7 C17.17 7 18 7.66 18 11.65 L18 12.35 C18 17.17 17.17 18 12.35 18 L11.65 18 C7.66 18 7 17.17 7 12.35 L7 11.65 C7 7.66 7.66 7 11.65 7 Z" fill="#000" stroke="#000" stroke-width="4.75" stroke-linejoin="round"/></mask><g mask="url(#hl-copy-0)"><path d="M7.65 2 L8.35 2 C12.34 2 13 2.82 13 7.65 L13 8.35 C13 12.34 12.34 13 8.35 13 L7.65 13 C2.82 13 2 12.34 2 8.35 L2 7.65 C2 2.82 2.82 2 7.65 2 Z"/></g><path d="M11.65 7 L12.35 7 C17.17 7 18 7.66 18 11.65 L18 12.35 C18 17.17 17.17 18 12.35 18 L11.65 18 C7.66 18 7 17.17 7 12.35 L7 11.65 C7 7.66 7.66 7 11.65 7 Z"/></svg> <span>Salin Jawaban</span>
              </button>
            </div>
          </div>
        </div>

        <div class="sk-faq-item">
          <button type="button" class="sk-faq-q" aria-expanded="false">
            <span class="sk-faq-q-left">
              <span class="sk-faq-num">Q5</span>
              <span>&ldquo;Apa bedanya S1 dan D4 Vokasi di UNESA?&rdquo;</span>
            </span>
            <span class="sk-faq-chev"><svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5.32 7.66 L8.52 10.86 C9.34 11.68 10.65 11.68 11.47 10.86 L14.68 7.66"/></svg></span>
          </button>
          <div class="sk-faq-a">
            <p>Sama-sama setara sarjana (gelar S.Tr., masa studi 4 tahun). Bedanya, D4 Vokasi memiliki porsi praktik lapangan yang jauh lebih dominan agar lulusan langsung siap kerja.</p>
            <div class="sk-faq-tools">
              <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-copy-btn" data-copy="Apa bedanya S1 dan D4 Vokasi di UNESA? -> Sama-sama setara sarjana (gelar S.Tr., masa studi 4 tahun). Bedanya, D4 Vokasi memiliki porsi praktik lapangan yang jauh lebih dominan agar lulusan langsung siap kerja.">
                <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><mask id="hl-copy-0" maskUnits="userSpaceOnUse" x="0" y="0" stroke="none"><rect fill="#fff"/><path d="M11.65 7 L12.35 7 C17.17 7 18 7.66 18 11.65 L18 12.35 C18 17.17 17.17 18 12.35 18 L11.65 18 C7.66 18 7 17.17 7 12.35 L7 11.65 C7 7.66 7.66 7 11.65 7 Z" fill="#000" stroke="#000" stroke-width="4.75" stroke-linejoin="round"/></mask><g mask="url(#hl-copy-0)"><path d="M7.65 2 L8.35 2 C12.34 2 13 2.82 13 7.65 L13 8.35 C13 12.34 12.34 13 8.35 13 L7.65 13 C2.82 13 2 12.34 2 8.35 L2 7.65 C2 2.82 2.82 2 7.65 2 Z"/></g><path d="M11.65 7 L12.35 7 C17.17 7 18 7.66 18 11.65 L18 12.35 C18 17.17 17.17 18 12.35 18 L11.65 18 C7.66 18 7 17.17 7 12.35 L7 11.65 C7 7.66 7.66 7 11.65 7 Z"/></svg> <span>Salin Jawaban</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== SECTION 7: PUSTAKA DOKUMEN & KANAL RESMI UNESA ===== -->
  <section class="sk-section" id="pustaka-resmi">
    <div class="sk-wrap">
      <div class="sk-head">
        <div class="sk-divider"><div class="sk-stem"></div><svg width="22" height="22" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.95 11.61 L6.77 8.79 A3.13 3.13 0 0 1 11.21 8.79 L11.21 8.79 A3.13 3.13 0 0 1 11.21 13.22 L8.38 16.04 A3.13 3.13 0 0 1 3.95 16.04 L3.95 16.04 A3.13 3.13 0 0 1 3.95 11.61 Z"/><path d="M8.79 6.77 L11.61 3.95 A3.13 3.13 0 0 1 16.04 3.95 L16.04 3.95 A3.13 3.13 0 0 1 16.04 8.38 L13.22 11.21 A3.13 3.13 0 0 1 8.79 11.21 L8.79 11.21 A3.13 3.13 0 0 1 8.79 6.77 Z"/></svg><div class="sk-stem"></div></div>
        <span class="sk-eyebrow">Pustaka Materi &amp; Referensi Humas UNESA</span>
        <h2>Slide Materi 2027, Brosur &amp; Kanal Resmi UNESA</h2>
        <p>Kumpulan file presentasi Soskam 2027, brosur resmi PMB/Humas UNESA, dan tautan rujukan terverifikasi yang bisa langsung dibuka di lokasi kegiatan.</p>
      </div>

      <div class="sk-res-grid">
        @forelse($series as $item)
          @php($m = $item->latest)
          <div class="sk-res-item">
            <a href="{{ $m->url }}" target="_blank" rel="noopener noreferrer" class="sk-res-card {{ $m->is_main ? 'featured' : '' }}">
              <div>
                <span class="sk-tag">{{ $m->category ?: 'Materi' }}</span>
                <h4>{{ $m->title }} <span class="sk-year">{{ $m->year }}</span></h4>
                @if($m->description)<p>{{ $m->description }}</p>@endif
                <p class="sk-res-meta">Terbaru · {{ $m->year }} · diperbarui {{ $m->updated_at->translatedFormat('d M Y') }}@if($m->file_size_label) · {{ $m->file_size_label }}@endif</p>
              </div>
              <span class="sk-res-link">{{ $m->is_uploaded ? 'Buka / Unduh File' : 'Buka Tautan' }} <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg></span>
            </a>
            @if($item->history->isNotEmpty())
              <details class="sk-hist">
                <summary>Riwayat versi ({{ $item->history->count() }})</summary>
                <ul>
                  @foreach($item->history as $old)
                    <li>
                      <a href="{{ $old->url }}" target="_blank" rel="noopener noreferrer">Versi {{ $old->year }}</a>
                      <span>diunggah {{ $old->created_at->translatedFormat('d M Y') }} &middot; bukan versi terbaru</span>
                    </li>
                  @endforeach
                </ul>
              </details>
            @endif
          </div>
        @empty
          <p style="grid-column:1/-1;color:var(--sk-navy-soft);">Materi belum tersedia. Silakan cek kembali nanti.</p>
        @endforelse
      </div>

      <div style="margin-top:44px;margin-bottom:16px;">
        <span class="sk-eyebrow">Boleh Disimpan untuk Pegangan Lapangan</span>
        <h3 class="sk-serif" style="font-size:24px;">Kanal Resmi Admisi UNESA &amp; FORMAT-R</h3>
      </div>

      <div class="sk-channel-grid">
        <a href="https://admisi.unesa.ac.id/" target="_blank" rel="noopener noreferrer" class="sk-channel-card">
          <div class="sk-channel-meta">
            <div class="sk-channel-ico"><svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 10 A8 8 0 1 0 18 10 A8 8 0 1 0 2 10 Z"/><path d="M10 2 C6.57 5.14 6.57 14.85 10 18 C13.42 14.85 13.42 5.14 10 2"/><path d="M2 10 L18 10"/></svg></div>
            <div>
              <div class="sk-channel-lbl">Portal Admisi Resmi</div>
              <div class="sk-channel-val">admisi.unesa.ac.id</div>
            </div>
          </div>
          <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
        </a>
        <a href="https://goldenticket.unesa.ac.id/" target="_blank" rel="noopener noreferrer" class="sk-channel-card">
          <div class="sk-channel-meta">
            <div class="sk-channel-ico"><svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6.05 3 L13.94 3 A1.03 1.03 0 0 1 15 3.57 L15 7.05 A4.90 4.90 0 0 1 5 7.05 L5 3.57 A1.03 1.03 0 0 1 6.05 3 Z"/><path d="M5 4 L3.71 4 A1.80 1.80 0 0 0 1.90 5.78 C1.90 7.62 3.24 9.09 5.6 9.35 M15 4 L16.29 4 A1.80 1.80 0 0 1 18.09 5.78 C18.09 7.62 16.75 9.09 14.4 9.35"/><path d="M10 11.90 L10 17 M6.31 17 L13.68 17"/></svg></div>
            <div>
              <div class="sk-channel-lbl">Portal Golden Ticket</div>
              <div class="sk-channel-val">goldenticket.unesa.ac.id</div>
            </div>
          </div>
          <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
        </a>
        <a href="https://www.unesa.ac.id/" target="_blank" rel="noopener noreferrer" class="sk-channel-card">
          <div class="sk-channel-meta">
            <div class="sk-channel-ico"><svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.48 2 L11.51 2 C15.36 2 16 2.64 16 6.47 L16 13.20 C16 17.31 15.36 18 11.51 18 L8.48 18 C4.63 18 4 17.31 4 13.20 L4 6.47 C4 2.64 4.63 2 8.48 2 Z"/><path d="M7.42 6 L8.73 6 M11.26 6 L12.57 6 M7.42 9 L8.73 9 M11.26 9 L12.57 9"/><path d="M9 18 L9 14.90 A1.33 1.33 0 0 1 11 14.90 L11 18"/></svg></div>
            <div>
              <div class="sk-channel-lbl">Website Utama &amp; IUP</div>
              <div class="sk-channel-val">unesa.ac.id · ia.unesa.ac.id</div>
            </div>
          </div>
          <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
        </a>
        <a href="https://wa.me/6282229115563" target="_blank" rel="noopener noreferrer" class="sk-channel-card">
          <div class="sk-channel-meta">
            <div class="sk-channel-ico"><svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5.80 2 C6.46 2 7.02 2.38 7.24 2.99 L8.23 5.69 C8.45 6.30 8.29 6.96 7.79 7.40 L6.57 8.45 C7.62 10.71 9.28 12.37 11.54 13.42 L12.59 12.20 C13.03 11.71 13.69 11.54 14.30 11.76 L17.00 12.75 C17.61 12.97 18 13.53 18 14.19 L18 15.79 C18 17.00 17.00 18 15.79 18 C8.34 18 2 11.65 2 4.20 C2 2.99 2.99 2 4.20 2 Z"/></svg></div>
            <div>
              <div class="sk-channel-lbl">WA Call Center &amp; Telp</div>
              <div class="sk-channel-val">+62 822-2911-5563</div>
            </div>
          </div>
          <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
        </a>
        <a href="mailto:info@unesa.ac.id" class="sk-channel-card">
          <div class="sk-channel-meta">
            <div class="sk-channel-ico"><svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7.78 4 L12.21 4 C17.17 4 18 4.77 18 9.42 L18 10.57 C18 15.23 17.17 16 12.21 16 L7.78 16 C2.82 16 2 15.23 2 10.57 L2 9.42 C2 4.77 2.82 4 7.78 4 Z"/><path d="M5.73 8 L9.24 10.26 A1.33 1.33 0 0 0 10.75 10.26 L14.26 8"/></svg></div>
            <div>
              <div class="sk-channel-lbl">Email Resmi Kampus</div>
              <div class="sk-channel-val">info@unesa.ac.id</div>
            </div>
          </div>
          <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
        </a>
        <a href="https://www.instagram.com/formatrunesaofficial" target="_blank" rel="noopener noreferrer" class="sk-channel-card">
          <div class="sk-channel-meta">
            <div class="sk-channel-ico"><svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M11.44 4.17 L12.69 6.75 A0.87 0.87 0 0 0 13.35 7.23 L16.19 7.62 A1.61 1.61 0 0 1 17.08 10.38 L15.02 12.36 A0.87 0.87 0 0 0 14.77 13.14 L15.27 15.95 A1.61 1.61 0 0 1 12.93 17.66 L10.41 16.31 A0.87 0.87 0 0 0 9.58 16.31 L7.06 17.66 A1.61 1.61 0 0 1 4.72 15.95 L5.22 13.14 A0.87 0.87 0 0 0 4.97 12.36 L2.91 10.38 A1.61 1.61 0 0 1 3.80 7.62 L6.64 7.23 A0.87 0.87 0 0 0 7.30 6.75 L8.55 4.17 A1.61 1.61 0 0 1 11.44 4.17 Z"/></svg></div>
            <div>
              <div class="sk-channel-lbl">Media Sosial Resmi</div>
              <div class="sk-channel-val">@Official_Unesa · @formatrunesaofficial</div>
            </div>
          </div>
          <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
        </a>
      </div>
    </div>
  </section>

  <!-- ===== CLOSING CTA STRIP (identik .cta-strip /event/*) ===== -->
  <section style="padding: 12px 0 48px;">
    <div class="sk-wrap">
      <div class="sk-cta-strip">
        <div class="sk-cta-credit">
          <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 2 Q11.2 8.8 18 10 Q11.2 11.2 10 18 Q8.8 11.2 2 10 Q8.8 8.8 10 2 Z"/></svg>
          <span>Panduan Soskam FORMAT-R UNESA 2027</span>
        </div>
        <h2>&ldquo;Kalian bukan lagi sekadar mahasiswa baru, tapi kalian adalah wajah UNESA dan kebanggaan Ronggolawe di sekolah asal kalian.&rdquo;</h2>
        <p>Bagikan halaman ini ke grup Korwil, panitia Soskam, atau adik kelas SMA/SMK/MA Tuban sebagai pegangan informasi resmi UNESA.</p>
        <div class="sk-actions">
          @if($mainMaterial && $mainMaterial->url)
<a href="{{ $mainMaterial->url }}" target="_blank" rel="noopener noreferrer" class="sk-btn sk-btn-primary">
            <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M11.10 2 L7.87 2 C4.55 2 4 2.59 4 6.16 L4 13.35 C4 17.34 4.68 18 8.8 18 L11.58 18 C15.37 18 16 17.34 16 13.35 L16 7.55 A1.5 1.5 0 0 0 15.58 6.51 L12.17 2.48 A1.5 1.5 0 0 0 11.10 2 Z"/><path d="M12 2.55 L12 4.77 A2 2 0 0 0 13.88 7 L15.52 7"/><path d="M7.61 11 L12.70 11 M7.61 14 L10.71 14"/></svg>
            <span>Buka Slide Materi {{ $mainMaterial->year }}</span>
          </a>
@endif
          <button type="button" class="sk-btn sk-btn-ghost" id="skShareBtnBottom">
            <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 3.32 L10 11.88 M6 6.32 L8.38 3.98 C9.27 3.10 10.72 3.10 11.61 3.98 L14 6.32"/><path d="M6.85 8 L5.42 8 C4.20 8 4 8.19 4 9.38 L4 13 C4 17.29 4.73 18 9.14 18 L10.85 18 C15.27 18 16 17.29 16 13 L16 9.38 C16 8.19 15.79 8 14.57 8 L13.14 8"/></svg>
            <span>Salin Link Panduan</span>
          </button>
          <a href="https://linktr.ee/humasunesa" target="_blank" rel="noopener noreferrer" class="sk-btn sk-btn-ghost">
            <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
            <span>Linktree Humas UNESA</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <div class="sk-toast" id="skToast" role="status" aria-live="polite">
    <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84"/></svg>
    <span id="skToastText">Tersalin ke clipboard</span>
  </div>
</div>


<script>

(function () {
  'use strict';
  var root = document.querySelector('.soskam-page');
  if (!root) return;

  var toastEl = document.getElementById('skToast');
  var toastText = document.getElementById('skToastText');
  var toastTimer = null;

  function showToast(msg) {
    if (!toastEl || !toastText) return;
    toastText.textContent = msg;
    toastEl.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      toastEl.classList.remove('show');
    }, 2400);
  }

  function copyText(text, successMsg) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(function () {
        showToast(successMsg);
      }).catch(function () {
        fallbackCopy(text, successMsg);
      });
    } else {
      fallbackCopy(text, successMsg);
    }
  }

  function fallbackCopy(text, successMsg) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); showToast(successMsg); } catch (e) {}
    document.body.removeChild(ta);
  }

  // Share button
  ['skShareBtn', 'skShareBtnBottom'].forEach(function (id) {
    var btn = document.getElementById(id);
    if (!btn) return;
    btn.addEventListener('click', function () {
      copyText(window.location.href, 'Link halaman berhasil disalin');
    });
  });

  // Copy helper buttons (FAQ & Kalimat Penyelamat)
  root.querySelectorAll('.sk-copy-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var text = btn.getAttribute('data-copy') || '';
      copyText(text, 'Teks berhasil disalin ke clipboard');
    });
  });

  // Campus filter (12 Fakultas & 5 Kampus)
  var filterWrap = document.getElementById('skCampusFilter');
  if (filterWrap) {
    var filterBtns = filterWrap.querySelectorAll('.sk-tab-btn');
    var facCards = root.querySelectorAll('#skFacGrid .sk-fac-card');
    var campusCards = root.querySelectorAll('#skCampusGrid .sk-campus-card');

    filterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var f = btn.getAttribute('data-filter');
        filterBtns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');

        var shown = 0;
        facCards.forEach(function (card) {
          var match = (f === 'all') || card.getAttribute('data-campus').split(' ').indexOf(f) !== -1;
          card.classList.toggle('is-hidden', !match);
          if (match) shown++;
        });
        var emptyMsg = document.getElementById('skFacEmpty');
        if (emptyMsg) emptyMsg.hidden = shown > 0;
        campusCards.forEach(function (card) {
          var match = (f === 'all') || card.getAttribute('data-campus').split(' ').indexOf(f) !== -1;
          card.classList.toggle('is-hidden', !match);
        });
      });
    });
  }

  // SPMB Tabs
  var spmbWrap = document.getElementById('skSpmbTabs');
  if (spmbWrap) {
    var tabBtns = spmbWrap.querySelectorAll('.sk-tab-btn');
    var panels = root.querySelectorAll('.sk-tab-panel');
    tabBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var targetId = btn.getAttribute('data-tab');
        tabBtns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        panels.forEach(function (p) {
          p.classList.toggle('active', p.id === targetId);
        });
      });
    });
  }

  // SNBT S1 vs D4 toggle
  var btnS1 = document.getElementById('skBtnS1');
  var btnD4 = document.getElementById('skBtnD4');
  var chartS1 = document.getElementById('skChartS1');
  var chartD4 = document.getElementById('skChartD4');
  var chartTitle = document.getElementById('skChartTitle');
  if (btnS1 && btnD4 && chartS1 && chartD4) {
    btnS1.addEventListener('click', function () {
      btnS1.classList.add('active');
      btnD4.classList.remove('active');
      chartS1.style.display = 'block';
      chartD4.style.display = 'none';
      if (chartTitle) chartTitle.textContent = 'Top 8 Prodi S1 Terfavorit (Acuan SNBT 2025)';
    });
    btnD4.addEventListener('click', function () {
      btnD4.classList.add('active');
      btnS1.classList.remove('active');
      chartD4.style.display = 'block';
      chartS1.style.display = 'none';
      if (chartTitle) chartTitle.textContent = 'Top 6 Vokasi D4 Terfavorit (Acuan SNBT 2025)';
    });
  }

  // FAQ Accordion
  root.querySelectorAll('.sk-faq-q').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('.sk-faq-item');
      var isOpen = item.classList.contains('open');
      item.classList.toggle('open', !isOpen);
      btn.setAttribute('aria-expanded', String(!isOpen));
    });
  });

  // Subnav active state on scroll
  var subLinks = Array.from(root.querySelectorAll('.sk-subnav a'));
  var sections = subLinks.map(function (a) {
    return document.querySelector(a.getAttribute('href'));
  }).filter(Boolean);

  function updateActiveNav() {
    var scrollPos = window.scrollY + 170;
    var currentId = sections.length ? sections[0].id : '';
    sections.forEach(function (sec) {
      if (sec.offsetTop <= scrollPos) currentId = sec.id;
    });
    subLinks.forEach(function (a) {
      a.classList.toggle('active', a.getAttribute('href') === '#' + currentId);
    });
  }
  window.addEventListener('scroll', updateActiveNav, { passive: true });
  updateActiveNav();
})();

</script>
@endsection
