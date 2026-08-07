<section class="space-y-6">
    <div>
        <h2 class="text-lg font-medium mb-4">{{ __('Change password') }}</h2>

        <form method="POST" action="{{ route('user-password.update') }}" class="space-y-4 max-w-md">
            @csrf
            @method('PUT')

            <x-form.input name="current_password" type="password" :label="__('Current password')" required autocomplete="current-password" />
            <x-form.input name="password" type="password" :label="__('New password')" required autocomplete="new-password" />
            <x-form.input name="password_confirmation" type="password" :label="__('Confirm new password')" required autocomplete="new-password" />

            @if ($errors->updatePassword->any())
                <div class="rounded-md bg-[#fff2f2] dark:bg-[#1D0002] border border-[#f53003]/20 px-4 py-3 text-sm text-[#f53003] dark:text-[#FF4433]">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->updatePassword->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <button
                type="submit"
                class="rounded-md bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] px-4 py-2 text-sm font-medium hover:opacity-90 transition"
            >
                {{ __('Update password') }}
            </button>
        </form>
    </div>

    <div
        class="border-t border-[#e3e3e0] dark:border-[#3E3E3A] pt-6"
        x-data="{
            recoveryCodes: [],
            async loadRecoveryCodes() {
                const response = await fetch('{{ route('two-factor.recovery-codes') }}', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });

                if (response.ok) {
                    this.recoveryCodes = await response.json();
                }
            },
        }"
    >
        <h2 class="text-lg font-medium mb-2">{{ __('Two-factor authentication') }}</h2>
        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mb-4">
            {{ __('Add an extra layer of security to your account using an authenticator app.') }}
        </p>

        @if ($user->hasEnabledTwoFactorAuthentication())
            <div class="space-y-4">
                <p class="text-sm font-medium text-green-700 dark:text-green-300">{{ __('Two-factor authentication is enabled.') }}</p>

                <div>
                    <button
                        type="button"
                        x-on:click="loadRecoveryCodes()"
                        class="text-sm underline underline-offset-4"
                    >
                        {{ __('Show recovery codes') }}
                    </button>

                    <ul x-show="recoveryCodes.length" x-cloak class="mt-3 grid gap-1 sm:grid-cols-2 font-mono text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md p-4">
                        <template x-for="code in recoveryCodes" :key="code">
                            <li x-text="code"></li>
                        </template>
                    </ul>
                </div>

                <form method="POST" action="{{ route('two-factor.regenerate-recovery-codes') }}">
                    @csrf
                    <button type="submit" class="text-sm underline underline-offset-4 mr-4">
                        {{ __('Regenerate recovery codes') }}
                    </button>
                </form>

                <form method="POST" action="{{ route('two-factor.disable') }}">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="rounded-md border border-[#f53003] text-[#f53003] dark:text-[#FF4433] px-4 py-2 text-sm font-medium hover:bg-[#fff2f2] dark:hover:bg-[#1D0002] transition"
                    >
                        {{ __('Disable two-factor authentication') }}
                    </button>
                </form>
            </div>
        @elseif ($user->two_factor_secret && ! $user->two_factor_confirmed_at)
            <div class="space-y-4">
                <p class="text-sm">{{ __('Scan this QR code with your authenticator app, then enter the generated code.') }}</p>

                <div class="inline-block p-4 bg-white rounded-md">
                    {!! $user->twoFactorQrCodeSvg() !!}
                </div>

                <form method="POST" action="{{ route('two-factor.confirm') }}" class="max-w-xs space-y-4">
                    @csrf
                    <x-form.input name="code" :label="__('Authentication code')" required inputmode="numeric" autocomplete="one-time-code" />

                    @if ($errors->confirmTwoFactorAuthentication->any())
                        <div class="rounded-md bg-[#fff2f2] dark:bg-[#1D0002] border border-[#f53003]/20 px-4 py-3 text-sm text-[#f53003] dark:text-[#FF4433]">
                            @foreach ($errors->confirmTwoFactorAuthentication->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <button
                        type="submit"
                        class="rounded-md bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] px-4 py-2 text-sm font-medium hover:opacity-90 transition"
                    >
                        {{ __('Confirm two-factor authentication') }}
                    </button>
                </form>
            </div>
        @else
            <form method="POST" action="{{ route('two-factor.enable') }}">
                @csrf
                <button
                    type="submit"
                    class="rounded-md bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] px-4 py-2 text-sm font-medium hover:opacity-90 transition"
                >
                    {{ __('Enable two-factor authentication') }}
                </button>
            </form>
        @endif
    </div>
</section>
