<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SoskamMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SoskamMaterialController extends Controller
{
    private const MAX_FILE_KB = 10240; // 10 MB

    public function index()
    {
        $series = SoskamMaterial::groupedSeries(SoskamMaterial::all())
            ->sortByDesc(fn ($s) => [$s->latest->year, $s->latest->id])
            ->values();

        return view('admin.soskam.index', compact('series'));
    }

    public function create(Request $request)
    {
        $titles = SoskamMaterial::query()->distinct()->orderBy('title')->pluck('title');
        $prefill = null;

        // "Unggah versi baru": salin metadata dari versi terbaru pada seri yang sama.
        if ($request->filled('title')) {
            $prefill = SoskamMaterial::where('title', $request->query('title'))
                ->orderByDesc('year')->orderByDesc('id')->first();
        }

        return view('admin.soskam.create', compact('titles', 'prefill'));
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        if (! $request->hasFile('file') && empty($validated['external_url'])) {
            return back()->withInput()->withErrors([
                'file' => 'Unggah file atau isi tautan eksternal (salah satu wajib).',
            ]);
        }

        $validated = $this->applyFile($request, $validated);
        $validated['is_main'] = $request->boolean('is_main');
        $validated['is_published'] = $request->boolean('is_published');

        SoskamMaterial::create($validated);

        return redirect()->route('admin.soskam-materi.index')
            ->with('success', 'Materi Soskam berhasil ditambahkan.');
    }

    public function edit(SoskamMaterial $material)
    {
        $titles = SoskamMaterial::query()->distinct()->orderBy('title')->pluck('title');

        return view('admin.soskam.edit', compact('material', 'titles'));
    }

    public function update(Request $request, SoskamMaterial $material)
    {
        $validated = $this->validated($request);
        unset($validated['file']);
        $removeFile = $request->boolean('remove_file');

        $willHaveFile = $request->hasFile('file') || ($material->file_path && ! $removeFile);
        if (! $willHaveFile && empty($validated['external_url'])) {
            return back()->withInput()->withErrors([
                'file' => 'Materi harus punya file atau tautan eksternal.',
            ]);
        }

        if ($removeFile && ! $request->hasFile('file')) {
            $this->deleteFile($material);
            $validated += ['file_path' => null, 'file_name' => null, 'file_size' => null];
        }

        if ($request->hasFile('file')) {
            $this->deleteFile($material);
            $validated = $this->applyFile($request, $validated);
        }
        // Catatan: jika file baru diunggah, file_path/name/size otomatis ditimpa oleh applyFile().

        $validated['is_main'] = $request->boolean('is_main');
        $validated['is_published'] = $request->boolean('is_published');

        $material->update($validated);

        return redirect()->route('admin.soskam-materi.index')
            ->with('success', 'Materi Soskam berhasil diperbarui.');
    }

    public function destroy(SoskamMaterial $material)
    {
        $this->deleteFile($material);
        $material->delete();

        return redirect()->route('admin.soskam-materi.index')
            ->with('success', 'Materi Soskam berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:80',
            'audience' => 'required|in:kampus,soskam',
            'description' => 'nullable|string|max:1000',
            'year' => 'required|integer|min:2000|max:2100',
            'file' => 'nullable|file|mimes:pdf,ppt,pptx,doc,docx|max:' . self::MAX_FILE_KB,
            'external_url' => 'nullable|url:http,https|max:500',
        ], [
            'file.max' => 'Ukuran file maksimal 10 MB. Kompres dulu file-nya.',
            'file.mimes' => 'Format file harus PDF, PPT, PPTX, DOC, atau DOCX.',
            'external_url.url' => 'Tautan harus diawali http:// atau https://',
        ]);
    }

    /** Simpan file unggahan dan isi kolom file_*; kolom "file" dari request dibuang. */
    private function applyFile(Request $request, array $validated): array
    {
        unset($validated['file']);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $validated['file_path'] = $file->store('soskam', 'public');
            $validated['file_name'] = $file->getClientOriginalName();
            $validated['file_size'] = $file->getSize();
        }

        return $validated;
    }

    private function deleteFile(SoskamMaterial $material): void
    {
        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }
    }
}
