<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SoskamMaterial extends Model
{
    protected $fillable = [
        'title',
        'category',
        'audience',
        'description',
        'year',
        'file_path',
        'file_name',
        'file_size',
        'external_url',
        'is_main',
        'is_published',
    ];

    protected $casts = [
        'is_main' => 'boolean',
        'is_published' => 'boolean',
        'year' => 'integer',
    ];

    /** URL tujuan: file yang diunggah diutamakan, jika tidak ada pakai tautan eksternal. */
    public function getUrlAttribute(): ?string
    {
        if ($this->file_path) {
            return Storage::url($this->file_path);
        }

        return $this->external_url;
    }

    public function getIsUploadedAttribute(): bool
    {
        return (bool) $this->file_path;
    }

    public function getFileSizeLabelAttribute(): ?string
    {
        if (! $this->file_size) {
            return null;
        }

        $kb = $this->file_size / 1024;

        return $kb >= 1024
            ? number_format($kb / 1024, 1, ',', '.') . ' MB'
            : number_format($kb, 0, ',', '.') . ' KB';
    }

    /**
     * Kelompokkan materi menjadi seri berdasarkan judul.
     * Setiap seri: versi terbaru (tahun tertinggi, lalu id terbesar) + riwayat.
     */
    public static function groupedSeries($materials)
    {
        return $materials
            ->sortByDesc(fn ($m) => [$m->year, $m->id])
            ->groupBy(fn ($m) => mb_strtolower(trim($m->title)))
            ->map(fn ($items) => (object) [
                'latest' => $items->first(),
                'history' => $items->slice(1)->values(),
            ])
            ->values();
    }
}
