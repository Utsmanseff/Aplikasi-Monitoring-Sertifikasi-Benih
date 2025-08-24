<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pemohon;
use Illuminate\Http\Request;
use App\Models\PengujianBenih;
use App\Models\InspeksiLapangan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\PermohonanSertifikasi;

class AdminController extends Controller
{
    public function terimaPermohonan(Pemohon $pemohon)
    {
        // Membuat akun baru untuk pemohon
        $user = User::create([
            'name' => $pemohon->nama_lengkap,
            'email' => $pemohon->email ?? 'default@example.com',
            'password' => Hash::make($pemohon->nik), 
            'role' => 'pemohon',
        ]);

        $pemohon->user_id = $user->id; 
        $pemohon->save();

        return redirect()->route('admin.pemohon')->with('success', 'Pemohon berhasil diterima dan akun dibuat.');
    }

    public function index()
    {
        $user = Auth::user();
    
        if ($user && $user->pemohon) {
            $permohonan = PermohonanSertifikasi::where('id_pemohon', $user->pemohon->id)
                ->with('statusPermohonan')
                ->first();
            
            if ($permohonan) {
                $inspeksiLapangan = InspeksiLapangan::where('id_permohonan', $permohonan->id)->first();
                $pengujianBenih = PengujianBenih::where('id_permohonan', $permohonan->id)->first();
                $sertifikat = $permohonan->sertifikat;
            }
        }
    
        return view('pemohon.dashboard-stepper', [
            'permohonan' => $permohonan ?? null,
            'inspeksiLapangan' => $inspeksiLapangan ?? null,
            'pengujianBenih' => $pengujianBenih ?? null,
            'sertifikat' => $sertifikat ?? null
        ]);
    }
}
