@extends('layouts.app')

@section('title', 'RPT-01 Laporan Penugasan Wasit')
@section('page-title', 'RPT-01: Laporan Penugasan Wasit')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('report.index') }}" class="hover:text-[#172B21]">Report</a>
    <span>/</span>
    <span class="text-slate-800">RPT-01</span>
@endsection

@section('content')
<div class="space-y-5">
    <x-table-toolbar
        :action="route('report.penugasan')"
        search-placeholder="Cari nama pertandingan, nomor surat, wasit, atau lokasi..."
        :per-page="$perPage ?? 10"
        submit-label="Filter"
    >
        <select name="wasit_id" class="aw-input min-h-[40px]">
            <option value="">Semua Wasit</option>
            @foreach($wasitList as $w)
                <option value="{{ $w->id }}" @selected(request('wasit_id') == $w->id)>{{ $w->user->name }}</option>
            @endforeach
        </select>
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="aw-input min-h-[40px]">
        <input type="text" name="tajuk" value="{{ request('tajuk') }}" placeholder="Tajuk pertandingan / tim..." class="aw-input min-h-[40px]">

        <x-slot:actions>
            <a href="{{ route('report.penugasan.pdf', request()->query()) }}" class="btn-emerald min-h-[40px] inline-flex items-center">Export PDF</a>
        </x-slot:actions>
    </x-table-toolbar>

    <div class="bg-white rounded-xl border border-[#E2E8F0]  overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
                        <th class="px-4 py-3">Wasit</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">Detail Pertandingan</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Status Surat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($penugasanList as $p)
                        <tr>
                            <td class="px-4 py-3 text-xs font-semibold text-[#172B21]">{{ $p->wasit->user->name }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $p->tanggal_kegiatan }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $p->lokasi_kegiatan }}</td>
                            <td class="px-4 py-3 text-xs font-medium text-[#172B21]">{{ $p->nama_kegiatan }}</td>
                            <td class="px-4 py-3 text-xs text-slate-700">{{ $p->peran_wasit }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$p->suratTugas->status_surat" /></td>
                        </tr>
                    @empty
                        @php $hasFilterRpt1 = request()->filled('q') || request()->filled('wasit_id') || request()->filled('tanggal') || request()->filled('tajuk'); @endphp
                        <tr><td colspan="6" class="p-6"><x-empty-state :title="$hasFilterRpt1 ? 'Tidak ada data yang sesuai dengan pencarian.' : 'Belum ada data yang tersedia.'" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination-footer :paginator="$penugasanList" />
    </div>
</div>
@endsection
