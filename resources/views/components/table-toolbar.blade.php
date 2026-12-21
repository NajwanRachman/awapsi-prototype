@props([
    'action',
    'resetUrl' => null,
    'searchName' => 'q',
    'searchValue' => null,
    'searchPlaceholder' => 'Cari data...',
    'perPageName' => 'per_page',
    'perPage' => 10,
    'perPageOptions' => [5, 10, 15, 25, 50, 100],
    'submitLabel' => 'Cari',
])

@php
    $currentSearch = $searchValue ?? request($searchName);
    $currentPerPage = (int) ($perPage ?? request($perPageName, 10));
    $targetReset = $resetUrl ?? $action;
@endphp

<form method="GET" action="{{ $action }}" class="aw-panel p-3">
    <div class="flex flex-col sm:flex-row sm:flex-wrap lg:flex-nowrap items-stretch lg:items-center gap-2">
        {{-- Search Input (kiri) --}}
        <div class="relative flex-1 min-w-0 lg:min-w-[160px]">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#64748B]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input
                type="text"
                name="{{ $searchName }}"
                value="{{ $currentSearch }}"
                placeholder="{{ $searchPlaceholder }}"
                class="aw-input pl-9 min-h-[40px]"
            >
        </div>

        {{-- Filter Tambahan (sebelah search) --}}
        @if(trim((string) $slot) !== '')
            <div class="flex flex-col sm:flex-row sm:flex-wrap lg:flex-nowrap items-stretch sm:items-center gap-2 shrink-0 [&>.aw-input]:w-full [&>.aw-input]:sm:w-auto [&>.aw-input]:lg:max-w-[145px]">
                {{ $slot }}
            </div>
        @endif

        {{-- Show Entries & Tombol Aksi (kanan) --}}
        <div class="flex flex-wrap lg:flex-nowrap items-center gap-2 shrink-0 lg:ml-auto">
            <label class="inline-flex items-center gap-1.5 text-xs text-[#64748B]">
                <span class="font-medium whitespace-nowrap">Tampilkan</span>
                <select name="{{ $perPageName }}" onchange="this.form.submit()" class="aw-input !w-auto min-h-[40px] pr-7" aria-label="Tampilkan jumlah data per halaman">
                    @foreach($perPageOptions as $opt)
                        <option value="{{ $opt }}" @selected($currentPerPage === (int) $opt)>{{ $opt }}</option>
                    @endforeach
                </select>
            </label>

            <button type="submit" class="btn-primary min-h-[40px] whitespace-nowrap">{{ $submitLabel }}</button>
            <a href="{{ $targetReset }}" class="btn-secondary min-h-[40px] inline-flex items-center whitespace-nowrap">Reset</a>

            @if(isset($actions))
                {{ $actions }}
            @endif
        </div>
    </div>
</form>
