@extends('layouts.app')

@section('title', 'Buat Laporan Khusus')
@section('page-title', 'Buat Laporan Khusus Pertandingan')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('laporan-khusus.index') }}" class="hover:text-[#166534]">Laporan Khusus</a>
    <span>/</span>
    <span class="text-slate-800">Buat Baru</span>
@endsection

@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-[#E2E8F0] shadow-xs p-6">
    <form method="POST" action="{{ route('laporan-khusus.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Pertandingan Terkait *</label>
            <select name="pertandingan_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">-- Pilih Pertandingan --</option>
                @foreach($pertandinganList as $ptg)
                    <option value="{{ $ptg->id }}" @selected(old('pertandingan_id') == $ptg->id)>
                        {{ $ptg->nomor_pertandingan }}: {{ $ptg->tajuk }} ({{ $ptg->tanggal_pertandingan->format('d M Y') }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kejadian *</label>
                <input type="text" name="jenis_kejadian" value="{{ old('jenis_kejadian') }}" required placeholder="Contoh: Kericuhan Suporter / Tindakan Kekerasan" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Laporan *</label>
                <input type="date" name="tanggal_laporan" value="{{ old('tanggal_laporan', date('Y-m-d')) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Kronologi Kejadian *</label>
            <textarea name="kronologi" rows="4" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('kronologi') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Tindakan yang Dilakukan *</label>
            <textarea name="tindakan" rows="3" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('tindakan') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Bukti Pendukung (Opsional, JPG/PNG/PDF/DOC max 5MB per file)</label>
            <input type="file" name="lampiran[]" multiple class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-700 file:font-semibold">
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-[#E2E8F0]">
            <a href="{{ route('laporan-khusus.index') }}" class="px-4 py-2 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" data-loading-text="Mengirim..." class="px-5 py-2 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-xs font-semibold cursor-pointer">Kirim Laporan Khusus</button>
        </div>
    </form>
</div>
@endsection
