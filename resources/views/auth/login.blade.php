@extends('layouts.guest')

@section('title', 'Login Aplikasi AWAPSI')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 sm:p-6 bg-[#F8FAF8]">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-lg border border-[#E2E8F0] overflow-hidden grid grid-cols-1 md:grid-cols-12">
        {{-- Panel Identitas Hijau Kabupaten Bandung --}}
        <div class="md:col-span-5 bg-[#14532D] text-white p-7 sm:p-8 flex flex-col justify-between relative overflow-hidden">
            {{-- Garis Lapangan Minimalis --}}
            <div class="absolute -right-12 -bottom-12 w-48 h-48 rounded-full border border-white/10 pointer-events-none"></div>
            <div class="absolute -right-4 -bottom-4 w-28 h-28 rounded-full border border-[#D4A017]/30 pointer-events-none"></div>

            <div>
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-[#16A34A] text-white font-extrabold flex items-center justify-center text-base shadow-sm ring-2 ring-[#D4A017]">
                        AW
                    </div>
                    <div>
                        <div class="text-xs font-bold uppercase tracking-widest text-[#86EFAC]">Organisasi Perwasitan</div>
                        <h1 class="text-base font-extrabold tracking-tight text-white">AWAPSI KAB. BANDUNG</h1>
                    </div>
                </div>

                <div class="mt-8">
                    <h2 class="text-xl font-bold leading-snug text-white">Aplikasi Pengelolaan Surat Tugas &amp; Laporan Wasit</h2>
                    <p class="mt-2.5 text-xs text-emerald-100/80 leading-relaxed">
                        Platform terpadu untuk pengelolaan master wasit, penerbitan surat penugasan resmi, verifikasi Ketua, Match Summary, dan laporan khusus pertandingan.
                    </p>
                </div>
            </div>

            <div class="mt-8 pt-5 border-t border-white/15 text-[11px] text-emerald-200/80 flex items-center justify-between">
                <span>Kabupaten Bandung</span>
                <span class="text-[#D4A017] font-semibold">Sports Governance</span>
            </div>
        </div>

        {{-- Form Login --}}
        <div class="md:col-span-7 p-7 sm:p-9 flex flex-col justify-center">
            <div class="mb-6">
                <h2 class="text-xl font-extrabold text-[#172B21]">Masuk ke Sistem</h2>
                <p class="text-xs text-[#64748B] mt-1">Gunakan akun Ketua, Manager Penugasan, atau Wasit yang terdaftar.</p>
            </div>

            @if (session('success'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-[#DCFCE7] px-3.5 py-2.5 text-xs text-[#14532D] font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-700 font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold text-[#172B21] mb-1.5">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="contoh: ketua@awapsi.test"
                           class="aw-input">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-[#172B21] mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Masukkan password"
                           class="aw-input">
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs text-[#64748B] cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#166534] focus:ring-[#166534]">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit" data-loading-text="Memproses..."
                        class="w-full py-2.5 px-4 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-sm font-semibold shadow-xs transition cursor-pointer">
                    Masuk ke Aplikasi
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-[#E2E8F0]">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B] mb-2">Akun Demo (Password: <code class="text-[#172B21]">password</code>)</p>
                <div class="grid grid-cols-1 gap-1 text-xs text-[#64748B] bg-[#F8FAF8] p-3 rounded-lg border border-[#E2E8F0]">
                    <div><span class="font-semibold text-[#172B21]">Ketua (Angga Nugraha):</span> ketua@awapsi.test</div>
                    <div><span class="font-semibold text-[#172B21]">Manager Penugasan:</span> manager@awapsi.test</div>
                    <div><span class="font-semibold text-[#172B21]">Wasit:</span> wasit1@awapsi.test s/d wasit10@awapsi.test</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
