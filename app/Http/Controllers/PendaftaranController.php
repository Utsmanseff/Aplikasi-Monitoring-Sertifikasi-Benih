<?php

namespace App\Http\Controllers;

use App\Models\Pemohon;
use Illuminate\Http\Request;
use App\Models\StatusPemohon;
use Illuminate\Support\Facades\Log;

class PendaftaranController extends Controller
{
    public function create()
    {
        $statusPemohon = StatusPemohon::all();
        return view('pendaftaran.create', compact('statusPemohon'));
    }

    public function store(Request $request)
    {
        Log::info('Request data:', $request->all());

        try {
            $validatedData = $request->validate([
                'nama_lengkap' => 'required|string|max:255',
                'nik' => 'required|string|max:255|unique:pemohon',
                'alamat' => 'required|string|max:500',
                'no_hp' => 'required|string|max:15',
                'email' => 'nullable|email|max:255',
                'jenis_usaha' => 'required|in:perorangan,kelompok tani,perusahaan',
                'status_pemohon_id' => 'required|exists:status_pemohon,id',
                'surat_rekomendasi' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:10240',
                'file_ktp' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:10240',
            ]);
            Log::info('Validated data:', $validatedData);

            $pemohon = Pemohon::create([
                'user_id' => null, 
                'nama_lengkap' => $validatedData['nama_lengkap'],
                'nik' => $validatedData['nik'],
                'alamat' => $validatedData['alamat'],
                'no_hp' => $validatedData['no_hp'],
                'email' => $validatedData['email'],
                'jenis_usaha' => $validatedData['jenis_usaha'],
                'status_pemohon_id' => $validatedData['status_pemohon_id'],
                'surat_rekomendasi' => $request->file('surat_rekomendasi') ? $request->file('surat_rekomendasi')->store('surat_rekomendasi', 'public') : null,
                'file_ktp' => $request->file('file_ktp') ? $request->file('file_ktp')->store('file_ktp', 'public') : null,
            ]);
            Log::info('Created pemohon:', $pemohon->toArray());
            return redirect()->route('pendaftaran.create')->with('success', 'Pendaftaran berhasil dilakukan!');
            
        } catch (\Exception $e) {
            Log::error('Registration error: ' . $e->getMessage());
        return redirect()->back()
            ->withInput()
            ->withErrors(['error' => 'Pendaftaran gagal: ' . $e->getMessage()]);
        }
        
    }
}
