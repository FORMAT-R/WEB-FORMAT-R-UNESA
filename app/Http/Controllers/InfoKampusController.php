<?php

namespace App\Http\Controllers;

use App\Models\SoskamMaterial;

class InfoKampusController extends Controller
{
    /** Tab "Kampus & Jalur Masuk". */
    public function index()
    {
        return view('info-kampus.index', ['series' => $this->series('kampus')]);
    }

    /** Halaman Panduan Soskam (menu sendiri). */
    public function soskam()
    {
        $series = $this->series('soskam');
        $mainMaterial = $series->first(fn ($s) => $s->latest->is_main)?->latest;

        return view('info-kampus.soskam', compact('series', 'mainMaterial'));
    }

    /** Materi terbit untuk satu tab; materi utama paling awal, sisanya urut tahun terbaru. */
    private function series(string $audience)
    {
        return SoskamMaterial::groupedSeries(
            SoskamMaterial::where('is_published', true)->where('audience', $audience)->get()
        )
            ->sortByDesc(fn ($s) => [$s->latest->is_main ? 1 : 0, $s->latest->year, $s->latest->id])
            ->values();
    }
}
