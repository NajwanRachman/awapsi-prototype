@extends('layouts.app')

@section('title', 'Profil Wasit — ' . $wasit->user->name)
@section('page-title', 'Profil Wasit')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('wasit.index') }}" class="hover:text-[#166534]">Data Wasit</a>
    <span>/</span>
    <span class="text-[#172B21] font-medium">{{ $wasit->user->name }}</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="aw-panel p-6">
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-4 pb-5 border-b border-[#E2E8F0]">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg font-bold text-[#172B21]">{{ $wasit->user->name }}</h2>
                    <x-status-badge :status="$wasit->jenjang" />
                    <x-status-badge :status="$wasit->status_ketersediaan" />
                    <x-status-badge :status="$wasit->user->status_akun" />
                </div>
                <p class="text-xs text-[#64748B] mt-1">{{ $wasit->user->email }} &middot; Lisensi: <span class="font-mono text-[#172B21]">{{ $wasit->nomor_lisensi }}</span></p>
            </div>

            @can('update', $wasit)
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('wasit.edit', $wasit) }}" class="btn-primary">Edit Profil</a>

                    <form method="POST" action="{{ route('wasit.toggle-status', $wasit) }}" onsubmit="return confirm('Ubah status akun wasit ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-secondary">
                            {{ $wasit->user->isAktif() ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                        </button>
                    </form>

                    @if(!$wasit->pernahDitugaskan())
                        <form method="POST" action="{{ route('wasit.destroy', $wasit) }}" onsubmit="return confirm('Hapus permanen data wasit ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">Hapus</button>
                        </form>
                    @endif
                </div>
            @endcan
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 py-5 text-xs">
            <div>
                <dt class="text-[#64748B]">No. Telepon</dt>
                <dd class="font-semibold text-[#172B21] mt-0.5">{{ $wasit->no_telepon ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-[#64748B]">Tanggal Lahir</dt>
                <dd class="font-semibold text-[#172B21] mt-0.5">{{ $wasit->tanggal_lahir?->format('d M Y') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-[#64748B]">Catatan Ketersediaan</dt>
                <dd class="font-semibold text-[#172B21] mt-0.5">{{ $wasit->catatan_ketersediaan ?? '-' }}</dd>
            </div>
            <div class="sm:col-span-3">
                <dt class="text-[#64748B]">Alamat</dt>
                <dd class="font-semibold text-[#172B21] mt-0.5">{{ $wasit->alamat ?? '-' }}</dd>
            </div>
        </dl>

        @can('updateKetersediaan', $wasit)
            <form method="POST" action="{{ route('wasit.ketersediaan', $wasit) }}" class="pt-5 border-t border-[#E2E8F0] flex flex-col sm:flex-row gap-3 items-end">
                @csrf
                @method('PATCH')
                <div class="w-full sm:w-48">
                    <label class="block text-xs font-semibold text-[#172B21] mb-1">Status Ketersediaan</label>
                    <select name="status_ketersediaan" class="aw-input">
                        <option value="tersedia" @selected($wasit->status_ketersediaan === 'tersedia')>Tersedia</option>
                        <option value="berhalangan" @selected($wasit->status_ketersediaan === 'berhalangan')>Berhalangan</option>
                    </select>
                </div>
                <div class="flex-1 w-full">
                    <label class="block text-xs font-semibold text-[#172B21] mb-1">Catatan</label>
                    <input type="text" name="catatan_ketersediaan" value="{{ $wasit->catatan_ketersediaan }}" placeholder="Keterangan berhalangan" class="aw-input">
                </div>
                <button type="submit" class="btn-primary">Simpan Ketersediaan</button>
            </form>
        @endcan
    </div>

    <div class="aw-panel overflow-hidden">
        <div class="px-5 py-3.5 border-b border-[#E2E8F0]">
            <h3 class="text-sm font-bold text-[#172B21]">Riwayat Penugasan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="aw-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kegiatan / Pertandingan</th>
                        <th>Peran</th>
                        <th>Status Surat</th>
                        <th>Match Summary</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wasit->penugasan as $p)
                        <tr>
                            <td class="whitespace-nowrap text-xs text-[#64748B]">{{ $p->tanggal_kegiatan }}</td>
                            <td class="font-medium text-[#172B21]">{{ $p->nama_kegiatan }}</td>
                            <td>{{ $p->peran_wasit }}</td>
                            <td><x-status-badge :status="$p->suratTugas->status_surat" /></td>
                            <td>
                                @if($p->laporanWasit)
                                    <x-status-badge :status="$p->laporanWasit->status_laporan" />
                                @else
                                    <span class="text-xs text-[#64748B]">Belum ada</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-xs text-[#64748B] py-6">Belum ada riwayat penugasan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
