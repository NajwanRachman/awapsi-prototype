@extends('layouts.app')

@section('title', 'Match Summary Saya')
@section('page-title', 'Match Summary Penugasan Saya')

@section('breadcrumb')
    <span>/</span>
    <span class="text-slate-800">Match Summary</span>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
    <div class="px-5 py-4 border-b border-[#E2E8F0]">
        <h2 class="text-sm font-bold text-[#172B21]">Pertandingan yang Menjadi Tanggung Jawab Anda (Wasit Utama)</h2>
        <p class="text-xs text-[#64748B]">Hanya penugasan sebagai Wasit Utama pada surat tugas resmi yang membuat Match Summary.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
                    <th class="px-4 py-3">Pertandingan</th>
                    <th class="px-4 py-3">Jadwal &amp; Stadion</th>
                    <th class="px-4 py-3">Peran</th>
                    <th class="px-4 py-3">Status Summary</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($penugasanList as $p)
                    <tr class="hover:bg-[#F8FAF8]">
                        <td class="px-4 py-3">
                            <div class="font-semibold text-[#172B21]">{{ $p->pertandingan->tajuk }}</div>
                            <div class="text-xs text-[#64748B]">{{ $p->suratTugas->nomor_surat }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ $p->pertandingan->tanggal_pertandingan->format('d M Y') }} &middot; {{ $p->pertandingan->stadion->nama_stadion }}
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-700">{{ $p->peran_wasit }}</td>
                        <td class="px-4 py-3">
                            @if($p->laporanWasit)
                                <x-status-badge :status="$p->laporanWasit->status_laporan" />
                            @else
                                <span class="text-xs text-slate-400">Belum dibuat</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            @if($p->laporanWasit)
                                <a href="{{ route('match-summary.show', $p->laporanWasit) }}" class="text-xs font-semibold text-[#166534] hover:underline">Detail</a>
                                @if($p->laporanWasit->bisaDiubahWasit())
                                    <a href="{{ route('match-summary.edit', $p->laporanWasit) }}" class="text-xs font-semibold text-amber-600 hover:underline">Ubah</a>
                                @endif
                            @else
                                <a href="{{ route('match-summary.create', ['penugasan_id' => $p->id]) }}" class="px-3 py-1.5 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-xs font-semibold">Buat Summary</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6"><x-empty-state title="Belum ada penugasan" description="Anda belum memiliki penugasan pada surat tugas resmi." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($penugasanList->hasPages())
        <div class="px-4 py-3 border-t border-[#E2E8F0]">{{ $penugasanList->links() }}</div>
    @endif
</div>
@endsection
