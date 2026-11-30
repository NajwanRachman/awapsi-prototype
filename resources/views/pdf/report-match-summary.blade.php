<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>RPT-02 Laporan Match Summary</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #172B21; }
        h1 { font-size: 14px; margin: 0 0 4px; text-align: center; color: #14532D; }
        p.sub { font-size: 10px; text-align: center; color: #475569; margin: 0 0 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 7px; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; font-weight: bold; }
    </style>
</head>
<body>
    <h1>REKAPITULASI MATCH SUMMARY (RPT-02) — AWAPSI KABUPATEN BANDUNG</h1>
    <p class="sub">Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pertandingan</th>
                <th>Skor Akhir</th>
                <th>Wasit</th>
                <th>Kartu Kuning</th>
                <th>Kartu Merah</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporanList as $i => $l)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $l->pertandingan->tanggal_pertandingan->format('d/m/Y') }}</td>
                    <td>{{ $l->pertandingan->tajuk }}</td>
                    <td>{{ $l->skor_akhir_a }} - {{ $l->skor_akhir_b }}</td>
                    <td>{{ $l->wasit->user->name }}</td>
                    <td>{{ $l->kartuPertandingan->where('jenis_kartu', 'Kuning')->count() }} kartu</td>
                    <td>{{ $l->kartuPertandingan->where('jenis_kartu', 'Merah')->count() }} kartu</td>
                    <td>{{ $l->status_laporan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
