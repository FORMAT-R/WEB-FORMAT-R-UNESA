<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Perkecil foto lama yang tersimpan dalam ukuran asli kamera (mis. 3456x5184).
 * Foto sebesar itu membuat halaman (contoh: Susunan Panitia di edit event) berat saat di-scroll.
 * Unggahan baru sudah otomatis diperkecil oleh ImageUploadTrait; perintah ini untuk foto lama.
 *
 *   php artisan foto:perkecil              -> hanya menampilkan daftar (aman)
 *   php artisan foto:perkecil --terapkan   -> perkecil + simpan salinan asli
 */
class ShrinkStoredPhotos extends Command
{
    protected $signature = 'foto:perkecil
                            {--max=1200 : Sisi terpanjang maksimal (piksel)}
                            {--folder=* : Folder di storage publik (default: semua folder foto)}
                            {--terapkan : Benar-benar mengubah file (tanpa ini hanya menampilkan daftar)}
                            {--tanpa-cadangan : Jangan simpan salinan foto asli}';

    protected $description = 'Perkecil foto lama yang terlalu besar di storage publik (nama file tetap sama).';

    private const DEFAULT_FOLDERS = [
        'members', 'members_sorotan', 'events', 'news', 'pembinas',
        'awards', 'birthdays', 'departments',
    ];

    public function handle(): int
    {
        @ini_set('memory_limit', '512M');

        $max = max(200, (int) $this->option('max'));
        $apply = (bool) $this->option('terapkan');
        $backup = $apply && ! $this->option('tanpa-cadangan');
        $folders = $this->option('folder') ?: self::DEFAULT_FOLDERS;
        $disk = Storage::disk('public');
        $backupDir = 'foto-asli-' . now()->format('Ymd-His');

        $found = 0; $done = 0; $failed = 0; $before = 0; $after = 0;

        foreach ($folders as $folder) {
            if (! $disk->exists($folder)) {
                continue;
            }
            foreach ($disk->allFiles($folder) as $rel) {
                if (! preg_match('/\.(webp|jpe?g|png)$/i', $rel)) {
                    continue;
                }
                $abs = $disk->path($rel);
                $info = @getimagesize($abs);
                if (! $info || max($info[0], $info[1]) <= $max) {
                    continue;
                }

                $found++;
                $size = filesize($abs);
                $line = sprintf('%s  %dx%d  %s KB', $rel, $info[0], $info[1], number_format($size / 1024));

                if (! $apply) {
                    $this->line($line);
                    continue;
                }

                if ($backup) {
                    $dest = storage_path('app/' . $backupDir . '/' . $rel);
                    @mkdir(dirname($dest), 0775, true);
                    if (! @copy($abs, $dest)) {
                        $this->error("Gagal membuat cadangan, dilewati: {$rel}");
                        $failed++;
                        continue;
                    }
                }

                $newSize = $this->shrink($abs, $info[2], $max);
                if ($newSize === null) {
                    $this->error("Gagal diperkecil (file tidak diubah): {$rel}");
                    $failed++;
                    continue;
                }

                clearstatcache(true, $abs);
                $done++; $before += $size; $after += $newSize;
                $this->info($line . '  ->  ' . number_format($newSize / 1024) . ' KB');
            }
        }

        if (! $apply) {
            $this->newLine();
            $this->info("{$found} foto lebih besar dari {$max}px. Jalankan dengan --terapkan untuk memperkecil.");
            return self::SUCCESS;
        }

        $this->newLine();
        $this->info(sprintf(
            'Selesai: %d diperkecil, %d gagal. Ukuran total %s MB -> %s MB.',
            $done, $failed, number_format($before / 1048576, 1), number_format($after / 1048576, 1)
        ));
        if ($backup && $done > 0) {
            $this->info('Foto asli disimpan di storage/app/' . $backupDir . ' (tidak bisa diakses publik). Hapus folder itu bila sudah yakin.');
        }

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    /** Perkecil di tempat dengan format yang sama. Mengembalikan ukuran file baru, atau null bila gagal. */
    private function shrink(string $path, int $type, int $max): ?int
    {
        $img = match ($type) {
            IMAGETYPE_WEBP => @imagecreatefromwebp($path),
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            default => false,
        };
        if (! $img) {
            return null;
        }

        $w = imagesx($img); $h = imagesy($img);
        $ratio = min($max / $w, $max / $h);
        $nw = max(1, (int) round($w * $ratio)); $nh = max(1, (int) round($h * $ratio));

        $out = imagecreatetruecolor($nw, $nh);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));
        imagecopyresampled($out, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($img);

        // Tulis ke file sementara dulu, baru ganti file asli (aman bila proses terhenti).
        $tmp = $path . '.tmp';
        $ok = match ($type) {
            IMAGETYPE_WEBP => imagewebp($out, $tmp, 82),
            IMAGETYPE_JPEG => imagejpeg($out, $tmp, 82),
            IMAGETYPE_PNG => imagepng($out, $tmp, 6),
        };
        imagedestroy($out);

        if (! $ok || ! @rename($tmp, $path)) {
            @unlink($tmp);
            return null;
        }

        return filesize($path);
    }
}
