<x-layouts.guest :title="__('Two-factor challenge')">
    <h1 class="text-lg font-semibold mb-2">{{ __('Two-factor authentication') }}</h1>
    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mb-6">
        {{ __('Please confirm access to your account by entering the authentication code provided by your authenticator application.') }}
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

    <form method="POST" action="{{ route('two-factor.login.store') }}" class="space-y-4">
        @csrf

        <div x-data="{ recovery: false }">
            <div x-show="! recovery">
                <label for="code" class="block text-sm font-medium mb-1">{{ __('Authentication code') }}</label>
                <input
                    id="code"
                    type="text"
                    name="code"
                    inputmode="numeric"
                    autofocus
                    autocomplete="one-time-code"
                    class="w-full rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#0a0a0a] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003]/30"
                >
            </div>

            <div x-show="recovery" x-cloak>
                <label for="recovery_code" class="block text-sm font-medium mb-1">{{ __('Recovery code') }}</label>
                <input
                    id="recovery_code"
                    type="text"
                    name="recovery_code"
                    autocomplete="one-time-code"
                    class="w-full rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#0a0a0a] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003]/30"
                >
            </div>

            <button
                type="button"
                class="mt-3 text-sm underline underline-offset-4 text-[#706f6c] dark:text-[#A1A09A]"
                x-on:click="recovery = ! recovery"
            >
                <span x-show="! recovery">{{ __('Use a recovery code') }}</span>
                <span x-show="recovery" x-cloak>{{ __('Use an authentication code') }}</span>
            </button>
        </div>

        <button
            type="submit"
            class="w-full rounded-md bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] px-4 py-2 text-sm font-medium hover:opacity-90 transition"
        >
            {{ __('Log in') }}
        </button>
    </form>
</x-layouts.guest>
