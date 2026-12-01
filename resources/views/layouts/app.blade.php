<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | AWAPSI Kab. Bandung</title>
    <script>
        if (localStorage.getItem('awapsi_sidebar_collapsed') === '1') {
            document.documentElement.classList.add('sidebar-collapsed');
        }
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|jetbrains-mono:400,500" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8FAF8] text-[#172B21] font-sans antialiased">
    <div id="app-shell" class="min-h-screen flex overflow-x-hidden">
        <div id="sidebar-backdrop" onclick="closeMobileSidebar()" class="fixed inset-0 z-30 bg-[#172B21]/45 opacity-0 pointer-events-none transition-opacity duration-200 ease-in-out lg:hidden"></div>

        @include('components.sidebar')

        <div id="main-content" class="flex-1 flex flex-col min-w-0 lg:pl-60 transition-[padding] duration-200 ease-in-out">
            @include('components.topbar')

            <main class="flex-1 px-3 sm:px-6 lg:px-8 py-4 sm:py-6 max-w-7xl w-full mx-auto">
                @hasSection('breadcrumb')
                    <nav class="mb-4 text-xs text-[#64748B] flex flex-wrap items-center gap-1.5" aria-label="Breadcrumb">
                        <a href="{{ route('dashboard') }}" class="hover:text-[#166534]">Beranda</a>
                        @yield('breadcrumb')
                    </nav>
                @endif

                @if (session('success'))
                    <div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs text-[#14532D] flex items-center justify-between gap-3">
                        <span class="font-medium">{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#166534] font-semibold hover:underline">Tutup</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs text-rose-800 flex items-center justify-between gap-3">
                        <span class="font-medium">{{ session('error') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 font-semibold hover:underline">Tutup</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
                        <p class="font-semibold mb-1">Periksa kembali isian berikut:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-[#E2E8F0] bg-[#FFFFFF] px-4 sm:px-6 lg:px-8 py-3 text-xs text-[#64748B] flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>AWAPSI Kabupaten Bandung &middot; Administrasi Surat Tugas &amp; Laporan Wasit</span>
                <span>{{ date('Y') }}</span>
            </footer>
        </div>
    </div>

    <script>
        function syncTopbarToggleUI(isMobileOpen) {
            const btn = document.getElementById('sidebar-toggle-btn');
            const menuIcon = document.getElementById('sidebar-icon-menu');
            const closeIcon = document.getElementById('sidebar-icon-close');
            const isDesktop = window.innerWidth >= 1024;

            if (isDesktop) {
                const collapsed = document.documentElement.classList.contains('sidebar-collapsed');
                if (menuIcon) menuIcon.classList.remove('hidden');
                if (closeIcon) closeIcon.classList.add('hidden');
                if (btn) {
                    btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                    btn.setAttribute('title', collapsed ? 'Perbesar sidebar' : 'Perkecil sidebar');
                }
                return;
            }

            if (menuIcon) menuIcon.classList.toggle('hidden', isMobileOpen);
            if (closeIcon) closeIcon.classList.toggle('hidden', !isMobileOpen);
            if (btn) {
                btn.setAttribute('aria-expanded', isMobileOpen ? 'true' : 'false');
                btn.setAttribute('title', isMobileOpen ? 'Tutup menu' : 'Buka menu');
            }
        }

        function openMobileSidebar() {
            const sidebar = document.getElementById('main-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('opacity-0', 'pointer-events-none');
            backdrop.classList.add('opacity-100', 'pointer-events-auto');
            syncTopbarToggleUI(true);
        }

        function closeMobileSidebar() {
            const sidebar = document.getElementById('main-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.remove('opacity-100', 'pointer-events-auto');
            backdrop.classList.add('opacity-0', 'pointer-events-none');
            syncTopbarToggleUI(false);
        }

        function toggleSidebar() {
            if (window.innerWidth >= 1024) {
                const collapsed = document.documentElement.classList.toggle('sidebar-collapsed');
                localStorage.setItem('awapsi_sidebar_collapsed', collapsed ? '1' : '0');
                syncTopbarToggleUI(false);
                return;
            }

            const sidebar = document.getElementById('main-sidebar');
            if (!sidebar) return;
            const isClosed = sidebar.classList.contains('-translate-x-full');
            if (isClosed) {
                openMobileSidebar();
            } else {
                closeMobileSidebar();
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            syncTopbarToggleUI(false);

            document.querySelectorAll('#main-sidebar .sidebar-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth < 1024) {
                        closeMobileSidebar();
                    }
                });
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) {
                closeMobileSidebar();
            } else {
                const sidebar = document.getElementById('main-sidebar');
                syncTopbarToggleUI(sidebar ? !sidebar.classList.contains('-translate-x-full') : false);
            }
        });

        document.addEventListener('submit', function (e) {
            const btn = e.target.querySelector('button[type="submit"][data-loading-text]');
            if (btn && !btn.disabled) {
                btn.disabled = true;
                btn.classList.add('opacity-60');
                btn.textContent = btn.dataset.loadingText;
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
