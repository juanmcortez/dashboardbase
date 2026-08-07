@props([
    'notifications',
    'unreadCount' => 0,
])

<div
    class="relative"
    x-data="{
        open: false,
        unreadCount: {{ $unreadCount }},
        async markAllAsRead() {
            const response = await fetch('{{ route('notifications.read-all') }}', {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                },
            });

            if (response.ok) {
                const data = await response.json();
                this.unreadCount = data.unread_count;
            }
        },
        toggle() {
            this.open = ! this.open;

            if (this.open && this.unreadCount > 0) {
                this.markAllAsRead();
            }
        },
    }"
    @click.outside="open = false"
>
    <button
        type="button"
        class="relative p-1 rounded-md hover:bg-[#FDFDFC] dark:hover:bg-[#0a0a0a] transition"
        aria-label="{{ __('Notifications') }}"
        @click="toggle()"
    >
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
        </svg>

        <span
            x-show="unreadCount > 0"
            x-cloak
            x-text="unreadCount"
            class="absolute -top-1 -right-1 min-w-4 h-4 px-1 rounded-full bg-[#f53003] text-white text-[10px] font-medium leading-4 text-center"
        ></span>
    </button>

    <div
        x-show="open"
        x-cloak
        class="absolute right-0 mt-2 w-80 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] shadow-lg z-50"
    >
        <div class="px-4 py-3 border-b border-[#e3e3e0] dark:border-[#3E3E3A] font-medium text-sm">
            {{ __('Notifications') }}
        </div>

        @if ($notifications->isEmpty())
            <p class="px-4 py-6 text-sm text-[#706f6c] dark:text-[#A1A09A] text-center">
                {{ __('No notifications yet.') }}
            </p>
        @else
            <ul class="max-h-80 overflow-y-auto divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                @foreach ($notifications as $notification)
                    <li class="px-4 py-3 text-sm {{ $notification->read_at ? 'text-[#706f6c] dark:text-[#A1A09A]' : 'font-medium' }}">
                        {{ $notification->data['message'] ?? __('Notification') }}
                        <p class="mt-1 text-xs text-[#706f6c] dark:text-[#A1A09A]">
                            {{ $notification->created_at->diffForHumans() }}
                        </p>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
