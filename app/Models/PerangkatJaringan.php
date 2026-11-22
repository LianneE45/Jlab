<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerangkatJaringan extends Model
{
    protected $table = 'perangkat_jaringan';
    protected $guarded = ['id'];

    public function alamatIp()
    {
        return $this->hasMany(AlamatIp::class, 'perangkat_id');
    }

    public function insiden()
    {
        return $this->hasMany(InsidenJaringan::class, 'perangkat_id');
    }

    public function riwayatPemeriksaan()
    {
        return $this->hasMany(RiwayatPemeriksaan::class, 'perangkat_id');
    }
}