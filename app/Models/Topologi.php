<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topologi extends Model
{
    protected $table = 'topologi';
    protected $guarded = ['id'];

    public function perangkatAsal()
    {
        return $this->belongsTo(PerangkatJaringan::class, 'perangkat_asal_id');
    }

    public function perangkatTujuan()
    {
        return $this->belongsTo(PerangkatJaringan::class, 'perangkat_tujuan_id');
    }
}