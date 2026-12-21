@extends('layouts.app')

@section('title', 'Edit Surat Penugasan')
@section('page-title', 'Edit / Revisi Surat Penugasan')

@section('breadcrumb')
    <span>/</span>
    <a href="{{ route('surat-tugas.index') }}" class="hover:text-[#172B21]">Surat Penugasan</a>
    <span>/</span>
    <span class="text-[#172B21] font-semibold">Ubah</span>
@endsection

@section('content')
<div class="max-w-5xl space-y-4">
    @if($suratTugas->status_surat === 'Perlu Revisi' && $suratTugas->verifikasi->isNotEmpty())
        <div class="bg-rose-50 border border-rose-200 rounded-xl p-4 text-xs text-rose-800">
            <div class="font-bold mb-1">Catatan Revisi dari Ketua AWAPSI:</div>
            <p>{{ $suratTugas->verifikasi->first()->catatan }}</p>
        </div>
    @endif

    <div class="aw-panel p-6">
        <form method="POST" action="{{ route('surat-tugas.update', $suratTugas) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#172B21] mb-1">Tanggal Pembuatan *</label>
                    <input type="date" name="tanggal_pembuatan" value="{{ old('tanggal_pembuatan', $suratTugas->tanggal_pembuatan->format('Y-m-d')) }}" required class="aw-input">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#172B21] mb-1">Nama Pertandingan / Kegiatan *</label>
                    <input type="text" id="nama_pertandingan" name="nama_pertandingan" value="{{ old('nama_pertandingan', $suratTugas->nama_pertandingan) }}" required class="aw-input">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#172B21] mb-1">Tempat Penugasan *</label>
                    <input type="text" id="tempat_penugasan" name="tempat_penugasan" value="{{ old('tempat_penugasan', $suratTugas->tempat_penugasan) }}" required class="aw-input">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#172B21] mb-1">Tanggal Pertandingan Dimulai *</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', $suratTugas->tanggal_mulai?->format('Y-m-d')) }}" required class="aw-input">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#172B21] mb-1">Tanggal Pertandingan Berakhir *</label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', $suratTugas->tanggal_selesai?->format('Y-m-d')) }}" required class="aw-input">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#172B21] mb-1">Sekretaris Penandatangan</label>
                    <input type="text" name="nama_sekretaris" value="{{ old('nama_sekretaris', $suratTugas->nama_sekretaris ?? 'Ahmad Djohara') }}" class="aw-input">
                </div>
            </div>

            <div class="border-t border-[#E2E8F0] pt-5 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-[#172B21]">Daftar Penugasan Wasit (A–Z)</h3>
                    <button type="button" onclick="tambahBaris()" class="btn-secondary">+ Tambah Baris</button>
                </div>

                <div id="penugasan-container" class="space-y-3">
                    @php
                        $rows = old('penugasan', $suratTugas->penugasan->map(fn($p) => [
                            'wasit_id' => $p->wasit_id,
                            'peran_wasit' => $p->peran_wasit,
                        ])->toArray());
                    @endphp
                    @foreach($rows as $idx => $row)
                        <div class="penugasan-row grid grid-cols-1 md:grid-cols-12 gap-3 p-3 bg-[#F8FAF8] rounded-lg border border-[#E2E8F0] items-end">
                            <div class="md:col-span-7">
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Wasit (A–Z) *</label>
                                <select name="penugasan[{{ $idx }}][wasit_id]" data-selected="{{ $row['wasit_id'] ?? '' }}" required class="wasit-select aw-input text-xs py-2">
                                    @foreach($wasitList as $w)
                                        <option value="{{ $w->id }}" @selected(($row['wasit_id'] ?? '') == $w->id)>
                                            {{ $w->user->name }} ({{ $w->jenjang }})
                                        </option>
                                    @endforeach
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
                <a href="{{ route('surat-tugas.show', $suratTugas) }}" class="btn-secondary w-full sm:w-auto">Batal</a>
                <button type="submit" name="aksi" value="draft" class="btn-secondary w-full sm:w-auto">Simpan Perubahan</button>
                <button type="submit" name="aksi" value="ajukan" class="btn-primary w-full sm:w-auto">Simpan &amp; Ajukan ke Ketua</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let rowIdx = {{ count($rows) }};
    let cachedWasit = [];
    const tglMulaiInput = document.getElementById('tanggal_mulai');
    const tglSelesaiInput = document.getElementById('tanggal_selesai');

    async function muatKetersediaanWasit() {
        const mulai = tglMulaiInput.value;
        const selesai = tglSelesaiInput.value;
        if (!mulai || !selesai || selesai < mulai) return;

        const url = `{{ route('surat-tugas.cek-ketersediaan') }}?tanggal_mulai=${encodeURIComponent(mulai)}&tanggal_selesai=${encodeURIComponent(selesai)}&ignore_surat_id={{ $suratTugas->id }}`;
        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;
        const data = await res.json();
        cachedWasit = data.wasit || [];
        renderAllWasitSelects();
    }

    function renderAllWasitSelects() {
        document.querySelectorAll('.wasit-select').forEach(sel => {
            const currentVal = sel.value || sel.dataset.selected || '';
            sel.innerHTML = '<option value="">-- Pilih Wasit --</option>';
            cachedWasit.forEach(w => {
                const opt = document.createElement('option');
                opt.value = w.id;
                opt.textContent = `${w.nama} (${w.jenjang}) — ${w.tersedia ? 'Tersedia' : 'Tidak Tersedia'}`;
                if (!w.tersedia) opt.disabled = true;
                if (String(currentVal) === String(w.id)) opt.selected = true;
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
            sel.selectedIndex = 0;
        });
        container.appendChild(template);
        rowIdx++;
    }
    function hapusBaris(btn) {
        const rows = document.querySelectorAll('.penugasan-row');
        if (rows.length > 1) {
            btn.closest('.penugasan-row').remove();
        }
    }
</script>
@endpush
@endsection
