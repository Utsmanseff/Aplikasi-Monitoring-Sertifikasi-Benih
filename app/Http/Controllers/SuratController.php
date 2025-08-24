<?php

namespace App\Http\Controllers;

use App\Models\Pemohon;
use App\Models\KelasBenih;
use App\Models\Sertifikat;
use Illuminate\Http\Request;
use App\Models\StatusPemohon;
use App\Models\PengujianBenih;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\InspeksiLapangan;
use Illuminate\Support\Facades\Log;
use App\Models\PermohonanSertifikasi;
use App\Models\StatusPermohonan;
use App\Models\User;

class SuratController extends Controller
{
    public function cetak($id)
    {
        $inspeksiLapangan = InspeksiLapangan::with(['permohonan' => function ($query) {
            $query->with(['pemohon', 'varietas', 'kelasBenih']);
        }])->findOrFail($id);
    
        if (!$inspeksiLapangan) {
            abort(404);
        }
    
        $semuaKelasBenih = KelasBenih::all(); // Ambil semua data kelas benih
    
        $pdf = Pdf::loadView('surat.inspeksi', compact('inspeksiLapangan', 'semuaKelasBenih'));
    
        return $pdf->stream('surat_inspeksi.pdf');
    }

    public function cetakUjian($id)
    {
        $pengujianBenih = PengujianBenih::with(['permohonan' => function ($query) {
            $query->with(['pemohon', 'varietas']);
        }])->findOrFail($id);
    
        if (!$pengujianBenih) {
            abort(404);
        }
    
        $pdf = Pdf::loadView('surat.pengujian', compact('pengujianBenih'));
    
        return $pdf->stream('surat_pengujian.pdf');
    }

    public function cetakSertifikat($id)
    {
        $sertifikat = Sertifikat::with(['permohonan' => function ($query) {
            $query->with(['pemohon', 'varietas']);
        }])->findOrFail($id);
    
        if (!$sertifikat) {
            abort(404);
        }
    
        $pdf = Pdf::loadView('surat.sertifikat', compact('sertifikat'));
    
        return $pdf->stream('sertifikat.pdf');
    }

    public function cetakLaporanPemohon(Request $request)
    {
        $query = Pemohon::query()->with('statusPemohon');
        $activeFilters = [];
    
        if ($request->has('filters')) {
            try {
                $filters = json_decode(base64_decode($request->filters), true);
                // Debug filter yang diterima
                Log::info('Received filters:', ['filters' => $filters]);
    
                if (is_array($filters)) {
                    // Filter tanggal
                    if (!empty($filters['created_at'])) {
                        if (!empty($filters['created_at']['dari_tanggal'])) {
                            $query->whereDate('created_at', '>=', $filters['created_at']['dari_tanggal']);
                            $activeFilters['created_at']['dari_tanggal'] = $filters['created_at']['dari_tanggal'];
                        }
                        if (!empty($filters['created_at']['sampai_tanggal'])) {
                            $query->whereDate('created_at', '<=', $filters['created_at']['sampai_tanggal']);
                            $activeFilters['created_at']['sampai_tanggal'] = $filters['created_at']['sampai_tanggal'];
                        }
                    }
    
                    // Filter Status Pemohon
                    if (!empty($filters['status_pemohon'])) {
                        $statusValue = is_array($filters['status_pemohon']) ? $filters['status_pemohon']['value'] : $filters['status_pemohon'];
                        if ($statusValue) {
                            $query->where('status_pemohon_id', $statusValue);
                            $status = StatusPemohon::find($statusValue);
                            $activeFilters['status_pemohon'] = $status ? $status->nama_status_pemohon : '';
                        }
                    }
    
                    // Filter Jenis Usaha
                    if (!empty($filters['jenis_usaha'])) {
                        $jenisValue = is_array($filters['jenis_usaha']) ? $filters['jenis_usaha']['value'] : $filters['jenis_usaha'];
                        if ($jenisValue) {
                            $query->where('jenis_usaha', $jenisValue);
                            $activeFilters['jenis_usaha'] = $jenisValue;
                        }
                    }
                }
                
                // Debug active filters
                Log::info('Active filters:', ['activeFilters' => $activeFilters]);
                
            } catch (\Exception $e) {
                Log::error('Filter processing error:', ['error' => $e->getMessage()]);
            }
        }
    
        $pemohon = $query->get();
    
        $data = [
            'pemohon' => $pemohon,
            'tanggal_cetak' => now()->isoFormat('DD MMMM Y'),
            'filters' => $activeFilters
        ];
    
        // Debug final data
        Log::info('Final data:', ['filters' => $activeFilters]);
    
        $pdf = Pdf::loadView('laporan.laporan-pemohon', $data);
        return $pdf->stream('laporan-pemohon.pdf');
    }

