<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspeksiLapangan extends Model
{
    protected $table = 'inspeksi_lapangan';

    protected $guarded = [];

    public function permohonan()
    {
        return $this->belongsTo(PermohonanSertifikasi::class, 'id_permohonan');
    }

    public function inspektor()
    {
        return $this->belongsTo(User::class, 'id_inspektor');
    }
}
