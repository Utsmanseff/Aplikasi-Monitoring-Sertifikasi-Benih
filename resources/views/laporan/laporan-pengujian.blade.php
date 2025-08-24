<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Pengujian Benih</title>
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
            font-size: 8px; /* Smaller font size for table */
        }

        .data-table th, .data-table td {
            border: 1px solid black;
            padding: 3px;
            text-align: left;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Column widths */
        .data-table th:nth-child(1) { width: 2%; }      /* No */
        .data-table th:nth-child(2) { width: 7%; }      /* Nama Pemohon */
        .data-table th:nth-child(3) { width: 5%; }      /* Tanaman */
        .data-table th:nth-child(4) { width: 6%; }      /* Varietas */
        .data-table th:nth-child(5) { width: 9%; }      /* No Uji */
        .data-table th:nth-child(6) { width: 5%; }      /* Kadar Air */
        .data-table th:nth-child(7) { width: 7%; }      /* Daya Kecambah */
        .data-table th:nth-child(8) { width: 6%; }      /* Kemurnian */
        .data-table th:nth-child(9) { width: 6%; }      /* Benih Murni */
        .data-table th:nth-child(10) { width: 7%; }     /* Kesehatan Benih */
        .data-table th:nth-child(11) { width: 6%; }     /* Benih Gulma */
        .data-table th:nth-child(12) { width: 8%; }     /* Kondisi Pertumbuhan */
        .data-table th:nth-child(13) { width: 9%; }     /* Tingkat Keseragaman */
        .data-table th:nth-child(14) { width: 8%; }     /* Bebas Hama Penyakit */
        .data-table th:nth-child(15) { width: 8%; }     /* Nama Penguji */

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
        @if(!empty($filters) && isset($filters['penguji']))
            <p>Penguji: {{ $filters['penguji'] }}</p>
        @else
            <p>Tidak ada filter yang digunakan</p>
        @endif
        <p>Tanggal Cetak: {{ $tanggal_cetak }}</p>
    </div>

    <h2 style="text-align: center; margin: 15px 0;">LAPORAN DATA PENGUJIAN BENIH</h2>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pemohon</th>
                <th>Tanaman</th>
                <th>Varietas</th>
                <th>No Uji</th>
                <th>Kadar Air</th>
                <th>Daya Kecambah</th>
                <th>Kemurnian</th>
                <th>Benih Murni</th>
                <th>Kesehatan Benih</th>
                <th>Benih Gulma</th>
                <th>Kondisi Pertumbuhan</th>
                <th>Tingkat Keseragaman</th>
                <th>Bebas Hama Penyakit</th>
                <th>Nama Penguji</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengujian as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $p->permohonan->pemohon->nama_lengkap }}</td>
                    <td>{{ $p->permohonan->varietas->tanaman->nama_tanaman }}</td>
                    <td>{{ $p->permohonan->varietas->nama_varietas }}</td>
                    <td>{{ $p->no_uji }}</td>
                    <td>{{ $p->kadar_air }}%</td>
                    <td>{{ $p->daya_kecambah }}%</td>
                    <td>{{ $p->kemurnian }}%</td>
                    <td>{{ $p->benih_murni }}%</td>
                    <td>{{ $p->kesehatan_benih }}</td>
                    <td>{{ $p->benih_gulma }}</td>
                    <td>{{ $p->kondisi_pertumbuhan }}</td>
                    <td>{{ $p->tingkat_keseragaman }}</td>
                    <td>{{ $p->bebas_hama_penyakit == 1 ? 'Ya' : 'Tidak' }}</td>
                    <td>{{ $p->penguji->name }}</td>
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