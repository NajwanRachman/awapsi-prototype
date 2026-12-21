@extends('layouts.app')

@section('title', 'RPT-02 Report Match Summary')
@section('page-title', 'RPT-02: Report Match Summary')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('report.index') }}" class="hover:text-[#172B21]">Report</a>
    <span>/</span>
    <span class="text-[#172B21] font-semibold">RPT-02</span>
@endsection

@section('content')
<div class="space-y-5">
    <x-table-toolbar
        :action="route('report.match-summary')"
        search-placeholder="Cari nama pertandingan, tim, wasit utama, atau nomor surat..."
        :per-page="$perPage ?? 10"
        submit-label="Filter"
    >
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="aw-input min-h-[40px]">
        @if(!auth()->user()->isWasit())
            <select name="wasit_id" class="aw-input min-h-[40px]">
                <option value="">Semua Wasit</option>
                @foreach($wasitList as $w)
                    <option value="{{ $w->id }}" @selected(request('wasit_id') == $w->id)>{{ $w->user->name }}</option>
                @endforeach
            </select>
        @endif

        <x-slot:actions>
            <a href="{{ route('report.match-summary.pdf', request()->query()) }}" class="btn-emerald min-h-[40px] inline-flex items-center">Export PDF</a>
        </x-slot:actions>
    </x-table-toolbar>

    <div class="aw-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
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
                                <div class="font-semibold text-[#172B21]">{{ $l->nama_pertandingan }}</div>
                                <div class="text-xs text-[#64748B]">{{ $l->tanggal_pertandingan_tampil }} &middot; {{ $l->wasit->user->name }}</div>
                            </td>
                            <td class="px-4 py-3 font-bold text-[#172B21]">{{ $l->skor_akhir_a }} - {{ $l->skor_akhir_b }}</td>
                            <td class="px-4 py-3 text-xs text-slate-700">
                                @forelse($l->kartuPertandingan as $k)
                                    <div>{{ $k->jenis_kartu }} ({{ $k->menit }}') {{ $k->nama_pemain }} &mdash; {{ $k->nama_tim_tampil }}</div>
                                @empty
                                    <span class="text-slate-400">Tidak ada kartu</span>
                                @endforelse
                            </td>
                            <td class="px-4 py-3"><x-status-badge :status="$l->status_laporan" /></td>
                        </tr>
                    @empty
                        @php $hasFilterRpt2 = request()->filled('q') || request()->filled('tanggal') || request()->filled('wasit_id'); @endphp
                        <tr><td colspan="4" class="p-6"><x-empty-state :title="$hasFilterRpt2 ? 'Tidak ada data yang sesuai dengan pencarian.' : 'Belum ada data yang tersedia.'" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination-footer :paginator="$laporanList" />
    </div>
</div>
@endsection
