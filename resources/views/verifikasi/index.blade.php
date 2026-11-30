@extends('layouts.app')

@section('title', 'Verifikasi Surat Tugas')
@section('page-title', 'Verifikasi Pengajuan Surat Tugas')

@section('breadcrumb')
    <span>/</span>
    <span class="text-slate-800">Verifikasi Surat</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E2E8F0]">
            <h2 class="text-sm font-bold text-[#172B21]">Menunggu Verifikasi Ketua AWAPSI</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Tujuan &amp; Tempat</th>
                        <th class="px-4 py-3">Pembuat</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($suratMenunggu as $surat)
                        <tr class="hover:bg-[#F8FAF8]">
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $surat->tanggal_pembuatan->format('d M Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-[#172B21]">{{ $surat->tujuan_penugasan }}</div>
                                <div class="text-xs text-[#64748B]">{{ $surat->tempat_penugasan }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-700">{{ $surat->pembuat?->name }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$surat->status_surat" /></td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('verifikasi.show', $surat) }}" class="px-3 py-1.5 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-xs font-semibold">Periksa Surat</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-6"><x-empty-state title="Tidak ada pengajuan menunggu" description="Seluruh pengajuan surat tugas telah diperiksa." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($suratMenunggu->hasPages())
            <div class="px-4 py-3 border-t border-[#E2E8F0]">{{ $suratMenunggu->links() }}</div>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E2E8F0]">
            <h2 class="text-sm font-bold text-[#172B21]">Riwayat Keputusan Verifikasi Terbaru</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach($riwayatVerifikasi as $s)
                <div class="px-5 py-3 flex items-center justify-between text-xs">
                    <div>
                        <span class="font-semibold text-[#172B21]">{{ $s->tujuan_penugasan }}</span>
                        <span class="text-slate-400 ml-2">{{ $s->nomor_surat ?? '' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-status-badge :status="$s->status_surat" />
                        <a href="{{ route('verifikasi.show', $s) }}" class="font-semibold text-[#166534] hover:underline">Lihat</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
