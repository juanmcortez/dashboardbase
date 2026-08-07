<?php

namespace App\Listeners\ActionLogs;

use App\Models\Users\User;
use App\Services\ActionLogs\ActionLogger;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\PasswordResetLinkSent;
use Laravel\Fortify\Events\RecoveryCodesGenerated;
use Laravel\Fortify\Events\TwoFactorAuthenticationConfirmed;
use Laravel\Fortify\Events\TwoFactorAuthenticationDisabled;
use Laravel\Fortify\Events\TwoFactorAuthenticationEnabled;

class ActionLogSubscriber
{
    public function handleLogin(Login $event): void
    {
        if ($event->user instanceof User) {
            ActionLogger::log('auth.login', $event->user);
        }
    }

    public function handleLogout(Logout $event): void
    {
        if ($event->user instanceof User) {
            ActionLogger::log('auth.logout', $event->user);
        }
    }

    public function handlePasswordResetLinkSent(PasswordResetLinkSent $event): void
    {
        if ($event->user instanceof User) {
            ActionLogger::log('user.password.reset_requested', $event->user);
        }
    }

    public function handlePasswordReset(PasswordReset $event): void
    {
        if ($event->user instanceof User) {
            ActionLogger::log('user.password.reset', $event->user);
        }
    }

    public function handleTwoFactorEnabled(TwoFactorAuthenticationEnabled $event): void
    {
        ActionLogger::log('user.two_factor.enabled', $event->user);
    }

    public function handleTwoFactorDisabled(TwoFactorAuthenticationDisabled $event): void
    {
        ActionLogger::log('user.two_factor.disabled', $event->user);
    }

    public function handleTwoFactorConfirmed(TwoFactorAuthenticationConfirmed $event): void
    {
        ActionLogger::log('user.two_factor.confirmed', $event->user);
    }

    public function handleRecoveryCodesGenerated(RecoveryCodesGenerated $event): void
    {
        ActionLogger::log('user.two_factor.recovery_codes_regenerated', $event->user);
    }
}
