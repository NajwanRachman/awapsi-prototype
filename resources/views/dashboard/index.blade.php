@extends('layouts.app')

@section('title', 'Dashboard ' . ucfirst(auth()->user()->role))
@section('page-title', 'Dashboard ' . (auth()->user()->isKetua() ? 'Ketua AWAPSI' : (auth()->user()->isManager() ? 'Manager Penugasan' : 'Wasit')))

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#111111] font-medium">Dashboard {{ ucfirst(auth()->user()->role) }}</span>
@endsection

@section('content')
<div class="space-y-8">
    {{-- Header Sambutan Terpadu --}}
    <div class="aw-card p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            @can('ketua-only')
                <div class="text-[11px] font-medium uppercase tracking-wider text-[#787774]">Ketua AWAPSI &middot; Kabupaten Bandung</div>
                <h2 class="font-serif text-2xl font-semibold text-[#111111] tracking-tight mt-1">Selamat Datang, {{ auth()->user()->name }}</h2>
                <p class="text-xs text-[#787774] mt-1">Pantau ketersediaan wasit, verifikasi pengajuan surat tugas, dan laporan pertandingan secara langsung.</p>
            @endcan

            @can('manager-only')
                <div class="text-[11px] font-medium uppercase tracking-wider text-[#787774]">Manager Penugasan</div>
                <h2 class="font-serif text-2xl font-semibold text-[#111111] tracking-tight mt-1">Ringkasan Operasional Penugasan</h2>
                <p class="text-xs text-[#787774] mt-1">Kelola surat penugasan wasit, penerbitan dokumen resmi, dan tinjauan Match Summary.</p>
            @endcan

            @can('wasit-only')
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="font-serif text-2xl font-semibold text-[#111111] tracking-tight">{{ auth()->user()->name }}</h2>
                    @if($wasit)
                        <x-status-badge :status="$wasit->jenjang" />
                        <x-status-badge :status="$wasit->status_ketersediaan" />
                    @endif
                </div>
                <p class="text-xs text-[#787774] mt-1">No. Lisensi: <span class="font-mono font-medium text-[#111111]">{{ $wasit?->nomor_lisensi ?? '-' }}</span></p>
            @endcan
        </div>

        <div class="flex flex-wrap gap-2 shrink-0">
            @can('ketua-only')
                <a href="{{ route('verifikasi.index') }}" class="btn-primary">Verifikasi Surat ({{ $stats['menunggu_verifikasi'] }})</a>
                <a href="{{ route('wasit.index') }}" class="btn-secondary">Master Wasit</a>
            @endcan
            @can('manager-only')
                <a href="{{ route('surat-tugas.create') }}" class="btn-primary">+ Buat Surat Penugasan</a>
            @endcan
            @can('wasit-only')
                <a href="{{ route('surat-tugas.saya') }}" class="btn-primary">Surat Tugas Saya</a>
                <a href="{{ route('laporan-khusus.create') }}" class="btn-secondary">+ Laporan Khusus</a>
            @endcan
        </div>
    </div>

    {{-- KPI Cards per Role --}}
    @can('ketua-only')
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <x-stat-card title="Total Wasit" :value="$stats['total_wasit']" subtitle="Terdaftar di AWAPSI" />
            <x-stat-card title="Wasit Tersedia" :value="$stats['wasit_tersedia']" subtitle="Siap ditugaskan" />
            <x-stat-card title="Menunggu Verifikasi" :value="$stats['menunggu_verifikasi']" subtitle="Status Diajukan" />
            <x-stat-card title="Surat Terbit" :value="$stats['surat_terbit']" subtitle="Dokumen resmi aktif" />
            <x-stat-card title="Laporan Khusus" :value="$stats['laporan_khusus']" subtitle="Perlu perhatian" />
        </div>
    @endcan

    @can('manager-only')
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
            <x-stat-card title="Draft Surat" :value="$stats['draft_surat']" subtitle="Belum diajukan" />
            <x-stat-card title="Menunggu Ketua" :value="$stats['menunggu_verifikasi']" subtitle="Status Diajukan" />
            <x-stat-card title="Perlu Revisi" :value="$stats['perlu_revisi']" subtitle="Catatan dari Ketua" />
            <x-stat-card title="Siap Terbit" :value="$stats['siap_terbit']" subtitle="Disetujui Ketua" />
            <x-stat-card title="Surat Terbit" :value="$stats['surat_terbit']" subtitle="Resmi berjalan" />
            <x-stat-card title="Summary Masuk" :value="$stats['match_summary_masuk']" subtitle="Menunggu tinjauan" />
        </div>
    @endcan

    @can('wasit-only')
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card title="Penugasan Aktif" :value="$stats['total_penugasan']" subtitle="Surat tugas Terbit" />
            <x-stat-card title="Terlaksana" :value="$stats['terlaksana']" subtitle="Summary Terdokumentasi" />
            <x-stat-card title="Perlu Revisi" :value="$stats['perlu_revisi']" subtitle="Perlu perbaikan" />
            <x-stat-card title="Belum Dilaporkan" :value="$stats['belum_lapor']" subtitle="Draft / belum dibuat" />
        </div>
    @endcan

    {{-- Konten Utama Khusus Ketua --}}
    @can('ketua-only')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 aw-card p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-sm font-semibold text-[#111111]">Grafik Penugasan Wasit</h3>
                        <p class="text-xs text-[#787774]">6 wasit dengan jumlah penugasan terbanyak (data aktual)</p>
                    </div>
                    <a href="{{ route('riwayat-penugasan.index') }}" class="text-xs font-medium text-[#111111] hover:underline">Riwayat</a>
                </div>
                @php $maxTugas = max(1, $grafikPenugasan->max('penugasan_count') ?? 1); @endphp
                <div class="space-y-3.5">
                    @forelse($grafikPenugasan as $gp)
                        @php $pct = round(($gp->penugasan_count / $maxTugas) * 100); @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-medium text-[#111111] truncate pr-2">{{ $gp->user->name }} <span class="text-[#787774]">({{ $gp->jenjang }})</span></span>
                                <span class="font-mono font-medium text-[#111111] shrink-0">{{ $gp->penugasan_count }} tugas</span>
                            </div>
                            <div class="w-full h-2 bg-[#F7F6F3] border border-[#EAEAEA] rounded-full overflow-hidden">
                                <div class="h-full bg-[#111111] rounded-full" style="width: {{ max(6, $pct) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <x-empty-state title="Belum ada data penugasan" description="Grafik akan tampil setelah penugasan wasit dibuat." />
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-5 aw-card p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-sm font-semibold text-[#111111]">Distribusi Jenjang Wasit</h3>
                        <p class="text-xs text-[#787774]">Komposisi lisensi C1, C2, dan C3</p>
                    </div>
                    <span class="text-xs font-mono font-medium text-[#111111] bg-[#F7F6F3] border border-[#EAEAEA] px-2.5 py-0.5 rounded-full">{{ $totalWasit }} Wasit</span>
                </div>
                <div class="space-y-3.5">
                    @foreach(['C1' => ['label' => 'C1 (Nasional)', 'bar' => 'bg-[#956400]'], 'C2' => ['label' => 'C2 (Provinsi)', 'bar' => 'bg-[#346538]'], 'C3' => ['label' => 'C3 (Kabupaten)', 'bar' => 'bg-[#111111]']] as $kode => $meta)
                        @php
                            $jml = $distribusiJenjang[$kode] ?? 0;
                            $persen = $totalWasit > 0 ? round(($jml / $totalWasit) * 100) : 0;
                        @endphp
                        <div class="p-3 rounded-md bg-[#FBFBFA] border border-[#EAEAEA]">
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-medium text-[#111111]">{{ $meta['label'] }}</span>
                                <span class="font-mono text-[#787774]">{{ $jml }} ({{ $persen }}%)</span>
                            </div>
                            <div class="w-full h-1.5 bg-[#FFFFFF] border border-[#EAEAEA] rounded-full overflow-hidden">
                                <div class="h-full {{ $meta['bar'] }} rounded-full" style="width: {{ $persen }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="aw-card overflow-hidden">
                <div class="px-5 py-4 border-b border-[#EAEAEA] flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-[#111111]">Antrean Verifikasi Surat Tugas</h2>
                        <p class="text-xs text-[#787774]">Pengajuan dari Manager Penugasan</p>
                    </div>
                    <a href="{{ route('verifikasi.index') }}" class="text-xs font-medium text-[#111111] hover:underline">Lihat Semua</a>
                </div>
                <div class="divide-y divide-[#EAEAEA]">
                    @forelse($pengajuanMenunggu as $surat)
                        <div class="p-4 flex items-center justify-between gap-4 hover:bg-[#FBFBFA] transition">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-[#111111] truncate">{{ $surat->nama_pertandingan ?? $surat->tujuan_penugasan }}</p>
                                <p class="text-xs text-[#787774] mt-0.5">{{ $surat->tempat_penugasan }} &middot; {{ $surat->tanggal_pembuatan->format('d M Y') }}</p>
                            </div>
                            <a href="{{ route('verifikasi.show', $surat) }}" class="btn-primary shrink-0">Periksa</a>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-[#787774]">Tidak ada surat tugas yang menunggu verifikasi saat ini.</div>
                    @endforelse
                </div>
            </div>

            <div class="aw-card overflow-hidden">
                <div class="px-5 py-4 border-b border-[#EAEAEA] flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-[#111111]">Surat Tugas Terbaru</h2>
                        <p class="text-xs text-[#787774]">Pemantauan status dokumen terkini</p>
                    </div>
                    <a href="{{ route('arsip.surat') }}" class="text-xs font-medium text-[#111111] hover:underline">Arsip</a>
                </div>
                <div class="divide-y divide-[#EAEAEA]">
                    @forelse($suratTerbaru as $st)
                        <div class="p-4 flex items-center justify-between gap-4 hover:bg-[#FBFBFA] transition">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-mono font-medium text-[#111111] truncate">{{ $st->nomor_surat ?? 'Draft #' . $st->id }}</span>
                                    <x-status-badge :status="$st->status_surat" />
                                </div>
                                <p class="text-xs text-[#787774] truncate mt-0.5">{{ $st->nama_pertandingan ?? $st->tujuan_penugasan }}</p>
                            </div>
                            <a href="{{ route('surat-tugas.show', $st) }}" class="btn-secondary shrink-0">Detail</a>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-[#787774]">Belum ada surat tugas tercatat.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="aw-card overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#EAEAEA] font-semibold text-sm text-[#111111]">Ringkasan Pertandingan</div>
                <div class="divide-y divide-[#EAEAEA] text-xs">
                    @forelse($pertandinganTerbaru as $ptg)
                        <div class="px-5 py-3">
                            <div class="font-medium text-[#111111]">{{ $ptg->tajuk }}</div>
                            <div class="text-[#787774] mt-0.5">{{ $ptg->tanggal_pertandingan->format('d M Y') }} &middot; {{ $ptg->stadion->nama_stadion }}</div>
                        </div>
                    @empty
                        <div class="p-5 text-[#787774]">Belum ada jadwal pertandingan.</div>
                    @endforelse
                </div>
            </div>

            <div class="aw-card overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#EAEAEA] font-semibold text-sm text-[#111111]">Aktivitas Verifikasi Terbaru</div>
                <div class="divide-y divide-[#EAEAEA] text-xs">
                    @forelse($aktivitasTerbaru as $ak)
                        <div class="px-5 py-3">
                            <div class="flex items-center justify-between">
                                <x-status-badge :status="$ak->status_verifikasi" />
                                <span class="font-mono text-[#787774]">{{ $ak->tanggal_verifikasi->format('d/m/Y') }}</span>
                            </div>
                            <div class="text-[#111111] font-medium mt-1.5 truncate">{{ $ak->suratTugas->nama_pertandingan ?? $ak->suratTugas->tujuan_penugasan }}</div>
                        </div>
                    @empty
                        <div class="p-5 text-[#787774]">Belum ada aktivitas verifikasi.</div>
                    @endforelse
                </div>
            </div>

            <div class="aw-card overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#EAEAEA] flex items-center justify-between">
                    <span class="font-semibold text-sm text-[#111111]">Laporan Khusus</span>
                    <a href="{{ route('laporan-khusus.index') }}" class="text-xs font-medium text-[#111111] hover:underline">Semua</a>
                </div>
                <div class="divide-y divide-[#EAEAEA] text-xs">
                    @forelse($laporanKhususTerbaru as $lk)
                        <div class="px-5 py-3 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <div class="font-medium text-[#111111] truncate">{{ $lk->jenis_kejadian }}</div>
                                <div class="text-[#787774] truncate">{{ $lk->pertandingan?->tajuk }}</div>
                            </div>
                            <a href="{{ route('laporan-khusus.show', $lk) }}" class="text-[#111111] font-medium hover:underline shrink-0">Lihat</a>
                        </div>
                    @empty
                        <div class="p-5 text-[#787774]">Belum ada laporan khusus.</div>
                    @endforelse
                </div>
            </div>
        </div>
    @endcan

    {{-- Konten Utama Khusus Manager --}}
    @can('manager-only')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="aw-card overflow-hidden">
                <div class="px-5 py-4 border-b border-[#EAEAEA] flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-[#111111]">Surat Tugas Terbaru</h2>
                    <a href="{{ route('surat-tugas.index') }}" class="text-xs font-medium text-[#111111] hover:underline">Kelola Surat</a>
                </div>
                <div class="divide-y divide-[#EAEAEA]">
                    @forelse($suratTerbaru as $surat)
                        <div class="p-4 flex items-center justify-between gap-4 hover:bg-[#FBFBFA] transition">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-[#111111] truncate">{{ $surat->nama_pertandingan ?? $surat->tujuan_penugasan }}</span>
                                    <x-status-badge :status="$surat->status_surat" />
                                </div>
                                <p class="text-xs text-[#787774] mt-0.5">{{ $surat->nomor_surat ?? 'Belum bernomor' }} &middot; {{ $surat->penugasan->count() }} penugasan</p>
                            </div>
                            <a href="{{ route('surat-tugas.show', $surat) }}" class="btn-secondary shrink-0">Detail</a>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-[#787774]">Belum ada surat tugas.</div>
                    @endforelse
                </div>
            </div>

            <div class="aw-card overflow-hidden">
                <div class="px-5 py-4 border-b border-[#EAEAEA] flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-[#111111]">Match Summary Menunggu Pemeriksaan</h2>
                    <a href="{{ route('match-summary.index') }}" class="text-xs font-medium text-[#111111] hover:underline">Lihat Semua</a>
                </div>
                <div class="divide-y divide-[#EAEAEA]">
                    @forelse($matchSummaryMasuk as $ms)
                        <div class="p-4 flex items-center justify-between gap-4 hover:bg-[#FBFBFA] transition">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-[#111111] truncate">{{ $ms->pertandingan?->tajuk }}</p>
                                <p class="text-xs text-[#787774] mt-0.5">Skor {{ $ms->skor_akhir_a }} - {{ $ms->skor_akhir_b }} &middot; Wasit: {{ $ms->wasit?->user?->name }}</p>
                            </div>
                            <a href="{{ route('match-summary.show', $ms) }}" class="btn-primary shrink-0">Tinjau</a>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-[#787774]">Tidak ada Match Summary yang menunggu pemeriksaan.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="aw-card overflow-hidden">
            <div class="px-5 py-4 border-b border-[#EAEAEA]">
                <h2 class="text-sm font-semibold text-[#111111]">Jadwal Pertandingan Mendatang</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FBFBFA] border-b border-[#EAEAEA] text-xs font-medium text-[#787774]">
                            <th class="px-4 py-3">Nomor</th>
                            <th class="px-4 py-3">Pertandingan</th>
                            <th class="px-4 py-3">Kompetisi</th>
                            <th class="px-4 py-3">Tanggal &amp; Kick-off</th>
                            <th class="px-4 py-3">Stadion</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAEAEA]">
                        @forelse($pertandinganMendatang as $ptg)
                            <tr class="hover:bg-[#FBFBFA]">
                                <td class="px-4 py-3 text-xs font-mono font-medium text-[#111111]">{{ $ptg->nomor_pertandingan }}</td>
                                <td class="px-4 py-3 font-medium text-[#111111]">{{ $ptg->tajuk }}</td>
                                <td class="px-4 py-3 text-xs text-[#787774]">{{ $ptg->kompetisi->nama_kompetisi }}</td>
                                <td class="px-4 py-3 text-xs text-[#111111]">{{ $ptg->tanggal_pertandingan->format('d M Y') }} &middot; {{ substr($ptg->jam_kick_off, 0, 5) }}</td>
                                <td class="px-4 py-3 text-xs text-[#787774]">{{ $ptg->stadion->nama_stadion }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-xs text-[#787774]">Tidak ada jadwal pertandingan mendatang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endcan

    {{-- Konten Utama Khusus Wasit --}}
    @can('wasit-only')
        <div class="aw-card overflow-hidden">
            <div class="px-5 py-4 border-b border-[#EAEAEA] flex items-center justify-between">
                <h2 class="text-sm font-semibold text-[#111111]">Daftar Penugasan Resmi Saya</h2>
                <a href="{{ route('match-summary.index') }}" class="text-xs font-medium text-[#111111] hover:underline">Kelola Match Summary</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FBFBFA] border-b border-[#EAEAEA] text-xs font-medium text-[#787774]">
                            <th class="px-4 py-3">No. Surat</th>
                            <th class="px-4 py-3">Pertandingan</th>
                            <th class="px-4 py-3">Jadwal &amp; Lokasi</th>
                            <th class="px-4 py-3">Peran</th>
                            <th class="px-4 py-3">Status Laporan</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAEAEA]">
                        @forelse($penugasanSaya as $p)
                            <tr class="hover:bg-[#FBFBFA]">
                                <td class="px-4 py-3 text-xs font-mono font-medium text-[#111111]">{{ $p->suratTugas->nomor_surat }}</td>
                                <td class="px-4 py-3 font-medium text-[#111111]">{{ $p->nama_kegiatan }}</td>
                                <td class="px-4 py-3 text-xs text-[#787774]">
                                    {{ $p->tanggal_kegiatan }}<br>
                                    <span>{{ $p->lokasi_kegiatan }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs font-medium text-[#111111]">{{ $p->peran_wasit }}</td>
                                <td class="px-4 py-3">
                                    @if($p->laporanWasit)
                                        <x-status-badge :status="$p->laporanWasit->status_laporan" />
                                    @else
                                        <span class="text-xs text-[#787774]">Belum dibuat</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('surat-tugas.show', $p->suratTugas) }}" class="text-xs font-medium text-[#111111] hover:underline">Surat</a>
                                    @if($p->laporanWasit)
                                        <a href="{{ route('match-summary.show', $p->laporanWasit) }}" class="text-xs font-medium text-[#346538] hover:underline">Laporan</a>
                                    @elseif($p->peran_wasit === 'Wasit Utama')
                                        <a href="{{ route('match-summary.create', ['penugasan_id' => $p->id]) }}" class="text-xs font-semibold text-[#111111] hover:underline">+ Buat Summary</a>
                                    @else
                                        <span class="text-[11px] text-[#787774]">Diisi Wasit Utama</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-xs text-[#787774]">Belum ada penugasan resmi yang diterbitkan untuk Anda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($laporanKhususSaya->isNotEmpty())
            <div class="aw-card overflow-hidden">
                <div class="px-5 py-4 border-b border-[#EAEAEA] flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-[#111111]">Laporan Khusus Saya</h2>
                    <a href="{{ route('laporan-khusus.index') }}" class="text-xs font-medium text-[#111111] hover:underline">Lihat Semua</a>
                </div>
                <div class="divide-y divide-[#EAEAEA] text-xs">
                    @foreach($laporanKhususSaya as $lk)
                        <div class="px-5 py-3 flex items-center justify-between">
                            <div>
                                <span class="font-medium text-[#111111]">{{ $lk->jenis_kejadian }}</span>
                                <span class="text-[#787774] ml-2">{{ $lk->pertandingan->tajuk }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <x-status-badge :status="$lk->status_laporan" />
                                <a href="{{ route('laporan-khusus.show', $lk) }}" class="font-medium text-[#111111] hover:underline">Detail</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endcan
</div>
@endsection
