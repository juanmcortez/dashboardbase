<x-layouts.app :title="__('App settings')">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">{{ __('App settings') }}</h1>
        <a
            href="{{ route('admin.settings.create') }}"
            class="rounded-md bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] px-4 py-2 text-sm font-medium hover:opacity-90 transition"
        >
            {{ __('Add setting') }}
        </a>
    </div>

    @if (session('status'))
        <div class="mb-6 rounded-md bg-green-50 dark:bg-green-950 border border-green-200 dark:border-green-800 px-4 py-3 text-sm text-green-700 dark:text-green-300">
            @switch(session('status'))
                @case('app-setting-created')
                    {{ __('Setting created.') }}
                    @break
                @case('app-setting-updated')
                    {{ __('Setting updated.') }}
                    @break
                @case('app-setting-deleted')
                    {{ __('Setting deleted.') }}
                    @break
                @default
                    {{ session('status') }}
            @endswitch
        </div>
    @endif

    @if ($settings->isEmpty())
        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ __('No app settings yet.') }}</p>
    @else
        <div class="overflow-x-auto rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A]">
            <table class="min-w-full text-sm">
                <thead class="bg-[#FDFDFC] dark:bg-[#161615] text-left">
                    <tr>
                        <th class="px-4 py-3 font-medium">{{ __('Key') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Value') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Type') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Overridable') }}</th>
                        <th class="px-4 py-3 font-medium"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                    @foreach ($settings as $setting)
                        <tr>
                            <td class="px-4 py-3 font-mono">{{ $setting->key }}</td>
                            <td class="px-4 py-3 max-w-xs truncate">{{ $setting->value }}</td>
                            <td class="px-4 py-3">{{ $setting->type }}</td>
                            <td class="px-4 py-3">{{ $setting->is_overridable ? __('Yes') : __('No') }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.settings.edit', $setting) }}" class="underline underline-offset-4 mr-4">
                                    {{ __('Edit') }}
                                </a>
                                <form method="POST" action="{{ route('admin.settings.destroy', $setting) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[#f53003] dark:text-[#FF4433] underline underline-offset-4">
                                        {{ __('Delete') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layouts.app>
