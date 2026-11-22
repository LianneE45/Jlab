<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlamatIp extends Model
{
    protected $table = 'alamat_ip';
    protected $guarded = ['id'];

    public function perangkat()
    {
        return $this->belongsTo(PerangkatJaringan::class, 'perangkat_id');
    }
}