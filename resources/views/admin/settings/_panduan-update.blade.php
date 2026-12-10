@php
    $card = 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-sm p-6 sm:p-8 space-y-4';
    $h2 = 'text-lg font-bold text-gray-900 dark:text-white';
    $h3 = 'font-semibold text-gray-900 dark:text-white';
    $p = 'text-sm text-gray-600 dark:text-gray-300 leading-relaxed';
    $code = 'px-1.5 py-0.5 rounded bg-gray-100 dark:bg-gray-700 text-xs font-mono text-gray-800 dark:text-gray-200';
    $th = 'px-4 py-2 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400';
    $td = 'px-4 py-2.5 align-top text-sm text-gray-700 dark:text-gray-300';
    $pre = 'text-xs font-mono bg-gray-900 text-gray-100 rounded-lg p-3 pr-20 overflow-x-auto';
    $copyBtn = 'absolute top-2 right-2 px-2 py-1 text-[11px] rounded-md bg-gray-700 hover:bg-gray-600 text-gray-100';
@endphp

<div class="space-y-6 max-w-4xl">

    <div>
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Panduan Update Website</h2>
        <p class="{{ $p }} mt-1">Alur lengkap memperbarui website FORMAT-R UNESA di server cPanel, dari komputer sendiri sampai tampil di <strong>formatrunesa.my.id</strong>. Hanya terlihat oleh superadmin.</p>
    </div>

    {{-- 0. Persiapan pertama kali --}}
    <div class="{{ $card }}" x-data="{ copied: null, copy(id, t) { navigator.clipboard.writeText(t); this.copied = id; setTimeout(() => this.copied = null, 1500); } }">
        <h3 class="{{ $h2 }}">0. Persiapan pertama kali: salin repositori &amp; minta akses kolaborator</h3>
        <p class="{{ $p }}">Pengurus baru yang akan mengubah kode perlu (a) punya akun GitHub, (b) diberi akses ke repositori, dan (c) menyalin (<em>clone</em>) repositori ke komputernya. Repositori resmi:</p>
        <div class="relative">
            <pre class="{{ $pre }}" id="cmd0a">https://github.com/FORMAT-R/WEB-FORMAT-R-UNESA</pre>
            <button type="button" class="{{ $copyBtn }}" @click="copy('0a', document.getElementById('cmd0a').innerText)" x-text="copied === '0a' ? 'Tersalin' : 'Salin'"></button>
        </div>

        <div>
            <h4 class="{{ $h3 }} mb-2">A. Minta jadi kolaborator di GitHub</h4>
            <ol class="{{ $p }} list-decimal pl-5 space-y-1.5">
                <li>Buat akun di <a href="https://github.com/signup" target="_blank" rel="noopener" class="text-blue-600 dark:text-blue-400 underline">github.com</a> (jika belum punya) dan aktifkan verifikasi dua langkah (2FA).</li>
                <li>Kirim <strong>username GitHub</strong> kamu (bukan email dan bukan password) ke <strong>pemilik/admin repositori FORMAT-R</strong> (ketua atau pengurus yang memegang organisasi GitHub FORMAT-R), misalnya lewat WhatsApp.</li>
                <li>Pemilik membuka repositori, lalu <strong>Settings → Collaborators and teams → Add people</strong> (atau menu <em>Manage access</em>), mencari username kamu, memilih peran <strong>Write</strong>, dan mengirim undangan.</li>
                <li>Kamu menerima undangan lewat <strong>email GitHub</strong> atau notifikasi di github.com. Buka, lalu klik <strong>Accept invitation</strong>. Undangan akan kedaluwarsa jika tidak diterima dalam beberapa hari, jadi minta dikirim ulang bila perlu.</li>
                <li>Cek akses: buka alamat repositori di atas saat sudah login. Jika kamu melihat tombol <strong>Code</strong> dan bisa membuat branch, aksesmu sudah aktif.</li>
            </ol>
            <p class="{{ $p }} mt-2"><strong>Untuk pemilik repositori:</strong> beri peran <strong>Write</strong> saja (cukup untuk push). Peran <strong>Admin</strong> sebaiknya hanya untuk ketua atau satu-dua orang yang memegang pengaturan repositori. Cabut akses lewat menu yang sama saat pengurus selesai masa jabatan.</p>
        </div>

        <div>
            <h4 class="{{ $h3 }} mb-2">B. Salin repositori ke komputer</h4>
            <ol class="{{ $p }} list-decimal pl-5 space-y-1.5">
                <li>Pasang <strong>Git</strong>, <strong>PHP</strong>, <strong>Composer</strong>, <strong>Node.js</strong>, dan MySQL (bisa lewat Laragon atau XAMPP).</li>
                <li>Atur identitas Git (sekali saja per komputer):</li>
            </ol>
            <div class="relative mt-2">
                <pre class="{{ $pre }}" id="cmd0b">git config --global user.name "Nama Kamu"
