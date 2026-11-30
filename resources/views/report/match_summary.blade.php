@extends('layouts.app')

@section('title', 'RPT-02 Report Match Summary')
@section('page-title', 'RPT-02: Report Match Summary')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('report.index') }}" class="hover:text-[#111111]">Report</a>
    <span>/</span>
    <span class="text-[#111111] font-semibold">RPT-02</span>
@endsection

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('report.match-summary') }}" class="aw-card p-4 flex flex-wrap gap-3 items-center">
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
        @if(!auth()->user()->isWasit())
            <select name="wasit_id" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <option value="">Semua Wasit</option>
                @foreach($wasitList as $w)
                    <option value="{{ $w->id }}" @selected(request('wasit_id') == $w->id)>{{ $w->user->name }}</option>
                @endforeach
            </select>
        @endif
        <button type="submit" class="px-4 py-2 rounded-lg bg-[#111111] text-white text-xs font-semibold cursor-pointer">Filter</button>
        <a href="{{ route('report.match-summary.pdf', request()->query()) }}" class="px-4 py-2 rounded-lg bg-[#111111] hover:bg-[#333333] text-white text-xs font-semibold">Export PDF</a>
    </form>

    <div class="aw-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#FBFBFA] border-b border-[#EAEAEA] text-xs font-semibold text-slate-600">
                        <th class="px-4 py-3">Pertandingan</th>
                        <th class="px-4 py-3">Skor</th>
                        <th class="px-4 py-3">Kartu Kuning &amp; Merah</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($laporanList as $l)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-[#111111]">{{ $l->pertandingan->tajuk }}</div>
                                <div class="text-xs text-[#787774]">{{ $l->pertandingan->tanggal_pertandingan->format('d M Y') }} &middot; {{ $l->wasit->user->name }}</div>
                            </td>
                            <td class="px-4 py-3 font-bold text-[#111111]">{{ $l->skor_akhir_a }} - {{ $l->skor_akhir_b }}</td>
                            <td class="px-4 py-3 text-xs text-slate-700">
                                @forelse($l->kartuPertandingan as $k)
                                    <div>{{ $k->jenis_kartu }} ({{ $k->menit }}') {{ $k->nama_pemain }} &mdash; {{ $k->tim->singkatan ?? $k->tim->nama_tim }}</div>
                                @empty
                                    <span class="text-slate-400">Tidak ada kartu</span>
                                @endforelse
                            </td>
                            <td class="px-4 py-3"><x-status-badge :status="$l->status_laporan" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-6"><x-empty-state title="Data tidak ditemukan" /></td></tr>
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
