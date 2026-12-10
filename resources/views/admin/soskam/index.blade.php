@extends('admin.layouts.app')

@section('title', 'Materi Soskam')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Materi Soskam</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Kelola file dan tautan materi di halaman <a href="{{ route('info-kampus.index') }}" target="_blank" class="text-blue-600 dark:text-blue-400 underline">Info Kampus</a> dan <a href="{{ route('soskam') }}" target="_blank" class="text-blue-600 dark:text-blue-400 underline">Soskam</a>. Judul yang sama dianggap satu seri; tahun tertinggi otomatis jadi "Terbaru".</p>
        </div>
        <div class="flex items-center gap-2">
        <a href="{{ route('admin.soskam-materi.panduan') }}" class="inline-flex items-center justify-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm font-medium rounded-xl transition-colors gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            Panduan
        </a>
        <a href="{{ route('admin.soskam-materi.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors shadow-sm shadow-blue-600/20 gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Tambah Materi
        </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-300 px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse($series as $s)
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-gray-100 dark:border-gray-700">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ $s->latest->title }}</h3>
                        <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">Halaman: {{ $s->latest->audience === 'soskam' ? 'Soskam' : 'Info Kampus' }}</span>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $s->history->count() + 1 }} versi</p>
                    </div>
                    <a href="{{ route('admin.soskam-materi.create', ['title' => $s->latest->title]) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/30 dark:text-blue-300 rounded-lg transition-colors">
                        + Unggah versi baru
                    </a>
                </div>
                <div class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($s->history->prepend($s->latest) as $m)
                        <div class="px-5 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $m->year }}</span>
                                    @if($loop->first)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">Terbaru</span>
                                    @endif
                                    @if($m->is_main)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">Utama</span>
                                    @endif
                                    @unless($m->is_published)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300">Disembunyikan</span>
                                    @endunless
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 truncate">
                                    @if($m->is_uploaded)
                                        File: {{ $m->file_name }} @if($m->file_size_label) ({{ $m->file_size_label }}) @endif
                                    @else
                                        Tautan: {{ $m->external_url }}
                                    @endif
                                    · diperbarui {{ $m->updated_at->translatedFormat('d M Y') }}
                                </p>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                @if($m->url)
                                    <a href="{{ $m->url }}" target="_blank" rel="noopener" class="px-2.5 py-1.5 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">Buka</a>
                                @endif
                                <a href="{{ route('admin.soskam-materi.edit', $m) }}" class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition-colors" title="Ubah">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                </a>
                                <form action="{{ route('admin.soskam-materi.destroy', $m) }}" method="POST" class="inline" data-confirm="Yakin ingin menghapus materi {{ $m->title }} ({{ $m->year }})? File yang diunggah ikut terhapus.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-colors" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-8 text-center text-gray-500 dark:text-gray-400">
                <p>Belum ada materi. Klik "Tambah Materi" atau jalankan seeder untuk mengisi materi awal.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
