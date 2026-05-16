<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan SPP - {{ $laporan->periode }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            padding: 0;
            font-size: 20px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            color: #555;
        }
        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            text-decoration: underline;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .total-row {
            font-weight: bold;
            background-color: #e9ecef;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
            padding-right: 30px;
        }
        .signature {
            margin-top: 70px;
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Sistem Pembayaran SPP SMA Al-Hikmah Cibatu</h2>
        <p>Jl. Raya Cibatu No. 123, Garut, Jawa Barat</p>
    </div>

    <div class="title">
        REKAPITULASI PEMBAYARAN SPP BULANAN
    </div>

    <table style="width: 50%; border: none; margin-bottom: 20px;">
        <tr>
            <td style="border: none; padding: 2px;"><strong>Periode Tagihan</strong></td>
            <td style="border: none; padding: 2px;">: {{ $laporan->periode }}</td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px;"><strong>Tanggal Rekap</strong></td>
            <td style="border: none; padding: 2px;">: {{ \Carbon\Carbon::parse($laporan->tanggal_rekap)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px;"><strong>Disusun Oleh</strong></td>
            <td style="border: none; padding: 2px;">: {{ $laporan->admin->username ?? 'Admin' }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Keterangan</th>
                <th>Jumlah (Siswa)</th>
                <th>Total Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Tagihan Sudah Lunas (Berhasil)</td>
                <td>{{ $laporan->total_siswa_lunas }} Siswa</td>
                <td>{{ $laporan->total_format }}</td>
            </tr>
            <tr>
                <td>Tagihan Belum Lunas (Belum Bayar / Menunggu Verifikasi)</td>
                <td>{{ $laporan->total_siswa_belum_bayar }} Siswa</td>
                <td>-</td>
            </tr>
            <tr class="total-row">
                <td colspan="2" style="text-align: right;">Total Pemasukan Bulan Ini:</td>
                <td>{{ $laporan->total_format }}</td>
            </tr>
        </tbody>
    </table>

    <p style="font-style: italic; font-size: 12px; color: #666;">
        * Laporan ini digenerate secara otomatis oleh sistem SPPku dan sah digunakan sebagai dokumen arsip keuangan sekolah.
    </p>

    <div class="footer">
        <p>Garut, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p>Mengetahui,</p>
        <div class="signature">
            Bagian Tata Usaha / Keuangan
        </div>
    </div>

</body>
</html>
