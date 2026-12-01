@extends('layouts.app')

@section('title', 'Riwayat Penugasan')
@section('page-title', 'Riwayat Penugasan Wasit')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-medium">Riwayat Penugasan</span>
@endsection

@section('content')
<div class="space-y-4">
    @if(!auth()->user()->isWasit())
        <form method="GET" action="{{ route('riwayat-penugasan.index') }}" class="aw-panel p-3.5 flex flex-wrap gap-2.5 items-center">
            <select name="wasit_id" class="aw-input w-auto">
                <option value="">Semua Wasit</option>
                @foreach($wasitList as $w)
                    <option value="{{ $w->id }}" @selected(request('wasit_id') == $w->id)>{{ $w->user->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary">Filter</button>
            <a href="{{ route('riwayat-penugasan.index') }}" class="btn-secondary">Reset</a>
        </form>
    @endif

    <div class="aw-panel overflow-hidden">
        <div class="px-5 py-3 border-b border-[#E2E8F0] bg-[#F8FAF8] text-xs text-[#64748B]">
            Penugasan dihitung <strong class="text-[#172B21]">Terlaksana</strong> apabila Match Summary berstatus <strong class="text-[#172B21]">Terdokumentasi</strong>.
        </div>
        <div class="overflow-x-auto">
            <table class="aw-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Wasit</th>
                        <th>Peran</th>
                        <th>Pertandingan / Kegiatan</th>
                        <th>Status Surat</th>
                        <th>Pelaksanaan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatList as $r)
                        <tr>
                            <td class="whitespace-nowrap text-xs text-[#64748B]">{{ $r->tanggal_kegiatan }}</td>
                            <td class="font-semibold text-[#172B21]">{{ $r->wasit->user->name }}</td>
                            <td>{{ $r->peran_wasit }}</td>
                            <td>{{ $r->nama_kegiatan }}</td>
                            <td class="whitespace-nowrap"><x-status-badge :status="$r->suratTugas->status_surat" /></td>
                            <td class="whitespace-nowrap text-xs">
                                @if($r->laporanWasit?->status_laporan === 'Terdokumentasi')
                                    <span class="px-2 py-0.5 rounded bg-emerald-50 text-[#166534] border border-emerald-200 font-semibold">Terlaksana</span>
                                @else
                                    <span class="text-[#64748B]">{{ $r->laporanWasit?->status_laporan ?? 'Belum Terlaksana' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state title="Belum ada riwayat penugasan" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($riwayatList->hasPages())
            <div class="px-4 py-3 border-t border-[#E2E8F0]">{{ $riwayatList->links() }}</div>
        @endif
    </div>
</div>
@endsection
