@props(['title' => 'Belum ada data', 'description' => 'Data belum tersedia.'])

<div class="text-center py-8 px-4 text-xs text-[#64748B]">
    <div class="font-semibold text-[#172B21]">{{ $title }}</div>
    <p class="mt-1">{{ $description }}</p>
    @if(isset($action))
        <div class="mt-3">{{ $action }}</div>
    @endif
</div>
