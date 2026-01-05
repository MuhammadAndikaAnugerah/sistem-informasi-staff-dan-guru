<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan KHS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            color: #343a40;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #343a40;
            color: white;
            padding: 12px;
            text-align: left;
            border: 1px solid #333;
        }
        td {
            padding: 10px 12px;
            border: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📋 LAPORAN DATA KHS</h1>
        <h3>Poliban - Sistem Manajemen KHS</h3>
        <p>Tanggal Cetak: {{ date('d M Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">NIM</th>
                <th style="width: 25%;">Nama</th>
                <th style="width: 35%;">Mata Kuliah</th>
                <th style="width: 10%;">Nilai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($khsList as $index => $khs)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $khs->nim }}</td>
                    <td>{{ $khs->nama }}</td>
                    <td>{{ $khs->mata_kuliah }}</td>
                    <td style="text-align: center;">
                        <strong>{{ number_format($khs->nilai, 2) }}</strong>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #999;">
                        Tidak ada data untuk ditampilkan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini digenerate secara otomatis oleh Sistem Manajemen KHS Poliban</p>
        <p>© {{ date('Y') }} - Semua hak dilindungi</p>
    </div>
</body>
</html>
