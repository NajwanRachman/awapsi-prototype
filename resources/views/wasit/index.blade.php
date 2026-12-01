@extends('layouts.app')

@section('title', 'Data Master Wasit')
@section('page-title', 'Data Wasit')

@section('breadcrumb')
    <span>/</span>
    <span class="text-[#172B21] font-medium">Data Wasit</span>
@endsection

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-xs text-[#64748B]">Daftar wasit terdaftar AWAPSI Kabupaten Bandung.</p>
        @can('create', App\Models\Wasit::class)
            <a href="{{ route('wasit.create') }}" class="btn-primary">+ Tambah Wasit</a>
        @endcan
    </div>

    <form method="GET" action="{{ route('wasit.index') }}" class="aw-panel p-3.5 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-2.5">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama, email, atau nomor lisensi..." class="aw-input">
        <select name="jenjang" class="aw-input">
            <option value="">Semua Jenjang</option>
            <option value="C1" @selected(request('jenjang') === 'C1')>C1 (Nasional)</option>
            <option value="C2" @selected(request('jenjang') === 'C2')>C2 (Provinsi)</option>
            <option value="C3" @selected(request('jenjang') === 'C3')>C3 (Kabupaten)</option>
        </select>
        <select name="ketersediaan" class="aw-input">
            <option value="">Semua Ketersediaan</option>
            <option value="tersedia" @selected(request('ketersediaan') === 'tersedia')>Tersedia</option>
            <option value="berhalangan" @selected(request('ketersediaan') === 'berhalangan')>Berhalangan</option>
        </select>
        <select name="status_akun" class="aw-input">
            <option value="">Semua Status Akun</option>
            <option value="aktif" @selected(request('status_akun') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(request('status_akun') === 'nonaktif')>Nonaktif</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary flex-1">Filter</button>
            <a href="{{ route('wasit.index') }}" class="btn-secondary">Reset</a>
        </div>
    </form>

    <div class="aw-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="aw-table">
                <thead>
                    <tr>
                        <th>Nama &amp; Email</th>
                        <th>No. Lisensi</th>
                        <th>Jenjang</th>
                        <th>Ketersediaan</th>
                        <th>Akun</th>
                        <th class="text-center">Penugasan</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wasitList as $w)
                        <tr>
                            <td>
                                <div class="font-semibold text-[#172B21]">{{ $w->user->name }}</div>
                                <div class="text-xs text-[#64748B]">{{ $w->user->email }}</div>
                            </td>
                            <td class="font-mono text-xs text-[#172B21] whitespace-nowrap">{{ $w->nomor_lisensi }}</td>
                            <td class="whitespace-nowrap"><x-status-badge :status="$w->jenjang" /></td>
                            <td class="whitespace-nowrap"><x-status-badge :status="$w->status_ketersediaan" /></td>
                            <td class="whitespace-nowrap"><x-status-badge :status="$w->user->status_akun" /></td>
                            <td class="text-center tabular-nums text-xs">{{ $w->penugasan_count }}</td>
                            <td class="text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('wasit.show', $w) }}" class="btn-tertiary">Profil</a>
                                @can('update', $w)
                                    <a href="{{ route('wasit.edit', $w) }}" class="btn-tertiary text-[#64748B]">Edit</a>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"><x-empty-state title="Data wasit tidak ditemukan" description="Ubah filter pencarian untuk melihat data lainnya." /></td>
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
