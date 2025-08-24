<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Pemohon;
use App\Models\PengujianBenih;
use App\Models\InspeksiLapangan;
use Illuminate\Support\HtmlString;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\PermohonanSertifikasi;
use Filament\Notifications\Notification;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class StatsDashboard extends BaseWidget
{
    protected function getStats(): array
    {
        $user = Auth::user();
    
        // Untuk Admin
        if ($user->role === 'admin') {
            $stats = [];
        
            // Pemohon Baru yang Belum Diverifikasi
            $pemohonBaru = Pemohon::whereNull('user_id')->get();
            foreach ($pemohonBaru as $pemohon) {
                $stats[] = Stat::make(
                    "Pemohon Baru: {$pemohon->nama_lengkap}",
                    'Belum Diverifikasi'
                )
                ->description(
                    new HtmlString(
                        "NIK: {$pemohon->nik}" .
                        '<div class="mt-2 flex gap-2">' .
                            '<a href="' . route('filament.admin.resources.pemohons.view', $pemohon) . '" target="_blank" class="text-primary-600 hover:text-primary-500">' .
                                '<x-heroicon-o-eye class="w-5 h-5 inline"/> Lihat' .
                            '</a>' .
                            '<button wire:click="createUser(' . $pemohon->id . ')" class="text-success-600 hover:text-success-500">' .
                                '<x-heroicon-o-check-circle class="w-5 h-5 inline"/> Verifikasi' .
                            '</button>' .
                        '</div>'
                    )
                )
                ->icon('heroicon-o-user')
                ->extraAttributes([
                    'class' => 'flex flex-col gap-2',
                ]);
            }
        
            // Permohonan Menunggu dan Diproses
            $permohonanMenunggu = PermohonanSertifikasi::with('pemohon', 'varietas', 'statusPermohonan')
            ->whereHas('statusPermohonan', function($query) {
                $query->whereIn('nama_status', ['Menunggu', 'Diproses']);
            })
            ->get();

        foreach ($permohonanMenunggu as $permohonan) {
            $keterangan = '';
            if ($permohonan->statusPermohonan->nama_status === 'Diproses') {
                $inspeksiLapangan = InspeksiLapangan::where('id_permohonan', $permohonan->id)->first();
                $pengujianBenih = PengujianBenih::where('id_permohonan', $permohonan->id)->first();

                if (!$inspeksiLapangan) {
                    $keterangan = 'Sedang dalam proses inspeksi lapangan';
                } elseif (!$pengujianBenih) {
                    $keterangan = 'Sedang dalam proses pengujian benih';
                }
            }

            $stats[] = Stat::make(
                $permohonan->pemohon->nama_lengkap,
                $permohonan->statusPermohonan->nama_status
            )
            ->description(
                (function () use ($keterangan, $permohonan) {
                    $baseText = $keterangan ?: "Tanaman: {$permohonan->varietas->nama_varietas}";
                    
                    return new HtmlString(
                        $baseText . 
                        '<div class="mt-2 flex gap-2">' .
                            '<a href="' . route('filament.admin.resources.permohonan-sertifikasis.view', $permohonan) . '" target="_blank" class="text-primary-600 hover:text-primary-500">' .
                                '<x-heroicon-o-eye class="w-5 h-5 inline"/> Lihat' .
                            '</a>' .
                            ($permohonan->statusPermohonan->nama_status === 'Menunggu' ? 
                                '<button wire:click="setujuiPermohonan(' . $permohonan->id . ')" class="text-success-600 hover:text-success-500">' .
                                    '<x-heroicon-o-check-circle class="w-5 h-5 inline"/> Setujui' .
                                '</button>' 
                            : '') .
                        '</div>'
                    );
                })()
            )
            ->icon('heroicon-o-document-text')
            ->extraAttributes([
                'class' => 'flex flex-col gap-2',
            ]);
        }

            $permohonanSelesai = PermohonanSertifikasi::with('pemohon', 'sertifikat')
                ->whereHas('statusPermohonan', function($query) {
                    $query->where('nama_status', 'Disetujui');
                })
                ->whereDoesntHave('sertifikat')
                ->get();
    
            foreach ($permohonanSelesai as $permohonan) {
                $stats[] = Stat::make(
                    $permohonan->pemohon->nama_lengkap, 
                    'Klik untuk melengkapi'
                )
                ->description('Klik di sini untuk melengkapi data sertifikat')
                ->icon('heroicon-o-document-plus')
                ->url(route('filament.admin.resources.sertifikats.create', ['permohonan_id' => $permohonan->id]));
            }
    
            return $stats;
        }
    
        // Untuk Inspektor
        if ($user->role === 'inspektor') {
            $permohonanInspeksi = PermohonanSertifikasi::with('pemohon', 'varietas')
                ->whereHas('statusPermohonan', function($query) {
                    $query->where('nama_status', 'Diproses');
                })
                ->whereDoesntHave('inspeksiLapangan')
                ->get();
        
            $stats = [];
            if ($permohonanInspeksi->isEmpty()) {
                $stats[] = Stat::make('Tidak Ada Tugas', 'Menunggu')
                    ->description('Saat ini tidak ada permohonan yang membutuhkan inspeksi lapangan')
                    ->icon('heroicon-o-check-circle');
            } else {
                foreach ($permohonanInspeksi as $permohonan) {
                    $stats[] = Stat::make(
                        $permohonan->pemohon->nama_lengkap, 
                        'Butuh Inspeksi Lapangan'
                    )
                    ->description("Tanaman: {$permohonan->varietas->nama_varietas}")
                    ->icon('heroicon-o-map')
                    ->url(route('filament.admin.resources.inspeksi-lapangans.create', ['permohonan_id' => $permohonan->id]));
                }
            }
        
            return $stats;
        }
        
        // Untuk Penguji
        if ($user->role === 'penguji') {
            $permohonanUji = PermohonanSertifikasi::with('pemohon', 'varietas')
                ->whereHas('statusPermohonan', function($query) {
                    $query->where('nama_status', 'Diproses');
                })
                ->whereHas('inspeksiLapangan')
                ->whereDoesntHave('pengujianBenih')
                ->get();
        
            $stats = [];
            if ($permohonanUji->isEmpty()) {
                $stats[] = Stat::make('Tidak Ada Tugas', 'Menunggu')
                    ->description('Saat ini tidak ada permohonan yang membutuhkan pengujian benih')
                    ->icon('heroicon-o-check-circle');
            } else {
                foreach ($permohonanUji as $permohonan) {
                    $stats[] = Stat::make(
                        $permohonan->pemohon->nama_lengkap, 
                        'Butuh Pengujian Benih'
                    )
                    ->description("Tanaman: {$permohonan->varietas->nama_varietas}")
                    ->icon('heroicon-o-beaker')
                    ->url(route('filament.admin.resources.pengujian-benihs.create', ['permohonan_id' => $permohonan->id]));
                }
            }
        
            return $stats;
        }
    
        // Default untuk pemohon (tidak perlu diubah)
        return $this->getPemohonStats();
    }
    
    protected function getPemohonStats(): array
    {
        $user = Auth::user();
        $pemohon = $user->pemohon;
        $permohonan = PermohonanSertifikasi::where('id_pemohon', $pemohon->id)->first();
    
        if (!$permohonan) {
            return [
                Stat::make('Status Permohonan', 'Menunggu')
                    ->description('Silahkan ajukan permohonan sertifikasi')
                    ->icon('heroicon-o-document-plus')
                    ->url(route('filament.admin.resources.permohonan-sertifikasis.create')),
            ];
        }
    
        return [
            Stat::make('Status Permohonan', $permohonan->statusPermohonan->nama_status)
                ->description(
                    $permohonan->statusPermohonan->nama_status === 'Menunggu' 
                    ? 'Data permohonan telah diisi' 
                    : ($permohonan->statusPermohonan->nama_status === 'Diproses' 
                        ? 'Proses sertifikasi sedang berjalan' 
                        : 'Proses sertifikasi telah selesai')
                )
                ->icon('heroicon-o-document-check')
                ->url(route('filament.admin.resources.permohonan-sertifikasis.edit', $permohonan->id)),
        ];
    }
    
    public static function shouldRegister(): bool
    {
        return Auth::user()->role !== 'pemohon';
    }

    public function createUser($pemohonId)
    {
        $pemohon = Pemohon::find($pemohonId);
        
        $user = User::create([
            'name' => $pemohon->nama_lengkap,
            'email' => $pemohon->email ?? 'default@example.com',
            'password' => Hash::make($pemohon->nik),
            'role' => 'pemohon',
        ]);

        $pemohon->user_id = $user->id;
        $pemohon->save();

        Notification::make()
            ->title('Pemohon berhasil diverifikasi')
            ->success()
            ->send();
    }

    public function setujuiPermohonan($permohonanId)
    {
        $permohonan = PermohonanSertifikasi::find($permohonanId);
        $permohonan->id_status_permohonan = 2;
        $permohonan->save();

        Notification::make()
            ->title('Permohonan Sertifikasi Disetujui!')
            ->success()
            ->body('Permohonan sertifikasi ini telah disetujui dan diproses.')
            ->send();
    }
}