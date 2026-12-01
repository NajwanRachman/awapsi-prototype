@extends('layouts.app')

@section('title', 'Report & Ekspor PDF')
@section('page-title', 'Report & Ekspor PDF')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-medium">Report</span>
@endsection

@section('content')
<div class="aw-panel overflow-hidden">
    <div class="px-5 py-3.5 border-b border-[#E2E8F0]">
        <h2 class="text-sm font-bold text-[#172B21]">Daftar Report Tersedia</h2>
    </div>
    <div class="divide-y divide-[#F1F5F9]">
        @if(in_array(auth()->user()->role, ['manager', 'ketua'], true))
            <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-[#F8FAF8]">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-xs font-bold text-[#166534]">RPT-01</span>
                        <h3 class="text-sm font-bold text-[#172B21]">Laporan Penugasan Wasit</h3>
                    </div>
                    <p class="text-xs text-[#64748B] mt-1">Rekapitulasi nama wasit, tanggal penugasan, lokasi, dan detail kegiatan.</p>
                </div>
                <a href="{{ route('report.penugasan') }}" class="btn-primary shrink-0">Buka Report</a>
            </div>
        @endif

        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-[#F8FAF8]">
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-mono text-xs font-bold text-[#166534]">RPT-02</span>
                    <h3 class="text-sm font-bold text-[#172B21]">Report Match Summary</h3>
                </div>
                <p class="text-xs text-[#64748B] mt-1">Rekapitulasi hasil pertandingan, skor akhir, dan catatan kartu kuning/merah.</p>
            </div>
            <a href="{{ route('report.match-summary') }}" class="btn-primary shrink-0">Buka Report</a>
        </div>

        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-[#F8FAF8]">
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-mono text-xs font-bold text-[#166534]">RPT-03</span>
                    <h3 class="text-sm font-bold text-[#172B21]">Laporan Khusus Pertandingan</h3>
                </div>
                <p class="text-xs text-[#64748B] mt-1">Rekapitulasi kejadian khusus, kronologi, tindakan, dan status laporan.</p>
            </div>
            <a href="{{ route('report.laporan-khusus') }}" class="btn-primary shrink-0">Buka Report</a>
        </div>
    </div>
</div>
@endsection
