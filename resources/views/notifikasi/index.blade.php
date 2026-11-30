@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page-title', 'Pusat Notifikasi')

@section('breadcrumb')
    <span>/</span>
    <span class="text-slate-800">Notifikasi</span>
@endsection

@section('content')
<div class="max-w-4xl space-y-4">
    <div class="flex items-center justify-between">
        <p class="text-xs text-[#64748B]">Pembaruan status surat tugas dan Match Summary secara otomatis.</p>
        <form method="POST" action="{{ route('notifikasi.read-all') }}">
            @csrf
            <button type="submit" class="px-3.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-[#F8FAF8] text-xs font-semibold text-slate-700 cursor-pointer">Tandai Semua Dibaca</button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-[#E2E8F0] shadow-xs divide-y divide-slate-100">
        @forelse($notifications as $n)
            <div class="p-4 flex items-center justify-between gap-4 {{ $n->read_at ? 'bg-white' : 'bg-blue-50/40' }}">
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        @if(!$n->read_at)
                            <span class="w-2 h-2 rounded-full bg-[#166534] shrink-0"></span>
                        @endif
                        <p class="text-sm font-semibold text-[#172B21]">{{ $n->data['judul'] ?? 'Notifikasi' }}</p>
                    </div>
                    <p class="text-xs text-slate-600 mt-0.5">{{ $n->data['pesan'] ?? '' }}</p>
                    <p class="text-[11px] text-slate-400 mt-1">{{ $n->created_at->diffForHumans() }}</p>
                </div>
                <form method="POST" action="{{ route('notifikasi.read', $n->id) }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#14532D] hover:bg-[#166534] text-white text-xs font-semibold cursor-pointer">Buka</button>
                </form>
            </div>
        @empty
            <div class="p-6"><x-empty-state title="Belum ada notifikasi" description="Anda tidak memiliki notifikasi saat ini." /></div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div>{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
