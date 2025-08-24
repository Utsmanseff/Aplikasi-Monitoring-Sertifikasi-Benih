<x-filament-panels::page>
    <div class="flex">
        {{-- Stepper --}}
        <div class="w-1/4 bg-black-100 p-4 rounded-lg mr-6">
            <div class="space-y-4">
                {{-- Step 1: Menunggu --}}
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white mr-4">
                        1
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold">Menunggu</h3>
                        <p class="text-xs text-gray-600">
                            {{ !$permohonan ? 'Silahkan lengkapi data permohonan' : 'Lihat data permohonan anda' }}
                        </p>
                    </div>
                </div>

                {{-- Step 2: Diproses --}}
                <div class="flex items-center">
                    <div class="w-10 h-10 
                        {{ $permohonan && in_array($permohonan->statusPermohonan->id, [2, 3, 4]) ? 'bg-green-500' : 'bg-gray-300' }}
                        rounded-full flex items-center justify-center text-white mr-4">
                        2
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold">Diproses</h3>
                        <p class="text-xs text-gray-600">Permohonan sedang diproses</p>
                    </div>
                </div>

                {{-- Step 3: Selesai --}}
                <div class="flex items-center">
                    <div class="w-10 h-10 
                        {{ $permohonan && in_array($permohonan->statusPermohonan->id, [3, 4]) ? 'bg-green-500' : 'bg-gray-300' }}
                        rounded-full flex items-center justify-center text-white mr-4">
                        3
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold">Selesai</h3>
                        <p class="text-xs text-gray-600">
                            @if($permohonan && $permohonan->statusPermohonan->id === 3)
                                Permohonan diterima
                            @elseif($permohonan && $permohonan->statusPermohonan->id === 4)
                                Permohonan ditolak
                            @else
                                Menunggu hasil akhir
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Content Area --}}
        <div class="w-3/4 space-y-4">
            @if(!$permohonan)
                {{-- Belum Ada Permohonan --}}
                <div class="bg-blue-500 text-white p-4 rounded-lg">
                    <h3 class="text-lg font-semibold">Ajukan Permohonan</h3>
                    <p>Silahkan lengkapi data permohonan anda</p>
                    <a href="{{ route('filament.admin.resources.permohonan-sertifikasis.create') }}" 
                       class="mt-2 inline-block bg-white text-blue-500 px-4 py-2 rounded">
                        Buat Permohonan
                    </a>
                </div>
            @else
                {{-- Data Permohonan --}}
                <div class="bg-blue-500 text-white p-4 rounded-lg">
                    <h3 class="text-lg font-semibold">Data Permohonan</h3>
                    <p>Lihat detail permohonan anda</p>
                    <a href="{{ route('filament.admin.resources.permohonan-sertifikasis.edit', $permohonan->id) }}" 
                       class="mt-2 inline-block bg-white text-blue-500 px-4 py-2 rounded">
                        Lihat Detail
                    </a>
                </div>

                {{-- Hasil Inspeksi jika ada --}}
                @if($inspeksiLapangan)
                    <div class="bg-yellow-500 text-white p-4 rounded-lg">
                        <h3 class="text-lg font-semibold">Hasil Inspeksi Lapangan</h3>
                        <p>{{ $inspeksiLapangan->hasil_inspeksi === 'Kurang' ? 'Hasil: Tidak Memenuhi Syarat' : 'Hasil: Memenuhi Syarat' }}</p>
                        <a href="{{ route('cetak.surat', $inspeksiLapangan->id) }}" 
                           class="mt-2 inline-block bg-white text-yellow-500 px-4 py-2 rounded" target="_blank">
                            Lihat Hasil
                        </a>
                    </div>
                @endif

                {{-- Hasil Pengujian jika ada --}}
                @if($pengujianBenih)
                    <div class="bg-green-500 text-white p-4 rounded-lg">
                        <h3 class="text-lg font-semibold">Hasil Pengujian Benih</h3>
                        <p>{{ $pengujianBenih->kesimpulan === 'Lulus' ? 'Hasil: Lulus Pengujian' : 'Hasil: Tidak Lulus' }}</p>
                        <a href="{{ route('cetak.ujian', $pengujianBenih->id) }}" 
                           class="mt-2 inline-block bg-white text-green-500 px-4 py-2 rounded" target="_blank">
                            Lihat Hasil
                        </a>
                    </div>
                @endif

                {{-- Sertifikat jika disetujui --}}
                @if($permohonan->statusPermohonan->id === 3)
                    <div class="bg-purple-500 text-white p-4 rounded-lg">
                        <h3 class="text-lg font-semibold">Sertifikat</h3>
                        @if($sertifikat)
                            <p>Sertifikat siap dicetak</p>
                            <a href="{{ route('cetak.sertifikat', $sertifikat->id) }}" 
                               class="mt-2 inline-block bg-white text-purple-500 px-4 py-2 rounded" target="_blank">
                                Cetak Sertifikat
                            </a>
                        @else
                            <p>Proses pencetakan sertifikat masih dalam produksi</p>
                        @endif
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-filament-panels::page>