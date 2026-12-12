{{--
========================================================================
FORMAT-R UNESA · Halaman Cek Peluang & Prediksi Masuk UNESA 2027 (Untuk Siswa SLTA)
Arsitektur 3-Tab: Jalur SNBT (UTBK 7 Subtes), Jalur SNBP (TKA Manual 200-800),
dan Referensi Rumus & Kotak Masukan Admin (POST /kontak -> formatr.unesa@gmail.com)
------------------------------------------------------------------------
CATATAN UNTUK ADMIN LARAVEL:
1. Letakkan file ini di: resources/views/prediksi-unesa.blade.php
2. Nama tab browser di baris @section('title', 'Prediksi Masuk UNESA 2027 | FORMAT-R UNESA') dapat disesuaikan.
3. Seluruh CSS sudah di-scope ke .prediksi-page & mendukung body.dark.
4. Formulir masukan memakai route POST /kontak + @csrf bawaan web utama.
========================================================================
--}}
@extends('layouts.app')

@section('title', 'Prediksi Masuk UNESA 2027 | FORMAT-R UNESA')

@section('content')

<style>

  /* =========================================================
     FORMAT-R UNESA · Cek Peluang & Prediksi Masuk UNESA 2027
     Arsitektur 3-Tab: Jalur SNBT, Jalur SNBP (TKA Manual), & Referensi/Masukan
     Semua selector di-scope ke .prediksi-page agar aman 100%
     dengan navbar, footer, dan dark mode (body.dark) Laravel
     ========================================================= */
  .prediksi-page {
    --pr-bg: #FBF8F1;
    --pr-card: #FFFFFF;
    --pr-card-soft: #F4F8FE;
    --pr-navy: #0B2545;
    --pr-navy-soft: #4C5A70;
    --pr-blue: #1D5DBF;
    --pr-blue-dark: #164A99;
    --pr-sky: #EAF1FC;
    --pr-sky-line: #B7CFEF;
    --pr-gold: #A87700;
    --pr-gold-bg: #FEF6E2;
    --pr-gold-line: #EBC872;
    --pr-green: #14784D;
    --pr-green-bg: #E7F7EF;
    --pr-green-line: #93D7B6;
    --pr-red: #C43B2F;
    --pr-red-bg: #FDECEB;
    --pr-red-line: #F0ABA5;
    --pr-line: rgba(11, 37, 69, 0.12);
    --pr-shadow: 0 18px 34px -22px rgba(11, 37, 69, 0.28);

    background: var(--pr-bg);
    color: var(--pr-navy);
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    line-height: 1.6;
    overflow-x: clip;
  }

  body.dark .prediksi-page {
    --pr-bg: #0A1A30;
    --pr-card: #10233F;
    --pr-card-soft: #142B4D;
    --pr-navy: #EAF1FC;
    --pr-navy-soft: #AFC0DA;
    --pr-blue: #4E8FE0;
    --pr-blue-dark: #8DBBF0;
    --pr-sky: #122B52;
    --pr-sky-line: rgba(183, 207, 239, 0.28);
    --pr-gold: #FFC730;
    --pr-gold-bg: rgba(255, 199, 48, 0.13);
    --pr-gold-line: rgba(255, 199, 48, 0.38);
    --pr-green: #4ADE9B;
    --pr-green-bg: rgba(20, 120, 77, 0.24);
    --pr-green-line: rgba(74, 222, 155, 0.38);
    --pr-red: #F87171;
    --pr-red-bg: rgba(196, 59, 47, 0.24);
    --pr-red-line: rgba(248, 113, 113, 0.38);
    --pr-line: rgba(234, 241, 252, 0.14);
    --pr-shadow: 0 20px 36px -22px rgba(0, 0, 0, 0.55);
  }

  .prediksi-page *, .prediksi-page *::before, .prediksi-page *::after {
    box-sizing: border-box;
  }

  .prediksi-page h1,
  .prediksi-page h2,
  .prediksi-page h3,
  .prediksi-page h4,
  .prediksi-page .pr-serif {
    font-family: 'Sora', sans-serif;
    font-weight: 600;
    color: var(--pr-navy);
    letter-spacing: -0.01em;
    margin: 0;
  }

  .prediksi-page p { margin: 0; }
  .prediksi-page a { text-decoration: none; color: inherit; }

  .prediksi-page .pr-wrap {
    max-width: 1120px;
    margin: 0 auto;
    padding: 0 28px;
  }

  .prediksi-page .pr-hidden { display: none !important; }

  /* ===== HERO ===== */
  .prediksi-page .pr-hero {
    padding: 34px 0 32px;
    background:
      radial-gradient(ellipse 900px 460px at 15% 0%, rgba(29, 93, 191, 0.16), transparent 60%),
      radial-gradient(ellipse 700px 460px at 100% 10%, rgba(22, 74, 153, 0.14), transparent 55%),
      var(--pr-bg);
  }

  .prediksi-page .pr-breadcrumb {
    font-size: 13px;
    color: var(--pr-navy-soft);
    margin-bottom: 20px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
  }
  .prediksi-page .pr-breadcrumb a {
    color: var(--pr-blue-dark);
    font-weight: 700;
  }
  .prediksi-page .pr-breadcrumb a:hover { text-decoration: underline; }
  .prediksi-page .pr-breadcrumb .pr-sep { color: var(--pr-sky-line); }

  .prediksi-page .pr-banner {
    position: relative;
    border-radius: 26px;
    overflow: hidden;
    background:
      radial-gradient(circle at 22% 20%, rgba(255, 255, 255, 0.22), transparent 46%),
      radial-gradient(circle at 82% 82%, rgba(13, 28, 58, 0.38), transparent 55%),
      linear-gradient(150deg, #4E8FE0 0%, #164A99 54%, #0B2545 100%);
    padding: 24px 28px 28px;
    color: #F4F8FF;
    box-shadow: 0 28px 54px -26px rgba(11, 37, 69, 0.42);
    margin-bottom: 20px;
  }
  .prediksi-page .pr-banner-watermark {
    position: absolute;
    right: 32px;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0.12;
    pointer-events: none;
  }
  .prediksi-page .pr-banner-top {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 22px;
  }
  .prediksi-page .pr-brand-chip {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(11, 37, 69, 0.62);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.18);
    padding: 7px 14px 7px 9px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 700;
    color: #EAF1FC;
  }
  .prediksi-page .pr-brand-chip img {
    width: 24px;
    height: 24px;
    object-fit: contain;
    display: block;
  }
  .prediksi-page .pr-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #0B2545;
    color: #EAF1FC;
    padding: 8px 15px 8px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    border: 1px solid rgba(255, 255, 255, 0.14);
  }
  .prediksi-page .pr-badge-pill svg { color: #FFC730; }

  .prediksi-page .pr-banner-cap {
    position: relative;
    z-index: 2;
    max-width: 780px;
  }
  .prediksi-page .pr-banner-cap .pr-eb {
    font-size: 11px;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: #C2D8F3;
    font-weight: 800;
    margin-bottom: 8px;
  }
  .prediksi-page .pr-banner-cap h1 {
    color: #FFFFFF;
    font-size: clamp(26px, 3.6vw, 38px);
    line-height: 1.15;
    margin-bottom: 10px;
  }
  .prediksi-page .pr-banner-cap p {
    color: #DCE8F9;
    font-size: 14.8px;
    max-width: 680px;
  }

  /* Notice Banner */
  .prediksi-page .pr-notice {
    background: var(--pr-card);
    border: 1px solid var(--pr-sky-line);
    border-left: 4px solid var(--pr-blue);
    border-radius: 16px;
    padding: 14px 18px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 13.3px;
    color: var(--pr-navy-soft);
  }
  .prediksi-page .pr-notice strong { color: var(--pr-navy); }
  .prediksi-page .pr-notice svg { color: var(--pr-blue); flex: none; margin-top: 2px; }

  /* ===== MAIN WORKSPACE ===== */
  .prediksi-page .pr-main {
    padding: 8px 0 64px;
  }
  .prediksi-page .pr-panel {
    background: var(--pr-card);
    border: 1px solid var(--pr-line);
    border-radius: 24px;
    padding: 26px 26px;
    box-shadow: var(--pr-shadow);
    margin-bottom: 24px;
  }
  .prediksi-page .pr-panel-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding-bottom: 16px;
    margin-bottom: 20px;
    border-bottom: 1px solid var(--pr-line);
  }
  .prediksi-page .pr-panel-title {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    font-family: 'Sora', sans-serif;
    font-size: 20px;
    font-weight: 600;
    color: var(--pr-navy);
  }
  .prediksi-page .pr-panel-title svg { color: var(--pr-blue); }

  .prediksi-page .pr-presets {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
  }
  .prediksi-page .pr-chip-btn {
    padding: 6px 12px;
    border-radius: 999px;
    border: 1px solid var(--pr-sky-line);
    background: var(--pr-card-soft);
    color: var(--pr-navy-soft);
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.18s ease;
  }
  .prediksi-page .pr-chip-btn:hover,
  .prediksi-page .pr-chip-btn.active {
    border-color: var(--pr-blue);
    color: var(--pr-blue-dark);
    background: var(--pr-sky);
  }

  /* ===== MAIN 3-TAB SWITCHER (SNBT, SNBP, REFERENSI & MASUKAN) ===== */
  .prediksi-page .pr-pathway-tabs {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 18px;
  }
  .prediksi-page .pr-pathway-btn {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 13px 15px;
    border-radius: 16px;
    border: 1.5px solid var(--pr-sky-line);
    background: var(--pr-card-soft);
    color: var(--pr-navy);
    font-family: inherit;
    text-align: left;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .prediksi-page .pr-pathway-btn:hover {
    border-color: var(--pr-blue);
  }
  .prediksi-page .pr-pathway-btn.active {
    background: linear-gradient(145deg, #1D5DBF 0%, #164A99 100%);
    border-color: #164A99;
    color: #FFFFFF;
    box-shadow: 0 14px 26px -16px rgba(22, 74, 153, 0.65);
  }
  .prediksi-page .pr-pathway-left {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
  }
  .prediksi-page .pr-pathway-ico {
    width: 36px;
    height: 36px;
    border-radius: 11px;
    background: var(--pr-sky);
    color: var(--pr-blue-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    flex: none;
  }
  .prediksi-page .pr-pathway-btn.active .pr-pathway-ico {
    background: rgba(255, 255, 255, 0.18);
    color: #FFFFFF;
  }
  .prediksi-page .pr-pathway-name {
    font-size: 14.5px;
    font-weight: 800;
    line-height: 1.22;
  }
  .prediksi-page .pr-pathway-sub {
    font-size: 11.5px;
    color: var(--pr-navy-soft);
    margin-top: 2px;
    line-height: 1.3;
  }
  .prediksi-page .pr-pathway-btn.active .pr-pathway-sub {
    color: #DCE8F9;
  }

  /* Sub-toggle segmented control */
  .prediksi-page .pr-seg-bar {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 4px;
    padding: 4px;
    border-radius: 12px;
    background: var(--pr-card);
    border: 1px solid var(--pr-line);
  }
  .prediksi-page .pr-seg-btn {
    padding: 6px 13px;
    border-radius: 9px;
    border: none;
    background: transparent;
    color: var(--pr-navy-soft);
    font-family: inherit;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: all 0.16s ease;
  }
  .prediksi-page .pr-seg-btn:hover { color: var(--pr-navy); }
  .prediksi-page .pr-seg-btn.active {
    background: var(--pr-blue);
    color: #FFFFFF;
  }

  /* Form Controls & Custom Dropdowns */
  .prediksi-page .pr-lbl {
    display: block;
    font-size: 11.5px;
    font-weight: 800;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: var(--pr-navy-soft);
    margin-bottom: 7px;
  }
  .prediksi-page .pr-field-sub {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 4px 8px;
    font-size: 12px;
    font-weight: 700;
    color: var(--pr-navy-soft);
    margin-bottom: 6px;
  }
  .prediksi-page .pr-dd-wrap {
    position: relative;
  }
  .prediksi-page .pr-dd-trigger {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 11px 14px;
    border-radius: 14px;
    background: var(--pr-card-soft);
    border: 1.5px solid var(--pr-sky-line);
    color: var(--pr-navy);
    font-family: inherit;
    font-size: 14px;
    font-weight: 700;
    text-align: left;
    cursor: pointer;
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
  }
  .prediksi-page .pr-dd-trigger:hover,
  .prediksi-page .pr-dd-trigger:focus-within,
  .prediksi-page .pr-dd-trigger:focus {
    border-color: var(--pr-blue);
    outline: none;
    box-shadow: 0 0 0 3px rgba(29, 93, 191, 0.12);
  }
  .prediksi-page .pr-dd-input {
    width: 100%;
    border: none;
    background: transparent;
    color: var(--pr-navy);
    font-family: inherit;
    font-size: 14px;
    font-weight: 700;
    outline: none;
    min-width: 0;
  }
  .prediksi-page .pr-dd-input::placeholder {
    color: var(--pr-navy-soft);
    font-weight: 500;
    opacity: 0.78;
  }
  .prediksi-page .pr-icon-btn {
    background: none;
    border: none;
    padding: 3px;
    color: var(--pr-navy-soft);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: none;
  }
  .prediksi-page .pr-icon-btn:hover { color: var(--pr-blue); }

  .prediksi-page .pr-dd-menu {
    position: absolute;
    left: 0;
    right: 0;
    top: calc(100% + 6px);
    z-index: 45;
    background: var(--pr-card);
    border: 1.5px solid var(--pr-sky-line);
    border-radius: 16px;
    box-shadow: 0 22px 42px -14px rgba(11, 37, 69, 0.34);
    overflow: hidden;
  }
  .prediksi-page .pr-dd-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    padding: 9px 14px;
    background: var(--pr-card-soft);
    border-bottom: 1px solid var(--pr-line);
    font-size: 12px;
    color: var(--pr-navy-soft);
  }
  .prediksi-page .pr-dd-list {
    max-height: 280px;
    overflow-y: auto;
  }
  .prediksi-page .pr-dd-opt {
    width: 100%;
    text-align: left;
    background: none;
    border: none;
    border-bottom: 1px solid var(--pr-line);
    padding: 10px 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    font-family: inherit;
    color: var(--pr-navy);
    transition: background 0.14s ease;
  }
  .prediksi-page .pr-dd-opt:last-child { border-bottom: none; }
  .prediksi-page .pr-dd-opt:hover { background: var(--pr-sky); }
  .prediksi-page .pr-opt-code {
    font-family: 'JetBrains Mono', ui-monospace, monospace;
    font-size: 11.5px;
    font-weight: 700;
    color: var(--pr-blue-dark);
  }
  .prediksi-page .pr-opt-name {
    font-size: 13.8px;
    font-weight: 700;
    color: var(--pr-navy);
    line-height: 1.3;
  }
  .prediksi-page .pr-opt-sub {
    font-size: 11.5px;
    color: var(--pr-navy-soft);
  }

  /* Grids & Input Boxes */
  .prediksi-page .pr-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
  }
  .prediksi-page .pr-grid-3 {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
  }
  .prediksi-page .pr-grid-4 {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
  }
  .prediksi-page .pr-subtes-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
  }
  .prediksi-page .pr-input-box {
    background: var(--pr-card-soft);
    border: 1px solid var(--pr-line);
    border-radius: 18px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }
  .prediksi-page .pr-input-box-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
  }
  .prediksi-page .pr-box-tag {
    font-size: 11.5px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--pr-blue-dark);
  }
  .prediksi-page .pr-scale-hint {
    font-size: 11.5px;
    color: var(--pr-navy-soft);
    font-weight: 600;
  }
  .prediksi-page .pr-num-input,
  .prediksi-page .pr-text-input,
  .prediksi-page .pr-textarea {
    width: 100%;
    padding: 10px 13px;
    border-radius: 12px;
    background: var(--pr-card);
    border: 1.5px solid var(--pr-sky-line);
    color: var(--pr-navy);
    font-family: inherit;
    font-size: 14px;
    font-weight: 600;
    outline: none;
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
  }
  .prediksi-page .pr-num-input {
    font-family: 'JetBrains Mono', ui-monospace, monospace;
    font-size: 14.5px;
    font-weight: 700;
  }
  .prediksi-page .pr-textarea {
    resize: vertical;
    min-height: 104px;
    line-height: 1.55;
  }
  .prediksi-page .pr-num-input:focus,
  .prediksi-page .pr-text-input:focus,
  .prediksi-page .pr-textarea:focus {
    border-color: var(--pr-blue);
    box-shadow: 0 0 0 3px rgba(29, 93, 191, 0.12);
  }
  .prediksi-page .pr-num-input.prio {
    border-color: var(--pr-blue);
  }
  .prediksi-page .pr-mini-dd {
    padding: 10px 12px;
    border-radius: 12px;
    background: var(--pr-card);
    font-size: 13px;
  }
  .prediksi-page .pr-help {
    font-size: 12px;
    color: var(--pr-navy-soft);
  }

  /* Supporting Subject Context Banner inside SNBP Tab */
  .prediksi-page .pr-mapel-banner {
    padding: 12px 15px;
    border-radius: 13px;
    background: var(--pr-card);
    border: 1px solid var(--pr-sky-line);
    border-left: 4px solid var(--pr-blue);
    font-size: 12.8px;
    color: var(--pr-navy);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
  }

  /* Subtest live summary strip */
  .prediksi-page .pr-subtes-bar {
    padding: 12px 15px;
    border-radius: 13px;
    background: var(--pr-card);
    border: 1px solid var(--pr-sky-line);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    font-size: 12.8px;
  }

  /* Portfolio Info Strip */
  .prediksi-page .pr-pf-strip {
    margin-top: 16px;
    padding: 13px 16px;
    border-radius: 14px;
    background: var(--pr-gold-bg);
    border: 1px solid var(--pr-gold-line);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    font-size: 12.8px;
    color: var(--pr-navy);
  }
  .prediksi-page .pr-panel,
  .prediksi-page .pr-input-box,
  .prediksi-page .pr-ref-card,
  .prediksi-page .pr-step-card,
  .prediksi-page .pr-example-item,
  .prediksi-page .pr-metric,
  .prediksi-page .pr-tube-card,
  .prediksi-page .pr-eval-card,
  .prediksi-page .pr-rec-card,
  .prediksi-page .pr-fb-card,
  .prediksi-page .pr-pdf-card,
  .prediksi-page .pr-quote-box,
  .prediksi-page .pr-cta-strip,
  .prediksi-page .pr-dd-wrap {
    min-width: 0;
  }
  .prediksi-page .pr-eq-pill,
  .prediksi-page .pr-ex-math,
  .prediksi-page .pr-formula-box,
  .prediksi-page .pr-diag-list li span,
  .prediksi-page .pr-eval-desc,
  .prediksi-page .pr-quote-text {
    overflow-wrap: anywhere;
  }
  .prediksi-page .pr-pf-strip-left {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    flex: 1;
    min-width: 0;
  }
  .prediksi-page .pr-pf-strip-left svg { color: var(--pr-gold); flex: none; margin-top: 2px; }
  .prediksi-page .pr-link-btn {
    background: none;
    border: none;
    padding: 0;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 800;
    color: var(--pr-blue-dark);
    cursor: pointer;
    text-decoration: underline;
  }
  .prediksi-page .pr-pf-drawer {
    margin-top: 12px;
    padding: 14px 16px;
    border-radius: 14px;
    background: var(--pr-card-soft);
    border: 1px solid var(--pr-line);
  }
  .prediksi-page .pr-pf-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 10px;
  }

  /* Badges & Tags */
  .prediksi-page .pr-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    padding: 4px 10px;
    border-radius: 999px;
    background: var(--pr-sky);
    color: var(--pr-blue-dark);
    border: 1px solid transparent;
  }
  .prediksi-page .pr-tag.gold { background: var(--pr-gold-bg); color: var(--pr-gold); border-color: var(--pr-gold-line); }
  .prediksi-page .pr-tag.green { background: var(--pr-green-bg); color: var(--pr-green); border-color: var(--pr-green-line); }
  .prediksi-page .pr-tag.red { background: var(--pr-red-bg); color: var(--pr-red); border-color: var(--pr-red-line); }

  /* Reference Formula Cards, Visual Steps, Proportion Bars & Tables (Tab 3) */
  .prediksi-page .pr-ref-card {
    background: var(--pr-card);
    border: 1px solid var(--pr-line);
    border-radius: 18px;
    padding: 22px;
    display: flex;
    flex-direction: column;
    gap: 15px;
  }
  .prediksi-page .pr-step-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
  }
  .prediksi-page .pr-step-card {
    background: var(--pr-card-soft);
    border: 1px solid var(--pr-line);
    border-radius: 15px;
    padding: 15px 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .prediksi-page .pr-step-head {
    display: flex;
    align-items: center;
    gap: 9px;
    min-height: 36px;
  }
  .prediksi-page .pr-step-num {
    width: 26px;
    height: 26px;
    border-radius: 8px;
    background: var(--pr-blue);
    color: #FFFFFF;
    font-family: 'JetBrains Mono', ui-monospace, monospace;
    font-size: 12.5px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: none;
  }
  .prediksi-page .pr-step-title {
    font-size: 13.8px;
    font-weight: 800;
    color: var(--pr-navy);
    line-height: 1.25;
  }
  .prediksi-page .pr-eq-pill {
    background: var(--pr-card);
    border: 1px solid var(--pr-sky-line);
    border-radius: 10px;
    padding: 9px 11px;
    min-height: 58px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    font-family: 'JetBrains Mono', ui-monospace, monospace;
    font-size: 11.8px;
    font-weight: 700;
    color: var(--pr-blue-dark);
    line-height: 1.5;
  }
  .prediksi-page .pr-step-desc {
    font-size: 12.4px;
    color: var(--pr-navy-soft);
    line-height: 1.55;
  }
  .prediksi-page .pr-weight-bar {
    display: flex;
    height: 28px;
    border-radius: 999px;
    overflow: hidden;
    border: 1px solid var(--pr-sky-line);
    font-size: 11px;
    font-weight: 800;
    color: #FFFFFF;
  }
  .prediksi-page .pr-step-card .pr-weight-bar {
    margin-top: auto;
  }
  .prediksi-page .pr-weight-seg {
    display: flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
    padding: 0 8px;
  }
  .prediksi-page .pr-example-box {
    background: var(--pr-green-bg);
    border: 1px solid var(--pr-green-line);
    border-radius: 14px;
    padding: 15px 17px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    font-size: 12.8px;
    color: var(--pr-navy);
  }
  .prediksi-page .pr-example-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
  }
  .prediksi-page .pr-example-item {
    background: var(--pr-card);
    border: 1px solid var(--pr-green-line);
    border-radius: 10px;
    padding: 9px 11px;
    font-size: 12px;
    line-height: 1.45;
  }
  .prediksi-page .pr-example-item .pr-ex-math {
    font-family: 'JetBrains Mono', ui-monospace, monospace;
    font-size: 11.4px;
    color: var(--pr-navy-soft);
    margin-top: 3px;
  }
  .prediksi-page .pr-formula-box {
    background: var(--pr-card-soft);
    border: 1px solid var(--pr-sky-line);
    border-left: 4px solid var(--pr-blue);
    border-radius: 12px;
    padding: 12px 14px;
    font-family: 'JetBrains Mono', ui-monospace, monospace;
    font-size: 12.2px;
    color: var(--pr-navy);
    line-height: 1.7;
  }
  .prediksi-page .pr-table-wrap {
    overflow-x: auto;
    border: 1px solid var(--pr-line);
    border-radius: 12px;
  }
  .prediksi-page .pr-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12.5px;
    text-align: left;
  }
  .prediksi-page .pr-table th,
  .prediksi-page .pr-table td {
    padding: 9px 12px;
    border-bottom: 1px solid var(--pr-line);
  }
  .prediksi-page .pr-table th {
    background: var(--pr-card-soft);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--pr-navy-soft);
  }
  .prediksi-page .pr-table tr:last-child td { border-bottom: none; }

  /* Official Reference Links Grid */
  .prediksi-page .pr-ref-links-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 9px;
    margin-top: 4px;
  }
  .prediksi-page .pr-ref-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    min-width: 0;
    max-width: 100%;
    padding: 10px 13px;
    border-radius: 12px;
    background: var(--pr-card-soft);
    border: 1px solid var(--pr-sky-line);
    text-decoration: none;
    color: var(--pr-navy);
    transition: border-color 0.16s ease, transform 0.16s ease, background 0.16s ease;
  }
  .prediksi-page .pr-ref-link:hover {
    border-color: var(--pr-blue);
    background: var(--pr-sky);
    transform: translateY(-1px);
  }
  .prediksi-page .pr-ref-link-main {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
    flex: 1;
  }
  .prediksi-page .pr-ref-link-title {
    font-size: 12.8px;
    font-weight: 800;
    color: var(--pr-navy);
    line-height: 1.35;
  }
  .prediksi-page .pr-ref-link-sub {
    font-size: 11.2px;
    color: var(--pr-navy-soft);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .prediksi-page .pr-ref-link svg {
    flex: none;
    color: var(--pr-blue-dark);
  }

  /* Dedicated PDF Reference Download Card */
  .prediksi-page .pr-pdf-card {
    background: linear-gradient(135deg, #F4F8FF 0%, #FFFFFF 60%, #FEF8E8 100%);
    border: 1.5px solid var(--pr-sky-line);
    border-left: 5px solid var(--pr-blue);
    border-radius: 18px;
    padding: 20px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
  }
  body.dark .prediksi-page .pr-pdf-card {
    background: linear-gradient(135deg, #102442 0%, #0D1E38 60%, #1F283A 100%);
    border-color: #1F4A80;
    border-left-color: #4E8FE0;
  }
  .prediksi-page .pr-pdf-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 18px;
    border-radius: 999px;
    background: var(--pr-navy);
    color: #FFFFFF;
    text-decoration: none;
    font-size: 13.2px;
    font-weight: 800;
    box-shadow: 0 10px 20px -12px rgba(11, 37, 69, 0.55);
    transition: transform 0.16s ease, background 0.16s ease;
    white-space: nowrap;
  }
  .prediksi-page .pr-pdf-btn:hover {
    background: var(--pr-blue-dark);
    transform: translateY(-1px);
  }
  body.dark .prediksi-page .pr-pdf-btn {
    background: #FFC730;
    color: #0B2545;
  }
  body.dark .prediksi-page .pr-pdf-btn:hover {
    background: #FFD65E;
  }

  /* Feedback Form inside Tab 3 (High Contrast vs White Reference Cards) */
  .prediksi-page .pr-fb-card {
    background: linear-gradient(148deg, #DCE8F9 0%, #EAF1FC 58%, #FEF4DA 100%);
    border: 2px solid var(--pr-blue);
    border-radius: 20px;
    padding: 24px;
    display: flex;
    flex-direction: column;
    gap: 14px;
    box-shadow: 0 20px 38px -24px rgba(22, 74, 153, 0.45);
  }
  body.dark .prediksi-page .pr-fb-card {
    background: linear-gradient(148deg, #12325C 0%, #0F2548 60%, #1E2E4D 100%);
    border-color: #4E8FE0;
    box-shadow: 0 20px 38px -22px rgba(0, 0, 0, 0.6);
  }
  .prediksi-page .pr-fb-card .pr-text-input,
  .prediksi-page .pr-fb-card .pr-textarea {
    background: #FFFFFF;
    border-color: #9DBCE6;
  }
  body.dark .prediksi-page .pr-fb-card .pr-text-input,
  body.dark .prediksi-page .pr-fb-card .pr-textarea {
    background: #081529;
    border-color: #2C5A94;
  }
  .prediksi-page .pr-fb-card .pr-chip-btn {
    background: rgba(255, 255, 255, 0.88);
    border-color: #9DBCE6;
  }
  .prediksi-page .pr-fb-card .pr-chip-btn.active {
    background: var(--pr-blue);
    color: #FFFFFF;
    border-color: var(--pr-blue);
  }
  body.dark .prediksi-page .pr-fb-card .pr-chip-btn {
    background: rgba(8, 21, 41, 0.72);
    border-color: #2C5A94;
  }
  body.dark .prediksi-page .pr-fb-card .pr-chip-btn.active {
    background: #4E8FE0;
    color: #FFFFFF;
    border-color: #7FAFEA;
  }
  .prediksi-page .pr-fb-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 13px;
    border-radius: 999px;
    background: var(--pr-navy);
    color: #FFC730;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
  }
  body.dark .prediksi-page .pr-fb-badge {
    background: #FFC730;
    color: #0B2545;
  }
  .prediksi-page .pr-fb-status {
    font-size: 13px;
    font-weight: 700;
    padding: 10px 14px;
    border-radius: 11px;
    display: none;
  }
  .prediksi-page .pr-fb-status.show { display: block; }
  .prediksi-page .pr-fb-status.ok { background: var(--pr-green-bg); color: var(--pr-green); border: 1px solid var(--pr-green-line); }
  .prediksi-page .pr-fb-status.err { background: var(--pr-red-bg); color: var(--pr-red); border: 1px solid var(--pr-red-line); }
  .prediksi-page .pr-fb-status.info { background: var(--pr-sky); color: var(--pr-blue-dark); border: 1px solid var(--pr-sky-line); }

  /* Output Metric Cards */
  .prediksi-page .pr-metric {
    background: var(--pr-card-soft);
    border: 1px solid var(--pr-line);
    border-radius: 16px;
    padding: 15px 16px;
  }
  .prediksi-page .pr-metric.safe {
    background: var(--pr-green-bg);
    border-color: var(--pr-green-line);
  }
  .prediksi-page .pr-metric-lbl {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: var(--pr-navy-soft);
  }
  .prediksi-page .pr-metric.safe .pr-metric-lbl { color: var(--pr-green); }
  .prediksi-page .pr-metric-val {
    font-family: 'Sora', sans-serif;
    font-size: 24px;
    font-weight: 700;
    color: var(--pr-navy);
    margin: 4px 0 2px;
    line-height: 1.18;
  }
  .prediksi-page .pr-metric.safe .pr-metric-val { color: var(--pr-green); font-size: 21px; }
  .prediksi-page .pr-metric-sub {
    font-size: 11.8px;
    color: var(--pr-navy-soft);
  }

  /* ===== LIQUID TUBE GAUGE ===== */
  .prediksi-page .pr-tube-card {
    background: var(--pr-card-soft);
    border: 1px solid var(--pr-line);
    border-radius: 18px;
    padding: 18px 20px;
  }
  .prediksi-page .pr-tube-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 14px;
  }
  .prediksi-page .pr-tube-shell {
    position: relative;
    height: 38px;
    border-radius: 999px;
    border: 1.5px solid var(--pr-sky-line);
    background: var(--pr-sky);
    overflow: hidden;
    box-shadow: inset 0 2px 6px rgba(11, 37, 69, 0.14);
    cursor: pointer;
  }
  .prediksi-page .pr-tube-safe {
    position: absolute;
    top: 0;
    bottom: 0;
    border-left: 1.5px dashed var(--pr-green);
    border-right: 1.5px dashed var(--pr-green);
    background: rgba(20, 120, 77, 0.16);
    pointer-events: none;
    z-index: 2;
  }
  .prediksi-page .pr-tube-fill {
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    border-radius: 999px 0 0 999px;
    transition: width 0.42s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.28s ease;
    z-index: 1;
  }
  .prediksi-page .pr-tube-fill.full { border-radius: 999px; }
  .prediksi-page .pr-tube-gloss {
    position: absolute;
    left: 12px;
    right: 12px;
    top: 4px;
    height: 9px;
    border-radius: 999px;
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.42), rgba(255, 255, 255, 0));
    pointer-events: none;
    z-index: 4;
  }
  .prediksi-page .pr-tube-tick {
    position: absolute;
    top: 0;
    bottom: 0;
    width: 2px;
    pointer-events: none;
    z-index: 3;
  }
  .prediksi-page .pr-tube-bubble {
    position: absolute;
    top: 50%;
    transform: translate(-50%, -50%);
    z-index: 5;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 800;
    font-family: 'JetBrains Mono', ui-monospace, monospace;
    background: var(--pr-card);
    color: var(--pr-navy);
    border: 1.5px solid var(--pr-navy);
    box-shadow: 0 4px 10px rgba(11, 37, 69, 0.22);
    white-space: nowrap;
    pointer-events: none;
    transition: left 0.42s cubic-bezier(0.22, 1, 0.36, 1);
  }
  .prediksi-page .pr-slider-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 12px;
  }
  .prediksi-page .pr-slider-row input[type="range"] {
    width: 100%;
    accent-color: var(--pr-blue);
    cursor: pointer;
  }
  .prediksi-page .pr-slider-bound {
    font-family: 'JetBrains Mono', ui-monospace, monospace;
    font-size: 11.5px;
    color: var(--pr-navy-soft);
    font-weight: 700;
  }
  .prediksi-page .pr-legend {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 8px 14px;
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px solid var(--pr-line);
    font-size: 11.5px;
    color: var(--pr-navy-soft);
  }

  /* Evaluation & Diagnosis Result Cards */
  .prediksi-page .pr-eval-card {
    border-radius: 18px;
    padding: 18px 20px;
    border: 1.5px solid var(--pr-line);
  }
  .prediksi-page .pr-eval-card.green { background: var(--pr-green-bg); border-color: var(--pr-green-line); }
  .prediksi-page .pr-eval-card.blue  { background: var(--pr-sky); border-color: var(--pr-sky-line); }
  .prediksi-page .pr-eval-card.gold  { background: var(--pr-gold-bg); border-color: var(--pr-gold-line); }
  .prediksi-page .pr-eval-card.red   { background: var(--pr-red-bg); border-color: var(--pr-red-line); }
  .prediksi-page .pr-eval-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 8px;
  }
  .prediksi-page .pr-eval-pill {
    padding: 4px 12px;
    border-radius: 999px;
    background: var(--pr-card);
    color: var(--pr-navy);
    border: 1px solid var(--pr-line);
    font-size: 12px;
    font-weight: 800;
  }
  .prediksi-page .pr-eval-desc {
    font-size: 13.8px;
    color: var(--pr-navy);
  }
  .prediksi-page .pr-diag-list {
    list-style: none;
    padding: 0;
    margin: 12px 0 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .prediksi-page .pr-diag-list li {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    font-size: 13px;
    color: var(--pr-navy);
    background: rgba(255, 255, 255, 0.55);
    padding: 9px 12px;
    border-radius: 11px;
  }
  body.dark .prediksi-page .pr-diag-list li {
    background: rgba(10, 24, 45, 0.45);
  }
  .prediksi-page .pr-diag-list li svg {
    flex: none;
    margin-top: 2px;
    color: var(--pr-blue-dark);
  }

  /* Recommendation Cards & Zone Tabs */
  .prediksi-page .pr-zone-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }
  .prediksi-page .pr-zone-btn {
    padding: 7px 14px;
    border-radius: 999px;
    border: 1.5px solid var(--pr-sky-line);
    background: var(--pr-card-soft);
    color: var(--pr-navy-soft);
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 800;
    cursor: pointer;
    transition: all 0.18s ease;
  }
  .prediksi-page .pr-zone-btn.active.green { background: var(--pr-green-bg); color: var(--pr-green); border-color: var(--pr-green); }
  .prediksi-page .pr-zone-btn.active.blue  { background: var(--pr-sky); color: var(--pr-blue-dark); border-color: var(--pr-blue); }
  .prediksi-page .pr-zone-btn.active.gold  { background: var(--pr-gold-bg); color: var(--pr-gold); border-color: var(--pr-gold); }

  .prediksi-page .pr-rec-card {
    text-align: left;
    background: var(--pr-card-soft);
    border: 1px solid var(--pr-line);
    border-radius: 16px;
    padding: 15px 16px;
    cursor: pointer;
    font-family: inherit;
    color: var(--pr-navy);
    transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    display: flex;
    flex-direction: column;
    gap: 6px;
  }
  .prediksi-page .pr-rec-card:hover {
    transform: translateY(-2px);
    border-color: var(--pr-blue);
    box-shadow: var(--pr-shadow);
  }

  /* Quote Box */
  .prediksi-page .pr-quote-box {
    background: var(--pr-card-soft);
    border: 1px solid var(--pr-line);
    border-left: 4px solid var(--pr-blue);
    border-radius: 16px;
    padding: 18px 20px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
  }
  .prediksi-page .pr-quote-ico {
    width: 38px;
    height: 38px;
    border-radius: 11px;
    background: var(--pr-sky);
    color: var(--pr-blue-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    flex: none;
  }
  .prediksi-page .pr-quote-text {
    font-family: 'Sora', sans-serif;
    font-size: 16px;
    color: var(--pr-navy);
    margin-top: 4px;
  }

  /* Bottom Official UNESA Links Strip (Public SLTA Only) */
  .prediksi-page .pr-cta-strip {
    background: linear-gradient(155deg, #12386B 0%, #0B2545 100%);
    color: #EAF1FC;
    border-radius: 28px;
    padding: 38px 34px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 24px;
  }
  .prediksi-page .pr-cta-strip h2 {
    color: #FFFFFF;
    font-size: clamp(21px, 2.8vw, 28px);
    margin-bottom: 6px;
  }
  .prediksi-page .pr-cta-strip p {
    color: #C2D8F3;
    font-size: 14.3px;
    max-width: 540px;
  }
  .prediksi-page .pr-btn-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
  }
  .prediksi-page .pr-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 19px;
    border-radius: 999px;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    border: 1.5px solid transparent;
    transition: transform 0.18s ease, background 0.18s ease;
  }
  .prediksi-page .pr-btn-primary {
    background: #1D5DBF;
    color: #FFFFFF;
  }
  .prediksi-page .pr-btn-primary:hover {
    background: #164A99;
    transform: translateY(-2px);
  }
  .prediksi-page .pr-btn-ghost-light {
    background: rgba(255, 255, 255, 0.1);
    color: #FFFFFF;
    border-color: rgba(255, 255, 255, 0.28);
  }
  .prediksi-page .pr-btn-ghost-light:hover {
    background: rgba(255, 255, 255, 0.18);
    transform: translateY(-2px);
  }
  .prediksi-page .pr-btn-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 999px;
    border: none;
    background: var(--pr-blue);
    color: #FFFFFF;
    font-family: inherit;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
    transition: background 0.18s ease, transform 0.18s ease;
  }
  .prediksi-page .pr-btn-submit:hover { background: var(--pr-blue-dark); transform: translateY(-1px); }
  .prediksi-page .pr-btn-submit:disabled { opacity: 0.65; cursor: not-allowed; transform: none; }

  /* Methodology Note */
  .prediksi-page .pr-method {
    padding: 14px 16px;
    border-radius: 14px;
    background: var(--pr-card-soft);
    border: 1px solid var(--pr-line);
    font-size: 12px;
    color: var(--pr-navy-soft);
    line-height: 1.65;
  }
  .prediksi-page .pr-method strong { color: var(--pr-navy); }

  @media (max-width: 960px) {
    .prediksi-page .pr-pathway-tabs,
    .prediksi-page .pr-step-grid,
    .prediksi-page .pr-example-grid { grid-template-columns: 1fr; }
    .prediksi-page .pr-grid-4,
    .prediksi-page .pr-subtes-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 740px) {
    .prediksi-page .pr-grid-2,
    .prediksi-page .pr-grid-3,
    .prediksi-page .pr-ref-links-grid { grid-template-columns: 1fr; }
    .prediksi-page .pr-ref-link { align-items: flex-start; }
    .prediksi-page .pr-ref-link svg { margin-top: 2px; }
    .prediksi-page .pr-ref-link-sub {
      white-space: normal;
      overflow: visible;
      text-overflow: clip;
      overflow-wrap: anywhere;
      line-height: 1.4;
    }
  }
  @media (max-width: 640px) {
    .prediksi-page .pr-wrap { padding: 0 16px; }
    .prediksi-page .pr-hero { padding: 22px 0 24px; }
    .prediksi-page .pr-panel { padding: 18px 15px; border-radius: 20px; }
    .prediksi-page .pr-panel-title { font-size: 18px; }
    .prediksi-page .pr-banner { padding: 18px 16px 20px; border-radius: 20px; }
    .prediksi-page .pr-banner-watermark { display: none; }
    .prediksi-page .pr-pathway-btn { padding: 11px 13px; }
    .prediksi-page .pr-chip-btn { font-size: 11.5px; padding: 6px 10px; }
    .prediksi-page .pr-dd-trigger { padding: 10px 12px; }
    .prediksi-page .pr-dd-input { font-size: 13.5px; }
    .prediksi-page .pr-dd-opt { flex-wrap: wrap; align-items: flex-start; gap: 6px 10px; }
    .prediksi-page .pr-grid-4,
    .prediksi-page .pr-subtes-grid { grid-template-columns: 1fr; }
    .prediksi-page .pr-input-box,
    .prediksi-page .pr-ref-card,
    .prediksi-page .pr-fb-card,
    .prediksi-page .pr-pdf-card { padding: 16px; }
    .prediksi-page .pr-weight-bar {
      flex-direction: column;
      height: auto !important;
      border-radius: 14px;
    }
    .prediksi-page .pr-weight-seg {
      width: 100% !important;
      white-space: normal;
      text-align: center;
      padding: 8px 12px;
      line-height: 1.35;
    }
    .prediksi-page .pr-weight-seg + .pr-weight-seg {
      border-top: 1px solid rgba(255, 255, 255, 0.22);
    }
    .prediksi-page .pr-table th,
    .prediksi-page .pr-table td { padding: 8px 10px; font-size: 12px; }
    .prediksi-page .pr-pdf-btn,
    .prediksi-page .pr-btn-submit,
    .prediksi-page .pr-cta-strip .pr-btn {
      width: 100%;
      justify-content: center;
    }
    .prediksi-page .pr-btn-row { width: 100%; }
    .prediksi-page .pr-legend {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 6px 12px;
    }
    .prediksi-page .pr-quote-box { padding: 14px 16px; gap: 12px; }
    .prediksi-page .pr-quote-text { font-size: 14.5px; }
    .prediksi-page .pr-cta-strip { padding: 26px 18px; border-radius: 22px; }
  }

