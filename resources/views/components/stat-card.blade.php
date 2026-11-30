@props(['title', 'value', 'subtitle' => null, 'accent' => 'default'])

<div class="bg-[#FFFFFF] rounded-lg border border-[#EAEAEA] p-5 transition hover:shadow-[0_2px_8px_rgba(0,0,0,0.04)]">
    <p class="text-[11px] font-medium uppercase tracking-wider text-[#787774]">{{ $title }}</p>
    <p class="mt-2 font-serif text-3xl font-semibold text-[#111111] tracking-tight">{{ $value }}</p>
    @if($subtitle)
        <p class="mt-1.5 text-xs text-[#787774]">{{ $subtitle }}</p>
    @endif
</div>
