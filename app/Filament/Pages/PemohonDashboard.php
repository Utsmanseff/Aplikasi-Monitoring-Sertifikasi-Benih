<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use App\Models\PermohonanSertifikasi;
use App\Models\InspeksiLapangan;
use App\Models\PengujianBenih;
use App\Models\Sertifikat;

class PemohonDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';
    protected static string $view = 'filament.pages.pemohon-dashboard';
    protected static ?string $title = 'Monitoring';
    
    public ?PermohonanSertifikasi $permohonan = null;
    public ?InspeksiLapangan $inspeksiLapangan = null;
    public ?PengujianBenih $pengujianBenih = null;
    public ?Sertifikat $sertifikat = null;

    public static function canAccess(): bool
    {
        return Auth::user()?->role === 'pemohon';
    }

    public static function shouldRegister(): bool
    {
        return Auth::user()->role === 'pemohon';
    }

    public static function getNavigationLabel(): string
    {
        return 'Monitoring';
    }

    public function mount()
    {
        // Ambil data user yang login
        $user = Auth::user();
        
        if ($user && $user->pemohon) {
            // Ambil permohonan terakhir dari pemohon
            $this->permohonan = PermohonanSertifikasi::where('id_pemohon', $user->pemohon->id)
                ->with(['statusPermohonan', 'inspeksiLapangan', 'pengujianBenih', 'sertifikat'])
                ->latest()
                ->first();

            if ($this->permohonan) {
                $this->inspeksiLapangan = $this->permohonan->inspeksiLapangan;
                $this->pengujianBenih = $this->permohonan->pengujianBenih;
                $this->sertifikat = $this->permohonan->sertifikat;
            }
        }
    }

    protected function getHeaderWidgets(): array
    {
        return [];
    }
}