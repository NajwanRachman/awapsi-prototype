@props([
    'paginator',
])

@if($paginator->hasPages())
    <div class="px-4 py-3 border-t border-[#E2E8F0] bg-white overflow-x-auto max-w-full">
        {{ $paginator->onEachSide(1)->links() }}
    </div>
@endif
