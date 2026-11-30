@props(['title' => 'Belum ada data', 'description' => 'Data belum tersedia untuk kriteria ini.'])

<div class="text-center py-12 px-4 bg-[#FBFBFA] rounded-lg border border-dashed border-[#DCDCD8]">
    <h3 class="text-sm font-semibold text-[#111111]">{{ $title }}</h3>
    <p class="mt-1 text-xs text-[#787774] max-w-sm mx-auto">{{ $description }}</p>
    @if(isset($action))
        <div class="mt-4">{{ $action }}</div>
    @endif
</div>
