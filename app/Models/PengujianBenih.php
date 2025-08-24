<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengujianBenih extends Model
{
    protected $table = 'pengujian_benih';

    protected $guarded = [];

    public function permohonan()
    {
        return $this->belongsTo(PermohonanSertifikasi::class, 'id_permohonan');
    }

    public function penguji()
    {
        return $this->belongsTo(User::class, 'id_penguji');
    }
}
