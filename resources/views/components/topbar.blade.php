@php
    $user = auth()->user();
    $unreadCount = $user?->unreadNotifications()->count() ?? 0;
@endphp

<header class="sticky top-0 z-20 h-16 bg-white/95 backdrop-blur-xs border-b border-[#E2E8F0] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        <button type="button" onclick="toggleSidebar()" class="lg:hidden inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-[#E2E8F0] text-[#172B21] hover:bg-[#F8FAF8] text-xs font-semibold cursor-pointer">
            Menu
        </button>
        <div class="min-w-0">
            <h1 class="text-base sm:text-lg font-bold text-[#172B21] truncate">@yield('page-title', 'Dashboard')</h1>
        </div>
    </div>

    <div class="flex items-center gap-2.5 sm:gap-3">
        <a href="{{ route('notifikasi.index') }}" class="relative inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-[#172B21] hover:bg-[#F8FAF8] transition">
            <span>Notifikasi</span>
            @if($unreadCount > 0)
                <span class="px-1.5 py-0.5 rounded-full bg-[#16A34A] text-white text-[10px] font-bold">{{ $unreadCount }}</span>
            @endif
        </a>

        <div class="hidden sm:flex items-center gap-2.5 pl-2 border-l border-[#E2E8F0]">
            <div class="flex flex-col text-right">
                <span class="text-xs font-bold text-[#172B21]">{{ $user?->name }}</span>
                <span class="text-[11px] font-semibold text-[#166534]">{{ ucfirst($user?->role ?? '') }} AWAPSI</span>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin keluar dari aplikasi?')">
            @csrf
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#14532D] hover:bg-[#166534] text-white text-xs font-semibold transition cursor-pointer">
                Logout
            </button>
        </form>
    </div>
</header>
