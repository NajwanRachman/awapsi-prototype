@extends('layouts.app')

@section('title', 'Dashboard Manager Penugasan')
@section('page-title', 'Dashboard Manager Penugasan')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-semibold">Dashboard Manager</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="aw-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-l-4 border-l-[#166534]">
        <div>
            <span class="px-2 py-0.5 rounded bg-[#DCFCE7] text-[#166534] text-[10px] font-bold uppercase tracking-wider">Manager Penugasan</span>
            <h2 class="text-lg font-extrabold text-[#172B21] mt-1">Ringkasan Operasional Penugasan</h2>
            <p class="text-xs text-[#64748B]">Kelola surat penugasan wasit, penerbitan dokumen resmi, dan tinjauan Match Summary.</p>
        </div>
        <a href="{{ route('surat-tugas.create') }}" class="btn-primary shrink-0">+ Buat Surat Penugasan</a>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
        <x-stat-card title="Draft Surat" :value="$stats['draft_surat']" subtitle="Belum diajukan" accent="navy" />
        <x-stat-card title="Menunggu Ketua" :value="$stats['menunggu_verifikasi']" subtitle="Status Diajukan" accent="gold" />
        <x-stat-card title="Perlu Revisi" :value="$stats['perlu_revisi']" subtitle="Catatan dari Ketua" accent="rose" />
        <x-stat-card title="Siap Terbit" :value="$stats['siap_terbit']" subtitle="Disetujui Ketua" accent="emerald" />
        <x-stat-card title="Surat Terbit" :value="$stats['surat_terbit']" subtitle="Resmi berjalan" accent="green" />
        <x-stat-card title="Summary Masuk" :value="$stats['match_summary_masuk']" subtitle="Menunggu tinjauan" accent="amber" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="aw-card overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#172B21]">Surat Tugas Terbaru</h2>
                <a href="{{ route('surat-tugas.index') }}" class="text-xs font-semibold text-[#166534] hover:underline">Kelola Surat &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($suratTerbaru as $surat)
                    <div class="p-4 flex items-center justify-between gap-4 hover:bg-[#F8FAF8] transition">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-[#172B21] truncate">{{ $surat->tujuan_penugasan }}</span>
                                <x-status-badge :status="$surat->status_surat" />
                            </div>
                            <p class="text-xs text-[#64748B] mt-0.5">{{ $surat->nomor_surat ?? 'Belum bernomor' }} &middot; {{ $surat->penugasan->count() }} penugasan</p>
                        </div>
                        <a href="{{ route('surat-tugas.show', $surat) }}" class="btn-secondary shrink-0">Detail</a>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-[#64748B]">Belum ada surat tugas.</div>
                @endforelse
            </div>
        </div>

        <div class="aw-card overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#172B21]">Match Summary Menunggu Pemeriksaan</h2>
                <a href="{{ route('match-summary.index') }}" class="text-xs font-semibold text-[#166534] hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($matchSummaryMasuk as $ms)
                    <div class="p-4 flex items-center justify-between gap-4 hover:bg-[#F8FAF8] transition">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-[#172B21] truncate">{{ $ms->pertandingan?->tajuk }}</p>
                            <p class="text-xs text-[#64748B] mt-0.5">Skor {{ $ms->skor_akhir_a }} - {{ $ms->skor_akhir_b }} &middot; Wasit: {{ $ms->wasit?->user?->name }}</p>
                        </div>
                        <a href="{{ route('match-summary.show', $ms) }}" class="btn-primary shrink-0">Tinjau</a>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-[#64748B]">Tidak ada Match Summary yang menunggu pemeriksaan.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Pertandingan Mendatang --}}
    <div class="aw-card overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E2E8F0]">
            <h2 class="text-sm font-bold text-[#172B21]">Jadwal Pertandingan Mendatang</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-[#64748B]">
                        <th class="px-4 py-3">Nomor</th>
                        <th class="px-4 py-3">Pertandingan</th>
                        <th class="px-4 py-3">Kompetisi</th>
                        <th class="px-4 py-3">Tanggal &amp; Kick-off</th>
                        <th class="px-4 py-3">Stadion</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pertandinganMendatang as $ptg)
                        <tr class="hover:bg-[#F8FAF8]">
                            <td class="px-4 py-3 text-xs font-mono font-semibold text-[#172B21]">{{ $ptg->nomor_pertandingan }}</td>
                            <td class="px-4 py-3 font-semibold text-[#172B21]">{{ $ptg->tajuk }}</td>
                            <td class="px-4 py-3 text-xs text-[#64748B]">{{ $ptg->kompetisi->nama_kompetisi }}</td>
                            <td class="px-4 py-3 text-xs text-[#172B21]">{{ $ptg->tanggal_pertandingan->format('d M Y') }} &middot; {{ substr($ptg->jam_kick_off, 0, 5) }}</td>
                            <td class="px-4 py-3 text-xs text-[#64748B]">{{ $ptg->stadion->nama_stadion }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-xs text-[#64748B]">Tidak ada jadwal pertandingan mendatang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
