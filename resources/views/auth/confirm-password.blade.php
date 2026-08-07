<x-layouts.guest :title="__('Confirm password')">
    <h1 class="text-lg font-semibold mb-2">{{ __('Confirm password') }}</h1>
    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mb-6">
        {{ __('Please confirm your password before continuing.') }}
    </p>

    @if ($errors->any())
        <div class="mb-4 rounded-md bg-[#fff2f2] dark:bg-[#1D0002] border border-[#f53003]/20 px-4 py-3 text-sm text-[#f53003] dark:text-[#FF4433]">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.confirm.store') }}" class="space-y-4">
        @csrf

        <x-form.input name="password" type="password" :label="__('Password')" required autofocus autocomplete="current-password" />

        <button
            type="submit"
            class="w-full rounded-md bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] px-4 py-2 text-sm font-medium hover:opacity-90 transition"
        >
            {{ __('Confirm') }}
        </button>
    </form>
</x-layouts.guest>
