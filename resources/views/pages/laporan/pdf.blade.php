<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Pengaduan Sekolah</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #333;
            margin: 0;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header h1 {
            font-size: 15px;
            margin: 0 0 3px;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            font-size: 10px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead th {
            background: #4e73df;
            color: #fff;
            font-size: 9px;
            text-transform: uppercase;
            padding: 6px 5px;
            border: 1px solid #4e73df;
            text-align: left;
        }
        tbody td {
            border: 1px solid #ccc;
            padding: 5px;
            vertical-align: top;
        }
        tbody tr:nth-child(even) td { background: #f6f7fb; }
        .footer {
            margin-top: 16px;
            font-size: 9px;
            color: #666;
        }
        .footer .right { float: right; text-align: center; }
        .status { font-weight: bold; }
    </style>
</head>

<body>
    <div class="header">
        <h1>Laporan Pengaduan &amp; Aspirasi Sekolah</h1>
        <p>{{ config('app.name') }} &mdash; SMK Negeri 1 Nusantara</p>
        <p>Jl. Pendidikan No. 1, Indonesia &bull; info@sekolah.sch.id</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="22">No</th>
                <th width="50">Tanggal</th>
                <th width="45">NIS</th>
                <th width="45">Kelas</th>
                <th width="80">Kategori</th>
                <th width="80">Lokasi</th>
                <th>Keterangan</th>
                <th width="55">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inputaspirasis as $index => $pengaduan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $pengaduan->created_at->format('d/m/Y') }}</td>
                    <td>{{ $pengaduan->nis }}</td>
                    <td>{{ $pengaduan->siswa->kelas ?? '-' }}</td>
                    <td>{{ $pengaduan->kategori->keterangan ?? '-' }}</td>
                    <td>{{ $pengaduan->lokasi }}</td>
                    <td>{{ $pengaduan->keterangan }}</td>
                    <td class="status">{{ $pengaduan->statusTerakhir() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding:12px;">Belum ada data pengaduan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div class="right">
            Dicetak pada {{ date('d/m/Y H:i') }} WIB<br><br><br>
            <strong>Admin Sekolah</strong>
        </div>
        <div>Total pengaduan: {{ $inputaspirasis->count() }}</div>
    </div>
</body>

</html>
