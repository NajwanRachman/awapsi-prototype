@extends('layouts.app')

@section('title', 'Pemeriksaan Surat Tugas')
@section('page-title', 'Pemeriksaan & Verifikasi Surat')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('verifikasi.index') }}" class="hover:text-[#111111]">Verifikasi Surat</a>
    <span>/</span>
    <span class="text-slate-800">Periksa</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-[#EAEAEA]  p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-lg font-bold text-[#111111]">{{ $suratTugas->tujuan_penugasan }}</h2>
                    <x-status-badge :status="$suratTugas->status_surat" />
                </div>
                <p class="text-xs text-[#787774] mt-1">{{ $suratTugas->tempat_penugasan }} &middot; Dibuat oleh {{ $suratTugas->pembuat?->name }}</p>
            </div>
        </div>

        <div class="mt-5 overflow-x-auto border border-[#EAEAEA] rounded-lg">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#FBFBFA] border-b border-[#EAEAEA] text-xs font-semibold text-slate-600">
                        <th class="px-4 py-2.5">Pertandingan</th>
                        <th class="px-4 py-2.5">Jadwal</th>
                        <th class="px-4 py-2.5">Wasit</th>
                        <th class="px-4 py-2.5">Jenjang</th>
                        <th class="px-4 py-2.5">Peran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($suratTugas->penugasan as $p)
                        <tr>
                            <td class="px-4 py-2.5 font-medium text-[#111111]">{{ $p->nama_kegiatan }}</td>
                            <td class="px-4 py-2.5 text-xs text-slate-600">{{ $p->tanggal_kegiatan }}</td>
                            <td class="px-4 py-2.5 text-xs font-semibold text-slate-800">{{ $p->wasit->user->name }}</td>
                            <td class="px-4 py-2.5"><x-status-badge :status="$p->wasit->jenjang" /></td>
                            <td class="px-4 py-2.5 text-xs">{{ $p->peran_wasit }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @can('verify', $suratTugas)
            <form method="POST" action="{{ route('verifikasi.proses', $suratTugas) }}" class="mt-6 pt-5 border-t border-[#EAEAEA] space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Verifikasi / Alasan Revisi (Wajib diisi jika dikembalikan untuk revisi)</label>
                    <textarea name="catatan" rows="3" placeholder="Tuliskan catatan pemeriksaan atau alasan revisi untuk Manager..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('catatan') }}</textarea>
                </div>
                <div class="flex flex-wrap gap-3 justify-end">
                    <button type="submit" name="keputusan" value="Perlu Revisi" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">
                        Kembalikan untuk Revisi
                    </button>
                    <button type="submit" name="keputusan" value="Disetujui" class="px-5 py-2 rounded-lg bg-[#111111] hover:bg-[#333333] text-white text-xs font-semibold cursor-pointer">
                        Setujui Surat Tugas
                    </button>
                </div>
            </form>
        @endcan
    </div>
</div>
@endsection
