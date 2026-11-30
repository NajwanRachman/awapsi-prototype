@extends('layouts.app')

@section('title', 'Buat Surat Penugasan')
@section('page-title', 'Buat Surat Penugasan Baru')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('surat-tugas.index') }}" class="hover:text-[#166534]">Surat Penugasan</a>
    <span>/</span>
    <span class="text-slate-800">Buat Baru</span>
@endsection

@section('content')
<div class="max-w-5xl bg-white rounded-xl border border-[#E2E8F0] shadow-xs p-6">
    <form method="POST" action="{{ route('surat-tugas.store') }}" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pembuatan *</label>
                <input type="date" name="tanggal_pembuatan" value="{{ old('tanggal_pembuatan', date('Y-m-d')) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tempat Penugasan *</label>
                <input type="text" name="tempat_penugasan" value="{{ old('tempat_penugasan') }}" required placeholder="Contoh: Stadion Si Jalak Harupat, Soreang" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Tujuan Penugasan *</label>
            <textarea name="tujuan_penugasan" rows="2" required placeholder="Contoh: Penugasan Perangkat Pertandingan Liga Askab PSSI Kab. Bandung Pekan 3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('tujuan_penugasan') }}</textarea>
        </div>

        <div class="border-t border-[#E2E8F0] pt-5">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="text-sm font-bold text-[#172B21]">Daftar Penugasan Wasit</h3>
                    <p class="text-xs text-[#64748B]">Sistem otomatis memvalidasi ketersediaan (BR-12) dan benturan jadwal (BR-13).</p>
                </div>
                <button type="button" onclick="tambahBaris()" class="px-3 py-1.5 rounded-lg bg-[#14532D] hover:bg-[#166534] text-white text-xs font-semibold cursor-pointer">+ Tambah Baris</button>
            </div>

            <div id="penugasan-container" class="space-y-3">
                @php
                    $oldRows = old('penugasan', [['pertandingan_id' => '', 'wasit_id' => '', 'peran_wasit' => 'Wasit Utama']]);
                @endphp
                @foreach($oldRows as $idx => $row)
                    <div class="penugasan-row grid grid-cols-1 md:grid-cols-12 gap-3 p-3 bg-[#F8FAF8] rounded-lg border border-[#E2E8F0] items-end">
                        <div class="md:col-span-5">
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pertandingan *</label>
                            <select name="penugasan[{{ $idx }}][pertandingan_id]" required class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs">
                                <option value="">-- Pilih Pertandingan --</option>
                                @foreach($pertandinganList as $ptg)
                                    <option value="{{ $ptg->id }}" @selected(($row['pertandingan_id'] ?? '') == $ptg->id)>
                                        {{ $ptg->nomor_pertandingan }}: {{ $ptg->tajuk }} ({{ $ptg->tanggal_pertandingan->format('d/m/Y') }} {{ substr($ptg->jam_kick_off, 0, 5) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Wasit *</label>
                            <select name="penugasan[{{ $idx }}][wasit_id]" required class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs">
                                <option value="">-- Pilih Wasit --</option>
                                @foreach($wasitList as $w)
                                    <option value="{{ $w->id }}" @selected(($row['wasit_id'] ?? '') == $w->id)>
                                        {{ $w->user->name }} ({{ $w->jenjang }} - {{ ucfirst($w->status_ketersediaan) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Peran *</label>
                            <select name="penugasan[{{ $idx }}][peran_wasit]" required class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs">
                                @foreach(['Wasit Utama', 'Asisten Wasit 1', 'Asisten Wasit 2', 'Wasit Cadangan'] as $peran)
                                    <option value="{{ $peran }}" @selected(($row['peran_wasit'] ?? '') === $peran)>{{ $peran }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-1">
                            <button type="button" onclick="hapusBaris(this)" class="w-full px-2 py-2 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold cursor-pointer">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#E2E8F0]">
            <a href="{{ route('surat-tugas.index') }}" class="px-4 py-2 rounded-lg border border-[#E2E8F0] text-xs font-semibold text-slate-700 hover:bg-[#F8FAF8]">Batal</a>
            <button type="submit" data-loading-text="Menyimpan..." class="px-5 py-2 rounded-lg bg-[#166534] hover:bg-[#14532D] text-white text-xs font-semibold cursor-pointer">Simpan sebagai Draft</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    let rowIdx = {{ count($oldRows) }};
    function tambahBaris() {
        const container = document.getElementById('penugasan-container');
        const template = container.querySelector('.penugasan-row').cloneNode(true);
        template.querySelectorAll('select').forEach(sel => {
            sel.name = sel.name.replace(/\[\d+\]/, `[${rowIdx}]`);
            sel.selectedIndex = 0;
        });
        container.appendChild(template);
        rowIdx++;
    }
    function hapusBaris(btn) {
        const rows = document.querySelectorAll('.penugasan-row');
        if (rows.length > 1) {
            btn.closest('.penugasan-row').remove();
        } else {
            alert('Minimal harus terdapat satu baris penugasan.');
        }
    }
</script>
@endpush
@endsection
