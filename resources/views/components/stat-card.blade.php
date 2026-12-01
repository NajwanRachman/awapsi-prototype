@props(['title', 'value', 'subtitle' => null, 'accent' => 'default'])

<div class="bg-[#FFFFFF] rounded-md border border-[#E2E8F0] px-4 py-3.5">
    <p class="text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">{{ $title }}</p>
    <p class="mt-1.5 text-2xl font-bold text-[#172B21] tabular-nums">{{ $value }}</p>
    @if($subtitle)
        <p class="mt-1 text-xs text-[#64748B]">{{ $subtitle }}</p>
    @endif
</div>
