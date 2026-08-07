@props([
    'label',
    'name',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'wrapperClass' => '',
])

@php
    $inputId = $attributes->get('id', $name);
@endphp

<div @class($wrapperClass)>
    <label for="{{ $inputId }}" class="block text-sm font-medium mb-1">{{ $label }}</label>
    <input
        id="{{ $inputId }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'w-full rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#0a0a0a] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003]/30']) }}
    >
    @error($name)
        <p class="mt-1 text-sm text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
    @enderror
</div>
