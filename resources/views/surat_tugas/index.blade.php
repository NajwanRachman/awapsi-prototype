@extends('layouts.app')

@section('title', 'Daftar Surat Penugasan')
@section('page-title', 'Surat Penugasan Wasit')

@section('breadcrumb')
    <span>/</span>
    <span class="text-slate-800">Surat Penugasan</span>
@endsection

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-xs text-[#64748B]">Kelola pengajuan, revisi, dan penerbitan surat tugas wasit.</p>
        <a href="{{ route('surat-tugas.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-xs font-semibold shadow-xs transition">
            + Buat Surat Penugasan
        </a>
    </div>

    <form method="GET" action="{{ route('surat-tugas.index') }}" class="bg-white p-4 rounded-xl border border-[#E2E8F0] grid grid-cols-1 sm:grid-cols-3 gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor surat, tujuan, tempat..." class="rounded-lg border border-slate-300 px-3 py-2 text-xs outline-none focus:border-[#166534]">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-xs outline-none focus:border-[#166534]">
            <option value="">Semua Status</option>
            @foreach(['Draft', 'Diajukan', 'Perlu Revisi', 'Disetujui', 'Terbit'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 rounded-lg bg-[#14532D] hover:bg-[#166534] text-white text-xs font-semibold cursor-pointer">Filter</button>
            <a href="{{ route('surat-tugas.index') }}" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-slate-600 hover:bg-[#F8FAF8]">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
                        <th class="px-4 py-3">No. Surat / Tanggal</th>
                        <th class="px-4 py-3">Tujuan &amp; Tempat</th>
                        <th class="px-4 py-3">Penugasan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($suratList as $surat)
                        <tr class="hover:bg-[#F8FAF8]">
                            <td class="px-4 py-3">
                                <div class="text-xs font-bold text-[#172B21]">{{ $surat->nomor_surat ?? 'Belum Bernomor' }}</div>
                                <div class="text-[11px] text-[#64748B]">Dibuat: {{ $surat->tanggal_pembuatan->format('d M Y') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-[#172B21]">{{ $surat->tujuan_penugasan }}</div>
                                <div class="text-xs text-[#64748B]">{{ $surat->tempat_penugasan }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $surat->penugasan_count }} wasit</td>
                            <td class="px-4 py-3"><x-status-badge :status="$surat->status_surat" /></td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('surat-tugas.show', $surat) }}" class="text-xs font-semibold text-[#166534] hover:underline">Detail</a>
                                @if($surat->bisaDiubah())
                                    <a href="{{ route('surat-tugas.edit', $surat) }}" class="text-xs font-semibold text-slate-700 hover:underline">Ubah</a>
                                @endif
                                @if($surat->status_surat === 'Terbit')
                                    <a href="{{ route('surat-tugas.pdf', $surat) }}" class="text-xs font-semibold text-emerald-600 hover:underline">Unduh PDF</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6"><x-empty-state title="Belum ada surat tugas" description="Silakan buat surat penugasan baru untuk mulai menugaskan wasit." /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($suratList->hasPages())
            <div class="px-4 py-3 border-t border-[#E2E8F0]">{{ $suratList->links() }}</div>
        @endif
    </div>
</div>
@endsection
