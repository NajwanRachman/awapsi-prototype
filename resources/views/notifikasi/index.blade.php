@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page-title', 'Pusat Notifikasi')

@section('breadcrumb')
    <span>/</span>
    <span class="text-slate-800">Notifikasi</span>
@endsection

@section('content')
<div class="max-w-4xl space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <p class="text-xs text-[#64748B]">Pembaruan status surat tugas dan Match Summary secara otomatis.</p>
        <form method="POST" action="{{ route('notifikasi.read-all') }}">
            @csrf
            <button type="submit" class="btn-secondary w-full sm:w-auto">Tandai Semua Dibaca</button>
        </form>
    </div>

    <x-table-toolbar
        :action="route('notifikasi.index')"
        search-placeholder="Cari judul atau isi notifikasi..."
        :per-page="$perPage ?? 10"
    />

    <div class="aw-panel overflow-hidden">
        <div class="divide-y divide-[#F1F5F9]">
            @forelse($notifications as $n)
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $n->read_at ? 'bg-white' : 'bg-emerald-50/40' }}">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            @if(!$n->read_at)
                                <span class="w-2 h-2 rounded-full bg-[#166534] shrink-0"></span>
                            @endif
                            <p class="text-sm font-semibold text-[#172B21]">{{ $n->data['judul'] ?? 'Notifikasi' }}</p>
                        </div>
                        <p class="text-xs text-[#64748B] mt-0.5">{{ $n->data['pesan'] ?? '' }}</p>
                        <p class="text-[11px] text-[#64748B] mt-1">{{ $n->created_at->diffForHumans() }}</p>
                    </div>
                    <form method="POST" action="{{ route('notifikasi.read', $n->id) }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="btn-primary w-full sm:w-auto">Buka</button>
                    </form>
                </div>
            @empty
                <div class="p-6"><x-empty-state :title="request()->filled('q') ? 'Tidak ada data yang sesuai dengan pencarian.' : 'Belum ada data yang tersedia.'" :description="request()->filled('q') ? 'Ubah kata kunci pencarian notifikasi.' : 'Anda tidak memiliki notifikasi saat ini.'" /></div>
            @endforelse
        </div>
        <x-pagination-footer :paginator="$notifications" />
    </div>
</div>
@endsection
