<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Match Summary — {{ $laporan->pertandingan->nomor_pertandingan }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #172B21; line-height: 1.45; }
        .header { border-bottom: 2px solid #14532D; padding-bottom: 8px; margin-bottom: 14px; text-align: center; }
        .header h1 { margin: 0; font-size: 14px; text-transform: uppercase; color: #14532D; }
        .header p { margin: 2px 0 0; font-size: 10px; color: #475569; }
        .score-box { background: #F8FAF8; border: 1px solid #cbd5e1; padding: 12px; text-align: center; margin-bottom: 14px; }
        .score-main { font-size: 16px; font-weight: bold; margin: 4px 0; color: #166534; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 7px; text-align: left; font-size: 10px; }
        th { background: #f1f5f9; }
        h3 { font-size: 11px; margin: 12px 0 6px; text-transform: uppercase; color: #14532D; }
    </style>
</head>
<body>
    <div class="header">
        <h1>MATCH SUMMARY PERTANDINGAN — AWAPSI KABUPATEN BANDUNG</h1>
        <p>{{ $laporan->pertandingan->kompetisi->nama_kompetisi }} &middot; {{ $laporan->pertandingan->stadion->nama_stadion }} &middot; {{ $laporan->pertandingan->tanggal_pertandingan->format('d F Y') }}</p>
    </div>

    <div class="score-box">
        <div><strong>{{ $laporan->pertandingan->timA->nama_tim }} vs {{ $laporan->pertandingan->timB->nama_tim }}</strong></div>
        <div class="score-main">{{ $laporan->skor_akhir_a }} - {{ $laporan->skor_akhir_b }}</div>
        <div>Babak 1: ({{ $laporan->skor_babak_pertama_a }}-{{ $laporan->skor_babak_pertama_b }}) | Babak 2: ({{ $laporan->skor_babak_kedua_a }}-{{ $laporan->skor_babak_kedua_b }}) | Tambahan Waktu: +{{ $laporan->tambahan_waktu_babak_1 }}' / +{{ $laporan->tambahan_waktu_babak_2 }}'</div>
        <div>Wasit Utama: {{ $laporan->wasit->user->name }} | Status: {{ $laporan->status_laporan }}</div>
        <div>Asisten Wasit 1: {{ $laporan->asisten_wasit_1 ?? '-' }} | Asisten Wasit 2: {{ $laporan->asisten_wasit_2 ?? '-' }} | Wasit Pengganti: {{ $laporan->wasit_pengganti ?? '-' }}</div>
        <div>Bukti Foto Terlampir: {{ $laporan->fotoBukti->count() }} file</div>
    </div>

    <h3>Kartu Kuning</h3>
    <table>
        <thead><tr><th>Menit</th><th>Nama Pemain</th><th>No. Punggung</th><th>Tim</th><th>Keterangan</th></tr></thead>
        <tbody>
            @forelse($laporan->kartuPertandingan->where('jenis_kartu', 'Kuning') as $k)
                <tr><td>{{ $k->menit }}'</td><td>{{ $k->nama_pemain }}</td><td>{{ $k->nomor_punggung ?? '-' }}</td><td>{{ $k->tim->nama_tim }}</td><td>{{ $k->alasan ?? '-' }}</td></tr>
            @empty
                <tr><td colspan="5">Tidak ada kartu kuning.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>Kartu Merah</h3>
    <table>
        <thead><tr><th>Menit</th><th>Nama Pemain</th><th>No. Punggung</th><th>Tim</th><th>Keterangan</th></tr></thead>
        <tbody>
            @forelse($laporan->kartuPertandingan->where('jenis_kartu', 'Merah') as $k)
                <tr><td>{{ $k->menit }}'</td><td>{{ $k->nama_pemain }}</td><td>{{ $k->nomor_punggung ?? '-' }}</td><td>{{ $k->tim->nama_tim }}</td><td>{{ $k->alasan ?? '-' }}</td></tr>
            @empty
                <tr><td colspan="5">Tidak ada kartu merah.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($laporan->detailGol->isNotEmpty())
        <h3>Catatan Gol (Opsional)</h3>
        <table>
            <thead><tr><th>Menit</th><th>Tim</th><th>Pencetak Gol</th><th>Jenis</th></tr></thead>
            <tbody>
                @foreach($laporan->detailGol as $g)
                    <tr><td>{{ $g->menit }}'</td><td>{{ $g->tim->nama_tim }}</td><td>{{ $g->nama_pencetak_gol ?? '-' }}</td><td>{{ $g->jenis_gol }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h3>Catatan Sikap &amp; Kejadian</h3>
    <table>
        <tr><th width="160">Sikap Pemain Tim A</th><td>{{ $laporan->sikap_pemain_a ?? '-' }}</td></tr>
        <tr><th>Sikap Pemain Tim B</th><td>{{ $laporan->sikap_pemain_b ?? '-' }}</td></tr>
        <tr><th>Sikap Penonton</th><td>{{ $laporan->sikap_penonton ?? '-' }}</td></tr>
        <tr><th>Kejadian Penting</th><td>{{ $laporan->kejadian ?? '-' }}</td></tr>
    </table>
</body>
</html>
