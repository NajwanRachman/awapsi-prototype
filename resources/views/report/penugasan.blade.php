@extends('layouts.app')

@section('title', 'RPT-01 Laporan Penugasan Wasit')
@section('page-title', 'RPT-01: Laporan Penugasan Wasit')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('report.index') }}" class="hover:text-[#166534]">Report</a>
    <span>/</span>
    <span class="text-slate-800">RPT-01</span>
@endsection

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('report.penugasan') }}" class="bg-white p-4 rounded-xl border border-[#E2E8F0] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <select name="wasit_id" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
            <option value="">Semua Wasit</option>
            @foreach($wasitList as $w)
                <option value="{{ $w->id }}" @selected(request('wasit_id') == $w->id)>{{ $w->user->name }}</option>
            @endforeach
        </select>
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
        <input type="text" name="tajuk" value="{{ request('tajuk') }}" placeholder="Tajuk pertandingan / tim..." class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 rounded-lg bg-[#14532D] text-white text-xs font-semibold cursor-pointer">Filter</button>
            <a href="{{ route('report.penugasan.pdf', request()->query()) }}" class="px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Export PDF</a>
        </div>
    </form>

    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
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
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $p->pertandingan->tanggal_pertandingan->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $p->pertandingan->stadion->nama_stadion }}</td>
                            <td class="px-4 py-3 text-xs font-medium text-[#172B21]">{{ $p->pertandingan->tajuk }}</td>
                            <td class="px-4 py-3 text-xs text-slate-700">{{ $p->peran_wasit }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$p->suratTugas->status_surat" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6"><x-empty-state title="Data tidak ditemukan" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($penugasanList->hasPages())
            <div class="px-4 py-3 border-t border-[#E2E8F0]">{{ $penugasanList->links() }}</div>
        @endif
    </div>
</div>
@endsection
