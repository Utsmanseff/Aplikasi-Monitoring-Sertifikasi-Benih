<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Varietas extends Model
{
    protected $table = 'varietas';

    protected $guarded = [];

    public function tanaman()
    {
        return $this->belongsTo(Tanaman::class, 'id_tanaman');
    }

    public function permohonan()
    {
        return $this->hasMany(PermohonanSertifikasi::class, 'id_varietas');
    }
}