    public function cetakRekapPermohonan(Request $request)
    {
        $query = PermohonanSertifikasi::query()->with('statusPermohonan', 'varietas', 'kelasBenih');
        $activeFilters = [];
    
        if ($request->has('filters')) {
            try {
                $filters = json_decode(base64_decode($request->filters), true);
                // Debug filter yang diterima
                Log::info('Received filters:', ['filters' => $filters]);
    
                if (is_array($filters)) {
                    // Filter tanggal
                    if (!empty($filters['tanggal_pengajuan'])) {
                        if (!empty($filters['tanggal_pengajuan']['dari_pengajuan_tanggal'])) {
                            $query->whereDate('tanggal_pengajuan', '>=', $filters['tanggal_pengajuan']['dari_pengajuan_tanggal']);
                            $activeFilters['tanggal_pengajuan']['dari_pengajuan_tanggal'] = $filters['tanggal_pengajuan']['dari_pengajuan_tanggal'];
                        }
                        if (!empty($filters['tanggal_pengajuan']['sampai_pengajuan_tanggal'])) {
                            $query->whereDate('tanggal_pengajuan', '<=', $filters['tanggal_pengajuan']['sampai_pengajuan_tanggal']);
                            $activeFilters['tanggal_pengajuan']['sampai_pengajuan_tanggal'] = $filters['tanggal_pengajuan']['sampai_pengajuan_tanggal'];
                        }
                    }
    
                    // Filter Status Pemohon
                    if (!empty($filters['status_permohonan'])) {
                        $statusValue = is_array($filters['status_permohonan']) ? $filters['status_permohonan']['value'] : $filters['status_permohonan'];
                        if ($statusValue) {
                            $query->where('id_status_permohonan', $statusValue);
                            $status = StatusPermohonan::find($statusValue);
                            $activeFilters['status_permohonan'] = $status ? $status->nama_status : '';
                        }
                    }
                
                }
                
                // Debug active filters
                Log::info('Active filters:', ['activeFilters' => $activeFilters]);
                
            } catch (\Exception $e) {
                Log::error('Filter processing error:', ['error' => $e->getMessage()]);
            }
        }
    
        $permohonan = $query->get();
    
        $data = [
            'permohonan' => $permohonan,
            'tanggal_cetak' => now()->isoFormat('DD MMMM Y'),
            'filters' => $activeFilters
        ];
    
        // Debug final data
        Log::info('Final data:', ['filters' => $activeFilters]);
    
        $pdf = Pdf::loadView('laporan.laporan-rekap-permohonan', $data);
        
        return $pdf->stream('laporan-rekap-permohonan.pdf');
    }

    public function cetakInspeksi(Request $request)
    {
        $query = InspeksiLapangan::query()->with('permohonan', 'inspektor');
        $activeFilters = [];
    
        if ($request->has('filters')) {
            try {
                $filters = json_decode(base64_decode($request->filters), true);
                Log::info('Received filters:', ['filters' => $filters]);
    
                if (is_array($filters)) {
                    if (!empty($filters['inspektor'])) {
                        $inspektorId = $filters['inspektor'];
                        $query->where('id_inspektor', $inspektorId);
                        
                        // Ambil data inspektor dari model User
                        $inspektor = User::find($inspektorId);
                        if ($inspektor) {
                            $activeFilters['inspektor'] = $inspektor->name;
                        }
                    }
                }
                
                Log::info('Active filters:', ['activeFilters' => $activeFilters]);
                
            } catch (\Exception $e) {
                Log::error('Filter processing error:', ['error' => $e->getMessage()]);
            }
        }
    
        $inspeksi = $query->get();
    
        $data = [
            'inspeksi' => $inspeksi,
            'tanggal_cetak' => now()->isoFormat('DD MMMM Y'),
            'filters' => $activeFilters
        ];
    
        Log::info('Final data:', ['filters' => $activeFilters]);
    
        $pdf = Pdf::loadView('laporan.laporan-inspeksi', $data);
        
        return $pdf->stream('laporan-hasil-inspeksi.pdf');
    }
    
    public function cetakPengujian(Request $request)
    {
        $query = PengujianBenih::query()->with('permohonan', 'penguji');
        $activeFilters = [];
    
        if ($request->has('filters')) {
            try {
                $filters = json_decode(base64_decode($request->filters), true);
                Log::info('Received filters:', ['filters' => $filters]);
    
                if (is_array($filters)) {
                    if (!empty($filters['penguji'])) {
                        $pengujiId = $filters['penguji'];
                        $query->where('id_penguji', $pengujiId);
                        
                        // Ambil data penguji dari model User
                        $penguji = User::find($pengujiId);
                        if ($penguji) {
                            $activeFilters['penguji'] = $penguji->name;
                        }
                    }
                }
                
                Log::info('Active filters:', ['activeFilters' => $activeFilters]);
                
            } catch (\Exception $e) {
                Log::error('Filter processing error:', ['error' => $e->getMessage()]);
            }
        }
    
        $pengujian = $query->get();
    
        $data = [
            'pengujian' => $pengujian,
            'tanggal_cetak' => now()->isoFormat('DD MMMM Y'),
            'filters' => $activeFilters
        ];
    
        Log::info('Final data:', ['filters' => $activeFilters]);
    
        $pdf = Pdf::loadView('laporan.laporan-pengujian', $data);
        
        return $pdf->stream('laporan-hasil-pengujian.pdf');
    }

