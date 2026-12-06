@extends('admin.layouts.app')

@section('title', 'Tambah Materi Soskam')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.soskam-materi.index') }}" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-xl transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $prefill ? 'Unggah Versi Baru' : 'Tambah Materi Soskam' }}</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
                @if($prefill)
                    Versi baru untuk seri "{{ $prefill->title }}". Versi sebelumnya ({{ $prefill->year }}) tetap tersimpan sebagai riwayat.
                @else
                    Unggah file atau tautkan materi untuk halaman Soskam.
                @endif
            </p>
        </div>
    </div>

    <form action="{{ route('admin.soskam-materi.store') }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
        @csrf
        @php
            // Prefill dari versi sebelumnya (tahun dinaikkan 1), kecuali ada old() hasil validasi gagal.
            $material = $prefill ? (clone $prefill)->forceFill([
                'year' => $prefill->year + 1,
                'file_path' => null, 'file_name' => null, 'file_size' => null, 'external_url' => null,
            ]) : null;
        @endphp
        @include('admin.soskam._form')
        <div class="bg-gray-50 dark:bg-gray-800/50 px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
            <a href="{{ route('admin.soskam-materi.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700 transition-colors">Batal</a>
            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm transition-colors shadow-sm shadow-blue-600/20">Simpan Materi</button>
        </div>
    </form>
</div>
@endsection
