@extends('layouts.app')

@section('title', 'Report & Ekspor')
@section('page-title', 'Pusat Report & Ekspor PDF')

@section('breadcrumb')
    <span>/</span>
    <span class="text-slate-800">Report</span>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-5">
    @if(in_array(auth()->user()->role, ['manager', 'ketua'], true))
        <div class="bg-white rounded-xl border border-[#E2E8F0] p-6 shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#166534]">RPT-01</span>
                <h2 class="text-base font-bold text-[#172B21] mt-1">Laporan Penugasan Wasit</h2>
                <p class="text-xs text-[#64748B] mt-2">Rekapitulasi nama wasit, tanggal penugasan, lokasi, dan detail pertandingan.</p>
            </div>
            <a href="{{ route('report.penugasan') }}" class="mt-5 inline-flex justify-center px-4 py-2 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-xs font-semibold">Buka Report RPT-01</a>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-[#E2E8F0] p-6 shadow-xs flex flex-col justify-between">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">RPT-02</span>
            <h2 class="text-base font-bold text-[#172B21] mt-1">Report Match Summary</h2>
            <p class="text-xs text-[#64748B] mt-2">Rekapitulasi detail pertandingan, skor, pencetak gol, dan kartu peringatan.</p>
        </div>
        <a href="{{ route('report.match-summary') }}" class="mt-5 inline-flex justify-center px-4 py-2 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-xs font-semibold">Buka Report RPT-02</a>
    </div>

    <div class="bg-white rounded-xl border border-[#E2E8F0] p-6 shadow-xs flex flex-col justify-between">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600">RPT-03</span>
            <h2 class="text-base font-bold text-[#172B21] mt-1">Laporan Khusus Pertandingan</h2>
            <p class="text-xs text-[#64748B] mt-2">Rekapitulasi kejadian khusus, kronologi, tindakan, dan status laporan.</p>
        </div>
        <a href="{{ route('report.laporan-khusus') }}" class="mt-5 inline-flex justify-center px-4 py-2 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-xs font-semibold">Buka Report RPT-03</a>
    </div>
</div>
@endsection
