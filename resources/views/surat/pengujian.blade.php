<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil Pengujian Benih</title>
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
            width: 80px;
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
            font-size: 16px;
            margin: 0;
            line-height: 1.2;
        }

        .header-text h2 {
            font-size: 12px;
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

        .text-content {
            text-align: left;
            margin-left: 10px;
            font-size: 14px;
        }

        .text-content p {
            margin: 0;
        }

        .content {
            margin-bottom: 30px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table td,
        .table th {
            border: 1px solid black;
            padding: 8px;
            vertical-align: top;
        }

        .table td:first-child {
            width: 35%;
        }

        .table td:last-child {
            width: 65%;
        }

        .footer {
            text-align: right;
            font-size: 12pt;
            margin-top: 30px;
        }

        .footer span {
            display: block;
        }

        .inspektor-name {
            margin-top: 30px;
        }

        .garis-bawah {
            border-bottom: 2px solid black;
            margin-top: 10px;
            margin-bottom: 10px;
        }

    </style>
</head>

<body>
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

    <h1 style="text-align: center; font-size: 25px;">Laporan Hasil Pengujian Benih</h1>

    <div class="content">
        <table class="table">
            <tr>
                <th colspan="2">PENDAHULUAN</th>
            </tr>
            <tr>
                <td>1. Nama Pemohon</td>
                <td>{{ $pengujianBenih->permohonan->pemohon->nama_lengkap }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>{{ $pengujianBenih->permohonan->pemohon->alamat }}</td>
            </tr>
            <tr>
                <td>2. Tempat areal pertanaman</td>
                <td>{{ $pengujianBenih->permohonan->lokasi_lahan }}</td>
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
                            <td>{{ $pengujianBenih->permohonan->varietas->tanaman->nama_tanaman }}</td>
                            <td>{{ $pengujianBenih->permohonan->varietas->nama_varietas }}</td>
                            <td>{{ $pengujianBenih->permohonan->blok_sawah }}</td>
                            <td>{{ $pengujianBenih->permohonan->no_petak }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="table" style="margin-top: 10px;">
            <tr>
                <th colspan="2">Hasil Pengujian Benih</th>
            </tr>
            <tr>
                <td>No Uji</td>
                <td>{{ $pengujianBenih->no_uji }}</td>
            </tr>
            <tr>
                <td>Kadar Air</td>
                <td>{{ $pengujianBenih->kadar_air }}%</td>
            </tr>
            <tr>
                <td>Daya Kecambah</td>
                <td>{{ $pengujianBenih->daya_kecambah }}%</td>
            </tr>
            <tr>
                <td>Kemurnian</td>
                <td>{{ $pengujianBenih->kemurnian }}%</td>
            </tr>
            <tr>
                <td>Benih Murni</td>
                <td>{{ $pengujianBenih->benih_murni }}%</td>
            </tr>
            <tr>
                <td>Kesehatan Benih</td>
                <td>{{ $pengujianBenih->kesehatan_benih }}</td>
            </tr>
            <tr>
                <td>Benih Gulma</td>
                <td>{{ $pengujianBenih->benih_gulma }}</td>
            </tr>
            <tr>
                <td>Kondisi Pertumbuhan</td>
                <td>{{ $pengujianBenih->kondisi_pertumbuhan }}</td>
            </tr>
            <tr>
                <td>Tingkat Keseragaman</td>
                <td>{{ $pengujianBenih->tingkat_keseragaman }}</td>
            </tr>
            <tr>
                <td>Bebas Hama Penyakit</td>
                <td>{{ $pengujianBenih->bebas_hama_penyakit ? 'Ya' : 'Tidak' }}</td>
            </tr>
        </table>
        <table class="table" style="margin-top: 10px;">
            <tr>
                <th>Kesimpulan</th>
            </tr>
            <tr>
                <td>
                    Rencana areal tersebut {{ $pengujianBenih->kesimpulan }} dalam tahap pengujian SERTIFIKASI BENIH.
                    <br>
                    CATATAN: {{ $pengujianBenih->catatan_pengujian }}
                </td>
            </tr>
        </table>

    </div>

    <div class="footer">
        <span>Banjarbaru, {{ $pengujianBenih->tanggal_pengujian }}</span>
        <span>Ketua Penguji:</span>
        <span class="inspektor-name">{{ $pengujianBenih->penguji->name }}</span>
    </div>
</body>

</html>
