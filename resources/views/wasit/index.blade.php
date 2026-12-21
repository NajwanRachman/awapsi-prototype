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

    <x-table-toolbar
        :action="route('wasit.index')"
        search-placeholder="Cari nama wasit, email, atau nomor lisensi..."
        :per-page="$perPage ?? 10"
    >
        <select name="jenjang" class="aw-input min-h-[40px]">
            <option value="">Semua Jenjang</option>
            <option value="C1" @selected(request('jenjang') === 'C1')>C1 (Nasional)</option>
            <option value="C2" @selected(request('jenjang') === 'C2')>C2 (Provinsi)</option>
            <option value="C3" @selected(request('jenjang') === 'C3')>C3 (Kabupaten)</option>
        </select>
        <select name="ketersediaan" class="aw-input min-h-[40px]">
            <option value="">Semua Ketersediaan</option>
            <option value="tersedia" @selected(request('ketersediaan') === 'tersedia')>Tersedia</option>
            <option value="berhalangan" @selected(request('ketersediaan') === 'berhalangan')>Berhalangan</option>
        </select>
        <select name="status_akun" class="aw-input min-h-[40px]">
            <option value="">Semua Status Akun</option>
            <option value="aktif" @selected(request('status_akun') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(request('status_akun') === 'nonaktif')>Nonaktif</option>
        </select>
    </x-table-toolbar>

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
                        @php $hasFilterWasit = request()->filled('q') || request()->filled('jenjang') || request()->filled('ketersediaan') || request()->filled('status_akun'); @endphp
                        <tr>
                            <td colspan="7"><x-empty-state :title="$hasFilterWasit ? 'Tidak ada data yang sesuai dengan pencarian.' : 'Belum ada data yang tersedia.'" :description="$hasFilterWasit ? 'Ubah filter pencarian untuk melihat data lainnya.' : 'Belum ada data wasit terdaftar.'" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination-footer :paginator="$wasitList" />
    </div>
</div>
@endsection
