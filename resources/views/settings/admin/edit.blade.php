<x-layouts.app :title="__('Edit app setting')">
    <h1 class="text-2xl font-semibold mb-6">{{ __('Edit app setting') }}</h1>

    <form method="POST" action="{{ route('admin.settings.update', $setting) }}" class="space-y-6 max-w-2xl">
        @csrf
        @method('PATCH')

        @include('settings.admin.partials.form', ['setting' => $setting])

        <button
            type="submit"
            class="rounded-md bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] px-4 py-2 text-sm font-medium hover:opacity-90 transition"
        >
            {{ __('Save setting') }}
        </button>
    </form>
</x-layouts.app>
