<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Varietas;
use App\Models\Tanaman;

class VarietasSeeder extends Seeder
{
    public function run()
    {
        $varietasList = [
            'Padi' => ['IR64', 'Ciherang', 'Inpari 32', 'Sinta Nur'],
            'Jagung' => ['BISI 18', 'Pioneer P32', 'NK 33', 'BIMA 20'],
            'Kedelai' => ['Anjasmoro', 'Grobogan', 'Detam 1', 'Dena 1'],
            'Kacang Tanah' => ['Hypoma 1', 'Tuban', 'Gajah', 'Sima'],
            'Kacang Hijau' => ['Vima 1', 'Vima 2', 'Kenari', 'Betet'],
            'Singkong' => ['UJ-3', 'Malang 4', 'Lanting', 'Adira 4'],
            'Ubi Jalar' => ['Beta 1', 'Antin 1', 'Cilembu', 'Beniazuma'],
            'Gandum' => ['G11', 'G12', 'G20', 'G30']
        ];

        foreach ($varietasList as $tanaman => $varietas) {
            $tanamanModel = Tanaman::where('nama_tanaman', $tanaman)->first();
            
            if ($tanamanModel) {
                foreach ($varietas as $varietasNama) {
                    Varietas::create([
                        'id_tanaman' => $tanamanModel->id,
                        'nama_varietas' => $varietasNama
                    ]);
                }
            }
        }
    }
}

