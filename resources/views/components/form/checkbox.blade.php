@props([
    'name',
    'label' => null,
    'value' => '1',
    'checked' => false,
    'error' => null,
    'disabled' => false,
    'hint' => null,
])

<div class="w-full">
    <div class="flex items-start">
        <div class="flex h-6 items-center">
            <input
                type="checkbox"
                name="{{ $name }}"
                id="{{ $name }}"
                value="{{ $value }}"
                @if (old($name, $checked)) checked @endif
                @if ($disabled) disabled @endif
                {{ $attributes->merge([
                    'class' => 'h-4 w-4 rounded border-gray-300 text-blue-600 shadow-sm transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 disabled:cursor-not-allowed disabled:opacity-60' . 
                    ($error ? ' border-red-300' : '')
                ]) }}
            >
        </div>

        @if ($label || $hint)
            <div class="ml-3 flex-1">
                @if ($label)
                    <label for="{{ $name }}" class="block text-sm font-medium text-gray-900">
                        {{ $label }}
                    </label>
                @endif
                @if ($hint && !$error)
                    <p class="mt-0.5 text-xs text-gray-500">{{ $hint }}</p>
                @endif
            </div>
        @endif
    </div>

    @if ($error)
        <p class="mt-1.5 flex items-center text-sm font-medium text-red-600">
            <svg class="mr-1.5 h-4 w-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            {{ $error }}
        </p>
    @endif
</div>
