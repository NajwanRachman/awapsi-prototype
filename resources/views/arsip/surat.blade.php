@extends('layouts.app')

@section('title', 'Arsip Surat Tugas')
@section('page-title', 'Arsip & Riwayat Surat Penugasan')

@section('breadcrumb')
    <span>/</span>
    <span class="text-slate-800">Arsip Surat Tugas</span>
@endsection

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('arsip.surat') }}" class="bg-white p-4 rounded-xl border border-[#E2E8F0] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <input type="text" name="nomor" value="{{ request('nomor') }}" placeholder="Nomor surat..." class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
            <option value="">Semua Status</option>
            @foreach(['Draft', 'Diajukan', 'Perlu Revisi', 'Disetujui', 'Terbit'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
            @endforeach
        </select>
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
        <select name="wasit_id" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
            <option value="">Semua Wasit</option>
            @foreach($wasitList as $w)
                <option value="{{ $w->id }}" @selected(request('wasit_id') == $w->id)>{{ $w->user->name }}</option>
            @endforeach
        </select>
        <select name="per_page" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-3 py-2 text-xs" title="Jumlah baris per halaman">
            @foreach([5, 10, 15, 25] as $pp)
                <option value="{{ $pp }}" @selected(($perPage ?? 10) === $pp)>{{ $pp }} / halaman</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 rounded-lg bg-[#14532D] text-white text-xs font-semibold cursor-pointer">Filter</button>
            <a href="{{ route('arsip.surat') }}" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-slate-600">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
                        <th class="px-4 py-3">Nomor Surat</th>
                        <th class="px-4 py-3">Nama Pertandingan</th>
                        <th class="px-4 py-3">Tanggal Pertandingan</th>
                        <th class="px-4 py-3">Nama Stadion</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($suratList as $surat)
                        @php
                            $tglPertandingan = '-';
                            if ($surat->tanggal_mulai && $surat->tanggal_selesai) {
                                $tglPertandingan = $surat->tanggal_mulai->isSameDay($surat->tanggal_selesai)
                                    ? $surat->tanggal_mulai->format('d M Y')
                                    : $surat->tanggal_mulai->format('d M Y') . ' – ' . $surat->tanggal_selesai->format('d M Y');
                            } elseif ($surat->tanggal_pembuatan) {
                                $tglPertandingan = $surat->tanggal_pembuatan->format('d M Y');
                            }
                        @endphp
                        <tr class="hover:bg-[#F8FAF8]">
                            <td class="px-4 py-3 text-xs font-bold text-[#172B21] whitespace-nowrap">{{ $surat->nomor_surat ?? 'Belum Bernomor' }}</td>
                            <td class="px-4 py-3 text-xs font-semibold text-[#172B21]">{{ $surat->nama_pertandingan ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600 whitespace-nowrap">{{ $tglPertandingan }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $surat->tempat_penugasan ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap"><x-status-badge :status="$surat->status_surat" /></td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('surat-tugas.show', $surat) }}" class="text-xs font-semibold text-[#166534] hover:underline">Detail</a>
                                @if($surat->status_surat === 'Terbit')
                                    <a href="{{ route('surat-tugas.pdf', $surat) }}" class="text-xs font-semibold text-emerald-600 hover:underline">Unduh PDF</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6"><x-empty-state title="Arsip tidak ditemukan" description="Tidak ada arsip surat tugas yang sesuai dengan filter." /></td></tr>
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
