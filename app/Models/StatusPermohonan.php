<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusPermohonan extends Model
{
    protected $table = 'status_permohonan';

    protected $guarded = [];

    public function permohonan()
    {
        return $this->hasMany(PermohonanSertifikasi::class, 'id_status_permohonan');
    }
}
