@php
    $user = auth()->user();
    $unreadCount = $user?->unreadNotifications()->count() ?? 0;
@endphp

<header class="sticky top-0 z-20 h-16 bg-[#FFFFFF] border-b border-[#EAEAEA] px-4 sm:px-8 lg:px-10 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        <button type="button" onclick="toggleSidebar()" class="lg:hidden btn-secondary px-2.5 py-1.5 text-xs">
            Menu
        </button>
        <h1 class="font-serif text-lg sm:text-xl font-semibold text-[#111111] tracking-tight truncate">@yield('page-title', 'Dashboard')</h1>
    </div>

    <div class="flex items-center gap-3">
        <a href="{{ route('notifikasi.index') }}" class="btn-secondary py-1.5 px-3 text-xs">
            <span>Notifikasi</span>
            @if($unreadCount > 0)
                <span class="px-1.5 py-0.5 rounded-full bg-[#FBF3DB] text-[#956400] text-[10px] font-mono font-semibold">{{ $unreadCount }}</span>
            @endif
        </a>

        <div class="hidden sm:flex items-center gap-2.5 pl-3 border-l border-[#EAEAEA]">
            <div class="flex flex-col text-right">
                <span class="text-xs font-semibold text-[#111111]">{{ $user?->name }}</span>
                <span class="text-[11px] text-[#787774]">{{ ucfirst($user?->role ?? '') }} AWAPSI</span>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin keluar dari aplikasi?')">
            @csrf
            <button type="submit" class="btn-primary py-1.5 px-3 text-xs">
                Logout
            </button>
        </form>
    </div>
</header>
