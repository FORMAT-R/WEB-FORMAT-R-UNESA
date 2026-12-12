
<style>

  /* =========================================================
     FORMAT-R UNESA · Panduan Ke-UNESA-an & Soskam 2027
     Selaras visual halaman /event/* formatrunesa.my.id
     Semua selector di-scope ke .soskam-page agar aman 100%
     dengan navbar, footer, dan dark mode layout utama Laravel
     ========================================================= */
  .soskam-page {
    --sk-bg: #FBF8F1;
    --sk-card: #FFFFFF;
    --sk-card-soft: #F4F8FE;
    --sk-navy: #0B2545;
    --sk-navy-soft: #4C5A70;
    --sk-blue: #1D5DBF;
    --sk-blue-dark: #164A99;
    --sk-sky: #EAF1FC;
    --sk-sky-line: #B7CFEF;
    --sk-gold: #A87700;
    --sk-gold-bg: #FEF6E2;
    --sk-gold-line: #F1D38A;
    --sk-green: #16794F;
    --sk-green-bg: #E8F7F0;
    --sk-red: #C43B2F;
    --sk-red-bg: #FDECEB;
    --sk-line: rgba(11, 37, 69, 0.12);
    --sk-shadow: 0 18px 34px -22px rgba(11, 37, 69, 0.28);

    background: var(--sk-bg);
    color: var(--sk-navy);
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    line-height: 1.62;
    overflow-x: clip;
  }

  /* Dukungan penuh Dark Mode bawaan formatrunesa.my.id (body.dark) */
  body.dark .soskam-page {
    --sk-bg: #0A1A30;
    --sk-card: #10233F;
    --sk-card-soft: #142B4D;
    --sk-navy: #EAF1FC;
    --sk-navy-soft: #AFC0DA;
    --sk-blue: #4E8FE0;
    --sk-blue-dark: #8DBBF0;
    --sk-sky: #122B52;
    --sk-sky-line: rgba(183, 207, 239, 0.28);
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
    font-family: 'Sora', sans-serif;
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
      radial-gradient(ellipse 900px 500px at 15% 0%, rgba(29, 93, 191, 0.16), transparent 60%),
      radial-gradient(ellipse 700px 500px at 100% 10%, rgba(22, 74, 153, 0.14), transparent 55%),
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
      linear-gradient(150deg, #4E8FE0 0%, #164A99 54%, #0B2545 100%);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 24px 28px 26px;
    box-shadow: 0 30px 60px -28px rgba(11, 37, 69, 0.42);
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
    background: rgba(11, 37, 69, 0.62);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.18);
    padding: 7px 14px 7px 9px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 700;
    color: #EAF1FC;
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
    background: #0B2545;
    color: #EAF1FC;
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
    color: #C2D8F3;
    font-weight: 800;
    margin-bottom: 8px;
  }
  .soskam-page .sk-banner-cap .sk-ti {
    font-family: 'Sora', sans-serif;
    font-weight: 600;
    font-size: clamp(24px, 3.2vw, 34px);
    line-height: 1.16;
    color: #FFFFFF;
    margin-bottom: 10px;
  }
  .soskam-page .sk-banner-cap .sk-sub {
    font-size: 14.5px;
    color: #DCE8F9;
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
    box-shadow: 0 6px 16px -10px rgba(11, 37, 69, 0.25);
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
    font-family: 'Inter', sans-serif;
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
    box-shadow: 0 12px 22px -12px rgba(29, 93, 191, 0.65);
  }
  .soskam-page .sk-btn-primary:hover {
    background: var(--sk-blue-dark);
    transform: translateY(-2px);
  }
  body.dark .soskam-page .sk-btn-primary {
    background: #1D5DBF;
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
    background: rgba(251, 248, 241, 0.88);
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
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
  }
  .soskam-page .sk-grid-4 {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
  }
  .soskam-page .sk-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 24px;
  }
  .soskam-page .sk-card,
  .soskam-page .sk-stat-card,
  .soskam-page .sk-time-card,
  .soskam-page .sk-fac-card,
  .soskam-page .sk-campus-card,
  .soskam-page .sk-chart-box,
  .soskam-page .sk-callout,
  .soskam-page .sk-do-card,
  .soskam-page .sk-dont-card,
  .soskam-page .sk-res-item,
  .soskam-page .sk-res-card,
  .soskam-page .sk-hist,
  .soskam-page .sk-channel-card,
  .soskam-page .sk-channel-meta > div:not(.sk-channel-ico) {
    min-width: 0;
  }
  .soskam-page .sk-channel-meta > div:not(.sk-channel-ico) { flex: 1; }
  .soskam-page .sk-channel-val,
  .soskam-page .sk-res-card h4,
  .soskam-page .sk-res-card p,
  .soskam-page .sk-hist li a,
  .soskam-page .sk-callout p,
  .soskam-page .sk-list li code,
  .soskam-page .sk-fac-name,
  .soskam-page .sk-fac-prodi li {
    overflow-wrap: anywhere;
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
    background: linear-gradient(150deg, #4E8FE0, var(--sk-blue));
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
    font-family: 'Sora', sans-serif;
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
    grid-template-columns: repeat(4, minmax(0, 1fr));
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
    font-family: 'Sora', sans-serif;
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
    font-family: 'Inter', sans-serif;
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
    background: #1D5DBF;
    border-color: #1D5DBF;
    color: #FFFFFF;
  }
  .soskam-page .sk-tab-panel { display: none; }
  .soskam-page .sk-tab-panel.active { display: block; }

  /* Faculty Cards */
  .soskam-page .sk-fac-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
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
    font-family: 'Sora', sans-serif;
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
    grid-template-columns: repeat(3, minmax(0, 1fr));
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
    box-shadow: 0 14px 26px -18px rgba(29, 93, 191, 0.35);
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
    font-family: 'Sora', sans-serif;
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
    font-family: 'Sora', sans-serif;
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
    font-family: 'Inter', sans-serif;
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
    grid-template-columns: repeat(3, minmax(0, 1fr));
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
    background: linear-gradient(155deg, #164A99 0%, #0B2545 100%);
    color: #F4F8FF;
    border-color: transparent;
  }
  .soskam-page .sk-res-card.featured h4 { color: #FFFFFF; }
  .soskam-page .sk-res-card.featured p { color: #C6D9F2; }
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
    grid-template-columns: repeat(3, minmax(0, 1fr));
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
    background: linear-gradient(155deg, #12386B 0%, #0B2545 100%);
    color: #EAF1FC;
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
    color: #C2D8F3;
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
    background: #0B2545;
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
  @media (min-width: 641px) {
    .soskam-page .sk-fac-toggle { display: none; }
  }
  @media (max-width: 1024px) {
    .soskam-page .sk-grid-4,
    .soskam-page .sk-timeline,
    .soskam-page .sk-fac-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .soskam-page .sk-grid-3,
    .soskam-page .sk-campus-grid,
    .soskam-page .sk-res-grid,
    .soskam-page .sk-channel-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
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
    .soskam-page .sk-hero { padding: 22px 0 42px; }
    .soskam-page .sk-banner { min-height: 220px; padding: 18px 16px 20px; border-radius: 20px; margin-bottom: 28px; }
    .soskam-page .sk-banner-cap { padding-top: 20px; }
    .soskam-page .sk-banner-cap .sk-ti { font-size: clamp(21px, 5.5vw, 34px); }
    .soskam-page .sk-banner-watermark { display: none; }
    .soskam-page .sk-hero-copy h1 { font-size: clamp(26px, 6.8vw, 44px); }
    .soskam-page .sk-actions {
      flex-direction: column;
      align-items: stretch;
    }
    .soskam-page .sk-actions .sk-btn {
      width: 100%;
      justify-content: center;
    }
    .soskam-page .sk-subnav-wrap {
      top: 70px;
      z-index: 29;
      padding: 10px 0;
    }
    .soskam-page .sk-section {
      padding: 48px 0;
      scroll-margin-top: 132px;
    }
    .soskam-page .sk-tabs {
      flex-wrap: nowrap;
      justify-content: flex-start;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      scrollbar-width: none;
      margin: 0 -18px 24px;
      padding: 2px 18px 6px;
    }
    .soskam-page .sk-tabs::-webkit-scrollbar { display: none; }
    .soskam-page .sk-tab-btn {
      flex: none;
      white-space: nowrap;
      padding: 8px 15px;
      font-size: 13px;
    }
    .soskam-page .sk-fac-prodi.has-toggle:not(.is-open) ul { display: none; }
    .soskam-page .sk-fac-prodi-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }
    .soskam-page .sk-fac-toggle {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 10px;
      border-radius: 999px;
      border: 1px solid var(--sk-sky-line);
      background: var(--sk-card-soft);
      color: var(--sk-blue-dark);
      font-family: 'Inter', sans-serif;
      font-size: 11.5px;
      font-weight: 700;
      cursor: pointer;
      flex: none;
    }
    .soskam-page .sk-fac-toggle svg { transition: transform 0.2s ease; }
    .soskam-page .sk-fac-prodi.is-open .sk-fac-toggle svg { transform: rotate(180deg); }
    .soskam-page .sk-grid-4,
    .soskam-page .sk-grid-3,
    .soskam-page .sk-timeline,
    .soskam-page .sk-fac-grid,
    .soskam-page .sk-campus-grid,
    .soskam-page .sk-res-grid,
    .soskam-page .sk-channel-grid {
      grid-template-columns: 1fr;
    }
    .soskam-page .sk-card,
    .soskam-page .sk-stat-card,
    .soskam-page .sk-time-card,
    .soskam-page .sk-do-card,
    .soskam-page .sk-dont-card {
      padding: 20px 18px;
    }
    .soskam-page .sk-chart-box { padding: 20px 16px; }
    .soskam-page .sk-callout {
      padding: 18px 16px;
      gap: 14px;
    }
    .soskam-page .sk-callout .sk-btn {
      width: 100%;
      justify-content: center;
    }
    .soskam-page .sk-bar-row {
      grid-template-columns: 1fr 64px;
      gap: 6px 10px;
    }
    .soskam-page .sk-bar-track {
      grid-column: 1 / -1;
      order: 3;
    }
    .soskam-page .sk-info-list { padding: 18px 16px; }
    .soskam-page .sk-info-text {
      flex-direction: column;
      gap: 2px;
    }
    .soskam-page .sk-info-text .sk-lbl { min-width: 0; }
    .soskam-page .sk-faq-q {
      padding: 15px 16px;
      font-size: 15px;
      gap: 10px;
    }
    .soskam-page .sk-faq-num {
      width: 28px;
      height: 28px;
      font-size: 11.5px;
      margin-right: 10px;
    }
    .soskam-page .sk-faq-a {
      padding: 0 16px 16px 16px;
      font-size: 13.8px;
    }
    .soskam-page .sk-cta-strip { padding: 32px 20px; border-radius: 22px; }
    .soskam-page .sk-table-wrap {
      background: transparent;
      border: none;
      border-radius: 0;
      overflow: visible;
    }
    .soskam-page .sk-table,
    .soskam-page .sk-table tbody,
    .soskam-page .sk-table tr,
    .soskam-page .sk-table td {
      display: block;
      width: 100%;
    }
    .soskam-page .sk-table thead { display: none; }
    .soskam-page .sk-table tr {
      background: var(--sk-card);
      border: 1px solid var(--sk-line);
      border-radius: 18px;
      padding: 16px;
      margin-bottom: 12px;
    }
    .soskam-page .sk-table tr:last-child { margin-bottom: 0; }
    .soskam-page .sk-table td {
      border-top: none;
      padding: 0;
      font-size: 13.5px;
    }
    .soskam-page .sk-table td:first-child {
      width: 100%;
      font-size: 15.5px;
      font-weight: 800;
      padding-bottom: 10px;
      margin-bottom: 10px;
      border-bottom: 1px solid var(--sk-line);
    }
    .soskam-page .sk-table td[data-label] + td[data-label] {
      margin-top: 10px;
      padding-top: 10px;
      border-top: 1px dashed var(--sk-line);
    }
    .soskam-page .sk-table td[data-label]::before {
      content: attr(data-label);
      display: block;
      font-size: 10.5px;
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--sk-blue-dark);
      margin-bottom: 3px;
    }
    .soskam-page .sk-toast {
      left: 16px;
      right: 16px;
      bottom: 16px;
      justify-content: center;
    }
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
  .soskam-page .sk-fac-prodi { font-size: 12px; line-height: 1.45; color: var(--sk-navy-soft); margin-top: 8px; }
  .soskam-page .sk-fac-prodi b { color: var(--sk-blue-dark); }
  .soskam-page .sk-fac-prodi ul { margin: 4px 0 0; padding-left: 15px; list-style: disc; }
  .soskam-page .sk-fac-prodi li { margin: 1px 0; }
  /* Filter Magetan: cukup tampilkan prodi yang dibuka di Kampus 5 */
  .soskam-page #skFacGrid[data-aktif="magetan"] .sk-fac-prodi { display: none; }
</style>
@include('info-kampus._gold')
