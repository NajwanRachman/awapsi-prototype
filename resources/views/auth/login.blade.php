@extends('layouts.guest')

@section('title', 'Masuk — AWAPSI Kab. Bandung')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 bg-[#F8FAF8]">
    <div class="w-full max-w-md bg-[#FFFFFF] border border-[#E2E8F0] rounded-lg overflow-hidden">
        <div class="bg-[#14532D] px-6 py-5 text-white flex items-center gap-3">
            <div class="w-9 h-9 rounded bg-[#166534] border border-[#D4A017] text-white font-mono font-bold flex items-center justify-center text-xs shrink-0">
                AW
            </div>
            <div>
                <h1 class="text-sm font-bold tracking-tight">AWAPSI Kabupaten Bandung</h1>
                <p class="text-xs text-emerald-100/80">Administrasi Surat Tugas &amp; Laporan Wasit</p>
            </div>
        </div>

        <div class="p-6">
            @if (session('success'))
                <div class="mb-4 rounded border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs text-[#14532D]">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold text-[#172B21] mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="ketua@awapsi.test" class="aw-input">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-[#172B21] mb-1">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Password" class="aw-input">
                </div>

                <label for="remember" class="inline-flex items-center gap-2 text-xs text-[#64748B]">
                    <input type="checkbox" id="remember" name="remember" class="rounded border-slate-300 text-[#166534] focus:ring-[#166534]">
                    <span>Ingat sesi</span>
                </label>

                <button type="submit" data-loading-text="Memproses..." class="btn-primary w-full py-2">
                    Masuk
                </button>
            </form>

            <div class="mt-5 pt-4 border-t border-[#E2E8F0] text-[11px] text-[#64748B] space-y-1 font-mono">
                <div class="font-sans font-semibold text-[#172B21] mb-1">Akun Demo (password: password)</div>
                <div>Ketua: ketua@awapsi.test</div>
                <div>Manager: manager@awapsi.test</div>
                <div>Wasit: wasit1@awapsi.test - wasit10@awapsi.test</div>
            </div>
        </div>
    </div>
</div>
@endsection
