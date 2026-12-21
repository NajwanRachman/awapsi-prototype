@extends('layouts.app')

@section('title', 'Arsip Match Summary')
@section('page-title', 'Arsip Match Summary')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-medium">Arsip Match Summary</span>
@endsection

@section('content')
<div class="space-y-4">
    <x-table-toolbar
        :action="route('arsip.match-summary')"
        search-placeholder="Cari nama pertandingan, tim, wasit utama, atau nomor surat..."
        :per-page="$perPage ?? 10"
    >
        <input type="text" name="nomor" value="{{ request('nomor') }}" placeholder="Nomor surat tugas..." class="aw-input min-h-[40px]">
        <select name="status" class="aw-input min-h-[40px]">
            <option value="">Semua Status</option>
            @foreach(['Draft', 'Terkirim', 'Perlu Revisi', 'Terdokumentasi'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
            @endforeach
        </select>
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="aw-input min-h-[40px]">
        <select name="wasit_id" class="aw-input min-h-[40px]">
            <option value="">Semua Wasit</option>
            @foreach($wasitList as $w)
                <option value="{{ $w->id }}" @selected(request('wasit_id') == $w->id)>{{ $w->user->name }}</option>
            @endforeach
        </select>
    </x-table-toolbar>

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
                                <div class="font-semibold text-[#172B21]">{{ $l->nama_pertandingan }}</div>
                                <div class="text-xs text-[#64748B]">{{ $l->tanggal_pertandingan_tampil }}</div>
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
                        @php $hasFilterArsipMs = request()->filled('q') || request()->filled('nomor') || request()->filled('status') || request()->filled('tanggal') || request()->filled('wasit_id'); @endphp
                        <tr><td colspan="6"><x-empty-state :title="$hasFilterArsipMs ? 'Tidak ada data yang sesuai dengan pencarian.' : 'Belum ada data yang tersedia.'" :description="$hasFilterArsipMs ? 'Tidak ada arsip Match Summary yang sesuai dengan filter.' : 'Belum ada arsip Match Summary yang tersimpan.'" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination-footer :paginator="$laporanList" />
    </div>
</div>
@endsection
