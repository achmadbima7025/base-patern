@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
    'disabled' => false,
    'loading' => false,
    'icon' => null,
])

@php
    $variantClasses = match($variant) {
        'primary' => 'border-transparent bg-blue-600 text-white shadow-sm hover:bg-blue-700 focus:ring-blue-500',
        'secondary' => 'border-transparent bg-gray-600 text-white shadow-sm hover:bg-gray-700 focus:ring-gray-500',
        'danger' => 'border-transparent bg-red-600 text-white shadow-sm hover:bg-red-700 focus:ring-red-500',
        'success' => 'border-transparent bg-green-600 text-white shadow-sm hover:bg-green-700 focus:ring-green-500',
        'warning' => 'border-transparent bg-yellow-600 text-white shadow-sm hover:bg-yellow-700 focus:ring-yellow-500',
        'info' => 'border-transparent bg-cyan-600 text-white shadow-sm hover:bg-cyan-700 focus:ring-cyan-500',
        'outline' => 'border-gray-300 bg-white text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-blue-500',
        'ghost' => 'border-transparent bg-transparent text-gray-700 hover:bg-gray-100 focus:ring-gray-500',
        default => 'border-transparent bg-blue-600 text-white shadow-sm hover:bg-blue-700 focus:ring-blue-500',
    };

    $sizeClasses = match($size) {
        'xs' => 'px-2.5 py-1.5 text-xs',
        'sm' => 'px-3 py-2 text-sm',
        'md' => 'px-4 py-2.5 text-sm',
        'lg' => 'px-5 py-2.5 text-base',
        'xl' => 'px-6 py-3 text-base',
        default => 'px-4 py-2.5 text-sm',
    };
@endphp

<button
    type="{{ $type }}"
    @if ($disabled || $loading) disabled @endif
    {{ $attributes->merge([
        'class' => "inline-flex items-center justify-center gap-2 rounded-lg border font-semibold transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60 {$variantClasses} {$sizeClasses}"
    ]) }}
>
    @if ($loading)
        <svg class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
    @elseif ($icon)
        <span class="flex-shrink-0">{!! $icon !!}</span>
    @endif

    <span>{{ $slot }}</span>
</button>
