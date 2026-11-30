@extends('layouts.app')

@section('title', 'Arsip Match Summary')
@section('page-title', 'Arsip & Riwayat Match Summary')

@section('breadcrumb')
    <span>/</span>
    <span class="text-slate-800">Arsip Match Summary</span>
@endsection

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('arsip.match-summary') }}" class="bg-white p-4 rounded-xl border border-[#EAEAEA] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="nomor" value="{{ request('nomor') }}" placeholder="Nomor surat tugas..." class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
            <option value="">Semua Status</option>
            @foreach(['Draft', 'Terkirim', 'Perlu Revisi', 'Terdokumentasi'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
            @endforeach
        </select>
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
        <select name="wasit_id" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
            <option value="">Semua Wasit</option>
            @foreach($wasitList as $w)
                <option value="{{ $w->id }}" @selected(request('wasit_id') == $w->id)>{{ $w->user->name }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 rounded-lg bg-[#111111] text-white text-xs font-semibold cursor-pointer">Filter</button>
            <a href="{{ route('arsip.match-summary') }}" class="px-3 py-2 rounded-lg border border-[#EAEAEA] text-xs font-semibold text-slate-600">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-xl border border-[#EAEAEA]  overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#FBFBFA] border-b border-[#EAEAEA] text-xs font-semibold text-slate-600">
                        <th class="px-4 py-3">Pertandingan</th>
                        <th class="px-4 py-3">No. Surat</th>
                        <th class="px-4 py-3">Wasit</th>
                        <th class="px-4 py-3">Skor</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($laporanList as $l)
                        <tr class="hover:bg-[#FBFBFA]">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-[#111111]">{{ $l->pertandingan->tajuk }}</div>
                                <div class="text-xs text-[#787774]">{{ $l->pertandingan->tanggal_pertandingan->format('d M Y') }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-700">{{ $l->penugasan->suratTugas->nomor_surat ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs text-slate-700">{{ $l->wasit->user->name }}</td>
                            <td class="px-4 py-3 font-bold text-slate-800">{{ $l->skor_akhir_a }} - {{ $l->skor_akhir_b }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$l->status_laporan" /></td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('match-summary.show', $l) }}" class="text-xs font-semibold text-[#111111] hover:underline">Detail</a>
                                @if($l->penugasan->suratTugas->status_surat === 'Terbit')
                                    <a href="{{ route('match-summary.pdf', $l) }}" class="text-xs font-semibold text-[#346538] hover:underline">Unduh PDF</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6"><x-empty-state title="Arsip tidak ditemukan" description="Tidak ada arsip Match Summary yang sesuai." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($laporanList->hasPages())
            <div class="px-4 py-3 border-t border-[#EAEAEA]">{{ $laporanList->links() }}</div>
        @endif
    </div>
</div>
@endsection
