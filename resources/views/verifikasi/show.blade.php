@extends('layouts.app')

@section('title', 'Pemeriksaan Surat Tugas')
@section('page-title', 'Pemeriksaan Surat Tugas')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('verifikasi.index') }}" class="hover:text-[#166534]">Verifikasi Surat</a>
    <span>/</span>
    <span class="text-[#172B21] font-medium">Periksa</span>
@endsection

@section('content')
<div class="aw-panel p-4 sm:p-6 space-y-6">
    <div class="pb-4 border-b border-[#E2E8F0] flex flex-wrap items-start justify-between gap-3">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-base font-bold text-[#172B21]">{{ $suratTugas->nama_pertandingan ?? $suratTugas->tujuan_penugasan }}</h2>
                <x-status-badge :status="$suratTugas->status_surat" />
            </div>
            <p class="text-xs text-[#64748B] mt-1">
                {{ $suratTugas->tempat_penugasan }} &middot;
                {{ $suratTugas->tanggal_mulai?->format('d M Y') ?? '-' }} s/d {{ $suratTugas->tanggal_selesai?->format('d M Y') ?? '-' }} &middot;
                Diajukan oleh {{ $suratTugas->pembuat?->name }}
            </p>
        </div>
    </div>

    @if($suratTugas->dasar || $suratTugas->memperhatikan)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs bg-[#F8FAF8] p-4 rounded border border-[#E2E8F0]">
            @if($suratTugas->dasar)
                <div><span class="font-bold text-[#64748B] block mb-1">DASAR</span><p class="text-[#172B21] whitespace-pre-line">{{ $suratTugas->dasar }}</p></div>
            @endif
            @if($suratTugas->memperhatikan)
                <div><span class="font-bold text-[#64748B] block mb-1">MEMPERHATIKAN</span><p class="text-[#172B21] whitespace-pre-line">{{ $suratTugas->memperhatikan }}</p></div>
            @endif
            <div class="md:col-span-2 pt-2 border-t border-[#E2E8F0]">
                <span class="font-bold text-[#64748B] block mb-1">UNTUK</span>
                <p class="text-[#172B21] whitespace-pre-line">{{ $suratTugas->tujuan_penugasan }}</p>
            </div>
        </div>
    @endif

    <div class="overflow-x-auto border border-[#E2E8F0] rounded">
        <table class="aw-table">
            <thead>
                <tr>
                    <th>Kegiatan</th>
                    <th>Tanggal</th>
                    <th>Wasit</th>
                    <th>Jenjang</th>
                    <th>Peran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($suratTugas->penugasan as $p)
                    <tr>
                        <td class="font-medium text-[#172B21]">{{ $p->nama_kegiatan }}</td>
                        <td class="text-xs text-[#64748B]">{{ $p->tanggal_kegiatan }}</td>
                        <td class="font-semibold text-[#172B21]">{{ $p->wasit->user->name }}</td>
                        <td><x-status-badge :status="$p->wasit->jenjang" /></td>
                        <td>{{ $p->peran_wasit }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @can('verify', $suratTugas)
        <form method="POST" action="{{ route('verifikasi.proses', $suratTugas) }}" class="pt-5 border-t border-[#E2E8F0] space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#172B21] mb-1">Catatan Verifikasi (Wajib diisi jika dikembalikan untuk revisi)</label>
                <textarea name="catatan" rows="3" placeholder="Tuliskan catatan pemeriksaan atau alasan revisi..." class="aw-input">{{ old('catatan') }}</textarea>
            </div>
            <div class="flex flex-col-reverse sm:flex-row sm:flex-wrap gap-2 sm:justify-end">
                <button type="submit" name="keputusan" value="Perlu Revisi" class="btn-danger w-full sm:w-auto">
                    Kembalikan untuk Revisi
                </button>
                <button type="submit" name="keputusan" value="Disetujui" class="btn-emerald w-full sm:w-auto">
                    Setujui Surat Tugas
                </button>
            </div>
        </form>
    @endcan
</div>
@endsection
