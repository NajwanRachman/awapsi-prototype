@extends('layouts.app')

@section('title', 'RPT-03 Laporan Khusus Pertandingan')
@section('page-title', 'RPT-03: Laporan Khusus Pertandingan')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('report.index') }}" class="hover:text-[#172B21]">Report</a>
    <span>/</span>
    <span class="text-slate-800">RPT-03</span>
@endsection

@section('content')
<div class="space-y-5">
    <x-table-toolbar
        :action="route('report.laporan-khusus')"
        search-placeholder="Cari nama pertandingan, jenis insiden, atau pelapor..."
        :per-page="$perPage ?? 10"
        submit-label="Filter"
    >
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="aw-input min-h-[40px]">
        <input type="text" name="jenis" value="{{ request('jenis') }}" placeholder="Jenis kejadian..." class="aw-input min-h-[40px]">
        <input type="text" name="nama_wasit" value="{{ request('nama_wasit') }}" placeholder="Nama pelapor / wasit..." class="aw-input min-h-[40px]">

        <x-slot:actions>
            <a href="{{ route('report.laporan-khusus.pdf', request()->query()) }}" class="btn-emerald min-h-[40px] inline-flex items-center">Export PDF</a>
        </x-slot:actions>
    </x-table-toolbar>

    <div class="bg-white rounded-xl border border-[#E2E8F0]  overflow-hidden">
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
                            <td class="px-4 py-3 text-xs font-semibold text-[#172B21]">{{ $lk->nama_pertandingan }}</td>
                            <td class="px-4 py-3 text-xs text-slate-700">{{ $lk->pelapor->name }}</td>
                            <td class="px-4 py-3 text-xs text-slate-800">{{ $lk->jenis_kejadian }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$lk->status_laporan" /></td>
                        </tr>
                    @empty
                        @php $hasFilterRpt3 = request()->filled('q') || request()->filled('tanggal') || request()->filled('jenis') || request()->filled('nama_wasit'); @endphp
                        <tr><td colspan="5" class="p-6"><x-empty-state :title="$hasFilterRpt3 ? 'Tidak ada data yang sesuai dengan pencarian.' : 'Belum ada data yang tersedia.'" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination-footer :paginator="$laporanList" />
    </div>
</div>
@endsection
