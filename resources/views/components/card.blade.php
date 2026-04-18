@props([
    'title' => null,
    'footer' => null,
    'padding' => true,
])

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm']) }}>
    @if ($title)
        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
        </div>
    @endif

    <div class="{{ $padding ? 'px-6 py-5' : '' }}">
        {{ $slot }}
    </div>

    @if ($footer)
        <div class="border-t border-gray-200 bg-gray-50 px-6 py-4">
            {{ $footer }}
        </div>
    @endif
</div>
