<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Tugas {{ $surat->nomor_surat }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; line-height: 1.5; }
        .kop { border-bottom: 3px solid #14532D; padding-bottom: 10px; margin-bottom: 18px; text-align: center; }
        .kop h1 { margin: 0; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; color: #14532D; }
        .kop p { margin: 2px 0; font-size: 10px; color: #334155; }
        .judul { text-align: center; margin-bottom: 16px; }
        .judul h2 { margin: 0; font-size: 15px; text-decoration: underline; text-transform: uppercase; letter-spacing: 2px; }
        .judul p { margin: 4px 0 0; font-size: 11px; font-weight: bold; }
        table.struktur { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.struktur td { padding: 6px 4px; vertical-align: top; }
        table.struktur td.label { width: 155px; font-weight: bold; }
        table.struktur td.colon { width: 14px; font-weight: bold; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; margin-bottom: 16px; }
        table.data th, table.data td { border: 1px solid #334155; padding: 6px 8px; text-align: left; font-size: 10px; }
        table.data th { background-color: #f1f5f9; font-weight: bold; }
        .ttd-wrap { width: 100%; margin-top: 24px; }
        .ttd-box { width: 45%; float: right; text-align: center; }
        .ttd-space { height: 56px; }
        .tembusan { clear: both; margin-top: 24px; font-size: 10px; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>ASOSIASI WASIT SEPAK BOLA KABUPATEN BANDUNG (AWAPSI)</h1>
        <p>Sekretariat: Kompleks Stadion Si Jalak Harupat, Soreang, Kabupaten Bandung, Jawa Barat</p>
    </div>

    <div class="judul">
        <h2>SURAT TUGAS</h2>
        <p>Nomor : {{ $surat->nomor_surat ?? '-' }}</p>
    </div>

    <table class="struktur">
        @if($surat->dasar)
            <tr>
                <td class="label">DASAR</td>
                <td class="colon">:</td>
                <td>{!! nl2br(e($surat->dasar)) !!}</td>
            </tr>
        @endif
        @if($surat->memperhatikan)
            <tr>
                <td class="label">MEMPERHATIKAN</td>
                <td class="colon">:</td>
                <td>{!! nl2br(e($surat->memperhatikan)) !!}</td>
            </tr>
        @endif
        <tr>
            <td class="label">MEMBERI TUGAS KEPADA</td>
            <td class="colon">:</td>
            <td><strong>Daftar Nama Terlampir</strong></td>
        </tr>
        <tr>
            <td class="label">UNTUK</td>
            <td class="colon">:</td>
            <td>
                {!! nl2br(e($surat->tujuan_penugasan)) !!}
            </td>
        </tr>
    </table>

    <div class="ttd-wrap">
        <div class="ttd-box">
            <div>Ditetapkan di : Kab. Bandung</div>
            <div>Pada tanggal : {{ $surat->tanggal_terbit?->format('d F Y') ?? date('d F Y') }}</div>
            <div style="margin-top: 6px;"><strong>Kabupaten Bandung</strong></div>
            <div><strong>Sekretaris,</strong></div>
            <div class="ttd-space"></div>
            <div><strong><u>{{ $surat->nama_sekretaris ?? 'Ahmad Djohara' }}</u></strong></div>
        </div>
    </div>

    <div class="tembusan">
        <strong>Tembusan :</strong>
        <ol style="margin: 4px 0 0 18px; padding: 0;">
            <li>Ketua AWAPSI / PSSI Kabupaten Bandung ({{ $surat->nama_penandatangan ?? 'Angga Nugraha' }});</li>
            <li>Arsip.</li>
        </ol>
    </div>

    <div class="page-break"></div>

    <div class="judul" style="margin-bottom: 10px;">
        <h2 style="font-size: 13px;">LAMPIRAN DAFTAR NAMA PERANGKAT PERTANDINGAN</h2>
        <p>{{ $surat->tanggal_mulai?->format('d') }} – {{ $surat->tanggal_selesai?->format('d F Y') }} | {{ strtoupper($surat->tempat_penugasan) }}</p>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th width="30">NO</th>
                <th>NAMA</th>
                <th>JENJANG &amp; LISENSI</th>
                <th>PERAN</th>
                <th>PERTANDINGAN</th>
                <th>JADWAL &amp; VENUE</th>
            </tr>
        </thead>
        <tbody>
            @foreach($surat->penugasan as $idx => $p)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ strtoupper($p->wasit->user->name) }}</strong></td>
                    <td>{{ $p->wasit->jenjang }} ({{ $p->wasit->nomor_lisensi }})</td>
                    <td>{{ $p->peran_wasit }}</td>
                    <td>{{ $p->nama_kegiatan }}</td>
                    <td>{{ $p->tanggal_kegiatan }}<br>{{ $p->lokasi_kegiatan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="ttd-wrap">
        <div class="ttd-box">
            <div><strong>Kabupaten Bandung</strong></div>
            <div><strong>Sekretaris,</strong></div>
            <div class="ttd-space"></div>
            <div><strong><u>{{ $surat->nama_sekretaris ?? 'Ahmad Djohara' }}</u></strong></div>
        </div>
    </div>
</body>
</html>
