@php
    $user = auth()->user();
    $unread = $user?->unreadNotifications()->count() ?? 0;
    $initials = collect(explode(' ', trim($user?->name ?? 'AW')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
@endphp

<aside id="main-sidebar" class="fixed inset-y-0 left-0 z-40 w-60 max-h-screen overflow-hidden bg-[#14532D] text-emerald-50 flex flex-col transform -translate-x-full lg:translate-x-0 transition-[transform,width] duration-200 ease-in-out border-r border-emerald-950/40">
    <div class="sidebar-brand-row h-14 px-4 flex items-center justify-between border-b border-white/10 shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0" title="AWAPSI Kab. Bandung">
            <div class="w-8 h-8 rounded bg-[#166534] border border-[#D4A017] text-white font-mono font-bold flex items-center justify-center text-xs shrink-0">
                AW
            </div>
            <div class="sidebar-brand-text min-w-0">
                <div class="text-sm font-bold text-white leading-none">AWAPSI</div>
                <div class="text-[11px] text-emerald-200/80 mt-0.5 truncate">Kab. Bandung</div>
            </div>
        </a>
        <button type="button" onclick="closeMobileSidebar()" aria-label="Tutup navigasi sidebar" class="lg:hidden inline-flex items-center justify-center w-8 h-8 rounded text-emerald-200 hover:text-white hover:bg-white/10 transition-colors">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <nav class="sidebar-nav flex-1 overflow-y-auto px-3 py-4 space-y-0.5 text-[13px]" aria-label="Navigasi Utama">
        <a href="{{ route('dashboard') }}" title="Dashboard"
           class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded transition {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white font-semibold border-l-2 border-[#D4A017]' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="9" rx="1" />
                <rect x="14" y="3" width="7" height="5" rx="1" />
                <rect x="14" y="12" width="7" height="9" rx="1" />
                <rect x="3" y="16" width="7" height="5" rx="1" />
            </svg>
            <span class="sidebar-label truncate">Dashboard</span>
        </a>

        @can('ketua-or-manager')
            <div class="sidebar-group px-3 pt-4 pb-1 text-[11px] font-semibold text-emerald-300/60">Master</div>
            <a href="{{ route('wasit.index') }}" title="Data Wasit"
               class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded transition {{ request()->routeIs('wasit.*') ? 'bg-white/15 text-white font-semibold border-l-2 border-[#D4A017]' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                <span class="sidebar-label truncate">Data Wasit</span>
            </a>
        @endcan

        <div class="sidebar-group px-3 pt-4 pb-1 text-[11px] font-semibold text-emerald-300/60">Penugasan</div>
        @can('manager-only')
            <a href="{{ route('surat-tugas.index') }}" title="Surat Penugasan"
               class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded transition {{ request()->routeIs('surat-tugas.*') ? 'bg-white/15 text-white font-semibold border-l-2 border-[#D4A017]' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="8" y1="13" x2="16" y2="13" />
                    <line x1="8" y1="17" x2="13" y2="17" />
                </svg>
                <span class="sidebar-label truncate">Surat Penugasan</span>
            </a>
        @endcan
        @can('ketua-only')
            <a href="{{ route('verifikasi.index') }}" title="Verifikasi Surat"
               class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded transition {{ request()->routeIs('verifikasi.*') ? 'bg-white/15 text-white font-semibold border-l-2 border-[#D4A017]' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 11l3 3L22 4" />
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                </svg>
                <span class="sidebar-label truncate">Verifikasi Surat</span>
            </a>
        @endcan
        @can('wasit-only')
            <a href="{{ route('surat-tugas.saya') }}" title="Surat Tugas Saya"
               class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded transition {{ request()->routeIs('surat-tugas.saya', 'surat-tugas.show') ? 'bg-white/15 text-white font-semibold border-l-2 border-[#D4A017]' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="8" y1="13" x2="16" y2="13" />
                    <line x1="8" y1="17" x2="13" y2="17" />
                </svg>
                <span class="sidebar-label truncate">Surat Tugas Saya</span>
            </a>
        @endcan

        @can('ketua-or-manager')
            <a href="{{ route('arsip.surat') }}" title="Arsip Surat Tugas"
               class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded transition {{ request()->routeIs('arsip.surat') ? 'bg-white/15 text-white font-semibold border-l-2 border-[#D4A017]' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="21 8 21 21 3 21 3 8" />
                    <rect x="1" y="3" width="22" height="5" rx="1" />
                    <line x1="10" y1="12" x2="14" y2="12" />
                </svg>
                <span class="sidebar-label truncate">Arsip Surat Tugas</span>
            </a>
        @endcan

        <div class="sidebar-group px-3 pt-4 pb-1 text-[11px] font-semibold text-emerald-300/60">Pertandingan</div>
        <a href="{{ route('match-summary.index') }}" title="Match Summary"
           class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded transition {{ request()->routeIs('match-summary.*') ? 'bg-white/15 text-white font-semibold border-l-2 border-[#D4A017]' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                <rect x="8" y="2" width="8" height="4" rx="1" />
                <line x1="8" y1="11" x2="16" y2="11" />
                <line x1="8" y1="15" x2="14" y2="15" />
            </svg>
            <span class="sidebar-label truncate">Match Summary</span>
        </a>

        @can('ketua-or-manager')
            <a href="{{ route('arsip.match-summary') }}" title="Arsip Match Summary"
               class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded transition {{ request()->routeIs('arsip.match-summary') ? 'bg-white/15 text-white font-semibold border-l-2 border-[#D4A017]' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
                </svg>
                <span class="sidebar-label truncate">Arsip Match Summary</span>
            </a>
        @endcan

        <a href="{{ route('laporan-khusus.index') }}" title="Laporan Khusus"
           class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded transition {{ request()->routeIs('laporan-khusus.*') ? 'bg-white/15 text-white font-semibold border-l-2 border-[#D4A017]' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                <line x1="12" y1="9" x2="12" y2="13" />
                <line x1="12" y1="17" x2="12.01" y2="17" />
            </svg>
            <span class="sidebar-label truncate">Laporan Khusus</span>
        </a>

        <div class="sidebar-group px-3 pt-4 pb-1 text-[11px] font-semibold text-emerald-300/60">Rekapitulasi</div>
        <a href="{{ route('riwayat-penugasan.index') }}" title="Riwayat Penugasan"
           class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded transition {{ request()->routeIs('riwayat-penugasan.*') ? 'bg-white/15 text-white font-semibold border-l-2 border-[#D4A017]' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <polyline points="12 7 12 12 15 14" />
            </svg>
            <span class="sidebar-label truncate">Riwayat Penugasan</span>
        </a>
        <a href="{{ route('report.index') }}" title="Report & PDF"
           class="sidebar-link flex items-center gap-2.5 px-3 py-2 rounded transition {{ request()->routeIs('report.*') ? 'bg-white/15 text-white font-semibold border-l-2 border-[#D4A017]' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 6 2 18 2 18 9" />
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                <rect x="6" y="14" width="12" height="8" />
            </svg>
            <span class="sidebar-label truncate">Report &amp; PDF</span>
        </a>
        <a href="{{ route('notifikasi.index') }}" title="Notifikasi"
           class="sidebar-link flex items-center justify-between gap-2 px-3 py-2 rounded transition {{ request()->routeIs('notifikasi.*') ? 'bg-white/15 text-white font-semibold border-l-2 border-[#D4A017]' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
            <span class="flex items-center gap-2.5 min-w-0">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                    <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                </svg>
                <span class="sidebar-label truncate">Notifikasi</span>
            </span>
            @if($unread > 0)
                <span class="sidebar-badge px-1.5 py-0.5 text-[10px] font-mono font-bold rounded bg-[#D4A017] text-[#14532D]">{{ $unread }}</span>
            @endif
        </a>
    </nav>

    <div class="px-3 py-3 border-t border-white/10 text-xs shrink-0">
        <div class="sidebar-user-meta px-1">
            <div class="font-semibold text-white truncate">{{ $user?->name }}</div>
            <div class="text-[11px] text-emerald-200/80">{{ ucfirst($user?->role ?? '') }} AWAPSI</div>
        </div>
        <div class="sidebar-user-compact hidden items-center justify-center" title="{{ $user?->name }} ({{ ucfirst($user?->role ?? '') }})">
            <span class="w-8 h-8 rounded bg-white/10 text-white font-mono text-[11px] font-bold flex items-center justify-center">
                {{ $initials ?: 'AW' }}
            </span>
        </div>
    </div>
</aside>
