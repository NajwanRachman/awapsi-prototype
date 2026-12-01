@php
    $user = auth()->user();
    $unreadCount = $user?->unreadNotifications()->count() ?? 0;
@endphp

<header class="sticky top-0 z-20 h-14 bg-[#FFFFFF] border-b border-[#E2E8F0] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        <button
            id="sidebar-toggle-btn"
            type="button"
            onclick="toggleSidebar()"
            aria-label="Toggle navigasi sidebar"
            aria-expanded="true"
            title="Perkecil / Perbesar sidebar"
            class="inline-flex items-center justify-center w-8 h-8 rounded-md border border-[#E2E8F0] bg-[#FFFFFF] text-[#172B21] hover:bg-[#F1F5F9] transition-colors duration-150 shrink-0"
        >
            <svg id="sidebar-icon-menu" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="4" y1="6" x2="20" y2="6" />
                <line x1="4" y1="12" x2="20" y2="12" />
                <line x1="4" y1="18" x2="20" y2="18" />
            </svg>
            <svg id="sidebar-icon-close" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
        <h1 class="text-base sm:text-lg font-bold text-[#172B21] truncate">@yield('page-title', 'Dashboard')</h1>
    </div>

    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        <a href="{{ route('notifikasi.index') }}" aria-label="Notifikasi" class="text-xs font-medium text-[#64748B] hover:text-[#172B21] inline-flex items-center gap-1.5 px-2 py-1.5 rounded-md hover:bg-[#F1F5F9] transition-colors">
            <svg class="w-4 h-4 shrink-0 sm:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                <path d="M13.73 21a2 2 0 0 1-3.46 0" />
            </svg>
            <span class="hidden sm:inline">Notifikasi</span>
            @if($unreadCount > 0)
                <span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-mono font-bold">{{ $unreadCount }}</span>
            @endif
        </a>

        <div class="hidden md:flex items-center gap-2 pl-3 border-l border-[#E2E8F0] text-xs">
            <span class="font-semibold text-[#172B21]">{{ $user?->name }}</span>
            <span class="text-[#64748B]">({{ ucfirst($user?->role ?? '') }})</span>
        </div>

        <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Keluar dari aplikasi?')">
            @csrf
            <button type="submit" class="btn-secondary py-1.5 px-2.5 text-xs">
                Keluar
            </button>
        </form>
    </div>
</header>
