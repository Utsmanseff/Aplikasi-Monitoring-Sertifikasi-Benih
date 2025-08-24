<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tanaman extends Model
{
    protected $table = 'tanaman';

    protected $guarded = [];

    public function varietas()
    {
        return $this->hasMany(Varietas::class, 'id_tanaman');
    }
}
