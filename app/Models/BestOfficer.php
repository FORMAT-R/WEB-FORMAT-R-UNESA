<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BestOfficer extends Model
{
    protected $fillable = ['member_id', 'name', 'department', 'photo', 'month', 'year', 'reason'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function scopeLatestPeriod($query)
    {
        $monthOrderSql = "CASE month 
            WHEN 'Januari' THEN 1 
            WHEN 'Februari' THEN 2 
            WHEN 'Maret' THEN 3 
            WHEN 'April' THEN 4 
            WHEN 'Mei' THEN 5 
            WHEN 'Juni' THEN 6 
            WHEN 'Juli' THEN 7 
            WHEN 'Agustus' THEN 8 
            WHEN 'September' THEN 9 
            WHEN 'Oktober' THEN 10 
            WHEN 'November' THEN 11 
            WHEN 'Desember' THEN 12 
            ELSE 0 END";

        return $query->orderBy('year', 'desc')
            ->orderByRaw("$monthOrderSql DESC")
            ->orderBy('created_at', 'desc');
    }
}
