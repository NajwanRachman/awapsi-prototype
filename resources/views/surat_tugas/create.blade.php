@extends('layouts.app')

@section('title', 'Buat Surat Penugasan')
@section('page-title', 'Buat Surat Penugasan Baru')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('surat-tugas.index') }}" class="hover:text-[#172B21]">Surat Penugasan</a>
    <span>/</span>
    <span class="text-[#172B21] font-semibold">Buat Baru</span>
@endsection

@section('content')
<div class="max-w-5xl aw-panel p-4 sm:p-6">
    <form method="POST" action="{{ route('surat-tugas.store') }}" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-[#172B21] mb-1">Tanggal Pembuatan *</label>
                <input type="date" name="tanggal_pembuatan" value="{{ old('tanggal_pembuatan', date('Y-m-d')) }}" required class="aw-input">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#172B21] mb-1">Nama Pertandingan / Kegiatan *</label>
                <input type="text" id="nama_pertandingan" name="nama_pertandingan" value="{{ old('nama_pertandingan') }}" required placeholder="Contoh: Piala Soeratin U13, U15 & U17" class="aw-input">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#172B21] mb-1">Tempat Penugasan *</label>
                <input type="text" id="tempat_penugasan" name="tempat_penugasan" value="{{ old('tempat_penugasan') }}" required placeholder="Contoh: Stdn. Si Jalak Harupat Kab. Bandung" class="aw-input">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#172B21] mb-1">Tanggal Pertandingan Dimulai *</label>
                <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required class="aw-input">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#172B21] mb-1">Tanggal Pertandingan Berakhir *</label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required class="aw-input">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#172B21] mb-1">Sekretaris Penandatangan</label>
                <input type="text" name="nama_sekretaris" value="{{ old('nama_sekretaris', 'Ahmad Djohara') }}" placeholder="Nama Sekretaris" class="aw-input">
            </div>
        </div>

        <div class="border-t border-[#E2E8F0] pt-5 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-bold text-[#172B21]">Daftar Penugasan Wasit</h3>
                    <p class="text-xs text-[#64748B]">Pilih wasit (urut A–Z) dan perannya berdasarkan rentang tanggal di atas.</p>
                </div>
                <button type="button" onclick="tambahBaris()" class="btn-secondary shrink-0">+ Tambah Baris</button>
            </div>

            <div id="nb-tanggal" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
                <strong>NB:</strong> Harap isi <strong>Tanggal Pertandingan Dimulai</strong> dan <strong>Tanggal Pertandingan Berakhir</strong> terlebih dahulu sebelum memilih wasit. Pilihan wasit akan aktif otomatis setelah rentang tanggal diisi.
            </div>

            <div id="penugasan-container" class="space-y-3">
                @php
                    $oldRows = old('penugasan', [['wasit_id' => '', 'peran_wasit' => 'Wasit Utama']]);
                @endphp
                @foreach($oldRows as $idx => $row)
                    <div class="penugasan-row grid grid-cols-1 md:grid-cols-12 gap-3 p-3 bg-[#F8FAF8] rounded-lg border border-[#E2E8F0] items-end">
                        <div class="md:col-span-7">
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Wasit (A–Z) *</label>
                            <select name="penugasan[{{ $idx }}][wasit_id]" data-selected="{{ $row['wasit_id'] ?? '' }}" required disabled class="wasit-select aw-input text-xs py-2 disabled:bg-slate-100 disabled:text-slate-400">
                                <option value="">-- Isi rentang tanggal terlebih dahulu --</option>
                            </select>
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Peran *</label>
                            <select name="penugasan[{{ $idx }}][peran_wasit]" required class="peran-select aw-input text-xs py-2">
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

        <div class="flex flex-col-reverse sm:flex-row sm:flex-wrap sm:items-center sm:justify-end gap-2.5 pt-4 border-t border-[#E2E8F0]">
            <a href="{{ route('surat-tugas.index') }}" class="btn-secondary w-full sm:w-auto">Batal</a>
            <button type="submit" name="aksi" value="draft" class="btn-secondary w-full sm:w-auto">Simpan sebagai Draft</button>
            <button type="submit" name="aksi" value="ajukan" class="btn-primary w-full sm:w-auto">Simpan &amp; Langsung Ajukan ke Ketua</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    let rowIdx = {{ count($oldRows) }};
    let cachedWasit = [];

    const tglMulaiInput = document.getElementById('tanggal_mulai');
    const tglSelesaiInput = document.getElementById('tanggal_selesai');
    const nbBox = document.getElementById('nb-tanggal');

    async function muatKetersediaanWasit() {
        const mulai = tglMulaiInput.value;
        const selesai = tglSelesaiInput.value;

        if (!mulai || !selesai || selesai < mulai) {
            cachedWasit = [];
            nbBox.classList.remove('hidden');
            document.querySelectorAll('.wasit-select').forEach(sel => {
                sel.disabled = true;
                sel.innerHTML = '<option value="">-- Isi rentang tanggal terlebih dahulu --</option>';
            });
            return;
        }

        nbBox.classList.add('hidden');
        const url = `{{ route('surat-tugas.cek-ketersediaan') }}?tanggal_mulai=${encodeURIComponent(mulai)}&tanggal_selesai=${encodeURIComponent(selesai)}`;
        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;

        const data = await res.json();
        cachedWasit = data.wasit || [];
        renderAllWasitSelects();
    }

    function renderAllWasitSelects() {
        document.querySelectorAll('.wasit-select').forEach(sel => {
            const currentVal = sel.value || sel.dataset.selected || '';
            sel.disabled = false;
            sel.innerHTML = '<option value="">-- Pilih Wasit --</option>';
            cachedWasit.forEach(w => {
                const opt = document.createElement('option');
                opt.value = w.id;
                opt.textContent = `${w.nama} (${w.jenjang}) — ${w.tersedia ? 'Tersedia' : 'Tidak Tersedia'}`;
                if (!w.tersedia) opt.disabled = true;
                if (String(currentVal) === String(w.id) && w.tersedia) opt.selected = true;
                sel.appendChild(opt);
            });
            sel.dataset.selected = '';
        });
    }

    [tglMulaiInput, tglSelesaiInput].forEach(el => el.addEventListener('change', muatKetersediaanWasit));
    if (tglMulaiInput.value && tglSelesaiInput.value) {
        muatKetersediaanWasit();
    }

    function tambahBaris() {
        const container = document.getElementById('penugasan-container');
        const template = container.querySelector('.penugasan-row').cloneNode(true);
        template.querySelectorAll('select').forEach(sel => {
            sel.name = sel.name.replace(/\[\d+\]/, `[${rowIdx}]`);
            if (sel.classList.contains('wasit-select')) sel.dataset.selected = '';
            sel.selectedIndex = 0;
        });
        container.appendChild(template);
        rowIdx++;
        if (cachedWasit.length > 0) renderAllWasitSelects();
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
