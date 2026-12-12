@extends('layouts.app')

@section('title', 'Panduan Soskam 2027 | FORMAT-R UNESA')

@section('content')
@include('info-kampus._head')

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
          <div class="sk-ti">Ke-<span class="ik-gold">UNESA</span>-an &amp; Playbook Sosialisasi Kampus (SOSKAM) 2027</div>
          <p class="sk-sub">Pusat informasi ringkas, faktual, dan siap buka di ponsel bagi rekan-rekan FORMAT-R saat turun ke SMA/SMK/MA serta Expo Campus Kabupaten Tuban.</p>
        </div>
      </div>

      <div class="sk-hero-grid">
        <div class="sk-hero-copy">
          <div class="sk-credit-pill">
            <svg width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 16 L4 4.87 A2.83 2.83 0 0 1 6.75 2 L15 2 A1.03 1.03 0 0 1 16 3.04 L16 14 L6 14 A2.06 2.06 0 0 0 4 16 Z"/><path d="M16 14 L16 17 A1.03 1.03 0 0 1 15 18 L6 18 A2.06 2.06 0 0 1 4 16"/><path d="M7.5 8.26 L8.46 9.26 C8.89 9.71 9.60 9.71 10.03 9.26 L13 6.17"/></svg>
            <span>Materi Pembekalan Soskam 2027 · FORMAT-R UNESA</span>
          </div>
          <h1>Panduan <span style="white-space:nowrap">Ke-<span class="ik-gold">UNESA</span>-an</span> &amp; <em>Soskam 2027</em></h1>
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
            <a href="{{ route('info-kampus.prediksi') }}" class="sk-btn sk-btn-ghost"><span>Cek Peluang &amp; Prediksi</span></a>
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
        <a href="#peta-misi">Peta Misi</a>
        <a href="#mindset-formatr">Mindset &amp; FORMAT-R</a>
        <a href="#taktik-soskam">Playbook Soskam</a>
        <a href="#faq-maut">5 FAQ Maut</a>
        <a href="#pustaka-resmi">Materi</a>
      </div>
    </div>
  </div>

  <section class="sk-section" id="peta-misi">
    <div class="sk-wrap">
      <div class="sk-head">
        <span class="sk-eyebrow">Amunisi Delegasi</span>
        <h2>Peta Misi Soskam</h2>
        <p>Tiga bekal utama delegasi FORMAT-R sebelum turun ke sekolah asal.</p>
      </div>

      <div class="sk-grid-3" style="margin-bottom:40px;">
        <div class="sk-card">
          <div class="sk-card-icon"><svg width="22" height="22" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 16 L4 4.75 A2.83 2.83 0 0 1 6.75 2 L15 2 A1.03 1.03 0 0 1 16 3 L16 14 L6 14 A2.06 2.06 0 0 0 4 16 Z"/><path d="M16 14 L16 17 A1.03 1.03 0 0 1 15 18 L6 18 A2.06 2.06 0 0 1 4 16"/><path d="M8 6 L12.5 6"/></svg></div>
          <span class="sk-tag" style="margin-bottom:8px;">01 · Amunisi</span>
          <h3>Ke-<span class="ik-gold">UNESA</span>-an Terbaru</h3>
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
    </div>
  </section>

  <!-- ===== SECTION 4: UPGRADE MINDSET & FORMAT-R ===== -->
  <section class="sk-section sk-section-alt" id="mindset-formatr">
    <div class="sk-wrap">
      <div class="sk-head">
        <div class="sk-divider"><div class="sk-stem"></div><svg width="22" height="22" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.76 2.69 C9.49 2.21 10.50 2.21 11.23 2.69 C12.52 3.54 13.75 4.08 14.92 4.24 A2.13 2.13 0 0 1 17 6.37 L17 10 C17 13.84 14.36 16.4 11.23 17.84 C10.44 18.21 9.55 18.21 8.76 17.84 C5.63 16.4 3 13.84 3 10 L3 6.37 A2.13 2.13 0 0 1 5.07 4.24 C6.24 4.08 7.48 3.54 8.76 2.69 Z"/><path d="M7.2 10 L8.27 11.02 C8.76 11.49 9.55 11.49 10.04 11.02 L12.8 8.4"/></svg><div class="sk-stem"></div></div>
        <span class="sk-eyebrow">Karakter Mahasiswa &amp; Kebersamaan</span>
        <h2>Upgrade Mindset &amp; Peran FORMAT-R <span class="ik-gold">UNESA</span></h2>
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
              <td data-label="Pola Lama (Siswa SMA)">Menunggu jadwal dan diingatkan guru setiap saat</td>
              <td data-label="Mindset Baru (Civitas Akademika UNESA)">Inisiatif mandiri, atur SKS, aktif diskusi, dan manajemen waktu</td>
            </tr>
            <tr>
              <td>Lingkungan Hidup</td>
              <td data-label="Pola Lama (Siswa SMA)">Berada di zona nyaman rumah dan lingkaran lama</td>
              <td data-label="Mindset Baru (Civitas Akademika UNESA)">Mandiri di perantauan, adaptif, dan membangun relasi positif lintas daerah</td>
            </tr>
            <tr>
              <td>Peran &amp; Kontribusi</td>
              <td data-label="Pola Lama (Siswa SMA)">Sekadar penonton kegiatan sekolah</td>
              <td data-label="Mindset Baru (Civitas Akademika UNESA)">Aktif berkarya, berorganisasi, dan menjaga nama baik almamater UNESA</td>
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
          <p style="font-family:'Sora', sans-serif;font-size:16.5px;color:var(--sk-navy);margin-top:4px;">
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

  <section class="sk-section" id="pustaka-resmi">
    <div class="sk-wrap">
      <div class="sk-head">
        <span class="sk-eyebrow">Materi Delegasi</span>
        <h2>Slide &amp; Materi Soskam</h2>
        <p>Materi pembekalan terbaru beserta riwayat versinya.</p>
      </div>

      @include('info-kampus._materials')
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
        <h2>&ldquo;Kalian bukan lagi sekadar mahasiswa baru, tapi kalian adalah wajah <span class="ik-gold">UNESA</span> dan kebanggaan Ronggolawe di sekolah asal kalian.&rdquo;</h2>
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


@include('info-kampus._toast')
</div>

@include('info-kampus._script')
@endsection
