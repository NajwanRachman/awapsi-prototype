@props(['status'])

@php
    $map = [
        'Draft' => 'bg-slate-100 text-slate-700 border-slate-200',
        'Diajukan' => 'bg-amber-50 text-amber-800 border-amber-200',
        'Terkirim' => 'bg-amber-50 text-amber-800 border-amber-200',
        'Perlu Revisi' => 'bg-rose-50 text-rose-700 border-rose-200',
        'Disetujui' => 'bg-blue-50 text-blue-700 border-blue-200',
        'Terbit' => 'bg-[#DCFCE7] text-[#166534] border-emerald-200',
        'Terdokumentasi' => 'bg-[#DCFCE7] text-[#166534] border-emerald-200',
        'Dilaporkan' => 'bg-amber-50 text-amber-800 border-amber-200',
        'Ditinjau' => 'bg-blue-50 text-blue-700 border-blue-200',
        'Selesai' => 'bg-[#DCFCE7] text-[#166534] border-emerald-200',
        'aktif' => 'bg-[#DCFCE7] text-[#166534] border-emerald-200',
        'nonaktif' => 'bg-rose-50 text-rose-700 border-rose-200',
        'tersedia' => 'bg-[#DCFCE7] text-[#166534] border-emerald-200',
        'berhalangan' => 'bg-amber-50 text-amber-800 border-amber-200',
        'C1' => 'bg-amber-50 text-amber-800 border-amber-300',
        'C2' => 'bg-[#DCFCE7] text-[#166534] border-emerald-200',
        'C3' => 'bg-slate-100 text-slate-700 border-slate-200',
    ];
    $classes = $map[$status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-xs font-semibold border {$classes}"]) }}>
    {{ ucfirst($status) }}
</span>