git config --global user.email "email-github-kamu@contoh.com"</pre>
                <button type="button" class="{{ $copyBtn }}" @click="copy('0b', document.getElementById('cmd0b').innerText)" x-text="copied === '0b' ? 'Tersalin' : 'Salin'"></button>
            </div>
            <ol class="{{ $p }} list-decimal pl-5 space-y-1.5 mt-2" start="3">
                <li>Salin repositori. Saat diminta login, gunakan akun GitHub kamu (GitHub tidak menerima password biasa untuk Git; pakai jendela login browser dari <em>Git Credential Manager</em>, atau <em>Personal Access Token</em>):</li>
            </ol>
            <div class="relative mt-2">
                <pre class="{{ $pre }}" id="cmd0c">git clone https://github.com/FORMAT-R/WEB-FORMAT-R-UNESA.git
cd WEB-FORMAT-R-UNESA</pre>
                <button type="button" class="{{ $copyBtn }}" @click="copy('0c', document.getElementById('cmd0c').innerText)" x-text="copied === '0c' ? 'Tersalin' : 'Salin'"></button>
            </div>
            <ol class="{{ $p }} list-decimal pl-5 space-y-1.5 mt-2" start="4">
                <li>Pasang dependensi dan siapkan konfigurasi lokal:</li>
            </ol>
            <div class="relative mt-2">
                <pre class="{{ $pre }}" id="cmd0d">composer install
npm install
copy .env.example .env
php artisan key:generate</pre>
                <button type="button" class="{{ $copyBtn }}" @click="copy('0d', document.getElementById('cmd0d').innerText)" x-text="copied === '0d' ? 'Tersalin' : 'Salin'"></button>
            </div>
            <ol class="{{ $p }} list-decimal pl-5 space-y-1.5 mt-2" start="5">
                <li>Buat database MySQL kosong, lalu isi <code class="{{ $code }}">DB_DATABASE</code>, <code class="{{ $code }}">DB_USERNAME</code>, dan <code class="{{ $code }}">DB_PASSWORD</code> di file <code class="{{ $code }}">.env</code>. File <code class="{{ $code }}">.env</code> <strong>tidak ada di GitHub</strong>, jadi minta nilai yang diperlukan (misalnya SMTP) ke pengurus sebelumnya lewat jalur aman, jangan lewat grup umum.</li>
                <li>Jalankan migrasi dan tautan storage, lalu nyalakan server lokal:</li>
            </ol>
            <div class="relative mt-2">
                <pre class="{{ $pre }}" id="cmd0e">php artisan migrate
