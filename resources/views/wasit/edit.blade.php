@extends('layouts.app')

@section('title', 'Edit Data Wasit')
@section('page-title', 'Edit Data Wasit')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('wasit.index') }}" class="hover:text-[#166534]">Data Master Wasit</a>
    <span>/</span>
    <span class="text-slate-800">Edit</span>
@endsection

@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-[#E2E8F0] shadow-xs p-6">
    <form method="POST" action="{{ route('wasit.update', $wasit) }}" class="space-y-5">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $wasit->user->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#166534] outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email Akun *</label>
                <input type="email" name="email" value="{{ old('email', $wasit->user->email) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#166534] outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password Baru (Opsional)</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#166534] outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Lisensi *</label>
                <input type="text" name="nomor_lisensi" value="{{ old('nomor_lisensi', $wasit->nomor_lisensi) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#166534] outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenjang Wasit *</label>
                <select name="jenjang" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#166534] outline-none">
                    <option value="C3" @selected(old('jenjang', $wasit->jenjang) === 'C3')>C3 (Kabupaten)</option>
                    <option value="C2" @selected(old('jenjang', $wasit->jenjang) === 'C2')>C2 (Provinsi)</option>
                    <option value="C1" @selected(old('jenjang', $wasit->jenjang) === 'C1')>C1 (Nasional)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Status Akun *</label>
                <select name="status_akun" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#166534] outline-none">
                    <option value="aktif" @selected(old('status_akun', $wasit->user->status_akun) === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status_akun', $wasit->user->status_akun) === 'nonaktif')>Nonaktif</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Status Ketersediaan *</label>
                <select name="status_ketersediaan" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#166534] outline-none">
                    <option value="tersedia" @selected(old('status_ketersediaan', $wasit->status_ketersediaan) === 'tersedia')>Tersedia</option>
                    <option value="berhalangan" @selected(old('status_ketersediaan', $wasit->status_ketersediaan) === 'berhalangan')>Berhalangan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">No. Telepon</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon', $wasit->no_telepon) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#166534] outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $wasit->tanggal_lahir?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#166534] outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Ketersediaan</label>
            <input type="text" name="catatan_ketersediaan" value="{{ old('catatan_ketersediaan', $wasit->catatan_ketersediaan) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#166534] outline-none">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap</label>
            <textarea name="alamat" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#166534] outline-none">{{ old('alamat', $wasit->alamat) }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E2E8F0]">
            <a href="{{ route('wasit.show', $wasit) }}" class="px-4 py-2 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-slate-700 hover:bg-[#F8FAF8]">Batal</a>
            <button type="submit" data-loading-text="Menyimpan..." class="px-5 py-2 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-xs font-semibold cursor-pointer">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
