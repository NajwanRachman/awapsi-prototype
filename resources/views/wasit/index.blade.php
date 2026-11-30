@extends('layouts.app')

@section('title', 'Data Master Wasit')
@section('page-title', 'Data Master Wasit')

@section('breadcrumb')
    <span>/</span>
    <span class="text-slate-800">Data Master Wasit</span>
@endsection

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <p class="text-xs text-[#64748B]">Daftar wasit terdaftar AWAPSI Kabupaten Bandung (rahasia: hanya Ketua &amp; Manager).</p>
        </div>
        @can('create', App\Models\Wasit::class)
            <a href="{{ route('wasit.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-xs font-semibold shadow-xs transition">
                + Tambah Wasit
            </a>
        @endcan
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('wasit.index') }}" class="bg-white p-4 rounded-xl border border-[#E2E8F0] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, lisensi..."
               class="rounded-lg border border-slate-300 px-3 py-2 text-xs focus:border-[#166534] outline-none">
        <select name="jenjang" class="rounded-lg border border-slate-300 px-3 py-2 text-xs focus:border-[#166534] outline-none">
            <option value="">Semua Jenjang</option>
            <option value="C1" @selected(request('jenjang') === 'C1')>C1 (Nasional)</option>
            <option value="C2" @selected(request('jenjang') === 'C2')>C2 (Provinsi)</option>
            <option value="C3" @selected(request('jenjang') === 'C3')>C3 (Kabupaten)</option>
        </select>
        <select name="ketersediaan" class="rounded-lg border border-slate-300 px-3 py-2 text-xs focus:border-[#166534] outline-none">
            <option value="">Semua Ketersediaan</option>
            <option value="tersedia" @selected(request('ketersediaan') === 'tersedia')>Tersedia</option>
            <option value="berhalangan" @selected(request('ketersediaan') === 'berhalangan')>Berhalangan</option>
        </select>
        <select name="status_akun" class="rounded-lg border border-slate-300 px-3 py-2 text-xs focus:border-[#166534] outline-none">
            <option value="">Semua Status Akun</option>
            <option value="aktif" @selected(request('status_akun') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(request('status_akun') === 'nonaktif')>Nonaktif</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 rounded-lg bg-[#14532D] hover:bg-[#166534] text-white text-xs font-semibold cursor-pointer">Filter</button>
            <a href="{{ route('wasit.index') }}" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-slate-600 hover:bg-[#F8FAF8]">Reset</a>
        </div>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
                        <th class="px-4 py-3">Wasit</th>
                        <th class="px-4 py-3">No. Lisensi</th>
                        <th class="px-4 py-3">Jenjang</th>
                        <th class="px-4 py-3">Ketersediaan</th>
                        <th class="px-4 py-3">Status Akun</th>
                        <th class="px-4 py-3">Penugasan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($wasitList as $w)
                        <tr class="hover:bg-[#F8FAF8]">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-[#172B21]">{{ $w->user->name }}</div>
                                <div class="text-xs text-[#64748B]">{{ $w->user->email }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs font-mono text-slate-700">{{ $w->nomor_lisensi }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$w->jenjang" /></td>
                            <td class="px-4 py-3"><x-status-badge :status="$w->status_ketersediaan" /></td>
                            <td class="px-4 py-3"><x-status-badge :status="$w->user->status_akun" /></td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $w->penugasan_count }} kali</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('wasit.show', $w) }}" class="text-xs font-semibold text-[#166534] hover:underline">Profil</a>
                                @can('update', $w)
                                    <a href="{{ route('wasit.edit', $w) }}" class="text-xs font-semibold text-slate-700 hover:underline">Edit</a>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6">
                                <x-empty-state title="Tidak ada data wasit" description="Belum ada wasit yang sesuai dengan kriteria pencarian." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($wasitList->hasPages())
            <div class="px-4 py-3 border-t border-[#E2E8F0]">{{ $wasitList->links() }}</div>
        @endif
    </div>
</div>
@endsection
