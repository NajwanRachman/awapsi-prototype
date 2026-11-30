<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>RPT-03 Laporan Khusus Pertandingan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #0f172a; }
        h1 { font-size: 14px; margin: 0 0 4px; text-align: center; }
        p.sub { font-size: 10px; text-align: center; color: #475569; margin: 0 0 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 7px; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; font-weight: bold; }
    </style>
</head>
<body>
    <h1>LAPORAN KHUSUS PERTANDINGAN (RPT-03) — AWAPSI KABUPATEN BANDUNG</h1>
    <p class="sub">Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pertandingan</th>
                <th>Pelapor</th>
                <th>Jenis Kejadian</th>
                <th>Kronologi</th>
                <th>Tindakan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporanList as $i => $lk)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $lk->tanggal_laporan->format('d/m/Y') }}</td>
                    <td>{{ $lk->pertandingan->tajuk }}</td>
                    <td>{{ $lk->pelapor->name }}</td>
                    <td>{{ $lk->jenis_kejadian }}</td>
                    <td>{{ $lk->kronologi }}</td>
                    <td>{{ $lk->tindakan }}</td>
                    <td>{{ $lk->status_laporan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