    public function cetakSertifikasi(Request $request)
    {
        $query = Sertifikat::query()->with('permohonan');
        $activeFilters = [];
    
        if ($request->has('filters')) {
            try {
                $filters = json_decode(base64_decode($request->filters), true);
                // Debug filter yang diterima
                Log::info('Received filters:', ['filters' => $filters]);
    
                if (is_array($filters)) {
                    // Filter tanggal
                    if (!empty($filters['tanggal_penerbitan'])) {
                        if (!empty($filters['tanggal_penerbitan']['dari_penerbitan_tanggal'])) {
                            $query->whereDate('tanggal_penerbitan', '>=', $filters['tanggal_penerbitan']['dari_penerbitan_tanggal']);
                            $activeFilters['tanggal_penerbitan']['dari_penerbitan_tanggal'] = $filters['tanggal_penerbitan']['dari_penerbitan_tanggal'];
                        }
                        if (!empty($filters['tanggal_penerbitan']['sampai_penerbitan_tanggal'])) {
                            $query->whereDate('tanggal_penerbitan', '<=', $filters['tanggal_penerbitan']['sampai_penerbitan_tanggal']);
                            $activeFilters['tanggal_penerbitan']['sampai_penerbitan_tanggal'] = $filters['tanggal_penerbitan']['sampai_penerbitan_tanggal'];
                        }
                    }
    
                }
                
                // Debug active filters
                Log::info('Active filters:', ['activeFilters' => $activeFilters]);
                
            } catch (\Exception $e) {
                Log::error('Filter processing error:', ['error' => $e->getMessage()]);
            }
        }
    
        $sertifikat = $query->get();
    
        $data = [
            'sertifikat' => $sertifikat,
            'tanggal_cetak' => now()->isoFormat('DD MMMM Y'),
            'filters' => $activeFilters
        ];
    
        // Debug final data
        Log::info('Final data:', ['filters' => $activeFilters]);
    
        $pdf = Pdf::loadView('laporan.laporan-sertifikasi', $data);
        return $pdf->stream('laporan-sertifikasi.pdf');
    }

    public function cetakRekapInspeksi(Request $request)
    {
        $query = InspeksiLapangan::query()->with('permohonan');
        $activeFilters = [];
    
        if ($request->has('filters')) {
            try {
                $filters = json_decode(base64_decode($request->filters), true);
                // Debug filter yang diterima
                Log::info('Received filters:', ['filters' => $filters]);
    
                if (is_array($filters)) {
                    // Filter tanggal
                    if (!empty($filters['tanggal_inspeksi'])) {
                        if (!empty($filters['tanggal_inspeksi']['dari_tanggal'])) {
                            $query->whereDate('tanggal_inspeksi', '>=', $filters['tanggal_inspeksi']['dari_tanggal']);
                            $activeFilters['tanggal_inspeksi']['dari_tanggal'] = $filters['tanggal_inspeksi']['dari_tanggal'];
                        }
                        if (!empty($filters['tanggal_inspeksi']['sampai_tanggal'])) {
                            $query->whereDate('tanggal_inspeksi', '<=', $filters['tanggal_inspeksi']['sampai_tanggal']);
                            $activeFilters['tanggal_inspeksi']['sampai_tanggal'] = $filters['tanggal_inspeksi']['sampai_tanggal'];
                        }
                    }
    
                    if (!empty($filters['hasil_inspeksi'])) {
                        $jenisValue = is_array($filters['hasil_inspeksi']) ? $filters['hasil_inspeksi']['value'] : $filters['hasil_inspeksi'];
                        if ($jenisValue) {
                            $query->where('hasil_inspeksi', $jenisValue);
                            $activeFilters['hasil_inspeksi'] = $jenisValue;
                        }
                    }
                }
                
                // Debug active filters
                Log::info('Active filters:', ['activeFilters' => $activeFilters]);
                
            } catch (\Exception $e) {
                Log::error('Filter processing error:', ['error' => $e->getMessage()]);
            }
        }
    
        $inspeksi = $query->get();
    
        $data = [
            'inspeksi' => $inspeksi,
            'tanggal_cetak' => now()->isoFormat('DD MMMM Y'),
            'filters' => $activeFilters
        ];
    
        // Debug final data
        Log::info('Final data:', ['filters' => $activeFilters]);
    
        $pdf = Pdf::loadView('laporan.laporan-rekap-inspeksi', $data);
        return $pdf->stream('laporan-rekapitulasi-hasil-inspeksi.pdf');
    }

