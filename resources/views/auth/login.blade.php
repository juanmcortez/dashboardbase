<x-layouts.guest :title="__('Log in')">
    <h1 class="text-lg font-semibold mb-6">{{ __('Log in') }}</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-md bg-[#fff2f2] dark:bg-[#1D0002] border border-[#f53003]/20 px-4 py-3 text-sm text-[#f53003] dark:text-[#FF4433]">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('status'))
        <div class="mb-4 rounded-md bg-green-50 dark:bg-green-950 border border-green-200 dark:border-green-800 px-4 py-3 text-sm text-green-700 dark:text-green-300">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium mb-1">{{ __('Username or email') }}</label>
            <input
                id="email"
                type="text"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                class="w-full rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#0a0a0a] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003]/30"
            >
        </div>

        <div>
            <label for="password" class="block text-sm font-medium mb-1">{{ __('Password') }}</label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                class="w-full rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#0a0a0a] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003]/30"
            >
        </div>

        <div class="flex items-center">
            <input
                id="remember"
                type="checkbox"
                name="remember"
                class="rounded border-[#e3e3e0] dark:border-[#3E3E3A]"
            >
            <label for="remember" class="ml-2 text-sm">{{ __('Remember me') }}</label>
        </div>

        <button
            type="submit"
            class="w-full rounded-md bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] px-4 py-2 text-sm font-medium hover:opacity-90 transition"
        >
            {{ __('Log in') }}
        </button>
    </form>

    @if (Route::has('register'))
        <p class="mt-6 text-center text-sm text-[#706f6c] dark:text-[#A1A09A]">
            {{ __('No account?') }}
            <a href="{{ route('register') }}" class="underline underline-offset-4 hover:text-[#1b1b18] dark:hover:text-[#EDEDEC]">
                {{ __('Register') }}
            </a>
        </p>
    @endif
</x-layouts.guest>
