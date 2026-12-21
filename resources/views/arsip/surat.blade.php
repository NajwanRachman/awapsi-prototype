@extends('layouts.app')

@section('title', 'Arsip Surat Tugas')
@section('page-title', 'Arsip Surat Penugasan')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-medium">Arsip Surat Tugas</span>
@endsection

@section('content')
<div class="space-y-4">
    <x-table-toolbar
        :action="route('arsip.surat')"
        search-placeholder="Cari nama pertandingan, nomor surat, lokasi, atau wasit..."
        :per-page="$perPage ?? 10"
    >
        <input type="text" name="nomor" value="{{ request('nomor') }}" placeholder="Nomor surat..." class="aw-input min-h-[40px]">
        <select name="status" class="aw-input min-h-[40px]">
            <option value="">Semua Status</option>
            @foreach(['Draft', 'Diajukan', 'Perlu Revisi', 'Disetujui', 'Terbit'] as $st)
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
                        <th>Nomor Surat</th>
                        <th>Nama Pertandingan</th>
                        <th>Tanggal Pertandingan</th>
                        <th>Nama Stadion</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suratList as $surat)
                        @php
                            $tglPertandingan = '-';
                            if ($surat->tanggal_mulai && $surat->tanggal_selesai) {
                                $tglPertandingan = $surat->tanggal_mulai->isSameDay($surat->tanggal_selesai)
                                    ? $surat->tanggal_mulai->format('d M Y')
                                    : $surat->tanggal_mulai->format('d M Y') . ' - ' . $surat->tanggal_selesai->format('d M Y');
                            } elseif ($surat->tanggal_pembuatan) {
                                $tglPertandingan = $surat->tanggal_pembuatan->format('d M Y');
                            }
                        @endphp
                        <tr>
                            <td class="font-mono font-normal text-[#172B21] whitespace-nowrap">{{ $surat->nomor_surat ?? 'Belum Bernomor' }}</td>
                            <td class="font-semibold text-[#172B21]">{{ $surat->nama_pertandingan ?? '-' }}</td>
                            <td class="text-xs text-[#64748B] whitespace-nowrap">{{ $tglPertandingan }}</td>
                            <td class="text-xs text-[#64748B]">{{ $surat->tempat_penugasan ?? '-' }}</td>
                            <td class="whitespace-nowrap"><x-status-badge :status="$surat->status_surat" /></td>
                            <td class="text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('surat-tugas.show', $surat) }}" class="btn-tertiary">Detail</a>
                                @if($surat->status_surat === 'Terbit')
                                    <a href="{{ route('surat-tugas.pdf', $surat) }}" class="btn-tertiary text-[#64748B]">Unduh PDF</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        @php $hasFilterArsipSurat = request()->filled('q') || request()->filled('nomor') || request()->filled('status') || request()->filled('tanggal') || request()->filled('wasit_id'); @endphp
                        <tr><td colspan="6"><x-empty-state :title="$hasFilterArsipSurat ? 'Tidak ada data yang sesuai dengan pencarian.' : 'Belum ada data yang tersedia.'" :description="$hasFilterArsipSurat ? 'Tidak ada arsip surat tugas yang sesuai dengan filter.' : 'Belum ada arsip surat tugas yang tersimpan.'" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination-footer :paginator="$suratList" />
    </div>
</div>
@endsection
