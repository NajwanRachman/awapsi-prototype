<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Tugas {{ $surat->nomor_surat }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; line-height: 1.5; }
        .kop { border-bottom: 3px solid #0f172a; padding-bottom: 10px; margin-bottom: 18px; text-align: center; }
        .kop h1 { margin: 0; font-size: 15px; text-transform: uppercase; letter-spacing: 0.5px; }
        .kop p { margin: 2px 0; font-size: 10px; color: #334155; }
        .judul { text-align: center; margin-bottom: 16px; }
        .judul h2 { margin: 0; font-size: 13px; text-decoration: underline; text-transform: uppercase; }
        .judul p { margin: 3px 0 0; font-size: 11px; font-weight: bold; }
        table.meta { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.meta td { padding: 3px 4px; vertical-align: top; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; margin-bottom: 18px; }
        table.data th, table.data td { border: 1px solid #334155; padding: 6px 8px; text-align: left; font-size: 10px; }
        table.data th { background-color: #f1f5f9; font-weight: bold; }
        .ttd { width: 100%; margin-top: 28px; }
        .ttd-box { width: 45%; float: right; text-align: center; }
        .ttd-space { height: 55px; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>ASOSIASI WASIT SEPAK BOLA KABUPATEN BANDUNG (AWAPSI)</h1>
        <p>Sekretariat: Kompleks Stadion Si Jalak Harupat, Soreang, Kabupaten Bandung, Jawa Barat</p>
    </div>

    <div class="judul">
        <h2>SURAT TUGAS PERANGKAT PERTANDINGAN</h2>
        <p>Nomor: {{ $surat->nomor_surat ?? '-' }}</p>
    </div>

    <p>Yang bertanda tangan di bawah ini, Ketua AWAPSI Kabupaten Bandung, menugaskan kepada nama-nama perangkat pertandingan berikut untuk melaksanakan tugas pada:</p>

    <table class="meta">
        <tr><td width="150">Tujuan Penugasan</td><td width="10">:</td><td>{{ $surat->tujuan_penugasan }}</td></tr>
        <tr><td>Tempat Penugasan</td><td>:</td><td>{{ $surat->tempat_penugasan }}</td></tr>
        <tr><td>Tanggal Penetapan</td><td>:</td><td>{{ $surat->tanggal_penetapan?->format('d F Y') ?? '-' }}</td></tr>
        <tr><td>Tanggal Terbit</td><td>:</td><td>{{ $surat->tanggal_terbit?->format('d F Y') ?? '-' }}</td></tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Wasit &amp; Lisensi</th>
                <th>Jenjang</th>
                <th>Peran</th>
                <th>Pertandingan</th>
                <th>Jadwal &amp; Stadion</th>
            </tr>
        </thead>
        <tbody>
            @foreach($surat->penugasan as $idx => $p)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $p->wasit->user->name }}<br><small>{{ $p->wasit->nomor_lisensi }}</small></td>
                    <td>{{ $p->wasit->jenjang }}</td>
                    <td>{{ $p->peran_wasit }}</td>
                    <td>{{ $p->pertandingan->timA->nama_tim }} vs {{ $p->pertandingan->timB->nama_tim }}<br><small>{{ $p->pertandingan->kompetisi->nama_kompetisi }}</small></td>
                    <td>{{ $p->pertandingan->tanggal_pertandingan->format('d/m/Y') }} ({{ substr($p->pertandingan->jam_kick_off, 0, 5) }})<br><small>{{ $p->pertandingan->stadion->nama_stadion }}</small></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>Demikian surat tugas ini diterbitkan untuk dilaksanakan dengan penuh tanggung jawab serta dapat dipergunakan sebagaimana mestinya termasuk sebagai bukti resmi kepada pihak berwajib.</p>

    <div class="ttd">
        <div class="ttd-box">
            <div>Kabupaten Bandung, {{ $surat->tanggal_terbit?->format('d F Y') ?? date('d F Y') }}</div>
            <div><strong>Ketua AWAPSI Kabupaten Bandung</strong></div>
            <div class="ttd-space"></div>
            <div><strong><u>{{ $surat->nama_penandatangan ?? 'Ketua AWAPSI' }}</u></strong></div>
        </div>
    </div>
</body>
</html>
