<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sertifikat extends Model
{
    protected $table = 'sertifikat';

    protected $guarded = [];

    public function permohonan()
    {
        return $this->belongsTo(PermohonanSertifikasi::class, 'id_permohonan');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_admin');
    }
}
