@extends('layouts.app')

@section('title', 'Detail Surat Tugas')
@section('page-title', 'Detail Surat Tugas')

@section('breadcrumb')
    <span>/</span>
    <span class="text-slate-800">{{ $suratTugas->nomor_surat ?? 'Draft #' . $suratTugas->id }}</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs p-6">
        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="text-lg font-bold text-[#172B21]">{{ $suratTugas->nomor_surat ?? 'Surat Tugas (Belum Bernomor)' }}</h2>
                    <x-status-badge :status="$suratTugas->status_surat" />
                </div>
                <p class="text-sm text-slate-700 mt-1">{{ $suratTugas->tujuan_penugasan }}</p>
                <p class="text-xs text-[#64748B] mt-1">
                    Tempat: {{ $suratTugas->tempat_penugasan }} &middot; Dibuat oleh {{ $suratTugas->pembuat?->name }} ({{ $suratTugas->tanggal_pembuatan->format('d M Y') }})
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                @can('update', $suratTugas)
                    <a href="{{ route('surat-tugas.edit', $suratTugas) }}" class="px-3.5 py-2 rounded-lg border border-slate-300 hover:bg-[#F8FAF8] text-xs font-semibold text-slate-700">Ubah / Revisi</a>
                @endcan

                @can('submit', $suratTugas)
                    <form method="POST" action="{{ route('surat-tugas.ajukan', $suratTugas) }}" onsubmit="return confirm('Ajukan surat tugas ini ke Ketua AWAPSI untuk verifikasi?')">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-xs font-semibold cursor-pointer">
                            {{ $suratTugas->status_surat === 'Perlu Revisi' ? 'Ajukan Ulang ke Ketua' : 'Ajukan ke Ketua' }}
                        </button>
                    </form>
                @endcan

                @can('publish', $suratTugas)
                    <form method="POST" action="{{ route('surat-tugas.terbitkan', $suratTugas) }}" onsubmit="return confirm('Terbitkan surat tugas resmi beserta nomor surat dan PDF?')">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">
                            Terbitkan Surat Resmi
                        </button>
                    </form>
                @endcan

                @can('download', $suratTugas)
                    <a href="{{ route('surat-tugas.pdf', $suratTugas) }}" class="px-4 py-2 rounded-lg bg-[#14532D] hover:bg-[#166534] text-white text-xs font-semibold">
                        Unduh PDF Resmi
                    </a>
                @endcan

                @can('delete', $suratTugas)
                    <form method="POST" action="{{ route('surat-tugas.destroy', $suratTugas) }}" onsubmit="return confirm('Hapus draft surat tugas ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3.5 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">Hapus Draft</button>
                    </form>
                @endcan
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-5 pt-4 border-t border-slate-100 text-xs">
            <div><span class="text-slate-400 block">Tanggal Penetapan</span><span class="font-semibold text-slate-800">{{ $suratTugas->tanggal_penetapan?->format('d M Y') ?? '-' }}</span></div>
            <div><span class="text-slate-400 block">Tanggal Terbit</span><span class="font-semibold text-slate-800">{{ $suratTugas->tanggal_terbit?->format('d M Y') ?? '-' }}</span></div>
            <div><span class="text-slate-400 block">Pengesahan Ketua</span><span class="font-semibold text-slate-800">{{ $suratTugas->nama_penandatangan ?? '-' }}</span></div>
        </div>
    </div>

    {{-- Daftar Penugasan --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E2E8F0]">
            <h3 class="text-sm font-bold text-[#172B21]">Susunan Perangkat Pertandingan yang Ditugaskan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
                        <th class="px-4 py-3">Pertandingan</th>
                        <th class="px-4 py-3">Jadwal &amp; Stadion</th>
                        <th class="px-4 py-3">Wasit</th>
                        <th class="px-4 py-3">Jenjang</th>
                        <th class="px-4 py-3">Peran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($suratTugas->penugasan as $p)
                        <tr>
                            <td class="px-4 py-3 font-medium text-[#172B21]">{{ $p->pertandingan->tajuk }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">
                                {{ $p->pertandingan->tanggal_pertandingan->format('d M Y') }} ({{ substr($p->pertandingan->jam_kick_off, 0, 5) }})<br>
                                <span class="text-slate-400">{{ $p->pertandingan->stadion->nama_stadion }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs font-semibold text-slate-800">{{ $p->wasit->user->name }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$p->wasit->jenjang" /></td>
                            <td class="px-4 py-3 text-xs text-slate-700">{{ $p->peran_wasit }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Riwayat Verifikasi --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E2E8F0]">
            <h3 class="text-sm font-bold text-[#172B21]">Riwayat Verifikasi Ketua</h3>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($suratTugas->verifikasi as $v)
                <div class="p-4 text-xs">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <x-status-badge :status="$v->status_verifikasi" />
                            <span class="font-semibold text-slate-800">{{ $v->verifikator?->name }}</span>
                        </div>
                        <span class="text-slate-400">{{ $v->tanggal_verifikasi->format('d M Y H:i') }}</span>
                    </div>
                    @if($v->catatan)
                        <p class="mt-2 text-slate-600 bg-[#F8FAF8] p-2.5 rounded-lg border border-[#E2E8F0]">{{ $v->catatan }}</p>
                    @endif
                </div>
            @empty
                <div class="p-5 text-xs text-[#64748B]">Belum ada riwayat verifikasi.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
