@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Ringkasan Administrasi')

@section('content')
<div class="space-y-6">
    {{-- Strip Ringkasan Operasional (1 Panel Terpadu, Tanpa Kartu Mengambang Berulang) --}}
    @can('ketua-only')
        <div class="aw-panel overflow-hidden">
            <div class="px-5 py-3 border-b border-[#E2E8F0] bg-[#F8FAF8] flex flex-wrap items-center justify-between gap-3">
                <div class="text-xs font-semibold text-[#172B21]">
                    Ketua AWAPSI: {{ auth()->user()->name }}
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('wasit.index') }}" class="btn-secondary py-1 px-2.5 text-xs">Data Wasit</a>
                    <a href="{{ route('verifikasi.index') }}" class="btn-primary py-1 px-2.5 text-xs">Verifikasi Surat ({{ $stats['menunggu_verifikasi'] }})</a>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-px bg-[#E2E8F0]">
                <div class="bg-white p-3.5 sm:p-4">
                    <div class="text-xs text-[#64748B]">Total Wasit</div>
                    <div class="text-xl font-bold text-[#172B21] tabular-nums mt-1">{{ $stats['total_wasit'] }}</div>
                </div>
                <div class="bg-white p-3.5 sm:p-4">
                    <div class="text-xs text-[#64748B]">Wasit Tersedia</div>
                    <div class="text-xl font-bold text-[#166534] tabular-nums mt-1">{{ $stats['wasit_tersedia'] }}</div>
                </div>
                <div class="bg-white p-3.5 sm:p-4">
                    <div class="text-xs text-[#64748B]">Menunggu Verifikasi</div>
                    <div class="text-xl font-bold text-[#D4A017] tabular-nums mt-1">{{ $stats['menunggu_verifikasi'] }}</div>
                </div>
                <div class="bg-white p-3.5 sm:p-4">
                    <div class="text-xs text-[#64748B]">Surat Terbit</div>
                    <div class="text-xl font-bold text-[#172B21] tabular-nums mt-1">{{ $stats['surat_terbit'] }}</div>
                </div>
                <div class="bg-white p-3.5 sm:p-4 col-span-2 sm:col-span-1">
                    <div class="text-xs text-[#64748B]">Laporan Khusus</div>
                    <div class="text-xl font-bold text-rose-700 tabular-nums mt-1">{{ $stats['laporan_khusus'] }}</div>
                </div>
            </div>
        </div>

        {{-- Fokus Utama Ketua: Antrean Verifikasi & Distribusi Wasit --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 aw-panel overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#172B21]">Antrean Verifikasi Surat</h2>
                    <a href="{{ route('verifikasi.index') }}" class="btn-tertiary">Semua Pengajuan</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="aw-table">
                        <thead>
                            <tr>
                                <th>Pertandingan / Kegiatan</th>
                                <th>Tanggal</th>
                                <th class="text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengajuanMenunggu as $surat)
                                <tr>
                                    <td>
                                        <div class="font-semibold text-[#172B21]">{{ $surat->nama_pertandingan ?? $surat->tujuan_penugasan }}</div>
                                        <div class="text-xs text-[#64748B]">{{ $surat->tempat_penugasan }}</div>
                                    </td>
                                    <td class="text-xs text-[#64748B] whitespace-nowrap">{{ $surat->tanggal_pembuatan->format('d M Y') }}</td>
                                    <td class="text-right whitespace-nowrap">
                                        <a href="{{ route('verifikasi.show', $surat) }}" class="btn-primary py-1 px-2.5 text-xs">Periksa</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-xs text-[#64748B] py-6">Tidak ada pengajuan menunggu verifikasi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lg:col-span-5 aw-panel p-5 space-y-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#172B21]">Komposisi Jenjang &amp; Penugasan</h2>
                    <span class="text-xs text-[#64748B] tabular-nums">{{ $totalWasit }} wasit</span>
                </div>

                <div class="grid grid-cols-3 gap-2 text-center">
                    @foreach(['C1' => 'Nasional', 'C2' => 'Provinsi', 'C3' => 'Kabupaten'] as $kode => $label)
                        <div class="border border-[#E2E8F0] rounded p-2.5 bg-[#F8FAF8]">
                            <div class="text-xs font-bold text-[#172B21]">{{ $kode }}</div>
                            <div class="text-lg font-bold text-[#166534] tabular-nums">{{ $distribusiJenjang[$kode] ?? 0 }}</div>
                            <div class="text-[11px] text-[#64748B]">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-3 border-t border-[#E2E8F0]">
                    <div class="flex items-center justify-between text-xs font-semibold text-[#64748B] mb-2.5">
                        <span>Penugasan Terbanyak</span>
                        <a href="{{ route('riwayat-penugasan.index') }}" class="text-[#166534] hover:underline">Riwayat</a>
                    </div>
                    @php $maxTugas = max(1, $grafikPenugasan->max('penugasan_count') ?? 1); @endphp
                    <div class="space-y-2.5">
                        @forelse($grafikPenugasan as $gp)
                            @php $pct = round(($gp->penugasan_count / $maxTugas) * 100); @endphp
                            <div class="text-xs">
                                <div class="flex justify-between mb-1">
                                    <span class="text-[#172B21] font-medium truncate pr-2">{{ $gp->user->name }} ({{ $gp->jenjang }})</span>
                                    <span class="font-mono text-[#64748B] shrink-0">{{ $gp->penugasan_count }}</span>
                                </div>
                                <div class="w-full h-1.5 bg-[#F1F5F9] rounded overflow-hidden">
                                    <div class="h-full bg-[#166534]" style="width: {{ max(5, $pct) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-[#64748B]">Belum ada data penugasan.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Daftar Sekunder: Surat Terbaru, Aktivitas Verifikasi, Laporan Khusus --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="aw-panel overflow-hidden">
                <div class="px-4 py-3 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#475569]">Surat Tugas Terbaru</h3>
                    <a href="{{ route('arsip.surat') }}" class="text-xs font-semibold text-[#166534] hover:underline">Arsip</a>
                </div>
                <div class="divide-y divide-[#F1F5F9] text-xs">
                    @forelse($suratTerbaru as $st)
                        <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <a href="{{ route('surat-tugas.show', $st) }}" class="font-semibold text-[#172B21] hover:text-[#166534] truncate block">
                                    {{ $st->nama_pertandingan ?? 'Draft #' . $st->id }}
                                </a>
                                <span class="font-mono text-[11px] text-[#64748B]">{{ $st->nomor_surat ?? 'Belum bernomor' }}</span>
                            </div>
                            <x-status-badge :status="$st->status_surat" />
                        </div>
                    @empty
                        <div class="p-4 text-[#64748B]">Belum ada surat tugas.</div>
                    @endforelse
                </div>
            </div>

            <div class="aw-panel overflow-hidden">
                <div class="px-4 py-3 border-b border-[#E2E8F0]">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#475569]">Riwayat Verifikasi</h3>
                </div>
                <div class="divide-y divide-[#F1F5F9] text-xs">
                    @forelse($aktivitasTerbaru as $ak)
                        <div class="px-4 py-2.5">
                            <div class="flex items-center justify-between">
                                <x-status-badge :status="$ak->status_verifikasi" />
                                <span class="font-mono text-[11px] text-[#64748B]">{{ $ak->tanggal_verifikasi->format('d/m/Y') }}</span>
                            </div>
                            <div class="text-[#172B21] font-medium mt-1 truncate">{{ $ak->suratTugas->nama_pertandingan ?? $ak->suratTugas->tujuan_penugasan }}</div>
                        </div>
                    @empty
                        <div class="p-4 text-[#64748B]">Belum ada riwayat verifikasi.</div>
                    @endforelse
                </div>
            </div>

            <div class="aw-panel overflow-hidden">
                <div class="px-4 py-3 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#475569]">Laporan Khusus</h3>
                    <a href="{{ route('laporan-khusus.index') }}" class="text-xs font-semibold text-[#166534] hover:underline">Semua</a>
                </div>
                <div class="divide-y divide-[#F1F5F9] text-xs">
                    @forelse($laporanKhususTerbaru as $lk)
                        <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <a href="{{ route('laporan-khusus.show', $lk) }}" class="font-semibold text-[#172B21] hover:text-[#166534] truncate block">{{ $lk->jenis_kejadian }}</a>
                                <span class="text-[#64748B] truncate block">{{ $lk->nama_pertandingan }}</span>
                            </div>
                            <x-status-badge :status="$lk->status_laporan" />
                        </div>
                    @empty
                        <div class="p-4 text-[#64748B]">Belum ada laporan khusus.</div>
                    @endforelse
                </div>
            </div>
        </div>
    @endcan

    @can('manager-only')
        <div class="aw-panel overflow-hidden">
            <div class="px-5 py-3 border-b border-[#E2E8F0] bg-[#F8FAF8] flex flex-wrap items-center justify-between gap-3">
                <div class="text-xs font-semibold text-[#172B21]">Operasional Penugasan Wasit</div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('surat-tugas.index') }}" class="btn-secondary py-1 px-2.5 text-xs">Kelola Penugasan</a>
                    <a href="{{ route('surat-tugas.create') }}" class="btn-primary py-1 px-2.5 text-xs">+ Buat Surat Tugas</a>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-px bg-[#E2E8F0]">
                <div class="bg-white p-3.5 sm:p-4"><div class="text-xs text-[#64748B]">Draft</div><div class="text-xl font-bold text-[#172B21] tabular-nums mt-1">{{ $stats['draft_surat'] }}</div></div>
                <div class="bg-white p-3.5 sm:p-4"><div class="text-xs text-[#64748B]">Diajukan</div><div class="text-xl font-bold text-[#D4A017] tabular-nums mt-1">{{ $stats['menunggu_verifikasi'] }}</div></div>
                <div class="bg-white p-3.5 sm:p-4"><div class="text-xs text-[#64748B]">Perlu Revisi</div><div class="text-xl font-bold text-rose-700 tabular-nums mt-1">{{ $stats['perlu_revisi'] }}</div></div>
                <div class="bg-white p-3.5 sm:p-4"><div class="text-xs text-[#64748B]">Siap Terbit</div><div class="text-xl font-bold text-[#166534] tabular-nums mt-1">{{ $stats['siap_terbit'] }}</div></div>
                <div class="bg-white p-3.5 sm:p-4"><div class="text-xs text-[#64748B]">Surat Terbit</div><div class="text-xl font-bold text-[#172B21] tabular-nums mt-1">{{ $stats['surat_terbit'] }}</div></div>
                <div class="bg-white p-3.5 sm:p-4"><div class="text-xs text-[#64748B]">Summary Masuk</div><div class="text-xl font-bold text-[#172B21] tabular-nums mt-1">{{ $stats['match_summary_masuk'] }}</div></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="aw-panel overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#172B21]">Surat Tugas Terbaru</h2>
                    <a href="{{ route('arsip.surat') }}" class="btn-tertiary">Arsip</a>
                </div>
                <div class="divide-y divide-[#F1F5F9] text-xs">
                    @forelse($suratTerbaru as $surat)
                        <div class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-[#F8FAF8]">
                            <div class="min-w-0">
                                <div class="font-semibold text-[#172B21] truncate">{{ $surat->nama_pertandingan ?? $surat->tujuan_penugasan }}</div>
                                <div class="text-[#64748B] mt-0.5">{{ $surat->nomor_surat ?? 'Belum bernomor' }} &middot; {{ $surat->penugasan->count() }} wasit</div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <x-status-badge :status="$surat->status_surat" />
                                <a href="{{ route('surat-tugas.show', $surat) }}" class="btn-tertiary">Detail</a>
                            </div>
                        </div>
                    @empty
                        <div class="p-5 text-[#64748B]">Belum ada surat tugas.</div>
                    @endforelse
                </div>
            </div>

            <div class="aw-panel overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#172B21]">Match Summary Masuk</h2>
                    <a href="{{ route('match-summary.index') }}" class="btn-tertiary">Semua</a>
                </div>
                <div class="divide-y divide-[#F1F5F9] text-xs">
                    @forelse($matchSummaryMasuk as $ms)
                        <div class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-[#F8FAF8]">
                            <div class="min-w-0">
                                <div class="font-semibold text-[#172B21] truncate">{{ $ms->nama_pertandingan }}</div>
                                <div class="text-[#64748B] mt-0.5">Skor {{ $ms->skor_akhir_a }} - {{ $ms->skor_akhir_b }} &middot; {{ $ms->wasit?->user?->name }}</div>
                            </div>
                            <a href="{{ route('match-summary.show', $ms) }}" class="btn-primary py-1 px-2.5 text-xs shrink-0">Tinjau</a>
                        </div>
                    @empty
                        <div class="p-5 text-[#64748B]">Tidak ada Match Summary yang menunggu pemeriksaan.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="aw-panel overflow-hidden">
            <div class="px-5 py-3.5 border-b border-[#E2E8F0]">
                <h2 class="text-sm font-bold text-[#172B21]">Jadwal Pertandingan Mendatang</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="aw-table">
                    <thead>
                        <tr>
                            <th>Nomor Surat</th>
                            <th>Pertandingan</th>
                            <th>Tanggal</th>
                            <th>Stadion / Tempat</th>
                            <th class="text-center">Perangkat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pertandinganMendatang as $st)
                            <tr>
                                <td class="font-mono font-normal text-[#172B21]">{{ $st->nomor_surat }}</td>
                                <td class="font-semibold text-[#172B21]">{{ $st->nama_pertandingan }}</td>
                                <td class="whitespace-nowrap">
                                    {{ $st->tanggal_mulai?->format('d M Y') ?? '-' }}
                                    @if($st->tanggal_selesai && ! $st->tanggal_mulai?->isSameDay($st->tanggal_selesai))
                                        – {{ $st->tanggal_selesai->format('d M Y') }}
                                    @endif
                                </td>
                                <td class="text-[#64748B]">{{ $st->tempat_penugasan }}</td>
                                <td class="text-center font-mono">{{ $st->penugasan_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-xs text-[#64748B] py-6">Tidak ada jadwal pertandingan mendatang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endcan

    @can('wasit-only')
        <div class="aw-panel overflow-hidden">
            <div class="px-5 py-3 border-b border-[#E2E8F0] bg-[#F8FAF8] flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-bold text-[#172B21]">{{ auth()->user()->name }}</span>
                    @if($wasit)
                        <span class="font-mono text-[#64748B]">{{ $wasit->nomor_lisensi }}</span>
                        <x-status-badge :status="$wasit->jenjang" />
                        <x-status-badge :status="$wasit->status_ketersediaan" />
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('laporan-khusus.create') }}" class="btn-secondary py-1 px-2.5 text-xs">+ Laporan Khusus</a>
                    <a href="{{ route('surat-tugas.saya') }}" class="btn-primary py-1 px-2.5 text-xs">Surat Tugas Saya</a>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-px bg-[#E2E8F0]">
                <div class="bg-white p-3.5 sm:p-4"><div class="text-xs text-[#64748B]">Penugasan Aktif</div><div class="text-xl font-bold text-[#172B21] tabular-nums mt-1">{{ $stats['total_penugasan'] }}</div></div>
                <div class="bg-white p-3.5 sm:p-4"><div class="text-xs text-[#64748B]">Terlaksana</div><div class="text-xl font-bold text-[#166534] tabular-nums mt-1">{{ $stats['terlaksana'] }}</div></div>
                <div class="bg-white p-3.5 sm:p-4"><div class="text-xs text-[#64748B]">Perlu Revisi</div><div class="text-xl font-bold text-rose-700 tabular-nums mt-1">{{ $stats['perlu_revisi'] }}</div></div>
                <div class="bg-white p-3.5 sm:p-4"><div class="text-xs text-[#64748B]">Belum Dilaporkan</div><div class="text-xl font-bold text-[#D4A017] tabular-nums mt-1">{{ $stats['belum_lapor'] }}</div></div>
            </div>
        </div>

        <div class="space-y-3">
            <x-table-toolbar
                :action="route('dashboard')"
                search-placeholder="Cari nama pertandingan, nomor surat, lokasi, atau peran..."
                :per-page="$perPage ?? 10"
            />

            <div class="aw-panel overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#172B21]">Penugasan Resmi Saya</h2>
                    <a href="{{ route('match-summary.index') }}" class="btn-tertiary">Match Summary</a>
                </div>
            <div class="overflow-x-auto">
                <table class="aw-table">
                    <thead>
                        <tr>
                            <th>No. Surat</th>
                            <th>Pertandingan / Kegiatan</th>
                            <th>Tanggal &amp; Lokasi</th>
                            <th>Peran</th>
                            <th>Status Laporan</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penugasanSaya as $p)
                            <tr>
                                <td class="font-mono font-normal text-[#172B21] whitespace-nowrap">{{ $p->suratTugas->nomor_surat }}</td>
                                <td class="font-semibold text-[#172B21]">{{ $p->nama_kegiatan }}</td>
                                <td class="text-xs text-[#64748B]">
                                    {{ $p->tanggal_kegiatan }}<br>
                                    <span>{{ $p->lokasi_kegiatan }}</span>
                                </td>
                                <td class="whitespace-nowrap">{{ $p->peran_wasit }}</td>
                                <td class="whitespace-nowrap">
                                    @if($p->laporanWasit)
                                        <x-status-badge :status="$p->laporanWasit->status_laporan" />
                                    @else
                                        <span class="text-xs text-[#64748B]">Belum dibuat</span>
                                    @endif
                                </td>
                                <td class="text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('surat-tugas.show', $p->suratTugas) }}" class="btn-tertiary">Surat</a>
                                    @if($p->laporanWasit)
                                        <a href="{{ route('match-summary.show', $p->laporanWasit) }}" class="btn-tertiary">Laporan</a>
                                    @elseif($p->peran_wasit === 'Wasit Utama')
                                        <a href="{{ route('match-summary.create', ['penugasan_id' => $p->id]) }}" class="btn-primary py-1 px-2.5 text-xs">Buat Summary</a>
                                    @else
                                        <span class="text-[11px] text-[#64748B]">Diisi Wasit Utama</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><x-empty-state :title="request()->filled('q') ? 'Tidak ada data yang sesuai dengan pencarian.' : 'Belum ada data yang tersedia.'" :description="request()->filled('q') ? 'Ubah kata kunci pencarian penugasan Anda.' : 'Belum ada penugasan resmi yang diterbitkan.'" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-pagination-footer :paginator="$penugasanSaya" />
        </div>
        </div>
    @endcan
</div>
@endsection
