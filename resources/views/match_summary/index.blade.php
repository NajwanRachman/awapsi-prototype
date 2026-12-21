@extends('layouts.app')

@section('title', auth()->user()->isWasit() ? 'Match Summary Saya' : 'Match Summary')
@section('page-title', auth()->user()->isWasit() ? 'Match Summary Saya' : 'Match Summary')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-medium">Match Summary</span>
@endsection

@section('content')
<div class="space-y-4">
    @can('ketua-or-manager')
        <x-table-toolbar
            :action="route('match-summary.index')"
            search-placeholder="Cari nama pertandingan, tim, wasit utama, atau lokasi..."
            :per-page="$perPage ?? 10"
        >
            <select name="status" class="aw-input min-h-[40px]">
                <option value="">Semua Status</option>
                @foreach(['Draft', 'Terkirim', 'Perlu Revisi', 'Terdokumentasi'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </x-table-toolbar>

        <div class="aw-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="aw-table">
                    <thead>
                        <tr>
                            <th>Pertandingan</th>
                            <th>Skor Akhir</th>
                            <th>Wasit Utama</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporanList as $l)
                            <tr>
                                <td>
                                    <div class="font-semibold text-[#172B21]">{{ $l->nama_pertandingan }}</div>
                                    <div class="text-xs text-[#64748B]">{{ $l->tanggal_pertandingan_tampil }} &middot; {{ $l->lokasi_pertandingan_tampil }}</div>
                                </td>
                                <td class="font-bold font-mono text-[#172B21] whitespace-nowrap">{{ $l->skor_akhir_a }} - {{ $l->skor_akhir_b }}</td>
                                <td class="text-xs">{{ $l->wasit->user->name }}</td>
                                <td class="whitespace-nowrap"><x-status-badge :status="$l->status_laporan" /></td>
                                <td class="text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('match-summary.show', $l) }}" class="btn-tertiary">Detail</a>
                                    @if($l->status_laporan === 'Terdokumentasi')
                                        <a href="{{ route('match-summary.pdf', $l) }}" class="btn-tertiary text-[#64748B]">PDF</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            @php $hasFilterMs = request()->filled('q') || request()->filled('status'); @endphp
                            <tr><td colspan="5"><x-empty-state :title="$hasFilterMs ? 'Tidak ada data yang sesuai dengan pencarian.' : 'Belum ada data yang tersedia.'" :description="$hasFilterMs ? 'Ubah kata kunci atau filter status.' : 'Belum ada laporan hasil pertandingan yang masuk.'" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-pagination-footer :paginator="$laporanList" />
        </div>
    @endcan

    @can('wasit-only')
        <x-table-toolbar
            :action="route('match-summary.index')"
            search-placeholder="Cari nama pertandingan, tim, nomor surat, atau lokasi..."
            :per-page="$perPage ?? 10"
        >
            <select name="status" class="aw-input min-h-[40px]">
                <option value="">Semua Status</option>
                @foreach(['Belum dibuat', 'Draft', 'Terkirim', 'Perlu Revisi', 'Terdokumentasi'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </x-table-toolbar>

        <div class="aw-panel overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#E2E8F0]">
                <h2 class="text-sm font-bold text-[#172B21]">Penugasan Wasit Utama</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="aw-table">
                    <thead>
                        <tr>
                            <th>Pertandingan</th>
                            <th>Jadwal &amp; Stadion</th>
                            <th>Nomor Surat</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penugasanList as $p)
                            <tr>
                                <td class="font-semibold text-[#172B21]">{{ $p->nama_kegiatan }}</td>
                                <td class="text-xs text-[#64748B]">{{ $p->tanggal_kegiatan }} &middot; {{ $p->lokasi_kegiatan }}</td>
                                <td class="font-mono text-xs text-[#172B21]">{{ $p->suratTugas->nomor_surat }}</td>
                                <td class="whitespace-nowrap">
                                    @if($p->laporanWasit)
                                        <x-status-badge :status="$p->laporanWasit->status_laporan" />
                                    @else
                                        <span class="text-xs text-[#64748B]">Belum dibuat</span>
                                    @endif
                                </td>
                                <td class="text-right space-x-2 whitespace-nowrap">
                                    @if($p->laporanWasit)
                                        <a href="{{ route('match-summary.show', $p->laporanWasit) }}" class="btn-tertiary">Detail</a>
                                        @if($p->laporanWasit->bisaDiubahWasit())
                                            <a href="{{ route('match-summary.edit', $p->laporanWasit) }}" class="btn-secondary py-1 px-2.5 text-xs">Ubah</a>
                                        @endif
                                    @else
                                        <a href="{{ route('match-summary.create', ['penugasan_id' => $p->id]) }}" class="btn-primary py-1 px-2.5 text-xs">Buat Summary</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            @php $hasFilterPenugasan = request()->filled('q') || request()->filled('status'); @endphp
                            <tr><td colspan="5"><x-empty-state :title="$hasFilterPenugasan ? 'Tidak ada data yang sesuai dengan pencarian.' : 'Belum ada data yang tersedia.'" :description="$hasFilterPenugasan ? 'Ubah kata kunci atau filter status.' : 'Anda belum memiliki penugasan sebagai Wasit Utama.'" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-pagination-footer :paginator="$penugasanList" />
        </div>
    @endcan
</div>
@endsection
