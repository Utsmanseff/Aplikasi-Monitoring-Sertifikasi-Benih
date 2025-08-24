<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tanaman;

class TanamanSeeder extends Seeder
{
    public function run()
    {
        $tanamanList = [
            'Padi',
            'Jagung',
            'Kedelai',
            'Kacang Tanah',
            'Kacang Hijau',
            'Singkong',
            'Ubi Jalar',
            'Gandum'
        ];

        foreach ($tanamanList as $tanaman) {
            Tanaman::create(['nama_tanaman' => $tanaman]);
        }
    }
}

