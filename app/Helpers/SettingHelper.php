<?php

if (!function_exists('get_setting')) {
    function get_setting($key, $default = null)
    {
        if (in_array($key, ['cabinetName', 'cabinetLogo', 'cabinetVision', 'cabinetMission'])) {
            $c = get_active_cabinet();
            if ($c) {
                if ($key == 'cabinetName') return $c->name;
                if ($key == 'cabinetLogo') return $c->logo;
                if ($key == 'cabinetVision') return $c->vision;
                if ($key == 'cabinetMission') return $c->mission;
            }
        }
        // Semua pengaturan dibaca sekali (1 kueri) lalu disimpan di cache.
        $settings = site_settings();
        return array_key_exists($key, $settings) && $settings[$key] !== null ? $settings[$key] : $default;
    }
}

if (!function_exists('get_active_cabinet')) {
    function get_active_cabinet()
    {
        // Disimpan sekali per request; cache dihapus otomatis saat kabinet diubah.
        // Cache hanya menyimpan data mentah (array), bukan objek model: Laravel menolak
        // membaca ulang objek dari cache. Null = tidak ada kabinet aktif.
        if (! app()->bound('format.active_cabinet')) {
            $attrs = \Illuminate\Support\Facades\Cache::remember(
                'format.active_cabinet.v2', 600,
                fn () => ['cabinet' => \App\Models\Cabinet::where('is_active', true)->first()?->getAttributes()]
            )['cabinet'];
            app()->instance('format.active_cabinet', [
                'cabinet' => $attrs ? (new \App\Models\Cabinet)->newFromBuilder($attrs) : null,
            ]);
        }
        return app('format.active_cabinet')['cabinet'];
    }
}

if (!function_exists('site_settings')) {
    /** Seluruh pengaturan website (key => value), di-cache 10 menit dan per request. */
    function site_settings(): array
    {
        if (! app()->bound('format.site_settings')) {
            app()->instance('format.site_settings', \Illuminate\Support\Facades\Cache::remember(
                'format.site_settings', 600,
                fn () => \App\Models\Setting::pluck('value', 'key')->all()
            ));
        }
        return app('format.site_settings');
    }
}

if (!function_exists('forget_site_cache')) {
    /** Dipanggil saat pengaturan atau kabinet berubah. */
    function forget_site_cache(): void
    {
        \Illuminate\Support\Facades\Cache::forget('format.site_settings');
        \Illuminate\Support\Facades\Cache::forget('format.active_cabinet.v2');
        app()->forgetInstance('format.site_settings');
        app()->forgetInstance('format.active_cabinet');
    }
}
