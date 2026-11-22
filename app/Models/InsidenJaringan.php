<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InsidenJaringan extends Model
{
    protected $table = 'insiden_jaringan';
    protected $guarded = ['id'];

    public function perangkat()
    {
        return $this->belongsTo(PerangkatJaringan::class, 'perangkat_id');
    }
}