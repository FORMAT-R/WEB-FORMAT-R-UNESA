<style>
  .ik-tabs { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 22px; padding: 6px; border-radius: 16px; background: rgba(127, 150, 190, 0.14); width: fit-content; max-width: 100%; }
  .ik-tabs a { padding: 9px 16px; border-radius: 11px; font-size: 13.5px; font-weight: 700; color: #4C5A70; text-decoration: none; }
  .ik-tabs a:hover { background: rgba(29, 93, 191, 0.1); }
  .ik-tabs a.active { background: #1D5DBF; color: #FFFFFF; }
  body.dark .ik-tabs a { color: #AFC0DA; }
  body.dark .ik-tabs a.active { background: #4E8FE0; color: #08162B; }
</style>
<nav class="ik-tabs" aria-label="Info Kampus">
  <a href="{{ route('info-kampus.index') }}" @class(['active' => $active === 'kampus'])>Kampus &amp; Jalur Masuk</a>
  <a href="{{ route('info-kampus.prediksi') }}" @class(['active' => $active === 'prediksi'])>Prediksi</a>
</nav>
