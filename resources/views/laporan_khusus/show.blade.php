@extends('layouts.app')

@section('title', 'Detail Laporan Khusus')
@section('page-title', 'Detail Laporan Khusus')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('laporan-khusus.index') }}" class="hover:text-[#172B21]">Laporan Khusus</a>
    <span>/</span>
    <span class="text-slate-800">#{{ $laporan->id }}</span>
@endsection

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="bg-white rounded-xl border border-[#E2E8F0]  p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-lg font-bold text-[#172B21]">{{ $laporan->jenis_kejadian }}</h2>
                    <x-status-badge :status="$laporan->status_laporan" />
                </div>
                <p class="text-xs text-[#64748B] mt-1">
                    Pertandingan: {{ $laporan->nama_pertandingan }}
                    @if($laporan->suratTugas?->nomor_surat)
                        ({{ $laporan->suratTugas->nomor_surat }})
                    @endif
                    &middot; {{ $laporan->lokasi_pertandingan_tampil }}
                    &middot; Pelapor: {{ $laporan->pelapor->name }} &middot; {{ $laporan->tanggal_laporan->format('d M Y') }}
                </p>
            </div>
        </div>

        <div class="border-t border-slate-100 pt-4 space-y-3 text-sm">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1">Kronologi Kejadian</h3>
                <p class="text-slate-800 whitespace-pre-line">{{ $laporan->kronologi }}</p>
            </div>
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#64748B] mb-1">Tindakan yang Dilakukan</h3>
                <p class="text-slate-800 whitespace-pre-line">{{ $laporan->tindakan }}</p>
            </div>
        </div>

        <div class="border-t border-slate-100 pt-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">Bukti Pendukung / Lampiran</h3>
            @forelse($laporan->lampiran as $lamp)
                <div class="flex items-center justify-between p-2.5 bg-[#F8FAF8] rounded-lg border border-[#E2E8F0] text-xs mb-2">
                    <span class="font-medium text-slate-800">{{ $lamp->nama_file }} ({{ strtoupper($lamp->jenis_file) }})</span>
                    <a href="{{ route('laporan-khusus.lampiran', $lamp) }}" class="font-semibold text-[#172B21] hover:underline">Unduh</a>
                </div>
            @empty
                <p class="text-xs text-slate-400">Tidak ada lampiran bukti pendukung.</p>
            @endforelse
        </div>

        @can('updateStatus', $laporan)
            <form method="POST" action="{{ route('laporan-khusus.status', $laporan) }}" class="border-t border-[#E2E8F0] pt-4 flex items-center justify-end gap-3">
                @csrf
                @method('PATCH')
                <select name="status_laporan" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
                    @foreach(['Dilaporkan', 'Ditinjau', 'Selesai'] as $st)
                        <option value="{{ $st }}" @selected($laporan->status_laporan === $st)>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-xs font-semibold cursor-pointer">Perbarui Status</button>
            </form>
        @endcan
    </div>
</div>
@endsection
