<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cabinet extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'period', 'start_year', 'is_active', 'logo', 'vision', 'mission'];

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    protected static function booted(): void
    {
        // Pengaturan/kabinet berubah: hapus cache agar website langsung memakai data baru.
        static::saved(fn () => forget_site_cache());
        static::deleted(fn () => forget_site_cache());
    }
}
