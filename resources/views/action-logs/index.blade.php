<x-layouts.app :title="__('Action logs')" wide>
    <h1 class="text-2xl font-semibold mb-6">{{ __('Action logs') }}</h1>

    @if ($logs->isEmpty())
        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ __('No action logs yet.') }}</p>
    @else
        <div class="overflow-x-auto rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A]">
            <table class="min-w-full text-sm">
                <thead class="bg-[#FDFDFC] dark:bg-[#161615] text-left">
                    <tr>
                        <th class="px-4 py-3 font-medium whitespace-nowrap">{{ __('Date') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Actor') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Action') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Subject') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Properties') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('IP address') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                    @foreach ($logs as $log)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap text-[#706f6c] dark:text-[#A1A09A]">
                                {{ $log->created_at?->format('Y-m-d H:i:s') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ $log->actor?->username ?? __('System') }}
                            </td>
                            <td class="px-4 py-3 font-mono whitespace-nowrap">{{ $log->action }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($log->subject_type)
                                    {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3 max-w-xs truncate font-mono text-xs">
                                @if ($log->properties)
                                    {{ json_encode($log->properties) }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-[#706f6c] dark:text-[#A1A09A]">
                                {{ $log->ip_address ?? '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $logs->links() }}
        </div>
    @endif
</x-layouts.app>
