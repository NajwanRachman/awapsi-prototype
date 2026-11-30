@extends('layouts.app')

@section('title', 'Daftar Match Summary')
@section('page-title', 'Daftar Match Summary')

@section('breadcrumb')
    <span>/</span>
    <span class="text-slate-800">Match Summary</span>
@endsection

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('match-summary.index') }}" class="bg-white p-4 rounded-xl border border-[#E2E8F0] flex flex-wrap gap-3 items-center">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
            <option value="">Semua Status</option>
            @foreach(['Draft', 'Terkirim', 'Perlu Revisi', 'Terdokumentasi'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-[#14532D] hover:bg-[#166534] text-white text-xs font-semibold cursor-pointer">Filter</button>
        <a href="{{ route('match-summary.index') }}" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-slate-600">Reset</a>
    </form>

    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
                        <th class="px-4 py-3">Pertandingan</th>
                        <th class="px-4 py-3">Skor Akhir</th>
                        <th class="px-4 py-3">Wasit Pelapor</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($laporanList as $l)
                        <tr class="hover:bg-[#F8FAF8]">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-[#172B21]">{{ $l->pertandingan->tajuk }}</div>
                                <div class="text-xs text-[#64748B]">{{ $l->pertandingan->tanggal_pertandingan->format('d M Y') }} &middot; {{ $l->pertandingan->stadion->nama_stadion }}</div>
                            </td>
                            <td class="px-4 py-3 font-bold text-slate-800">{{ $l->skor_akhir_a }} - {{ $l->skor_akhir_b }}</td>
                            <td class="px-4 py-3 text-xs text-slate-700">{{ $l->wasit->user->name }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$l->status_laporan" /></td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('match-summary.show', $l) }}" class="text-xs font-semibold text-[#166534] hover:underline">Detail &amp; Tinjau</a>
                                @if($l->status_laporan === 'Terdokumentasi')
                                    <a href="{{ route('match-summary.pdf', $l) }}" class="text-xs font-semibold text-emerald-600 hover:underline">PDF</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-6"><x-empty-state title="Belum ada Match Summary" description="Belum ada laporan hasil pertandingan yang masuk." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($laporanList->hasPages())
            <div class="px-4 py-3 border-t border-[#E2E8F0]">{{ $laporanList->links() }}</div>
        @endif
    </div>
</div>
@endsection
