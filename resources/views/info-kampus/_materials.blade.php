      <div class="sk-res-grid">
        @forelse($series as $item)
          @php($m = $item->latest)
          <div class="sk-res-item">
            <a href="{{ $m->url }}" target="_blank" rel="noopener noreferrer" class="sk-res-card {{ $m->is_main ? 'featured' : '' }}">
              <div>
                <span class="sk-tag">{{ $m->category ?: 'Materi' }}</span>
                <h4>{{ $m->title }} <span class="sk-year">{{ $m->year }}</span></h4>
                @if($m->description)<p>{{ $m->description }}</p>@endif
                <p class="sk-res-meta">Terbaru · {{ $m->year }} · diperbarui {{ $m->updated_at->translatedFormat('d M Y') }}@if($m->file_size_label) · {{ $m->file_size_label }}@endif</p>
              </div>
              <span class="sk-res-link">{{ $m->is_uploaded ? 'Buka / Unduh File' : 'Buka Tautan' }} <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M8.92 3 L5.96 3 C3.42 3 3 3.42 3 5.96 L3 11.99 C3 16.28 3.71 17 8.00 17 L14.03 17 C16.58 17 17 16.58 17 14.03 L17 11.07"/><path d="M12.15 3 L14.84 3 C16.03 3 17 3.96 17 5.15 L17 7.84 M16.36 3.63 L10 10"/></svg></span>
            </a>
            @if($item->history->isNotEmpty())
              <details class="sk-hist">
                <summary>Riwayat versi ({{ $item->history->count() }})</summary>
                <ul>
                  @foreach($item->history as $old)
                    <li>
                      <a href="{{ $old->url }}" target="_blank" rel="noopener noreferrer">Versi {{ $old->year }}</a>
                      <span>diunggah {{ $old->created_at->translatedFormat('d M Y') }} &middot; bukan versi terbaru</span>
                    </li>
                  @endforeach
                </ul>
              </details>
            @endif
          </div>
        @empty
          <p style="grid-column:1/-1;color:var(--sk-navy-soft);">Materi belum tersedia. Silakan cek kembali nanti.</p>
        @endforelse
      </div>
