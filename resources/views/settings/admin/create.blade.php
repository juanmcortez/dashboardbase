<x-layouts.app :title="__('Add app setting')">
    <h1 class="text-2xl font-semibold mb-6">{{ __('Add app setting') }}</h1>

    <form method="POST" action="{{ route('admin.settings.store') }}" class="space-y-6 max-w-2xl">
        @csrf

        @include('settings.admin.partials.form')

        <button
            type="submit"
            class="rounded-md bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] px-4 py-2 text-sm font-medium hover:opacity-90 transition"
        >
            {{ __('Create setting') }}
        </button>
    </form>
</x-layouts.app>
