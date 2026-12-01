@extends('layouts.app')

@section('title', 'Verifikasi Surat Tugas')
@section('page-title', 'Verifikasi Surat Tugas')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-medium">Verifikasi Surat</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="aw-panel overflow-hidden">
        <div class="px-5 py-3.5 border-b border-[#E2E8F0]">
            <h2 class="text-sm font-bold text-[#172B21]">Pengajuan Menunggu Verifikasi</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="aw-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pertandingan / Kegiatan</th>
                        <th>Tempat</th>
                        <th>Pembuat</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suratMenunggu as $surat)
                        <tr>
                            <td class="whitespace-nowrap text-xs text-[#64748B]">{{ $surat->tanggal_pembuatan->format('d M Y') }}</td>
                            <td class="font-semibold text-[#172B21]">{{ $surat->nama_pertandingan ?? $surat->tujuan_penugasan }}</td>
                            <td class="text-xs text-[#64748B]">{{ $surat->tempat_penugasan }}</td>
                            <td class="text-xs">{{ $surat->pembuat?->name }}</td>
                            <td class="whitespace-nowrap"><x-status-badge :status="$surat->status_surat" /></td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('verifikasi.show', $surat) }}" class="btn-primary py-1 px-2.5 text-xs">Periksa</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state title="Tidak ada pengajuan menunggu" description="Seluruh pengajuan surat tugas telah diperiksa." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($suratMenunggu->hasPages())
            <div class="px-4 py-3 border-t border-[#E2E8F0]">{{ $suratMenunggu->links() }}</div>
        @endif
    </div>

    <div class="aw-panel overflow-hidden">
        <div class="px-5 py-3.5 border-b border-[#E2E8F0]">
            <h2 class="text-sm font-bold text-[#172B21]">Keputusan Verifikasi Terbaru</h2>
        </div>
        <div class="divide-y divide-[#F1F5F9] text-xs">
            @foreach($riwayatVerifikasi as $s)
                <div class="px-5 py-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <span class="font-semibold text-[#172B21]">{{ $s->nama_pertandingan ?? $s->tujuan_penugasan }}</span>
                        @if($s->nomor_surat)
                            <span class="font-mono text-[#64748B] ml-2">{{ $s->nomor_surat }}</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <x-status-badge :status="$s->status_surat" />
                        <a href="{{ route('verifikasi.show', $s) }}" class="btn-tertiary">Lihat</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
