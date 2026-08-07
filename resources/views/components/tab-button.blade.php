@props(['name', 'label'])

<button
    type="button"
    role="tab"
    x-on:click="tab = '{{ $name }}'"
    x-bind:class="tab === '{{ $name }}'
        ? 'border-[#1b1b18] dark:border-[#EDEDEC] text-[#1b1b18] dark:text-[#EDEDEC]'
        : 'border-transparent text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC]'"
    class="px-4 py-2 text-sm font-medium border-b-2 -mb-px transition"
>
    {{ $label }}
</button>
