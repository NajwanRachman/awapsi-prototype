@extends('layouts.app')

@section('title', 'Arsip Match Summary')
@section('page-title', 'Arsip Match Summary')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-medium">Arsip Match Summary</span>
@endsection

@section('content')
<div class="space-y-4">
    <form method="GET" action="{{ route('arsip.match-summary') }}" class="aw-panel p-3.5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
        <input type="text" name="nomor" value="{{ request('nomor') }}" placeholder="Nomor surat tugas..." class="aw-input">
        <select name="status" class="aw-input">
            <option value="">Semua Status</option>
            @foreach(['Draft', 'Terkirim', 'Perlu Revisi', 'Terdokumentasi'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
            @endforeach
        </select>
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="aw-input">
        <select name="wasit_id" class="aw-input">
            <option value="">Semua Wasit</option>
            @foreach($wasitList as $w)
                <option value="{{ $w->id }}" @selected(request('wasit_id') == $w->id)>{{ $w->user->name }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary flex-1">Filter</button>
            <a href="{{ route('arsip.match-summary') }}" class="btn-secondary">Reset</a>
        </div>
    </form>

    <div class="aw-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="aw-table">
                <thead>
                    <tr>
                        <th>Pertandingan</th>
                        <th>No. Surat</th>
                        <th>Wasit</th>
                        <th>Skor</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporanList as $l)
                        <tr>
                            <td>
                                <div class="font-semibold text-[#172B21]">{{ $l->pertandingan->tajuk }}</div>
                                <div class="text-xs text-[#64748B]">{{ $l->pertandingan->tanggal_pertandingan->format('d M Y') }}</div>
                            </td>
                            <td class="font-mono text-xs text-[#172B21] whitespace-nowrap">{{ $l->penugasan->suratTugas->nomor_surat ?? '-' }}</td>
                            <td class="text-xs">{{ $l->wasit->user->name }}</td>
                            <td class="font-mono font-bold text-[#172B21] whitespace-nowrap">{{ $l->skor_akhir_a }} - {{ $l->skor_akhir_b }}</td>
                            <td class="whitespace-nowrap"><x-status-badge :status="$l->status_laporan" /></td>
                            <td class="text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('match-summary.show', $l) }}" class="btn-tertiary">Detail</a>
                                @if($l->penugasan->suratTugas->status_surat === 'Terbit')
                                    <a href="{{ route('match-summary.pdf', $l) }}" class="btn-tertiary text-[#64748B]">PDF</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state title="Arsip tidak ditemukan" description="Tidak ada arsip Match Summary yang sesuai." /></td></tr>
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
