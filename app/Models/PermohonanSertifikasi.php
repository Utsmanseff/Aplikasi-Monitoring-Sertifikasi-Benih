<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermohonanSertifikasi extends Model
{
    protected $table = 'permohonan_sertifikasi';

    protected $guarded = [];

    public function pemohon()
    {
        return $this->belongsTo(Pemohon::class, 'id_pemohon');
    }

    public function varietas()
    {
        return $this->belongsTo(Varietas::class, 'id_varietas')->with('tanaman');
    }

    public function kelasBenih()
    {
        return $this->belongsTo(KelasBenih::class, 'id_kelas_benih');
    }

    public function statusPermohonan()
    {
        return $this->belongsTo(StatusPermohonan::class, 'id_status_permohonan');
    }

    public function inspeksiLapangan()
    {
        return $this->hasOne(InspeksiLapangan::class, 'id_permohonan');
    }

    public function pengujianBenih()
    {
        return $this->hasOne(PengujianBenih::class, 'id_permohonan');
    }

    public function sertifikat()
    {
        return $this->hasOne(Sertifikat::class, 'id_permohonan');
    }

    // app/Models/Permohonan.php

protected static function boot()
{
    parent::boot();

    static::updating(function ($permohonan) {
        if (($permohonan->id_status_permohonan == 3 || $permohonan->id_status_permohonan == 4) 
            && $permohonan->tanggal_disetujui === null) {
            $permohonan->tanggal_disetujui = now();
        }
    });
}
}