</style>


<div class="prediksi-page" id="prediksiTop">
  <section class="pr-hero">
    <div class="pr-wrap">
      @include('info-kampus._gold')
      @include('info-kampus._tabs', ['active' => 'prediksi'])

      <div class="pr-banner">
        <div class="pr-banner-watermark"><svg width="160" height="160" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 10 A8 8 0 1 0 18 10 A8 8 0 1 0 2 10 Z"/><circle cx="10" cy="10" r="4.13"/><circle cx="10" cy="10" r="1.37" fill="currentColor" stroke="none"/></svg></div>
        <div class="pr-banner-top">
          <div class="pr-brand-chip">
            <img src="{{ asset('images/logo_format.png') }}" alt="Logo FORMAT-R UNESA">
            <span>FORMAT-R UNESA · Layanan Informasi Siswa SMA/SMK/MA</span>
          </div>
          <div class="pr-badge-pill">
            <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4.52 7.26 A5.74 5.74 0 1 0 16.02 7.26 A5.74 5.74 0 1 0 4.52 7.26 Z"/><path d="M6.99 11.98 L6.10 16.19 A1.09 1.09 0 0 0 7.68 17.39 L9.63 16.35 A1.36 1.36 0 0 1 10.91 16.35 L12.86 17.39 A1.09 1.09 0 0 0 14.44 16.19 L13.55 11.98"/></svg>
            <span>Data Resmi Admisi UNESA 2024-2026 (119 Prodi)</span>
          </div>
        </div>
        <div class="pr-banner-cap">
          <div class="pr-eb">Kalkulator Strategi Masuk UNESA · Jalur SNBT &amp; SNBP</div>
          <h1>Cek Peluang &amp; Prediksi Masuk <span class="ik-gold">UNESA</span> 2027</h1>
          <p>Pilih program studi tujuan untuk melihat rasio keketatan, rentang skor aman UTBK, serta mata pelajaran pendukung resmi SNBP, lalu simulasikan nilaimu sesuai mekanisme penilaian tiap jalur.</p>
        </div>
      </div>

      <div class="pr-notice">
        <svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.76 2.69 C9.49 2.21 10.50 2.21 11.23 2.69 C12.52 3.54 13.75 4.08 14.92 4.24 A2.13 2.13 0 0 1 17 6.37 L17 10 C17 13.84 14.36 16.4 11.23 17.84 C10.44 18.21 9.55 18.21 8.76 17.84 C5.63 16.4 3 13.84 3 10 L3 6.37 A2.13 2.13 0 0 1 5.07 4.24 C6.24 4.08 7.48 3.54 8.76 2.69 Z"/><path d="M7.2 10 L8.27 11.02 C8.76 11.49 9.55 11.49 10.04 11.02 L12.8 8.4"/></svg>
        <div>
          <strong>Catatan Penting:</strong> Seluruh prediksi status, rentang skor aman 2027, dan simulasi peluang pada halaman ini hanya <strong>bersifat sebagai referensi awal</strong> untuk membantu strategi belajar dan pemilihan prodi, bukan ketetapan resmi maupun jaminan kelulusan SNPMB/UNESA.
        </div>
      </div>
    </div>
  </section>

  <main class="pr-main">
    <div class="pr-wrap">
      <!-- PANEL UTAMA -->
      <section class="pr-panel">
        <div class="pr-panel-head">
          <h2 class="pr-panel-title">
            <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 16 L4 4.87 A2.83 2.83 0 0 1 6.75 2 L15 2 A1.03 1.03 0 0 1 16 3.04 L16 14 L6 14 A2.06 2.06 0 0 0 4 16 Z"/><path d="M16 14 L16 17 A1.03 1.03 0 0 1 15 18 L6 18 A2.06 2.06 0 0 1 4 16"/><path d="M7.5 8.26 L8.46 9.26 C8.89 9.71 9.60 9.71 10.03 9.26 L13 6.17"/></svg>
            <span>Kalkulator Peluang &amp; Referensi Penilaian</span>
          </h2>
          <div class="pr-presets" id="prPresetsBar">
            <button type="button" class="pr-chip-btn" id="prPresetSnbt">Contoh SNBT: Kedokteran</button>
            <button type="button" class="pr-chip-btn" id="prPresetSubtes">Contoh SNBT: 7 Subtes TI</button>
            <button type="button" class="pr-chip-btn" id="prPresetSnbp">Contoh SNBP: Psikologi + TKA</button>
            <button type="button" class="pr-chip-btn" id="prPresetRec">Contoh: Rekomendasi Skor</button>
            <button type="button" class="pr-chip-btn" id="prResetBtn">Reset</button>
          </div>
        </div>

        <!-- 3 TAB UTAMA (SNBT, SNBP, REFERENSI & MASUKAN) -->
        <span class="pr-lbl">Pilih Menu Utama</span>
        <div class="pr-pathway-tabs" role="tablist" aria-label="Pilih Menu Halaman Prediksi">
          <button type="button" class="pr-pathway-btn active" id="prTabSnbt" role="tab" aria-selected="true">
            <div class="pr-pathway-left">
              <div class="pr-pathway-ico"><svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M11.00 2 L7.54 2 C4.49 2 4 2.59 4 6.16 L4 13.55 C4 17.36 4.60 18 8.52 18 L11.54 18 C15.39 18 16 17.36 16 13.55 L16 7.59 A1.5 1.5 0 0 0 15.59 6.51 L12.18 2.48 A1.5 1.5 0 0 0 11.00 2 Z"/><path d="M12 2.55 L12 4.77 A2 2 0 0 0 13.92 7 L15.53 7"/><path d="M7 14.89 L7 12.5 M10 14.89 L10 9.87 M13 14.89 L13 11.30"/></svg></div>
              <div>
                <div class="pr-pathway-name">Jalur SNBT (UTBK)</div>
                <div class="pr-pathway-sub">Input cepat atau 7 subtes IRT</div>
              </div>
            </div>
          </button>

          <button type="button" class="pr-pathway-btn" id="prTabSnbp" role="tab" aria-selected="false">
            <div class="pr-pathway-left">
              <div class="pr-pathway-ico"><svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4.52 7.26 A5.74 5.74 0 1 0 16.02 7.26 A5.74 5.74 0 1 0 4.52 7.26 Z"/><path d="M6.99 11.98 L6.10 16.19 A1.09 1.09 0 0 0 7.68 17.39 L9.63 16.35 A1.36 1.36 0 0 1 10.91 16.35 L12.86 17.39 A1.09 1.09 0 0 0 14.44 16.19 L13.55 11.98"/></svg></div>
              <div>
                <div class="pr-pathway-name">Jalur SNBP (Rapor &amp; TKA)</div>
                <div class="pr-pathway-sub">Mapel Kepmen 102/2025 &amp; skor TKA</div>
              </div>
            </div>
          </button>

          <button type="button" class="pr-pathway-btn" id="prTabRef" role="tab" aria-selected="false">
            <div class="pr-pathway-left">
              <div class="pr-pathway-ico"><svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 16 L4 4.75 A2.83 2.83 0 0 1 6.75 2 L15 2 A1.03 1.03 0 0 1 16 3 L16 14 L6 14 A2.06 2.06 0 0 0 4 16 Z"/><path d="M16 14 L16 17 A1.03 1.03 0 0 1 15 18 L6 18 A2.06 2.06 0 0 1 4 16"/><path d="M8 6 L12.5 6"/></svg></div>
              <div>
                <div class="pr-pathway-name">Referensi &amp; Masukan</div>
                <div class="pr-pathway-sub">Rumus penilaian &amp; kirim saran admin</div>
              </div>
            </div>
          </button>
        </div>

        <!-- BLOK PILIHAN PRODI (TAMPIL PADA TAB SNBT & SNBP) -->
        <div id="prProdiSection" style="margin-bottom:18px;">
          <label for="prProdiSearch" class="pr-lbl">Pilihan Program Studi UNESA (Kode Prodi &amp; Nama Prodi)</label>
          <div class="pr-dd-wrap" id="prDropdownRoot">
            <div class="pr-dd-trigger">
              <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="8.59" cy="8.59" r="7.01"/><path d="M13.93 13.93 L17.57 17.57"/></svg>
              <input id="prProdiSearch" class="pr-dd-input" type="text" autocomplete="off"
                placeholder="Ketik kode prodi atau nama prodi (misal: 13831090, Kedokteran, Psikologi, Teknik, DKV, D4)...">
              <button type="button" id="prClearProdi" class="pr-icon-btn" style="display:none;" aria-label="Hapus pilihan prodi">
                <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4.8 4.8 L15.2 15.2 M15.2 4.8 L4.8 15.2"/></svg>
              </button>
              <button type="button" id="prToggleDropdown" class="pr-icon-btn" aria-label="Buka daftar prodi">
                <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5.32 7.66 L8.52 10.86 C9.34 11.68 10.65 11.68 11.47 10.86 L14.68 7.66"/></svg>
              </button>
            </div>
            <div id="prProdiMenu" class="pr-dd-menu pr-hidden">
              <div class="pr-dd-bar">
                <span id="prProdiCount">Menampilkan 119 program studi</span>
                <label style="display:inline-flex;align-items:center;gap:6px;cursor:pointer;">
                  <input type="checkbox" id="prOnlyPortfolio" style="accent-color:var(--pr-blue);">
                  <span>Hanya Prodi Portofolio (16)</span>
                </label>
              </div>
              <div id="prProdiList" class="pr-dd-list"></div>
            </div>
          </div>
        </div>

        <!-- ==================== PANEL TAB A: JALUR SNBT ==================== -->
        <div id="prPanelSnbt" class="pr-input-box">
          <div class="pr-input-box-head">
            <div>
              <span class="pr-box-tag">Simulasi Jalur SNBT (UTBK Berbasis IRT · Skala 200 - 1000)</span>
              <p class="pr-help" style="margin-top:2px;">Pilih pengisian cepat 1 skor rata-rata atau rinci per subtes untuk melihat analisis subtes prioritas prodi.</p>
            </div>
            <div class="pr-seg-bar" role="group" aria-label="Mode Input Skor SNBT">
              <button type="button" class="pr-seg-btn active" id="prSnbtModeFast">Input Cepat</button>
              <button type="button" class="pr-seg-btn" id="prSnbtModeDetail">Rinci 7 Subtes</button>
            </div>
          </div>

          <div id="prSnbtFastWrap">
            <label for="prUtbk" class="pr-field-sub">
              <span>Skor UTBK / Rata-rata Tryout (Opsional)</span>
              <span class="pr-scale-hint">Kosongkan prodi di atas bila ingin rekomendasi prodi otomatis</span>
            </label>
            <input id="prUtbk" class="pr-num-input" type="number" min="200" max="1000" step="0.5" placeholder="Contoh: 620">
            <p class="pr-help" style="margin-top:6px;">Skor juga dapat digeser langsung pada tabung peta posisi skor di bagian hasil.</p>
          </div>

          <div id="prSnbtDetailWrap" class="pr-hidden" style="display:flex;flex-direction:column;gap:12px;">
            <div class="pr-subtes-grid">
              <div>
                <label for="prSubPU" class="pr-field-sub"><span>Penalaran Umum (PU)</span><span id="prPrioPU"></span></label>
                <input id="prSubPU" data-sub="PU" class="pr-num-input pr-subtes-inp" type="number" min="200" max="1000" step="1" placeholder="610">
              </div>
              <div>
                <label for="prSubPPU" class="pr-field-sub"><span>Pengetahuan Umum (PPU)</span><span id="prPrioPPU"></span></label>
                <input id="prSubPPU" data-sub="PPU" class="pr-num-input pr-subtes-inp" type="number" min="200" max="1000" step="1" placeholder="595">
              </div>
              <div>
                <label for="prSubPBM" class="pr-field-sub"><span>Bacaan &amp; Menulis (PBM)</span><span id="prPrioPBM"></span></label>
                <input id="prSubPBM" data-sub="PBM" class="pr-num-input pr-subtes-inp" type="number" min="200" max="1000" step="1" placeholder="605">
              </div>
              <div>
                <label for="prSubPK" class="pr-field-sub"><span>Pengetahuan Kuantitatif (PK)</span><span id="prPrioPK"></span></label>
                <input id="prSubPK" data-sub="PK" class="pr-num-input pr-subtes-inp" type="number" min="200" max="1000" step="1" placeholder="635">
              </div>
              <div>
                <label for="prSubLBI" class="pr-field-sub"><span>Literasi B. Indonesia (LBI)</span><span id="prPrioLBI"></span></label>
                <input id="prSubLBI" data-sub="LBI" class="pr-num-input pr-subtes-inp" type="number" min="200" max="1000" step="1" placeholder="620">
              </div>
              <div>
                <label for="prSubLBE" class="pr-field-sub"><span>Literasi B. Inggris (LBE)</span><span id="prPrioLBE"></span></label>
                <input id="prSubLBE" data-sub="LBE" class="pr-num-input pr-subtes-inp" type="number" min="200" max="1000" step="1" placeholder="615">
              </div>
              <div>
                <label for="prSubPM" class="pr-field-sub"><span>Penalaran Matematika (PM)</span><span id="prPrioPM"></span></label>
                <input id="prSubPM" data-sub="PM" class="pr-num-input pr-subtes-inp" type="number" min="200" max="1000" step="1" placeholder="645">
              </div>
              <div style="display:flex;flex-direction:column;justify-content:flex-end;">
                <div class="pr-subtes-bar" style="height:100%;flex-direction:column;align-items:flex-start;justify-content:center;gap:2px;">
                  <span style="font-size:11px;font-weight:800;text-transform:uppercase;color:var(--pr-navy-soft);">Rata-rata 7 Subtes</span>
                  <span id="prSubAvgText" style="font-family:'JetBrains Mono',monospace;font-size:17px;font-weight:800;color:var(--pr-blue-dark);">-</span>
                </div>
              </div>
            </div>
            <p class="pr-help">Catatan IRT SNPMB: tidak ada pengurangan nilai (sistem minus) untuk jawaban salah, sehingga seluruh butir soal wajib dijawab. Subtes bertanda <strong>Prioritas</strong> memiliki relevansi tinggi dengan rumpun prodi pilihanmu.</p>
          </div>
        </div>

        <!-- ==================== PANEL TAB B: JALUR SNBP ==================== -->
        <div id="prPanelSnbp" class="pr-input-box pr-hidden">
          <div class="pr-input-box-head">
            <div>
              <span class="pr-box-tag">Simulasi Jalur SNBP (Kepmendikdasmen No. 102/M/2025 &amp; Validator TKA)</span>
              <p class="pr-help" style="margin-top:2px;">Komponen 1 (min. 50% rata-rata seluruh mapel) + Komponen 2 (maks. 50% mapel pendukung prodi, prestasi &amp; portofolio).</p>
            </div>
            <div class="pr-seg-bar" role="group" aria-label="Jenis Kurikulum Sekolah">
              <button type="button" class="pr-seg-btn active" id="prSchoolSma">SMA / MA</button>
              <button type="button" class="pr-seg-btn" id="prSchoolSmk">SMK / MAK</button>
            </div>
          </div>

          <div id="prMapelBanner" class="pr-mapel-banner"></div>

          <!-- Baris 1: Nilai Rapor (Skala 0 - 100) -->
          <div class="pr-grid-3">
            <div>
              <label for="prRapor" class="pr-field-sub">
                <span>Rata-rata Rapor Sem 1-5</span>
                <span class="pr-tag" style="font-size:10px;padding:2px 7px;">Min. 50%</span>
              </label>
              <input id="prRapor" class="pr-num-input" type="number" min="50" max="100" step="0.1" placeholder="Contoh: 90.5">
            </div>

            <div>
              <label for="prMapel1" class="pr-field-sub">
                <span id="prMapel1Label">Nilai Mapel Pendukung 1</span>
                <span class="pr-tag" style="font-size:10px;padding:2px 7px;">Maks. 50%</span>
              </label>
              <input id="prMapel1" class="pr-num-input" type="number" min="50" max="100" step="0.1" placeholder="Contoh: 92.0">
            </div>

            <div id="prMapel2Wrap">
              <label for="prMapel2" class="pr-field-sub">
                <span id="prMapel2Label">Nilai Mapel Pendukung 2</span>
                <span class="pr-tag" style="font-size:10px;padding:2px 7px;">Maks. 50%</span>
              </label>
              <input id="prMapel2" class="pr-num-input" type="number" min="50" max="100" step="0.1" placeholder="Contoh: 89.5">
            </div>

            <div id="prMapelSingleNote" class="pr-hidden" style="display:flex;align-items:center;padding:11px 13px;border-radius:12px;background:var(--pr-card);border:1px dashed var(--pr-sky-line);font-size:12px;color:var(--pr-navy-soft);">
              <span>Sesuai Kepmendikdasmen No. 102/M/2025, rumpun prodi ini berfokus pada <strong>1 mata pelajaran pendukung utama</strong> di samping rata-rata rapor umum.</span>
            </div>
          </div>

          <!-- Baris 2: Input Manual Skor TKA (200 - 800), Prestasi, Akreditasi -->
          <div class="pr-grid-3">
            <div>
              <label for="prTkaScore" class="pr-field-sub">
                <span>Skor TKA (200 - 800, Opsional)</span>
                <span id="prTkaBadge" class="pr-tag" style="font-size:10px;padding:2px 7px;">Validator</span>
              </label>
              <input id="prTkaScore" class="pr-num-input" type="number" min="200" max="800" step="0.5" placeholder="Contoh: 685">
            </div>

            <div class="pr-dd-wrap" id="prPrestasiRoot">
              <span class="pr-field-sub"><span>Prestasi Terbaik (Maks. 3)</span></span>
              <input type="hidden" id="prPrestasi" value="0">
              <button type="button" id="prPrestasiBtn" class="pr-dd-trigger pr-mini-dd">
                <span id="prPrestasiLabel" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">Belum ada</span>
                <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5.32 7.66 L8.52 10.86 C9.34 11.68 10.65 11.68 11.47 10.86 L14.68 7.66"/></svg>
              </button>
              <div id="prPrestasiMenu" class="pr-dd-menu pr-hidden"></div>
            </div>

            <div class="pr-dd-wrap" id="prAkredRoot">
              <span class="pr-field-sub"><span>Akreditasi Sekolah</span></span>
              <input type="hidden" id="prAkred" value="A">
              <button type="button" id="prAkredBtn" class="pr-dd-trigger pr-mini-dd">
                <span id="prAkredLabel" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">Akreditasi A</span>
                <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5.32 7.66 L8.52 10.86 C9.34 11.68 10.65 11.68 11.47 10.86 L14.68 7.66"/></svg>
              </button>
              <div id="prAkredMenu" class="pr-dd-menu pr-hidden"></div>
            </div>
          </div>

          <p class="pr-help">
            <strong>Info Skala TKA (Kepmendikdasmen No. 56 Tahun 2026):</strong> Nilai TKA SMA/MA/SMK menggunakan skala IRT <strong>200 - 800</strong> (Istimewa ≥ 725 · Baik 650 - 724,99 · Memadai 525 - 649,99 · Kurang &lt; 525). Kosongkan kolom ini jika belum mengikuti TKA. Penjelasan lengkap rumus penilaian tersedia pada tab <button type="button" class="pr-link-btn" id="prJumpRefFromSnbp">Referensi &amp; Masukan</button>.
          </p>
        </div>

        <!-- ==================== PANEL TAB C: REFERENSI & MASUKAN ==================== -->
        <div id="prPanelRef" class="pr-input-box pr-hidden" style="gap:18px;">
          <div class="pr-input-box-head">
            <div>
              <span class="pr-box-tag">Transparansi Rumus Penilaian, Sumber Resmi &amp; Kotak Masukan Admin</span>
              <p class="pr-help" style="margin-top:2px;">Seluruh acuan data, persamaan perhitungan, serta ruang saran/kritik untuk pengembangan kalkulator ke depannya.</p>
            </div>
          </div>

          <!-- 1. Sumber Data & Regulasi -->
          <div class="pr-ref-card">
            <h3 style="font-size:18px;">1. Sumber Data Primer &amp; Dasar Regulasi Resmi</h3>
            <ul class="pr-diag-list" style="margin-top:0;">
              <li><svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.76 2.69 C9.49 2.21 10.50 2.21 11.23 2.69 C12.52 3.54 13.75 4.08 14.92 4.24 A2.13 2.13 0 0 1 17 6.37 L17 10 C17 13.84 14.36 16.4 11.23 17.84 C10.44 18.21 9.55 18.21 8.76 17.84 C5.63 16.4 3 13.84 3 10 L3 6.37 A2.13 2.13 0 0 1 5.07 4.24 C6.24 4.08 7.48 3.54 8.76 2.69 Z"/><path d="M7.2 10 L8.27 11.02 C8.76 11.49 9.55 11.49 10.04 11.02 L12.8 8.4"/></svg><span><strong>Data Primer UTBK &amp; Persaingan UNESA (2024 - 2026):</strong> Seluruh angka skor Minimum, Rataan, Maksimum UTBK (119 prodi) dan rasio pendaftar dibanding daya tampung SNBP/SNBT 2026/2027 diambil langsung dari portal resmi <a href="https://admisi.unesa.ac.id" target="_blank" rel="noopener noreferrer" style="color:var(--pr-blue-dark);text-decoration:underline;font-weight:700;">admisi.unesa.ac.id</a>.</span></li>
              <li><svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 16 L4 4.87 A2.83 2.83 0 0 1 6.75 2 L15 2 A1.03 1.03 0 0 1 16 3.04 L16 14 L6 14 A2.06 2.06 0 0 0 4 16 Z"/><path d="M16 14 L16 17 A1.03 1.03 0 0 1 15 18 L6 18 A2.06 2.06 0 0 1 4 16"/><path d="M7.5 8.26 L8.46 9.26 C8.89 9.71 9.60 9.71 10.03 9.26 L13 6.17"/></svg><span><strong>Kepmendikdasmen No. 102/M/2025 (<a href="https://jdih.kemendikdasmen.go.id" target="_blank" rel="noopener noreferrer" style="color:var(--pr-blue-dark);text-decoration:underline;">JDIH Kemendikdasmen</a> &amp; <a href="https://snpmb.id" target="_blank" rel="noopener noreferrer" style="color:var(--pr-blue-dark);text-decoration:underline;">snpmb.id</a>):</strong> Menetapkan daftar resmi Mata Pelajaran Pendukung program studi pada seleksi SNBP (mencabut Kepmendikbudristek No. 345/M/2022) sekaligus rujukan mapel pilihan TKA, termasuk ketentuan mapel keahlian &amp; PKK untuk SMK/MAK.</span></li>
              <li><svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4.52 7.26 A5.74 5.74 0 1 0 16.02 7.26 A5.74 5.74 0 1 0 4.52 7.26 Z"/><path d="M6.99 11.98 L6.10 16.19 A1.09 1.09 0 0 0 7.68 17.39 L9.63 16.35 A1.36 1.36 0 0 1 10.91 16.35 L12.86 17.39 A1.09 1.09 0 0 0 14.44 16.19 L13.55 11.98"/></svg><span><strong>Permendikdasmen No. 9 Tahun 2025 &amp; Kepmendikdasmen No. 56 Tahun 2026 (<a href="https://tka.kemendikdasmen.go.id" target="_blank" rel="noopener noreferrer" style="color:var(--pr-blue-dark);text-decoration:underline;">tka.kemendikdasmen.go.id</a>):</strong> Mengatur Tes Kemampuan Akademik (TKA) SMA/MA/SMK berskala IRT <strong>200 - 800</strong> (predikat Istimewa ≥ 725,00) yang berfungsi sebagai validator objektivitas nilai rapor pada jalur SNBP.</span></li>
            </ul>

            <div>
              <span class="pr-lbl" style="margin-bottom:8px;">Tautan Langsung Rekap Nilai UTBK Admisi UNESA &amp; Referensi Resmi</span>
              <div class="pr-ref-links-grid">
                <a class="pr-ref-link" href="https://admisi.unesa.ac.id/page/daftar-nilai-utbk-lolos-unesa-tahun-2026" target="_blank" rel="noopener noreferrer">
                  <div class="pr-ref-link-main">
                    <span class="pr-ref-link-title">Rekap Nilai UTBK Lolos UNESA 2026</span>
                    <span class="pr-ref-link-sub">admisi.unesa.ac.id · Skor Min, Rataan &amp; Max 119 Prodi</span>
                  </div>
                  <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
                </a>
                <a class="pr-ref-link" href="https://admisi.unesa.ac.id/page/daftar-nilai-utbk-lolos-unesa-tahun-2025" target="_blank" rel="noopener noreferrer">
                  <div class="pr-ref-link-main">
                    <span class="pr-ref-link-title">Rekap Nilai UTBK Lolos UNESA 2025</span>
                    <span class="pr-ref-link-sub">admisi.unesa.ac.id · Acuan Tren Tahun 2025</span>
                  </div>
                  <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
                </a>
                <a class="pr-ref-link" href="https://admisi.unesa.ac.id/page/daftar-nilai-utbk-lolos-unesa-tahun-2024" target="_blank" rel="noopener noreferrer">
                  <div class="pr-ref-link-main">
                    <span class="pr-ref-link-title">Rekap Nilai UTBK Lolos UNESA 2024</span>
                    <span class="pr-ref-link-sub">admisi.unesa.ac.id · Acuan Tren Tahun 2024</span>
                  </div>
                  <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
                </a>
                <a class="pr-ref-link" href="https://admisi.unesa.ac.id/page/data-persaingan-pendaftar-20262027" target="_blank" rel="noopener noreferrer">
                  <div class="pr-ref-link-main">
                    <span class="pr-ref-link-title">Data Persaingan SNBP &amp; SNBT 2026/2027</span>
                    <span class="pr-ref-link-sub">admisi.unesa.ac.id · Pendaftar &amp; Diterima per Prodi</span>
                  </div>
                  <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
                </a>
                <a class="pr-ref-link" href="https://admisi.unesa.ac.id/page/daya-tampung-unesa-2026" target="_blank" rel="noopener noreferrer">
                  <div class="pr-ref-link-main">
                    <span class="pr-ref-link-title">Daya Tampung Resmi UNESA 2026</span>
                    <span class="pr-ref-link-sub">admisi.unesa.ac.id · Kuota SNBP, SNBT &amp; Mandiri</span>
                  </div>
                  <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
                </a>
                <a class="pr-ref-link" href="https://snpmb.id" target="_blank" rel="noopener noreferrer">
                  <div class="pr-ref-link-main">
                    <span class="pr-ref-link-title">Portal Resmi SNPMB Kemdiktisaintek</span>
                    <span class="pr-ref-link-sub">snpmb.id · Ketentuan Resmi SNBP &amp; UTBK-SNBT</span>
                  </div>
                  <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
                </a>
                <a class="pr-ref-link" href="https://jdih.kemendikdasmen.go.id" target="_blank" rel="noopener noreferrer">
                  <div class="pr-ref-link-main">
                    <span class="pr-ref-link-title">JDIH Kemendikdasmen (Regulasi Resmi)</span>
                    <span class="pr-ref-link-sub">Kepmen No. 102/M/2025, Permen 9/2025 &amp; Kepmen 56/2026</span>
                  </div>
                  <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
                </a>
                <a class="pr-ref-link" href="https://tka.kemendikdasmen.go.id" target="_blank" rel="noopener noreferrer">
                  <div class="pr-ref-link-main">
                    <span class="pr-ref-link-title">Portal Resmi TKA Kemendikdasmen</span>
                    <span class="pr-ref-link-sub">tka.kemendikdasmen.go.id · Pedoman &amp; Skala IRT 200-800</span>
                  </div>
                  <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
                </a>
              </div>
            </div>
          </div>

          <!-- 2. Rumus SNBT (Visual Step-by-Step + Studi Kasus Nyata) -->
          <div class="pr-ref-card">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
              <div>
                <span class="pr-box-tag">Jalur Tes Nasional (UTBK)</span>
                <h3 style="font-size:19px;margin-top:2px;">2. Cara Menghitung Rentang Skor Aman SNBT 2027</h3>
              </div>
              <span class="pr-tag green">Model Hibrida 3 Tahap</span>
            </div>
            <p style="font-size:13.3px;color:var(--pr-navy-soft);">Agar target belajar siswa tidak terlalu rendah (mepet batas pas-pasan) dan tidak terlalu tinggi di luar jangkauan, kalkulator menghitung <strong>2 titik acuan</strong> lalu menggabungkannya menjadi satu rentang aman:</p>

            <!-- 3 Kartu Langkah Visual SNBT -->
            <div class="pr-step-grid">
              <div class="pr-step-card">
                <div class="pr-step-head">
                  <span class="pr-step-num">1</span>
                  <div class="pr-step-title">Posisi Aman 2026 (Kuartil Atas)</div>
                </div>
                <div class="pr-eq-pill">Q26 = Rataan 2026 + (35% × Selisih ke Skor Max 2026)</div>
                <p class="pr-step-desc">Mengambil posisi <strong>35% di atas rata-rata</strong> menuju skor tertinggi tahun 2026. Tujuannya agar siswa menargetkan papan atas peserta lolos, bukan sekadar batas minimum.</p>
              </div>

              <div class="pr-step-card">
                <div class="pr-step-head">
                  <span class="pr-step-num">2</span>
                  <div class="pr-step-title">Proyeksi Tren 3 Tahun (WMA)</div>
                </div>
                <div class="pr-eq-pill">WMA = (50%×R26) + (30%×R25) + (20%×R24) + 15 poin</div>
                <p class="pr-step-desc">Tahun terbaru diberi bobot paling besar lalu ditambah <strong>cadangan 15 poin</strong> untuk mengantisipasi naiknya persaingan. <em>(Data 2 tahun: 65% + 35% + 15; prodi baru 1 tahun: R26 + 15).</em></p>
                <div class="pr-weight-bar" aria-label="Proporsi bobot 3 tahun">
                  <div class="pr-weight-seg" style="width:50%;background:#164A99;">2026 · 50%</div>
                  <div class="pr-weight-seg" style="width:30%;background:#1D5DBF;">2025 · 30%</div>
                  <div class="pr-weight-seg" style="width:20%;background:#4E8FE0;">2024</div>
                </div>
              </div>

              <div class="pr-step-card">
                <div class="pr-step-head">
                  <span class="pr-step-num">3</span>
                  <div class="pr-step-title">Bentuk Rentang Aman 2027</div>
                </div>
                <div class="pr-eq-pill">Aman Bawah = nilai kecil(Q26, WMA)<br>Aman Atas = nilai besar(Q26, WMA)</div>
                <p class="pr-step-desc"><strong>Aman Bawah</strong> menjadi target realistis yang sudah aman, sedangkan <strong>Aman Atas</strong> untuk antisipasi maksimal. Bila jaraknya &lt; 8 poin, dilebarkan menjadi 10 poin agar rentang jelas terbaca.</p>
              </div>
            </div>

            <!-- Studi Kasus Nyata SNBT -->
            <div class="pr-example-box">
              <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                <strong style="color:var(--pr-green);">Contoh Perhitungan Nyata · S1 Kedokteran UNESA</strong>
                <span style="font-size:11.5px;color:var(--pr-navy-soft);">Rataan 2024: 687,40 · 2025: 712,05 · 2026: 663,96 · Max 2026: 685,71</span>
              </div>
              <div class="pr-example-grid">
                <div class="pr-example-item">
                  <strong>Tahap 1 (Q26)</strong>
                  <div class="pr-ex-math">663,96 + 0,35 × (685,71 - 663,96)</div>
                  <div style="margin-top:3px;">Hasil: <strong style="color:var(--pr-blue-dark);">671,57</strong></div>
                </div>
                <div class="pr-example-item">
                  <strong>Tahap 2 (Tren WMA + 15)</strong>
                  <div class="pr-ex-math">(0,50×663,96) + (0,30×712,05) + (0,20×687,40) + 15</div>
                  <div style="margin-top:3px;">Hasil: <strong style="color:var(--pr-blue-dark);">698,08</strong></div>
                </div>
                <div class="pr-example-item" style="background:var(--pr-card-soft);">
                  <strong>Hasil Akhir Rentang Aman 2027</strong>
                  <div style="font-family:'JetBrains Mono',monospace;font-size:15px;font-weight:800;color:var(--pr-green);margin-top:4px;">671,57 s.d. 698,08</div>
                  <div style="font-size:11px;color:var(--pr-navy-soft);margin-top:2px;">Skor ≥ 698,08 masuk kategori Sangat Aman.</div>
                </div>
              </div>
            </div>

            <!-- Tabel Status SNBT -->
            <div class="pr-table-wrap">
              <table class="pr-table">
                <thead>
                  <tr><th>Status Peluang SNBT</th><th>Syarat Skor UTBK</th><th>Arti &amp; Saran untuk Siswa</th></tr>
                </thead>
                <tbody>
                  <tr><td><span class="pr-tag green">Sangat Aman</span></td><td>Skor ≥ Aman Atas</td><td>Melampaui target antisipasi tren 3 tahun dan kuartil atas 2026. Pertahankan konsistensi!</td></tr>
                  <tr><td><span class="pr-tag green">Masuk Zona Aman</span></td><td>Aman Bawah ≤ Skor &lt; Aman Atas</td><td>Sudah masuk koridor aman realistis. Jaga stabilitas skor di subtes prioritas.</td></tr>
                  <tr><td><span class="pr-tag">Kompetitif</span></td><td>Rataan 2026 ≤ Skor &lt; Aman Bawah</td><td>Di atas rata-rata lolos 2026; tingkatkan sedikit lagi untuk menembus zona aman.</td></tr>
                  <tr><td><span class="pr-tag gold">Peluang Terbuka</span></td><td>Min 2026 ≤ Skor &lt; Rataan 2026</td><td>Di atas batas terbawah 2026; wajib perkuat latihan dan siapkan pilihan ke-2 strategis.</td></tr>
                  <tr><td><span class="pr-tag red">Tantangan Tinggi</span></td><td>Skor &lt; Min 2026</td><td>Masih di bawah batas minimum 2026; pertimbangkan latihan intensif atau prodi serumpun.</td></tr>
                </tbody>
              </table>
            </div>

            <!-- Info 7 Subtes IRT -->
            <div class="pr-grid-2">
              <div class="pr-step-card">
                <div class="pr-step-title">4 Subtes TPS (Tes Potensi Skolastik)</div>
                <p class="pr-step-desc"><strong>PU</strong> (Penalaran Umum), <strong>PPU</strong> (Pengetahuan &amp; Pemahaman Umum), <strong>PBM</strong> (Pemahaman Bacaan &amp; Menulis), dan <strong>PK</strong> (Pengetahuan Kuantitatif).</p>
              </div>
              <div class="pr-step-card">
                <div class="pr-step-title">3 Subtes Literasi &amp; Prinsip IRT</div>
                <p class="pr-step-desc"><strong>LBI</strong> (Literasi B. Indonesia), <strong>LBE</strong> (Literasi B. Inggris), dan <strong>PM</strong> (Penalaran Matematika). Metode <strong>IRT tanpa sistem minus</strong> (salah/kosong = 0), jadi pastikan seluruh soal dijawab.</p>
              </div>
            </div>
          </div>

          <!-- 3. Rumus SNBP (Bilah Proporsi 50:50 + Langkah Visual + Studi Kasus Nyata) -->
          <div class="pr-ref-card">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
              <div>
                <span class="pr-box-tag">Jalur Prestasi Nasional (Rapor &amp; TKA)</span>
                <h3 style="font-size:19px;margin-top:2px;">3. Cara Menghitung Simulasi Kesiapan SNBP (50:50 &amp; TKA)</h3>
              </div>
              <span class="pr-tag">Kepmen 102/M/2025 · TKA 200-800</span>
            </div>
            <p style="font-size:13.3px;color:var(--pr-navy-soft);">Penilaian SNBP tidak hanya melihat rata-rata seluruh rapor, tetapi membagi bobot secara berimbang antara capaian umum dan mata pelajaran pendukung prodi, lalu divalidasi dengan skor <strong>TKA</strong>:</p>

            <!-- Bilah Proporsi Visual 50:50 -->
            <div>
              <div class="pr-lbl" style="margin-bottom:6px;">Proporsi Bobot Komponen Resmi SNPMB</div>
              <div class="pr-weight-bar" style="height:34px;font-size:11.5px;">
                <div class="pr-weight-seg" style="width:50%;background:#164A99;">Komponen 1 · Min. 50% (Rapor Umum Sem 1-5)</div>
                <div class="pr-weight-seg" style="width:50%;background:#14784D;">Komponen 2 · Maks. 50% (Mapel Pendukung, Prestasi &amp; Portofolio)</div>
              </div>
            </div>

            <!-- 2 Kartu Tahap Visual SNBP -->
            <div class="pr-grid-2">
              <div class="pr-step-card">
                <div class="pr-step-head">
                  <span class="pr-step-num">1</span>
                  <div class="pr-step-title">Hitung Nilai Dasar 50 : 50</div>
                </div>
                <div class="pr-eq-pill">Nilai Dasar = (50% × Rapor Umum) + (50% × Rata-rata Mapel Pendukung)</div>
                <p class="pr-step-desc">Siswa <strong>SMA/MA</strong> menggunakan 1 - 2 Mapel Pendukung prodi (Kepmendikdasmen No. 102/M/2025). Siswa <strong>SMK/MAK</strong> menggunakan Dasar/Konsentrasi Keahlian &amp; PKK. Jika nilai mapel pendukung lebih rendah dari rapor umum, nilai dasar otomatis ikut tertarik turun.</p>
              </div>

              <div class="pr-step-card">
                <div class="pr-step-head">
                  <span class="pr-step-num">2</span>
                  <div class="pr-step-title">Tambahkan Validator TKA, Prestasi &amp; Akreditasi</div>
                </div>
                <div class="pr-eq-pill">Indeks Kesiapan = Nilai Dasar + TKA + Prestasi + Akreditasi</div>
                <p class="pr-step-desc">Skor <strong>TKA (200 - 800)</strong> berperan sebagai penguji objektivitas rapor antar-sekolah: skor tinggi menguatkan kredibilitas rapor, sedangkan skor &lt; 525 memicu koreksi kewajaran. Hasil indeks (rentang 65,00 s.d. 99,50) lalu dicocokkan dengan rasio keketatan SNBP prodi pilihan.</p>
              </div>
            </div>

            <!-- Studi Kasus Nyata SNBP -->
            <div class="pr-example-box">
              <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                <strong style="color:var(--pr-green);">Contoh Perhitungan Nyata · S1 Psikologi UNESA (Keketatan SNBP 1 : 15,73)</strong>
                <span style="font-size:11.5px;color:var(--pr-navy-soft);">Rapor Umum 91,40 · Sosiologi 93,00 · Matematika 89,50 · TKA 712 (Baik) · Juara Provinsi · Akred A</span>
              </div>
              <div class="pr-example-grid">
                <div class="pr-example-item">
                  <strong>Tahap 1 (Nilai Dasar 50:50)</strong>
                  <div class="pr-ex-math">Mapel: (93,00 + 89,50) ÷ 2 = 91,25</div>
                  <div class="pr-ex-math">Dasar: (0,50×91,40) + (0,50×91,25) = <strong>91,33</strong></div>
                </div>
                <div class="pr-example-item">
                  <strong>Tahap 2 (TKA + Prestasi + Akred)</strong>
                  <div class="pr-ex-math">TKA 712 (Baik): +1,20</div>
                  <div class="pr-ex-math">Juara Provinsi (+2,00) + Akred A (+1,00) = <strong>+4,20</strong></div>
                </div>
                <div class="pr-example-item" style="background:var(--pr-card-soft);">
                  <strong>Hasil Indeks Kesiapan SNBP</strong>
                  <div style="font-family:'JetBrains Mono',monospace;font-size:15px;font-weight:800;color:var(--pr-green);margin-top:4px;">91,33 + 4,20 = 95,53</div>
                  <div style="font-size:11px;color:var(--pr-navy-soft);margin-top:2px;">Melampaui target kuat ≥ 90,50 → <strong>Peluang Sangat Kuat</strong>.</div>
                </div>
              </div>
            </div>

            <!-- 2 Tabel Acuan Bobot & Keketatan SNBP -->
            <div class="pr-grid-2">
              <div class="pr-table-wrap">
                <table class="pr-table">
                  <thead><tr><th>Komponen Penyesuaian</th><th>Rentang / Kategori</th><th>Pengaruh Indeks</th></tr></thead>
                  <tbody>
                    <tr><td>TKA Istimewa</td><td>Skor ≥ 725,00</td><td><strong style="color:var(--pr-green);">+1,8</strong></td></tr>
                    <tr><td>TKA Baik</td><td>650,00 ≤ Skor &lt; 725,00</td><td><strong style="color:var(--pr-green);">+1,2</strong></td></tr>
                    <tr><td>TKA Memadai</td><td>525,00 ≤ Skor &lt; 650,00</td><td><strong>+0,3</strong></td></tr>
                    <tr><td>TKA Kurang</td><td>Skor &lt; 525,00</td><td><strong style="color:var(--pr-red);">-2,0</strong> (-3,0 jika rapor ≥ 90)</td></tr>
                    <tr><td>Prestasi Terbaik</td><td>Kab / Prov / Nas-Intl</td><td><strong>+0,9 / +2,0 / +3,5</strong></td></tr>
                    <tr><td>Akreditasi Sekolah</td><td>A / B / C</td><td><strong>+1,0 / 0 / -1,2</strong></td></tr>
                  </tbody>
                </table>
              </div>
              <div class="pr-table-wrap">
                <table class="pr-table">
                  <thead><tr><th>Rasio Keketatan SNBP (1 : R)</th><th>Batas Kompetitif</th><th>Target Sangat Kuat</th></tr></thead>
                  <tbody>
                    <tr><td>Super Ketat (R ≥ 45)</td><td>≥ 90,50</td><td>≥ 93,80</td></tr>
                    <tr><td>Sangat Ketat (25 ≤ R &lt; 45)</td><td>≥ 88,80</td><td>≥ 92,20</td></tr>
                    <tr><td>Ketat (12 ≤ R &lt; 25)</td><td>≥ 87,00</td><td>≥ 90,50</td></tr>
                    <tr><td>Menengah (6 ≤ R &lt; 12)</td><td>≥ 85,00</td><td>≥ 88,50</td></tr>
                    <tr><td>Relatif Longgar (R &lt; 6)</td><td>≥ 82,50</td><td>≥ 86,20</td></tr>
                  </tbody>
                </table>
              </div>
            </div>
            <p class="pr-help"><strong>Catatan Transparansi untuk Siswa &amp; Guru BK:</strong> Variabel internal kampus seperti indeks sekolah dan rekam jejak alumni tidak dipublikasikan secara terbuka, sehingga seluruh angka dan status pada halaman ini <strong>bersifat sebagai referensi awal</strong> pendamping strategi pemilihan prodi.</p>
          </div>

          <!-- 4. KOTAK DOKUMEN REFERENSI LENGKAP (PDF GOOGLE DRIVE) -->
          <div class="pr-pdf-card" id="prPdfRefCard">
            <div style="display:flex;align-items:flex-start;gap:14px;flex:1;min-width:0;">
              <div style="width:44px;height:44px;border-radius:13px;background:var(--pr-sky);border:1px solid var(--pr-sky-line);color:var(--pr-blue-dark);display:inline-flex;align-items:center;justify-content:center;flex:none;">
                <svg width="21" height="21" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M11.00 2 L7.54 2 C4.49 2 4 2.59 4 6.16 L4 13.55 C4 17.36 4.60 18 8.52 18 L11.54 18 C15.39 18 16 17.36 16 13.55 L16 7.59 A1.5 1.5 0 0 0 15.59 6.51 L12.18 2.48 A1.5 1.5 0 0 0 11.00 2 Z"/><path d="M12 2.55 L12 4.77 A2 2 0 0 0 13.92 7 L15.53 7"/><path d="M7 14.89 L7 12.5 M10 14.89 L10 9.87 M13 14.89 L13 11.30"/></svg>
              </div>
              <div>
                <span class="pr-box-tag">E-Book Referensi Lengkap (PDF · 17 Halaman A4)</span>
                <h3 style="font-size:18.5px;margin-top:3px;">Buku Saku Referensi, Metodologi Prediksi &amp; Peta Persaingan <span class="ik-gold">UNESA</span> 2027</h3>
                <p class="pr-help" style="margin-top:4px;max-width:650px;">Unduh E-Book resmi bergaya FORMAT-R berisi peta 12 fakultas &amp; 5 kampus, rumus dan studi kasus SNBT/SNBP, peta penghargaan bergengsi di 9 rumpun prodi, jalur cadangan UNESA, katalog lengkap 119 prodi, Kartu Target Belajar, serta 18 tautan resmi.</p>
              </div>
            </div>
            <a class="pr-pdf-btn" href="https://drive.google.com/file/d/1ElvkpkJU-TQW1YV1O_5dyzJYsKtN5PR8/view?usp=sharing" target="_blank" rel="noopener noreferrer">
              <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 2.04 L10 11.35 M5.42 7.74 L8.38 10.68 C9.27 11.57 10.72 11.57 11.61 10.68 L14.57 7.74"/><path d="M2 12.3 L2 15.15 A2.85 2.85 0 0 0 4.85 18 L15.14 18 A2.85 2.85 0 0 0 18 15.15 L18 12.3"/></svg>
              <span>Buka / Unduh E-Book PDF (17 Hal.)</span>
            </a>
          </div>

          <!-- 5. KOTAK SARAN, KRITIK & MASUKAN KE ADMIN (POST /kontak -> formatr.unesa@gmail.com) -->
          <div class="pr-fb-card" id="prFeedbackSection">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;">
              <div>
                <span class="pr-box-tag">Saran, Kritik &amp; Masukan</span>
                <h3 style="font-size:20px;margin-top:4px;">Bantu Kami Menyempurnakan Kalkulator Prediksi <span class="ik-gold">UNESA</span></h3>
                <p class="pr-help" style="margin-top:4px;max-width:660px;">Menemukan data prodi yang perlu diperbarui, punya usulan fitur baru, atau masukan lainnya? Kirim langsung ke tim admin <strong>FORMAT-R UNESA</strong> (<span style="font-family:'JetBrains Mono',monospace;">formatr.unesa@gmail.com</span>).</p>
              </div>
              <span class="pr-fb-badge"><svg width="13" height="13" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7.78 4 L12.21 4 C17.17 4 18 4.77 18 9.42 L18 10.57 C18 15.23 17.17 16 12.21 16 L7.78 16 C2.82 16 2 15.23 2 10.57 L2 9.42 C2 4.77 2.82 4 7.78 4 Z"/><path d="M5.73 8 L9.24 10.26 A1.33 1.33 0 0 0 10.75 10.26 L14.26 8"/></svg> Terhubung ke Admin</span>
            </div>

            <div>
              <span class="pr-lbl" style="margin-bottom:8px;">Kategori Masukan</span>
              <div class="pr-presets" id="prFbCats">
                <button type="button" class="pr-chip-btn active" data-cat="Saran Fitur">Saran Fitur</button>
                <button type="button" class="pr-chip-btn" data-cat="Koreksi Data Prodi">Koreksi Data Prodi</button>
                <button type="button" class="pr-chip-btn" data-cat="Lapor Kendala / Bug">Lapor Kendala / Bug</button>
                <button type="button" class="pr-chip-btn" data-cat="Kritik & Masukan Umum">Kritik &amp; Masukan Umum</button>
              </div>
            </div>

            <form id="prFeedbackForm" action="{{ url('/kontak') }}" method="POST" novalidate style="display:flex;flex-direction:column;gap:14px;">
              @csrf
              <input type="hidden" id="prFbCategory" value="Saran Fitur">
              <div class="pr-grid-2">
                <div>
                  <label for="prFbNama" class="pr-field-sub"><span>Nama Lengkap / Asal Sekolah</span></label>
                  <input id="prFbNama" name="nama" type="text" class="pr-text-input" placeholder="Contoh: Raka Pratama (SMAN 1 Tuban)" required>
                </div>
                <div>
                  <label for="prFbEmail" class="pr-field-sub"><span>Alamat Email Aktif</span></label>
                  <input id="prFbEmail" name="email" type="email" class="pr-text-input" placeholder="nama@email.com" required>
                </div>
              </div>
              <div>
                <label for="prFbPesan" class="pr-field-sub"><span>Saran, Kritik, atau Masukan untuk Admin</span></label>
                <textarea id="prFbPesan" name="pesan" class="pr-textarea" rows="4" placeholder="Tuliskan saran pembaruan, koreksi data prodi/skor, atau masukan untuk halaman prediksi ini..." required></textarea>
              </div>
              <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                <span class="pr-help">Pesan akan dikirim melalui sistem kontak resmi FORMAT-R UNESA ke <strong>formatr.unesa@gmail.com</strong>.</span>
                <button type="submit" id="prFbSubmit" class="pr-btn-submit">
                  <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7.78 4 L12.21 4 C17.17 4 18 4.77 18 9.42 L18 10.57 C18 15.23 17.17 16 12.21 16 L7.78 16 C2.82 16 2 15.23 2 10.57 L2 9.42 C2 4.77 2.82 4 7.78 4 Z"/><path d="M5.73 8 L9.24 10.26 A1.33 1.33 0 0 0 10.75 10.26 L14.26 8"/></svg>
                  <span>Kirim Masukan ke Admin</span>
                </button>
              </div>
              <div id="prFbStatus" class="pr-fb-status" role="status" aria-live="polite"></div>
            </form>
          </div>
        </div>

        <!-- PORTFOLIO STRIP (TAMPIL DI TAB SNBT & SNBP) -->
        <div id="prPortfolioWrap">
          <div class="pr-pf-strip">
            <div class="pr-pf-strip-left">
              <svg width="17" height="17" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 10 A8 8 0 1 0 18 10 A8 8 0 1 0 2 10 Z"/><path d="M10 6.13 L10 10.55"/><circle cx="10" cy="13.86" r="1.21" fill="currentColor" stroke="none"/></svg>
              <span><strong>Info Wajib Portofolio:</strong> Terdapat <strong>16 prodi UNESA</strong> (Olahraga, Seni Rupa/Desain/Kriya, Musik, Sendratasik, serta Film &amp; Animasi) yang <strong>wajib melampirkan portofolio</strong> pada jalur SNBP, SNBT, maupun Mandiri.</span>
            </div>
            <button type="button" id="prTogglePf" class="pr-link-btn">Lihat 16 Prodi Portofolio</button>
          </div>
          <div id="prPfDrawer" class="pr-pf-drawer pr-hidden">
            <div style="font-size:12.5px;font-weight:800;color:var(--pr-navy);">Daftar 16 Prodi UNESA Wajib Portofolio (Klik untuk langsung mengecek):</div>
            <div id="prPfChips" class="pr-pf-chips"></div>
          </div>
        </div>
      </section>

      <!-- DYNAMIC OUTPUT (KHUSUS TAB SNBT & SNBP) -->
      <section id="prOutput" style="margin-bottom:28px;"></section>

      <!-- OFFICIAL PUBLIC UNESA LINKS STRIP (KHUSUS SISWA SLTA) -->
      <section class="pr-cta-strip">
        <div>
          <h2>Akses PPT Resmi, Jadwal &amp; Daya Tampung Terbaru <span class="ik-gold">UNESA</span></h2>
          <p>Lengkapi strategimu dengan membuka materi resmi Jalur Masuk UNESA, portal Admisi UNESA, serta seluruh brosur fakultas melalui Linktree resmi Humas UNESA.</p>
        </div>
        <div class="pr-btn-row">
          <a href="https://drive.google.com/file/d/1TnzqdZZp3oK9LNwtBLVnfl-6CWHNGY1z/view?usp=sharing" target="_blank" rel="noopener noreferrer" class="pr-btn pr-btn-primary">
            <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M11.10 2 L7.87 2 C4.55 2 4 2.59 4 6.16 L4 13.35 C4 17.34 4.68 18 8.8 18 L11.58 18 C15.37 18 16 17.34 16 13.35 L16 7.55 A1.5 1.5 0 0 0 15.58 6.51 L12.17 2.48 A1.5 1.5 0 0 0 11.10 2 Z"/><path d="M12 2.55 L12 4.77 A2 2 0 0 0 13.88 7 L15.52 7"/><path d="M7.61 11 L12.70 11 M7.61 14 L10.71 14"/></svg>
            <span>PPT Jalur Masuk UNESA</span>
          </a>
          <a href="https://admisi.unesa.ac.id" target="_blank" rel="noopener noreferrer" class="pr-btn pr-btn-ghost-light">
            <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 10 A8 8 0 1 0 18 10 A8 8 0 1 0 2 10 Z"/><path d="M10 2 C6.57 5.14 6.57 14.85 10 18 C13.42 14.85 13.42 5.14 10 2"/><path d="M2 10 L18 10"/></svg>
            <span>Portal Admisi UNESA</span>
          </a>
          <a href="https://linktr.ee/humasunesa" target="_blank" rel="noopener noreferrer" class="pr-btn pr-btn-ghost-light">
            <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg>
            <span>Linktree Humas UNESA</span>
          </a>
        </div>
      </section>
    </div>
  </main>
