<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelasBenih extends Model
{
    protected $table = 'kelas_benih';

    protected $guarded = [];

    public function permohonan()
    {
        return $this->hasMany(PermohonanSertifikasi::class, 'id_kelas_benih');
    }
}