php artisan storage:link
php artisan serve</pre>
                <button type="button" class="{{ $copyBtn }}" @click="copy('0e', document.getElementById('cmd0e').innerText)" x-text="copied === '0e' ? 'Tersalin' : 'Salin'"></button>
            </div>
            <p class="{{ $p }} mt-2">Buka <code class="{{ $code }}">http://127.0.0.1:8000</code>. Untuk pemasangan lengkap (termasuk modul AI penghapus latar foto), ikuti <code class="{{ $code }}">README.md</code> di repositori. Setelah ini, lanjut ke bagian 2 untuk alur kerja harian.</p>
        </div>

        <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-200 text-sm rounded-xl px-4 py-3">
            <strong>Keamanan:</strong> jangan membagikan password GitHub atau token ke siapa pun, jangan menaruh <code class="{{ $code }}">.env</code> di repositori, dan jangan memberi akses Admin ke orang yang hanya perlu push kode.
        </div>
    </div>

    {{-- 1. Dua jenis update --}}
    <div class="{{ $card }}">
        <h3 class="{{ $h2 }}">1. Kenali dulu jenis update-nya</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead><tr><th class="{{ $th }}">Yang mau diubah</th><th class="{{ $th }}">Caranya</th><th class="{{ $th }}">Perlu deploy?</th></tr></thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <tr>
                        <td class="{{ $td }}">Isi konten: berita, event, departemen, anggota, penghargaan, ultah, pembina, kabinet, <strong>materi Soskam</strong>, pengaturan website</td>
                        <td class="{{ $td }}">Lewat <strong>panel admin ini</strong></td>
                        <td class="{{ $td }}"><span class="text-green-700 dark:text-green-400 font-semibold">Tidak</span>, langsung aktif</td>
                    </tr>
                    <tr>
                        <td class="{{ $td }}">Tampilan/fitur/kode: halaman baru, perbaikan bug, teks yang tertulis di file (misal isi halaman Soskam), menu baru</td>
                        <td class="{{ $td }}">Edit kode di komputer, lalu <strong>push ke GitHub</strong> dan jalankan <code class="{{ $code }}">deploy.sh</code> di server</td>
                        <td class="{{ $td }}"><span class="text-amber-700 dark:text-amber-400 font-semibold">Ya</span> (bagian 2 sampai 4)</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- 2. Komputer lokal --}}
    <div class="{{ $card }}" x-data="{ copied: null, copy(id, t) { navigator.clipboard.writeText(t); this.copied = id; setTimeout(() => this.copied = null, 1500); } }">
        <h3 class="{{ $h2 }}">2. Langkah di komputer sendiri</h3>
        <ol class="{{ $p }} list-decimal pl-5 space-y-2">
            <li>Buka terminal (PowerShell) di folder proyek dan <strong>tarik perubahan terbaru</strong> dulu supaya tidak ketinggalan:</li>
        </ol>
        <div class="relative">
            <pre class="{{ $pre }}" id="cmd1">git pull origin main</pre>
            <button type="button" class="{{ $copyBtn }}" @click="copy(1, document.getElementById('cmd1').innerText)" x-text="copied === 1 ? 'Tersalin' : 'Salin'"></button>
        </div>
        <ol class="{{ $p }} list-decimal pl-5 space-y-2" start="2">
            <li>Lakukan perubahan kode, lalu <strong>uji di localhost</strong> (jalankan <code class="{{ $code }}">php artisan serve</code> atau lewat Laragon/XAMPP) sebelum dilanjutkan.</li>
            <li>Jika kamu mengubah <strong>CSS/JS (Vite/Tailwind)</strong>, jalankan <code class="{{ $code }}">npm run build</code>. Hasil build (<code class="{{ $code }}">public/build</code>) ikut disimpan di Git dan <strong>tidak dibuild ulang di server</strong>.</li>
            <li>Cek apa saja yang berubah, lalu simpan dan kirim ke GitHub:</li>
        </ol>
        <div class="relative">
            <pre class="{{ $pre }}" id="cmd2">git status
