@extends('layouts.app')

@section('title', 'Dashboard Wasit')
@section('page-title', 'Dashboard Wasit')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-semibold">Dashboard Wasit</span>
@endsection

@section('content')
<div class="space-y-6">
    @if($wasit)
        <div class="aw-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-l-4 border-l-[#16A34A]">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg font-extrabold text-[#172B21]">{{ auth()->user()->name }}</h2>
                    <x-status-badge :status="$wasit->jenjang" />
                    <x-status-badge :status="$wasit->status_ketersediaan" />
                </div>
                <p class="text-xs text-[#64748B] mt-1">No. Lisensi: <span class="font-mono font-semibold text-[#172B21]">{{ $wasit->nomor_lisensi }}</span></p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('surat-tugas.saya') }}" class="btn-primary">Surat Tugas Saya</a>
                <a href="{{ route('laporan-khusus.create') }}" class="btn-secondary">+ Laporan Khusus</a>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card title="Penugasan Aktif" :value="$stats['total_penugasan']" subtitle="Surat tugas berstatus Terbit" accent="green" />
        <x-stat-card title="Terlaksana" :value="$stats['terlaksana']" subtitle="Match Summary Terdokumentasi" accent="emerald" />
        <x-stat-card title="Perlu Revisi" :value="$stats['perlu_revisi']" subtitle="Perlu perbaikan laporan" accent="rose" />
        <x-stat-card title="Belum Dilaporkan" :value="$stats['belum_lapor']" subtitle="Draft atau belum dibuat" accent="gold" />
    </div>

    <div class="aw-card overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#172B21]">Daftar Penugasan Resmi Saya</h2>
            <a href="{{ route('match-summary.index') }}" class="text-xs font-semibold text-[#166534] hover:underline">Kelola Match Summary &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-[#64748B]">
                        <th class="px-4 py-3">No. Surat</th>
                        <th class="px-4 py-3">Pertandingan</th>
                        <th class="px-4 py-3">Jadwal &amp; Lokasi</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Status Laporan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($penugasanSaya as $p)
                        <tr class="hover:bg-[#F8FAF8]">
                            <td class="px-4 py-3 text-xs font-bold text-[#172B21]">{{ $p->suratTugas->nomor_surat }}</td>
                            <td class="px-4 py-3 font-semibold text-[#172B21]">{{ $p->pertandingan->tajuk }}</td>
                            <td class="px-4 py-3 text-xs text-[#64748B]">
                                {{ $p->pertandingan->tanggal_pertandingan->format('d M Y') }} &middot; {{ substr($p->pertandingan->jam_kick_off, 0, 5) }}<br>
                                <span>{{ $p->pertandingan->stadion->nama_stadion }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs font-medium text-[#172B21]">{{ $p->peran_wasit }}</td>
                            <td class="px-4 py-3">
                                @if($p->laporanWasit)
                                    <x-status-badge :status="$p->laporanWasit->status_laporan" />
                                @else
                                    <span class="text-xs text-[#64748B]">Belum dibuat</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('surat-tugas.show', $p->suratTugas) }}" class="text-xs font-semibold text-[#166534] hover:underline">Surat</a>
                                @if($p->laporanWasit)
                                    <a href="{{ route('match-summary.show', $p->laporanWasit) }}" class="text-xs font-semibold text-[#172B21] hover:underline">Laporan</a>
                                @elseif($p->peran_wasit === 'Wasit Utama')
                                    <a href="{{ route('match-summary.create', ['penugasan_id' => $p->id]) }}" class="text-xs font-semibold text-[#16A34A] hover:underline">+ Buat Summary</a>
                                @else
                                    <span class="text-[11px] text-[#64748B]">Diisi Wasit Utama</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-xs text-[#64748B]">Belum ada penugasan resmi yang diterbitkan untuk Anda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($laporanKhususSaya->isNotEmpty())
        <div class="aw-card overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#172B21]">Laporan Khusus Saya</h2>
                <a href="{{ route('laporan-khusus.index') }}" class="text-xs font-semibold text-[#166534] hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($laporanKhususSaya as $lk)
                    <div class="px-5 py-3 flex items-center justify-between">
                        <div>
                            <span class="font-semibold text-[#172B21]">{{ $lk->jenis_kejadian }}</span>
                            <span class="text-[#64748B] ml-2">{{ $lk->pertandingan->tajuk }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <x-status-badge :status="$lk->status_laporan" />
                            <a href="{{ route('laporan-khusus.show', $lk) }}" class="font-semibold text-[#166534] hover:underline">Detail</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
