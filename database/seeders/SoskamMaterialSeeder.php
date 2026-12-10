<?php

namespace Database\Seeders;

use App\Models\SoskamMaterial;
use Illuminate\Database\Seeder;

/**
 * Materi awal Soskam (sebelumnya tautan Google Drive di halaman statis).
 * Aman dijalankan ulang: tidak menduplikasi judul+tahun yang sudah ada.
 *
 * php artisan db:seed --class=SoskamMaterialSeeder
 */
class SoskamMaterialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Slide Ke-UNESA-an & TOT Soskam',
                'category' => 'Materi Utama · PDF',
                'description' => '21 slide lengkap pembekalan delegasi Soskam FORMAT-R UNESA. Langsung terbuka dalam tampilan PDF siap baca atau unduh.',
                'year' => 2027,
                'external_url' => 'https://drive.google.com/file/d/1FLCYL1zOYWaJJhJprTwFmYtgzgVBGEt3/view?usp=sharing',
                'is_main' => true,
                'audience' => 'soskam',
            ],
            [
                'title' => 'Brosur Utama UNESA',
                'category' => 'Resmi UNESA',
                'description' => 'Ringkasan profil kampus, fakultas, dan informasi penerimaan mahasiswa baru langsung dari Humas & PMB UNESA.',
                'year' => 2026,
                'external_url' => 'https://drive.google.com/file/d/1QgNDLVIN--_zMu41Qb_Tg5hrEs0DKVMI/view?usp=sharing',
            ],
            [
                'title' => 'PPT Jalur Masuk UNESA',
                'category' => 'Resmi UNESA',
                'description' => 'Materi resmi sosialisasi jalur SNBP, SNBT, dan Seleksi Mandiri UNESA untuk pegangan data delegasi Soskam.',
                'year' => 2026,
                'external_url' => 'https://drive.google.com/file/d/1TnzqdZZp3oK9LNwtBLVnfl-6CWHNGY1z/view',
            ],
            [
                'title' => 'Folder Brosur Fakultas UNESA',
                'category' => 'Per Fakultas',
                'description' => 'Kumpulan brosur detail masing-masing fakultas dan program studi UNESA, cocok dibuka saat siswa bertanya detail prodi.',
                'year' => 2026,
                'external_url' => 'https://drive.google.com/drive/folders/12wYTdJhz7sNlCQ3Vexq_nCRTbteqrcGP?usp=sharing',
            ],
            [
                'title' => 'Booklet Jalur Mandiri UNESA',
                'category' => 'Seleksi Mandiri',
                'description' => 'Panduan detail Nontes Rapor/UTBK, 11 Jalur Prestasi, Disabilitas, TMUBK, dan persyaratan portofolio.',
                'year' => 2026,
                'external_url' => 'https://drive.google.com/drive/folders/1N86G60vEIC6Mk0nmJxxeFicA-dJIbCaL?usp=sharing',
            ],
            [
                'title' => 'Buku FUNFACT & Prospectus UNESA',
                'category' => 'Fakta & Profil',
                'description' => 'Buku Funfact UNESA untuk bahan obrolan seru saat jaga stand Expo Campus bersama siswa SMA/SMK/MA.',
                'year' => 2026,
                'external_url' => 'https://drive.google.com/file/d/1GeBgMt7Z9qqvuUb94vKt_NxM5Mb4lkMA/view?usp=sharing',
            ],
            [
                'title' => 'Kelas Internasional & Pascasarjana',
                'category' => 'Program Khusus',
                'description' => 'Referensi brosur Kelas Internasional (IUP) serta Magister dan Doktoral jika ditanya guru BK atau siswa.',
                'year' => 2026,
                'external_url' => 'https://drive.google.com/drive/folders/1Ab1D3vgbs6nJiGpN-FXCz3IawFIiID9b?usp=sharing',
            ],
            [
                'title' => 'Linktree Resmi PMB & Humas UNESA',
                'category' => 'Direktori Humas',
                'description' => 'Kumpulan seluruh tautan brosur, prospectus (Meet The Emerging), dan kanal resmi PMB UNESA dalam satu halaman.',
                'year' => 2026,
                'external_url' => 'https://linktr.ee/humasunesa',
            ],
        ];

        foreach ($items as $item) {
            SoskamMaterial::firstOrCreate(
                ['title' => $item['title'], 'year' => $item['year']],
                $item + ['is_published' => true]
            );
        }
    }
}
