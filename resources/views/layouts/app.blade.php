<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — AWAPSI Kab. Bandung</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8FAF8] text-[#172B21] font-sans antialiased">
    <div id="app-shell" class="min-h-screen flex">
        {{-- Mobile Sidebar Backdrop --}}
        <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 z-30 bg-[#14532D]/50 backdrop-blur-xs hidden lg:hidden"></div>

        {{-- Sidebar --}}
        @include('components.sidebar')

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
            @include('components.topbar')

            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 max-w-7xl w-full mx-auto">
                {{-- Breadcrumb --}}
                @hasSection('breadcrumb')
                    <nav class="mb-4 text-xs font-medium text-[#64748B] flex items-center gap-1.5" aria-label="Breadcrumb">
                        <a href="{{ route('dashboard') }}" class="hover:text-[#166534] transition">Beranda</a>
                        @yield('breadcrumb')
                    </nav>
                @endif

                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-[#DCFCE7]/70 px-4 py-3 text-sm text-[#14532D] flex items-start justify-between gap-3 shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-[#16A34A] shrink-0"></span>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#166534] hover:text-[#14532D] text-xs font-semibold cursor-pointer">Tutup</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 flex items-start justify-between gap-3 shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-rose-600 shrink-0"></span>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-800 text-xs font-semibold cursor-pointer">Tutup</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-xs">
                        <p class="font-semibold mb-1">Terdapat kesalahan pada input:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-[#E2E8F0] bg-white px-4 sm:px-6 lg:px-8 py-3 text-xs text-[#64748B] flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>&copy; {{ date('Y') }} <strong class="text-[#172B21]">AWAPSI Kabupaten Bandung</strong> — Sistem Manajemen Surat Tugas &amp; Laporan Wasit</span>
                <span class="text-[#64748B]">Kabupaten Bandung Green Identity</span>
            </footer>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('main-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        document.addEventListener('submit', function (e) {
            const btn = e.target.querySelector('button[type="submit"][data-loading-text]');
            if (btn && !btn.disabled) {
                btn.disabled = true;
                btn.classList.add('opacity-70', 'cursor-wait');
                btn.textContent = btn.dataset.loadingText;
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
