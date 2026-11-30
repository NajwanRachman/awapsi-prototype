@extends('layouts.app')

@section('title', 'Detail Match Summary')
@section('page-title', 'Detail Match Summary')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('match-summary.index') }}" class="hover:text-[#111111]">Match Summary</a>
    <span>/</span>
    <span class="text-[#111111] font-semibold">{{ $laporan->pertandingan->nomor_pertandingan }}</span>
@endsection

@section('content')
@php
    $kartuKuning = $laporan->kartuPertandingan->where('jenis_kartu', 'Kuning');
    $kartuMerah = $laporan->kartuPertandingan->where('jenis_kartu', 'Merah');
@endphp

<div class="space-y-6">
    <div class="aw-card p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="text-lg font-extrabold text-[#111111]">{{ $laporan->pertandingan->tajuk }}</h2>
                    <x-status-badge :status="$laporan->status_laporan" />
                </div>
                <p class="text-xs text-[#787774] mt-1">
                    {{ $laporan->pertandingan->kompetisi->nama_kompetisi }} &middot; {{ $laporan->pertandingan->tanggal_pertandingan->format('d M Y') }} &middot; {{ $laporan->pertandingan->stadion->nama_stadion }} &middot; Wasit: <strong class="text-[#111111]">{{ $laporan->wasit->user->name }}</strong>
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                @can('update', $laporan)
                    <a href="{{ route('match-summary.edit', $laporan) }}" class="btn-primary">Ubah / Kirim Ulang</a>
                @endcan
                <a href="{{ route('match-summary.pdf', $laporan) }}" class="btn-secondary">Unduh PDF</a>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 bg-[#FBFBFA] p-4 rounded-xl border border-[#EAEAEA] text-xs">
            <div><span class="text-[#787774] block">Wasit Utama</span><span class="font-bold text-[#111111]">{{ $laporan->wasit->user->name }}</span></div>
            <div><span class="text-[#787774] block">Asisten Wasit 1</span><span class="font-bold text-[#111111]">{{ $laporan->asisten_wasit_1 ?? '-' }}</span></div>
            <div><span class="text-[#787774] block">Asisten Wasit 2</span><span class="font-bold text-[#111111]">{{ $laporan->asisten_wasit_2 ?? '-' }}</span></div>
            <div><span class="text-[#787774] block">Wasit Pengganti</span><span class="font-bold text-[#111111]">{{ $laporan->wasit_pengganti ?? '-' }}</span></div>
        </div>

        <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4 bg-[#FBFBFA] p-4 rounded-xl border border-[#EAEAEA] text-center">
            <div>
                <div class="text-xs text-[#787774]">Babak 1</div>
                <div class="text-lg font-bold text-[#111111]">{{ $laporan->skor_babak_pertama_a }} - {{ $laporan->skor_babak_pertama_b }}</div>
            </div>
            <div>
                <div class="text-xs text-[#787774]">Skor Akhir</div>
                <div class="text-2xl font-extrabold text-[#111111]">{{ $laporan->skor_akhir_a }} - {{ $laporan->skor_akhir_b }}</div>
            </div>
            <div>
                <div class="text-xs text-[#787774]">Tambahan Waktu</div>
                <div class="text-lg font-bold text-[#111111]">+{{ $laporan->tambahan_waktu_babak_1 }}' / +{{ $laporan->tambahan_waktu_babak_2 }}'</div>
            </div>
        </div>

        @if($laporan->catatan_revisi)
            <div class="mt-4 p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-xs text-rose-800">
                <strong>Catatan Revisi Manager:</strong> {{ $laporan->catatan_revisi }}
            </div>
        @endif

        @can('review', $laporan)
            <form method="POST" action="{{ route('match-summary.review', $laporan) }}" class="mt-6 pt-5 border-t border-[#EAEAEA] space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#111111] mb-1">Catatan Pemeriksaan Manager (Wajib jika dikembalikan untuk revisi)</label>
                    <textarea name="catatan_revisi" rows="2" placeholder="Tuliskan catatan perbaikan jika ada..." class="aw-input text-xs"></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="submit" name="keputusan" value="Perlu Revisi" class="btn-danger">Kembalikan untuk Revisi</button>
                    <button type="submit" name="keputusan" value="Terdokumentasi" class="btn-emerald">Tetapkan Terdokumentasi (Final)</button>
                </div>
            </form>
        @endcan
    </div>

    {{-- Kartu Kuning & Kartu Merah --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="aw-card overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#EAEAEA] bg-amber-50/50 flex items-center justify-between">
                <span class="font-bold text-sm text-amber-900">Daftar Kartu Kuning</span>
                <span class="text-xs font-bold text-amber-800">{{ $kartuKuning->count() }} kartu</span>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse($kartuKuning as $k)
                    <div class="px-5 py-3">
                        <div class="flex items-center justify-between font-semibold text-[#111111]">
                            <span>{{ $k->menit }}' &middot; {{ $k->nama_pemain }} @if($k->nomor_punggung)(#{{ $k->nomor_punggung }})@endif</span>
                            <span class="text-amber-700">{{ $k->tim->nama_tim }}</span>
                        </div>
                        @if($k->alasan)
                            <div class="text-[#787774] mt-0.5">{{ $k->alasan }}</div>
                        @endif
                    </div>
                @empty
                    <div class="p-5 text-[#787774]">Tidak ada kartu kuning.</div>
                @endforelse
            </div>
        </div>

        <div class="aw-card overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#EAEAEA] bg-rose-50/50 flex items-center justify-between">
                <span class="font-bold text-sm text-rose-900">Daftar Kartu Merah</span>
                <span class="text-xs font-bold text-rose-800">{{ $kartuMerah->count() }} kartu</span>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse($kartuMerah as $k)
                    <div class="px-5 py-3">
                        <div class="flex items-center justify-between font-semibold text-[#111111]">
                            <span>{{ $k->menit }}' &middot; {{ $k->nama_pemain }} @if($k->nomor_punggung)(#{{ $k->nomor_punggung }})@endif</span>
                            <span class="text-rose-700">{{ $k->tim->nama_tim }}</span>
                        </div>
                        @if($k->alasan)
                            <div class="text-[#787774] mt-0.5">{{ $k->alasan }}</div>
                        @endif
                    </div>
                @empty
                    <div class="p-5 text-[#787774]">Tidak ada kartu merah.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Catatan Pertandingan & Gol Opsional --}}
    <div class="aw-card p-5 space-y-4">
        <h3 class="text-sm font-bold text-[#111111]">Catatan Pertandingan</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div><span class="text-[#787774] block">Sikap Pemain {{ $laporan->pertandingan->timA->nama_tim }}</span><span class="font-medium text-[#111111]">{{ $laporan->sikap_pemain_a ?? '-' }}</span></div>
            <div><span class="text-[#787774] block">Sikap Pemain {{ $laporan->pertandingan->timB->nama_tim }}</span><span class="font-medium text-[#111111]">{{ $laporan->sikap_pemain_b ?? '-' }}</span></div>
            <div><span class="text-[#787774] block">Sikap Penonton</span><span class="font-medium text-[#111111]">{{ $laporan->sikap_penonton ?? '-' }}</span></div>
            <div><span class="text-[#787774] block">Kejadian Penting</span><span class="font-medium text-[#111111]">{{ $laporan->kejadian ?? '-' }}</span></div>
        </div>

        @if($laporan->detailGol->isNotEmpty())
            <div class="pt-4 border-t border-[#EAEAEA]">
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#787774] mb-2">Catatan Gol (Opsional)</h4>
                <div class="flex flex-wrap gap-2 text-xs">
                    @foreach($laporan->detailGol as $g)
                        <span class="px-3 py-1 rounded-full bg-[#EDF3EC] text-[#111111] font-semibold">
                            {{ $g->menit }}' {{ $g->tim->singkatan ?? $g->tim->nama_tim }} {{ $g->nama_pencetak_gol ? '— ' . $g->nama_pencetak_gol : '' }} ({{ $g->jenis_gol }})
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="pt-4 border-t border-[#EAEAEA]">
            <h4 class="text-xs font-bold uppercase tracking-wider text-[#787774] mb-2">Bukti Foto Pertandingan</h4>
            @if($laporan->fotoBukti->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach($laporan->fotoBukti as $foto)
                        <a href="{{ route('match-summary.foto.show', $foto) }}" target="_blank" class="group rounded-lg border border-[#EAEAEA] bg-[#FBFBFA] p-2 hover:border-[#111111] transition">
                            <div class="aspect-video rounded overflow-hidden bg-slate-200 mb-1.5">
                                <img src="{{ route('match-summary.foto.show', $foto) }}" alt="{{ $foto->nama_file }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                            </div>
                            <div class="text-[11px] font-medium text-[#111111] truncate">{{ $foto->nama_file }}</div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-[#787774]">Tidak ada foto bukti yang diunggah.</p>
            @endif
        </div>
    </div>
</div>
@endsection
