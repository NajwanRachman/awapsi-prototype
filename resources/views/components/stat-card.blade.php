@props(['title', 'value', 'subtitle' => null, 'accent' => 'green'])

@php
    $accents = [
        'green' => 'border-l-4 border-l-[#166534]',
        'emerald' => 'border-l-4 border-l-[#16A34A]',
        'gold' => 'border-l-4 border-l-[#D4A017]',
        'amber' => 'border-l-4 border-l-amber-500',
        'rose' => 'border-l-4 border-l-rose-600',
        'blue' => 'border-l-4 border-l-[#16A34A]',
        'navy' => 'border-l-4 border-l-[#14532D]',
    ];
    $accentClass = $accents[$accent] ?? $accents['green'];
@endphp

<div class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs hover:shadow-sm transition {{ $accentClass }}">
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">{{ $title }}</p>
            <p class="mt-2 text-2xl font-extrabold text-[#172B21]">{{ $value }}</p>
            @if($subtitle)
                <p class="mt-1 text-xs text-[#64748B]">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
</div>
