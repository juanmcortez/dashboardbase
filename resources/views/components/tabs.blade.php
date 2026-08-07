@props(['default' => 'details'])

<div {{ $attributes->merge(['class' => 'space-y-6']) }} x-data="{ tab: '{{ $default }}' }">
    <nav class="flex gap-1 border-b border-[#e3e3e0] dark:border-[#3E3E3A]" role="tablist">
        {{ $tabs }}
    </nav>

    <div>
        {{ $panels }}
    </div>
</div>
