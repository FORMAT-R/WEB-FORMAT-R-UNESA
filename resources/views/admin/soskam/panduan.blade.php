@extends('admin.layouts.app')

@section('title', 'Panduan Update Soskam')

@php
    $card = 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-sm';
    $h2 = 'text-lg font-bold text-gray-900 dark:text-white';
    $p = 'text-sm text-gray-600 dark:text-gray-300 leading-relaxed';
    $code = 'px-1.5 py-0.5 rounded bg-gray-100 dark:bg-gray-700 text-xs font-mono text-gray-800 dark:text-gray-200';
    $th = 'px-4 py-2 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400';
    $td = 'px-4 py-2.5 align-top text-sm text-gray-700 dark:text-gray-300';
@endphp

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.soskam-materi.index') }}" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-xl transition-colors" title="Kembali">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Panduan Update Halaman Soskam</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Untuk pengurus berikutnya: apa yang diubah lewat admin, dan apa yang harus diubah lewat kode.</p>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="{{ $card }} p-6 space-y-4">
        <h2 class="{{ $h2 }}">Ringkasan: mana lewat admin, mana lewat kode</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead>
                    <tr><th class="{{ $th }}">Bagian halaman Info Kampus</th><th class="{{ $th }}">Cara update</th><th class="{{ $th }}">Kapan</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <tr>
                        <td class="{{ $td }}">Slide, brosur, PPT, folder, tautan (bagian <strong>Pustaka Materi</strong>) dan tombol "Buka Slide" di atas halaman</td>
                        <td class="{{ $td }}"><span class="text-green-700 dark:text-green-400 font-semibold">Panel admin ini</span> (menu Materi Soskam), tanpa kode</td>
                        <td class="{{ $td }}">Tiap ada materi baru / tiap tahun</td>
                    </tr>
                    <tr>
                        <td class="{{ $td }}">Teks tahun ("Soskam 2027"), jalur masuk, grafik keketatan prodi, fakultas &amp; kampus, FAQ, strategi lapangan, kontak</td>
                        <td class="{{ $td }}"><span class="text-amber-700 dark:text-amber-400 font-semibold">Edit file kode</span> (lihat Bagian B)</td>
                        <td class="{{ $td }}">Tiap tahun ajaran baru</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-200 text-sm rounded-xl px-4 py-3">
            <strong>Aturan emas:</strong> jangan menebak angka, jadwal, atau daya tampung. Selalu ambil dari sumber resmi (Bagian D).
        </div>
    </div>

    {{-- BAGIAN A --}}
    <div class="{{ $card }} p-6 space-y-5">
        <h2 class="{{ $h2 }}">A. Update materi lewat admin (tanpa kode)</h2>

        <div>
            <h3 class="font-semibold text-gray-900 dark:text-white mb-2">A1. Cara kerja riwayat versi</h3>
            <ul class="{{ $p }} list-disc pl-5 space-y-1">
                <li>Materi dengan <strong>judul yang sama persis</strong> dianggap satu <strong>seri</strong>.</li>
                <li>Dalam satu seri, <strong>tahun tertinggi</strong> otomatis menjadi <strong>"Terbaru"</strong> dan tampil di kartu.</li>
                <li>Tahun yang lebih lama masuk ke tombol <strong>"Riwayat versi"</strong> (menampilkan tahun dan tanggal unggah), jadi pengunjung tahu mana yang terbaru.</li>
                <li><strong>Jangan mengubah judul</strong> saat membuat versi baru. Judul beda berarti dianggap seri baru, bukan riwayat.</li>
            </ul>
        </div>

        <div>
            <h3 class="font-semibold text-gray-900 dark:text-white mb-2">A2. Mengunggah versi baru (kasus paling sering)</h3>
            <ol class="{{ $p }} list-decimal pl-5 space-y-1">
                <li>Buka menu <strong>Materi Soskam</strong> di sidebar.</li>
                <li>Cari seri yang mau diperbarui (misal "Slide Ke-UNESA-an &amp; TOT Soskam").</li>
                <li>Klik <strong>"+ Unggah versi baru"</strong>. Form terisi otomatis dari versi sebelumnya dan tahun naik 1.</li>
                <li>Periksa <strong>Tahun</strong>, unggah file baru, lalu klik <strong>Simpan Materi</strong>.</li>
                <li>Buka <a href="{{ route('info-kampus.index') }}" target="_blank" class="text-blue-600 dark:text-blue-400 underline">Info Kampus</a> (atau halaman Soskam, sesuai pilihan "Tampil di halaman") dan cek: kartu menampilkan tahun baru, versi lama ada di "Riwayat versi".</li>
            </ol>
        </div>

        <div>
            <h3 class="font-semibold text-gray-900 dark:text-white mb-2">A3. Menambah materi yang benar-benar baru</h3>
            <p class="{{ $p }} mb-2">Klik <strong>Tambah Materi</strong>, lalu isi:</p>
            <ul class="{{ $p }} list-disc pl-5 space-y-1">
                <li><strong>Judul</strong> dan <strong>Tahun</strong> (wajib).</li>
                <li><strong>Tampil di halaman</strong>: "Info Kampus" (untuk siswa dan umum) atau "Soskam" (materi delegasi).</li>
                <li><strong>Kategori</strong>: label kecil di kartu, misal "Resmi UNESA".</li>
                <li><strong>Deskripsi singkat</strong>.</li>
                <li><strong>Sumber materi</strong>, pilih salah satu: <strong>unggah file</strong> (PDF/PPT/PPTX/DOC/DOCX, <strong>maksimal 10 MB</strong>) atau <strong>tautan eksternal</strong> (folder Drive, Linktree, situs resmi). Jika dua-duanya diisi, file unggahan yang dipakai.</li>
            </ul>
        </div>

        <div>
            <h3 class="font-semibold text-gray-900 dark:text-white mb-2">A4. Arti setiap opsi</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead><tr><th class="{{ $th }}">Opsi</th><th class="{{ $th }}">Fungsi</th></tr></thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        <tr><td class="{{ $td }} font-semibold">Materi utama</td><td class="{{ $td }}">Seri yang dicentang menjadi tujuan tombol "Buka Slide Materi {tahun}" di atas dan bawah halaman, dan tampil sebagai kartu biru utama. Centang hanya untuk <strong>satu seri</strong>.</td></tr>
                        <tr><td class="{{ $td }} font-semibold">Tampilkan di halaman publik</td><td class="{{ $td }}">Hilangkan centang untuk menyembunyikan sementara tanpa menghapus (muncul label "Disembunyikan" di daftar).</td></tr>
                        <tr><td class="{{ $td }} font-semibold">Ubah (ikon pensil)</td><td class="{{ $td }}">Mengganti file, tautan, tahun, atau deskripsi. Mengunggah file baru menggantikan file lama.</td></tr>
                        <tr><td class="{{ $td }} font-semibold">Hapus (ikon tempat sampah)</td><td class="{{ $td }}">Menghapus entri <strong>dan file-nya dari server</strong>. Tidak bisa dibatalkan. Hapus versi lama hanya jika memang tidak perlu diarsipkan.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="bg-gray-50 dark:bg-gray-900/40 border border-gray-200 dark:border-gray-700 rounded-xl p-4">
                <h3 class="font-semibold text-gray-900 dark:text-white mb-1 text-sm">File lebih dari 10 MB?</h3>
                <p class="{{ $p }}">Kompres dulu. Ekspor ulang PDF dengan kualitas gambar lebih rendah (PowerPoint/Canva: <em>Save as PDF</em> lalu pilih ukuran minimum), atau pakai kompresor PDF. Jangan mengunggah dokumen internal yang rahasia.</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-900/40 border border-gray-200 dark:border-gray-700 rounded-xl p-4">
                <h3 class="font-semibold text-gray-900 dark:text-white mb-1 text-sm">Materi resmi UNESA</h3>
                <p class="{{ $p }}">Untuk brosur atau PPT <strong>resmi UNESA</strong>, sebaiknya pakai <strong>tautan eksternal</strong> ke sumber aslinya supaya isinya ikut pembaruan UNESA. Unggah file hanya untuk materi <strong>buatan FORMAT-R sendiri</strong>.</p>
            </div>
        </div>
    </div>

    {{-- BAGIAN B --}}
    <div class="{{ $card }} p-6 space-y-4">
        <div>
            <h2 class="{{ $h2 }}">B. Update bagian statis (edit file kode)</h2>
            <p class="{{ $p }} mt-1">Bagian ini perlu orang yang bisa mengedit kode dan melakukan deploy. Berkas ada di folder <code class="{{ $code }}">resources/views/info-kampus/</code>. Cari dengan <strong>Ctrl+F</strong> memakai <code class="{{ $code }}">id</code> section di bawah.</p>
            <ul class="{{ $p }} list-disc pl-5 mt-2 space-y-1">
                <li><code class="{{ $code }}">index.blade.php</code>: tab <strong>Kampus &amp; Jalur Masuk</strong> (profil, fakultas, kampus, jalur masuk, kanal resmi).</li>
                <li><code class="{{ $code }}">soskam.blade.php</code>: halaman <strong>Soskam</strong> di /soskam (peta misi, mindset, playbook, FAQ).</li>
                <li><code class="{{ $code }}">prediksi.blade.php</code>: tab <strong>Prediksi</strong>. Data 119 prodi tertanam di variabel <code class="{{ $code }}">RAW</code> di dalam skrip. Rentang aman dan ambang SNBP adalah <strong>estimasi</strong>, bukan ketentuan resmi.</li>
                <li><code class="{{ $code }}">_head.blade.php</code> (gaya), <code class="{{ $code }}">_script.blade.php</code> (filter dan tab), <code class="{{ $code }}">_tabs.blade.php</code> (tombol tab di atas halaman).</li>
            </ul>
        </div>

        <details class="group border border-gray-200 dark:border-gray-700 rounded-xl" open>
            <summary class="cursor-pointer px-4 py-3 font-semibold text-sm text-gray-900 dark:text-white">B1. Ganti tahun ajaran (setiap tahun)</summary>
            <div class="px-4 pb-4 {{ $p }} space-y-2">
                <p>Cari teks <code class="{{ $code }}">2027</code> dan ganti ke tahun baru. Lokasi utamanya: judul tab (<code class="{{ $code }}">@@section('title')</code>), hero (judul besar dan label), "Strategi Soskam", "Playbook Lapangan Tuban", teks jalur SPMB, dan penutup halaman.</p>
                <p>Setelah itu cari lagi <code class="{{ $code }}">2027</code> untuk memastikan tidak ada yang tertinggal, lalu periksa juga <code class="{{ $code }}">2026</code> dan <code class="{{ $code }}">2025</code> (acuan data lama).</p>
            </div>
        </details>

        <details class="group border border-gray-200 dark:border-gray-700 rounded-xl">
            <summary class="cursor-pointer px-4 py-3 font-semibold text-sm text-gray-900 dark:text-white">B2. Peta fakultas &amp; kampus <span class="{{ $code }}">id="fakultas-kampus"</span></summary>
            <div class="px-4 pb-4 {{ $p }} space-y-2">
                <ul class="list-disc pl-5 space-y-1">
                    <li><strong>Kartu fakultas</strong> ada di <code class="{{ $code }}">id="skFacGrid"</code>. Atribut <code class="{{ $code }}">data-campus</code> menentukan kampus mana yang menampilkan fakultas itu saat filter ditekan. Boleh lebih dari satu, dipisah spasi, contoh <code class="{{ $code }}">data-campus="lidah magetan"</code>.</li>
                    <li>Nilai yang valid: <code class="{{ $code }}">ketintang</code>, <code class="{{ $code }}">lidah</code>, <code class="{{ $code }}">mustopo</code>, <code class="{{ $code }}">gedangan</code>, <code class="{{ $code }}">magetan</code>.</li>
                    <li>Baris <code class="{{ $code }}">sk-fac-extra</code> di dalam kartu dipakai untuk keterangan tambahan (misal prodi yang dibuka di Kampus 5 Magetan).</li>
                    <li><strong>Kartu kampus</strong> (alamat dan keterangan) ada di <code class="{{ $code }}">id="skCampusGrid"</code>.</li>
                    <li>Jika sebuah kampus tidak punya fakultas, halaman otomatis menampilkan pesan "Belum ada fakultas yang berkuliah di lokasi ini."</li>
                    <li>Menambah fakultas baru: salin satu blok <code class="{{ $code }}">&lt;article class="sk-fac-card"&gt;</code>, lalu ubah singkatan, nama, <code class="{{ $code }}">data-campus</code>, dan teks lokasi.</li>
                    <li>Judul "12 Fakultas &amp; 5 Lokasi Kampus" harus disesuaikan manual jika jumlahnya berubah.</li>
                </ul>
            </div>
        </details>

        <details class="group border border-gray-200 dark:border-gray-700 rounded-xl">
            <summary class="cursor-pointer px-4 py-3 font-semibold text-sm text-gray-900 dark:text-white">B3. Jalur masuk &amp; keketatan prodi <span class="{{ $code }}">id="jalur-masuk"</span></summary>
            <div class="px-4 pb-4 {{ $p }} space-y-2">
                <ul class="list-disc pl-5 space-y-1">
                    <li>Isi tab SNBP, SNBT, SPMB Mandiri, Nontes, Prestasi, Disabilitas, TMUBK, dan Afirmasi ada di panel <code class="{{ $code }}">spmb-utama</code>, <code class="{{ $code }}">spmb-mandiri</code>, dan <code class="{{ $code }}">spmb-snbt</code>.</li>
                    <li>Grafik "Top 8 Prodi S1 Terfavorit" ada di <code class="{{ $code }}">spmb-snbt</code>. Tiap baris <code class="{{ $code }}">sk-bar-row</code> berisi nama prodi, lebar batang, dan angka pendaftar.</li>
                    <li><strong>Rumus lebar batang:</strong> <code class="{{ $code }}">lebar% = (pendaftar prodi ÷ pendaftar prodi tertinggi) × 100</code>. Prodi tertinggi selalu <code class="{{ $code }}">width:100%</code>.</li>
                    <li>Ada dua grafik: S1 (<code class="{{ $code }}">skChartS1</code>) dan D4 (<code class="{{ $code }}">skChartD4</code>). Perbarui juga judul ("Acuan SNBT 20XX") dan total pendaftar di atas grafik.</li>
                    <li>Cantumkan <strong>sumber dan tahun data</strong> supaya pembaca tahu seberapa baru angkanya.</li>
                </ul>
            </div>
        </details>

        <details class="group border border-gray-200 dark:border-gray-700 rounded-xl">
            <summary class="cursor-pointer px-4 py-3 font-semibold text-sm text-gray-900 dark:text-white">B4. FAQ, strategi lapangan, dan kontak</summary>
            <div class="px-4 pb-4 {{ $p }} space-y-2">
                <ul class="list-disc pl-5 space-y-1">
                    <li><strong>FAQ</strong> (<code class="{{ $code }}">id="faq-maut"</code>): tombol salin memakai atribut <code class="{{ $code }}">data-copy="..."</code>. Ubah teks tampilan <strong>dan</strong> <code class="{{ $code }}">data-copy</code> agar sama.</li>
                    <li><strong>Playbook TOT</strong> (<code class="{{ $code }}">id="taktik-soskam"</code>) serta <strong>mindset &amp; peran FORMAT-R</strong> (<code class="{{ $code }}">id="mindset-formatr"</code>): teks biasa, edit langsung.</li>
                    <li><strong>Kanal resmi &amp; kontak</strong> (<code class="{{ $code }}">id="pustaka-resmi"</code>, bagian "Kanal Resmi"): berisi tautan Admisi, Golden Ticket, Instagram FORMAT-R, dan <strong>nomor WhatsApp</strong> (<code class="{{ $code }}">https://wa.me/62...</code>). Ganti saat kontak panitia berubah (format <code class="{{ $code }}">62</code> tanpa <code class="{{ $code }}">+</code> dan tanpa <code class="{{ $code }}">0</code> di depan).</li>
                </ul>
            </div>
        </details>
    </div>

    {{-- BAGIAN C --}}
    <div class="{{ $card }} p-6 space-y-4">
        <h2 class="{{ $h2 }}">C. Memasang perubahan &amp; pengaturan server</h2>
        <ul class="{{ $p }} list-disc pl-5 space-y-1">
            <li><strong>Perubahan lewat panel admin (Bagian A)</strong> langsung aktif, tidak perlu deploy.</li>
            <li><strong>Perubahan lewat file kode (Bagian B)</strong> harus di-deploy ke server mengikuti alur update website yang berlaku (commit, push, lalu perbarui di server). Jika perubahan belum terlihat, kosongkan cache tampilan dengan <code class="{{ $code }}">php artisan view:clear</code>.</li>
        </ul>
        <div class="bg-gray-50 dark:bg-gray-900/40 border border-gray-200 dark:border-gray-700 rounded-xl p-4 space-y-2">
            <h3 class="font-semibold text-sm text-gray-900 dark:text-white">Pertama kali dipasang di server / komputer baru</h3>
            <pre class="text-xs font-mono bg-gray-900 text-gray-100 rounded-lg p-3 overflow-x-auto">php artisan migrate
php artisan db:seed --class=SoskamMaterialSeeder
php artisan storage:link</pre>
            <ul class="{{ $p }} list-disc pl-5 space-y-1">
                <li><code class="{{ $code }}">SoskamMaterialSeeder</code> mengisi 8 materi awal (aman dijalankan ulang, tidak menggandakan data).</li>
                <li><code class="{{ $code }}">storage:link</code> wajib agar file unggahan bisa dibuka publik.</li>
                <li>Batas upload PHP di hosting harus <strong>minimal 10 MB</strong> (<code class="{{ $code }}">upload_max_filesize</code> dan <code class="{{ $code }}">post_max_size</code>). Jika unggahan gagal, cek dua nilai ini.</li>
                <li><strong>Backup:</strong> file unggahan tersimpan di <code class="{{ $code }}">storage/app/public/soskam/</code> dan <strong>tidak ikut Git</strong>. Sertakan folder ini dalam backup server.</li>
            </ul>
        </div>
    </div>

    {{-- BAGIAN D --}}
    <div class="{{ $card }} p-6 space-y-4">
        <h2 class="{{ $h2 }}">D. Sumber data resmi (verifikasi tiap tahun)</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead><tr><th class="{{ $th }}">Data</th><th class="{{ $th }}">Sumber</th></tr></thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <tr><td class="{{ $td }}">Daftar prodi, fakultas, prodi di Kampus 5 Magetan</td><td class="{{ $td }}"><a href="https://admisi.unesa.ac.id/page/daftar-prodi-d4-s1" target="_blank" rel="noopener" class="text-blue-600 dark:text-blue-400 underline">admisi.unesa.ac.id/page/daftar-prodi-d4-s1</a></td></tr>
                    <tr><td class="{{ $td }}">Daya tampung &amp; jadwal jalur masuk</td><td class="{{ $td }}"><a href="https://admisi.unesa.ac.id" target="_blank" rel="noopener" class="text-blue-600 dark:text-blue-400 underline">admisi.unesa.ac.id</a> (data tahun berikutnya biasanya terbit sekitar Desember)</td></tr>
                    <tr><td class="{{ $td }}">Statistik SNBP/SNBT nasional</td><td class="{{ $td }}"><a href="https://snpmb.id" target="_blank" rel="noopener" class="text-blue-600 dark:text-blue-400 underline">snpmb.id</a> dan laman resmi PTN</td></tr>
                    <tr><td class="{{ $td }}">Lokasi fakultas</td><td class="{{ $td }}">Situs fakultas masing-masing (contoh: <a href="https://fkp.unesa.ac.id" target="_blank" rel="noopener" class="text-blue-600 dark:text-blue-400 underline">fkp.unesa.ac.id</a> untuk Kampus 3)</td></tr>
                    <tr><td class="{{ $td }}">Kampus 5 Magetan</td><td class="{{ $td }}"><a href="https://kampusunesamagetan.unesa.ac.id" target="_blank" rel="noopener" class="text-blue-600 dark:text-blue-400 underline">kampusunesamagetan.unesa.ac.id</a></td></tr>
                    <tr><td class="{{ $td }}">Brosur &amp; prospectus</td><td class="{{ $td }}"><a href="https://linktr.ee/humasunesa" target="_blank" rel="noopener" class="text-blue-600 dark:text-blue-400 underline">linktr.ee/humasunesa</a></td></tr>
                </tbody>
            </table>
        </div>
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 text-blue-900 dark:text-blue-200 text-sm rounded-xl px-4 py-3">
            <strong>Catatan (diverifikasi Desember 2026):</strong> Kampus 4 Gedangan tidak lagi menjadi lokasi kuliah fakultas atau prodi; asetnya pernah dipakai Sheltered Workshop disabilitas dan disiapkan untuk Sekolah Rakyat. Cek ulang statusnya ke Humas UNESA sebelum mengubah teks kartunya.
        </div>
    </div>

    {{-- BAGIAN E --}}
    <div class="{{ $card }} p-6 space-y-3">
        <h2 class="{{ $h2 }}">E. Checklist tahunan</h2>
        <ol class="{{ $p }} list-decimal pl-5 space-y-1.5">
            <li>Unggah <strong>versi baru</strong> slide Soskam (tahun baru) lewat admin, pastikan masih dicentang "Materi utama".</li>
            <li>Perbarui tautan brosur/PPT resmi UNESA di admin (ubah entri atau tambah versi baru).</li>
            <li>Ganti semua teks tahun (<code class="{{ $code }}">2027</code> menjadi tahun baru) di semua file folder <code class="{{ $code }}">info-kampus</code>, termasuk data prodi di <code class="{{ $code }}">prediksi.blade.php</code>.</li>
            <li>Perbarui jalur masuk, jadwal, dan grafik keketatan prodi dari sumber resmi.</li>
            <li>Cek daftar fakultas dan kampus (fakultas/prodi baru, perubahan lokasi).</li>
            <li>Ganti nomor WhatsApp dan kontak panitia bila berubah.</li>
            <li>Uji di komputer sendiri: buka kedua tab Info Kampus dan halaman Soskam (mode terang dan gelap, tampilan HP), tekan semua filter kampus dan tab jalur, buka tiap tombol materi.</li>
            <li>Deploy ke server, lalu cek ulang di alamat asli.</li>
        </ol>
    </div>

    <div class="flex justify-end">
        <a href="{{ route('admin.soskam-materi.index') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm transition-colors shadow-sm shadow-blue-600/20">Kembali ke Materi Soskam</a>
    </div>
</div>
@endsection
