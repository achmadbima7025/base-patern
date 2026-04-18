@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
    'error' => null,
    'disabled' => false,
    'inline' => false,
    'hint' => null,
])

<div class="w-full">
    @if ($label)
        <label class="mb-2 block text-sm font-semibold text-gray-900">
            {{ $label }}
        </label>
    @endif

    <div class="{{ $inline ? 'flex flex-wrap items-center gap-6' : 'space-y-3' }}">
        @foreach ($options as $value => $optionLabel)
            <div class="flex items-start">
                <div class="flex h-6 items-center">
                    <input
                        type="radio"
                        name="{{ $name }}"
                        id="{{ $name }}_{{ $value }}"
                        value="{{ $value }}"
                        @if (old($name, $selected) == $value) checked @endif
                        @if ($disabled) disabled @endif
                        {{ $attributes->merge([
                            'class' => 'h-4 w-4 border-gray-300 text-blue-600 shadow-sm transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 disabled:cursor-not-allowed disabled:opacity-60' . 
                            ($error ? ' border-red-300' : '')
                        ]) }}
                    >
                </div>
                <div class="ml-3">
                    <label for="{{ $name }}_{{ $value }}" class="block text-sm font-medium text-gray-900">
                        {{ $optionLabel }}
                    </label>
                </div>
            </div>
        @endforeach
    </div>

    @if ($hint && !$error)
        <p class="mt-1.5 text-xs text-gray-500">{{ $hint }}</p>
    @endif

    @if ($error)
        <p class="mt-1.5 flex items-center text-sm font-medium text-red-600">
            <svg class="mr-1.5 h-4 w-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            {{ $error }}
        </p>
    @endif
</div>