</div>


<script>

(function () {
  'use strict';
  var root = document.querySelector('.prediksi-page');
  if (!root) return;

  var CHECK_SVG = "<svg width=\"14\" height=\"14\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 20 20\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.75\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\"><path d=\"M3.5 10.52 L6.18 13.20 C7.00 14.02 8.31 14.02 9.13 13.20 L16.5 5.84\"/></svg>";
  var ALERT_SVG = "<svg width=\"15\" height=\"15\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 20 20\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.75\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\"><path d=\"M2 10 A8 8 0 1 0 18 10 A8 8 0 1 0 2 10 Z\"/><path d=\"M10 6.13 L10 10.55\"/><circle cx=\"10\" cy=\"13.86\" r=\"1.21\" fill=\"currentColor\" stroke=\"none\"/></svg>";
  var AWARD_SVG = "<svg width=\"18\" height=\"18\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 20 20\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.75\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\"><path d=\"M4.52 7.26 A5.74 5.74 0 1 0 16.02 7.26 A5.74 5.74 0 1 0 4.52 7.26 Z\"/><path d=\"M6.99 11.98 L6.10 16.19 A1.09 1.09 0 0 0 7.68 17.39 L9.63 16.35 A1.36 1.36 0 0 1 10.91 16.35 L12.86 17.39 A1.09 1.09 0 0 0 14.44 16.19 L13.55 11.98\"/></svg>";
  var SPARKLE_SVG = "<svg width=\"20\" height=\"20\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 20 20\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.75\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\"><path d=\"M10 2 Q11.2 8.8 18 10 Q11.2 11.2 10 18 Q8.8 11.2 2 10 Q8.8 8.8 10 2 Z\"/></svg>";
  var SHIELD_SVG = "<svg width=\"15\" height=\"15\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 20 20\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.75\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\" focusable=\"false\"><path d=\"M8.76 2.69 C9.49 2.21 10.50 2.21 11.23 2.69 C12.52 3.54 13.75 4.08 14.92 4.24 A2.13 2.13 0 0 1 17 6.37 L17 10 C17 13.84 14.36 16.4 11.23 17.84 C10.44 18.21 9.55 18.21 8.76 17.84 C5.63 16.4 3 13.84 3 10 L3 6.37 A2.13 2.13 0 0 1 5.07 4.24 C6.24 4.08 7.48 3.54 8.76 2.69 Z\"/><path d=\"M7.2 10 L8.27 11.02 C8.76 11.49 9.55 11.49 10.04 11.02 L12.8 8.4\"/></svg>";

  // [kode, nama, avg24, avg25, avg26, min26, max26, portfolio, kuota, snbpP, snbpD, snbtP, snbtD, mapelList, subtesList, rumpun]
  var RAW = [["13832072","D4 Administrasi Negara",572.79,581.54,585.54,570.18,617.11,"",210,566,55,4160,62,["Sosiologi","Ekonomi"],["PU","LBI"],"Administrasi Publik"],["13832114","D4 Analisis Performa Olahraga",null,394.18,488.42,455.23,572.77,"Portofolio Olahraga",90,12,7,174,46,["PJOK","Biologi"],["PU","LBI"],"Keolahragaan"],["13832131","D4 Arsitektur Bangunan Gedung",null,null,586.87,560.97,647.65,"",60,88,16,611,22,["Fisika","Matematika Tingkat Lanjut"],["PM","PK"],"Teknik & Rekayasa"],["13832071","D4 Desain Grafis",543.44,540.78,536.68,515.71,587.35,"Portofolio Seni Rupa, Desain & Kriya",105,155,48,416,32,["Seni Budaya","Matematika"],["PU","PPU"],"Desain"],["13832025","D4 Kepelatihan Olahraga",518.0,520.2,525.67,510.09,638.31,"Portofolio Olahraga",99,78,30,654,33,["PJOK","Biologi"],["PU","LBI"],"Keolahragaan"],["13832021","D4 Manajemen Informatika",576.85,595.73,586.02,563.72,654.0,"",220,299,70,1332,59,["Matematika Tingkat Lanjut"],["PM","PK"],"Matematika & Komputasi"],["13832108","D4 Produksi Media",null,578.84,581.0,564.08,633.09,"",105,239,38,845,38,["Sosiologi","Bahasa Indonesia Tingkat Lanjut"],["LBI","PBM"],"Komunikasi & Media"],["13832132","D4 Rekayasa Multimedia Edukasi Digital",null,null,566.5,549.94,620.56,"",60,77,18,482,18,["Matematika Tingkat Lanjut"],["PM","PK"],"Matematika & Komputasi"],["13832073","D4 Tata Boga",545.0,561.34,565.92,548.27,635.54,"",210,571,54,1831,49,["Ekonomi","Seni Budaya / Prakarya"],["PU","PK"],"Kuliner, Mode & Tata Rias"],["13832074","D4 Tata Busana",528.1,546.6,543.24,509.14,606.52,"",160,237,48,679,50,["Ekonomi","Seni Budaya / Prakarya"],["PU","PK"],"Kuliner, Mode & Tata Rias"],["13832026","D4 Teknik Listrik",523.9,559.7,573.58,547.0,650.82,"",96,223,30,512,34,["Fisika","Matematika Tingkat Lanjut"],["PM","PK"],"Teknik & Rekayasa"],["13832022","D4 Teknik Mesin",548.95,601.37,592.61,566.06,648.65,"",84,328,24,1003,30,["Fisika","Matematika Tingkat Lanjut"],["PM","PK"],"Teknik & Rekayasa"],["13832023","D4 Teknik Sipil",578.68,600.63,603.99,578.88,653.94,"",190,383,64,1490,47,["Fisika","Matematika Tingkat Lanjut"],["PM","PK"],"Teknik & Rekayasa"],["13832107","D4 Teknologi Rekayasa Otomotif",null,527.22,550.31,517.73,696.59,"",105,141,36,386,41,["Fisika","Matematika Tingkat Lanjut"],["PM","PK"],"Teknik & Rekayasa"],["13832024","D4 Transportasi",535.01,551.87,550.3,527.52,609.12,"",null,null,null,null,null,["Fisika","Matematika Tingkat Lanjut"],["PM","PK"],"Teknik & Rekayasa"],["13831120","S1 Agribisnis Digital",null,548.33,581.72,560.14,629.6,"",90,487,27,455,26,["Biologi","Ekonomi"],["PM","PK"],"Agribisnis"],["13831116","S1 Akuakultur",null,494.62,552.11,531.99,613.43,"",90,171,28,306,31,["Biologi"],["PK","PU"],"Biologi & Hayati"],["13831054","S1 Akuntansi",617.26,628.8,616.94,593.39,744.44,"",390,1426,78,1550,113,["Ekonomi"],["PM","PK"],"Ekonomi & Bisnis"],["13831123","S1 Akuntansi (Kampus Kabupaten Magetan)",null,553.56,602.55,571.3,659.27,"",90,334,21,415,30,["Ekonomi"],["PM","PK"],"Ekonomi & Bisnis"],["13831027","S1 Bimbingan dan Konseling",554.29,561.92,559.52,531.41,641.46,"",300,744,88,811,99,["Sosiologi"],["PU","LBI"],"Ilmu Pendidikan"],["13831111","S1 Bimbingan dan Konseling (Kampus Kabupaten Magetan)",null,540.51,557.49,530.51,643.41,"",100,437,33,336,35,["Sosiologi"],["PU","LBI"],"Ilmu Pendidikan"],["13831008","S1 Biologi",550.03,564.22,578.83,555.1,661.0,"",210,584,60,510,75,["Biologi"],["PK","PU"],"Biologi & Hayati"],["13831119","S1 Biosains Hewan",null,503.93,555.83,527.44,645.15,"",90,165,27,264,30,["Biologi"],["PK","PU"],"Biologi & Hayati"],["13831125","S1 Bioteknologi",null,null,609.24,588.81,669.06,"",90,394,23,481,29,["Biologi","Kimia"],["PM","PK"],"Sains & Teknologi Pangan"],["13831075","S1 Bisnis Digital",597.39,608.25,595.9,567.57,689.9,"",390,1216,99,1635,145,["Ekonomi"],["PM","PK"],"Ekonomi & Bisnis"],["13831066","S1 Desain Komunikasi Visual",590.56,591.04,569.13,542.97,638.05,"Portofolio Seni Rupa, Desain & Kriya",240,494,88,477,80,["Sosiologi","Bahasa Indonesia Tingkat Lanjut"],["LBI","PBM"],"Komunikasi & Media"],["13831070","S1 Ekonomi",564.05,578.95,585.47,556.12,676.1,"",345,860,100,900,116,["Ekonomi","Matematika"],["PM","PK"],"Ilmu Ekonomi"],["13831068","S1 Ekonomi Islam",531.51,568.09,547.42,510.9,669.34,"",300,429,66,444,115,["Ekonomi","Matematika"],["PM","PK"],"Ilmu Ekonomi"],["13831118","S1 Film dan Animasi",null,519.74,561.1,526.36,627.7,"Portofolio Film & Televisi",90,150,34,124,30,["Seni Budaya"],["LBI","PPU"],"Seni & Industri Kreatif"],["13831006","S1 Fisika",502.42,532.03,542.15,487.3,618.4,"",105,141,39,101,43,["Fisika"],["PM","PK"],"Fisika & Kebumian"],["13831101","S1 Fisioterapi",null,624.01,628.69,613.75,653.82,"",50,1003,12,977,11,["Biologi","Kimia"],["PK","PM","LBE"],"Kesehatan & Kedokteran"],["13831130","S1 Geofisika",null,null,557.53,514.85,651.07,"",60,47,19,73,26,["Fisika","Matematika Tingkat Lanjut"],["PM","PK"],"Fisika & Kebumian"],["13831020","S1 Gizi",601.27,628.47,599.7,583.6,642.11,"",200,1042,39,1100,56,["Biologi","Kimia"],["PK","PM","LBE"],"Kesehatan & Kedokteran"],["13831104","S1 Hubungan Internasional",null,595.79,599.25,574.52,651.36,"",180,677,49,548,47,["Sosiologi","Bahasa Inggris Tingkat Lanjut"],["LBE","PU"],"Hubungan Internasional"],["13831048","S1 Ilmu Administrasi Negara",577.6,583.02,587.14,563.25,675.37,"",300,984,85,1097,99,["Sosiologi","Ekonomi"],["PU","LBI"],"Administrasi Publik"],["13831122","S1 Ilmu Administrasi Negara (Kampus Kabupaten Magetan)",null,560.53,576.18,555.09,642.52,"",100,485,32,430,38,["Sosiologi","Ekonomi"],["PU","LBI"],"Administrasi Publik"],["13831057","S1 Ilmu Hukum",582.28,600.15,596.67,570.76,668.92,"",525,1179,104,1841,144,["Sosiologi","Pendidikan Pancasila"],["PU","LBI"],"Hukum & Politik"],["13831094","S1 Ilmu Hukum (Kampus Kabupaten Magetan)",522.99,554.38,559.93,525.35,620.79,"",165,466,40,432,79,["Sosiologi","Pendidikan Pancasila"],["PU","LBI"],"Hukum & Politik"],["13831013","S1 Ilmu Keolahragaan",505.66,513.48,508.92,479.44,587.29,"Portofolio Olahraga",210,219,76,283,81,["PJOK","Biologi"],["PU","LBI"],"Keolahragaan"],["13831064","S1 Ilmu Komunikasi",586.31,602.48,596.68,573.51,653.48,"",300,1296,78,1503,86,["Sosiologi","Bahasa Indonesia Tingkat Lanjut"],["LBI","PBM"],"Komunikasi & Media"],["13831095","S1 Ilmu Komunikasi (Kampus Kabupaten Magetan)",526.69,563.28,557.97,534.89,618.14,"",165,476,47,459,65,["Sosiologi","Bahasa Indonesia Tingkat Lanjut"],["LBI","PBM"],"Komunikasi & Media"],["13831089","S1 Ilmu Politik",532.58,555.32,558.77,532.74,644.71,"",210,493,62,498,87,["Sosiologi","Pendidikan Pancasila"],["PU","LBI"],"Hukum & Politik"],["13831102","S1 Kebidanan",null,575.74,585.75,571.81,620.94,"",50,673,10,425,15,["Biologi","Kimia"],["PK","PM","LBE"],"Kesehatan & Kedokteran"],["13831121","S1 Kecerdasan Artifisial",null,605.93,615.72,582.02,692.87,"",90,182,29,214,26,["Matematika Tingkat Lanjut"],["PM","PK"],"Matematika & Komputasi"],["13831090","S1 Kedokteran",687.4,712.05,663.96,645.32,685.71,"",50,736,10,599,14,["Biologi","Kimia"],["PK","PM","LBE"],"Kesehatan & Kedokteran"],["13831124","S1 Kedokteran Gigi",null,null,645.92,617.95,725.56,"",25,246,5,439,8,["Biologi","Kimia"],["PK","PM","LBE"],"Kesehatan & Kedokteran"],["13831103","S1 Keperawatan",null,612.26,595.52,578.08,645.28,"",50,1673,10,1076,13,["Biologi","Kimia"],["PK","PM","LBE"],"Kesehatan & Kedokteran"],["13831007","S1 Kimia",582.08,596.0,579.33,547.58,637.63,"",170,265,48,283,57,["Kimia"],["PM","PK"],"Kimia"],["13831053","S1 Manajemen",599.65,603.79,597.31,572.3,657.73,"",345,1804,71,1972,95,["Ekonomi"],["PM","PK"],"Ekonomi & Bisnis"],["13831096","S1 Manajemen (Kampus Kabupaten Magetan)",546.54,557.77,566.72,547.83,616.76,"",165,646,48,658,60,["Ekonomi"],["PM","PK"],"Ekonomi & Bisnis"],["13831088","S1 Manajemen Olahraga",511.48,487.28,523.39,492.19,572.95,"Portofolio Olahraga",108,153,38,157,36,["PJOK","Biologi"],["PU","LBI"],"Keolahragaan"],["13831056","S1 Manajemen Pendidikan",531.0,530.48,536.55,502.57,633.61,"",300,444,85,538,112,["Ekonomi","Sosiologi"],["PU","LBI"],"Manajemen Pendidikan"],["13831099","S1 Masase",483.71,428.13,446.08,206.72,558.76,"Portofolio Olahraga",90,24,20,44,27,["PJOK","Biologi"],["PU","LBI"],"Keolahragaan"],["13831005","S1 Matematika",562.92,580.69,576.75,537.48,677.66,"",198,310,68,242,86,["Matematika Tingkat Lanjut"],["PM","PK"],"Matematika & Komputasi"],["13831065","S1 Musik",482.12,513.94,500.55,404.34,619.78,"Portofolio Musik",105,85,43,66,42,["Seni Budaya"],["LBI","PPU"],"Seni & Industri Kreatif"],["13831117","S1 Pariwisata",null,559.19,564.5,548.41,591.52,"",90,728,32,665,29,["Ekonomi","Bahasa Inggris Tingkat Lanjut"],["LBE","PU"],"Pariwisata"],["13831063","S1 Pendidikan Administrasi Perkantoran",547.62,557.19,556.06,528.7,617.9,"",300,578,68,654,124,["Ekonomi","Matematika"],["PK","PU"],"Pendidikan Ekonomi & Bisnis"],["13831061","S1 Pendidikan Akuntansi",545.49,556.74,535.35,493.07,608.91,"",210,321,72,170,80,["Ekonomi","Matematika"],["PK","PU"],"Pendidikan Ekonomi & Bisnis"],["13831035","S1 Pendidikan Bahasa Inggris",587.52,588.22,591.49,559.66,702.57,"",300,670,94,627,102,["Bahasa Inggris Tingkat Lanjut"],["LBE","PBM"],"Bahasa & Sastra Inggris"],["13831037","S1 Pendidikan Bahasa Jepang",541.72,560.06,556.61,519.42,640.26,"",255,319,86,382,107,["Bahasa Jepang / B. Inggris Lanjut"],["LBE","LBI"],"Bahasa Jepang"],["13831036","S1 Pendidikan Bahasa Jerman",500.16,534.33,515.9,471.78,601.99,"",90,66,32,92,33,["Bahasa Jerman / B. Inggris Lanjut"],["LBE","LBI"],"Bahasa & Sastra Jerman"],["13831058","S1 Pendidikan Bahasa Mandarin",513.8,563.31,578.62,552.95,633.52,"",165,277,69,411,58,["Bahasa Mandarin / B. Inggris Lanjut"],["LBE","LBI"],"Bahasa Mandarin"],["13831034","S1 Pendidikan Bahasa dan Sastra Indonesia",554.33,561.46,557.94,525.85,665.01,"",300,876,100,677,104,["Bahasa Indonesia Tingkat Lanjut"],["LBI","PBM"],"Bahasa & Sastra Indonesia"],["13831113","S1 Pendidikan Bahasa dan Sastra Indonesia (Kampus Kabupaten Magetan)",null,532.27,549.82,524.01,645.77,"",100,326,30,248,36,["Bahasa Indonesia Tingkat Lanjut"],["LBI","PBM"],"Bahasa & Sastra Indonesia"],["13831038","S1 Pendidikan Bahasa dan Sastra Jawa",534.39,528.92,531.4,498.08,593.32,"",149,263,60,216,53,["Bahasa Indonesia Tingkat Lanjut","Bahasa Daerah / Jawa"],["LBI","PBM"],"Bahasa & Sastra Daerah"],["13831004","S1 Pendidikan Biologi",556.95,548.92,565.19,533.61,628.24,"",240,505,73,529,99,["Biologi"],["PK","PU"],"Biologi & Hayati"],["13831062","S1 Pendidikan Bisnis",533.44,544.6,544.9,513.03,651.12,"",108,353,29,315,51,["Ekonomi","Matematika"],["PK","PU"],"Pendidikan Ekonomi & Bisnis"],["13831052","S1 Pendidikan Ekonomi",532.44,541.71,544.58,506.96,673.33,"",180,356,58,270,76,["Ekonomi","Matematika"],["PK","PU"],"Pendidikan Ekonomi & Bisnis"],["13831002","S1 Pendidikan Fisika",510.95,520.11,498.19,398.88,621.01,"",140,131,54,98,53,["Fisika"],["PM","PK"],"Fisika & Kebumian"],["13831045","S1 Pendidikan Geografi",510.22,536.19,532.26,495.4,636.61,"",210,341,74,297,82,["Geografi","Matematika"],["PU","PK"],"Geografi"],["13831033","S1 Pendidikan Guru Pendidikan Anak Usia Dini",498.33,494.1,499.75,465.86,574.35,"",300,357,82,365,104,["Sosiologi","Bahasa Indonesia"],["LBI","PU"],"PAUD"],["13831109","S1 Pendidikan Guru Pendidikan Anak Usia Dini (Kampus Kabupaten Magetan)",null,464.59,498.74,461.5,551.26,"",60,113,14,90,21,["Sosiologi","Bahasa Indonesia"],["LBI","PU"],"PAUD"],["13831031","S1 Pendidikan Guru Sekolah Dasar",569.44,572.64,562.55,533.94,668.64,"",480,1372,129,1356,137,["Bahasa Indonesia","Matematika"],["PU","LBI"],"Pendidikan Dasar (PGSD)"],["13831092","S1 Pendidikan Guru Sekolah Dasar (Kampus Kabupaten Magetan)",513.76,561.46,546.84,522.64,611.63,"",165,676,46,490,60,["Bahasa Indonesia","Matematika"],["PU","LBI"],"Pendidikan Dasar (PGSD)"],["13831069","S1 Pendidikan IPS",512.34,522.69,526.59,491.42,629.96,"",210,353,74,334,85,["Sosiologi"],["PU","LBI"],"Sosial Humaniora"],["13831009","S1 Pendidikan Ilmu Pengetahuan Alam",537.61,539.08,529.75,493.7,615.51,"",210,337,64,287,95,["Biologi","Fisika"],["PM","PK"],"Sains IPA"],["13831050","S1 Pendidikan Jasmani, Kesehatan, dan Rekreasi",546.88,553.39,548.56,526.72,607.25,"Portofolio Olahraga",345,670,115,731,108,["PJOK","Biologi"],["PU","LBI"],"Keolahragaan"],["13831091","S1 Pendidikan Jasmani, Kesehatan, dan Rekreasi (Kampus Kabupaten Magetan)",496.95,522.11,534.78,508.46,609.96,"Portofolio Olahraga",108,241,42,220,41,["PJOK","Biologi"],["PU","LBI"],"Keolahragaan"],["13831051","S1 Pendidikan Kepelatihan Olahraga",524.61,538.37,539.6,515.08,608.47,"Portofolio Olahraga",345,504,113,611,127,["PJOK","Biologi"],["PU","LBI"],"Keolahragaan"],["13831112","S1 Pendidikan Kepelatihan Olahraga (Kampus Kabupaten Magetan)",null,478.72,504.43,478.46,569.47,"Portofolio Olahraga",100,124,35,113,33,["PJOK","Biologi"],["PU","LBI"],"Keolahragaan"],["13831003","S1 Pendidikan Kimia",546.98,560.35,518.81,454.97,609.92,"",140,186,47,103,62,["Kimia"],["PM","PK"],"Kimia"],["13831030","S1 Pendidikan Luar Biasa",528.03,530.76,532.65,502.09,637.35,"",165,224,71,255,60,["Sosiologi"],["PU","LBI"],"Ilmu Pendidikan"],["13831029","S1 Pendidikan Luar Sekolah",493.81,470.18,492.15,452.52,572.49,"",149,100,47,153,65,["Sosiologi"],["PU","LBI"],"Ilmu Pendidikan"],["13831001","S1 Pendidikan Matematika",582.29,586.4,568.42,528.2,646.98,"",255,424,74,339,109,["Matematika Tingkat Lanjut"],["PM","PK"],"Matematika & Komputasi"],["13831093","S1 Pendidikan Matematika (Kampus Kabupaten Magetan)",504.52,547.74,553.12,509.66,650.54,"",90,195,28,104,38,["Matematika Tingkat Lanjut"],["PM","PK"],"Matematika & Komputasi"],["13831044","S1 Pendidikan Pancasila dan Kewarganegaraan",524.51,527.07,530.0,498.07,662.16,"",210,510,75,402,77,["Sosiologi","Pendidikan Pancasila"],["PU","LBI"],"Hukum & Politik"],["13831046","S1 Pendidikan Sejarah",527.25,526.09,531.08,494.74,631.67,"",210,367,68,331,94,["Sejarah"],["LBI","PPU"],"Sejarah"],["13831040","S1 Pendidikan Seni Drama, Tari, dan Musik",533.47,533.3,559.47,518.36,642.86,"Portofolio Sendratasik",135,185,60,117,44,["Seni Budaya"],["LBI","PPU"],"Seni & Industri Kreatif"],["13831039","S1 Pendidikan Seni Rupa",516.08,506.32,474.25,417.13,569.82,"Portofolio Seni Rupa, Desain & Kriya",135,143,59,83,43,["Seni Budaya"],["LBI","PPU"],"Seni & Industri Kreatif"],["13831059","S1 Pendidikan Tata Boga",528.45,521.84,532.54,504.68,639.0,"",280,436,94,646,119,["Ekonomi","Seni Budaya / Prakarya"],["PU","PK"],"Kuliner, Mode & Tata Rias"],["13831060","S1 Pendidikan Tata Busana",526.57,509.05,518.59,480.29,603.84,"",275,422,95,374,101,["Ekonomi","Seni Budaya / Prakarya"],["PU","PK"],"Kuliner, Mode & Tata Rias"],["13831055","S1 Pendidikan Tata Rias",534.65,538.97,535.74,508.62,621.76,"",170,545,59,567,69,["Ekonomi","Seni Budaya / Prakarya"],["PU","PK"],"Kuliner, Mode & Tata Rias"],["13831098","S1 Pendidikan Tata Rias (Kampus Kabupaten Magetan)",446.46,504.92,507.89,481.32,597.67,"",90,181,34,147,30,["Ekonomi","Seni Budaya / Prakarya"],["PU","PK"],"Kuliner, Mode & Tata Rias"],["13831012","S1 Pendidikan Teknik Bangunan",511.96,519.1,501.87,456.89,617.29,"",116,96,39,104,49,["Fisika","Matematika Tingkat Lanjut"],["PM","PK"],"Teknik & Rekayasa"],["13831010","S1 Pendidikan Teknik Elektro",519.54,515.76,525.35,485.01,578.29,"",120,120,30,172,51,["Fisika","Matematika Tingkat Lanjut"],["PM","PK"],"Teknik & Rekayasa"],["13831011","S1 Pendidikan Teknik Mesin",494.86,495.92,503.85,462.0,637.51,"",135,139,34,164,58,["Fisika","Matematika Tingkat Lanjut"],["PM","PK"],"Teknik & Rekayasa"],["13831015","S1 Pendidikan Teknologi Informasi",537.07,540.31,535.09,497.82,630.49,"",205,215,60,279,91,["Matematika Tingkat Lanjut"],["PM","PK"],"Matematika & Komputasi"],["13831126","S1 Pendidikan Vokasional Teknologi Otomotif",null,null,494.49,440.74,571.38,"",60,52,19,48,19,["Fisika","Matematika Tingkat Lanjut"],["PM","PK"],"Teknik & Rekayasa"],["13831105","S1 Perencanaan Wilayah dan Kota",null,579.07,582.18,560.71,640.5,"",140,389,45,425,41,["Ekonomi","Matematika"],["PM","PK"],"Perencanaan Wilayah"],["13831032","S1 Psikologi",613.01,623.96,619.18,598.83,680.61,"",570,1762,112,2732,151,["Sosiologi","Matematika"],["PU","PBM"],"Psikologi"],["13831106","S1 Sains Aktuaria",null,606.36,627.08,600.31,688.09,"",140,337,33,364,49,["Matematika Tingkat Lanjut"],["PM","PK"],"Matematika & Komputasi"],["13831087","S1 Sains Data",617.36,637.83,616.46,586.51,735.39,"",null,null,null,null,null,["Matematika Tingkat Lanjut"],["PM","PK"],"Matematika & Komputasi"],["13831129","S1 Sains Informasi Geografi",null,null,573.01,539.77,675.29,"",60,108,20,126,25,["Geografi","Matematika"],["PU","PK"],"Geografi"],["13831041","S1 Sastra Indonesia",555.12,561.14,552.83,517.9,642.16,"",210,405,57,351,97,["Bahasa Indonesia Tingkat Lanjut"],["LBI","PBM"],"Bahasa & Sastra Indonesia"],["13831042","S1 Sastra Inggris",596.01,607.53,604.29,582.99,683.54,"",255,655,74,759,86,["Bahasa Inggris Tingkat Lanjut"],["LBE","PBM"],"Bahasa & Sastra Inggris"],["13831097","S1 Sastra Inggris (Kampus Kabupaten Magetan)",498.43,548.22,568.6,534.27,639.95,"",90,160,33,136,33,["Bahasa Inggris Tingkat Lanjut"],["LBE","PBM"],"Bahasa & Sastra Inggris"],["13831043","S1 Sastra Jerman",530.5,569.49,558.41,526.03,640.31,"",104,107,40,175,35,["Bahasa Jerman / B. Inggris Lanjut"],["LBE","LBI"],"Bahasa & Sastra Jerman"],["13831067","S1 Seni Rupa Murni",490.33,499.65,507.24,472.22,593.72,"Portofolio Seni Rupa, Desain & Kriya",77,95,34,74,26,["Seni Budaya"],["LBI","PPU"],"Seni & Industri Kreatif"],["13831018","S1 Sistem Informasi",612.08,627.89,599.4,578.04,654.09,"",275,806,79,856,74,["Matematika Tingkat Lanjut"],["PM","PK"],"Matematika & Komputasi"],["13831047","S1 Sosiologi",540.09,556.65,571.06,547.57,657.35,"",null,null,null,null,null,["Sosiologi"],["PU","LBI"],"Sosial Humaniora"],["13831016","S1 Teknik Elektro",581.0,592.99,614.11,581.89,670.49,"",240,613,70,1037,75,["Fisika","Matematika Tingkat Lanjut"],["PM","PK"],"Teknik & Rekayasa"],["13831019","S1 Teknik Informatika",633.37,635.61,613.96,580.89,694.98,"",275,835,52,1067,74,["Matematika Tingkat Lanjut"],["PM","PK"],"Matematika & Komputasi"],["13831017","S1 Teknik Mesin",565.73,596.61,593.15,558.43,679.09,"",240,689,68,919,84,["Fisika","Matematika Tingkat Lanjut"],["PM","PK"],"Teknik & Rekayasa"],["13831127","S1 Teknik Metalurgi",null,null,606.49,574.64,658.39,"",60,170,18,236,19,["Fisika","Kimia"],["PM","PK"],"Teknik Material & Tambang"],["13831128","S1 Teknik Pertambangan",null,null,604.63,585.8,643.67,"",60,370,22,723,17,["Fisika","Kimia"],["PM","PK"],"Teknik Material & Tambang"],["13831014","S1 Teknik Sipil",589.79,609.04,603.79,576.23,687.39,"",null,null,null,null,null,["Fisika","Matematika Tingkat Lanjut"],["PM","PK"],"Teknik & Rekayasa"],["13831115","S1 Teknologi Pangan dan Hasil Pertanian",null,593.84,611.42,590.17,638.99,"",90,804,28,687,32,["Biologi","Kimia"],["PM","PK"],"Sains & Teknologi Pangan"],["13831028","S1 Teknologi Pendidikan",527.98,539.88,538.2,501.73,615.54,"",210,289,77,260,85,["Matematika","Informatika / Sosiologi"],["PU","PPU"],"Teknologi Pendidikan"],["13831110","S1 Teknologi Pendidikan (Kampus Kabupaten Magetan)",null,497.38,535.53,509.75,587.67,"",100,154,33,177,36,["Matematika","Informatika / Sosiologi"],["PU","PPU"],"Teknologi Pendidikan"]];

  var SUBTES_NAMES = {
    PU: 'Penalaran Umum',
    PPU: 'Pengetahuan & Pemahaman Umum',
    PBM: 'Pemahaman Bacaan & Menulis',
    PK: 'Pengetahuan Kuantitatif',
    LBI: 'Literasi B. Indonesia',
    LBE: 'Literasi B. Inggris',
    PM: 'Penalaran Matematika'
  };
  var SUBTES_KEYS = ['PU', 'PPU', 'PBM', 'PK', 'LBI', 'LBE', 'PM'];

  function computeSafeRange(a24, a25, a26, mx) {
    var q2026 = a26 + 0.35 * ((mx || (a26 + 40)) - a26);
    var base = a26;
    if (a24 != null && a25 != null) base = 0.50 * a26 + 0.30 * a25 + 0.20 * a24;
    else if (a25 != null) base = 0.65 * a26 + 0.35 * a25;
    var wmaSafe = base + 15;
    var low = Math.round(Math.min(q2026, wmaSafe) * 100) / 100;
    var high = Math.round(Math.max(q2026, wmaSafe) * 100) / 100;
    if (high - low < 8) high = Math.round((low + 10) * 100) / 100;
    return { safeLow: low, safeHigh: high };
  }

  var PRODIS = RAW.map(function (r) {
    var sr = computeSafeRange(r[2], r[3], r[4], r[6]);
    return {
      kode: r[0], nama: r[1], a24: r[2], a25: r[3], a26: r[4], mn: r[5], mx: r[6],
      safeLow: sr.safeLow, safeHigh: sr.safeHigh,
      pf: r[7], kuota: r[8], snbpP: r[9], snbpD: r[10], snbtP: r[11], snbtD: r[12],
      mapel: r[13] || ['Mapel Relevan'], subtes: r[14] || ['PU', 'LBI'], rumpun: r[15] || 'Umum'
    };
  });

  var PRESTASI_OPTS = [
    { val: '0', label: 'Belum ada', sub: 'Tanpa sertifikat kejuaraan' },
    { val: '1', label: 'Kabupaten / Kota', sub: 'Juara / finalis tingkat daerah' },
    { val: '2', label: 'Provinsi', sub: 'Juara tingkat provinsi' },
    { val: '3', label: 'Nasional / Internasional', sub: 'Prestasi puncak (maks. 3 sertifikat)' }
  ];
  var AKRED_OPTS = [
    { val: 'A', label: 'Akreditasi A', sub: 'Kuota siswa eligible 40%' },
    { val: 'B', label: 'Akreditasi B', sub: 'Kuota siswa eligible 25%' },
    { val: 'C', label: 'Akreditasi C / Lain', sub: 'Kuota siswa eligible 5%' }
  ];

  var selectedProdi = null;
  var activeTab = 'snbt';       // 'snbt' | 'snbp' | 'ref'
  var snbtInputMode = 'fast';   // 'fast' | 'detail'
  var snbpSchoolMode = 'sma';   // 'sma' | 'smk'
  var recZoneTab = 'aman';

  var searchEl = document.getElementById('prProdiSearch');
  var menuEl = document.getElementById('prProdiMenu');
  var listEl = document.getElementById('prProdiList');
  var countEl = document.getElementById('prProdiCount');
  var clearBtn = document.getElementById('prClearProdi');
  var toggleBtn = document.getElementById('prToggleDropdown');
  var onlyPfEl = document.getElementById('prOnlyPortfolio');

  var prodiSectionEl = document.getElementById('prProdiSection');
  var portfolioWrapEl = document.getElementById('prPortfolioWrap');
  var presetsBarEl = document.getElementById('prPresetsBar');

  var tabSnbtBtn = document.getElementById('prTabSnbt');
  var tabSnbpBtn = document.getElementById('prTabSnbp');
  var tabRefBtn = document.getElementById('prTabRef');
  var panelSnbt = document.getElementById('prPanelSnbt');
  var panelSnbp = document.getElementById('prPanelSnbp');
  var panelRef = document.getElementById('prPanelRef');

  var snbtFastBtn = document.getElementById('prSnbtModeFast');
  var snbtDetailBtn = document.getElementById('prSnbtModeDetail');
  var snbtFastWrap = document.getElementById('prSnbtFastWrap');
  var snbtDetailWrap = document.getElementById('prSnbtDetailWrap');

  var schoolSmaBtn = document.getElementById('prSchoolSma');
  var schoolSmkBtn = document.getElementById('prSchoolSmk');
  var mapelBannerEl = document.getElementById('prMapelBanner');
  var mapel1LabelEl = document.getElementById('prMapel1Label');
  var mapel2LabelEl = document.getElementById('prMapel2Label');
  var mapel2WrapEl = document.getElementById('prMapel2Wrap');
  var mapelSingleNoteEl = document.getElementById('prMapelSingleNote');

  var utbkEl = document.getElementById('prUtbk');
  var subAvgTextEl = document.getElementById('prSubAvgText');
  var raporEl = document.getElementById('prRapor');
  var mapel1El = document.getElementById('prMapel1');
  var mapel2El = document.getElementById('prMapel2');
  var tkaScoreEl = document.getElementById('prTkaScore');
  var tkaBadgeEl = document.getElementById('prTkaBadge');
  var prestasiEl = document.getElementById('prPrestasi');
  var akredEl = document.getElementById('prAkred');
  var outputEl = document.getElementById('prOutput');

  function fmt(v) {
    return v == null ? '-' : Number(v).toFixed(2).replace('.', ',');
  }
  function fmtInt(v) {
    return v == null ? '-' : Number(v).toLocaleString('id-ID');
  }

  function classifyTka(val) {
    if (isNaN(val) || val < 200 || val > 800) {
      return { code: 'belum', label: 'Opsional', tone: '', adj: 0 };
    }
    if (val >= 725) return { code: 'istimewa', label: 'Istimewa', tone: 'green', adj: 1.8 };
    if (val >= 650) return { code: 'baik', label: 'Baik', tone: 'green', adj: 1.2 };
    if (val >= 525) return { code: 'memadai', label: 'Memadai', tone: '', adj: 0.3 };
    return { code: 'kurang', label: 'Kurang', tone: 'gold', adj: -2.0 };
  }

  function updateTkaBadge() {
    var v = parseFloat(tkaScoreEl.value);
    var c = classifyTka(v);
    tkaBadgeEl.textContent = c.code === 'belum' ? 'Validator' : c.label;
    tkaBadgeEl.className = 'pr-tag' + (c.tone ? (' ' + c.tone) : '');
    tkaBadgeEl.style.fontSize = '10px';
    tkaBadgeEl.style.padding = '2px 7px';
  }

  function initCustomDD(rootId, btnId, menuId, labelId, inputId, opts) {
    var ddRoot = document.getElementById(rootId);
    var btn = document.getElementById(btnId);
    var menu = document.getElementById(menuId);
    var lbl = document.getElementById(labelId);
    var inp = document.getElementById(inputId);

    function render() {
      var cur = inp.value;
      menu.innerHTML = opts.map(function (o) {
        return '<button type="button" class="pr-dd-opt" data-val="' + o.val + '">' +
          '<div><div class="pr-opt-name" style="font-size:12.8px;">' + o.label + '</div><div class="pr-opt-sub">' + o.sub + '</div></div>' +
          (cur === o.val ? '<span style="color:var(--pr-blue);display:inline-flex;">' + CHECK_SVG + '</span>' : '') +
        '</button>';
      }).join('');
      menu.querySelectorAll('button[data-val]').forEach(function (b) {
        b.addEventListener('click', function () {
          setVal(b.getAttribute('data-val'));
          menu.classList.add('pr-hidden');
          renderOutput();
        });
      });
    }

    function setVal(val) {
      var f = opts.find(function (o) { return o.val === String(val); }) || opts[0];
      inp.value = f.val;
      lbl.textContent = f.label;
      render();
    }

    btn.addEventListener('click', function () {
      render();
      menu.classList.toggle('pr-hidden');
    });
    document.addEventListener('click', function (e) {
      if (!ddRoot.contains(e.target)) menu.classList.add('pr-hidden');
    });
    render();
    return { setVal: setVal };
  }

  var prestasiDD = initCustomDD('prPrestasiRoot', 'prPrestasiBtn', 'prPrestasiMenu', 'prPrestasiLabel', 'prPrestasi', PRESTASI_OPTS);
  var akredDD = initCustomDD('prAkredRoot', 'prAkredBtn', 'prAkredMenu', 'prAkredLabel', 'prAkred', AKRED_OPTS);

  function setTab(tab) {
    activeTab = (tab === 'snbp' || tab === 'ref') ? tab : 'snbt';
    var isSnbt = activeTab === 'snbt';
    var isSnbp = activeTab === 'snbp';
    var isRef = activeTab === 'ref';

    tabSnbtBtn.classList.toggle('active', isSnbt);
    tabSnbtBtn.setAttribute('aria-selected', isSnbt ? 'true' : 'false');
    tabSnbpBtn.classList.toggle('active', isSnbp);
    tabSnbpBtn.setAttribute('aria-selected', isSnbp ? 'true' : 'false');
    tabRefBtn.classList.toggle('active', isRef);
    tabRefBtn.setAttribute('aria-selected', isRef ? 'true' : 'false');

    panelSnbt.classList.toggle('pr-hidden', !isSnbt);
    panelSnbp.classList.toggle('pr-hidden', !isSnbp);
    panelRef.classList.toggle('pr-hidden', !isRef);

    prodiSectionEl.classList.toggle('pr-hidden', isRef);
    portfolioWrapEl.classList.toggle('pr-hidden', isRef);
    presetsBarEl.classList.toggle('pr-hidden', isRef);
    outputEl.classList.toggle('pr-hidden', isRef);

    if (!isRef) {
      syncProdiContextUI();
      renderOutput();
    }
  }

  function setSnbtMode(mode) {
    snbtInputMode = mode === 'detail' ? 'detail' : 'fast';
    var isFast = snbtInputMode === 'fast';
    snbtFastBtn.classList.toggle('active', isFast);
    snbtDetailBtn.classList.toggle('active', !isFast);
    snbtFastWrap.classList.toggle('pr-hidden', !isFast);
    snbtDetailWrap.classList.toggle('pr-hidden', isFast);
    if (!isFast) syncSubtesAverage();
    syncProdiContextUI();
    renderOutput();
  }

  function setSchoolMode(mode) {
    snbpSchoolMode = mode === 'smk' ? 'smk' : 'sma';
    schoolSmaBtn.classList.toggle('active', snbpSchoolMode === 'sma');
    schoolSmkBtn.classList.toggle('active', snbpSchoolMode === 'smk');
    syncProdiContextUI();
    renderOutput();
  }

  tabSnbtBtn.addEventListener('click', function () { setTab('snbt'); });
  tabSnbpBtn.addEventListener('click', function () { setTab('snbp'); });
  tabRefBtn.addEventListener('click', function () { setTab('ref'); });
  document.getElementById('prJumpRefFromSnbp').addEventListener('click', function () { setTab('ref'); });

  snbtFastBtn.addEventListener('click', function () { setSnbtMode('fast'); });
  snbtDetailBtn.addEventListener('click', function () { setSnbtMode('detail'); });
  schoolSmaBtn.addEventListener('click', function () { setSchoolMode('sma'); });
  schoolSmkBtn.addEventListener('click', function () { setSchoolMode('smk'); });

  function getSubtesStats() {
    var vals = {};
    var sum = 0;
    var cnt = 0;
    SUBTES_KEYS.forEach(function (k) {
      var el = document.getElementById('prSub' + k);
      var v = parseFloat(el.value);
      if (!isNaN(v) && v >= 200 && v <= 1000) {
        vals[k] = v;
        sum += v;
        cnt += 1;
      }
    });
    var avg = cnt > 0 ? Math.round((sum / cnt) * 100) / 100 : null;
    return { vals: vals, count: cnt, avg: avg };
  }

  function syncSubtesAverage() {
    var st = getSubtesStats();
    subAvgTextEl.textContent = st.avg != null ? (fmt(st.avg) + ' (' + st.count + '/7)') : 'Isi subtes';
    if (snbtInputMode === 'detail' && st.avg != null) {
      utbkEl.value = st.avg;
    }
  }

  document.querySelectorAll('.pr-subtes-inp').forEach(function (inp) {
    inp.addEventListener('input', function () {
      syncSubtesAverage();
      renderOutput();
    });
  });

  function syncProdiContextUI() {
    var prios = selectedProdi ? selectedProdi.subtes : [];
    SUBTES_KEYS.forEach(function (k) {
      var badgeEl = document.getElementById('prPrio' + k);
      var inpEl = document.getElementById('prSub' + k);
      var isPrio = prios.indexOf(k) !== -1;
      if (badgeEl) {
        badgeEl.innerHTML = isPrio ? '<span class="pr-tag" style="font-size:9.5px;padding:1px 6px;">Prioritas</span>' : '';
      }
      if (inpEl) inpEl.classList.toggle('prio', isPrio);
    });

    if (snbpSchoolMode === 'smk') {
      mapel1LabelEl.textContent = 'Dasar / Konsentrasi Keahlian';
      mapel2LabelEl.textContent = 'Projek Kreatif & Kewirausahaan';
      mapel2WrapEl.classList.remove('pr-hidden');
      mapelSingleNoteEl.classList.add('pr-hidden');
      if (selectedProdi) {
        mapelBannerEl.innerHTML =
          '<div><strong>Mode SMK / MAK (' + selectedProdi.nama + '):</strong> Komponen pendukung memperhitungkan nilai <strong>Dasar/Konsentrasi Program Keahlian</strong> &amp; <strong>PKK</strong> yang selaras dengan rumpun <strong>' + selectedProdi.mapel.join(' &amp; ') + '</strong>.</div>' +
          '<span class="pr-tag">Kepmendikdasmen 102/M/2025</span>';
      } else {
        mapelBannerEl.innerHTML =
          '<div><strong>Mode SMK / MAK:</strong> Pilih program studi tujuan di atas agar keselarasan rumpun keahlian dan rasio keketatan SNBP prodi termuat otomatis.</div>';
      }
    } else {
      if (selectedProdi) {
        var mp = selectedProdi.mapel;
        mapel1LabelEl.textContent = 'Rapor: ' + mp[0];
        if (mp.length > 1) {
          mapel2LabelEl.textContent = 'Rapor: ' + mp[1];
          mapel2WrapEl.classList.remove('pr-hidden');
          mapelSingleNoteEl.classList.add('pr-hidden');
        } else {
          mapel2WrapEl.classList.add('pr-hidden');
          mapelSingleNoteEl.classList.remove('pr-hidden');
        }
        mapelBannerEl.innerHTML =
          '<div><strong>Mapel Pendukung Resmi ' + selectedProdi.nama + ':</strong> <span style="color:var(--pr-blue-dark);font-weight:800;">' + mp.join(' &amp; ') + '</span> (Rumpun ' + selectedProdi.rumpun + ').</div>' +
          '<span class="pr-tag">Kepmendikdasmen 102/M/2025</span>';
      } else {
        mapel1LabelEl.textContent = 'Nilai Mapel Pendukung 1';
        mapel2LabelEl.textContent = 'Nilai Mapel Pendukung 2';
        mapel2WrapEl.classList.remove('pr-hidden');
        mapelSingleNoteEl.classList.add('pr-hidden');
        mapelBannerEl.innerHTML =
          '<div>Pilih program studi di atas agar nama <strong>Mata Pelajaran Pendukung resmi</strong> (Biologi, Fisika, Ekonomi, Sosiologi, dll.) otomatis menyesuaikan prodi tujuanmu.</div>';
      }
    }
  }

  function renderProdiList() {
    var q = searchEl.value.trim().toLowerCase();
    var onlyPf = onlyPfEl.checked;
    var arr = PRODIS.filter(function (p) {
      if (onlyPf && !p.pf) return false;
      if (!q) return true;
      return p.kode.indexOf(q) !== -1 || p.nama.toLowerCase().indexOf(q) !== -1 || p.pf.toLowerCase().indexOf(q) !== -1 || p.mapel.join(' ').toLowerCase().indexOf(q) !== -1;
    });
    countEl.textContent = 'Menampilkan ' + arr.length + ' dari ' + PRODIS.length + ' prodi';
    if (!arr.length) {
      listEl.innerHTML = '<div style="padding:18px;text-align:center;font-size:13px;color:var(--pr-navy-soft);">Program studi tidak ditemukan. Coba kata kunci lain.</div>';
      return;
    }
    listEl.innerHTML = arr.map(function (p) {
      return '<button type="button" class="pr-dd-opt" data-kode="' + p.kode + '">' +
        '<div style="min-width:0;">' +
          '<div class="pr-opt-code">' + p.kode + ' · <span style="font-family:Inter,sans-serif;font-weight:600;color:var(--pr-navy-soft);">Mapel SNBP: ' + p.mapel.join(', ') + '</span></div>' +
          '<div class="pr-opt-name">' + p.nama + '</div>' +
        '</div>' +
        '<div style="display:flex;align-items:center;gap:8px;flex:none;">' +
          (p.pf ? '<span class="pr-tag gold">Portofolio</span>' : '') +
          '<span class="pr-opt-code" style="color:var(--pr-navy-soft);">' + fmt(p.a26) + '</span>' +
        '</div>' +
      '</button>';
    }).join('');
    listEl.querySelectorAll('button[data-kode]').forEach(function (b) {
      b.addEventListener('click', function () { selectProdi(b.getAttribute('data-kode')); });
    });
  }

  function selectProdi(kode) {
    selectedProdi = PRODIS.find(function (p) { return p.kode === kode; }) || null;
    if (selectedProdi) {
      searchEl.value = selectedProdi.kode + ' - ' + selectedProdi.nama;
      clearBtn.style.display = 'inline-flex';
    } else {
      searchEl.value = '';
      clearBtn.style.display = 'none';
    }
    menuEl.classList.add('pr-hidden');
    syncProdiContextUI();
    renderOutput();
  }

  // Portfolio chips drawer
  var pfChipsEl = document.getElementById('prPfChips');
  PRODIS.filter(function (p) { return !!p.pf; }).forEach(function (p) {
    var b = document.createElement('button');
    b.type = 'button';
    b.className = 'pr-chip-btn';
    b.textContent = p.kode + ' · ' + p.nama;
    b.addEventListener('click', function () {
      selectProdi(p.kode);
      document.getElementById('prPfDrawer').classList.add('pr-hidden');
    });
    pfChipsEl.appendChild(b);
  });
  document.getElementById('prTogglePf').addEventListener('click', function () {
    document.getElementById('prPfDrawer').classList.toggle('pr-hidden');
  });

  searchEl.addEventListener('focus', function () {
    if (selectedProdi && searchEl.value.indexOf(selectedProdi.kode) === 0) searchEl.select();
    renderProdiList();
    menuEl.classList.remove('pr-hidden');
  });
  searchEl.addEventListener('input', function () {
    selectedProdi = null;
    clearBtn.style.display = searchEl.value ? 'inline-flex' : 'none';
    renderProdiList();
    menuEl.classList.remove('pr-hidden');
    syncProdiContextUI();
    renderOutput();
  });
  toggleBtn.addEventListener('click', function () {
    renderProdiList();
    menuEl.classList.toggle('pr-hidden');
  });
  clearBtn.addEventListener('click', function () { selectProdi(null); });
  onlyPfEl.addEventListener('change', renderProdiList);
  document.addEventListener('click', function (e) {
    if (!document.getElementById('prDropdownRoot').contains(e.target)) menuEl.classList.add('pr-hidden');
  });

  [utbkEl, raporEl, mapel1El, mapel2El].forEach(function (el) {
    el.addEventListener('input', renderOutput);
  });
  tkaScoreEl.addEventListener('input', function () {
    updateTkaBadge();
    renderOutput();
  });

  function evalSnbt(score, p) {
    if (score >= p.safeHigh) {
      return {
        label: 'Sangat Aman', tone: 'green', fill: 'var(--pr-green)',
        desc: 'Skor ' + fmt(score) + ' sudah melampaui batas atas rentang aman 2027 (' + fmt(p.safeLow) + ' - ' + fmt(p.safeHigh) + '). Posisi sangat kuat bahkan bila rataan skor lolos tahun depan mengalami kenaikan.',
        quote: 'Konsistensi adalah kunci kemenangan. Skor kamu sudah di zona sangat kuat, tetap jaga fokus, cek kelengkapan berkas, dan jangan lengah di hari ujian.'
      };
    }
    if (score >= p.safeLow) {
      return {
        label: 'Masuk Zona Aman', tone: 'green', fill: 'var(--pr-green)',
        desc: 'Skor ' + fmt(score) + ' sudah berada di dalam rentang target aman 2027 (' + fmt(p.safeLow) + ' - ' + fmt(p.safeHigh) + '). Tambahkan sekitar ' + fmt(p.safeHigh - score) + ' poin lagi untuk antisipasi maksimal.',
        quote: 'Keren! Kamu sudah menembus zona aman realistis. Pertahankan akurasi pada subtes prioritas prodi agar skormu stabil di papan atas.'
      };
    }
    if (score >= p.a26) {
      return {
        label: 'Kompetitif', tone: 'blue', fill: 'var(--pr-blue)',
        desc: 'Skor ' + fmt(score) + ' sudah melampaui rataan resmi 2026 (' + fmt(p.a26) + '), tinggal mengejar ' + fmt(p.safeLow - score) + ' poin lagi untuk menembus rentang aman 2027.',
        quote: 'Posisimu sudah kompetitif! Tambahan poin dari butir soal bernilai IRT tinggi pada subtes prioritas akan mendorongmu masuk zona aman.'
      };
    }
    if (score >= p.mn) {
      return {
        label: 'Peluang Terbuka (Hati-Hati)', tone: 'gold', fill: 'var(--pr-gold)',
        desc: 'Skor ' + fmt(score) + ' berada di atas batas minimum lolos 2026 (' + fmt(p.mn) + '), tetapi masih ' + fmt(p.a26 - score) + ' poin di bawah rataan prodi (' + fmt(p.a26) + ').',
        quote: 'Peluangmu tetap terbuka! Kejar selisih poin lewat evaluasi subtes terlemah, dan susun pilihan ke-2 secara cermat sebagai jaring pengaman.'
      };
    }
    return {
      label: 'Tantangan Tinggi', tone: 'red', fill: 'var(--pr-red)',
      desc: 'Skor ' + fmt(score) + ' saat ini masih ' + fmt(p.mn - score) + ' poin di bawah skor minimum lolos 2026 (' + fmt(p.mn) + '). Pertimbangkan pendalaman intensif atau prodi serumpun yang lebih terjangkau.',
      quote: 'Skor tryout hari ini adalah titik berangkat, bukan garis akhir. Masih ada waktu mengejar ketertinggalan, melirik prodi serumpun / Vokasi D4 / Kampus Magetan, atau jalur mandiri prestasi UNESA!'
    };
  }

  function getSnbpThresholds(p) {
    var ratio = (p.snbpP && p.snbpD) ? (p.snbpP / p.snbpD) : 10;
    var tStrong = 88.5, tComp = 85.0;
    if (ratio >= 45) { tStrong = 93.8; tComp = 90.5; }
    else if (ratio >= 25) { tStrong = 92.2; tComp = 88.8; }
    else if (ratio >= 12) { tStrong = 90.5; tComp = 87.0; }
    else if (ratio < 6)  { tStrong = 86.2; tComp = 82.5; }
    return { ratio: ratio, tStrong: tStrong, tComp: tComp };
  }

  function evalSnbp2027(raporUmum, m1, m2, tkaRaw, prestasiLvl, akred, p) {
    var th = getSnbpThresholds(p);
    var needTwo = (snbpSchoolMode === 'smk') || (p.mapel.length > 1);
    var mapelVals = [];
    if (!isNaN(m1) && m1 >= 50 && m1 <= 100) mapelVals.push(m1);
    if (needTwo && !isNaN(m2) && m2 >= 50 && m2 <= 100) mapelVals.push(m2);

    var hasMapelInput = mapelVals.length > 0;
    var avgMapel = hasMapelInput
      ? (mapelVals.reduce(function (a, b) { return a + b; }, 0) / mapelVals.length)
      : raporUmum;

    var base5050 = 0.50 * raporUmum + 0.50 * avgMapel;
    var bonusP = [0, 0.9, 2.0, 3.5][prestasiLvl] || 0;
    var bonusA = akred === 'A' ? 1.0 : (akred === 'B' ? 0 : -1.2);
    var tkaInfo = classifyTka(tkaRaw);
    var adjTka = tkaInfo.adj;
    if (tkaInfo.code === 'kurang' && base5050 >= 90) adjTka = -3.0;

    var idx = Math.round(Math.min(99.5, Math.max(65, base5050 + bonusP + bonusA + adjTka)) * 100) / 100;

    var diags = [];
    if (!hasMapelInput) {
      diags.push('Nilai <strong>Mapel Pendukung (' + p.mapel.join(' / ') + ')</strong> belum diisi sehingga sistem memakai nilai rapor umum sementara. Isi nilai mapel pendukung agar bobot 50:50 terhitung presisi.');
    } else if (avgMapel < raporUmum - 1.5) {
      diags.push('Rata-rata mapel pendukungmu (<strong>' + fmt(avgMapel) + '</strong>) lebih rendah dari rapor umum (<strong>' + fmt(raporUmum) + '</strong>). Karena Komponen 2 berbobot hingga 50%, perkuat mapel <strong>' + p.mapel.join(' &amp; ') + '</strong>.');
    } else if (avgMapel >= raporUmum + 1.0) {
      diags.push('Keunggulan bagus: nilai mapel pendukungmu (<strong>' + fmt(avgMapel) + '</strong>) melampaui rata-rata rapor umum (<strong>' + fmt(raporUmum) + '</strong>), memberi daya ungkit positif pada Komponen 2 SNBP.');
    } else {
      diags.push('Komposisi 50:50 seimbang: rata-rata rapor umum (<strong>' + fmt(raporUmum) + '</strong>) dan mapel pendukung (<strong>' + fmt(avgMapel) + '</strong>) berada pada level yang konsisten.');
    }

    if (tkaInfo.code === 'belum') {
      diags.push('<strong>Pengingat Wajib TKA:</strong> Kolom skor TKA masih kosong. Siswa eligible pendaftar SNBP wajib mengikuti <strong>Tes Kemampuan Akademik (TKA, skala 200 - 800)</strong> sebagai validator rapor.');
    } else if (tkaInfo.code === 'kurang') {
      diags.push('<strong>Catatan Validator TKA (' + fmt(tkaRaw) + ' · Kurang):</strong> Skor TKA di bawah 525 berisiko mengoreksi kredibilitas nilai rapor di mata PTN, terutama bila nilai rapor sekolah ≥ 90. Maksimalkan persiapan TKA dan siapkan cadangan UTBK-SNBT.');
    } else if (tkaInfo.code === 'istimewa' || tkaInfo.code === 'baik') {
      diags.push('<strong>Penguat TKA Positif (' + fmt(tkaRaw) + ' · ' + tkaInfo.label + '):</strong> Skor TKA kategori ' + tkaInfo.label + ' memperkuat objektivitas capaian rapormu dalam perbandingan nasional lintas sekolah.');
    } else {
      diags.push('<strong>Status Validator TKA (' + fmt(tkaRaw) + ' · Memadai):</strong> Skor TKA berada pada rentang selaras (525 - 649,99) yang menjaga konsistensi validitas rapormu.');
    }

    if (p.pf) {
      diags.push('<strong>Komponen Wajib Portofolio:</strong> Pada prodi <strong>' + p.nama + '</strong>, kualitas <strong>' + p.pf + '</strong> masuk dalam Komponen 2 (maks. 50%) dan sangat menentukan kelulusan.');
    }

    if (idx >= th.tStrong) {
      return {
        idx: idx, avgMapel: avgMapel, base5050: base5050, th: th, diags: diags,
        label: 'Peluang Sangat Kuat', tone: 'green', fill: 'var(--pr-green)',
        desc: 'Indeks kesiapan SNBP kamu mencapai ' + fmt(idx) + ' (melampaui acuan kuat ' + fmt(th.tStrong) + ' untuk rasio keketatan 1 : ' + fmt(th.ratio) + '). Modal rapor, mapel pendukung, dan validator TKA sangat mendukung.',
        quote: 'Konsistensi rapormu sejak semester 1 membuahkan modal yang kuat. Pastikan linieritas mapel pilihan TKA, unggahan sertifikat terbaik, dan urutan pilihan prodi ditata cermat!'
      };
    }
    if (idx >= th.tComp) {
      return {
        idx: idx, avgMapel: avgMapel, base5050: base5050, th: th, diags: diags,
        label: 'Kompetitif (Siapkan Cadangan SNBT)', tone: 'blue', fill: 'var(--pr-blue)',
        desc: 'Indeks kesiapan SNBP kamu (' + fmt(idx) + ') berada di zona kompetitif (' + fmt(th.tComp) + ' - ' + fmt(th.tStrong) + ') pada keketatan 1 : ' + fmt(th.ratio) + '. Faktor indeks sekolah dan rekam jejak alumni akan ikut menentukan.',
        quote: 'Peluang selalu berpihak pada siswa yang siap di dua jalur. Optimalkan pendaftaran SNBP dan TKA-mu sambil tetap rutin berlatih soal UTBK-SNBT!'
      };
    }
    return {
      idx: idx, avgMapel: avgMapel, base5050: base5050, th: th, diags: diags,
      label: 'Persaingan Sangat Ketat', tone: 'gold', fill: 'var(--pr-gold)',
      desc: 'Indeks kesiapan saat ini (' + fmt(idx) + ') masih di bawah estimasi kompetitif (' + fmt(th.tComp) + ') untuk rasio keketatan SNBP 1 : ' + fmt(th.ratio) + '. Pertimbangkan prodi serumpun yang lebih longgar atau fokus penuh menembus lewat UTBK-SNBT.',
      quote: 'Jangan berkecil hati dengan ketatnya kuota SNBP. Di SNBT dan Mandiri Nontes UTBK, peluangmu dinilai murni dari skor tes tanpa dipengaruhi kuota sekolah!'
    };
  }

  function renderOutput() {
    if (activeTab === 'ref') return;

    var subStats = getSubtesStats();
    var rawUtbk = snbtInputMode === 'detail' ? (subStats.avg != null ? subStats.avg : NaN) : parseFloat(utbkEl.value);
    var hasUtbk = !isNaN(rawUtbk) && rawUtbk >= 200 && rawUtbk <= 1000;

    var raporVal = parseFloat(raporEl.value);
    var m1Val = parseFloat(mapel1El.value);
    var m2Val = parseFloat(mapel2El.value);
    var tkaVal = parseFloat(tkaScoreEl.value);
    var hasRapor = !isNaN(raporVal) && raporVal >= 50 && raporVal <= 100;

    if (!selectedProdi && ((activeTab === 'snbt' && !hasUtbk) || (activeTab === 'snbp' && !hasRapor))) {
      outputEl.innerHTML =
        '<div class="pr-panel" style="text-align:center;border-style:dashed;padding:40px 24px;">' +
          '<div class="pr-quote-ico" style="margin:0 auto 12px;">' + SPARKLE_SVG + '</div>' +
          '<h3 style="font-size:20px;margin-bottom:6px;">' +
            (activeTab === 'snbt' ? 'Siap Memetakan Peluang Jalur SNBT (UTBK)' : 'Siap Mensimulasikan Kesiapan Jalur SNBP') +
          '</h3>' +
          '<p style="font-size:14px;color:var(--pr-navy-soft);max-width:560px;margin:0 auto;">' +
            (activeTab === 'snbt'
              ? 'Pilih salah satu dari <strong>119 prodi UNESA</strong> di atas untuk melihat keketatan dan rentang skor aman 2027, atau langsung masukkan skor UTBK untuk membuka <strong>rekomendasi prodi otomatis</strong>.'
              : 'Pilih program studi tujuan di atas agar sistem menampilkan <strong>Mata Pelajaran Pendukung resmi (Kepmendikdasmen No. 102/M/2025)</strong> beserta rasio keketatan SNBP UNESA.') +
          '</p>' +
        '</div>';
      return;
    }

    if (!selectedProdi && activeTab === 'snbt' && hasUtbk) {
      var aman = PRODIS.filter(function (p) { return rawUtbk >= p.safeLow; }).sort(function (a, b) { return b.a26 - a.a26; });
      var komp = PRODIS.filter(function (p) { return rawUtbk < p.safeLow && rawUtbk >= p.a26; }).sort(function (a, b) { return b.a26 - a.a26; });
      var hati = PRODIS.filter(function (p) { return rawUtbk < p.a26 && rawUtbk >= p.mn; }).sort(function (a, b) { return b.a26 - a.a26; });

      var zones = {
        aman: { title: 'Daftar Prodi Zona Aman', list: aman, badge: 'Zona Aman', tone: 'green' },
        kompetitif: { title: 'Daftar Prodi Zona Kompetitif', list: komp, badge: 'Kompetitif', tone: 'blue' },
        hati: { title: 'Daftar Prodi Zona Hati-Hati (Di Atas Min 2026)', list: hati, badge: 'Hati-Hati', tone: 'gold' }
      };
      if (!zones[recZoneTab].list.length) {
        recZoneTab = aman.length ? 'aman' : (komp.length ? 'kompetitif' : 'hati');
      }
      var az = zones[recZoneTab];
      var displayList = az.list.length ? az.list : PRODIS.slice().sort(function (a, b) { return a.a26 - b.a26; }).slice(0, 8);
      var displayTone = az.list.length ? az.tone : 'gold';
      var displayBadge = az.list.length ? az.badge : 'Acuan Target';

      function zBtn(key, cnt, lbl, tone) {
        var act = recZoneTab === key ? (' active ' + tone) : '';
        return '<button type="button" class="pr-zone-btn' + act + '" data-zone="' + key + '">' + cnt + ' ' + lbl + '</button>';
      }

      var cardsHtml = displayList.map(function (p) {
        return '<button type="button" class="pr-rec-card" data-pick="' + p.kode + '">' +
          '<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;width:100%;">' +
            '<span class="pr-opt-code">' + p.kode + '</span>' +
            '<span class="pr-tag ' + displayTone + '">' + displayBadge + '</span>' +
          '</div>' +
          '<div style="font-weight:800;font-size:14.5px;line-height:1.35;">' + p.nama + '</div>' +
          '<div style="font-size:12px;color:var(--pr-navy-soft);display:flex;flex-wrap:wrap;gap:10px;">' +
            '<span>Min 2026: <strong>' + fmt(p.mn) + '</strong></span>' +
            '<span>Aman 2027: <strong style="color:var(--pr-green);">' + fmt(p.safeLow) + ' - ' + fmt(p.safeHigh) + '</strong></span>' +
            (p.pf ? '<span style="color:var(--pr-gold);font-weight:800;">Wajib Portofolio</span>' : '') +
          '</div>' +
        '</button>';
      }).join('');

      outputEl.innerHTML =
        '<div class="pr-panel">' +
          '<div class="pr-panel-head">' +
            '<div>' +
              '<div class="pr-box-tag" style="margin-bottom:4px;">Mode Rekomendasi Skor UTBK</div>' +
              '<h3 style="font-size:22px;">Peta Prodi UNESA untuk Skor ' + fmt(rawUtbk) + '</h3>' +
              '<p class="pr-help" style="margin-top:4px;">Klik kategori di samping untuk memfilter daftar prodi pada setiap zona peluang.</p>' +
            '</div>' +
            '<div class="pr-zone-tabs">' +
              zBtn('aman', aman.length, 'Zona Aman', 'green') +
              zBtn('kompetitif', komp.length, 'Kompetitif', 'blue') +
              zBtn('hati', hati.length, 'Hati-Hati', 'gold') +
            '</div>' +
          '</div>' +
          '<div class="pr-lbl" style="margin-bottom:12px;">' + (az.list.length ? (az.title + ' (' + az.list.length + ' Prodi · Klik untuk detail)') : 'Prodi Paling Terjangkau untuk Acuan Target') + '</div>' +
          '<div class="pr-grid-2" style="margin-bottom:20px;">' + cardsHtml + '</div>' +
          '<div class="pr-quote-box">' +
            '<div class="pr-quote-ico">' + AWARD_SVG + '</div>' +
            '<div>' +
              '<div class="pr-box-tag">Pesan untuk Calon Mahasiswa UNESA</div>' +
              '<div class="pr-quote-text">&ldquo;Setiap prodi hebat dimulai dari strategi memilih yang realistis dan terukur. Klik salah satu prodi di atas untuk membuka peta posisi skor dan detail keketatannya!&rdquo;</div>' +
            '</div>' +
          '</div>' +
        '</div>';

      outputEl.querySelectorAll('button[data-zone]').forEach(function (b) {
        b.addEventListener('click', function () { recZoneTab = b.getAttribute('data-zone'); renderOutput(); });
      });
      outputEl.querySelectorAll('button[data-pick]').forEach(function (b) {
        b.addEventListener('click', function () { selectProdi(b.getAttribute('data-pick')); });
      });
      return;
    }

    if (!selectedProdi && activeTab === 'snbp' && hasRapor) {
      outputEl.innerHTML =
        '<div class="pr-panel" style="text-align:center;padding:34px 24px;">' +
          '<h3 style="font-size:19px;margin-bottom:8px;">Pilih Program Studi untuk Memuat Mapel Pendukung &amp; Keketatan SNBP</h3>' +
          '<p style="font-size:14px;color:var(--pr-navy-soft);max-width:560px;margin:0 auto 16px;">Rata-rata rapor umum kamu (<strong>' + fmt(raporVal) + '</strong>) sudah tercatat. Karena penilaian SNBP membobot <strong>Mata Pelajaran Pendukung spesifik prodi (maks. 50%)</strong> dan rasio keketatan tiap prodi berbeda, silakan pilih prodi tujuan di atas.</p>' +
          '<div style="display:flex;flex-wrap:wrap;justify-content:center;gap:8px;">' +
            '<button type="button" class="pr-chip-btn" data-quick-prodi="13831032">Cek S1 Psikologi</button>' +
            '<button type="button" class="pr-chip-btn" data-quick-prodi="13831053">Cek S1 Manajemen</button>' +
            '<button type="button" class="pr-chip-btn" data-quick-prodi="13831019">Cek S1 Teknik Informatika</button>' +
            '<button type="button" class="pr-chip-btn" data-quick-prodi="13831031">Cek S1 PGSD</button>' +
          '</div>' +
        '</div>';
      outputEl.querySelectorAll('button[data-quick-prodi]').forEach(function (b) {
        b.addEventListener('click', function () { selectProdi(b.getAttribute('data-quick-prodi')); });
      });
      return;
    }

    var p = selectedProdi;
    var snbpRatio = (p.snbpP && p.snbpD) ? (p.snbpP / p.snbpD) : null;
    var snbtRatio = (p.snbtP && p.snbtD) ? (p.snbtP / p.snbtD) : null;
    var snbpPct = (p.snbpP && p.snbpD) ? ((p.snbpD / p.snbpP) * 100) : null;
    var snbtPct = (p.snbtP && p.snbtD) ? ((p.snbtD / p.snbtP) * 100) : null;

    var headerHtml =
      '<div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:16px;">' +
        '<div>' +
          '<div style="display:flex;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:6px;">' +
            '<span class="pr-tag">Kode ' + p.kode + '</span>' +
            '<span class="pr-tag" style="background:var(--pr-card-soft);border-color:var(--pr-line);color:var(--pr-navy-soft);">Rumpun ' + p.rumpun + '</span>' +
            (p.kuota ? '<span style="font-size:12.5px;color:var(--pr-navy-soft);">Total Kuota 2026/2027: <strong style="color:var(--pr-navy);">' + fmtInt(p.kuota) + ' kursi</strong></span>' : '') +
          '</div>' +
          '<h3 style="font-size:clamp(22px,3vw,28px);line-height:1.2;">' + p.nama + '</h3>' +
        '</div>' +
        '<div style="display:flex;align-items:center;flex-wrap:wrap;gap:8px;">' +
          (p.pf
            ? '<span class="pr-tag gold" style="padding:7px 13px;font-size:12px;">' + ALERT_SVG + ' Wajib ' + p.pf + '</span>'
            : '<span class="pr-tag" style="padding:7px 13px;font-size:12px;">Tanpa Portofolio</span>') +
        '</div>' +
      '</div>' +
      (p.pf ?
        '<div class="pr-pf-strip" style="margin-top:0;margin-bottom:16px;">' +
          '<div class="pr-pf-strip-left">' + ALERT_SVG +
          '<span><strong>Perhatian Wajib Portofolio:</strong> Prodi ini mewajibkan peserta mengunggah <strong>' + p.pf + '</strong> pada jalur SNBP, SNBT, maupun Seleksi Mandiri. Siapkan karya/video jauh hari sebelum pendaftaran ditutup.</span></div>' +
        '</div>' : '') +
      '<div class="pr-grid-2" style="margin-bottom:18px;">' +
        '<div class="pr-metric" style="' + (activeTab === 'snbp' ? 'border-color:var(--pr-blue);box-shadow:0 0 0 2px rgba(29, 93, 191,0.10);' : '') + '">' +
          '<div style="display:flex;align-items:center;justify-content:space-between;gap:6px;">' +
            '<div class="pr-metric-lbl">Keketatan SNBP 2026/2027</div>' +
            (activeTab === 'snbp' ? '<span class="pr-tag" style="font-size:10px;padding:2px 8px;">Tab Aktif</span>' : '<button type="button" class="pr-link-btn" data-switch-tab="snbp" style="font-size:11.5px;">Simulasi SNBP</button>') +
          '</div>' +
          (snbpRatio
            ? '<div class="pr-metric-val" style="font-size:21px;">1 : ' + fmt(snbpRatio) + ' <span style="font-size:13px;font-family:Inter,sans-serif;color:var(--pr-blue-dark);">(' + fmt(snbpPct) + '% lolos)</span></div>' +
              '<div class="pr-metric-sub">' + fmtInt(p.snbpP) + ' pendaftar · ' + fmtInt(p.snbpD) + ' diterima · Mapel: <strong>' + p.mapel.join(', ') + '</strong></div>'
            : '<div class="pr-metric-sub" style="margin-top:6px;">Rekap rasio belum tercantum · Mapel SNBP: <strong>' + p.mapel.join(', ') + '</strong></div>') +
        '</div>' +
        '<div class="pr-metric" style="' + (activeTab === 'snbt' ? 'border-color:var(--pr-blue);box-shadow:0 0 0 2px rgba(29, 93, 191,0.10);' : '') + '">' +
          '<div style="display:flex;align-items:center;justify-content:space-between;gap:6px;">' +
            '<div class="pr-metric-lbl">Keketatan SNBT 2026/2027</div>' +
            (activeTab === 'snbt' ? '<span class="pr-tag" style="font-size:10px;padding:2px 8px;">Tab Aktif</span>' : '<button type="button" class="pr-link-btn" data-switch-tab="snbt" style="font-size:11.5px;">Simulasi SNBT</button>') +
          '</div>' +
          (snbtRatio
            ? '<div class="pr-metric-val" style="font-size:21px;">1 : ' + fmt(snbtRatio) + ' <span style="font-size:13px;font-family:Inter,sans-serif;color:var(--pr-blue-dark);">(' + fmt(snbtPct) + '% lolos)</span></div>' +
              '<div class="pr-metric-sub">' + fmtInt(p.snbtP) + ' pendaftar · ' + fmtInt(p.snbtD) + ' diterima · Subtes Prioritas: <strong>' + p.subtes.join(', ') + '</strong></div>'
            : '<div class="pr-metric-sub" style="margin-top:6px;">Rekap rasio belum tercantum · Subtes Prioritas: <strong>' + p.subtes.join(', ') + '</strong></div>') +
        '</div>' +
      '</div>';

    if (activeTab === 'snbt') {
      var snbtEval = hasUtbk ? evalSnbt(rawUtbk, p) : null;
      var tubeMin = Math.max(200, Math.floor((Math.min(p.mn, hasUtbk ? rawUtbk : p.mn) - 35) / 10) * 10);
      var tubeMax = Math.min(860, Math.ceil((Math.max(p.mx, p.safeHigh, hasUtbk ? rawUtbk : p.safeHigh) + 25) / 10) * 10);
      var toPct = function (v) { return Math.max(0, Math.min(100, ((v - tubeMin) / (tubeMax - tubeMin)) * 100)); };

      var activeVal = hasUtbk ? rawUtbk : p.a26;
      var fillPct = toPct(activeVal);
      var fillCol = hasUtbk ? snbtEval.fill : 'var(--pr-blue)';

      var markers = [
        { val: p.mn,       html: 'Min 2026: <strong style="color:var(--pr-navy);">' + fmt(p.mn) + '</strong>' },
        { val: p.a26,      html: 'Rataan 2026: <strong style="color:var(--pr-blue-dark);">' + fmt(p.a26) + '</strong>' },
        { val: p.safeLow,  html: 'Aman Bawah: <strong style="color:var(--pr-green);">' + fmt(p.safeLow) + '</strong>' },
        { val: p.safeHigh, html: 'Aman Atas: <strong style="color:var(--pr-green);">' + fmt(p.safeHigh) + '</strong>' },
        { val: p.mx,       html: 'Max 2026: <strong>' + fmt(p.mx) + '</strong>' }
      ].sort(function (a, b) { return a.val - b.val; });

      var subtesDiagHtml = '';
      if (snbtInputMode === 'detail' && subStats.count > 0) {
        var prioNotes = p.subtes.map(function (code) {
          var sv = subStats.vals[code];
          if (sv == null) return 'Subtes prioritas <strong>' + code + ' (' + SUBTES_NAMES[code] + ')</strong> belum diisi.';
          var diff = sv - p.safeLow;
          if (diff >= 0) return '<strong>' + code + ' (' + fmt(sv) + ')</strong> sudah berada di zona aman prodi (+' + fmt(diff) + ' di atas batas aman bawah).';
          return '<strong>' + code + ' (' + fmt(sv) + ')</strong> masih perlu ditingkatkan sekitar <strong>' + fmt(Math.abs(diff)) + ' poin</strong> menuju rentang aman prodi.';
        });
        subtesDiagHtml =
          '<div style="margin-top:16px;padding:16px 18px;border-radius:16px;background:var(--pr-card-soft);border:1px solid var(--pr-line);">' +
            '<div class="pr-box-tag" style="margin-bottom:8px;">Analisis Subtes Prioritas UTBK (' + p.subtes.join(' &amp; ') + ')</div>' +
            '<ul class="pr-diag-list" style="margin-top:6px;">' +
              prioNotes.map(function (n) { return '<li>' + SHIELD_SVG + '<span>' + n + '</span></li>'; }).join('') +
            '</ul>' +
          '</div>';
      }

      var altHtml = '';
      if (snbtEval && snbtEval.tone === 'red') {
        var alts = PRODIS.filter(function (x) { return x.kode !== p.kode && rawUtbk >= x.a26; }).sort(function (a, b) { return b.a26 - a.a26; }).slice(0, 3);
        if (alts.length) {
          altHtml =
            '<div style="margin-top:18px;padding:16px;border-radius:16px;background:var(--pr-card-soft);border:1px solid var(--pr-line);">' +
              '<div class="pr-box-tag" style="margin-bottom:10px;">Rekomendasi Prodi UNESA yang Lebih Dekat dengan Skormu (' + fmt(rawUtbk) + ')</div>' +
              '<div class="pr-grid-3">' +
                alts.map(function (a) {
                  return '<button type="button" class="pr-rec-card" style="background:var(--pr-card);" data-alt="' + a.kode + '">' +
                    '<span class="pr-opt-code">' + a.kode + '</span>' +
                    '<div style="font-size:13.2px;font-weight:800;line-height:1.3;">' + a.nama + '</div>' +
                    '<div style="font-size:11.5px;color:var(--pr-navy-soft);">Aman 2027: <strong style="color:var(--pr-green);">' + fmt(a.safeLow) + ' - ' + fmt(a.safeHigh) + '</strong></div>' +
                  '</button>';
                }).join('') +
              '</div>' +
            '</div>';
        }
      }

      var activeQuote = snbtEval
        ? snbtEval.quote
        : 'Memahami peta skor UTBK dan subtes prioritas sejak awal membuat latihanmu jauh lebih terarah. Geser tabung skor di atas untuk mensimulasikan target belajarmu!';

      outputEl.innerHTML =
        '<div class="pr-panel">' +
          headerHtml +
          '<div class="pr-grid-4" style="margin-bottom:16px;">' +
            '<div class="pr-metric">' +
              '<div class="pr-metric-lbl">Skor Min Lolos 2026</div>' +
              '<div class="pr-metric-val">' + fmt(p.mn) + '</div>' +
              '<div class="pr-metric-sub">Batas terbawah lolos resmi</div>' +
            '</div>' +
            '<div class="pr-metric">' +
              '<div class="pr-metric-lbl">Rataan UTBK 2026</div>' +
              '<div class="pr-metric-val" style="color:var(--pr-blue-dark);">' + fmt(p.a26) + '</div>' +
              '<div class="pr-metric-sub">Max individu 2026: ' + fmt(p.mx) + '</div>' +
            '</div>' +
            '<div class="pr-metric safe">' +
              '<div class="pr-metric-lbl">Rentang Aman 2027</div>' +
              '<div class="pr-metric-val">' + fmt(p.safeLow) + ' - ' + fmt(p.safeHigh) + '</div>' +
              '<div class="pr-metric-sub">Target realistis s.d. antisipasi tren</div>' +
            '</div>' +
            '<div class="pr-metric">' +
              '<div class="pr-metric-lbl">Tren Rataan 2024-2026</div>' +
              '<div style="font-family:JetBrains Mono,monospace;font-size:12.5px;margin-top:6px;line-height:1.6;">' +
                '<div>2024: <span style="color:var(--pr-navy-soft);">' + fmt(p.a24) + '</span></div>' +
                '<div>2025: <span style="color:var(--pr-navy-soft);">' + fmt(p.a25) + '</span></div>' +
                '<div>2026: <strong style="color:var(--pr-blue-dark);">' + fmt(p.a26) + '</strong></div>' +
              '</div>' +
            '</div>' +
          '</div>' +

          '<div class="pr-tube-card">' +
            '<div class="pr-tube-top">' +
              '<div>' +
                '<div class="pr-lbl" style="margin-bottom:2px;color:var(--pr-navy);">Peta Posisi Skor UTBK</div>' +
                '<div class="pr-help">Klik tabung atau geser slider di bawah untuk simulasi skor UTBK secara langsung</div>' +
              '</div>' +
              '<span class="pr-tag ' + (hasUtbk ? snbtEval.tone : '') + '" style="font-size:12px;padding:6px 12px;">' +
                (hasUtbk ? ('Skor Kamu: ' + fmt(rawUtbk) + ' · ' + snbtEval.label) : ('Acuan Rataan 2026: ' + fmt(p.a26))) +
              '</span>' +
            '</div>' +
            '<div class="pr-tube-shell" id="prScoreTube" data-min="' + tubeMin + '" data-max="' + tubeMax + '" title="Klik untuk menguji skor UTBK">' +
              '<div class="pr-tube-safe" style="left:' + toPct(p.safeLow) + '%;width:' + Math.max(2, toPct(p.safeHigh) - toPct(p.safeLow)) + '%;"></div>' +
              '<div class="pr-tube-fill' + (fillPct > 97 ? ' full' : '') + '" style="width:' + fillPct + '%;background-color:' + fillCol + ';opacity:' + (hasUtbk ? '0.84' : '0.48') + ';"></div>' +
              '<div class="pr-tube-gloss"></div>' +
              '<div class="pr-tube-tick" style="left:' + toPct(p.mn) + '%;background:var(--pr-navy);opacity:0.55;"></div>' +
              '<div class="pr-tube-tick" style="left:' + toPct(p.a26) + '%;background:var(--pr-blue-dark);"></div>' +
              '<div class="pr-tube-tick" style="left:' + toPct(p.mx) + '%;background:var(--pr-navy-soft);opacity:0.65;"></div>' +
              '<div class="pr-tube-bubble" style="left:' + Math.max(14, Math.min(86, fillPct)) + '%;">' + fmt(activeVal) + '</div>' +
            '</div>' +
            '<div class="pr-slider-row">' +
              '<span class="pr-slider-bound">' + tubeMin + '</span>' +
              '<input type="range" id="prTubeSlider" min="' + tubeMin + '" max="' + tubeMax + '" step="0.5" value="' + activeVal + '" aria-label="Simulasi Skor UTBK">' +
              '<span class="pr-slider-bound">' + tubeMax + '</span>' +
            '</div>' +
            '<div class="pr-legend">' + markers.map(function (m) { return '<span>' + m.html + '</span>'; }).join('') + '</div>' +
          '</div>' +

          (snbtEval ?
            '<div class="pr-eval-card ' + snbtEval.tone + '" style="margin-top:18px;">' +
              '<div class="pr-eval-top"><span class="pr-box-tag">Hasil Prediksi Jalur SNBT</span><span class="pr-eval-pill">' + snbtEval.label + '</span></div>' +
              '<p class="pr-eval-desc">' + snbtEval.desc + '</p>' +
            '</div>' : '') +

          subtesDiagHtml +
          altHtml +

          '<div class="pr-quote-box" style="margin-top:18px;">' +
            '<div class="pr-quote-ico">' + AWARD_SVG + '</div>' +
            '<div>' +
              '<div class="pr-box-tag">Pesan untuk Calon Mahasiswa UNESA</div>' +
              '<div class="pr-quote-text">&ldquo;' + activeQuote + '&rdquo;</div>' +
            '</div>' +
          '</div>' +

          '<div class="pr-method" style="margin-top:16px;">' +
            '<div><strong>Catatan Referensi Awal:</strong> Seluruh hasil prediksi hanya <strong>bersifat sebagai referensi awal</strong> berbasis data resmi <strong>admisi.unesa.ac.id</strong>. Lihat penjabaran rumus lengkap atau kirim saran pembaruan di tab <button type="button" class="pr-link-btn" data-switch-tab="ref">Referensi &amp; Masukan</button>.</div>' +
          '</div>' +
        '</div>';

      var slider = document.getElementById('prTubeSlider');
      var tube = document.getElementById('prScoreTube');
      if (slider) {
        slider.addEventListener('input', function () {
          if (snbtInputMode !== 'fast') setSnbtMode('fast');
          utbkEl.value = slider.value;
          renderOutput();
        });
      }
      if (tube) {
        tube.addEventListener('click', function (e) {
          var rect = tube.getBoundingClientRect();
          var ratio = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
          var mn = parseFloat(tube.getAttribute('data-min'));
          var mx = parseFloat(tube.getAttribute('data-max'));
          if (snbtInputMode !== 'fast') setSnbtMode('fast');
          utbkEl.value = Math.round((mn + ratio * (mx - mn)) * 2) / 2;
          renderOutput();
        });
      }
    } else {
      var th = getSnbpThresholds(p);
      var snbpEval = hasRapor
        ? evalSnbp2027(raporVal, m1Val, m2Val, tkaVal, parseInt(prestasiEl.value, 10), akredEl.value, p)
        : null;

      var sMin = 72;
      var sMax = 100;
      var toSnbpPct = function (v) { return Math.max(0, Math.min(100, ((v - sMin) / (sMax - sMin)) * 100)); };
      var activeIdx = snbpEval ? snbpEval.idx : th.tComp;
      var sFillPct = toSnbpPct(activeIdx);
      var sFillCol = snbpEval ? snbpEval.fill : 'var(--pr-blue)';
      var safeTop = Math.min(98.5, Math.round((th.tStrong + 3.0) * 10) / 10);

      var snbpQuote = snbpEval
        ? snbpEval.quote
        : 'Masukkan rata-rata rapor Semester 1-5 beserta nilai Mata Pelajaran Pendukung dan skor TKA (opsional) di atas untuk melihat analisis bobot 50:50 pada prodi ini.';

      outputEl.innerHTML =
        '<div class="pr-panel">' +
          headerHtml +
          '<div class="pr-grid-3" style="margin-bottom:16px;">' +
            '<div class="pr-metric">' +
              '<div class="pr-metric-lbl">Mapel Pendukung (Kepmen 102/2025)</div>' +
              '<div class="pr-metric-val" style="font-size:19px;color:var(--pr-blue-dark);margin-top:6px;">' + p.mapel.join(' &amp; ') + '</div>' +
              '<div class="pr-metric-sub">' + (snbpSchoolMode === 'smk' ? 'SMK/MAK: Dasar Keahlian &amp; PKK selaras rumpun' : 'Bobot Komponen 2 hingga maks. 50%') + '</div>' +
            '</div>' +
            '<div class="pr-metric safe">' +
              '<div class="pr-metric-lbl">Estimasi Indeks Rapor Aman</div>' +
              '<div class="pr-metric-val">' + fmt(th.tComp) + ' - ' + fmt(th.tStrong) + '</div>' +
              '<div class="pr-metric-sub">Acuan indikatif rasio SNBP 1 : ' + fmt(th.ratio) + '</div>' +
            '</div>' +
            '<div class="pr-metric">' +
              '<div class="pr-metric-lbl">Validator Wajib SNBP</div>' +
              '<div class="pr-metric-val" style="font-size:19px;margin-top:6px;">TKA (200 - 800)</div>' +
              '<div class="pr-metric-sub">Istimewa ≥ 725 · Validasi konsistensi rapor</div>' +
            '</div>' +
          '</div>' +

          '<div class="pr-tube-card">' +
            '<div class="pr-tube-top">' +
              '<div>' +
                '<div class="pr-lbl" style="margin-bottom:2px;color:var(--pr-navy);">Peta Posisi Indeks Kesiapan SNBP</div>' +
                '<div class="pr-help">Gabungan 50% Rapor Umum + 50% Mapel Pendukung beserta penyesuaian skor TKA, Prestasi &amp; Akreditasi</div>' +
              '</div>' +
              '<span class="pr-tag ' + (snbpEval ? snbpEval.tone : '') + '" style="font-size:12px;padding:6px 12px;">' +
                (snbpEval ? ('Indeks Kamu: ' + fmt(snbpEval.idx) + ' · ' + snbpEval.label) : ('Acuan Kompetitif: ' + fmt(th.tComp))) +
              '</span>' +
            '</div>' +
            '<div class="pr-tube-shell" id="prSnbpTube" data-min="' + sMin + '" data-max="' + sMax + '" title="Klik untuk simulasi cepat rata-rata rapor">' +
              '<div class="pr-tube-safe" style="left:' + toSnbpPct(th.tComp) + '%;width:' + Math.max(3, toSnbpPct(safeTop) - toSnbpPct(th.tComp)) + '%;"></div>' +
              '<div class="pr-tube-fill' + (sFillPct > 97 ? ' full' : '') + '" style="width:' + sFillPct + '%;background-color:' + sFillCol + ';opacity:' + (snbpEval ? '0.84' : '0.46') + ';"></div>' +
              '<div class="pr-tube-gloss"></div>' +
              '<div class="pr-tube-tick" style="left:' + toSnbpPct(th.tComp) + '%;background:var(--pr-blue-dark);"></div>' +
              '<div class="pr-tube-tick" style="left:' + toSnbpPct(th.tStrong) + '%;background:var(--pr-green);"></div>' +
              '<div class="pr-tube-bubble" style="left:' + Math.max(14, Math.min(86, sFillPct)) + '%;">' + fmt(activeIdx) + '</div>' +
            '</div>' +
            '<div class="pr-slider-row">' +
              '<span class="pr-slider-bound">' + sMin + '</span>' +
              '<input type="range" id="prSnbpSlider" min="' + sMin + '" max="99" step="0.1" value="' + (hasRapor ? raporVal : th.tComp) + '" aria-label="Simulasi Rata-rata Rapor SNBP">' +
              '<span class="pr-slider-bound">99</span>' +
            '</div>' +
            '<div class="pr-legend">' +
              '<span>Skala Dasar: <strong>72,00</strong></span>' +
              '<span>Batas Kompetitif: <strong style="color:var(--pr-blue-dark);">' + fmt(th.tComp) + '</strong></span>' +
              '<span>Target Kuat SNBP: <strong style="color:var(--pr-green);">≥ ' + fmt(th.tStrong) + '</strong></span>' +
              '<span>Skala Maks: <strong>100</strong></span>' +
            '</div>' +
          '</div>' +

          (snbpEval ?
            '<div class="pr-eval-card ' + snbpEval.tone + '" style="margin-top:18px;">' +
              '<div class="pr-eval-top">' +
                '<span class="pr-box-tag">Hasil Simulasi &amp; Diagnosis SNBP (50:50 + TKA)</span>' +
                '<span class="pr-eval-pill">' + snbpEval.label + '</span>' +
              '</div>' +
              '<p class="pr-eval-desc">' + snbpEval.desc + '</p>' +
              '<ul class="pr-diag-list">' +
                snbpEval.diags.map(function (d) { return '<li>' + SHIELD_SVG + '<span>' + d + '</span></li>'; }).join('') +
              '</ul>' +
            '</div>' : '') +

          '<div class="pr-quote-box" style="margin-top:18px;">' +
            '<div class="pr-quote-ico">' + AWARD_SVG + '</div>' +
            '<div>' +
              '<div class="pr-box-tag">Pesan untuk Calon Mahasiswa UNESA</div>' +
              '<div class="pr-quote-text">&ldquo;' + snbpQuote + '&rdquo;</div>' +
            '</div>' +
          '</div>' +

          '<div class="pr-method" style="margin-top:16px;">' +
            '<div><strong>Catatan Referensi Awal:</strong> Indeks kesiapan SNBP hanya <strong>bersifat sebagai referensi awal</strong> berdasarkan bobot 50:50, Kepmendikdasmen No. 102/M/2025, dan TKA skala 200 - 800. Lihat rincian rumus lengkap atau kirim saran di tab <button type="button" class="pr-link-btn" data-switch-tab="ref">Referensi &amp; Masukan</button>.</div>' +
          '</div>' +
        '</div>';

      var snbpSlider = document.getElementById('prSnbpSlider');
      var snbpTube = document.getElementById('prSnbpTube');
      if (snbpSlider) {
        snbpSlider.addEventListener('input', function () {
          raporEl.value = snbpSlider.value;
          renderOutput();
        });
      }
      if (snbpTube) {
        snbpTube.addEventListener('click', function (e) {
          var rect = snbpTube.getBoundingClientRect();
          var ratio = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
          var picked = Math.round((sMin + ratio * (99 - sMin)) * 10) / 10;
          raporEl.value = picked;
          renderOutput();
        });
      }
    }

    outputEl.querySelectorAll('button[data-switch-tab]').forEach(function (b) {
      b.addEventListener('click', function () { setTab(b.getAttribute('data-switch-tab')); });
    });
    outputEl.querySelectorAll('button[data-alt]').forEach(function (b) {
      b.addEventListener('click', function () { selectProdi(b.getAttribute('data-alt')); });
    });
  }

  // Feedback category chips & AJAX submit (mirrors POST /kontak -> formatr.unesa@gmail.com)
  var fbCatInp = document.getElementById('prFbCategory');
  document.querySelectorAll('#prFbCats button[data-cat]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('#prFbCats button[data-cat]').forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      fbCatInp.value = btn.getAttribute('data-cat');
    });
  });

  var fbForm = document.getElementById('prFeedbackForm');
  var fbSubmit = document.getElementById('prFbSubmit');
  var fbStatus = document.getElementById('prFbStatus');

  if (fbForm) {
    fbForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var nama = document.getElementById('prFbNama').value.trim();
      var email = document.getElementById('prFbEmail').value.trim();
      var pesanRaw = document.getElementById('prFbPesan').value.trim();
      var cat = fbCatInp.value || 'Masukan Umum';

      if (!nama || !email || email.indexOf('@') === -1 || !pesanRaw) {
        fbStatus.className = 'pr-fb-status show err';
        fbStatus.textContent = 'Mohon lengkapi nama, alamat email yang valid, dan isi masukan terlebih dahulu.';
        return;
      }

      var taggedPesan = '[Masukan Web Prediksi UNESA 2027 · ' + cat + ']\n' + pesanRaw;

      // Local offline preview fallback (when opened directly via file:// without Laravel CSRF session)
      if (fbForm.getAttribute('data-standalone') === '1' && window.location.protocol === 'file:') {
        var subject = encodeURIComponent('[Masukan Prediksi UNESA 2027] ' + cat + ' - ' + nama);
        var body = encodeURIComponent('Nama: ' + nama + '\nEmail: ' + email + '\nKategori: ' + cat + '\n\n' + pesanRaw);
        fbStatus.className = 'pr-fb-status show info';
        fbStatus.innerHTML = 'Mode pratinjau lokal: saat terpasang di Laravel <strong>formatrunesa.my.id</strong>, formulir ini mengirim otomatis ke <code>POST /kontak</code> (formatr.unesa@gmail.com). <a href="mailto:formatr.unesa@gmail.com?subject=' + subject + '&body=' + body + '" style="text-decoration:underline;font-weight:800;">Klik di sini untuk mengirim via aplikasi email</a>.';
        return;
      }

      fbSubmit.disabled = true;
      fbStatus.className = 'pr-fb-status show info';
      fbStatus.textContent = 'Mengirim masukan ke admin FORMAT-R UNESA...';

      var fd = new FormData(fbForm);
      fd.set('pesan', taggedPesan);

      fetch(fbForm.action, {
        method: 'POST',
        body: fd,
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        }
      })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (data && data.success) {
          fbStatus.className = 'pr-fb-status show ok';
          fbStatus.textContent = data.message || 'Terima kasih! Masukanmu telah terkirim ke email admin FORMAT-R UNESA.';
          fbForm.reset();
        } else {
          fbStatus.className = 'pr-fb-status show err';
          fbStatus.textContent = (data && data.message) ? data.message : 'Pengiriman gagal. Silakan coba lagi atau hubungi formatr.unesa@gmail.com.';
        }
      })
      .catch(function () {
        fbStatus.className = 'pr-fb-status show err';
        fbStatus.textContent = 'Terjadi gangguan jaringan saat mengirim masukan. Silakan coba beberapa saat lagi atau kirim langsung ke formatr.unesa@gmail.com.';
      })
      .finally(function () {
        fbSubmit.disabled = false;
      });
    });
  }

  // Presets
  document.getElementById('prPresetSnbt').addEventListener('click', function () {
    setTab('snbt');
    setSnbtMode('fast');
    utbkEl.value = '678';
    selectProdi('13831090');
  });

  document.getElementById('prPresetSubtes').addEventListener('click', function () {
    setTab('snbt');
    var sample = { PU: 635, PPU: 610, PBM: 605, PK: 645, LBI: 620, LBE: 630, PM: 618 };
    SUBTES_KEYS.forEach(function (k) { document.getElementById('prSub' + k).value = sample[k]; });
    setSnbtMode('detail');
    selectProdi('13831019');
  });

  document.getElementById('prPresetSnbp').addEventListener('click', function () {
    setTab('snbp');
    setSchoolMode('sma');
    raporEl.value = '91.4';
    mapel1El.value = '93.0';
    mapel2El.value = '89.5';
    tkaScoreEl.value = '712';
    updateTkaBadge();
    prestasiDD.setVal('2');
    akredDD.setVal('A');
    selectProdi('13831032');
  });

  document.getElementById('prPresetRec').addEventListener('click', function () {
    setTab('snbt');
    setSnbtMode('fast');
    selectProdi(null);
    utbkEl.value = '595';
    recZoneTab = 'aman';
    renderOutput();
  });

  document.getElementById('prResetBtn').addEventListener('click', function () {
    utbkEl.value = '';
    SUBTES_KEYS.forEach(function (k) { document.getElementById('prSub' + k).value = ''; });
    syncSubtesAverage();
    raporEl.value = '';
    mapel1El.value = '';
    mapel2El.value = '';
    tkaScoreEl.value = '';
    updateTkaBadge();
    prestasiDD.setVal('0');
    akredDD.setVal('A');
    selectProdi(null);
  });

  updateTkaBadge();
  selectProdi('13831090');
})();

</script>
@endsection
