@extends('layouts.app')

@section('title', 'Detail Match Summary')
@section('page-title', 'Detail Match Summary')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('match-summary.index') }}" class="hover:text-[#166534]">Match Summary</a>
    <span>/</span>
    <span class="text-[#172B21] font-medium">{{ $laporan->nomor_referensi }}</span>
@endsection

@section('content')
@php
    $kartuKuning = $laporan->kartuPertandingan->where('jenis_kartu', 'Kuning');
    $kartuMerah = $laporan->kartuPertandingan->where('jenis_kartu', 'Merah');
@endphp

<div class="space-y-6">
    {{-- Informasi Utama & Hasil Pertandingan --}}
    <div class="aw-panel p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-4 border-b border-[#E2E8F0]">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-base font-bold text-[#172B21]">{{ $laporan->nama_pertandingan }}</h2>
                    <x-status-badge :status="$laporan->status_laporan" />
                </div>
                <p class="text-xs text-[#64748B] mt-1">
                    {{ $laporan->kompetisi_tampil }} &middot;
                    {{ $laporan->tanggal_pertandingan_tampil }} &middot;
                    {{ $laporan->lokasi_pertandingan_tampil }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                @can('update', $laporan)
                    <a href="{{ route('match-summary.edit', $laporan) }}" class="btn-primary">Ubah / Kirim Ulang</a>
                @endcan
                <a href="{{ route('match-summary.pdf', $laporan) }}" class="btn-secondary">Unduh PDF</a>
            </div>
        </div>

        {{-- Skor & Perangkat Wasit --}}
        <div class="rounded-lg bg-[#F8FAF8] border border-[#E2E8F0] p-4 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center text-center sm:text-left pb-3 border-b border-[#E2E8F0]">
                <div>
                    <span class="text-[11px] uppercase tracking-wider font-semibold text-[#64748B] block">Tim A (Tuan Rumah)</span>
                    <span class="text-sm font-bold text-[#172B21]">{{ $laporan->nama_tim_a_tampil }}</span>
                </div>
                <div class="text-center">
                    <span class="text-[11px] uppercase tracking-wider font-semibold text-[#64748B] block">Skor Akhir</span>
                    <span class="text-2xl font-extrabold text-[#166534] font-mono">{{ $laporan->skor_akhir_a }} - {{ $laporan->skor_akhir_b }}</span>
                    <span class="block text-[11px] text-[#64748B] font-mono mt-0.5">
                        Babak 1: {{ $laporan->skor_babak_pertama_a }}-{{ $laporan->skor_babak_pertama_b }} | Babak 2: {{ $laporan->skor_babak_kedua_a }}-{{ $laporan->skor_babak_kedua_b }}
                    </span>
                </div>
                <div class="sm:text-right">
                    <span class="text-[11px] uppercase tracking-wider font-semibold text-[#64748B] block">Tim B (Tamu)</span>
                    <span class="text-sm font-bold text-[#172B21]">{{ $laporan->nama_tim_b_tampil }}</span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                <div>
                    <span class="text-[#64748B] block">Tambahan Waktu</span>
                    <span class="font-semibold text-[#172B21] font-mono">+{{ $laporan->tambahan_waktu_babak_1 }}' / +{{ $laporan->tambahan_waktu_babak_2 }}'</span>
                </div>
                <div>
                    <span class="text-[#64748B] block">Nomor Surat Tugas</span>
                    <span class="font-mono font-semibold text-[#172B21]">{{ $laporan->penugasan->suratTugas->nomor_surat ?? '-' }}</span>
                </div>
                @if(!empty($daftarPerangkat))
                    @foreach($daftarPerangkat as $perangkat)
                        <div>
                            <span class="text-[#64748B] block">{{ $perangkat['peran'] }}</span>
                            <span class="font-semibold text-[#172B21]">{{ $perangkat['nama'] }}</span>
                        </div>
                    @endforeach
                @else
                    <div>
                        <span class="text-[#64748B] block">Wasit Utama</span>
                        <span class="font-semibold text-[#172B21]">{{ $laporan->wasit->user->name }}</span>
                    </div>
                    @if($laporan->asisten_wasit_1)
                        <div>
                            <span class="text-[#64748B] block">Asisten Wasit 1</span>
                            <span class="font-semibold text-[#172B21]">{{ $laporan->asisten_wasit_1 }}</span>
                        </div>
                    @endif
                    @if($laporan->asisten_wasit_2)
                        <div>
                            <span class="text-[#64748B] block">Asisten Wasit 2</span>
                            <span class="font-semibold text-[#172B21]">{{ $laporan->asisten_wasit_2 }}</span>
                        </div>
                    @endif
                    @if($laporan->wasit_pengganti)
                        <div>
                            <span class="text-[#64748B] block">Wasit Cadangan</span>
                            <span class="font-semibold text-[#172B21]">{{ $laporan->wasit_pengganti }}</span>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        @if($laporan->catatan_revisi)
            <div class="p-3 rounded border border-rose-200 bg-rose-50 text-xs text-rose-800">
                <strong>Catatan Revisi Manager:</strong> {{ $laporan->catatan_revisi }}
            </div>
        @endif

        @can('review', $laporan)
            <form method="POST" action="{{ route('match-summary.review', $laporan) }}" class="pt-4 border-t border-[#E2E8F0] space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#172B21] mb-1">Catatan Pemeriksaan Manager (Wajib jika dikembalikan untuk revisi)</label>
                    <textarea name="catatan_revisi" rows="2" placeholder="Tuliskan catatan perbaikan jika ada..." class="aw-input"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="submit" name="keputusan" value="Perlu Revisi" class="btn-danger">Kembalikan untuk Revisi</button>
                    <button type="submit" name="keputusan" value="Terdokumentasi" class="btn-emerald">Tetapkan Terdokumentasi</button>
                </div>
            </form>
        @endcan
    </div>

    {{-- Kartu Kuning & Kartu Merah --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="aw-panel overflow-hidden">
            <div class="px-5 py-3 border-b border-[#E2E8F0] bg-amber-50/60 flex items-center justify-between">
                <span class="font-bold text-xs uppercase tracking-wider text-amber-900">Kartu Kuning</span>
                <span class="text-xs font-mono font-bold text-amber-800">{{ $kartuKuning->count() }}</span>
            </div>
            <table class="aw-table">
                <thead>
                    <tr><th>Menit</th><th>Pemain</th><th>Tim</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                    @forelse($kartuKuning as $k)
                        <tr>
                            <td class="font-mono">{{ $k->menit }}'</td>
                            <td class="font-semibold text-[#172B21]">{{ $k->nama_pemain }} @if($k->nomor_punggung)(#{{ $k->nomor_punggung }})@endif</td>
                            <td class="text-xs">{{ $k->nama_tim_tampil }}</td>
                            <td class="text-xs text-[#64748B]">{{ $k->alasan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-xs text-[#64748B] py-4">Tidak ada kartu kuning.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="aw-panel overflow-hidden">
            <div class="px-5 py-3 border-b border-[#E2E8F0] bg-rose-50/60 flex items-center justify-between">
                <span class="font-bold text-xs uppercase tracking-wider text-rose-900">Kartu Merah</span>
                <span class="text-xs font-mono font-bold text-rose-800">{{ $kartuMerah->count() }}</span>
            </div>
            <table class="aw-table">
                <thead>
                    <tr><th>Menit</th><th>Pemain</th><th>Tim</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                    @forelse($kartuMerah as $k)
                        <tr>
                            <td class="font-mono">{{ $k->menit }}'</td>
                            <td class="font-semibold text-[#172B21]">{{ $k->nama_pemain }} @if($k->nomor_punggung)(#{{ $k->nomor_punggung }})@endif</td>
                            <td class="text-xs">{{ $k->nama_tim_tampil }}</td>
                            <td class="text-xs text-[#64748B]">{{ $k->alasan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-xs text-[#64748B] py-4">Tidak ada kartu merah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Catatan Pertandingan & Bukti Foto --}}
    <div class="aw-panel p-5 space-y-4">
        <h3 class="text-sm font-bold text-[#172B21]">Catatan &amp; Dokumentasi Pertandingan</h3>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div><dt class="text-[#64748B]">Sikap Pemain {{ $laporan->nama_tim_a_tampil }}</dt><dd class="font-medium text-[#172B21] mt-0.5">{{ $laporan->sikap_pemain_a ?? '-' }}</dd></div>
            <div><dt class="text-[#64748B]">Sikap Pemain {{ $laporan->nama_tim_b_tampil }}</dt><dd class="font-medium text-[#172B21] mt-0.5">{{ $laporan->sikap_pemain_b ?? '-' }}</dd></div>
            <div><dt class="text-[#64748B]">Sikap Penonton</dt><dd class="font-medium text-[#172B21] mt-0.5">{{ $laporan->sikap_penonton ?? '-' }}</dd></div>
            <div><dt class="text-[#64748B]">Kejadian Penting</dt><dd class="font-medium text-[#172B21] mt-0.5">{{ $laporan->kejadian ?? '-' }}</dd></div>
        </dl>

        @if($laporan->detailGol->isNotEmpty())
            <div class="pt-4 border-t border-[#E2E8F0]">
                <div class="text-xs font-semibold text-[#64748B] mb-2">Catatan Gol (Opsional)</div>
                <div class="flex flex-wrap gap-2 text-xs">
                    @foreach($laporan->detailGol as $g)
                        <span class="px-2.5 py-1 rounded border border-[#E2E8F0] bg-[#F8FAF8] text-[#172B21]">
                            {{ $g->menit }}' {{ $g->nama_tim_tampil }} {{ $g->nama_pencetak_gol ? '— ' . $g->nama_pencetak_gol : '' }} ({{ $g->jenis_gol }})
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="pt-4 border-t border-[#E2E8F0]">
            <div class="text-xs font-semibold text-[#64748B] mb-2">Bukti Foto Pertandingan</div>
            @if($laporan->fotoBukti->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach($laporan->fotoBukti as $foto)
                        <a href="{{ route('match-summary.foto.show', $foto) }}" target="_blank" class="rounded border border-[#E2E8F0] bg-[#F8FAF8] p-2 hover:border-[#166534] transition">
                            <div class="aspect-video rounded overflow-hidden bg-slate-200 mb-1.5">
                                <img src="{{ route('match-summary.foto.show', $foto) }}" alt="{{ $foto->nama_file }}" class="w-full h-full object-cover">
                            </div>
                            <div class="text-[11px] font-medium text-[#172B21] truncate">{{ $foto->nama_file }}</div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-[#64748B]">Tidak ada foto bukti yang diunggah.</p>
            @endif
        </div>
    </div>
    @php
        $msPdfAvailable = in_array($laporan->status_laporan, ['Terkirim', 'Terdokumentasi'], true);
    @endphp

    <x-pdf-preview
        title="Preview Dokumen Match Summary"
        :subtitle="'Referensi: ' . $laporan->nomor_referensi"
        :available="$msPdfAvailable"
        :unavailable-message="'Match Summary masih berstatus ' . $laporan->status_laporan . '. Pratinjau dokumen PDF tersedia setelah laporan dikirim atau terdokumentasi.'"
        :preview-url="$msPdfAvailable ? route('match-summary.pdf.preview', $laporan) : null"
        :download-url="$msPdfAvailable ? route('match-summary.pdf', $laporan) : null"
    />
</div>
@endsection
