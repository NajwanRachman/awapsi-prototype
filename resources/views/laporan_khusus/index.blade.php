@extends('layouts.app')

@section('title', 'Laporan Khusus Pertandingan')
@section('page-title', 'Laporan Khusus Pertandingan')

@section('breadcrumb')
    <span>/</span>
    <span class="text-slate-800">Laporan Khusus</span>
@endsection

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-xs text-[#64748B]">Dokumentasi kejadian khusus atau tindakan kriminal selama pertandingan (BR-08).</p>
        @can('create', App\Models\LaporanKhusus::class)
            <a href="{{ route('laporan-khusus.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-xs font-semibold ">
                + Buat Laporan Khusus
            </a>
        @endcan
    </div>

    <x-table-toolbar
        :action="route('laporan-khusus.index')"
        search-placeholder="Cari nama pertandingan, jenis insiden, atau pelapor..."
        :per-page="$perPage ?? 10"
    >
        <select name="status" class="aw-input min-h-[40px]">
            <option value="">Semua Status</option>
            @foreach(['Dilaporkan', 'Ditinjau', 'Selesai'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
            @endforeach
        </select>
    </x-table-toolbar>

    <div class="bg-white rounded-xl border border-[#E2E8F0]  overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#F8FAF8] border-b border-[#E2E8F0] text-xs font-semibold text-slate-600">
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Jenis Kejadian</th>
                        <th class="px-4 py-3">Pertandingan</th>
                        <th class="px-4 py-3">Pelapor</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($laporanList as $lk)
                        <tr class="hover:bg-[#F8FAF8]">
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $lk->tanggal_laporan->format('d M Y') }}</td>
                            <td class="px-4 py-3 font-semibold text-[#172B21]">{{ $lk->jenis_kejadian }}</td>
                            <td class="px-4 py-3 text-xs text-slate-700">{{ $lk->nama_pertandingan }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $lk->pelapor->name }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$lk->status_laporan" /></td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('laporan-khusus.show', $lk) }}" class="text-xs font-semibold text-[#172B21] hover:underline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        @php $hasFilterLk = request()->filled('q') || request()->filled('status'); @endphp
                        <tr><td colspan="6" class="p-6"><x-empty-state :title="$hasFilterLk ? 'Tidak ada data yang sesuai dengan pencarian.' : 'Belum ada data yang tersedia.'" :description="$hasFilterLk ? 'Ubah kata kunci atau filter status.' : 'Belum ada kejadian khusus yang dilaporkan.'" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination-footer :paginator="$laporanList" />
    </div>
</div>
@endsection