git add .
git commit -m "deskripsi singkat perubahan"
git push origin main</pre>
            <button type="button" class="{{ $copyBtn }}" @click="copy(2, document.getElementById('cmd2').innerText)" x-text="copied === 2 ? 'Tersalin' : 'Salin'"></button>
        </div>
        <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-200 text-sm rounded-xl px-4 py-3 space-y-1">
            <p><strong>Jika <code class="{{ $code }}">git push</code> ditolak</strong> (<code class="{{ $code }}">rejected</code>, <code class="{{ $code }}">fetch first</code>, atau <code class="{{ $code }}">diverged</code>): ada perubahan lain di GitHub yang belum kamu tarik. Jalankan <code class="{{ $code }}">git pull origin main</code>, lalu <code class="{{ $code }}">git push origin main</code> lagi.</p>
            <p>Jika ada <em>conflict</em>, file akan ditandai <code class="{{ $code }}">&lt;&lt;&lt;&lt;&lt;&lt;&lt;</code>, <code class="{{ $code }}">=======</code>, <code class="{{ $code }}">&gt;&gt;&gt;&gt;&gt;&gt;&gt;</code>. Pilih versi yang benar, hapus tanda-tandanya, simpan, lalu <code class="{{ $code }}">git add</code>, <code class="{{ $code }}">git commit</code>, dan <code class="{{ $code }}">git push</code>. (Jika muncul editor Vim: tekan <code class="{{ $code }}">Esc</code>, ketik <code class="{{ $code }}">:wq</code>, Enter.)</p>
        </div>
        <p class="{{ $p }}"><strong>Jangan pernah meng-commit file <code class="{{ $code }}">.env</code></strong> (berisi password database dan email). File ini hanya ada di komputer dan di server.</p>
    </div>

    {{-- 3. Server --}}
    <div class="{{ $card }}" x-data="{ copied: null, copy(id, t) { navigator.clipboard.writeText(t); this.copied = id; setTimeout(() => this.copied = null, 1500); } }">
        <h3 class="{{ $h2 }}">3. Langkah di server (Terminal cPanel)</h3>
        <ol class="{{ $p }} list-decimal pl-5 space-y-2">
            <li>Login ke <strong>cPanel</strong>, lalu buka menu <strong>Terminal</strong>.</li>
            <li>Masuk ke folder aplikasi dan jalankan script deploy:</li>
        </ol>
        <div class="relative">
            <pre class="{{ $pre }}" id="cmd3">cd /home/formatrunesa/formatr_core/web_format_r_unesa
./deploy.sh</pre>
            <button type="button" class="{{ $copyBtn }}" @click="copy(3, document.getElementById('cmd3').innerText)" x-text="copied === 3 ? 'Tersalin' : 'Salin'"></button>
        </div>
        <div>
            <p class="{{ $p }} mb-2">Script <code class="{{ $code }}">deploy.sh</code> otomatis:</p>
            <ol class="{{ $p }} list-decimal pl-5 space-y-1">
                <li>Memeriksa bahwa tidak ada perubahan lokal yang belum di-commit di server (berhenti jika ada).</li>
                <li><code class="{{ $code }}">git pull --ff-only</code> (berhenti jika ada konflik, tidak memaksa merge).</li>
                <li><code class="{{ $code }}">composer install</code>.</li>
                <li>Memeriksa folder <code class="{{ $code }}">public/</code> masih valid.</li>
                <li>Memeriksa dan memperbaiki symlink <code class="{{ $code }}">public_html</code> dan <code class="{{ $code }}">storage</code> bila perlu.</li>
                <li>Menyegarkan cache Laravel (<code class="{{ $code }}">config:cache</code>, <code class="{{ $code }}">route:cache</code>, <code class="{{ $code }}">view:cache</code>).</li>
            </ol>
        </div>
        <p class="{{ $p }}"><strong>Jika <code class="{{ $code }}">deploy.sh</code> berhenti dengan pesan error</strong>, baca pesannya: biasanya ada perubahan yang belum di-commit di server atau branch berbeda (diverge). Jangan dipaksa; ikuti bagian 6.</p>
    </div>

    {{-- 4. Migration --}}
    <div class="{{ $card }}" x-data="{ copied: null, copy(id, t) { navigator.clipboard.writeText(t); this.copied = id; setTimeout(() => this.copied = null, 1500); } }">
        <h3 class="{{ $h2 }}">4. Jika ada migration atau seeder baru</h3>
        <p class="{{ $p }}"><code class="{{ $code }}">deploy.sh</code> <strong>tidak</strong> menjalankan migration otomatis (disengaja, agar struktur database tidak berubah tanpa disadari). Jalankan manual setelah deploy, hanya bila update-nya memang menambah file di <code class="{{ $code }}">database/migrations</code>:</p>
        <div class="relative">
            <pre class="{{ $pre }}" id="cmd4">php artisan migrate:status
