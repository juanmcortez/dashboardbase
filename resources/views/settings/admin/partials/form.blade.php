@props(['setting' => null])

@php
    $types = ['string', 'bool', 'int', 'json'];
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    <x-form.input
        name="key"
        :label="__('Key')"
        :value="$setting?->key"
        required
        wrapper-class="sm:col-span-2"
    />

    <div>
        <label for="type" class="block text-sm font-medium mb-1">{{ __('Type') }}</label>
        <select
            id="type"
            name="type"
            class="w-full rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#0a0a0a] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003]/30"
            required
        >
            @foreach ($types as $type)
                <option value="{{ $type }}" @selected(old('type', $setting?->type ?? 'string') === $type)>
                    {{ ucfirst($type) }}
                </option>
            @endforeach
        </select>
        @error('type')
            <p class="mt-1 text-sm text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
        @enderror
    </div>

    <x-form.input
        name="value"
        :label="__('Value')"
        :value="$setting?->value"
        wrapper-class="sm:col-span-2"
    />

    <x-form.input
        name="description"
        :label="__('Description')"
        :value="$setting?->description"
        wrapper-class="sm:col-span-2"
    />

    <div class="flex items-center gap-2 sm:col-span-2">
        <input
            id="is_overridable"
            name="is_overridable"
            type="checkbox"
            value="1"
            @checked(old('is_overridable', $setting?->is_overridable ?? true))
            class="rounded border-[#e3e3e0] dark:border-[#3E3E3A]"
        >
        <label for="is_overridable" class="text-sm">{{ __('Users may override this setting') }}</label>
    </div>
</div>
