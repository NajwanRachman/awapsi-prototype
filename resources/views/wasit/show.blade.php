@extends('layouts.app')

@section('title', 'Profil Wasit â€” ' . $wasit->user->name)
@section('page-title', 'Detail Profil Wasit')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('wasit.index') }}" class="hover:text-[#166534]">Data Master Wasit</a>
    <span>/</span>
    <span class="text-slate-800">{{ $wasit->user->name }}</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs p-6">
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg font-bold text-[#172B21]">{{ $wasit->user->name }}</h2>
                    <x-status-badge :status="$wasit->jenjang" />
                    <x-status-badge :status="$wasit->status_ketersediaan" />
                    <x-status-badge :status="$wasit->user->status_akun" />
                </div>
                <p class="text-xs text-[#64748B] mt-1">{{ $wasit->user->email }} &middot; Lisensi: <span class="font-mono font-semibold text-slate-700">{{ $wasit->nomor_lisensi }}</span></p>
            </div>

            @can('update', $wasit)
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('wasit.edit', $wasit) }}" class="px-3.5 py-2 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-xs font-semibold">Edit Profil</a>

                    <form method="POST" action="{{ route('wasit.toggle-status', $wasit) }}" onsubmit="return confirm('Ubah status aktif/nonaktif akun wasit ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-3.5 py-2 rounded-lg border border-slate-300 hover:bg-[#F8FAF8] text-xs font-semibold text-slate-700 cursor-pointer">
                            {{ $wasit->user->isAktif() ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                        </button>
                    </form>

                    @if(!$wasit->pernahDitugaskan())
                        <form method="POST" action="{{ route('wasit.destroy', $wasit) }}" onsubmit="return confirm('Hapus permanen data wasit ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3.5 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">Hapus</button>
                        </form>
                    @endif
                </div>
            @endcan
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6 pt-5 border-t border-slate-100 text-xs">
            <div>
                <span class="text-slate-400 block">No. Telepon</span>
                <span class="font-semibold text-slate-800">{{ $wasit->no_telepon ?? '-' }}</span>
            </div>
            <div>
                <span class="text-slate-400 block">Tanggal Lahir</span>
                <span class="font-semibold text-slate-800">{{ $wasit->tanggal_lahir?->format('d M Y') ?? '-' }}</span>
            </div>
            <div>
                <span class="text-slate-400 block">Catatan Ketersediaan</span>
                <span class="font-semibold text-slate-800">{{ $wasit->catatan_ketersediaan ?? '-' }}</span>
            </div>
            <div class="sm:col-span-3">
                <span class="text-slate-400 block">Alamat</span>
                <span class="font-semibold text-slate-800">{{ $wasit->alamat ?? '-' }}</span>
            </div>
        </div>

        @can('updateKetersediaan', $wasit)
            <form method="POST" action="{{ route('wasit.ketersediaan', $wasit) }}" class="mt-6 pt-5 border-t border-[#E2E8F0] flex flex-col sm:flex-row gap-3 items-end">
                @csrf
                @method('PATCH')
                <div class="w-full sm:w-48">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ubah Ketersediaan (Ketua)</label>
                    <select name="status_ketersediaan" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                        <option value="tersedia" @selected($wasit->status_ketersediaan === 'tersedia')>Tersedia</option>
                        <option value="berhalangan" @selected($wasit->status_ketersediaan === 'berhalangan')>Berhalangan</option>
                    </select>
                </div>
                <div class="flex-1 w-full">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Ketersediaan</label>
                    <input type="text" name="catatan_ketersediaan" value="{{ $wasit->catatan_ketersediaan }}" placeholder="Alasan berhalangan / keterangan" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#14532D] hover:bg-[#166534] text-white text-xs font-semibold cursor-pointer">Simpan Ketersediaan</button>
            </form>
        @endcan
    </div>

    {{-- Riwayat Penugasan Wasit --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E2E8F0]">
            <h3 class="text-sm font-bold text-[#172B21]">Riwayat Penugasan Wasit</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Pertandingan</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Status Surat</th>
                        <th class="px-4 py-3">Match Summary</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($wasit->penugasan as $p)
                        <tr>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $p->pertandingan->tanggal_pertandingan->format('d M Y') }}</td>
                            <td class="px-4 py-3 font-medium text-[#172B21]">{{ $p->pertandingan->tajuk }}</td>
                            <td class="px-4 py-3 text-xs text-slate-700">{{ $p->peran_wasit }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$p->suratTugas->status_surat" /></td>
                            <td class="px-4 py-3 text-xs">
                                @if($p->laporanWasit)
                                    <x-status-badge :status="$p->laporanWasit->status_laporan" />
                                @else
                                    <span class="text-slate-400">Belum ada</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-xs text-[#64748B]">Wasit ini belum memiliki riwayat penugasan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
