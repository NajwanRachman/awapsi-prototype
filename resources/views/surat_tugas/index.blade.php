@extends('layouts.app')

@section('title', auth()->user()->isWasit() ? 'Surat Tugas Saya' : 'Operasional Penugasan Wasit')
@section('page-title', auth()->user()->isWasit() ? 'Surat Tugas Saya' : 'Operasional Surat Penugasan')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-semibold">{{ auth()->user()->isWasit() ? 'Surat Tugas Saya' : 'Surat Penugasan' }}</span>
@endsection

@section('content')
<div class="space-y-6">
    @can('manager-only')
        {{-- Header & Aksi Utama --}}
        <div class="aw-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-l-4 border-l-[#166534]">
            <div>
                <h2 class="text-base font-extrabold text-[#172B21]">Workspace Alur Kerja Surat Penugasan</h2>
                <p class="text-xs text-[#64748B]">Fokus pada surat yang membutuhkan tindakan Anda (Revisi, Terbitkan, Draft) serta pantauan beban tugas wasit.</p>
            </div>
            <div class="flex flex-wrap gap-2 shrink-0">
                <a href="{{ route('arsip.surat') }}" class="btn-secondary">Lihat Semua Arsip &rarr;</a>
                <a href="{{ route('surat-tugas.create') }}" class="btn-primary">+ Buat Surat Penugasan</a>
            </div>
        </div>

        {{-- 4 Kartu Pipeline Aktif --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card title="Perlu Revisi" :value="$pipelineCounts['Perlu Revisi']" subtitle="Catatan dari Ketua" accent="rose" />
            <x-stat-card title="Siap Terbit" :value="$pipelineCounts['Disetujui']" subtitle="Sudah disetujui Ketua" accent="emerald" />
            <x-stat-card title="Draft" :value="$pipelineCounts['Draft']" subtitle="Belum diajukan" accent="navy" />
            <x-stat-card title="Menunggu Ketua" :value="$pipelineCounts['Diajukan']" subtitle="Sedang diverifikasi" accent="gold" />
        </div>

        {{-- Daftar Surat Aktif yang Memerlukan Tindak Lanjut --}}
        <div class="aw-card overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#172B21]">Surat Dalam Proses (Belum Terbit)</h3>
                    <p class="text-xs text-[#64748B]">Diurutkan berdasarkan prioritas tindak lanjut Manager.</p>
                </div>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($suratAktif as $surat)
                    <div class="p-4 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-[#F8FAF8] transition">
                        <div class="min-w-0 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-status-badge :status="$surat->status_surat" />
                                <span class="text-sm font-bold text-[#172B21]">{{ $surat->nama_pertandingan ?? 'Draft #' . $surat->id }}</span>
                            </div>
                            <p class="text-xs text-[#64748B]">
                                {{ $surat->tempat_penugasan }} &middot;
                                {{ $surat->tanggal_mulai?->format('d M Y') ?? '-' }} s/d {{ $surat->tanggal_selesai?->format('d M Y') ?? '-' }} &middot;
                                {{ $surat->penugasan_count }} wasit
                            </p>
                            @if($surat->status_surat === 'Perlu Revisi' && $surat->verifikasi->isNotEmpty())
                                <p class="text-xs text-rose-700 bg-rose-50 border border-rose-200 rounded-lg px-2.5 py-1.5 mt-1">
                                    <strong>Catatan Ketua:</strong> {{ $surat->verifikasi->first()->catatan }}
                                </p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <a href="{{ route('surat-tugas.show', $surat) }}" class="btn-secondary">Detail</a>
                            @if($surat->bisaDiubah())
                                <a href="{{ route('surat-tugas.edit', $surat) }}" class="btn-secondary">Ubah</a>
                            @endif
                            @if($surat->bisaDiajukan())
                                <form method="POST" action="{{ route('surat-tugas.ajukan', $surat) }}" onsubmit="return confirm('Ajukan surat ini ke Ketua AWAPSI?')">
                                    @csrf
                                    <button type="submit" class="btn-primary">Ajukan</button>
                                </form>
                            @endif
                            @if($surat->bisaDiterbitkan())
                                <form method="POST" action="{{ route('surat-tugas.terbitkan', $surat) }}" onsubmit="return confirm('Terbitkan surat tugas resmi?')">
                                    @csrf
                                    <button type="submit" class="btn-emerald">Terbitkan</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-6"><x-empty-state title="Semua surat sudah terbit" description="Tidak ada surat Draft, Perlu Revisi, atau menunggu penerbitan saat ini." /></div>
                @endforelse
            </div>
        </div>

        {{-- Hasil Olah Data: Rekap Beban Penugasan Wasit --}}
        <div class="aw-card overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E2E8F0]">
                <h3 class="text-sm font-bold text-[#172B21]">Rekap Beban Penugasan Wasit (Data Aktual)</h3>
                <p class="text-xs text-[#64748B]">Ringkasan distribusi tugas setiap wasit aktif sebagai pertimbangan pemerataan penugasan.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
                            <th class="px-4 py-3">Nama Wasit</th>
                            <th class="px-4 py-3">Jenjang</th>
                            <th class="px-4 py-3">Ketersediaan Master</th>
                            <th class="px-4 py-3 text-center">Wasit Utama</th>
                            <th class="px-4 py-3 text-center">Asisten Wasit</th>
                            <th class="px-4 py-3 text-center">Cadangan</th>
                            <th class="px-4 py-3 text-center">Total Terbit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($rekapBebanWasit as $row)
                            <tr class="hover:bg-[#F8FAF8]">
                                <td class="px-4 py-3 font-semibold text-[#172B21]">{{ $row['wasit']->user->name }}</td>
                                <td class="px-4 py-3"><x-status-badge :status="$row['wasit']->jenjang" /></td>
                                <td class="px-4 py-3"><x-status-badge :status="$row['wasit']->status_ketersediaan" /></td>
                                <td class="px-4 py-3 text-center font-semibold text-[#172B21]">{{ $row['wasit_utama'] }}</td>
                                <td class="px-4 py-3 text-center font-semibold text-[#172B21]">{{ $row['asisten'] }}</td>
                                <td class="px-4 py-3 text-center font-semibold text-[#172B21]">{{ $row['cadangan'] }}</td>
                                <td class="px-4 py-3 text-center font-bold text-[#166534]">{{ $row['total_terbit'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endcan

    @can('wasit-only')
        <div class="aw-card p-4 border-l-4 border-l-[#166534]">
            <h2 class="text-sm font-bold text-[#172B21]">Daftar Surat Tugas Resmi (Status Terbit)</h2>
            <p class="text-xs text-[#64748B]">Hanya menampilkan surat tugas resmi yang mencantumkan nama Anda (BR-11).</p>
        </div>

        <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
                            <th class="px-4 py-3">No. Surat / Tanggal</th>
                            <th class="px-4 py-3">Nama Pertandingan &amp; Lokasi</th>
                            <th class="px-4 py-3">Peran Anda</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($suratList as $surat)
                            <tr class="hover:bg-[#F8FAF8]">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="text-xs font-bold text-[#172B21]">{{ $surat->nomor_surat }}</div>
                                    <div class="text-[11px] text-[#64748B]">Terbit: {{ $surat->tanggal_terbit?->format('d M Y') ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-[#172B21]">{{ $surat->nama_pertandingan ?? '-' }}</div>
                                    <div class="text-xs text-[#64748B]">{{ $surat->tempat_penugasan }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">
                                    <div class="space-y-1">
                                        @foreach($surat->penugasan as $p)
                                            <div>
                                                <span class="font-semibold text-[#172B21]">{{ $p->peran_wasit }}</span>
                                                <span class="text-[#64748B]">({{ $p->tanggal_kegiatan }})</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('surat-tugas.show', $surat) }}" class="text-xs font-semibold text-[#166534] hover:underline">Detail</a>
                                    <a href="{{ route('surat-tugas.pdf', $surat) }}" class="text-xs font-semibold text-emerald-600 hover:underline">Unduh PDF</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6"><x-empty-state title="Belum ada surat tugas" description="Anda belum memiliki surat tugas resmi berstatus Terbit." /></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($suratList->hasPages())
                <div class="px-4 py-3 border-t border-[#E2E8F0]">{{ $suratList->links() }}</div>
            @endif
        </div>
    @endcan
</div>
@endsection
