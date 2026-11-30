@php
    $user = auth()->user();
    $role = $user?->role;
    $unread = $user?->unreadNotifications()->count() ?? 0;
@endphp

<aside id="main-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-[#14532D] text-emerald-50 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out border-r border-emerald-950/60">
    {{-- Brand Header --}}
    <div class="h-16 px-5 flex items-center justify-between border-b border-white/10 bg-black/15">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-[#16A34A] text-white font-extrabold flex items-center justify-center text-sm shadow-sm ring-2 ring-[#D4A017]/80">
                AW
            </div>
            <div>
                <div class="text-sm font-bold text-white tracking-tight leading-tight">AWAPSI</div>
                <div class="text-[11px] text-[#86EFAC] font-medium">Kabupaten Bandung</div>
            </div>
        </a>
        <button type="button" onclick="toggleSidebar()" class="lg:hidden text-emerald-200 hover:text-white text-xs font-semibold">
            Tutup
        </button>
    </div>

    {{-- Navigation Links --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">
        <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-emerald-300/70">Utama</div>
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('dashboard') ? 'bg-[#16A34A] text-white shadow-xs' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('dashboard') ? 'bg-[#D4A017]' : 'bg-emerald-400/50' }}"></span>
            <span>Dashboard</span>
        </a>

        @if(in_array($role, ['ketua', 'manager'], true))
            <div class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-widest text-emerald-300/70">Master Data</div>
            <a href="{{ route('wasit.index') }}"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('wasit.*') ? 'bg-[#16A34A] text-white shadow-xs' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('wasit.*') ? 'bg-[#D4A017]' : 'bg-emerald-400/50' }}"></span>
                <span>Data Master Wasit</span>
            </a>
        @endif

        <div class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-widest text-emerald-300/70">Penugasan</div>
        @if($role === 'manager')
            <a href="{{ route('surat-tugas.index') }}"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('surat-tugas.*') ? 'bg-[#16A34A] text-white shadow-xs' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('surat-tugas.*') ? 'bg-[#D4A017]' : 'bg-emerald-400/50' }}"></span>
                <span>Surat Penugasan</span>
            </a>
        @elseif($role === 'ketua')
            <a href="{{ route('verifikasi.index') }}"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('verifikasi.*') ? 'bg-[#16A34A] text-white shadow-xs' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('verifikasi.*') ? 'bg-[#D4A017]' : 'bg-emerald-400/50' }}"></span>
                <span>Verifikasi Surat</span>
            </a>
        @elseif($role === 'wasit')
            <a href="{{ route('surat-tugas.saya') }}"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('surat-tugas.saya', 'surat-tugas.show') ? 'bg-[#16A34A] text-white shadow-xs' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('surat-tugas.saya', 'surat-tugas.show') ? 'bg-[#D4A017]' : 'bg-emerald-400/50' }}"></span>
                <span>Surat Tugas Saya</span>
            </a>
        @endif

        @if(in_array($role, ['ketua', 'manager'], true))
            <a href="{{ route('arsip.surat') }}"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('arsip.surat') ? 'bg-[#16A34A] text-white shadow-xs' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('arsip.surat') ? 'bg-[#D4A017]' : 'bg-emerald-400/50' }}"></span>
                <span>Arsip Surat Tugas</span>
            </a>
        @endif

        <div class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-widest text-emerald-300/70">Pertandingan</div>
        <a href="{{ route('match-summary.index') }}"
           class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('match-summary.*') ? 'bg-[#16A34A] text-white shadow-xs' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('match-summary.*') ? 'bg-[#D4A017]' : 'bg-emerald-400/50' }}"></span>
            <span>Match Summary</span>
        </a>

        @if(in_array($role, ['ketua', 'manager'], true))
            <a href="{{ route('arsip.match-summary') }}"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('arsip.match-summary') ? 'bg-[#16A34A] text-white shadow-xs' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('arsip.match-summary') ? 'bg-[#D4A017]' : 'bg-emerald-400/50' }}"></span>
                <span>Arsip Match Summary</span>
            </a>
        @endif

        <a href="{{ route('laporan-khusus.index') }}"
           class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('laporan-khusus.*') ? 'bg-[#16A34A] text-white shadow-xs' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('laporan-khusus.*') ? 'bg-[#D4A017]' : 'bg-emerald-400/50' }}"></span>
            <span>Laporan Khusus</span>
        </a>

        <div class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-widest text-emerald-300/70">Rekap &amp; Sistem</div>
        <a href="{{ route('riwayat-penugasan.index') }}"
           class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('riwayat-penugasan.*') ? 'bg-[#16A34A] text-white shadow-xs' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('riwayat-penugasan.*') ? 'bg-[#D4A017]' : 'bg-emerald-400/50' }}"></span>
            <span>Riwayat Penugasan</span>
        </a>
        <a href="{{ route('report.index') }}"
           class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('report.*') ? 'bg-[#16A34A] text-white shadow-xs' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('report.*') ? 'bg-[#D4A017]' : 'bg-emerald-400/50' }}"></span>
            <span>Report &amp; Ekspor PDF</span>
        </a>
        <a href="{{ route('notifikasi.index') }}"
           class="flex items-center justify-between gap-2.5 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('notifikasi.*') ? 'bg-[#16A34A] text-white shadow-xs' : 'text-emerald-100/90 hover:bg-white/10 hover:text-white' }}">
            <span class="flex items-center gap-2.5">
                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('notifikasi.*') ? 'bg-[#D4A017]' : 'bg-emerald-400/50' }}"></span>
                <span>Notifikasi</span>
            </span>
            @if($unread > 0)
                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-[#D4A017] text-[#14532D]">{{ $unread }}</span>
            @endif
        </a>
    </nav>

    {{-- User Footer --}}
    <div class="p-4 border-t border-white/10 bg-black/15 flex items-center gap-3">
        <div class="w-8 h-8 rounded-full bg-[#16A34A] text-white text-xs font-bold flex items-center justify-center shrink-0 ring-1 ring-[#D4A017]">
            {{ strtoupper(substr($user?->name ?? 'U', 0, 2)) }}
        </div>
        <div class="min-w-0">
            <div class="text-xs font-semibold text-white truncate">{{ $user?->name }}</div>
            <div class="text-[10px] text-[#86EFAC] uppercase tracking-wider font-semibold">{{ strtoupper($role ?? '') }}</div>
        </div>
    </div>
</aside>
