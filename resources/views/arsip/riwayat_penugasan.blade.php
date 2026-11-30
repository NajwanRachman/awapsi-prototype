@extends('layouts.app')

@section('title', 'Riwayat Penugasan')
@section('page-title', 'Riwayat Penugasan Wasit')

@section('breadcrumb')
    <span>/</span>
    <span class="text-slate-800">Riwayat Penugasan</span>
@endsection

@section('content')
<div class="space-y-5">
    @if(!auth()->user()->isWasit())
        <form method="GET" action="{{ route('riwayat-penugasan.index') }}" class="bg-white p-4 rounded-xl border border-[#EAEAEA] flex flex-wrap gap-3 items-center">
            <select name="wasit_id" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
                <option value="">Semua Wasit</option>
                @foreach($wasitList as $w)
                    <option value="{{ $w->id }}" @selected(request('wasit_id') == $w->id)>{{ $w->user->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#111111] text-white text-xs font-semibold cursor-pointer">Filter</button>
            <a href="{{ route('riwayat-penugasan.index') }}" class="px-3 py-2 rounded-lg border border-[#EAEAEA] text-xs font-semibold text-slate-600">Reset</a>
        </form>
    @endif

    <div class="bg-white rounded-xl border border-[#EAEAEA]  overflow-hidden">
        <div class="px-5 py-3.5 border-b border-[#EAEAEA] text-xs text-[#787774]">
            Catatan: Penugasan dihitung <strong>Terlaksana</strong> apabila Match Summary berstatus <strong>Terdokumentasi</strong> (BR-09).
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#FBFBFA] border-b border-[#EAEAEA] text-xs font-semibold text-slate-600">
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Wasit</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Pertandingan</th>
                        <th class="px-4 py-3">Status Surat</th>
                        <th class="px-4 py-3">Pelaksanaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($riwayatList as $r)
                        <tr class="hover:bg-[#FBFBFA]">
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $r->tanggal_kegiatan }}</td>
                            <td class="px-4 py-3 text-xs font-semibold text-[#111111]">{{ $r->wasit->user->name }}</td>
                            <td class="px-4 py-3 text-xs text-slate-700">{{ $r->peran_wasit }}</td>
                            <td class="px-4 py-3 text-xs text-slate-800">{{ $r->nama_kegiatan }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$r->suratTugas->status_surat" /></td>
                            <td class="px-4 py-3 text-xs">
                                @if($r->laporanWasit?->status_laporan === 'Terdokumentasi')
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">Terlaksana</span>
                                @else
                                    <span class="text-slate-400">{{ $r->laporanWasit?->status_laporan ?? 'Belum Terlaksana' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6"><x-empty-state title="Belum ada riwayat penugasan" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($riwayatList->hasPages())
            <div class="px-4 py-3 border-t border-[#EAEAEA]">{{ $riwayatList->links() }}</div>
        @endif
    </div>
</div>
@endsection