php artisan migrate --force</pre>
            <button type="button" class="{{ $copyBtn }}" @click="copy(4, document.getElementById('cmd4').innerText)" x-text="copied === 4 ? 'Tersalin' : 'Salin'"></button>
        </div>
        <p class="{{ $p }}"><code class="{{ $code }}">migrate:status</code> menampilkan migration berstatus <em>Pending</em> sebelum dijalankan. Untuk mengisi data awal dari seeder tertentu: <code class="{{ $code }}">php artisan db:seed --class=NamaSeeder --force</code>.</p>

        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 text-blue-900 dark:text-blue-200 text-sm rounded-xl px-4 py-3 space-y-2">
            <p><strong>Contoh: pertama kali memasang fitur Materi Soskam di server</strong></p>
            <div class="relative">
                <pre class="{{ $pre }}" id="cmd5">php artisan migrate --force
php artisan db:seed --class=SoskamMaterialSeeder --force</pre>
                <button type="button" class="{{ $copyBtn }}" @click="copy(5, document.getElementById('cmd5').innerText)" x-text="copied === 5 ? 'Tersalin' : 'Salin'"></button>
            </div>
            <p>Pastikan juga batas upload PHP di hosting minimal <strong>10 MB</strong> (<code class="{{ $code }}">upload_max_filesize</code> dan <code class="{{ $code }}">post_max_size</code>, bisa diatur lewat <em>MultiPHP INI Editor</em> di cPanel).</p>
        </div>
    </div>

    {{-- 5. Tabel kebutuhan --}}
    <div class="{{ $card }}">
        <h3 class="{{ $h2 }}">5. Apa yang harus dilakukan, berdasarkan jenis perubahan</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead><tr><th class="{{ $th }}">Jenis perubahan</th><th class="{{ $th }}">Langkah</th></tr></thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <tr><td class="{{ $td }}">Edit file PHP / Blade (halaman, teks, controller)</td><td class="{{ $td }}">Commit dan push, lalu <code class="{{ $code }}">./deploy.sh</code></td></tr>
                    <tr><td class="{{ $td }}">Ada file migration baru</td><td class="{{ $td }}">Seperti di atas, lalu <code class="{{ $code }}">php artisan migrate --force</code></td></tr>
                    <tr><td class="{{ $td }}">Ada seeder baru</td><td class="{{ $td }}">Seperti di atas, lalu <code class="{{ $code }}">php artisan db:seed --class=... --force</code></td></tr>
                    <tr><td class="{{ $td }}">Ubah CSS/JS (Tailwind/Vite)</td><td class="{{ $td }}"><code class="{{ $code }}">npm run build</code> di komputer, commit folder <code class="{{ $code }}">public/build</code>, push, lalu <code class="{{ $code }}">./deploy.sh</code></td></tr>
                    <tr><td class="{{ $td }}">Ubah <code class="{{ $code }}">.env</code> (email/SMTP, database, dll.)</td><td class="{{ $td }}">Edit langsung di server (tidak ada di Git), lalu <code class="{{ $code }}">php artisan config:cache</code></td></tr>
                    <tr><td class="{{ $td }}">Tambah paket Composer</td><td class="{{ $td }}">Commit <code class="{{ $code }}">composer.json</code> dan <code class="{{ $code }}">composer.lock</code>, push, <code class="{{ $code }}">./deploy.sh</code> (sudah menjalankan <code class="{{ $code }}">composer install</code>)</td></tr>
                    <tr><td class="{{ $td }}">Isi konten lewat panel admin</td><td class="{{ $td }}">Tidak perlu deploy</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- 6. Troubleshooting --}}
    <div class="{{ $card }}" x-data="{ copied: null, copy(id, t) { navigator.clipboard.writeText(t); this.copied = id; setTimeout(() => this.copied = null, 1500); } }">
        <h3 class="{{ $h2 }}">6. Jika setelah update muncul error 500 atau halaman aneh</h3>
        <p class="{{ $p }}">Lihat pesan error yang sebenarnya, jangan menebak:</p>
        <div class="relative">
            <pre class="{{ $pre }}" id="cmd6">grep -n "production.ERROR" storage/logs/laravel.log | tail -3
