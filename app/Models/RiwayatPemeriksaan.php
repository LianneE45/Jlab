<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPemeriksaan extends Model
{
    protected $table = 'riwayat_pemeriksaan';
    protected $guarded = ['id'];

    public function perangkat()
    {
        return $this->belongsTo(PerangkatJaringan::class, 'perangkat_id');
    }
}