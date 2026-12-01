@extends('layouts.app')

@section('title', 'Detail Surat Tugas')
@section('page-title', 'Detail Surat Tugas')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-medium">{{ $suratTugas->nomor_surat ?? 'Draft #' . $suratTugas->id }}</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="aw-panel p-4 sm:p-6">
        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4 pb-5 border-b border-[#E2E8F0]">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-base font-bold font-mono text-[#172B21]">{{ $suratTugas->nomor_surat ?? 'Draft #' . $suratTugas->id }}</h2>
                    <x-status-badge :status="$suratTugas->status_surat" />
                </div>
                <p class="text-sm font-semibold text-[#166534] mt-1">{{ $suratTugas->nama_pertandingan ?? $suratTugas->tujuan_penugasan }}</p>
                <p class="text-xs text-[#64748B] mt-1">
                    {{ $suratTugas->tempat_penugasan }} &middot;
                    {{ $suratTugas->tanggal_mulai?->format('d M Y') ?? '-' }} s/d {{ $suratTugas->tanggal_selesai?->format('d M Y') ?? '-' }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                @can('update', $suratTugas)
                    <a href="{{ route('surat-tugas.edit', $suratTugas) }}" class="btn-secondary">Ubah</a>
                @endcan

                @can('submit', $suratTugas)
                    <form method="POST" action="{{ route('surat-tugas.ajukan', $suratTugas) }}" onsubmit="return confirm('Ajukan surat tugas ini ke Ketua AWAPSI?')">
                        @csrf
                        <button type="submit" class="btn-primary">
                            {{ $suratTugas->status_surat === 'Perlu Revisi' ? 'Ajukan Ulang' : 'Ajukan ke Ketua' }}
                        </button>
                    </form>
                @endcan

                @can('publish', $suratTugas)
                    <form method="POST" action="{{ route('surat-tugas.terbitkan', $suratTugas) }}" onsubmit="return confirm('Terbitkan surat tugas resmi beserta PDF?')">
                        @csrf
                        <button type="submit" class="btn-emerald">Terbitkan Surat</button>
                    </form>
                @endcan

                @can('download', $suratTugas)
                    <a href="{{ route('surat-tugas.pdf', $suratTugas) }}" class="btn-primary">Unduh PDF</a>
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

        <dl class="divide-y divide-[#F1F5F9] text-xs">
            @if($suratTugas->dasar)
                <div class="py-3 grid grid-cols-1 sm:grid-cols-12 gap-2">
                    <dt class="sm:col-span-3 font-bold text-[#64748B]">DASAR</dt>
                    <dd class="sm:col-span-9 text-[#172B21] whitespace-pre-line">{{ $suratTugas->dasar }}</dd>
                </div>
            @endif
            @if($suratTugas->memperhatikan)
                <div class="py-3 grid grid-cols-1 sm:grid-cols-12 gap-2">
                    <dt class="sm:col-span-3 font-bold text-[#64748B]">MEMPERHATIKAN</dt>
                    <dd class="sm:col-span-9 text-[#172B21] whitespace-pre-line">{{ $suratTugas->memperhatikan }}</dd>
                </div>
            @endif
            <div class="py-3 grid grid-cols-1 sm:grid-cols-12 gap-2">
                <dt class="sm:col-span-3 font-bold text-[#64748B]">UNTUK</dt>
                <dd class="sm:col-span-9 text-[#172B21] whitespace-pre-line">{{ $suratTugas->tujuan_penugasan }}</dd>
            </div>
        </dl>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4 pt-4 border-t border-[#E2E8F0] text-xs">
            <div><span class="text-[#64748B] block">Pembuat</span><span class="font-semibold text-[#172B21]">{{ $suratTugas->pembuat?->name }}</span></div>
            <div><span class="text-[#64748B] block">Tanggal Penetapan</span><span class="font-semibold text-[#172B21]">{{ $suratTugas->tanggal_penetapan?->format('d M Y') ?? '-' }}</span></div>
            <div><span class="text-[#64748B] block">Tanggal Terbit</span><span class="font-semibold text-[#172B21]">{{ $suratTugas->tanggal_terbit?->format('d M Y') ?? '-' }}</span></div>
            <div><span class="text-[#64748B] block">Sekretaris</span><span class="font-semibold text-[#172B21]">{{ $suratTugas->nama_sekretaris ?? 'Ahmad Djohara' }}</span></div>
        </div>
    </div>

    <div class="aw-panel overflow-hidden">
        <div class="px-5 py-3.5 border-b border-[#E2E8F0]">
            <h3 class="text-sm font-bold text-[#172B21]">Daftar Wasit yang Ditugaskan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="aw-table">
                <thead>
                    <tr>
                        <th>Kegiatan</th>
                        <th>Tanggal &amp; Lokasi</th>
                        <th>Wasit</th>
                        <th>Jenjang</th>
                        <th>Peran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($suratTugas->penugasan as $p)
                        <tr>
                            <td class="font-medium text-[#172B21]">{{ $p->nama_kegiatan }}</td>
                            <td class="text-xs text-[#64748B]">{{ $p->tanggal_kegiatan }} &middot; {{ $p->lokasi_kegiatan }}</td>
                            <td class="font-semibold text-[#172B21]">{{ $p->wasit->user->name }}</td>
                            <td><x-status-badge :status="$p->wasit->jenjang" /></td>
                            <td>{{ $p->peran_wasit }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="aw-panel overflow-hidden">
        <div class="px-5 py-3.5 border-b border-[#E2E8F0]">
            <h3 class="text-sm font-bold text-[#172B21]">Riwayat Verifikasi Ketua</h3>
        </div>
        <div class="divide-y divide-[#F1F5F9]">
            @forelse($suratTugas->verifikasi as $v)
                <div class="px-5 py-3 text-xs">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <x-status-badge :status="$v->status_verifikasi" />
                            <span class="font-semibold text-[#172B21]">{{ $v->verifikator?->name }}</span>
                        </div>
                        <span class="font-mono text-[#64748B]">{{ $v->tanggal_verifikasi->format('d M Y H:i') }}</span>
                    </div>
                    @if($v->catatan)
                        <p class="mt-2 text-[#172B21] bg-[#F8FAF8] p-2.5 rounded border border-[#E2E8F0]">{{ $v->catatan }}</p>
                    @endif
                </div>
            @empty
                <div class="px-5 py-4 text-xs text-[#64748B]">Belum ada riwayat verifikasi.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
