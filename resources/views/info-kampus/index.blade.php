@extends('layouts.app')

@section('title', 'Informasi Kampus UNESA | FORMAT-R UNESA')

@section('content')
@include('info-kampus._head')

<div class="soskam-page" id="soskamTop">
  <section class="sk-hero">
    <div class="sk-wrap">
      @include('info-kampus._tabs', ['active' => 'kampus'])

      <div class="sk-hero-grid" style="grid-template-columns:1fr;">
        <div class="sk-hero-copy">
          <h1>Informasi Kampus <em><span class="ik-gold">UNESA</span></em></h1>
          <p class="sk-lede">
            Profil Universitas Negeri Surabaya, daftar fakultas dan lokasi kampus, jalur masuk SPMB, serta brosur dan kanal resmi dalam satu tempat.
          </p>
          <div class="sk-actions">
            <a href="{{ route('info-kampus.prediksi') }}" class="sk-btn sk-btn-primary"><span>Cek Peluang &amp; Prediksi</span></a>
            <button type="button" class="sk-btn sk-btn-ghost" id="skShareBtn"><span>Salin Link Halaman</span></button>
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
        <a href="#pustaka-resmi">Brosur &amp; Link Resmi</a>
      </div>
    </div>
  </div>

  <!-- ===== SECTION 1: PETA MISI & PROFIL UNESA ===== -->
  <section class="sk-section" id="profil-unesa">
    <div class="sk-wrap">
      <div class="sk-head">
        <div class="sk-divider"><div class="sk-stem"></div><svg width="22" height="22" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 16 L4 4.87 A2.83 2.83 0 0 1 6.75 2 L15 2 A1.03 1.03 0 0 1 16 3.04 L16 14 L6 14 A2.06 2.06 0 0 0 4 16 Z"/><path d="M16 14 L16 17 A1.03 1.03 0 0 1 15 18 L6 18 A2.06 2.06 0 0 1 4 16"/><path d="M7.5 8.26 L8.46 9.26 C8.89 9.71 9.60 9.71 10.03 9.26 L13 6.17"/></svg><div class="sk-stem"></div></div>
        <span class="sk-eyebrow">Mengenal Kampus</span>
        <h2><span class="ik-gold">UNESA</span> dalam 60 Detik</h2>
        <p>Profil singkat Universitas Negeri Surabaya: perjalanan transformasi dan program unggulannya.</p>
      </div>

      <h3 class="sk-serif" style="font-size:22px;margin-bottom:16px;">Linimasa Transformasi <span class="ik-gold">UNESA</span></h3>
      <div class="sk-timeline">
        <div class="sk-time-card">
          <span class="sk-year">1964</span>
          <h4>Lahir: IKIP Surabaya</h4>
          <p>Berdiri 19 Desember 1964 sebagai kampus pencetak tenaga pendidik unggulan di Jawa Timur.</p>
        </div>
        <div class="sk-time-card">
          <span class="sk-year">1999</span>
          <h4>Menjadi <span class="ik-gold">UNESA</span></h4>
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
        <h2>12 Fakultas &amp; 5 Lokasi Kampus <span class="ik-gold">UNESA</span></h2>
        <p>Filter berdasarkan lokasi kampus untuk mengecek cepat posisi fakultas incaranmu. Kartu bertanda emas adalah fakultas baru.</p>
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
            <div class="sk-fac-prodi"><b>5 prodi S1</b><ul><li>Kedokteran</li><li>Fisioterapi</li><li>Kebidanan</li><li>Keperawatan</li><li>Kedokteran Gigi</li></ul></div>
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
            <div class="sk-fac-prodi"><b>1 prodi S1</b><ul><li>Ilmu Hukum</li></ul></div>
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
            <div class="sk-fac-prodi"><b>1 prodi S1</b><ul><li>Psikologi</li></ul></div>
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
            <div class="sk-fac-prodi"><b>5 prodi S1</b><ul><li>Akuakultur</li><li>Biosains Hewan</li><li>Agribisnis Digital</li><li>Teknologi Pangan dan Hasil Pertanian</li><li>Bioteknologi</li></ul></div>
            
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
            <div class="sk-fac-prodi"><b>17 prodi S1</b><ul><li>Pendidikan Teknik Elektro</li><li>Pendidikan Teknik Mesin</li><li>Pendidikan Teknik Bangunan</li><li>Teknik Sipil</li><li>Pendidikan Teknologi Informasi</li><li>Teknik Elektro</li><li>Teknik Mesin</li><li>Sistem Informasi</li><li>Teknik Informatika</li><li>Pendidikan Tata Rias</li><li>Pendidikan Tata Boga</li><li>Pendidikan Tata Busana</li><li>Perencanaan Wilayah dan Kota</li><li>Pariwisata</li><li>Pendidikan Vokasional Teknologi Otomotif</li><li>Pertambangan</li><li>Metalurgi</li></ul></div>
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
            <div class="sk-fac-prodi"><b>13 prodi S1</b><ul><li>Pendidikan Matematika</li><li>Pendidikan Fisika</li><li>Pendidikan Kimia</li><li>Pendidikan Biologi</li><li>Matematika</li><li>Fisika</li><li>Kimia</li><li>Biologi</li><li>Pendidikan IPA</li><li>Sains Data</li><li>Sains Aktuaria</li><li>Kecerdasan Artifisial</li><li>Geofisika</li></ul></div>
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
            <div class="sk-fac-prodi"><b>9 prodi S1</b><ul><li>Pendidikan Ekonomi</li><li>Manajemen</li><li>Akuntansi</li><li>Pendidikan Akuntansi</li><li>Pendidikan Bisnis</li><li>Pendidikan Administrasi Perkantoran</li><li>Ekonomi Islam</li><li>Ekonomi</li><li>Bisnis Digital</li></ul></div>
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
            <div class="sk-fac-prodi"><b>10 prodi S1</b><ul><li>Pendidikan Pancasila dan Kewarganegaraan</li><li>Pendidikan Geografi</li><li>Pendidikan Sejarah</li><li>Sosiologi</li><li>Ilmu Administrasi Negara</li><li>Ilmu Komunikasi</li><li>Pendidikan IPS</li><li>Ilmu Politik</li><li>Hubungan Internasional</li><li>Sains Informasi Geografi</li></ul></div>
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
            <div class="sk-fac-prodi"><b>7 prodi S1</b><ul><li>Bimbingan dan Konseling</li><li>Teknologi Pendidikan</li><li>Pendidikan Luar Sekolah</li><li>Pendidikan Luar Biasa</li><li>Pendidikan Guru Sekolah Dasar</li><li>PG Pendidikan Anak Usia Dini</li><li>Manajemen Pendidikan</li></ul></div>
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
            <div class="sk-fac-prodi"><b>15 prodi S1</b><ul><li>Pendidikan Bahasa dan Sastra Indonesia</li><li>Pendidikan Bahasa Inggris</li><li>Pendidikan Bahasa Jerman</li><li>Pendidikan Bahasa Jepang</li><li>Pendidikan Bahasa dan Sastra Jawa</li><li>Pendidikan Seni Rupa</li><li>Pendidikan Seni Drama, Tari, dan Musik</li><li>Sastra Indonesia</li><li>Sastra Inggris</li><li>Sastra Jerman</li><li>Pendidikan Bahasa Mandarin</li><li>Musik</li><li>Desain Komunikasi Visual</li><li>Seni Rupa Murni</li><li>Film dan Animasi</li></ul></div>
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
            <div class="sk-fac-prodi"><b>6 prodi S1</b><ul><li>Ilmu Keolahragaan</li><li>Gizi</li><li>Pendidikan Jasmani, Kesehatan, dan Rekreasi</li><li>Pendidikan Kepelatihan Olahraga</li><li>Manajemen Olahraga</li><li>Masase</li></ul></div>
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
            <div class="sk-fac-prodi"><b>15 prodi D4</b><ul><li>Manajemen Informatika</li><li>Teknik Mesin</li><li>Teknik Sipil</li><li>Transportasi</li><li>Kepelatihan Olahraga</li><li>Teknik Listrik</li><li>Desain Grafis</li><li>Administrasi Negara</li><li>Tata Boga</li><li>Tata Busana</li><li>Teknologi Rekayasa Otomotif</li><li>Produksi Media</li><li>Analisis Performa Olahraga</li><li>Arsitektur Bangunan Gedung</li><li>Rekayasa Multimedia Edukasi Digital</li></ul></div>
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
          <h4>3 Program Unggulan &ldquo;Berdampak&rdquo; </h4>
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
        <p>Acuan resmi SPMB UNESA. Selalu cek jadwal dan daya tampung terbaru di <strong>admisi.unesa.ac.id</strong>.</p>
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
            <h3 style="font-size:21px;">Info Wajib Tahu: 16 Prodi <span class="ik-gold">UNESA</span> Wajib Portofolio</h3>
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
            <h4>Bonus Amunisi Expo: Golden Ticket &amp; Silver Ticket <span class="ik-gold">UNESA</span></h4>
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
              <strong>Fun Fact:</strong> S1 Keperawatan (984 peminat) dan S1 Kedokteran (767 peminat) sudah menembus Top 20 peminat UNESA, sementara Vokasi D4 makin diburu karena porsi praktik kerja yang kuat. <em>(Data acuan resmi SNBT 2025; selalu cek daya tampung terbaru 2027 di admisi.unesa.ac.id.)</em>
            </p>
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
        <span class="sk-eyebrow">Pustaka &amp; Referensi Humas UNESA</span>
        <h2>Brosur &amp; Kanal Resmi <span class="ik-gold">UNESA</span></h2>
        <p>Brosur resmi PMB/Humas UNESA dan tautan rujukan terverifikasi.</p>
      </div>

      @include('info-kampus._materials')

      <div style="margin-top:44px;margin-bottom:16px;">
        <span class="sk-eyebrow">Boleh Disimpan</span>
        <h3 class="sk-serif" style="font-size:24px;">Kanal Resmi Admisi <span class="ik-gold">UNESA</span> &amp; FORMAT-R</h3>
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


@include('info-kampus._toast')
</div>

@include('info-kampus._script')
@endsection
