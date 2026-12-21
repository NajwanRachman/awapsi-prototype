@extends('layouts.app')

@section('title', auth()->user()->isWasit() ? 'Surat Tugas Saya' : 'Surat Penugasan')
@section('page-title', auth()->user()->isWasit() ? 'Surat Tugas Saya' : 'Surat Penugasan')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-medium">{{ auth()->user()->isWasit() ? 'Surat Tugas Saya' : 'Surat Penugasan' }}</span>
@endsection

@section('content')
<div class="space-y-6">
    @can('manager-only')
        {{-- Baris Header & Ringkasan Status Dokumen --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="px-2.5 py-1 rounded border border-[#E2E8F0] bg-white text-[#172B21]">
                    Perlu Revisi: <strong class="text-rose-700 tabular-nums">{{ $pipelineCounts['Perlu Revisi'] }}</strong>
                </span>
                <span class="px-2.5 py-1 rounded border border-[#E2E8F0] bg-white text-[#172B21]">
                    Siap Terbit: <strong class="text-[#166534] tabular-nums">{{ $pipelineCounts['Disetujui'] }}</strong>
                </span>
                <span class="px-2.5 py-1 rounded border border-[#E2E8F0] bg-white text-[#172B21]">
                    Draft: <strong class="tabular-nums">{{ $pipelineCounts['Draft'] }}</strong>
                </span>
                <span class="px-2.5 py-1 rounded border border-[#E2E8F0] bg-white text-[#172B21]">
                    Diajukan: <strong class="text-[#D4A017] tabular-nums">{{ $pipelineCounts['Diajukan'] }}</strong>
                </span>
            </div>
            <div class="flex flex-wrap gap-2 shrink-0">
                <a href="{{ route('arsip.surat') }}" class="btn-secondary">Arsip Surat</a>
                <a href="{{ route('surat-tugas.create') }}" class="btn-primary">+ Buat Surat Tugas</a>
            </div>
        </div>

        <x-table-toolbar
            :action="route('surat-tugas.index')"
            search-placeholder="Cari nama pertandingan, nomor surat, lokasi, atau wasit..."
            :per-page="$perPage ?? 10"
        >
            <select name="status" class="aw-input min-h-[40px]">
                <option value="">Semua Status</option>
                @foreach(['Draft', 'Diajukan', 'Perlu Revisi', 'Disetujui'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </x-table-toolbar>

        {{-- Register Dokumen Dalam Proses --}}
        <div class="aw-panel overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#E2E8F0]">
                <h2 class="text-sm font-bold text-[#172B21]">Surat Penugasan Dalam Proses</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="aw-table">
                    <thead>
                        <tr>
                            <th>Pertandingan / Kegiatan</th>
                            <th>Rentang Tanggal</th>
                            <th>Stadion / Tempat</th>
                            <th class="text-center">Wasit</th>
                            <th>Status</th>
                            <th class="text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suratAktif as $surat)
                            <tr>
                                <td>
                                    <div class="font-semibold text-[#172B21]">{{ $surat->nama_pertandingan ?? 'Draft #' . $surat->id }}</div>
                                    @if($surat->status_surat === 'Perlu Revisi' && $surat->verifikasi->isNotEmpty())
                                        <div class="text-xs text-rose-700 mt-1">Catatan Ketua: {{ $surat->verifikasi->first()->catatan }}</div>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap text-xs text-[#64748B]">
                                    {{ $surat->tanggal_mulai?->format('d M Y') ?? '-' }} - {{ $surat->tanggal_selesai?->format('d M Y') ?? '-' }}
                                </td>
                                <td class="text-xs text-[#64748B]">{{ $surat->tempat_penugasan }}</td>
                                <td class="text-center tabular-nums text-xs">{{ $surat->penugasan_count }}</td>
                                <td class="whitespace-nowrap"><x-status-badge :status="$surat->status_surat" /></td>
                                <td class="text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('surat-tugas.show', $surat) }}" class="btn-tertiary">Detail</a>
                                    @if($surat->bisaDiubah())
                                        <a href="{{ route('surat-tugas.edit', $surat) }}" class="btn-tertiary text-[#64748B]">Ubah</a>
                                    @endif
                                    @if($surat->bisaDiajukan())
                                        <form method="POST" action="{{ route('surat-tugas.ajukan', $surat) }}" class="inline" onsubmit="return confirm('Ajukan surat ini ke Ketua AWAPSI?')">
                                            @csrf
                                            <button type="submit" class="btn-primary py-1 px-2.5 text-xs">Ajukan</button>
                                        </form>
                                    @endif
                                    @if($surat->bisaDiterbitkan())
                                        <form method="POST" action="{{ route('surat-tugas.terbitkan', $surat) }}" class="inline" onsubmit="return confirm('Terbitkan surat tugas resmi?')">
                                            @csrf
                                            <button type="submit" class="btn-emerald py-1 px-2.5 text-xs">Terbitkan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            @php $hasFilterSurat = request()->filled('q') || request()->filled('status'); @endphp
                            <tr><td colspan="6"><x-empty-state :title="$hasFilterSurat ? 'Tidak ada data yang sesuai dengan pencarian.' : 'Belum ada data yang tersedia.'" :description="$hasFilterSurat ? 'Ubah kata kunci atau filter status untuk melihat surat lainnya.' : 'Semua surat tugas sudah diterbitkan atau belum ada pengajuan baru.'" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-pagination-footer :paginator="$suratAktif" />
        </div>
    @endcan

    @can('wasit-only')
        <x-table-toolbar
            :action="route('surat-tugas.saya')"
            search-placeholder="Cari nama pertandingan, nomor surat, atau lokasi..."
            :per-page="$perPage ?? 10"
        />

        <div class="aw-panel overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#E2E8F0]">
                <h2 class="text-sm font-bold text-[#172B21]">Daftar Surat Tugas Resmi</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="aw-table">
                    <thead>
                        <tr>
                            <th>Nomor Surat</th>
                            <th>Nama Pertandingan &amp; Lokasi</th>
                            <th>Peran Anda</th>
                            <th>Tanggal Terbit</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suratList as $surat)
                            <tr>
                                <td class="font-mono font-normal text-[#172B21] whitespace-nowrap">{{ $surat->nomor_surat }}</td>
                                <td>
                                    <div class="font-semibold text-[#172B21]">{{ $surat->nama_pertandingan ?? '-' }}</div>
                                    <div class="text-xs text-[#64748B]">{{ $surat->tempat_penugasan }}</div>
                                </td>
                                <td class="text-xs">
                                    @foreach($surat->penugasan as $p)
                                        <div><span class="font-semibold text-[#172B21]">{{ $p->peran_wasit }}</span> ({{ $p->tanggal_kegiatan }})</div>
                                    @endforeach
                                </td>
                                <td class="whitespace-nowrap text-xs text-[#64748B]">{{ $surat->tanggal_terbit?->format('d M Y') ?? '-' }}</td>
                                <td class="text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('surat-tugas.show', $surat) }}" class="btn-tertiary">Detail</a>
                                    <a href="{{ route('surat-tugas.pdf', $surat) }}" class="btn-primary py-1 px-2.5 text-xs">Unduh PDF</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"><x-empty-state :title="request()->filled('q') ? 'Tidak ada data yang sesuai dengan pencarian.' : 'Belum ada data yang tersedia.'" :description="request()->filled('q') ? 'Ubah kata kunci pencarian untuk melihat surat tugas Anda.' : 'Anda belum memiliki surat tugas resmi berstatus Terbit.'" /></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-pagination-footer :paginator="$suratList" />
        </div>
    @endcan
</div>
@endsection
