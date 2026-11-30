@extends('layouts.app')

@section('title', 'Detail Surat Tugas')
@section('page-title', 'Detail Surat Tugas')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#111111] font-semibold">{{ $suratTugas->nomor_surat ?? 'Draft #' . $suratTugas->id }}</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="aw-card p-6">
        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-lg font-extrabold text-[#111111]">{{ $suratTugas->nomor_surat ?? 'Surat Tugas (Belum Bernomor)' }}</h2>
                    <x-status-badge :status="$suratTugas->status_surat" />
                </div>
                <p class="text-sm font-semibold text-[#111111] mt-1">{{ $suratTugas->nama_pertandingan ?? $suratTugas->tujuan_penugasan }}</p>
                <p class="text-xs text-[#787774] mt-1">
                    Tempat: {{ $suratTugas->tempat_penugasan }} &middot;
                    Rentang Tanggal: {{ $suratTugas->tanggal_mulai?->format('d M Y') ?? '-' }} s/d {{ $suratTugas->tanggal_selesai?->format('d M Y') ?? '-' }} &middot;
                    Dibuat oleh {{ $suratTugas->pembuat?->name }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                @can('update', $suratTugas)
                    <a href="{{ route('surat-tugas.edit', $suratTugas) }}" class="btn-secondary">Ubah / Revisi</a>
                @endcan

                @can('submit', $suratTugas)
                    <form method="POST" action="{{ route('surat-tugas.ajukan', $suratTugas) }}" onsubmit="return confirm('Ajukan surat tugas ini ke Ketua AWAPSI untuk verifikasi?')">
                        @csrf
                        <button type="submit" class="btn-primary">
                            {{ $suratTugas->status_surat === 'Perlu Revisi' ? 'Ajukan Ulang ke Ketua' : 'Ajukan ke Ketua' }}
                        </button>
                    </form>
                @endcan

                @can('publish', $suratTugas)
                    <form method="POST" action="{{ route('surat-tugas.terbitkan', $suratTugas) }}" onsubmit="return confirm('Terbitkan surat tugas resmi beserta nomor surat dan PDF?')">
                        @csrf
                        <button type="submit" class="btn-emerald">Terbitkan Surat Resmi</button>
                    </form>
                @endcan

                @can('download', $suratTugas)
                    <a href="{{ route('surat-tugas.pdf', $suratTugas) }}" class="btn-primary">Unduh PDF Resmi</a>
                @endcan

                @can('delete', $suratTugas)
                    <form method="POST" action="{{ route('surat-tugas.destroy', $suratTugas) }}" onsubmit="return confirm('Hapus draft surat tugas ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Hapus Draft</button>
                    </form>
                @endcan
            </div>
        </div>

        <div class="mt-5 pt-4 border-t border-[#EAEAEA] space-y-3 text-xs">
            @if($suratTugas->dasar)
                <div><span class="font-bold text-[#787774] uppercase">Dasar:</span><p class="text-[#111111] mt-0.5 whitespace-pre-line">{{ $suratTugas->dasar }}</p></div>
            @endif
            @if($suratTugas->memperhatikan)
                <div><span class="font-bold text-[#787774] uppercase">Memperhatikan:</span><p class="text-[#111111] mt-0.5 whitespace-pre-line">{{ $suratTugas->memperhatikan }}</p></div>
            @endif
            <div><span class="font-bold text-[#787774] uppercase">Untuk:</span><p class="text-[#111111] mt-0.5 whitespace-pre-line">{{ $suratTugas->tujuan_penugasan }}</p></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-5 pt-4 border-t border-[#EAEAEA] text-xs">
            <div><span class="text-[#787774] block">Tanggal Penetapan</span><span class="font-semibold text-[#111111]">{{ $suratTugas->tanggal_penetapan?->format('d M Y') ?? '-' }}</span></div>
            <div><span class="text-[#787774] block">Tanggal Terbit</span><span class="font-semibold text-[#111111]">{{ $suratTugas->tanggal_terbit?->format('d M Y') ?? '-' }}</span></div>
            <div><span class="text-[#787774] block">Sekretaris Penandatangan</span><span class="font-semibold text-[#111111]">{{ $suratTugas->nama_sekretaris ?? 'Ahmad Djohara' }}</span></div>
        </div>
    </div>

    <div class="aw-card overflow-hidden">
        <div class="px-5 py-4 border-b border-[#EAEAEA]">
            <h3 class="text-sm font-bold text-[#111111]">Susunan Perangkat Pertandingan yang Ditugaskan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#FBFBFA] border-b border-[#EAEAEA] text-xs font-semibold text-slate-600">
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
                            <td class="px-4 py-3 font-medium text-[#111111]">{{ $p->nama_kegiatan }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">
                                {{ $p->tanggal_kegiatan }}<br>
                                <span class="text-slate-400">{{ $p->lokasi_kegiatan }}</span>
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

    <div class="aw-card overflow-hidden">
        <div class="px-5 py-4 border-b border-[#EAEAEA]">
            <h3 class="text-sm font-bold text-[#111111]">Riwayat Verifikasi Ketua</h3>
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
                        <p class="mt-2 text-slate-600 bg-[#FBFBFA] p-2.5 rounded-lg border border-[#EAEAEA]">{{ $v->catatan }}</p>
                    @endif
                </div>
            @empty
                <div class="p-5 text-xs text-[#787774]">Belum ada riwayat verifikasi.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
