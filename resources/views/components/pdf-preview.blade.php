@props([
    'title',
    'subtitle' => null,
    'available' => false,
    'missingFile' => false,
    'unavailableMessage' => 'Dokumen PDF belum tersedia.',
    'previewUrl' => null,
    'downloadUrl' => null,
])

@php
    $viewerId = 'pdf-preview-' . \Illuminate\Support\Str::random(8);
@endphp

<section aria-labelledby="{{ $viewerId }}-title" class="aw-panel overflow-hidden">
    <div class="px-4 sm:px-5 py-3.5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h3 id="{{ $viewerId }}-title" class="text-sm font-bold text-[#172B21]">{{ $title }}</h3>
            @if($subtitle)
                <p class="text-xs text-[#64748B] mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>

        @if($available && ! $missingFile && $previewUrl)
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ $previewUrl }}" target="_blank" rel="noopener noreferrer" class="btn-secondary min-h-[40px] inline-flex items-center justify-center text-xs">
                    Buka di Tab Baru
                </a>
                @if($downloadUrl)
                    <a href="{{ $downloadUrl }}" class="btn-primary min-h-[40px] inline-flex items-center justify-center text-xs">
                        Download PDF
                    </a>
                @endif
            </div>
        @endif
    </div>

    <div class="p-3 sm:p-4 bg-[#F8FAF8]">
        @if(! $available)
            <div class="rounded-lg border border-[#E2E8F0] bg-white px-4 py-6 text-center">
                <p class="text-sm font-semibold text-[#172B21]">Dokumen PDF belum tersedia.</p>
                @if($unavailableMessage && $unavailableMessage !== 'Dokumen PDF belum tersedia.')
                    <p class="text-xs text-[#64748B] mt-1">{{ $unavailableMessage }}</p>
                @endif
            </div>
        @elseif($missingFile)
            <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-6 text-center">
                <p class="text-sm font-semibold text-rose-800">File dokumen PDF tidak ditemukan.</p>
                <p class="text-xs text-rose-700 mt-1">Berkas PDF pada penyimpanan tidak tersedia atau telah dipindahkan.</p>
            </div>
        @elseif($previewUrl)
            <div id="{{ $viewerId }}-error" class="hidden rounded-lg border border-amber-200 bg-amber-50 p-4 mb-3 text-xs text-amber-900">
                <p class="font-semibold">Dokumen PDF gagal dimuat di halaman ini.</p>
                <p class="mt-1">Silakan coba buka dokumen di tab baru atau unduh langsung.</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ $previewUrl }}" target="_blank" rel="noopener noreferrer" class="btn-secondary text-xs min-h-[40px] inline-flex items-center">Buka di Tab Baru</a>
                    @if($downloadUrl)
                        <a href="{{ $downloadUrl }}" class="btn-primary text-xs min-h-[40px] inline-flex items-center">Download PDF</a>
                    @endif
                </div>
            </div>

            <div class="w-full max-w-4xl mx-auto overflow-hidden rounded-lg border border-[#E2E8F0] bg-white">
                <iframe
                    id="{{ $viewerId }}-frame"
                    src="{{ $previewUrl }}#view=FitH"
                    title="{{ $title }}"
                    class="w-full h-[360px] max-h-[380px] sm:h-[420px] sm:max-h-[450px] lg:h-[480px] lg:max-h-[520px] border-0 block"
                    loading="lazy"
                ></iframe>
            </div>

            <p class="mt-2.5 text-[11px] text-[#64748B]">
                Jika pratinjau tidak tampil pada peramban perangkat Anda, gunakan tombol
                <a href="{{ $previewUrl }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#166534] underline">Buka di Tab Baru</a>
                @if($downloadUrl)
                    atau <a href="{{ $downloadUrl }}" class="font-semibold text-[#166534] underline">Download PDF</a>.
                @endif
            </p>
        @endif
    </div>
</section>

@if($available && ! $missingFile && $previewUrl)
    @push('scripts')
    <script>
        (function () {
            const frame = document.getElementById(@json($viewerId . '-frame'));
            const errorBox = document.getElementById(@json($viewerId . '-error'));
            if (!frame || !errorBox) return;

            frame.addEventListener('error', function () {
                errorBox.classList.remove('hidden');
            });

            fetch(@json($previewUrl), { method: 'HEAD', credentials: 'same-origin' })
                .then(function (res) {
                    if (!res.ok) {
                        errorBox.classList.remove('hidden');
                    }
                })
                .catch(function () {
                    errorBox.classList.remove('hidden');
                });
        })();
    </script>
    @endpush
@endif
