<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Pemohon</title>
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
        .data-table th:nth-child(1) { width: 4%; }  /* No */
        .data-table th:nth-child(2) { width: 8%; }  /* Tgl Permohonan */
        .data-table th:nth-child(3) { width: 12%; } /* Nama Lengkap */
        .data-table th:nth-child(4) { width: 12%; } /* NIK/NIB */
        .data-table th:nth-child(5) { width: 15%; } /* Alamat */
        .data-table th:nth-child(6) { width: 10%; } /* No HP */
        .data-table th:nth-child(7) { width: 15%; } /* Email */
        .data-table th:nth-child(8) { width: 12%; } /* Jenis Usaha */
        .data-table th:nth-child(9) { width: 12%; } /* Status Pemohon */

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
                @if(isset($filters['created_at']))
                    <li>Periode: 
                        {{ \Carbon\Carbon::parse($filters['created_at']['dari_tanggal'])->isoFormat('DD MMMM Y') }}
                        s/d 
                        {{ \Carbon\Carbon::parse($filters['created_at']['sampai_tanggal'])->isoFormat('DD MMMM Y') }}
                    </li>
                @endif
                
                @if(isset($filters['status_pemohon']))
                    <li>Status Pemohon: {{ $filters['status_pemohon'] }}</li>
                @endif
                
                @if(isset($filters['jenis_usaha']) && !is_array($filters['jenis_usaha']))
                    <li>Jenis Usaha: {{ ucfirst($filters['jenis_usaha']) }}</li>
                @endif
            </ul>
        @else
            <p>Tidak ada filter yang digunakan</p>
        @endif
        <p>Tanggal Cetak: {{ $tanggal_cetak }}</p>
    </div>
    
    {{-- Rest of the view remains same --}}

    <h2 style="text-align: center; margin: 15px 0;">LAPORAN DATA PEMOHON</h2>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl Permohonan</th>
                <th>Nama Lengkap</th>
                <th>NIK/NIB</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th>Email</th>
                <th>Jenis Usaha</th>
                <th>Status Pemohon</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pemohon as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->created_at)->isoFormat('DD MMMM Y') }}</td>
                    <td>{{ $p->nama_lengkap }}</td>
                    <td>{{ $p->nik }}</td>
                    <td>{{ $p->alamat }}</td>
                    <td>{{ $p->no_hp }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->jenis_usaha }}</td>
                    <td>{{ $p->statusPemohon->nama_status_pemohon }}</td>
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