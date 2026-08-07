<x-layouts.app :title="__('My settings')">
    <h1 class="text-2xl font-semibold mb-6">{{ __('My settings') }}</h1>

    @if (session('status') === 'user-settings-updated')
        <div class="mb-6 rounded-md bg-green-50 dark:bg-green-950 border border-green-200 dark:border-green-800 px-4 py-3 text-sm text-green-700 dark:text-green-300">
            {{ __('Settings saved.') }}
        </div>
    @endif

    @if ($settings->isEmpty())
        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ __('No overridable settings are available.') }}</p>
    @else
        <form method="POST" action="{{ route('settings.update') }}" class="space-y-6 max-w-2xl">
            @csrf
            @method('PATCH')

            @foreach ($settings as $setting)
                <div class="rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] p-4 space-y-2">
                    <div>
                        <p class="font-medium font-mono">{{ $setting['key'] }}</p>
                        @if ($setting['description'])
                            <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ $setting['description'] }}</p>
                        @endif
                        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">
                            {{ __('Default') }}: {{ is_bool($setting['app_value']) ? ($setting['app_value'] ? 'true' : 'false') : (is_array($setting['app_value']) ? json_encode($setting['app_value']) : $setting['app_value']) }}
                        </p>
                    </div>

                    @if ($setting['type'] === 'bool')
                        <label class="flex items-center gap-2 text-sm">
                            <input
                                type="checkbox"
                                name="settings[{{ $setting['key'] }}]"
                                value="1"
                                @checked(old('settings.'.$setting['key'], $setting['current_value']))
                                class="rounded border-[#e3e3e0] dark:border-[#3E3E3A]"
                            >
                            {{ __('Enabled') }}
                        </label>
                    @else
                        <input
                            type="{{ $setting['type'] === 'int' ? 'number' : 'text' }}"
                            name="settings[{{ $setting['key'] }}]"
                            value="{{ old('settings.'.$setting['key'], is_array($setting['current_value']) ? json_encode($setting['current_value']) : $setting['current_value']) }}"
                            class="w-full rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#0a0a0a] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003]/30"
                        >
                    @endif

                    @error('settings.'.$setting['key'])
                        <p class="text-sm text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <button
                type="submit"
                class="rounded-md bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] px-4 py-2 text-sm font-medium hover:opacity-90 transition"
            >
                {{ __('Save settings') }}
            </button>
        </form>
    @endif
</x-layouts.app>
