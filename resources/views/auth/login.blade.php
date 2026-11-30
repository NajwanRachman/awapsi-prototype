@extends('layouts.guest')

@section('title', 'Login Aplikasi AWAPSI')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 sm:p-8 bg-[#F7F6F3]">
    <div class="w-full max-w-4xl bg-[#FFFFFF] rounded-xl border border-[#EAEAEA] overflow-hidden grid grid-cols-1 md:grid-cols-12">
        {{-- Panel Identitas Editorial Monokrom --}}
        <div class="md:col-span-5 bg-[#FBFBFA] border-b md:border-b-0 md:border-r border-[#EAEAEA] p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-md bg-[#111111] text-[#FFFFFF] font-mono font-bold flex items-center justify-center text-xs">
                        AW
                    </div>
                    <div>
                        <div class="text-[11px] font-medium uppercase tracking-wider text-[#787774]">Kabupaten Bandung</div>
                        <div class="text-sm font-semibold text-[#111111]">AWAPSI</div>
                    </div>
                </div>

                <div class="mt-10">
                    <h1 class="font-serif text-3xl font-semibold leading-[1.15] tracking-tight text-[#111111]">
                        Pengelolaan Surat Tugas &amp; Laporan Wasit
                    </h1>
                    <p class="mt-3 text-sm text-[#787774] leading-relaxed">
                        Sistem administrasi perwasitan terpadu untuk Ketua, Manager Penugasan, dan Wasit Kabupaten Bandung.
                    </p>
                </div>
            </div>

            <div class="mt-10 pt-5 border-t border-[#EAEAEA] text-xs text-[#787774] flex items-center justify-between">
                <span>Asosiasi Wasit Sepak Bola</span>
                <span class="font-mono text-[11px] text-[#111111]">Kab. Bandung</span>
            </div>
        </div>

        {{-- Form Login --}}
        <div class="md:col-span-7 p-8 sm:p-10 flex flex-col justify-center">
            <div class="mb-6">
                <h2 class="font-serif text-2xl font-semibold text-[#111111] tracking-tight">Masuk ke Sistem</h2>
                <p class="text-xs text-[#787774] mt-1">Gunakan akun Ketua, Manager Penugasan, atau Wasit yang terdaftar.</p>
            </div>

            @if (session('success'))
                <div class="mb-4 rounded-md border border-[#C8DEC4] bg-[#EDF3EC] px-3.5 py-2.5 text-xs text-[#346538] font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-md border border-[#F5C6C7] bg-[#FDEBEC] px-3.5 py-2.5 text-xs text-[#9F2F2D] font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-medium text-[#111111] mb-1.5">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="ketua@awapsi.test"
                           class="aw-input">
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-[#111111] mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Masukkan password"
                           class="aw-input">
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember" class="inline-flex items-center gap-2 text-xs text-[#787774]">
                        <input type="checkbox" id="remember" name="remember" class="rounded border-[#DCDCD8] text-[#111111] focus:ring-[#111111]">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit" data-loading-text="Memproses..." class="btn-primary w-full py-2.5">
                    Masuk ke Aplikasi
                </button>
            </form>

            <div class="mt-7 pt-5 border-t border-[#EAEAEA]">
                <p class="text-[11px] font-medium uppercase tracking-wider text-[#787774] mb-2">
                    Akun Demo (Password: <kbd class="min-kbd">password</kbd>)
                </p>
                <div class="grid grid-cols-1 gap-1 text-xs text-[#787774] bg-[#F7F6F3] p-3 rounded-md border border-[#EAEAEA] font-mono">
                    <div><span class="text-[#111111] font-semibold">Ketua (Angga Nugraha):</span> ketua@awapsi.test</div>
                    <div><span class="text-[#111111] font-semibold">Manager Penugasan:</span> manager@awapsi.test</div>
                    <div><span class="text-[#111111] font-semibold">Wasit:</span> wasit1@awapsi.test s/d wasit10@awapsi.test</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
