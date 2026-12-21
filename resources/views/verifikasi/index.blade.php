@extends('layouts.app')

@section('title', 'Verifikasi Surat Tugas')
@section('page-title', 'Verifikasi Surat Tugas')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-medium">Verifikasi Surat</span>
@endsection

@section('content')
<div class="space-y-4">
    <x-table-toolbar
        :action="route('verifikasi.index')"
        search-placeholder="Cari nama pertandingan, tempat, pembuat, atau wasit..."
        :per-page="$perPage ?? 10"
    />

    <div class="aw-panel overflow-hidden">
        <div class="px-5 py-3.5 border-b border-[#E2E8F0]">
            <h2 class="text-sm font-bold text-[#172B21]">Pengajuan Menunggu Verifikasi</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="aw-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pertandingan / Kegiatan</th>
                        <th>Tempat</th>
                        <th>Pembuat</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suratMenunggu as $surat)
                        <tr>
                            <td class="whitespace-nowrap text-xs text-[#64748B]">{{ $surat->tanggal_pembuatan->format('d M Y') }}</td>
                            <td class="font-semibold text-[#172B21]">{{ $surat->nama_pertandingan ?? $surat->tujuan_penugasan }}</td>
                            <td class="text-xs text-[#64748B]">{{ $surat->tempat_penugasan }}</td>
                            <td class="text-xs">{{ $surat->pembuat?->name }}</td>
                            <td class="whitespace-nowrap"><x-status-badge :status="$surat->status_surat" /></td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('verifikasi.show', $surat) }}" class="btn-primary py-1 px-2.5 text-xs">Periksa</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state :title="request()->filled('q') ? 'Tidak ada data yang sesuai dengan pencarian.' : 'Belum ada data yang tersedia.'" :description="request()->filled('q') ? 'Ubah kata kunci pencarian.' : 'Seluruh pengajuan surat tugas telah diperiksa.'" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination-footer :paginator="$suratMenunggu" />
    </div>
</div>
@endsection
