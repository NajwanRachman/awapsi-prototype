@extends('layouts.app')

@section('title', 'Surat Tugas Saya')
@section('page-title', 'Surat Tugas Saya')

@section('breadcrumb')
    <span>/</span>
    <span class="text-slate-800">Surat Tugas Saya</span>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="px-5 py-4 border-b border-[#E2E8F0]">
        <h2 class="text-sm font-bold text-[#172B21]">Daftar Surat Tugas Resmi (Status Terbit)</h2>
        <p class="text-xs text-[#64748B]">Hanya menampilkan surat tugas resmi yang mencantumkan nama Anda (BR-11).</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
                    <th class="px-4 py-3">Nomor Surat</th>
                    <th class="px-4 py-3">Tujuan Penugasan</th>
                    <th class="px-4 py-3">Pertandingan &amp; Peran Anda</th>
                    <th class="px-4 py-3">Tanggal Terbit</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($suratList as $surat)
                    <tr class="hover:bg-[#F8FAF8]">
                        <td class="px-4 py-3 text-xs font-bold text-[#172B21]">{{ $surat->nomor_surat }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-[#172B21]">{{ $surat->tujuan_penugasan }}</div>
                            <div class="text-xs text-[#64748B]">{{ $surat->tempat_penugasan }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs space-y-1">
                            @foreach($surat->penugasan as $p)
                                <div>
                                    <span class="font-semibold text-slate-800">{{ $p->pertandingan->tajuk }}</span>
                                    <span class="text-[#64748B]">({{ $p->peran_wasit }} &middot; {{ $p->pertandingan->tanggal_pertandingan->format('d M Y') }})</span>
                                </div>
                            @endforeach
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $surat->tanggal_terbit?->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('surat-tugas.show', $surat) }}" class="text-xs font-semibold text-[#166534] hover:underline">Detail</a>
                            <a href="{{ route('surat-tugas.pdf', $surat) }}" class="text-xs font-semibold text-emerald-600 hover:underline">Unduh PDF</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6"><x-empty-state title="Belum ada surat tugas" description="Anda belum memiliki surat tugas resmi berstatus Terbit." /></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($suratList->hasPages())
        <div class="px-4 py-3 border-t border-[#E2E8F0]">{{ $suratList->links() }}</div>
    @endif
</div>
@endsection
