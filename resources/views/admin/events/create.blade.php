@extends('admin.layouts.app')

@section('page-title', 'Buat Event Baru')

@section('content')
    <div class="space-y-8" x-data="eventForm()" x-init="initSortable()">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Buat Event Baru</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Tambahkan event atau program kerja baru</p>
            </div>
            <a href="{{ route('admin.events.index') }}" class="btn-secondary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M10 19l-7-7m0 0l7-7-7-7M14 18a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data"
            @submit="isSubmitting = true" class="space-y-8">
            @csrf

            @if ($errors->any())
                <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <section class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6 sm:p-8">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Informasi Event
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Judul Event <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="title" required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                            placeholder="Contoh: Latihan Dasar Kepemimpinan" value="{{ old('title') }}">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status Event <span
                                class="text-red-500">*</span></label>
                        <select name="status" x-model="status"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                            required>
                            <option value="upcoming">Akan Datang</option>
                            <option value="ongoing">Sedang Berlangsung</option>
                            <option value="completed">Selesai</option>
                        </select>
                    </div>
                    <div x-show="status === 'upcoming' || status === 'ongoing'" x-transition>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Link Pendaftaran
                            <span class="text-xs text-gray-500 font-normal ml-1">(Opsional)</span></label>
                        <input type="url" name="registration_link"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                            placeholder="Contoh: https://forms.gle/..." value="{{ old('registration_link') }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Mulai <span
                                class="text-red-500">*</span></label>
                        <input type="date" name="start_date"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                            required value="{{ old('start_date') }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Selesai <span
                                class="text-red-500">*</span></label>
                        <input type="date" name="end_date"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                            required value="{{ old('end_date') }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jumlah
                            Peserta</label>
                        <input type="number" name="participant_count"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                            min="0" placeholder="Kosongkan jika belum ada" value="{{ old('participant_count') }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Lokasi <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="location"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                            required placeholder="Contoh: Ruang T12.01" value="{{ old('location') }}">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Penyelenggara</label>
                        <select name="organizer"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                            <option value="FORMAT-R UNESA" {{ old('organizer') == 'FORMAT-R UNESA' ? 'selected' : '' }}>
                                FORMAT-R UNESA (Default)</option>
                            @foreach($departments as $dept)
                                @php 
                                                                $singkatan = strtoupper($dept->abbreviation ?: $dept->slug);
                                    $isBph = ($singkatan === 'BPH');
                                    $orgValue = $isBph ? 'BPH' : 'Departemen ' . $singkatan;
                                @endphp
                                <option value="{{ $orgValue }}" {{ old('organizer') == $orgValue ? 'selected' : '' }}>
                                    {{ $orgValue }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi Singkat <span
                            class="text-red-500">*</span></label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                        required placeholder="Penjelasan singkat mengenai event ini...">{{ old('description') }}</textarea>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Output / Luaran Kegiatan
                        <span class="text-xs text-gray-500 font-normal ml-2">(Opsional)</span></label>
                    <textarea name="output" rows="4"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                        placeholder="Tuliskan hasil kegiatan, pencapaian, atau output lainnya di sini...">{{ old('output') }}</textarea>
                    <p class="text-xs text-gray-500 mt-2">Gunakan Enter untuk membuat paragraf baru. Teks ini akan muncul di
                        bawah deskripsi pada halaman detail event.</p>
                </div>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Poster / Gambar
                            Utama</label>
                        <input type="file" name="image" accept="image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">File Proposal
                            (PDF)</label>
                        <input type="file" name="proposal_file" accept="application/pdf"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">File LPJ
                            (PDF)</label>
                        <input type="file" name="lpj_file" accept="application/pdf"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                </div>

                {{-- Panitia --}}
                <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Susunan Panitia</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Pilih dari fungsionaris (foto otomatis) atau isi & unggah manual.</p>
                        </div>
                        <button type="button" @click="addCommittee()"
                            class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-sm font-medium hover:bg-blue-200">
                            + Tambah Panitia
                        </button>
                    </div>
                    <div class="space-y-4" id="committees-container">
                        <template x-for="(c, idx) in committees" :key="c.key">
                            <div class="committee-item grid grid-cols-1 md:grid-cols-12 gap-4 items-end bg-gray-50 dark:bg-gray-800/50 p-4 rounded-xl border border-gray-200 dark:border-gray-700 relative pl-10"
                                :data-id="idx">
                                <!-- Drag Handle -->
                                <div
                                    class="absolute left-3 top-1/2 -translate-y-1/2 cursor-move text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 p-1 handle">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 8h16M4 16h16"></path>
                                    </svg>
                                </div>

                                <!-- Hidden ID, Sort Order & Existing Photo -->
                                <input type="hidden" :name="`committees[${idx}][id]`" :value="c.id || ''">
                                <input type="hidden" :name="`committees[${idx}][sort_order]`" :value="idx">
                                <input type="hidden" :name="`committees[${idx}][existing_photo]`" :value="c.existing_photo || ''">

                                <!-- Pilih Fungsionaris (Cari / Searchable) -->
                                <div class="md:col-span-3 relative" @click.away="c.openSearch = false">
                                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">
                                        Cari Fungsionaris <span class="font-normal text-gray-400">(Ketik nama)</span>
                                    </label>
                                    <div class="relative">
                                        <input type="text"
                                            x-model="c.searchQuery"
                                            @focus="c.openSearch = true"
                                            @input="c.openSearch = true"
                                            placeholder="Ketik untuk mencari..."
                                            class="w-full px-3 py-2 pr-8 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                        <button type="button" x-show="c.searchQuery" @click="clearMember(c)"
                                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-xs">
                                            &times;
                                        </button>
                                    </div>

                                    <!-- Dropdown List Hasil Pencarian -->
                                    <template x-if="c.openSearch">
                                    <div
                                        class="absolute z-30 left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg py-1 text-sm">
                                        <div @click="selectMember(c, null)"
                                            class="px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700">
                                            -- Input Manual (Kosongkan) --
                                        </div>
                                        <template x-for="m in getFilteredMembers(c.searchQuery)" :key="m.id">
                                            <div @click="selectMember(c, m)"
                                                class="px-3 py-2 hover:bg-blue-50 dark:hover:bg-gray-700 cursor-pointer flex items-center gap-2">
                                                <div class="w-6 h-6 rounded-full overflow-hidden bg-gray-200 flex-shrink-0 flex items-center justify-center text-xs">
                                                    <template x-if="m.photo_url">
                                                        <img :src="m.photo_url" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                                    </template>
                                                    <template x-if="!m.photo_url">
                                                        <span x-text="m.name.charAt(0)"></span>
                                                    </template>
                                                </div>
                                                <div class="truncate">
                                                    <span class="font-medium text-gray-800 dark:text-gray-200" x-text="m.name"></span>
                                                    <span class="text-xs text-gray-400 ml-1" x-text="`(${m.department ? (m.department.abbreviation || m.department.name) : '-'})`"></span>
                                                </div>
                                            </div>
                                        </template>
                                        <div x-show="getFilteredMembers(c.searchQuery).length === 0" class="px-3 py-2 text-xs text-gray-400">
                                            Tidak ada fungsionaris ditemukan
                                        </div>
                                    </div>
                                    </template>
                                </div>

                                <!-- Nama Panitia -->
                                <div class="md:col-span-3">
                                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Nama Panitia <span class="text-red-500">*</span></label>
                                    <input type="text" :name="`committees[${idx}][name]`" x-model="c.name"
                                        @input="clearCommitteeError(c, 'name')"
                                        :required="Boolean(c.name || c.role || c.preview_photo)"
                                        :class="c.errors?.name ? 'border-red-500' : 'border-gray-300 dark:border-gray-600'"
                                        class="w-full px-3 py-2 border rounded-lg bg-white dark:bg-gray-700 text-sm"
                                        placeholder="Nama Lengkap">
                                    <p x-show="c.errors?.name" x-text="c.errors?.name" class="text-xs text-red-500 mt-1"></p>
                                </div>

                                <!-- Jabatan / Role -->
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Jabatan <span class="text-red-500">*</span></label>
                                    <input type="text" :name="`committees[${idx}][role]`" x-model="c.role"
                                        @input="clearCommitteeError(c, 'role')"
                                        :required="Boolean(c.name || c.role || c.preview_photo)"
                                        :class="c.errors?.role ? 'border-red-500' : 'border-gray-300 dark:border-gray-600'"
                                        placeholder="Cth: Ketua Pelaksana"
                                        class="w-full px-3 py-2 border rounded-lg bg-white dark:bg-gray-700 text-sm">
                                    <p x-show="c.errors?.role" x-text="c.errors?.role" class="text-xs text-red-500 mt-1"></p>
                                </div>

                                <!-- Foto Panitia -->
                                <div class="md:col-span-3">
                                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">
                                        Foto Panitia <span class="font-normal" x-show="c.preview_photo">(Otomatis/Ganti)</span>
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <div class="w-10 h-10 rounded-lg overflow-hidden flex items-center justify-center flex-shrink-0 border border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-800 text-gray-400">
                                            <template x-if="c.preview_photo">
                                                <img :src="c.preview_photo" loading="lazy" decoding="async" class="w-full h-full object-cover object-top">
                                            </template>
                                            <template x-if="!c.preview_photo">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                    <path fill-rule="evenodd" d="M12 2a5 5 0 100 10 5 5 0 000-10zm-7 14a7 7 0 1114 0H5z" clip-rule="evenodd" />
                                                </svg>
                                            </template>
                                        </div>
                                        <input type="file" :name="`committees[${idx}][photo]`" accept="image/*"
                                            @change="onPhotoChange($event, c)"
                                            class="w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700">
                                    </div>
                                    <p x-show="c.errors?.photo" x-text="c.errors?.photo" class="text-xs text-red-500 mt-1"></p>
                                </div>

                                <!-- Action Buttons -->
                                <div class="md:col-span-1 flex justify-end pb-1">
                                    <button type="button" @click="removeCommittee(idx)"
                                        class="text-red-500 hover:text-red-700 p-2" title="Hapus Panitia">Hapus</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
                </div>

                {{-- Pemateri --}}
                <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Susunan Pemateri</h3>
                        <button type="button" @click="addSpeaker()"
                            class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-sm font-medium hover:bg-green-200">
                            + Tambah Pemateri
                        </button>
                    </div>
                    <div class="space-y-4" id="speakers-container">
                        <template x-for="(s, idx) in speakers" :key="s.id || ('s'+idx)">
                            <div class="speaker-item grid grid-cols-1 md:grid-cols-12 gap-4 items-end bg-gray-50 dark:bg-gray-800/50 p-4 rounded-xl border border-gray-200 dark:border-gray-700 relative pl-10"
                                :data-id="idx">
                                <!-- Drag Handle -->
                                <div
                                    class="absolute left-3 top-1/2 -translate-y-1/2 cursor-move text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 p-1 handle-speaker">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 8h16M4 16h16"></path>
                                    </svg>
                                </div>

                                <!-- Hidden Sort Order -->
                                <input type="hidden" :name="`speakers[${idx}][sort_order]`" :value="idx">

                                <div class="md:col-span-3">
                                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Nama
                                        Pemateri</label>
                                    <input type="text" :name="`speakers[${idx}][name]`" x-model="s.name"
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm">
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Role
                                        (Opsional)</label>
                                    <input type="text" :name="`speakers[${idx}][role]`" x-model="s.role"
                                        placeholder="Cth: Narasumber"
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm">
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Topik
                                        (Opsional)</label>
                                    <input type="text" :name="`speakers[${idx}][topic]`" x-model="s.topic"
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm">
                                </div>
                                <div class="md:col-span-2">
                                    <label
                                        class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-2">Foto</label>
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 border border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-800 text-gray-400">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path fill-rule="evenodd"
                                                    d="M12 2a5 5 0 100 10 5 5 0 000-10zm-7 14a7 7 0 1114 0H5z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <input type="file" :name="`speakers[${idx}][photo]`" accept="image/*"
                                            class="w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700">
                                    </div>
                                </div>
                                <div class="md:col-span-1 flex justify-end pb-1">
                                    <button type="button" @click="removeSpeaker(idx)"
                                        class="text-red-500 hover:text-red-700 p-2">Hapus</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Dokumentasi (Hanya untuk Ongoing & Completed) --}}
                <div x-show="status === 'ongoing' || status === 'completed'"
                    class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700" style="display: none;">
                    <input type="hidden" name="documentations_submitted" value="1">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Dokumentasi (Maks. 15)</h3>
                            <p class="text-xs text-gray-500">Berlaku untuk event berjalan & selesai.</p>
                        </div>
                        <button type="button" @click="addDoc()" x-show="documentations.length < 15"
                            class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-sm font-medium hover:bg-blue-200">
                            + Tambah Foto
                        </button>
                    </div>
                    <div class="space-y-4">
                        <template x-for="(d, idx) in documentations" :key="d.id || idx">
                            <div
                                class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end bg-gray-50 dark:bg-gray-800/50 p-4 rounded-xl border border-gray-200 dark:border-gray-700">
                                <div class="md:col-span-1">
                                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Foto
                                        Dokumentasi</label>
                                    <input type="file" :name="`documentations[${idx}][photo]`" accept="image/*"
                                        class="w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700"
                                        :disabled="status === 'upcoming'" required>
                                </div>
                                <div class="flex justify-end pb-1 h-full items-start">
                                    <button type="button" @click="removeDoc(idx)"
                                        class="text-red-500 hover:text-red-700 p-2 bg-red-50 dark:bg-red-900/30 rounded-lg">Hapus
                                        Foto</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3 border-t border-gray-100 dark:border-gray-700 pt-6">
                    <button type="button" @click="window.history.back()" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary px-8" :disabled="isSubmitting">
                        <span x-show="!isSubmitting">Simpan Event</span>
                        <span x-show="isSubmitting">Menyimpan...</span>
                    </button>
                </div>
            </section>
        </form>
    </div>

    @push('scripts')
        @php
            $committeeErrorMap = [];
            foreach ($errors->getBag('default')->getMessages() as $key => $messages) {
                if (preg_match('/^committees\.(\d+)\.(name|role|photo)$/', $key, $matches)) {
                    $committeeErrorMap[(int) $matches[1]][$matches[2]] = $messages[0] ?? '';
                }
            }
        @endphp
        <script>
            function eventForm() {
                const committeeErrors = {!! json_encode((object) $committeeErrorMap) !!};

                const membersData = {!! json_encode($members->map(function($m) {
                    return [
                        'id' => $m->id,
                        'name' => $m->name,
                        'photo' => $m->photo,
                        'photo_url' => $m->photo ? \Illuminate\Support\Facades\Storage::url($m->photo) : null,
                        'department' => $m->department ? [
                            'name' => $m->department->name,
                            'abbreviation' => $m->department->abbreviation,
                        ] : null
                    ];
                })) !!};

                return {
                    isSubmitting: false,
                    status: '{{ old('status', 'upcoming') }}',
                    members: membersData,
                    committees: {!! json_encode(old('committees', [['name' => '', 'role' => '', 'photo' => null, 'existing_photo' => null, 'preview_photo' => null, 'member_id' => '', 'sort_order' => 0]])) !!}.map((c, i) => {
                        const existingPhoto = c.existing_photo || (typeof c.photo === 'string' ? c.photo : null);
                        const matchedMember = c.member_id ? membersData.find(m => m.id == c.member_id) : membersData.find(m => m.name && m.name.toLowerCase().trim() === (c.name || '').toLowerCase().trim());
                        return { 
                            ...c, 
                            id: c.id || '',
                            key: c.id ? 'existing-' + c.id : 'new-' + (Date.now() + i),
                            existing_photo: existingPhoto,
                            preview_photo: c.preview_photo || (existingPhoto ? (existingPhoto.startsWith('http') || existingPhoto.startsWith('/storage') ? existingPhoto : '/storage/' + existingPhoto) : null),
                            member_id: c.member_id || (matchedMember ? matchedMember.id : ''),
                            searchQuery: matchedMember ? matchedMember.name : (c.name || ''),
                            openSearch: false,
                            errors: committeeErrors[i] || {}
                        };
                    }),
                    speakers: {!! json_encode(old('speakers', [['name' => '', 'role' => '', 'topic' => '', 'photo' => null, 'sort_order' => 0]])) !!}.map((s, i) => ({ ...s, id: s.id || Date.now() + i + 1000 })),
                    documentations: {!! json_encode(old('documentations', [])) !!},
                    addCommittee() {
                        this.committees.push({ 
                            id: '',
                            key: 'new-' + Date.now() + '-' + Math.random().toString(36).slice(2),
                            name: '', 
                            role: '', 
                            photo: null, 
                            existing_photo: null, 
                            preview_photo: null, 
                            member_id: '', 
                            searchQuery: '',
                            openSearch: false,
                            sort_order: this.committees.length,
                            errors: {}
                        });
                    },
                    clearCommitteeError(committee, field) {
                        if (committee.errors && committee.errors[field]) {
                            committee.errors[field] = '';
                        }
                    },
                    removeCommittee(idx) { 
                        window.confirmDelete('Apakah Anda yakin ingin menghapus panitia ini?', () => {
                            this.committees.splice(idx, 1); 
                        });
                    },
                    getFilteredMembers(query) {
                        if (!query || query.trim() === '') return this.members;
                        const q = query.toLowerCase().trim();
                        return this.members.filter(m => m.name.toLowerCase().includes(q) || (m.department && (m.department.name.toLowerCase().includes(q) || (m.department.abbreviation && m.department.abbreviation.toLowerCase().includes(q)))));
                    },
                    selectMember(committee, member) {
                        committee.openSearch = false;
                        if (!member) {
                            committee.member_id = '';
                            committee.searchQuery = '';
                            return;
                        }
                        committee.member_id = member.id;
                        committee.searchQuery = member.name;
                        committee.name = member.name;
                        if (member.photo) {
                            committee.existing_photo = member.photo;
                            committee.preview_photo = member.photo_url;
                        } else {
                            committee.existing_photo = null;
                            committee.preview_photo = null;
                        }
                    },
                    clearMember(committee) {
                        committee.member_id = '';
                        committee.searchQuery = '';
                        committee.name = '';
                        committee.existing_photo = null;
                        committee.preview_photo = null;
                    },
                    onPhotoChange(event, committee) {
                        const file = event.target.files[0];
                        if (file) {
                            committee.preview_photo = URL.createObjectURL(file);
                            this.clearCommitteeError(committee, 'photo');
                        }
                    },
                    addSpeaker() {
                        this.speakers.push({ id: Date.now(), name: '', role: '', topic: '', photo: null, sort_order: this.speakers.length });
                    },
                    removeSpeaker(idx) { 
                        window.confirmDelete('Apakah Anda yakin ingin menghapus pemateri ini?', () => {
                            this.speakers.splice(idx, 1); 
                        });
                    },
                    addDoc() { if (this.documentations.length < 15) this.documentations.push({ id: Date.now() + Math.random(), title: '', photo: null }); },
                    removeDoc(idx) { 
                        window.confirmDelete('Apakah Anda yakin ingin menghapus foto dokumentasi ini?', () => {
                            this.documentations.splice(idx, 1); 
                        });
                    },

                    initSortable() {
                        let el = document.getElementById('committees-container');
                        if (el) {
                            Sortable.create(el, {
                                handle: '.handle',
                                animation: 150,
                                forceFallback: true, // This enables autoscroll in most edge cases
                                scroll: true, // Enable native scrolling
                                scrollSensitivity: 80, // Pixels from edge to trigger scroll
                                scrollSpeed: 20, // Scroll speed
                                bubbleScroll: true, // Allows window to scroll if parent is un-scrollable
                                onEnd: (evt) => {
                                    // Update the array order based on DOM changes
                                    let oldIndex = evt.oldIndex;
                                    let newIndex = evt.newIndex;
                                    if (oldIndex !== newIndex) {
                                        // Extract the moved item
                                        let movedItem = this.committees.splice(oldIndex, 1)[0];
                                        // Insert it at the new position
                                        this.committees.splice(newIndex, 0, movedItem);
                                    }
                                }
                            });
                        }

                        let elSpeakers = document.getElementById('speakers-container');
                        if (elSpeakers) {
                            Sortable.create(elSpeakers, {
                                handle: '.handle-speaker',
                                animation: 150,
                                forceFallback: true,
                                scroll: true,
                                scrollSensitivity: 80,
                                scrollSpeed: 20,
                                bubbleScroll: true,
                                onEnd: (evt) => {
                                    let oldIndex = evt.oldIndex;
                                    let newIndex = evt.newIndex;
                                    if (oldIndex !== newIndex) {
                                        let movedItem = this.speakers.splice(oldIndex, 1)[0];
                                        this.speakers.splice(newIndex, 0, movedItem);
                                    }
                                }
                            });
                        }
                    }
                }
            }
        </script>
    @endpush
@endsection