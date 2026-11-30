@extends('layouts.app')

@section('title', 'Dashboard ' . ucfirst(auth()->user()->role))
@section('page-title', 'Dashboard ' . (auth()->user()->isKetua() ? 'Ketua AWAPSI' : (auth()->user()->isManager() ? 'Manager Penugasan' : 'Wasit')))

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-semibold">Dashboard {{ ucfirst(auth()->user()->role) }}</span>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Header Sambutan Terpadu --}}
    <div class="aw-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-l-4 border-l-[#14532D]">
        <div>
            @can('ketua-only')
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded bg-[#DCFCE7] text-[#166534] text-[10px] font-bold uppercase tracking-wider">Ketua AWAPSI</span>
                    <span class="text-xs text-[#64748B]">Kabupaten Bandung</span>
                </div>
                <h2 class="text-lg font-extrabold text-[#172B21] mt-1">Selamat Datang, {{ auth()->user()->name }}</h2>
                <p class="text-xs text-[#64748B]">Pantau ketersediaan wasit, verifikasi pengajuan surat tugas, dan laporan pertandingan secara real-time.</p>
            @endcan

            @can('manager-only')
                <span class="px-2 py-0.5 rounded bg-[#DCFCE7] text-[#166534] text-[10px] font-bold uppercase tracking-wider">Manager Penugasan</span>
                <h2 class="text-lg font-extrabold text-[#172B21] mt-1">Ringkasan Operasional Penugasan</h2>
                <p class="text-xs text-[#64748B]">Kelola surat penugasan wasit, penerbitan dokumen resmi, dan tinjauan Match Summary.</p>
            @endcan

            @can('wasit-only')
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg font-extrabold text-[#172B21]">{{ auth()->user()->name }}</h2>
                    @if($wasit)
                        <x-status-badge :status="$wasit->jenjang" />
                        <x-status-badge :status="$wasit->status_ketersediaan" />
                    @endif
                </div>
                <p class="text-xs text-[#64748B] mt-1">No. Lisensi: <span class="font-mono font-semibold text-[#172B21]">{{ $wasit?->nomor_lisensi ?? '-' }}</span></p>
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
            <x-stat-card title="Total Wasit" :value="$stats['total_wasit']" subtitle="Terdaftar di AWAPSI" accent="navy" />
            <x-stat-card title="Wasit Tersedia" :value="$stats['wasit_tersedia']" subtitle="Siap ditugaskan" accent="emerald" />
            <x-stat-card title="Menunggu Verifikasi" :value="$stats['menunggu_verifikasi']" subtitle="Status Diajukan" accent="gold" />
            <x-stat-card title="Surat Terbit" :value="$stats['surat_terbit']" subtitle="Dokumen resmi aktif" accent="green" />
            <x-stat-card title="Laporan Khusus" :value="$stats['laporan_khusus']" subtitle="Perlu perhatian" accent="rose" />
        </div>
    @endcan

    @can('manager-only')
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
            <x-stat-card title="Draft Surat" :value="$stats['draft_surat']" subtitle="Belum diajukan" accent="navy" />
            <x-stat-card title="Menunggu Ketua" :value="$stats['menunggu_verifikasi']" subtitle="Status Diajukan" accent="gold" />
            <x-stat-card title="Perlu Revisi" :value="$stats['perlu_revisi']" subtitle="Catatan dari Ketua" accent="rose" />
            <x-stat-card title="Siap Terbit" :value="$stats['siap_terbit']" subtitle="Disetujui Ketua" accent="emerald" />
            <x-stat-card title="Surat Terbit" :value="$stats['surat_terbit']" subtitle="Resmi berjalan" accent="green" />
            <x-stat-card title="Summary Masuk" :value="$stats['match_summary_masuk']" subtitle="Menunggu tinjauan" accent="amber" />
        </div>
    @endcan

    @can('wasit-only')
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card title="Penugasan Aktif" :value="$stats['total_penugasan']" subtitle="Surat tugas berstatus Terbit" accent="green" />
            <x-stat-card title="Terlaksana" :value="$stats['terlaksana']" subtitle="Match Summary Terdokumentasi" accent="emerald" />
            <x-stat-card title="Perlu Revisi" :value="$stats['perlu_revisi']" subtitle="Perlu perbaikan laporan" accent="rose" />
            <x-stat-card title="Belum Dilaporkan" :value="$stats['belum_lapor']" subtitle="Draft atau belum dibuat" accent="gold" />
        </div>
    @endcan

    {{-- Konten Utama Khusus Ketua --}}
    @can('ketua-only')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 aw-card p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#172B21]">Grafik Penugasan Wasit</h3>
                        <p class="text-xs text-[#64748B]">6 wasit dengan jumlah penugasan terbanyak (data aktual)</p>
                    </div>
                    <a href="{{ route('riwayat-penugasan.index') }}" class="text-xs font-semibold text-[#166534] hover:underline">Riwayat &rarr;</a>
                </div>
                @php $maxTugas = max(1, $grafikPenugasan->max('penugasan_count') ?? 1); @endphp
                <div class="space-y-3">
                    @forelse($grafikPenugasan as $gp)
                        @php $pct = round(($gp->penugasan_count / $maxTugas) * 100); @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-semibold text-[#172B21] truncate pr-2">{{ $gp->user->name }} <span class="text-[#64748B] font-normal">({{ $gp->jenjang }})</span></span>
                                <span class="font-bold text-[#166534] shrink-0">{{ $gp->penugasan_count }} tugas</span>
                            </div>
                            <div class="w-full h-2.5 bg-[#F8FAF8] border border-[#E2E8F0] rounded-full overflow-hidden">
                                <div class="h-full bg-[#16A34A] rounded-full transition-all" style="width: {{ max(6, $pct) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <x-empty-state title="Belum ada data penugasan" description="Grafik akan tampil setelah penugasan wasit dibuat." />
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-5 aw-card p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#172B21]">Distribusi Jenjang Wasit</h3>
                        <p class="text-xs text-[#64748B]">Komposisi lisensi C1, C2, dan C3</p>
                    </div>
                    <span class="text-xs font-bold text-[#14532D] bg-[#DCFCE7] px-2.5 py-0.5 rounded-full">{{ $totalWasit }} Wasit</span>
                </div>
                <div class="space-y-4 mt-2">
                    @foreach(['C1' => ['label' => 'C1 — Nasional', 'bar' => 'bg-[#D4A017]'], 'C2' => ['label' => 'C2 — Provinsi', 'bar' => 'bg-[#166534]'], 'C3' => ['label' => 'C3 — Kabupaten', 'bar' => 'bg-[#16A34A]']] as $kode => $meta)
                        @php
                            $jml = $distribusiJenjang[$kode] ?? 0;
                            $persen = $totalWasit > 0 ? round(($jml / $totalWasit) * 100) : 0;
                        @endphp
                        <div class="p-3 rounded-lg bg-[#F8FAF8] border border-[#E2E8F0]">
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-bold text-[#172B21]">{{ $meta['label'] }}</span>
                                <span class="font-semibold text-[#64748B]">{{ $jml }} wasit ({{ $persen }}%)</span>
                            </div>
                            <div class="w-full h-2 bg-white border border-[#E2E8F0] rounded-full overflow-hidden">
                                <div class="h-full {{ $meta['bar'] }} rounded-full" style="width: {{ $persen }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="aw-card overflow-hidden">
                <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-[#172B21]">Antrean Verifikasi Surat Tugas</h2>
                        <p class="text-xs text-[#64748B]">Pengajuan dari Manager Penugasan</p>
                    </div>
                    <a href="{{ route('verifikasi.index') }}" class="text-xs font-semibold text-[#166534] hover:underline">Lihat Semua &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($pengajuanMenunggu as $surat)
                        <div class="p-4 flex items-center justify-between gap-4 hover:bg-[#F8FAF8] transition">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#172B21] truncate">{{ $surat->tujuan_penugasan }}</p>
                                <p class="text-xs text-[#64748B] mt-0.5">{{ $surat->tempat_penugasan }} &middot; {{ $surat->tanggal_pembuatan->format('d M Y') }}</p>
                            </div>
                            <a href="{{ route('verifikasi.show', $surat) }}" class="btn-primary shrink-0">Periksa</a>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-[#64748B]">Tidak ada surat tugas yang menunggu verifikasi saat ini.</div>
                    @endforelse
                </div>
            </div>

            <div class="aw-card overflow-hidden">
                <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-[#172B21]">Surat Tugas Terbaru</h2>
                        <p class="text-xs text-[#64748B]">Pemantauan status dokumen terkini</p>
                    </div>
                    <a href="{{ route('arsip.surat') }}" class="text-xs font-semibold text-[#166534] hover:underline">Arsip &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($suratTerbaru as $st)
                        <div class="p-4 flex items-center justify-between gap-4 hover:bg-[#F8FAF8] transition">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-[#172B21] truncate">{{ $st->nomor_surat ?? 'Draft #' . $st->id }}</span>
                                    <x-status-badge :status="$st->status_surat" />
                                </div>
                                <p class="text-xs text-[#64748B] truncate mt-0.5">{{ $st->tujuan_penugasan }}</p>
                            </div>
                            <a href="{{ route('surat-tugas.show', $st) }}" class="btn-secondary shrink-0">Detail</a>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-[#64748B]">Belum ada surat tugas tercatat.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="aw-card overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#E2E8F0] font-bold text-sm text-[#172B21]">Ringkasan Pertandingan</div>
                <div class="divide-y divide-slate-100 text-xs">
                    @forelse($pertandinganTerbaru as $ptg)
                        <div class="px-5 py-3">
                            <div class="font-semibold text-[#172B21]">{{ $ptg->tajuk }}</div>
                            <div class="text-[#64748B] mt-0.5">{{ $ptg->tanggal_pertandingan->format('d M Y') }} &middot; {{ $ptg->stadion->nama_stadion }}</div>
                        </div>
                    @empty
                        <div class="p-5 text-[#64748B]">Belum ada jadwal pertandingan.</div>
                    @endforelse
                </div>
            </div>

            <div class="aw-card overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#E2E8F0] font-bold text-sm text-[#172B21]">Aktivitas Verifikasi Terbaru</div>
                <div class="divide-y divide-slate-100 text-xs">
                    @forelse($aktivitasTerbaru as $ak)
                        <div class="px-5 py-3">
                            <div class="flex items-center justify-between">
                                <x-status-badge :status="$ak->status_verifikasi" />
                                <span class="text-[#64748B]">{{ $ak->tanggal_verifikasi->format('d/m/Y') }}</span>
                            </div>
                            <div class="text-[#172B21] font-medium mt-1 truncate">{{ $ak->suratTugas->tujuan_penugasan }}</div>
                        </div>
                    @empty
                        <div class="p-5 text-[#64748B]">Belum ada aktivitas verifikasi.</div>
                    @endforelse
                </div>
            </div>

            <div class="aw-card overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <span class="font-bold text-sm text-[#172B21]">Laporan Khusus</span>
                    <a href="{{ route('laporan-khusus.index') }}" class="text-xs font-semibold text-[#166534] hover:underline">Semua &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100 text-xs">
                    @forelse($laporanKhususTerbaru as $lk)
                        <div class="px-5 py-3 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <div class="font-semibold text-[#172B21] truncate">{{ $lk->jenis_kejadian }}</div>
                                <div class="text-[#64748B] truncate">{{ $lk->pertandingan?->tajuk }}</div>
                            </div>
                            <a href="{{ route('laporan-khusus.show', $lk) }}" class="text-[#166534] font-semibold hover:underline shrink-0">Lihat</a>
                        </div>
                    @empty
                        <div class="p-5 text-[#64748B]">Belum ada laporan khusus.</div>
                    @endforelse
                </div>
            </div>
        </div>
    @endcan

    {{-- Konten Utama Khusus Manager --}}
    @can('manager-only')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="aw-card overflow-hidden">
                <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#172B21]">Surat Tugas Terbaru</h2>
                    <a href="{{ route('surat-tugas.index') }}" class="text-xs font-semibold text-[#166534] hover:underline">Kelola Surat &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($suratTerbaru as $surat)
                        <div class="p-4 flex items-center justify-between gap-4 hover:bg-[#F8FAF8] transition">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-semibold text-[#172B21] truncate">{{ $surat->tujuan_penugasan }}</span>
                                    <x-status-badge :status="$surat->status_surat" />
                                </div>
                                <p class="text-xs text-[#64748B] mt-0.5">{{ $surat->nomor_surat ?? 'Belum bernomor' }} &middot; {{ $surat->penugasan->count() }} penugasan</p>
                            </div>
                            <a href="{{ route('surat-tugas.show', $surat) }}" class="btn-secondary shrink-0">Detail</a>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-[#64748B]">Belum ada surat tugas.</div>
                    @endforelse
                </div>
            </div>

            <div class="aw-card overflow-hidden">
                <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#172B21]">Match Summary Menunggu Pemeriksaan</h2>
                    <a href="{{ route('match-summary.index') }}" class="text-xs font-semibold text-[#166534] hover:underline">Lihat Semua &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($matchSummaryMasuk as $ms)
                        <div class="p-4 flex items-center justify-between gap-4 hover:bg-[#F8FAF8] transition">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#172B21] truncate">{{ $ms->pertandingan?->tajuk }}</p>
                                <p class="text-xs text-[#64748B] mt-0.5">Skor {{ $ms->skor_akhir_a }} - {{ $ms->skor_akhir_b }} &middot; Wasit: {{ $ms->wasit?->user?->name }}</p>
                            </div>
                            <a href="{{ route('match-summary.show', $ms) }}" class="btn-primary shrink-0">Tinjau</a>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-[#64748B]">Tidak ada Match Summary yang menunggu pemeriksaan.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="aw-card overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E2E8F0]">
                <h2 class="text-sm font-bold text-[#172B21]">Jadwal Pertandingan Mendatang</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-[#64748B]">
                            <th class="px-4 py-3">Nomor</th>
                            <th class="px-4 py-3">Pertandingan</th>
                            <th class="px-4 py-3">Kompetisi</th>
                            <th class="px-4 py-3">Tanggal &amp; Kick-off</th>
                            <th class="px-4 py-3">Stadion</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($pertandinganMendatang as $ptg)
                            <tr class="hover:bg-[#F8FAF8]">
                                <td class="px-4 py-3 text-xs font-mono font-semibold text-[#172B21]">{{ $ptg->nomor_pertandingan }}</td>
                                <td class="px-4 py-3 font-semibold text-[#172B21]">{{ $ptg->tajuk }}</td>
                                <td class="px-4 py-3 text-xs text-[#64748B]">{{ $ptg->kompetisi->nama_kompetisi }}</td>
                                <td class="px-4 py-3 text-xs text-[#172B21]">{{ $ptg->tanggal_pertandingan->format('d M Y') }} &middot; {{ substr($ptg->jam_kick_off, 0, 5) }}</td>
                                <td class="px-4 py-3 text-xs text-[#64748B]">{{ $ptg->stadion->nama_stadion }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-xs text-[#64748B]">Tidak ada jadwal pertandingan mendatang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endcan

    {{-- Konten Utama Khusus Wasit --}}
    @can('wasit-only')
        <div class="aw-card overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#172B21]">Daftar Penugasan Resmi Saya</h2>
                <a href="{{ route('match-summary.index') }}" class="text-xs font-semibold text-[#166534] hover:underline">Kelola Match Summary &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-[#64748B]">
                            <th class="px-4 py-3">No. Surat</th>
                            <th class="px-4 py-3">Pertandingan</th>
                            <th class="px-4 py-3">Jadwal &amp; Lokasi</th>
                            <th class="px-4 py-3">Peran</th>
                            <th class="px-4 py-3">Status Laporan</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($penugasanSaya as $p)
                            <tr class="hover:bg-[#F8FAF8]">
                                <td class="px-4 py-3 text-xs font-bold text-[#172B21]">{{ $p->suratTugas->nomor_surat }}</td>
                                <td class="px-4 py-3 font-semibold text-[#172B21]">{{ $p->nama_kegiatan }}</td>
                                <td class="px-4 py-3 text-xs text-[#64748B]">
                                    {{ $p->tanggal_kegiatan }}<br>
                                    <span>{{ $p->lokasi_kegiatan }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs font-medium text-[#172B21]">{{ $p->peran_wasit }}</td>
                                <td class="px-4 py-3">
                                    @if($p->laporanWasit)
                                        <x-status-badge :status="$p->laporanWasit->status_laporan" />
                                    @else
                                        <span class="text-xs text-[#64748B]">Belum dibuat</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <a href="{{ route('surat-tugas.show', $p->suratTugas) }}" class="text-xs font-semibold text-[#166534] hover:underline">Surat</a>
                                    @if($p->laporanWasit)
                                        <a href="{{ route('match-summary.show', $p->laporanWasit) }}" class="text-xs font-semibold text-[#172B21] hover:underline">Laporan</a>
                                    @elseif($p->peran_wasit === 'Wasit Utama')
                                        <a href="{{ route('match-summary.create', ['penugasan_id' => $p->id]) }}" class="text-xs font-semibold text-[#16A34A] hover:underline">+ Buat Summary</a>
                                    @else
                                        <span class="text-[11px] text-[#64748B]">Diisi Wasit Utama</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-xs text-[#64748B]">Belum ada penugasan resmi yang diterbitkan untuk Anda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($laporanKhususSaya->isNotEmpty())
            <div class="aw-card overflow-hidden">
                <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#172B21]">Laporan Khusus Saya</h2>
                    <a href="{{ route('laporan-khusus.index') }}" class="text-xs font-semibold text-[#166534] hover:underline">Lihat Semua &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100 text-xs">
                    @foreach($laporanKhususSaya as $lk)
                        <div class="px-5 py-3 flex items-center justify-between">
                            <div>
                                <span class="font-semibold text-[#172B21]">{{ $lk->jenis_kejadian }}</span>
                                <span class="text-[#64748B] ml-2">{{ $lk->pertandingan->tajuk }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <x-status-badge :status="$lk->status_laporan" />
                                <a href="{{ route('laporan-khusus.show', $lk) }}" class="font-semibold text-[#166534] hover:underline">Detail</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endcan
</div>
@endsection
