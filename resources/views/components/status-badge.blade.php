@props(['status'])

@php
    $map = [
        'Draft' => 'bg-slate-100 text-slate-700 border-slate-200',
        'Diajukan' => 'bg-amber-50 text-amber-800 border-amber-200',
        'Terkirim' => 'bg-amber-50 text-amber-800 border-amber-200',
        'Perlu Revisi' => 'bg-rose-50 text-rose-700 border-rose-200',
        'Disetujui' => 'bg-sky-50 text-sky-800 border-sky-200',
        'Terbit' => 'bg-emerald-50 text-[#166534] border-emerald-200',
        'Terdokumentasi' => 'bg-emerald-50 text-[#166534] border-emerald-200',
        'Dilaporkan' => 'bg-amber-50 text-amber-800 border-amber-200',
        'Ditinjau' => 'bg-sky-50 text-sky-800 border-sky-200',
        'Selesai' => 'bg-emerald-50 text-[#166534] border-emerald-200',
        'aktif' => 'bg-emerald-50 text-[#166534] border-emerald-200',
        'nonaktif' => 'bg-rose-50 text-rose-700 border-rose-200',
        'tersedia' => 'bg-emerald-50 text-[#166534] border-emerald-200',
        'berhalangan' => 'bg-amber-50 text-amber-800 border-amber-200',
        'C1' => 'bg-amber-50 text-amber-800 border-amber-200',
        'C2' => 'bg-emerald-50 text-[#166534] border-emerald-200',
        'C3' => 'bg-slate-100 text-slate-700 border-slate-200',
    ];
    $classes = $map[$status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded text-[11px] font-semibold border {$classes}"]) }}>
    {{ ucfirst($status) }}
</span>
