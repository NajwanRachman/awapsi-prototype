<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | AWAPSI Kab. Bandung</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=newsreader:400,500,600,700|jetbrains-mono:400,500" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7F6F3] text-[#2F3437] font-sans antialiased">
    <div id="app-shell" class="min-h-screen flex">
        <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 z-30 bg-[#111111]/30 hidden lg:hidden"></div>

        @include('components.sidebar')

        <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
            @include('components.topbar')

            <main class="flex-1 px-4 sm:px-8 lg:px-10 py-8 max-w-6xl w-full mx-auto">
                @hasSection('breadcrumb')
                    <nav class="mb-5 text-xs font-medium text-[#787774] flex items-center gap-1.5" aria-label="Breadcrumb">
                        <a href="{{ route('dashboard') }}" class="hover:text-[#111111] transition">Beranda</a>
                        @yield('breadcrumb')
                    </nav>
                @endif

                @if (session('success'))
                    <div class="mb-6 rounded-lg border border-[#C8DEC4] bg-[#EDF3EC] px-4 py-3 text-sm text-[#346538] flex items-start justify-between gap-3">
                        <span class="font-medium">{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#346538] hover:underline text-xs font-semibold">Tutup</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-lg border border-[#F5C6C7] bg-[#FDEBEC] px-4 py-3 text-sm text-[#9F2F2D] flex items-start justify-between gap-3">
                        <span class="font-medium">{{ session('error') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#9F2F2D] hover:underline text-xs font-semibold">Tutup</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-lg border border-[#F5C6C7] bg-[#FDEBEC] px-4 py-3 text-sm text-[#9F2F2D]">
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

            <footer class="border-t border-[#EAEAEA] bg-[#FFFFFF] px-4 sm:px-8 lg:px-10 py-4 text-xs text-[#787774] flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>&copy; {{ date('Y') }} <strong class="text-[#111111] font-medium">AWAPSI Kabupaten Bandung</strong>. Sistem Manajemen Surat Tugas &amp; Laporan Wasit.</span>
                <span class="font-mono text-[11px] text-[#787774]">v1.0</span>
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
                btn.classList.add('opacity-60');
                btn.textContent = btn.dataset.loadingText;
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