    public function cetakRekapPengujian(Request $request)
    {
        $query = PengujianBenih::query()->with('permohonan');
        $activeFilters = [];
    
        if ($request->has('filters')) {
            try {
                $filters = json_decode(base64_decode($request->filters), true);
                // Debug filter yang diterima
                Log::info('Received filters:', ['filters' => $filters]);
    
                if (is_array($filters)) {
                    // Filter tanggal
                    if (!empty($filters['tanggal_pengujian'])) {
                        if (!empty($filters['tanggal_pengujian']['dari_tanggal'])) {
                            $query->whereDate('tanggal_pengujian', '>=', $filters['tanggal_pengujian']['dari_tanggal']);
                            $activeFilters['tanggal_pengujian']['dari_tanggal'] = $filters['tanggal_pengujian']['dari_tanggal'];
                        }
                        if (!empty($filters['tanggal_pengujian']['sampai_tanggal'])) {
                            $query->whereDate('tanggal_pengujian', '<=', $filters['tanggal_pengujian']['sampai_tanggal']);
                            $activeFilters['tanggal_pengujian']['sampai_tanggal'] = $filters['tanggal_pengujian']['sampai_tanggal'];
                        }
                    }
    
                    if (!empty($filters['kesimpulan'])) {
                        $jenisValue = is_array($filters['kesimpulan']) ? $filters['kesimpulan']['value'] : $filters['kesimpulan'];
                        if ($jenisValue) {
                            $query->where('kesimpulan', $jenisValue);
                            $activeFilters['kesimpulan'] = $jenisValue;
                        }
                    }
                }
                
                // Debug active filters
                Log::info('Active filters:', ['activeFilters' => $activeFilters]);
                
            } catch (\Exception $e) {
                Log::error('Filter processing error:', ['error' => $e->getMessage()]);
            }
        }
    
        $pengujian = $query->get();
    
        $data = [
            'pengujian' => $pengujian,
            'tanggal_cetak' => now()->isoFormat('DD MMMM Y'),
            'filters' => $activeFilters
        ];
    
        // Debug final data
        Log::info('Final data:', ['filters' => $activeFilters]);
    
        $pdf = Pdf::loadView('laporan.laporan-rekap-pengujian', $data);
        return $pdf->stream('laporan-rekapitulasi-hasil-pengujian.pdf');
    }

    public function cetakMonitoringSertifikasi(Request $request)
    {
        $query = PermohonanSertifikasi::query()->with('statusPermohonan', 'inspeksiLapangan', 'pengujianBenih', 'sertifikat', 'pemohon');
        $activeFilters = [];
    
        if ($request->has('filters')) {
            try {
                $filters = json_decode(base64_decode($request->filters), true);
                // Debug filter yang diterima
                Log::info('Received filters:', ['filters' => $filters]);
    
                if (is_array($filters)) {
                    // Filter tanggal
                    if (!empty($filters['tanggal_pengajuan'])) {
                        if (!empty($filters['tanggal_pengajuan']['dari_pengajuan_tanggal'])) {
                            $query->whereDate('tanggal_pengajuan', '>=', $filters['tanggal_pengajuan']['dari_pengajuan_tanggal']);
                            $activeFilters['tanggal_pengajuan']['dari_pengajuan_tanggal'] = $filters['tanggal_pengajuan']['dari_pengajuan_tanggal'];
                        }
                        if (!empty($filters['tanggal_pengajuan']['sampai_pengajuan_tanggal'])) {
                            $query->whereDate('tanggal_pengajuan', '<=', $filters['tanggal_pengajuan']['sampai_pengajuan_tanggal']);
                            $activeFilters['tanggal_pengajuan']['sampai_pengajuan_tanggal'] = $filters['tanggal_pengajuan']['sampai_pengajuan_tanggal'];
                        }
                    }
                }
                
                // Debug active filters
                Log::info('Active filters:', ['activeFilters' => $activeFilters]);
                
            } catch (\Exception $e) {
                Log::error('Filter processing error:', ['error' => $e->getMessage()]);
            }
        }
    
        $monitoring = $query->get();
    
        $data = [
            'monitoring' => $monitoring,
            'tanggal_cetak' => now()->isoFormat('DD MMMM Y'),
            'filters' => $activeFilters
        ];
    
        // Debug final data
        Log::info('Final data:', ['filters' => $activeFilters]);
    
        $pdf = Pdf::loadView('laporan.laporan-monitoring-sertifikasi', $data);
        
        return $pdf->stream('laporan-monitoring-sertifikasi.pdf');
    }
}
