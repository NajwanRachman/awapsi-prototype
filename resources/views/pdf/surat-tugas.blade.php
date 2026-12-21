<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Tugas {{ $surat->nomor_surat }}</title>
    <style>
        @page { margin: 22mm 22mm 20mm; }
        body { margin: 0; font: 10.7pt/1.36 Helvetica, sans-serif; color: #000; }
        .kop { display: block; width: 171.5mm; margin: -19mm 0 7mm -3mm; }
        .judul { text-align: center; margin-bottom: 5mm; }
        h1 { margin: 0; font-size: 17pt; font-weight: normal; line-height: 1.2; text-decoration: underline; }
        .nomor { color: #0070c0; }
        table { border-collapse: collapse; width: 100%; }
        .isi td { padding: 0; vertical-align: top; }
        .isi .label { width: 41mm; font-weight: bold; }
        .titik { width: 6mm; }
        .butir { width: 6mm; }
        .uraian { text-align: justify; overflow-wrap: break-word; }
        .bagian td { padding-top: 3mm; }
        .pengesahan { margin: 6mm 0 0 93mm; page-break-inside: avoid; }
        .tanggal { border-bottom: 0.7pt dashed black; padding-bottom: 1mm; margin-bottom: 5mm; width: 61mm; }
        .ttd { width: 56mm; text-align: center; line-height: 1.15; }
        .nama { margin-top: 13mm; font-weight: bold; text-decoration: underline; }
        .tembusan { font-size: 8pt; margin: 3mm 0 0 3mm; page-break-inside: avoid; }
        .tembusan ol { margin: 0; padding-left: 5mm; }
        .lampiran { page-break-before: always; padding: 3mm 3mm 0; }
        .kegiatan { margin: 5mm 0 3mm; text-align: center; font-weight: bold; text-transform: uppercase; }
        .data { table-layout: fixed; font-size: 10pt; line-height: 1.2; text-align: center; }
        .data th, .data td { border: 0.8pt solid black; padding: 2pt 3pt; overflow-wrap: break-word; }
        .data th { background: #1f4e79; color: white; }
        .lampiran .pengesahan { margin-top: 12mm; }
    </style>
</head>
<body>
    @php
        $mulai = $surat->tanggal_mulai?->locale('id');
        $selesai = $surat->tanggal_selesai?->locale('id');
        $jadwal = $mulai?->translatedFormat('d F Y') ?? '-';
        if ($mulai && $selesai && !$mulai->isSameDay($selesai)) {
            $jadwal = $mulai->translatedFormat($mulai->isSameMonth($selesai) ? 'd' : 'd F Y')
                . ' – ' . $selesai->translatedFormat('d F Y');
        }
        $bagian = [
            'DASAR' => $surat->dasar ?: \App\Models\SuratTugas::DEFAULT_DASAR,
            'MEMPERHATIKAN' => $surat->memperhatikan ?: \App\Models\SuratTugas::DEFAULT_MEMPERHATIKAN,
            'MEMBERI TUGAS KEPADA' => 'Daftar Nama Terlampir',
            'UNTUK' => $surat->tujuan_penugasan,
        ];
    @endphp

    <img class="kop" src="data:image/png;base64,{{ base64_encode(file_get_contents(resource_path('images/kop-surat-tugas.png'))) }}" alt="PSSI Kabupaten Bandung dan AWAPSI">
    <div class="judul">
        <h1>SURAT TUGAS</h1>
        Nomor : <span class="nomor">{{ $surat->nomor_surat ?? '-' }}</span>
    </div>

    <table class="isi">
        @foreach ($bagian as $label => $teks)
            @foreach (preg_split('/\R+/', trim((string) $teks)) as $baris)
                @php
                    preg_match('/^\s*((?:\d+|[a-zA-Z])[.)])\s+/', $baris, $awalan);
                    $isi = trim(substr($baris, strlen($awalan[0] ?? '')));
                @endphp
                <tr class="{{ $loop->first && !$loop->parent->first ? 'bagian' : '' }}">
                    <td class="label">{{ $loop->first ? $label : '' }}</td>
                    <td class="titik">{{ $loop->first ? ':' : '' }}</td>
                    @if ($label === 'MEMBERI TUGAS KEPADA')
                        <td colspan="2"><strong>{{ $isi }}</strong></td>
                    @else
                        <td class="butir">{{ $awalan[1] ?? ($label === 'DASAR' ? chr(97 + $loop->index) . '.' : '') }}</td>
                        <td class="uraian">{{ $isi }}</td>
                    @endif
                </tr>
            @endforeach
        @endforeach
    </table>

    <div class="pengesahan">
        <div class="tanggal">
            Ditetapkan di : Kab. Bandung<br>
            Pada tanggal : {{ $surat->tanggal_penetapan?->locale('id')->translatedFormat('d F Y') ?? '-' }}
        </div>
        @include('pdf.surat-tugas-ttd')
    </div>

    <div class="tembusan">
        Tembusan :
        <ol>
            <li>Ketua AWAPSI / PSSI Kabupaten Bandung ({{ $surat->nama_penandatangan ?? 'Angga Nugraha' }});</li>
            <li>Arsip.</li>
        </ol>
    </div>

    <div class="lampiran">
        Lampiran Surat Tugas nomor : <span class="nomor">{{ $surat->nomor_surat ?? '-' }}</span>
        <div class="kegiatan">
            Wasit dan Asisten Wasit<br>
            {{ $surat->nama_pertandingan ?? $surat->tujuan_penugasan }}<br>
            {{ $jadwal }} | {{ $surat->tempat_penugasan }}
        </div>
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 7%">NO</th>
                    <th style="width: 31%">NAMA</th>
                    <th style="width: 37%">JENJANG &amp; LISENSI</th>
                    <th style="width: 25%">PERAN</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($surat->penugasan as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ mb_strtoupper($p->wasit->user->name) }}</td>
                        <td>{{ $p->wasit->jenjang }} ({{ $p->wasit->nomor_lisensi }})</td>
                        <td>{{ $p->peran_wasit }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="pengesahan">
            @include('pdf.surat-tugas-ttd')
        </div>
    </div>
</body>
</html>
