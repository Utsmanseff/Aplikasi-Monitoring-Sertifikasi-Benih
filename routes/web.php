<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\PendaftaranController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('inspeksi-lapangans', \App\Filament\Resources\InspeksiLapanganResource::class)
    ->middleware(['auth', 'is_authorized:inspektor,admin']); 
// Route::get('/admin', function () {
//     return view('filament.pages.dashboard');
// })->middleware(['auth', 'verified'])->name('filament.admin.pages.dashboard'); 

// Route::get('/admin', [AdminController::class, 'index'])->name('filament.admin.pages.dashboard');

Route::get('/cetak-surat/{id}', [SuratController::class, 'cetak'])->name('cetak.surat');
Route::get('/cetak-pengujian/{id}', [SuratController::class, 'cetakUjian'])->name('cetak.ujian');
Route::get('/cetak-sertifikat/{id}', [SuratController::class, 'cetakSertifikat'])->name('cetak.sertifikat');

//Report
Route::get('/cetak/laporan-pemohon', [SuratController::class, 'cetakLaporanPemohon'])
    ->name('cetak.laporan-pemohon');
Route::get('/cetak/laporan-rekap-permohonan', [SuratController::class, 'cetakRekapPermohonan'])
    ->name('cetak.rekap-permohonan');
Route::get('/cetak/laporan-inspeksi', [SuratController::class, 'cetakInspeksi'])
    ->name('cetak.inspeksi');
Route::get('/cetak/laporan-pengujian', [SuratController::class, 'cetakPengujian'])
    ->name('cetak.pengujian');
Route::get('/cetak/laporan-sertifikasi', [SuratController::class, 'cetakSertifikasi'])
    ->name('cetak.sertifikasi');
Route::get('/cetak/laporan-rekap-inspeksi', [SuratController::class, 'cetakRekapInspeksi'])
    ->name('cetak.rekap-inspeksi');
Route::get('/cetak/laporan-rekap-pengujian', [SuratController::class, 'cetakRekapPengujian'])
    ->name('cetak.rekap-pengujian');
Route::get('/cetak/laporan-monitoring-sertifikasi', [SuratController::class, 'cetakMonitoringSertifikasi'])
    ->name('cetak.monitoring-sertifikasi');

Route::get('/pendaftaran', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');

