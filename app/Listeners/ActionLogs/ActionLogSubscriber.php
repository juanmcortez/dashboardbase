<?php

namespace App\Listeners\ActionLogs;

use App\Models\Users\User;
use App\Services\ActionLogs\ActionLogger;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Events\Dispatcher;
use Laravel\Fortify\Events\RecoveryCodesGenerated;
use Laravel\Fortify\Events\TwoFactorAuthenticationConfirmed;
use Laravel\Fortify\Events\TwoFactorAuthenticationDisabled;
use Laravel\Fortify\Events\TwoFactorAuthenticationEnabled;

class ActionLogSubscriber
{
    public function subscribe(Dispatcher $events): void
    {
        $events->listen(Login::class, [self::class, 'handleLogin']);
        $events->listen(Logout::class, [self::class, 'handleLogout']);
        $events->listen(PasswordResetLinkSent::class, [self::class, 'handlePasswordResetLinkSent']);
        $events->listen(PasswordReset::class, [self::class, 'handlePasswordReset']);
        $events->listen(TwoFactorAuthenticationEnabled::class, [self::class, 'handleTwoFactorEnabled']);
        $events->listen(TwoFactorAuthenticationDisabled::class, [self::class, 'handleTwoFactorDisabled']);
        $events->listen(TwoFactorAuthenticationConfirmed::class, [self::class, 'handleTwoFactorConfirmed']);
        $events->listen(RecoveryCodesGenerated::class, [self::class, 'handleRecoveryCodesGenerated']);
    }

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
