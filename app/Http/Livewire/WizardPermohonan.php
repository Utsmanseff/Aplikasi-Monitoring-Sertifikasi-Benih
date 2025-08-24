<?php

namespace App\Http\Livewire;

use App\Models\InspeksiLapangan;
use App\Models\PengujianBenih;
use App\Models\PermohonanSertifikasi;
use App\Models\Sertifikat;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class WizardPermohonan extends Component
{
    public $permohonan = null;
    public $hasilInspeksi = null;
    public $hasilPengujian = null;
    public $sertifikat = null;

    public function mount()
    {
        $this->permohonan = PermohonanSertifikasi::where('id_pemohon', Auth::id())->first();

        if ($this->permohonan) {
            $this->hasilInspeksi = InspeksiLapangan::where('id_permohonan', $this->permohonan->id)->first();
            $this->hasilPengujian = PengujianBenih::where('id_permohonan', $this->permohonan->id)->first();
            $this->sertifikat = Sertifikat::where('id_permohonan', $this->permohonan->id)->first();
        }
    }

    public function render()
    {
        return view('livewire.wizard-permohonan');
    }
}