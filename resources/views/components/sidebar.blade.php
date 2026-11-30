@php
    $user = auth()->user();
    $unread = $user?->unreadNotifications()->count() ?? 0;
@endphp

<aside id="main-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-[#FFFFFF] text-[#2F3437] flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out border-r border-[#EAEAEA]">
    <div class="h-16 px-5 flex items-center justify-between border-b border-[#EAEAEA]">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-md bg-[#111111] text-[#FFFFFF] font-mono font-bold flex items-center justify-center text-xs">
                AW
            </div>
            <div>
                <div class="text-sm font-semibold text-[#111111] tracking-tight leading-tight">AWAPSI</div>
                <div class="text-[11px] text-[#787774]">Kabupaten Bandung</div>
            </div>
        </a>
        <button type="button" onclick="toggleSidebar()" class="lg:hidden text-[#787774] hover:text-[#111111] text-xs font-medium">
            Tutup
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-0.5 text-[13px]" aria-label="Navigasi Utama">
        <div class="px-3 pb-1.5 text-[11px] font-medium text-[#787774]">Utama</div>
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-2.5 px-3 py-2 rounded-md transition {{ request()->routeIs('dashboard') ? 'bg-[#F7F6F3] text-[#111111] font-semibold' : 'text-[#787774] hover:bg-[#F7F6F3]/70 hover:text-[#111111]' }}">
            <span>Dashboard</span>
        </a>

        @can('ketua-or-manager')
            <div class="px-3 pt-5 pb-1.5 text-[11px] font-medium text-[#787774]">Master Data</div>
            <a href="{{ route('wasit.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-md transition {{ request()->routeIs('wasit.*') ? 'bg-[#F7F6F3] text-[#111111] font-semibold' : 'text-[#787774] hover:bg-[#F7F6F3]/70 hover:text-[#111111]' }}">
                <span>Data Master Wasit</span>
            </a>
        @endcan

        <div class="px-3 pt-5 pb-1.5 text-[11px] font-medium text-[#787774]">Penugasan</div>
        @can('manager-only')
            <a href="{{ route('surat-tugas.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-md transition {{ request()->routeIs('surat-tugas.*') ? 'bg-[#F7F6F3] text-[#111111] font-semibold' : 'text-[#787774] hover:bg-[#F7F6F3]/70 hover:text-[#111111]' }}">
                <span>Surat Penugasan</span>
            </a>
        @endcan
        @can('ketua-only')
            <a href="{{ route('verifikasi.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-md transition {{ request()->routeIs('verifikasi.*') ? 'bg-[#F7F6F3] text-[#111111] font-semibold' : 'text-[#787774] hover:bg-[#F7F6F3]/70 hover:text-[#111111]' }}">
                <span>Verifikasi Surat</span>
            </a>
        @endcan
        @can('wasit-only')
            <a href="{{ route('surat-tugas.saya') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-md transition {{ request()->routeIs('surat-tugas.saya', 'surat-tugas.show') ? 'bg-[#F7F6F3] text-[#111111] font-semibold' : 'text-[#787774] hover:bg-[#F7F6F3]/70 hover:text-[#111111]' }}">
                <span>Surat Tugas Saya</span>
            </a>
        @endcan

        @can('ketua-or-manager')
            <a href="{{ route('arsip.surat') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-md transition {{ request()->routeIs('arsip.surat') ? 'bg-[#F7F6F3] text-[#111111] font-semibold' : 'text-[#787774] hover:bg-[#F7F6F3]/70 hover:text-[#111111]' }}">
                <span>Arsip Surat Tugas</span>
            </a>
        @endcan

        <div class="px-3 pt-5 pb-1.5 text-[11px] font-medium text-[#787774]">Pertandingan</div>
        <a href="{{ route('match-summary.index') }}"
           class="flex items-center gap-2.5 px-3 py-2 rounded-md transition {{ request()->routeIs('match-summary.*') ? 'bg-[#F7F6F3] text-[#111111] font-semibold' : 'text-[#787774] hover:bg-[#F7F6F3]/70 hover:text-[#111111]' }}">
            <span>Match Summary</span>
        </a>

        @can('ketua-or-manager')
            <a href="{{ route('arsip.match-summary') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-md transition {{ request()->routeIs('arsip.match-summary') ? 'bg-[#F7F6F3] text-[#111111] font-semibold' : 'text-[#787774] hover:bg-[#F7F6F3]/70 hover:text-[#111111]' }}">
                <span>Arsip Match Summary</span>
            </a>
        @endcan

        <a href="{{ route('laporan-khusus.index') }}"
           class="flex items-center gap-2.5 px-3 py-2 rounded-md transition {{ request()->routeIs('laporan-khusus.*') ? 'bg-[#F7F6F3] text-[#111111] font-semibold' : 'text-[#787774] hover:bg-[#F7F6F3]/70 hover:text-[#111111]' }}">
            <span>Laporan Khusus</span>
        </a>

        <div class="px-3 pt-5 pb-1.5 text-[11px] font-medium text-[#787774]">Rekap &amp; Sistem</div>
        <a href="{{ route('riwayat-penugasan.index') }}"
           class="flex items-center gap-2.5 px-3 py-2 rounded-md transition {{ request()->routeIs('riwayat-penugasan.*') ? 'bg-[#F7F6F3] text-[#111111] font-semibold' : 'text-[#787774] hover:bg-[#F7F6F3]/70 hover:text-[#111111]' }}">
            <span>Riwayat Penugasan</span>
        </a>
        <a href="{{ route('report.index') }}"
           class="flex items-center gap-2.5 px-3 py-2 rounded-md transition {{ request()->routeIs('report.*') ? 'bg-[#F7F6F3] text-[#111111] font-semibold' : 'text-[#787774] hover:bg-[#F7F6F3]/70 hover:text-[#111111]' }}">
            <span>Report &amp; Ekspor PDF</span>
        </a>
        <a href="{{ route('notifikasi.index') }}"
           class="flex items-center justify-between gap-2.5 px-3 py-2 rounded-md transition {{ request()->routeIs('notifikasi.*') ? 'bg-[#F7F6F3] text-[#111111] font-semibold' : 'text-[#787774] hover:bg-[#F7F6F3]/70 hover:text-[#111111]' }}">
            <span>Notifikasi</span>
            @if($unread > 0)
                <span class="px-1.5 py-0.5 text-[10px] font-mono font-semibold rounded-full bg-[#FBF3DB] text-[#956400]">{{ $unread }}</span>
            @endif
        </a>
    </nav>

    <div class="p-4 border-t border-[#EAEAEA] bg-[#FBFBFA] flex items-center gap-3">
        <div class="w-8 h-8 rounded-md bg-[#F7F6F3] border border-[#EAEAEA] text-[#111111] text-xs font-mono font-semibold flex items-center justify-center shrink-0">
            {{ strtoupper(substr($user?->name ?? 'U', 0, 2)) }}
        </div>
        <div class="min-w-0">
            <div class="text-xs font-semibold text-[#111111] truncate">{{ $user?->name }}</div>
            <div class="text-[11px] text-[#787774] capitalize">{{ $user?->role ?? '' }}</div>
        </div>
    </div>
</aside>
