<?php

namespace App\Providers;

use App\Listeners\ActionLogs\ActionLogSubscriber;
use App\Services\Settings\SettingsResolver;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SettingsResolver::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::subscribe(ActionLogSubscriber::class);
    }
}
