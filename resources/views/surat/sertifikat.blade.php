<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Pengujian Benih</title>
    <style>
        /* Menetapkan ukuran kertas landscape */
        @page {
            size: A4 landscape;
            margin: 0; /* Mengurangi margin untuk menghindari halaman kosong */
        }

        body {
            font-family: "Times New Roman", serif;
            margin: 0;
            padding: 0;
            background-color: #fff;
            width: 100%;
        }

        /* Container untuk seluruh sertifikat */
        .container {
            width: 95%;
            margin: 0;
            padding: 10px;
            border: none;
            border-radius: 10px;
            position: relative;
            background-color: #ffffff;
            height: auto;
            page-break-inside: avoid; 
            break-inside: avoid;
        }

        .letterhead {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .logo {
            width: 150px;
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
            font-size: 30px;
            margin: 0;
            line-height: 1.2;
        }

        .header-text h2 {
            font-size: 25px;
            margin: 0;
            line-height: 1.2;
        }

        .address {
            text-align: center;
            border-bottom: 2px solid black;
            padding-top: 5px;
            font-size: 18px;
            margin-top: 10px;
        }

        .certificate-title {
            text-align: center;
            font-size: 40px;
            margin: 20px 0;
            font-weight: bold;
            text-transform: uppercase;
        }

        .certificate-info {
            margin: 20px 0;
        }

        .certificate-info table {
            width: 100%;
            margin-bottom: 0px;
            border-collapse: collapse;
        }

        .certificate-info td, .certificate-info th {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        .certificate-info th {
            text-align: center;
        }

        .certificate-info .label {
            width: 25%;
            font-weight: bold;
        }

        .signature-section {
            text-align: right;
            margin-top: -10px;
        }

        .signature-section .signature-text {
            display: end;
            margin-top: 20px;
        }

        .signature-space {
            height: 50px;
            border-bottom: 1px solid black;
            width: 250px;
        }

        .signature-details {
            margin-top: 100px;
            text-align: left;
            font-size: 18px;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            margin-top: 40px;
        }

        /* Styling the background image */
        .container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('img/logo-bpsptph.png'); /* Set the background image */
            background-size: cover;
            opacity: 0.1;
            z-index: -1;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Header Section -->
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

    <!-- Certificate Title -->
    <div class="certificate-title">
        Sertifikat
    </div>

    <!-- Certificate Info Section -->
    <div class="certificate-info">
        <table>
            <tr>
                <th colspan="2">Nomor Sertifikat: {{ $sertifikat->no_sertifikat }}</th>
            </tr>
            <tr>
                <td class="label">Varietas</td>
                <td>{{ $sertifikat->permohonan->varietas->nama_varietas }}</td>
            </tr>
            <tr>
                <td class="label">Kelas</td>
                <td>{{ $sertifikat->permohonan->kelasBenih->nama_kelas_benih }}</td>
            </tr>
            <tr>
                <td class="label">Nomor Induk</td>
                <td>{{ $sertifikat->no_induk }}</td>
            </tr>
            <tr>
                <td class="label">Pemohon</td>
                <td>{{ $sertifikat->permohonan->pemohon->nama_lengkap }}</td>
            </tr>
            <tr>
                <td class="label">Alamat</td>
                <td>{{ $sertifikat->permohonan->pemohon->alamat }}</td>
            </tr>
        </table>
    </div>

    <!-- Certification Statement -->
    <div class="certificate-text">
        <p>Telah memenuhi standar mutu sebagai <strong>Benih Bersertifikat</strong>.
        Dengan demikian dapat diberikan label berwarna <strong>Pokok</strong> pada setiap kemasan, dengan tanggal akhir berlakunya label: <strong>{{ Carbon\Carbon::parse($sertifikat->tanggal_akhir)->format('d F Y') }}</strong></p>
    </div>

    <!-- Signature Section -->
    <div class="signature-section">
        <span class="signature-text">Dikeluarkan di Banjarbaru, {{ Carbon\Carbon::parse($sertifikat->tanggal_penerbitan)->format('d F Y') }}</span><br>
        <span class="signature-text">Kepala Balai Pengawasan dan Sertifikasi Benih <br> Tanaman Pangan dan Hortikultura<br> Provinsi Kalimantan Selatan</span><br><br><br><br><br><br>
        <span class="signature-details">
            <u><strong>H. Zainul Arifin, SP</strong></u><br>
        </span>
        <span class="signature-details">
            NIP: 19681112 199903 1 007
        </span>
    </div>
</div>

</body>
</html>
