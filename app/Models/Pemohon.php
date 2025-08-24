<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemohon extends Model
{
    protected $table = 'pemohon';

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function statusPemohon()
    {
        return $this->belongsTo(StatusPemohon::class, 'status_pemohon_id');
    }

    public function permohonan()
    {
        return $this->hasMany(PermohonanSertifikasi::class, 'id_pemohon');
    }
}
