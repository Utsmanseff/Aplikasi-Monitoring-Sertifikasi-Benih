<div>
    <div class="stepper">
        <div class="step" x-data x-init="$el.dataset.step <= {{ $permohonan?->id_status_permohonan ?? 1 }} ? $el.classList.add('active') : ''" data-step="1">
            <span class="step-number">1</span>
            <span class="step-title">Menunggu</span>
        </div>
        <div class="step" x-data x-init="$el.dataset.step <= {{ $permohonan?->id_status_permohonan ?? 1 }} ? $el.classList.add('active') : ''" data-step="2">
            <span class="step-number">2</span>
            <span class="step-title">Diproses</span>
        </div>
        <div class="step" x-data x-init="$el.dataset.step <= {{ $permohonan?->id_status_permohonan ?? 1 }} ? $el.classList.add('active') : ''" data-step="3">
            <span class="step-number">3</span>
            <span class="step-title">Selesai</span>
        </div>
    </div>

    <div class="content">
        @if (!$permohonan)
            <p>Belum ada permohonan</p>
        @else
            @if ($permohonan->id_status_permohonan == 1)
                <p>Menunggu</p>
            @elseif ($permohonan->id_status_permohonan == 2)
                <p>Diproses</p>
                @if ($hasilInspeksi)
                    <a href="{{ route('cetak.surat', $hasilInspeksi->id) }}">
                        Lihat Hasil Inspeksi Lapangan
                    </a>
                @endif
                @if ($hasilPengujian)
                    <a href="{{ route('cetak.ujian', $hasilPengujian->id) }}">
                        Lihat Hasil Pengujian Benih
                    </a>
                @endif
            @elseif ($permohonan->id_status_permohonan == 3)
                <p>Permohonan anda {{ $hasilPengujian && $hasilPengujian->kesimpulan == 'lulus' ? 'diterima' : 'ditolak' }}</p>
                @if ($hasilPengujian && $hasilPengujian->kesimpulan == 'lulus')
                    @if ($sertifikat)
                        <a href="{{ route('sertifikat.show', $sertifikat->id) }}">
                            Permohonan anda telah diterima, silahkan cetak sertifikat anda.
                        </a>
                    @else
                        <a href="#" class="text-gray-500">
                            Permohonan anda telah diterima, silahkan cetak sertifikat anda.
                        </a>
                        <p>Proses pencetakan sertifikat masih dalam produksi.</p>
                    @endif
                @else
                    <p>Permohonan anda ditolak, harap perhatikan catatan dari hasil pengujian.</p>
                @endif
            @endif
        @endif
    </div>
</div>