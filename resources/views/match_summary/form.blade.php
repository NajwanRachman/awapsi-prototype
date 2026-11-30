@extends('layouts.app')

@section('title', ($laporan ? 'Ubah' : 'Buat') . ' Match Summary')
@section('page-title', ($laporan ? 'Ubah' : 'Buat') . ' Match Summary')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('match-summary.index') }}" class="hover:text-[#166534]">Match Summary</a>
    <span>/</span>
    <span class="text-[#172B21] font-semibold">{{ $laporan ? 'Edit' : 'Buat' }}</span>
@endsection

@section('content')
@php
    $ptg = $penugasan->pertandingan;
    $timOptions = [
        ['id' => $ptg->tim_a_id, 'nama' => $ptg->timA->nama_tim . ' (Tuan Rumah)'],
        ['id' => $ptg->tim_b_id, 'nama' => $ptg->timB->nama_tim . ' (Tamu)'],
    ];

    $existingKartu = old('kartu', $laporan?->kartuPertandingan->map(fn($k) => [
        'nama_pemain' => $k->nama_pemain,
        'nomor_punggung' => $k->nomor_punggung,
        'tim_id' => $k->tim_id,
        'jenis_kartu' => $k->jenis_kartu,
        'menit' => $k->menit,
        'alasan' => $k->alasan,
    ])->toArray() ?? []);

    $kartuKuning = collect($existingKartu)->filter(fn($k) => ($k['jenis_kartu'] ?? '') === 'Kuning')->values();
    $kartuMerah = collect($existingKartu)->filter(fn($k) => ($k['jenis_kartu'] ?? '') === 'Merah')->values();
@endphp

<div class="max-w-5xl space-y-5">
    @if($laporan && $laporan->status_laporan === 'Perlu Revisi' && $laporan->catatan_revisi)
        <div class="bg-rose-50 border border-rose-200 rounded-xl p-4 text-xs text-rose-800">
            <div class="font-bold mb-1">Catatan Revisi Manager:</div>
            <p>{{ $laporan->catatan_revisi }}</p>
        </div>
    @endif

    {{-- A. Informasi Pertandingan (Otomatis dari Penugasan) --}}
    <div class="aw-card p-5 border-l-4 border-l-[#166534]">
        <div class="text-[11px] font-bold uppercase tracking-wider text-[#166534] mb-2">A. Informasi Pertandingan</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div>
                <span class="text-[#64748B] block">Kompetisi</span>
                <span class="font-bold text-[#172B21]">{{ $ptg->kompetisi->nama_kompetisi }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Tanggal &amp; Kick-off</span>
                <span class="font-bold text-[#172B21]">{{ $ptg->tanggal_pertandingan->format('d M Y') }} ({{ substr($ptg->jam_kick_off, 0, 5) }})</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Lokasi / Stadion</span>
                <span class="font-bold text-[#172B21]">{{ $ptg->stadion->nama_stadion }}</span>
            </div>
            <div>
                <span class="text-[#64748B] block">Tim Tuan Rumah vs Tamu</span>
                <span class="font-bold text-[#172B21]">{{ $ptg->timA->nama_tim }} vs {{ $ptg->timB->nama_tim }}</span>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ $laporan ? route('match-summary.update', $laporan) : route('match-summary.store') }}" enctype="multipart/form-data" class="space-y-6 aw-card p-6">
        @csrf
        @if($laporan)
            @method('PUT')
        @else
            <input type="hidden" name="penugasan_id" value="{{ $penugasan->id }}">
        @endif

        {{-- Perangkat Wasit Pertandingan (Diisi Wasit Utama) --}}
        <div class="pb-5 border-b border-[#E2E8F0]">
            <h3 class="text-sm font-bold text-[#172B21] mb-1">Perangkat Pertandingan</h3>
            <p class="text-xs text-[#64748B] mb-3">Wasit Utama mengisi nama Asisten Wasit 1, Asisten Wasit 2, dan Wasit Pengganti yang bertugas.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                <div>
                    <label class="block font-semibold text-[#64748B] mb-1">Wasit Utama (Pelapor)</label>
                    <input type="text" value="{{ auth()->user()->name }}" readonly class="aw-input bg-[#F8FAF8] text-[#64748B] cursor-not-allowed">
                </div>
                <div>
                    <label class="block font-semibold text-[#172B21] mb-1">Asisten Wasit 1 *</label>
                    <input type="text" name="asisten_wasit_1" value="{{ old('asisten_wasit_1', $laporan->asisten_wasit_1 ?? ($perangkatDefault['asisten_wasit_1'] ?? '')) }}" required placeholder="Nama Asisten Wasit 1" class="aw-input">
                </div>
                <div>
                    <label class="block font-semibold text-[#172B21] mb-1">Asisten Wasit 2 *</label>
                    <input type="text" name="asisten_wasit_2" value="{{ old('asisten_wasit_2', $laporan->asisten_wasit_2 ?? ($perangkatDefault['asisten_wasit_2'] ?? '')) }}" required placeholder="Nama Asisten Wasit 2" class="aw-input">
                </div>
                <div>
                    <label class="block font-semibold text-[#172B21] mb-1">Wasit Pengganti (Cadangan)</label>
                    <input type="text" name="wasit_pengganti" value="{{ old('wasit_pengganti', $laporan->wasit_pengganti ?? ($perangkatDefault['wasit_pengganti'] ?? '')) }}" placeholder="Nama Wasit Pengganti" class="aw-input">
                </div>
            </div>
        </div>

        {{-- B. Hasil Pertandingan --}}
        <div>
            <h3 class="text-sm font-bold text-[#172B21] mb-1">B. Hasil Pertandingan</h3>
            <p class="text-xs text-[#64748B] mb-4">Skor akhir tim tuan rumah dan tim tamu wajib diisi. Informasi pencetak gol bersifat opsional.</p>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                <div>
                    <label class="block font-semibold text-[#172B21] mb-1">Skor Akhir {{ $ptg->timA->nama_tim }} *</label>
                    <input type="number" min="0" name="skor_akhir_a" value="{{ old('skor_akhir_a', $laporan->skor_akhir_a ?? 0) }}" required class="aw-input font-bold text-base">
                </div>
                <div>
                    <label class="block font-semibold text-[#172B21] mb-1">Skor Akhir {{ $ptg->timB->nama_tim }} *</label>
                    <input type="number" min="0" name="skor_akhir_b" value="{{ old('skor_akhir_b', $laporan->skor_akhir_b ?? 0) }}" required class="aw-input font-bold text-base">
                </div>
                <div>
                    <label class="block font-semibold text-[#64748B] mb-1">Babak 1 ({{ $ptg->timA->singkatan ?? 'Tim A' }})</label>
                    <input type="number" min="0" name="skor_babak_pertama_a" value="{{ old('skor_babak_pertama_a', $laporan->skor_babak_pertama_a ?? 0) }}" class="aw-input">
                </div>
                <div>
                    <label class="block font-semibold text-[#64748B] mb-1">Babak 1 ({{ $ptg->timB->singkatan ?? 'Tim B' }})</label>
                    <input type="number" min="0" name="skor_babak_pertama_b" value="{{ old('skor_babak_pertama_b', $laporan->skor_babak_pertama_b ?? 0) }}" class="aw-input">
                </div>
                <div>
                    <label class="block font-semibold text-[#64748B] mb-1">Babak 2 ({{ $ptg->timA->singkatan ?? 'Tim A' }})</label>
                    <input type="number" min="0" name="skor_babak_kedua_a" value="{{ old('skor_babak_kedua_a', $laporan->skor_babak_kedua_a ?? 0) }}" class="aw-input">
                </div>
                <div>
                    <label class="block font-semibold text-[#64748B] mb-1">Babak 2 ({{ $ptg->timB->singkatan ?? 'Tim B' }})</label>
                    <input type="number" min="0" name="skor_babak_kedua_b" value="{{ old('skor_babak_kedua_b', $laporan->skor_babak_kedua_b ?? 0) }}" class="aw-input">
                </div>
                <div>
                    <label class="block font-semibold text-[#64748B] mb-1">Tambahan Waktu B1 (Menit)</label>
                    <input type="number" min="0" name="tambahan_waktu_babak_1" value="{{ old('tambahan_waktu_babak_1', $laporan->tambahan_waktu_babak_1 ?? 0) }}" class="aw-input">
                </div>
                <div>
                    <label class="block font-semibold text-[#64748B] mb-1">Tambahan Waktu B2 (Menit)</label>
                    <input type="number" min="0" name="tambahan_waktu_babak_2" value="{{ old('tambahan_waktu_babak_2', $laporan->tambahan_waktu_babak_2 ?? 0) }}" class="aw-input">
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
            <div class="rounded-xl border border-amber-200 bg-amber-50/40 p-4">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-4 rounded-xs bg-amber-400 border border-amber-500 inline-block"></span>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-amber-900">Kartu Kuning</h4>
                    </div>
                    <button type="button" onclick="addKartuRow('kuning-container', 'kuning-template')" class="px-3.5 py-1.5 rounded-lg bg-[#D4A017] hover:bg-amber-600 text-white text-xs font-semibold shadow-xs transition cursor-pointer">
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
                                <select name="kartu[{{ $idx }}][tim_id]" required class="aw-input text-xs py-1.5">
                                    @foreach($timOptions as $t)
                                        <option value="{{ $t['id'] }}" @selected(($k['tim_id'] ?? '') == $t['id'])>{{ $t['nama'] }}</option>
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
            <div class="rounded-xl border border-rose-200 bg-rose-50/40 p-4">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-4 rounded-xs bg-rose-600 border border-rose-700 inline-block"></span>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-rose-900">Kartu Merah</h4>
                    </div>
                    <button type="button" onclick="addKartuRow('merah-container', 'merah-template')" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">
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
                                <select name="kartu[{{ $idx }}][tim_id]" required class="aw-input text-xs py-1.5">
                                    @foreach($timOptions as $t)
                                        <option value="{{ $t['id'] }}" @selected(($k['tim_id'] ?? '') == $t['id'])>{{ $t['nama'] }}</option>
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
                            <select name="gol[{{ $i }}][tim_id]" required class="aw-input text-xs py-1.5">
                                @foreach($timOptions as $t)
                                    <option value="{{ $t['id'] }}" @selected(($g['tim_id'] ?? '') == $t['id'])>{{ $t['nama'] }}</option>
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
                    <label class="block font-semibold text-[#172B21] mb-1">Sikap Pemain {{ $ptg->timA->nama_tim }}</label>
                    <textarea name="sikap_pemain_a" rows="2" class="aw-input text-xs">{{ old('sikap_pemain_a', $laporan->sikap_pemain_a ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block font-semibold text-[#172B21] mb-1">Sikap Pemain {{ $ptg->timB->nama_tim }}</label>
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
                   class="w-full text-xs text-[#64748B] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#DCFCE7] file:text-[#166534] file:font-semibold hover:file:bg-emerald-200 cursor-pointer">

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
            <select name="kartu[__IDX__][tim_id]" required class="aw-input text-xs py-1.5">
                @foreach($timOptions as $t)
                    <option value="{{ $t['id'] }}">{{ $t['nama'] }}</option>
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
            <select name="kartu[__IDX__][tim_id]" required class="aw-input text-xs py-1.5">
                @foreach($timOptions as $t)
                    <option value="{{ $t['id'] }}">{{ $t['nama'] }}</option>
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
            <select name="gol[__IDX__][tim_id]" required class="aw-input text-xs py-1.5">
                @foreach($timOptions as $t)
                    <option value="{{ $t['id'] }}">{{ $t['nama'] }}</option>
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
</script>
@endpush
@endsection
