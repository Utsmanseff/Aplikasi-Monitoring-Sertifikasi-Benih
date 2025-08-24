<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pemeriksaan Lapangan</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            margin: 30px;
        }

        .letterhead {
            width: 100%;
            max-width: 800px;
            margin: 20px auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .logo {
            width: 120px;
            height: auto;
            vertical-align: top;
            padding-right: 10px;
        }
        
        .header-text {
            vertical-align: top;
            text-align: center;
            font-family: Times New Roman, serif;
        }
        
        .header-text h1 {
            font-size: 20px;
            margin: 0;
            line-height: 1.2;
        }
        .header-text h2 {
            font-size: 15px;
            margin: 0;
            line-height: 1.2;
        }
        
        .address {
            text-align: center;
            border-bottom: 2px solid black;
            padding-top: 2px;
            font-size: 12px;
            margin-top: 2px;
            line-height: 1.2;
        }

        .text-content {
            text-align: left;
            margin-left: 10px;
            font-size: 14px;
        }

        .text-content p {
            margin: 0;
        }

        p {
            font-size: 16px;
            margin: 0;
        }

        .content {
            margin-bottom: 30px;
        }

        .table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 10px;
}

.table td, .table th {
    border: 1px solid black;
    padding: 8px;
    vertical-align: top;
}

.table td:first-child {
    width: 35%; /* Adjusted for the left column to take less space */
}

.table td:last-child {
    width: 65%; /* Ensures the right column takes more space */
}

.table input[type="checkbox"] {
    margin-right: 5px; /* Adds some space between checkbox and label */
}


        .footer {
            text-align: right;
            font-size: 12pt;
        }

        .footer span {
            display: block;
        }

        .inspektor-name {
            margin-top: 30px;
        }
    </style>
</head>

<body>
    <div class="letterhead">
        <table>
            <tr>
                <td width="50">
                    <img src="img/logo-bpsptph.png" alt="Logo" class="logo">
                </td>
                <td class="header-text">
                    <h2>PEMERINTAH PROVINSI KALIMANTAN SELATAN</h2>
                    <h1>DINAS PERTANIAN DAN KETAHANAN PANGAN</h1>
                    <h2>BALAI PENGAWASAN DAN SERTIFIKASI BENIH TANAMAN PANGAN</h2>
                    <h2>DAN HORTIKULTURA PROVINSI KALIMANTAN SELATAN</h2>
                </td>
            </tr>
        </table>
        <div class="address">
            Jl. P. Suriansyah Ujung No. 63 A Banjarbaru 70711 Telepon / Fax. (0511) 4772077 Email: bpsbtpkalsel@yahoo.co.id
        </div>
    </div>
        <h1 style="text-align: center; font-size: 25px;">
           Laporan Hasil Inspeksi Lapangan
        </h1>
    <div class="content">
        <table class="table">
            <tr>
                <th colspan="2">PENDAHULUAN</th>
            </tr>
            <tr>
                <td>1. Nama Pemohon</td>
                <td>{{ $inspeksiLapangan->permohonan->pemohon->nama_lengkap }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>{{ $inspeksiLapangan->permohonan->pemohon->alamat }}</td>
            </tr>
            <tr>
                <td>2. Tempat areal pertanaman</td>
                <td>
                    <table class="table">
                        <tr>
                            <td>Desa</td>
                            <td>Kecamatan</td>
                            <td>Kabupaten</td>
                        </tr>
                        <tr>
                            <td>{{ $inspeksiLapangan->desa }}</td>
                            <td>{{ $inspeksiLapangan->kecamatan }}</td>
                            <td>{{ $inspeksiLapangan->kabupaten }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td>3. Rencana areal Sertifikasi</td>
                <td>
                    <table class="table">
                        <tr>
                            <td>Macam tanaman</td>
                            <td>Varietas</td>
                            <td>Blok Sawah</td>
                            <td>No. Petak</td>
                        </tr>
                        <tr>
                            <td>{{ $inspeksiLapangan->permohonan->varietas->tanaman->nama_tanaman }}</td>
                            <td>{{ $inspeksiLapangan->permohonan->varietas->nama_varietas }}</td>
                            <td>{{ $inspeksiLapangan->blok_sawah }}</td>
                            <td>{{ $inspeksiLapangan->no_petak }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td>4. Kelas benih yang akan dihasilkan</td>
                <td>
                    @foreach ($semuaKelasBenih as $kelasBenih)
                        <input type="checkbox"
                               id="{{ strtolower(str_replace(' ', '', $kelasBenih->nama_kelas_benih)) }}"
                               name="kelas_benih[]"
                               value="{{ $kelasBenih->nama_kelas_benih }}"
                               @if ($inspeksiLapangan->permohonan && 
                                     $inspeksiLapangan->permohonan->id_kelas_benih == $kelasBenih->id) 
                                   checked 
                               @endif>
                        <label for="{{ strtolower(str_replace(' ', '', $kelasBenih->nama_kelas_benih)) }}">
                            {{ $kelasBenih->nama_kelas_benih }}
                        </label>
                    @endforeach
                </td>                              
            </tr>
        </table>

        <table class="table">
            <tr>
                <th colspan="2">5. Hasil Pemeriksaan</th>
            </tr>
            <tr>
                <td>Batas rencana pertanaman</td>
                <td>
                    <table class="table">
                        <tr>
                            <td>Utara</td>
                            <td>Timur</td>
                            <td>Selatan</td>
                            <td>Barat</td>
                        </tr>
                        <tr>
                            <td>{{ $inspeksiLapangan->batas_utara }}</td>
                            <td>{{ $inspeksiLapangan->batas_timur }}</td>
                            <td>{{ $inspeksiLapangan->batas_selatan }}</td>
                            <td>{{ $inspeksiLapangan->batas_barat }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="table">
            <tr>
                <th>6. Kesimpulan</th>
            </tr>
            <tr>
                <td>
                    Rencana areal tersebut {{ $inspeksiLapangan->hasil_inspeksi }} LAYAK untuk areal SERTIFIKASI BENIH.
                    <br>
                    CATATAN: {{ $inspeksiLapangan->catatan_inspeksi }}
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <span>Banjarbaru, {{ $inspeksiLapangan->tanggal_inspeksi }}</span>
        <span>inspektor:</span>
        <span class="inspektor-name">{{ $inspeksiLapangan->inspektor->name }}</span>
    </div>
</body>

</html>