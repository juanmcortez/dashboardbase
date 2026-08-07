@props(['title' => null, 'wide' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Laravel') }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] antialiased min-h-screen">
        <header class="border-b border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615]">
            <div @class(['mx-auto px-6 py-4 flex items-center justify-between', 'max-w-4xl' => ! $wide, 'max-w-6xl' => $wide])>
                <a href="{{ url('/') }}" class="text-lg font-semibold">{{ config('app.name') }}</a>

                <div class="flex items-center gap-4 text-sm">
                    <x-notifications.bell
                        :notifications="auth()->user()->notifications()->latest()->limit(10)->get()"
                        :unread-count="auth()->user()->unreadNotifications()->count()"
                    />
                    <a href="{{ route('profile.edit') }}" class="underline underline-offset-4 hover:text-[#1b1b18] dark:hover:text-[#EDEDEC]">
                        {{ __('Profile') }}
                    </a>
                    <a href="{{ route('settings.edit') }}" class="underline underline-offset-4 hover:text-[#1b1b18] dark:hover:text-[#EDEDEC]">
                        {{ __('Settings') }}
                    </a>
                    @can('manage-settings')
                        <a href="{{ route('admin.settings.index') }}" class="underline underline-offset-4 hover:text-[#1b1b18] dark:hover:text-[#EDEDEC]">
                            {{ __('Admin settings') }}
                        </a>
                    @endcan
                    @can('view-action-logs')
                        <a href="{{ route('admin.action-logs.index') }}" class="underline underline-offset-4 hover:text-[#1b1b18] dark:hover:text-[#EDEDEC]">
                            {{ __('Action logs') }}
                        </a>
                    @endcan
                    <span class="text-[#706f6c] dark:text-[#A1A09A]">{{ auth()->user()->username }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="underline underline-offset-4 hover:text-[#1b1b18] dark:hover:text-[#EDEDEC]">
                            {{ __('Log out') }}
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main @class(['mx-auto px-6 py-8', 'max-w-4xl' => ! $wide, 'max-w-6xl' => $wide])>
            {{ $slot }}
        </main>
    </body>
</html>
