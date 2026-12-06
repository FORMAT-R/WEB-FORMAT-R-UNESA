<?php

namespace App\Http\Controllers;

use App\Models\SoskamMaterial;

class SoskamController extends Controller
{
    public function index()
    {
        $series = SoskamMaterial::groupedSeries(
            SoskamMaterial::where('is_published', true)->get()
        );

        // Seri bertanda "materi utama" tampil paling awal, sisanya urut tahun terbaru.
        $series = $series
            ->sortByDesc(fn ($s) => [$s->latest->is_main ? 1 : 0, $s->latest->year, $s->latest->id])
            ->values();

        $mainMaterial = $series->first(fn ($s) => $s->latest->is_main)?->latest;

        return view('soskam.index', compact('series', 'mainMaterial'));
    }
}
