<x-layouts.app :title="__('Profile')">
    <h1 class="text-2xl font-semibold mb-6">{{ __('Profile') }}</h1>

    @if (session('status'))
        <div class="mb-6 rounded-md bg-green-50 dark:bg-green-950 border border-green-200 dark:border-green-800 px-4 py-3 text-sm text-green-700 dark:text-green-300">
            @switch(session('status'))
                @case('profile-details-updated')
                    {{ __('Profile details saved.') }}
                    @break
                @case(\Laravel\Fortify\Fortify::PASSWORD_UPDATED)
                    {{ __('Password updated.') }}
                    @break
                @case(\Laravel\Fortify\Fortify::TWO_FACTOR_AUTHENTICATION_ENABLED)
                    {{ __('Two-factor authentication enabled. Scan the QR code and confirm with your authenticator app.') }}
                    @break
                @case(\Laravel\Fortify\Fortify::TWO_FACTOR_AUTHENTICATION_CONFIRMED)
                    {{ __('Two-factor authentication confirmed.') }}
                    @break
                @case(\Laravel\Fortify\Fortify::TWO_FACTOR_AUTHENTICATION_DISABLED)
                    {{ __('Two-factor authentication disabled.') }}
                    @break
                @default
                    {{ session('status') }}
            @endswitch
        </div>
    @endif

    <x-tabs default="details">
        <x-slot:tabs>
            <x-tab-button name="details" :label="__('Details')" />
            <x-tab-button name="security" :label="__('Security')" />
        </x-slot:tabs>

        <x-slot:panels>
            <x-tab-panel name="details">
                @include('profile.partials.details-tab', ['user' => $user])
            </x-tab-panel>

            <x-tab-panel name="security">
                @include('profile.partials.security-tab', ['user' => $user])
            </x-tab-panel>
        </x-slot:panels>
    </x-tabs>
</x-layouts.app>
