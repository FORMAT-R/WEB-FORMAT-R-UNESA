<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected static function booted(): void
    {
        // Pengaturan/kabinet berubah: hapus cache agar website langsung memakai data baru.
        static::saved(fn () => forget_site_cache());
        static::deleted(fn () => forget_site_cache());
    }
}
