<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusPemohon extends Model
{
    protected $table = 'status_pemohon';

    protected $guarded = [];

    public function pemohons()
    {
        return $this->hasMany(Pemohon::class);
    }
}