sed -n '&lt;nomor_baris_yang_muncul&gt;,+5p' storage/logs/laravel.log</pre>
            <button type="button" class="{{ $copyBtn }}" @click="copy(6, document.getElementById('cmd6').innerText)" x-text="copied === 6 ? 'Tersalin' : 'Salin'"></button>
        </div>
        <p class="{{ $p }}">Penyebab yang pernah terjadi:</p>
        <ul class="{{ $p }} list-disc pl-5 space-y-1">
            <li><strong>Cache basi</strong> setelah struktur data berubah: <code class="{{ $code }}">php artisan cache:clear</code> (dan <code class="{{ $code }}">php artisan view:clear</code> bila tampilan tidak berubah).</li>
            <li><strong>Migration belum dijalankan</strong>: cek <code class="{{ $code }}">php artisan migrate:status</code>.</li>
            <li><strong>Symlink <code class="{{ $code }}">public_html</code> atau <code class="{{ $code }}">storage</code> rusak</strong> (foto/file upload tidak tampil): <code class="{{ $code }}">deploy.sh</code> biasanya memperbaikinya otomatis. Jika masih bermasalah, cek manual dengan <code class="{{ $code }}">ls -la /home/formatrunesa/public_html</code> dan <code class="{{ $code }}">ls -la public/storage</code>.</li>
        </ul>
        <p class="{{ $p }}">Jika website bermasalah berat dan perlu ditutup sementara, aktifkan <strong>Maintenance Mode</strong> di tab <em>Sistem</em> pengaturan ini.</p>
    </div>

    {{-- 7. Perawatan foto --}}
    <div class="{{ $card }}" x-data="{ copied: null, copy(id, t) { navigator.clipboard.writeText(t); this.copied = id; setTimeout(() => this.copied = null, 1500); } }">
        <h3 class="{{ $h2 }}">7. Perawatan foto: perkecil foto yang terlalu besar</h3>
        <p class="{{ $p }}">Foto berukuran asli kamera (misalnya 3456×5184 piksel) membuat halaman berat, contohnya <strong>Susunan Panitia</strong> di edit event jadi patah-patah saat di-scroll, dan halaman publik seperti Struktur lebih lambat. Unggahan baru sudah otomatis diperkecil ke 1200 piksel, tapi foto lama atau foto yang lolos tetap besar. Perintah ini mengecilkannya ke maksimal 1200 piksel dengan <strong>nama file tetap sama</strong>, jadi database tidak perlu diubah.</p>
        <p class="{{ $p }}"><strong>Langkah 1, cek dulu (aman, tidak mengubah apa pun):</strong> menampilkan daftar foto yang lebih besar dari 1200 piksel.</p>
        <div class="relative">
            <pre class="{{ $pre }}" id="cmd7a">php artisan foto:perkecil</pre>
            <button type="button" class="{{ $copyBtn }}" @click="copy('7a', document.getElementById('cmd7a').innerText)" x-text="copied === '7a' ? 'Tersalin' : 'Salin'"></button>
        </div>
        <p class="{{ $p }}"><strong>Langkah 2, perkecil:</strong> jalankan hanya jika daftar di langkah 1 wajar.</p>
        <div class="relative">
            <pre class="{{ $pre }}" id="cmd7b">php artisan foto:perkecil --terapkan</pre>
            <button type="button" class="{{ $copyBtn }}" @click="copy('7b', document.getElementById('cmd7b').innerText)" x-text="copied === '7b' ? 'Tersalin' : 'Salin'"></button>
        </div>
        <ul class="{{ $p }} list-disc pl-5 space-y-1">
            <li>Jalankan di Terminal cPanel dari folder aplikasi (<code class="{{ $code }}">cd /home/formatrunesa/formatr_core/web_format_r_unesa</code>).</li>
            <li><strong>Foto asli otomatis dicadangkan</strong> ke <code class="{{ $code }}">storage/app/foto-asli-&lt;tanggal&gt;</code> (tidak bisa diakses publik). Setelah halaman dicek dan foto terlihat baik, folder cadangan itu boleh dihapus agar tidak memenuhi disk.</li>
            <li>Latar transparan (foto sorotan yang latarnya sudah dihapus) tetap terjaga.</li>
            <li>Kapan dijalankan: <strong>awal kepengurusan baru</strong> setelah semua foto fungsionaris diunggah, atau kapan pun halaman admin/publik terasa berat saat di-scroll. Aman dijalankan berulang: foto yang sudah kecil dilewati.</li>
            <li>Pilihan lain: <code class="{{ $code }}">--folder=members</code> untuk satu folder saja, <code class="{{ $code }}">--max=1600</code> untuk batas ukuran lain.</li>
        </ul>
    </div>

    {{-- 8. Aturan --}}
    <div class="{{ $card }}">
        <h3 class="{{ $h2 }}">8. Aturan penting supaya tidak rusak lagi</h3>
        <ol class="{{ $p }} list-decimal pl-5 space-y-2">
            <li><strong>Jangan edit file langsung di server</strong> kecuali darurat. Jika terpaksa, langsung <code class="{{ $code }}">git add</code>, <code class="{{ $code }}">git commit</code>, dan <code class="{{ $code }}">git push</code> dari server saat itu juga, supaya komputer lokal dan server tidak berbeda lama.</li>
            <li><strong>Selalu <code class="{{ $code }}">git pull</code> di komputer sebelum mulai kerja baru</strong>, supaya tidak ketinggalan perubahan dari tempat lain.</li>
            <li><strong>Jangan pakai <code class="{{ $code }}">git pull</code> biasa di server production.</strong> Pakai <code class="{{ $code }}">deploy.sh</code> yang memakai <code class="{{ $code }}">--ff-only</code>, supaya konflik menghentikan proses dengan jelas, bukan memaksa merge yang berisiko merusak file.</li>
            <li><strong>Backup folder <code class="{{ $code }}">storage/app/public</code> secara berkala di luar Git.</strong> Foto dan file unggahan (termasuk materi Soskam) tidak ikut Git, jadi tidak bisa dipulihkan lewat <code class="{{ $code }}">git checkout</code> bila hilang.</li>
            <li><strong>Uji dulu di localhost</strong> sebelum push, terutama perubahan yang menambah migration.</li>
            <li>Lakukan deploy di <strong>jam sepi pengunjung</strong>, lalu cek halaman utama, halaman yang diubah, dan login admin sesudahnya.</li>
        </ol>
    </div>

    {{-- 9. Checklist --}}
    <div class="{{ $card }}">
        <h3 class="{{ $h2 }}">9. Checklist ringkas setiap update kode</h3>
        <ol class="{{ $p }} list-decimal pl-5 space-y-1.5">
            <li><code class="{{ $code }}">git pull origin main</code> di komputer.</li>
            <li>Ubah kode dan uji di localhost.</li>
            <li>Ubah CSS/JS? Jalankan <code class="{{ $code }}">npm run build</code>.</li>
            <li><code class="{{ $code }}">git add .</code>, <code class="{{ $code }}">git commit -m "..."</code>, <code class="{{ $code }}">git push origin main</code>.</li>
            <li>Terminal cPanel: <code class="{{ $code }}">cd /home/formatrunesa/formatr_core/web_format_r_unesa</code> lalu <code class="{{ $code }}">./deploy.sh</code>.</li>
            <li>Ada migration baru? <code class="{{ $code }}">php artisan migrate:status</code> lalu <code class="{{ $code }}">php artisan migrate --force</code>.</li>
            <li>Buka website, cek halaman yang diubah dan login admin. Jika error, lihat bagian 6.</li>
            <li>Banyak foto baru diunggah (mis. awal kepengurusan)? Jalankan <code class="{{ $code }}">php artisan foto:perkecil</code>, lalu <code class="{{ $code }}">--terapkan</code> (bagian 7).</li>
        </ol>
        <p class="{{ $p }}">Panduan khusus mengubah isi halaman Soskam ada di menu <a href="{{ route('admin.soskam-materi.panduan') }}" class="text-blue-600 dark:text-blue-400 underline">Materi Soskam, tombol Panduan</a>.</p>
    </div>
</div>
