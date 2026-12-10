@php
    $m = $material ?? null;
    $val = fn ($key, $default = null) => old($key, $m?->{$key} ?? $default);
    $inputCls = 'w-full rounded-xl border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white';
@endphp

<div class="p-6 sm:p-8 space-y-6">
    @if($errors->any())
        <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-300 px-4 py-3 rounded-xl text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Judul Materi <span class="text-red-500">*</span></label>
            <input type="text" name="title" value="{{ $val('title') }}" required list="soskamTitles" maxlength="255"
                placeholder="Misal: Slide Ke-UNESA-an & TOT Soskam" class="{{ $inputCls }}">
            <datalist id="soskamTitles">
                @foreach($titles as $t)
                    <option value="{{ $t }}">
                @endforeach
            </datalist>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                Judul yang <strong>sama persis</strong> dianggap satu seri: versi tahun terbaru tampil sebagai "Terbaru", tahun lainnya masuk riwayat.
            </p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tahun <span class="text-red-500">*</span></label>
            <input type="number" name="year" value="{{ $val('year', date('Y') + 1) }}" required min="2000" max="2100" class="{{ $inputCls }}">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tampil di halaman <span class="text-red-500">*</span></label>
        <select name="audience" required class="{{ $inputCls }}">
            <option value="kampus" @selected($val('audience', 'kampus') === 'kampus')>Info Kampus (untuk siswa dan umum)</option>
            <option value="soskam" @selected($val('audience', 'kampus') === 'soskam')>Soskam (materi delegasi)</option>
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kategori (label kecil di kartu)</label>
            <input type="text" name="category" value="{{ $val('category') }}" maxlength="80" placeholder="Misal: Materi Utama · PDF" class="{{ $inputCls }}">
        </div>
        <div class="flex flex-col gap-3 justify-end">
            <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                <input type="checkbox" name="is_main" value="1" @checked($val('is_main', false)) class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                Materi utama (dipakai tombol "Buka Slide" di halaman Soskam)
            </label>
            <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                <input type="checkbox" name="is_published" value="1" @checked($val('is_published', true)) class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                Tampilkan di halaman publik
            </label>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi Singkat</label>
        <textarea name="description" rows="3" maxlength="1000" class="{{ $inputCls }}">{{ $val('description') }}</textarea>
    </div>

    <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-4 space-y-4">
        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">Sumber materi (pilih salah satu)</p>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Unggah file (PDF / PPT / PPTX / DOC / DOCX, maks. 10 MB)</label>
            <input type="file" name="file" accept=".pdf,.ppt,.pptx,.doc,.docx"
                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-gray-700 dark:file:text-gray-300">
            @if($m?->file_path)
                <div class="mt-3 flex flex-wrap items-center gap-3 text-xs text-gray-600 dark:text-gray-400">
                    <span>File saat ini:
                        <a href="{{ $m->url }}" target="_blank" class="text-blue-600 dark:text-blue-400 underline">{{ $m->file_name }}</a>
                        @if($m->file_size_label) ({{ $m->file_size_label }}) @endif
                    </span>
                    <label class="inline-flex items-center gap-1.5">
                        <input type="checkbox" name="remove_file" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        Hapus file ini
                    </label>
                </div>
                <p class="text-xs text-gray-500 mt-1">Mengunggah file baru akan menggantikan file saat ini.</p>
            @endif
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Atau tautan eksternal (folder Drive, Linktree, situs resmi)</label>
            <input type="url" name="external_url" value="{{ $val('external_url') }}" maxlength="500" placeholder="https://..." class="{{ $inputCls }}">
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Jika file dan tautan sama-sama diisi, yang dipakai adalah file unggahan.</p>
        </div>
    </div>
</div>
