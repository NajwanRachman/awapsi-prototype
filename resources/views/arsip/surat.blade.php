@extends('layouts.app')

@section('title', 'Arsip Surat Tugas')
@section('page-title', 'Arsip Surat Penugasan')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-medium">Arsip Surat Tugas</span>
@endsection

@section('content')
<div class="space-y-4">
    <form method="GET" action="{{ route('arsip.surat') }}" class="aw-panel p-3.5 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-2.5">
        <input type="text" name="nomor" value="{{ request('nomor') }}" placeholder="Nomor surat..." class="aw-input">
        <select name="status" class="aw-input">
            <option value="">Semua Status</option>
            @foreach(['Draft', 'Diajukan', 'Perlu Revisi', 'Disetujui', 'Terbit'] as $st)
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
        <select name="per_page" onchange="this.form.submit()" class="aw-input" title="Jumlah baris per halaman">
            @foreach([5, 10, 15, 25] as $pp)
                <option value="{{ $pp }}" @selected(($perPage ?? 10) === $pp)>{{ $pp }} / halaman</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary flex-1">Filter</button>
            <a href="{{ route('arsip.surat') }}" class="btn-secondary">Reset</a>
        </div>
    </form>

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
                            <td class="font-mono font-bold text-[#172B21] whitespace-nowrap">{{ $surat->nomor_surat ?? 'Belum Bernomor' }}</td>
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
                        <tr><td colspan="6"><x-empty-state title="Arsip tidak ditemukan" description="Tidak ada arsip surat tugas yang sesuai dengan filter." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($suratList->hasPages())
            <div class="px-4 py-3 border-t border-[#E2E8F0]">{{ $suratList->links() }}</div>
        @endif
    </div>
</div>
@endsection
