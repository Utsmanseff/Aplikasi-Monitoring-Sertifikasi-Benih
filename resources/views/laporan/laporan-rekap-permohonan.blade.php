<!DOCTYPE html>
<html>
<head>
    <title>Laporan Rekapitulasi Data Permohonan</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        body {
            font-family: "Times New Roman", serif;
            margin: 0;
            padding: 0;
            background-color: #fff;
            width: 100%;
            font-size: 12px; /* Reduced base font size */
        }

        .letterhead {
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            padding: 0 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: none;
        }

        .logo {
            width: 100px; /* Reduced logo size */
            height: auto;
            vertical-align: top;
            padding-right: 0px;
        }

        .header-text {
            vertical-align: top;
            text-align: center;
            font-family: Times New Roman, serif;
        }

        .header-text h1 {
            font-size: 20px; /* Reduced header size */
            margin: 0;
            line-height: 1.2;
        }

        .header-text h2 {
            font-size: 16px; /* Reduced subheader size */
            margin: 0;
            line-height: 1.2;
        }

        .address {
            text-align: center;
            border-bottom: 2px solid black;
            padding-top: 5px;
            font-size: 12px;
            margin-top: 10px;
        }

        .meta-info {
            margin: 10px;
            font-size: 11px;
        }

        .meta-info p {
            margin: 3px 0;
        }

        /* Updated data table styles */
        .data-table {
            width: 98%;
            margin: 10px auto;
            table-layout: fixed; /* Fixed table layout */
            font-size: 10px; /* Smaller font size for table */
        }

        .data-table th, .data-table td {
            border: 1px solid black;
            padding: 4px;
            text-align: left;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Column widths */
        .data-table th:nth-child(1) { width: 3%; }   /* No */
        .data-table th:nth-child(2) { width: 8%; }   /* Tgl Pengajuan */
        .data-table th:nth-child(3) { width: 12%; }  /* Nama Pemohon */
        .data-table th:nth-child(4) { width: 10%; }  /* Nama Tanaman */
        .data-table th:nth-child(5) { width: 10%; }  /* Varietas */
        .data-table th:nth-child(6) { width: 10%; }  /* Kelas Benih */
        .data-table th:nth-child(7) { width: 7%; }   /* Luas Lahan */
        .data-table th:nth-child(8) { width: 12%; }  /* Lokasi Lahan */
        .data-table th:nth-child(9) { width: 8%; }   /* Jumlah Benih */
        .data-table th:nth-child(10) { width: 8%; }  /* Tgl Selesai */
        .data-table th:nth-child(11) { width: 12%; } /* Status Permohonan */

        .data-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .footer {
            margin: 20px 30px;
            text-align: right;
            font-size: 11px;
        }

        .footer p {
            margin: 3px 0;
        }

        .signature {
            margin-top: 40px;
        }

        h2 {
            font-size: 16px;
            text-align: center;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <!-- Pertahankan kop surat yang sudah ada -->
    <div class="letterhead">
        <table>
            <tr>
                <td width="80">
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

    <!-- Bagian meta info yang diubah -->
    <div class="meta-info">
        <p>Dicetak Oleh: {{ auth()->user()->name }}</p>
        @if(!empty($filters))
            <p>Filter yang digunakan:</p>
            <ul>
                @if(isset($filters['tanggal_pengajuan']))
                    <li>Periode: 
                        {{ \Carbon\Carbon::parse($filters['tanggal_pengajuan']['dari_pengajuan_tanggal'])->isoFormat('DD MMMM Y') }}
                        s/d 
                        {{ \Carbon\Carbon::parse($filters['tanggal_pengajuan']['sampai_pengajuan_tanggal'])->isoFormat('DD MMMM Y') }}
                    </li>
                @endif
                
                @if(isset($filters['status_permohonan']))
                    <li>Status Permohonan: {{ $filters['status_permohonan'] }}</li>
                @endif
            </ul>
        @else
            <p>Tidak ada filter yang digunakan</p>
        @endif
        <p>Tanggal Cetak: {{ $tanggal_cetak }}</p>
    </div>

    <h2 style="text-align: center; margin: 15px 0;">LAPORAN REKAPITULASI DATA PERMOHONAN</h2>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl Pengajuan</th>
                <th>Nama Pemohon</th>
                <th>Nama Tanaman</th>
                <th>Varietas</th>
                <th>Kelas Benih</th>
                <th>Luas Lahan</th>
                <th>Lokasi Lahan</th>
                <th>Jumlah Benih</th>
                <th>Tgl Selesai</th>
                <th>Status Permohonan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($permohonan as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pengajuan)->isoFormat('DD MMMM Y') }}</td>
                    <td>{{ $p->pemohon->nama_lengkap }}</td>
                    <td>{{ $p->varietas->tanaman->nama_tanaman }}</td>
                    <td>{{ $p->varietas->nama_varietas }}</td>
                    <td>{{ $p->kelasBenih->nama_kelas_benih }}</td>
                    <td>{{ $p->luas_lahan }} ha</td>
                    <td>{{ $p->lokasi_lahan }}</td>
                    <td>{{ $p->jumlah_benih }}Kg</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_disetujui)->isoFormat('DD MMMM Y') }}</td>
                    <td>{{ $p->statusPermohonan->nama_status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Banjarbaru, {{ now()->isoFormat('DD MMMM Y') }}</p>
        <p>Mengetahui,</p>
        <p>Kepala Balai</p>
        <div class="signature"></div>
        <p><u><strong>Ir. H. Zainul Arifin, SP.</strong></u></p>
        <p>NIP. 19681112 199903 1 007</p>
    </div>
</body>
</html>