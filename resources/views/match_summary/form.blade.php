@extends('layouts.app')

@section('title', ($laporan ? 'Ubah' : 'Buat') . ' Match Summary')
@section('page-title', ($laporan ? 'Ubah' : 'Buat') . ' Match Summary')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('match-summary.index') }}" class="hover:text-[#172B21]">Match Summary</a>
    <span>/</span>
    <span class="text-[#172B21] font-semibold">{{ $laporan ? 'Edit' : 'Buat' }}</span>
@endsection

@section('content')
@php
    $st = $penugasan->suratTugas;
    $timALabel = $namaTimA ?? 'Tim Tuan Rumah';
    $timBLabel = $namaTimB ?? 'Tim Tamu';

    $timOptions = [
        ['value' => $timALabel, 'nama' => $timALabel . ' (Tuan Rumah)'],
        ['value' => $timBLabel, 'nama' => $timBLabel . ' (Tamu)'],
    ];
    $timFieldName = 'nama_tim';

    $existingKartu = old('kartu', $laporan?->kartuPertandingan->map(fn($k) => [
        'nama_pemain' => $k->nama_pemain,
        'nomor_punggung' => $k->nomor_punggung,
        'nama_tim' => $k->nama_tim,
        'jenis_kartu' => $k->jenis_kartu,
        'menit' => $k->menit,
        'alasan' => $k->alasan,
    ])->toArray() ?? []);

    $kartuKuning = collect($existingKartu)->filter(fn($k) => ($k['jenis_kartu'] ?? '') === 'Kuning')->values();
    $kartuMerah = collect($existingKartu)->filter(fn($k) => ($k['jenis_kartu'] ?? '') === 'Merah')->values();
@endphp

<div class="max-w-5xl space-y-5">
    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 rounded-xl p-4 text-xs text-rose-800">
            <div class="font-bold mb-1">Periksa kembali isian Match Summary:</div>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($laporan && $laporan->status_laporan === 'Perlu Revisi' && $laporan->catatan_revisi)
        <div class="bg-rose-50 border border-rose-200 rounded-xl p-4 text-xs text-rose-800">
            <div class="font-bold mb-1">Catatan Revisi Manager:</div>
            <p>{{ $laporan->catatan_revisi }}</p>
        </div>
    @endif

    {{-- A. Informasi Pertandingan (Otomatis dari Surat Penugasan) --}}
    <div class="aw-panel p-5">
        <div class="text-[11px] font-bold uppercase tracking-wider text-[#172B21] mb-3">A. Informasi Pertandingan</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div>
                <span class="text-[#64748B] block">Nomor Surat Tugas</span>
                <span class="font-bold text-[#172B21] font-mono">{{ $st?->nomor_surat ?? '-' }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Tanggal Pelaksanaan</span>
                <span class="font-bold text-[#172B21]">{{ $penugasan->tanggal_kegiatan }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Lokasi / Stadion</span>
                <span class="font-bold text-[#172B21]">{{ $penugasan->lokasi_kegiatan }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Pertandingan / Kegiatan</span>
                <span class="font-bold text-[#172B21]">{{ $penugasan->nama_kegiatan }}</span>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ $laporan ? route('match-summary.update', $laporan) : route('match-summary.store') }}" enctype="multipart/form-data" class="space-y-6 aw-panel p-5 sm:p-6">
        @csrf
        @if($laporan)
            @method('PUT')
        @else
            <input type="hidden" name="penugasan_id" value="{{ $penugasan->id }}">
        @endif

        {{-- Perangkat Pertandingan (Otomatis dari Surat Penugasan) --}}
        <div class="pb-5 border-b border-[#E2E8F0]">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 mb-3">
                <div>
                    <h3 class="text-sm font-bold text-[#172B21]">Perangkat Pertandingan</h3>
                    <p class="text-xs text-[#64748B]">Diambil otomatis dari Surat Penugasan terkait dan tidak dapat diubah manual.</p>
                </div>
                <span class="inline-flex items-center self-start sm:self-auto px-2.5 py-1 rounded-md bg-[#DCFCE7] text-[#166534] text-[11px] font-semibold">
                    Data Surat Tugas
                </span>
            </div>

            @if(!empty($daftarPerangkat))
                <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                    @foreach($daftarPerangkat as $perangkat)
                        <div class="rounded-lg border border-[#E2E8F0] bg-[#F8FAF8] px-3.5 py-2.5">
                            <dt class="text-[#64748B] font-medium">{{ $perangkat['peran'] }}</dt>
                            <dd class="mt-0.5 font-bold text-[#172B21] break-words">{{ $perangkat['nama'] }}</dd>
                            @if(!empty($perangkat['nomor_lisensi']))
                                <dd class="mt-0.5 text-[11px] font-mono text-[#64748B]">Lisensi: {{ $perangkat['nomor_lisensi'] }}</dd>
                            @endif
                        </div>
                    @endforeach
                </dl>
            @else
                <p class="text-xs text-[#64748B] bg-[#F8FAF8] border border-[#E2E8F0] rounded-lg px-3.5 py-2.5">
                    Belum ada perangkat pertandingan yang tercatat pada Surat Penugasan ini.
                </p>
            @endif
        </div>

        {{-- B. Hasil Pertandingan --}}
        @php
            $golB1A = (int) old('skor_babak_pertama_a', $laporan->skor_babak_pertama_a ?? 0);
            $golB2A = (int) old('skor_babak_kedua_a', $laporan->skor_babak_kedua_a ?? 0);
            $golB1B = (int) old('skor_babak_pertama_b', $laporan->skor_babak_pertama_b ?? 0);
            $golB2B = (int) old('skor_babak_kedua_b', $laporan->skor_babak_kedua_b ?? 0);
            $skorAkhirA = $golB1A + $golB2A;
            $skorAkhirB = $golB1B + $golB2B;
            $valTimA = old('nama_tim_a', $timALabel);
            $valTimB = old('nama_tim_b', $timBLabel);
        @endphp
        <div class="space-y-5">
            <div>
                <h3 class="text-sm font-bold text-[#172B21]">B. Hasil Pertandingan</h3>
                <p class="text-xs text-[#64748B] mt-0.5">Isi nama tim serta jumlah gol pada Babak 1 dan Babak 2. Skor akhir dihitung otomatis oleh sistem.</p>
            </div>

            {{-- Papan Skor Otomatis (Read-only Live Preview) --}}
            <div class="rounded-xl border border-[#166534]/20 bg-[#F8FAF8] px-4 py-4 sm:px-6">
                <div class="text-center text-[11px] font-semibold uppercase tracking-wider text-[#64748B] mb-2">
                    Skor Akhir Otomatis (Babak 1 + Babak 2)
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-[1fr_auto_1fr] items-center gap-2 sm:gap-4 text-center">
                    <div class="sm:text-right">
                        <span id="preview-nama-tim-a" class="text-sm font-bold text-[#172B21] break-words">{{ $valTimA ?: 'Tim A' }}</span>
                    </div>
                    <div class="inline-flex items-center justify-center gap-3 px-4 py-1.5 rounded-lg bg-white border border-[#E2E8F0] mx-auto">
                        <span id="preview-skor-a" class="text-2xl font-extrabold font-mono text-[#166534]">{{ $skorAkhirA }}</span>
                        <span class="text-base font-bold text-[#64748B]">-</span>
                        <span id="preview-skor-b" class="text-2xl font-extrabold font-mono text-[#166534]">{{ $skorAkhirB }}</span>
                    </div>
                    <div class="sm:text-left">
                        <span id="preview-nama-tim-b" class="text-sm font-bold text-[#172B21] break-words">{{ $valTimB ?: 'Tim B' }}</span>
                    </div>
                </div>
            </div>

            {{-- Pemisahan Section Tim A dan Tim B --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Section Tim A --}}
                <section aria-labelledby="heading-tim-a" class="rounded-xl border border-[#E2E8F0] bg-white p-4 sm:p-5 space-y-4">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-[#E2E8F0]">
                        <div>
                            <h4 id="heading-tim-a" class="text-sm font-bold text-[#172B21]">Tim A (Tuan Rumah)</h4>
                            <p class="text-[11px] text-[#64748B]">Identitas dan perolehan gol per babak</p>
                        </div>
                        <div class="text-right">
                            <span class="block text-[10px] uppercase tracking-wider font-semibold text-[#64748B]">Total Gol</span>
                            <span id="total-tim-a" class="text-lg font-extrabold font-mono text-[#166534]">{{ $skorAkhirA }}</span>
                        </div>
                    </div>

                    <div class="text-xs">
                        <label for="nama_tim_a" class="block font-semibold text-[#172B21] mb-1">Nama Tim A</label>
                        <input type="text" id="nama_tim_a" name="nama_tim_a" value="{{ $valTimA }}" class="aw-input min-h-[40px]" placeholder="Nama Tim Tuan Rumah">
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="rounded-lg bg-[#F8FAF8] border border-[#E2E8F0] p-3">
                            <label for="skor_babak_pertama_a" class="block font-semibold text-[#172B21] mb-1.5">Gol Babak 1 *</label>
                            <input type="number" id="skor_babak_pertama_a" name="skor_babak_pertama_a" min="0" max="50" step="1" value="{{ $golB1A }}" required class="aw-input font-mono font-bold text-base min-h-[44px]">
                        </div>
                        <div class="rounded-lg bg-[#F8FAF8] border border-[#E2E8F0] p-3">
                            <label for="skor_babak_kedua_a" class="block font-semibold text-[#172B21] mb-1.5">Gol Babak 2 *</label>
                            <input type="number" id="skor_babak_kedua_a" name="skor_babak_kedua_a" min="0" max="50" step="1" value="{{ $golB2A }}" required class="aw-input font-mono font-bold text-base min-h-[44px]">
                        </div>
                    </div>
                </section>

                {{-- Section Tim B --}}
                <section aria-labelledby="heading-tim-b" class="rounded-xl border border-[#E2E8F0] bg-white p-4 sm:p-5 space-y-4">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-[#E2E8F0]">
                        <div>
                            <h4 id="heading-tim-b" class="text-sm font-bold text-[#172B21]">Tim B (Tamu)</h4>
                            <p class="text-[11px] text-[#64748B]">Identitas dan perolehan gol per babak</p>
                        </div>
                        <div class="text-right">
                            <span class="block text-[10px] uppercase tracking-wider font-semibold text-[#64748B]">Total Gol</span>
                            <span id="total-tim-b" class="text-lg font-extrabold font-mono text-[#166534]">{{ $skorAkhirB }}</span>
                        </div>
                    </div>

                    <div class="text-xs">
                        <label for="nama_tim_b" class="block font-semibold text-[#172B21] mb-1">Nama Tim B</label>
                        <input type="text" id="nama_tim_b" name="nama_tim_b" value="{{ $valTimB }}" class="aw-input min-h-[40px]" placeholder="Nama Tim Tamu">
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="rounded-lg bg-[#F8FAF8] border border-[#E2E8F0] p-3">
                            <label for="skor_babak_pertama_b" class="block font-semibold text-[#172B21] mb-1.5">Gol Babak 1 *</label>
                            <input type="number" id="skor_babak_pertama_b" name="skor_babak_pertama_b" min="0" max="50" step="1" value="{{ $golB1B }}" required class="aw-input font-mono font-bold text-base min-h-[44px]">
                        </div>
                        <div class="rounded-lg bg-[#F8FAF8] border border-[#E2E8F0] p-3">
                            <label for="skor_babak_kedua_b" class="block font-semibold text-[#172B21] mb-1.5">Gol Babak 2 *</label>
                            <input type="number" id="skor_babak_kedua_b" name="skor_babak_kedua_b" min="0" max="50" step="1" value="{{ $golB2B }}" required class="aw-input font-mono font-bold text-base min-h-[44px]">
                        </div>
                    </div>
                </section>
            </div>

            {{-- Tambahan Waktu per Babak --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs pt-1">
                <div>
                    <label for="tambahan_waktu_babak_1" class="block font-semibold text-[#64748B] mb-1">Tambahan Waktu Babak 1 (Menit)</label>
                    <input type="number" id="tambahan_waktu_babak_1" min="0" max="30" name="tambahan_waktu_babak_1" value="{{ old('tambahan_waktu_babak_1', $laporan->tambahan_waktu_babak_1 ?? 0) }}" class="aw-input min-h-[40px]">
                </div>
                <div>
                    <label for="tambahan_waktu_babak_2" class="block font-semibold text-[#64748B] mb-1">Tambahan Waktu Babak 2 (Menit)</label>
                    <input type="number" id="tambahan_waktu_babak_2" min="0" max="30" name="tambahan_waktu_babak_2" value="{{ old('tambahan_waktu_babak_2', $laporan->tambahan_waktu_babak_2 ?? 0) }}" class="aw-input min-h-[40px]">
                </div>
            </div>
        </div>

        {{-- C. Pencatatan Kartu Kuning & Merah Secara Mandiri --}}
        <div class="border-t border-[#E2E8F0] pt-5 space-y-5">
            <div>
                <h3 class="text-sm font-bold text-[#172B21]">C. Pencatatan Kartu Pertandingan (Input Manual)</h3>
                <p class="text-xs text-[#64748B]">Masukkan nama pemain secara manual tanpa perlu memilih dari database pemain.</p>
            </div>

            {{-- Form Kartu Kuning --}}
            <div class="rounded-lg border border-[#EFE2B8] bg-[#FBF3DB]/40 p-4">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-3.5 rounded-xs bg-[#956400] inline-block"></span>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[#956400]">Kartu Kuning</h4>
                    </div>
                    <button type="button" onclick="addKartuRow('kuning-container', 'kuning-template')" class="px-3 py-1.5 rounded-md bg-[#FBF3DB] hover:bg-[#F5E7BC] border border-[#EFE2B8] text-[#956400] text-xs font-semibold transition">
                        + Tambah Kartu Kuning
                    </button>
                </div>
                <div id="kuning-container" class="space-y-2.5">
                    @foreach($kartuKuning as $i => $k)
                        @php $idx = "k_{$i}"; @endphp
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-2.5 bg-white rounded-lg border border-amber-200 items-center text-xs">
                            <input type="hidden" name="kartu[{{ $idx }}][jenis_kartu]" value="Kuning">
                            <div class="sm:col-span-3">
                                <input type="text" name="kartu[{{ $idx }}][nama_pemain]" value="{{ $k['nama_pemain'] ?? '' }}" required placeholder="Nama Pemain *" class="aw-input text-xs py-1.5">
                            </div>
                            <div class="sm:col-span-2">
                                <input type="text" name="kartu[{{ $idx }}][nomor_punggung]" value="{{ $k['nomor_punggung'] ?? '' }}" placeholder="No. Punggung" class="aw-input text-xs py-1.5">
                            </div>
                            <div class="sm:col-span-3">
                                <select name="kartu[{{ $idx }}][{{ $timFieldName }}]" required class="aw-input text-xs py-1.5">
                                    @foreach($timOptions as $t)
                                        <option value="{{ $t['value'] }}" @selected(($k[$timFieldName] ?? '') == $t['value'])>{{ $t['nama'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-1">
                                <input type="number" min="1" max="150" name="kartu[{{ $idx }}][menit]" value="{{ $k['menit'] ?? '' }}" required placeholder="Menit *" class="aw-input text-xs py-1.5">
                            </div>
                            <div class="sm:col-span-2">
                                <input type="text" name="kartu[{{ $idx }}][alasan]" value="{{ $k['alasan'] ?? '' }}" placeholder="Keterangan (opsional)" class="aw-input text-xs py-1.5">
                            </div>
                            <div class="sm:col-span-1 text-right">
                                <button type="button" onclick="this.closest('.grid').remove()" class="text-rose-600 hover:underline text-xs font-semibold cursor-pointer">Hapus</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Form Kartu Merah --}}
            <div class="rounded-lg border border-[#F5C6C7] bg-[#FDEBEC]/40 p-4">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-3.5 rounded-xs bg-[#9F2F2D] inline-block"></span>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[#9F2F2D]">Kartu Merah</h4>
                    </div>
                    <button type="button" onclick="addKartuRow('merah-container', 'merah-template')" class="px-3 py-1.5 rounded-md bg-[#FDEBEC] hover:bg-[#FADADC] border border-[#F5C6C7] text-[#9F2F2D] text-xs font-semibold transition">
                        + Tambah Kartu Merah
                    </button>
                </div>
                <div id="merah-container" class="space-y-2.5">
                    @foreach($kartuMerah as $i => $k)
                        @php $idx = "m_{$i}"; @endphp
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-2.5 bg-white rounded-lg border border-rose-200 items-center text-xs">
                            <input type="hidden" name="kartu[{{ $idx }}][jenis_kartu]" value="Merah">
                            <div class="sm:col-span-3">
                                <input type="text" name="kartu[{{ $idx }}][nama_pemain]" value="{{ $k['nama_pemain'] ?? '' }}" required placeholder="Nama Pemain *" class="aw-input text-xs py-1.5">
                            </div>
                            <div class="sm:col-span-2">
                                <input type="text" name="kartu[{{ $idx }}][nomor_punggung]" value="{{ $k['nomor_punggung'] ?? '' }}" placeholder="No. Punggung" class="aw-input text-xs py-1.5">
                            </div>
                            <div class="sm:col-span-3">
                                <select name="kartu[{{ $idx }}][{{ $timFieldName }}]" required class="aw-input text-xs py-1.5">
                                    @foreach($timOptions as $t)
                                        <option value="{{ $t['value'] }}" @selected(($k[$timFieldName] ?? '') == $t['value'])>{{ $t['nama'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-1">
                                <input type="number" min="1" max="150" name="kartu[{{ $idx }}][menit]" value="{{ $k['menit'] ?? '' }}" required placeholder="Menit *" class="aw-input text-xs py-1.5">
                            </div>
                            <div class="sm:col-span-2">
                                <input type="text" name="kartu[{{ $idx }}][alasan]" value="{{ $k['alasan'] ?? '' }}" placeholder="Keterangan (opsional)" class="aw-input text-xs py-1.5">
                            </div>
                            <div class="sm:col-span-1 text-right">
                                <button type="button" onclick="this.closest('.grid').remove()" class="text-rose-600 hover:underline text-xs font-semibold cursor-pointer">Hapus</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Detail Gol (Opsional) --}}
        <div class="border-t border-[#E2E8F0] pt-5">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="text-sm font-bold text-[#172B21]">Catatan Gol (Opsional)</h3>
                    <p class="text-xs text-[#64748B]">Boleh dikosongkan apabila tidak diperlukan; pencetak gol diisi manual.</p>
                </div>
                <button type="button" onclick="addKartuRow('gol-container', 'gol-template')" class="btn-secondary">+ Tambah Gol</button>
            </div>
            <div id="gol-container" class="space-y-2">
                @foreach(old('gol', $laporan?->detailGol->toArray() ?? []) as $i => $g)
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-2.5 bg-[#F8FAF8] rounded-lg border border-[#E2E8F0] items-center text-xs">
                        <div class="sm:col-span-4">
                            <select name="gol[{{ $i }}][{{ $timFieldName }}]" required class="aw-input text-xs py-1.5">
                                @foreach($timOptions as $t)
                                    <option value="{{ $t['value'] }}" @selected(($g[$timFieldName] ?? '') == $t['value'])>{{ $t['nama'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-4">
                            <input type="text" name="gol[{{ $i }}][nama_pencetak_gol]" value="{{ $g['nama_pencetak_gol'] ?? '' }}" placeholder="Nama pencetak gol (opsional)" class="aw-input text-xs py-1.5">
                        </div>
                        <div class="sm:col-span-1">
                            <input type="number" min="1" max="150" name="gol[{{ $i }}][menit]" value="{{ $g['menit'] ?? '' }}" required placeholder="Menit" class="aw-input text-xs py-1.5">
                        </div>
                        <div class="sm:col-span-2">
                            <select name="gol[{{ $i }}][jenis_gol]" class="aw-input text-xs py-1.5">
                                @foreach(['Normal', 'Penalti', 'Bunuh Diri'] as $jg)
                                    <option value="{{ $jg }}" @selected(($g['jenis_gol'] ?? 'Normal') === $jg)>{{ $jg }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-1 text-right">
                            <button type="button" onclick="this.closest('.grid').remove()" class="text-rose-600 text-xs font-semibold cursor-pointer">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- D. Catatan Pertandingan --}}
        <div class="border-t border-[#E2E8F0] pt-5">
            <h3 class="text-sm font-bold text-[#172B21] mb-3">D. Catatan Pertandingan</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-semibold text-[#172B21] mb-1">Sikap Pemain {{ $timALabel }}</label>
                    <textarea name="sikap_pemain_a" rows="2" class="aw-input text-xs">{{ old('sikap_pemain_a', $laporan->sikap_pemain_a ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block font-semibold text-[#172B21] mb-1">Sikap Pemain {{ $timBLabel }}</label>
                    <textarea name="sikap_pemain_b" rows="2" class="aw-input text-xs">{{ old('sikap_pemain_b', $laporan->sikap_pemain_b ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block font-semibold text-[#172B21] mb-1">Sikap Penonton</label>
                    <textarea name="sikap_penonton" rows="2" class="aw-input text-xs">{{ old('sikap_penonton', $laporan->sikap_penonton ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block font-semibold text-[#172B21] mb-1">Kejadian Penting / Catatan Tambahan</label>
                    <textarea name="kejadian" rows="2" class="aw-input text-xs">{{ old('kejadian', $laporan->kejadian ?? '') }}</textarea>
                </div>
            </div>
        </div>

        {{-- E. Bukti Foto Pertandingan --}}
        <div class="border-t border-[#E2E8F0] pt-5 space-y-3">
            <div>
                <h3 class="text-sm font-bold text-[#172B21]">E. Bukti Foto Pertandingan</h3>
                <p class="text-xs text-[#64748B]">Unggah foto berita acara, papan skor, atau dokumentasi lapangan (JPG, PNG, WEBP, maks. 5 MB per foto).</p>
            </div>

            <input type="file" name="bukti_foto[]" multiple accept="image/jpeg,image/png,image/webp"
                   class="w-full text-xs text-[#64748B] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#EDF3EC] file:text-[#172B21] file:font-semibold hover:file:bg-emerald-200 cursor-pointer">

            @if($laporan && $laporan->fotoBukti->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                    @foreach($laporan->fotoBukti as $foto)
                        <div class="rounded-lg border border-[#E2E8F0] bg-[#F8FAF8] p-2 space-y-1.5">
                            <a href="{{ route('match-summary.foto.show', $foto) }}" target="_blank" class="block aspect-video rounded overflow-hidden bg-slate-200">
                                <img src="{{ route('match-summary.foto.show', $foto) }}" alt="{{ $foto->nama_file }}" class="w-full h-full object-cover">
                            </a>
                            <div class="flex items-center justify-between gap-1 text-[11px]">
                                <span class="truncate text-[#172B21] font-medium">{{ $foto->nama_file }}</span>
                                <button type="button" onclick="hapusFoto({{ $foto->id }})" class="text-rose-600 hover:underline font-semibold shrink-0 cursor-pointer">Hapus</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center justify-end gap-3 pt-4 border-t border-[#E2E8F0]">
            <a href="{{ route('match-summary.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" name="aksi" value="draft" class="btn-secondary">Simpan Draft</button>
            <button type="submit" name="aksi" value="kirim" class="btn-primary">Kirim ke Manager</button>
        </div>
    </form>
</div>

<template id="kuning-template">
    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-2.5 bg-white rounded-lg border border-amber-200 items-center text-xs">
        <input type="hidden" name="kartu[__IDX__][jenis_kartu]" value="Kuning">
        <div class="sm:col-span-3">
            <input type="text" name="kartu[__IDX__][nama_pemain]" required placeholder="Nama Pemain *" class="aw-input text-xs py-1.5">
        </div>
        <div class="sm:col-span-2">
            <input type="text" name="kartu[__IDX__][nomor_punggung]" placeholder="No. Punggung" class="aw-input text-xs py-1.5">
        </div>
        <div class="sm:col-span-3">
            <select name="kartu[__IDX__][{{ $timFieldName }}]" required class="aw-input text-xs py-1.5">
                @foreach($timOptions as $t)
                    <option value="{{ $t['value'] }}">{{ $t['nama'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-1">
            <input type="number" min="1" max="150" name="kartu[__IDX__][menit]" required placeholder="Menit *" class="aw-input text-xs py-1.5">
        </div>
        <div class="sm:col-span-2">
            <input type="text" name="kartu[__IDX__][alasan]" placeholder="Keterangan (opsional)" class="aw-input text-xs py-1.5">
        </div>
        <div class="sm:col-span-1 text-right">
            <button type="button" onclick="this.closest('.grid').remove()" class="text-rose-600 hover:underline text-xs font-semibold cursor-pointer">Hapus</button>
        </div>
    </div>
</template>

<template id="merah-template">
    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-2.5 bg-white rounded-lg border border-rose-200 items-center text-xs">
        <input type="hidden" name="kartu[__IDX__][jenis_kartu]" value="Merah">
        <div class="sm:col-span-3">
            <input type="text" name="kartu[__IDX__][nama_pemain]" required placeholder="Nama Pemain *" class="aw-input text-xs py-1.5">
        </div>
        <div class="sm:col-span-2">
            <input type="text" name="kartu[__IDX__][nomor_punggung]" placeholder="No. Punggung" class="aw-input text-xs py-1.5">
        </div>
        <div class="sm:col-span-3">
            <select name="kartu[__IDX__][{{ $timFieldName }}]" required class="aw-input text-xs py-1.5">
                @foreach($timOptions as $t)
                    <option value="{{ $t['value'] }}">{{ $t['nama'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-1">
            <input type="number" min="1" max="150" name="kartu[__IDX__][menit]" required placeholder="Menit *" class="aw-input text-xs py-1.5">
        </div>
        <div class="sm:col-span-2">
            <input type="text" name="kartu[__IDX__][alasan]" placeholder="Keterangan (opsional)" class="aw-input text-xs py-1.5">
        </div>
        <div class="sm:col-span-1 text-right">
            <button type="button" onclick="this.closest('.grid').remove()" class="text-rose-600 hover:underline text-xs font-semibold cursor-pointer">Hapus</button>
        </div>
    </div>
</template>

<template id="gol-template">
    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-2.5 bg-[#F8FAF8] rounded-lg border border-[#E2E8F0] items-center text-xs">
        <div class="sm:col-span-4">
            <select name="gol[__IDX__][{{ $timFieldName }}]" required class="aw-input text-xs py-1.5">
                @foreach($timOptions as $t)
                    <option value="{{ $t['value'] }}">{{ $t['nama'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-4">
            <input type="text" name="gol[__IDX__][nama_pencetak_gol]" placeholder="Nama pencetak gol (opsional)" class="aw-input text-xs py-1.5">
        </div>
        <div class="sm:col-span-1">
            <input type="number" min="1" max="150" name="gol[__IDX__][menit]" required placeholder="Menit" class="aw-input text-xs py-1.5">
        </div>
        <div class="sm:col-span-2">
            <select name="gol[__IDX__][jenis_gol]" class="aw-input text-xs py-1.5">
                <option value="Normal">Normal</option>
                <option value="Penalti">Penalti</option>
                <option value="Bunuh Diri">Bunuh Diri</option>
            </select>
        </div>
        <div class="sm:col-span-1 text-right">
            <button type="button" onclick="this.closest('.grid').remove()" class="text-rose-600 text-xs font-semibold cursor-pointer">Hapus</button>
        </div>
    </div>
</template>

@push('scripts')
<script>
    let dynIdx = 200;
    function addKartuRow(containerId, templateId) {
        const html = document.getElementById(templateId).innerHTML.replaceAll('__IDX__', 'row_' + dynIdx++);
        document.getElementById(containerId).insertAdjacentHTML('beforeend', html);
    }

    function hapusFoto(fotoId) {
        if (!confirm('Hapus foto bukti ini?')) return;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `{{ url('/match-summary/foto') }}/${fotoId}`;
        form.innerHTML = `@csrf @method('DELETE')`;
        document.body.appendChild(form);
        form.submit();
    }

    (function initLiveScore() {
        const b1A = document.getElementById('skor_babak_pertama_a');
        const b2A = document.getElementById('skor_babak_kedua_a');
        const b1B = document.getElementById('skor_babak_pertama_b');
        const b2B = document.getElementById('skor_babak_kedua_b');
        const namaA = document.getElementById('nama_tim_a');
        const namaB = document.getElementById('nama_tim_b');

        const previewSkorA = document.getElementById('preview-skor-a');
        const previewSkorB = document.getElementById('preview-skor-b');
        const totalTimA = document.getElementById('total-tim-a');
        const totalTimB = document.getElementById('total-tim-b');
        const previewNamaA = document.getElementById('preview-nama-tim-a');
        const previewNamaB = document.getElementById('preview-nama-tim-b');

        function toNonNegativeInt(el) {
            if (!el) return 0;
            const parsed = parseInt(el.value, 10);
            return Number.isNaN(parsed) || parsed < 0 ? 0 : parsed;
        }

        function updateScoreDisplay() {
            const totalA = toNonNegativeInt(b1A) + toNonNegativeInt(b2A);
            const totalB = toNonNegativeInt(b1B) + toNonNegativeInt(b2B);

            if (previewSkorA) previewSkorA.textContent = totalA;
            if (totalTimA) totalTimA.textContent = totalA;
            if (previewSkorB) previewSkorB.textContent = totalB;
            if (totalTimB) totalTimB.textContent = totalB;
        }

        function updateTeamNames() {
            if (previewNamaA && namaA) {
                previewNamaA.textContent = namaA.value.trim() || 'Tim A';
            }
            if (previewNamaB && namaB) {
                previewNamaB.textContent = namaB.value.trim() || 'Tim B';
            }
        }

        [b1A, b2A, b1B, b2B].forEach((input) => {
            if (input) {
                input.addEventListener('input', updateScoreDisplay);
                input.addEventListener('change', updateScoreDisplay);
            }
        });

        if (namaA) namaA.addEventListener('input', updateTeamNames);
        if (namaB) namaB.addEventListener('input', updateTeamNames);

        updateScoreDisplay();
        updateTeamNames();
    })();
</script>
@endpush
@endsection
