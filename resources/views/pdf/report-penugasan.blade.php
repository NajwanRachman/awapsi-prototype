<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>RPT-01 Laporan Penugasan Wasit</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #0f172a; }
        h1 { font-size: 14px; margin: 0 0 4px; text-align: center; }
        p.sub { font-size: 10px; text-align: center; color: #475569; margin: 0 0 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 7px; text-align: left; }
        th { background: #f1f5f9; font-weight: bold; }
    </style>
</head>
<body>
    <h1>LAPORAN PENUGASAN WASIT (RPT-01) — AWAPSI KABUPATEN BANDUNG</h1>
    <p class="sub">Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Surat</th>
                <th>Nama Wasit</th>
                <th>Peran</th>
                <th>Pertandingan</th>
                <th>Tanggal &amp; Lokasi</th>
                <th>Status Surat</th>
                <th>Status Pelaksanaan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penugasanList as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->suratTugas->nomor_surat ?? '-' }}</td>
                    <td>{{ $p->wasit->user->name }} ({{ $p->wasit->jenjang }})</td>
                    <td>{{ $p->peran_wasit }}</td>
                    <td>{{ $p->pertandingan->tajuk }}</td>
                    <td>{{ $p->pertandingan->tanggal_pertandingan->format('d/m/Y') }} - {{ $p->pertandingan->stadion->nama_stadion }}</td>
                    <td>{{ $p->suratTugas->status_surat }}</td>
                    <td>{{ $p->laporanWasit?->status_laporan === 'Terdokumentasi' ? 'Terlaksana' : ($p->laporanWasit?->status_laporan ?? 'Belum Lapor') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
