@extends('layouts.app')

@section('title', 'RPT-03 Laporan Khusus Pertandingan')
@section('page-title', 'RPT-03: Laporan Khusus Pertandingan')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('report.index') }}" class="hover:text-[#166534]">Report</a>
    <span>/</span>
    <span class="text-slate-800">RPT-03</span>
@endsection

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('report.laporan-khusus') }}" class="bg-white p-4 rounded-xl border border-[#E2E8F0] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
        <input type="text" name="jenis" value="{{ request('jenis') }}" placeholder="Jenis kejadian..." class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
        <input type="text" name="nama_wasit" value="{{ request('nama_wasit') }}" placeholder="Nama pelapor / wasit..." class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 rounded-lg bg-[#14532D] text-white text-xs font-semibold cursor-pointer">Filter</button>
            <a href="{{ route('report.laporan-khusus.pdf', request()->query()) }}" class="px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Export PDF</a>
        </div>
    </form>

    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Pertandingan</th>
                        <th class="px-4 py-3">Pelapor</th>
                        <th class="px-4 py-3">Jenis Kejadian</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($laporanList as $lk)
                        <tr>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $lk->tanggal_laporan->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-xs font-semibold text-[#172B21]">{{ $lk->pertandingan->tajuk }}</td>
                            <td class="px-4 py-3 text-xs text-slate-700">{{ $lk->pelapor->name }}</td>
                            <td class="px-4 py-3 text-xs text-slate-800">{{ $lk->jenis_kejadian }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$lk->status_laporan" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-6"><x-empty-state title="Data tidak ditemukan" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($laporanList->hasPages())
            <div class="px-4 py-3 border-t border-[#E2E8F0]">{{ $laporanList->links() }}</div>
        @endif
    </div>
</div>
@endsection
