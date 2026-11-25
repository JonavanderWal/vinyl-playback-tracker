<?php

namespace App\Providers;

use App\Services\Audd\AuddClient;
use App\Services\Audd\FakeAudd;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(AuddClient::class, fn () => AuddClient::fromConfig());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // AUDD_FAKE=true in .env: verzoeken naar Audd.io krijgen een placeholder-antwoord.
        if (config('services.audd.fake')) {
            FakeAudd::register(config('services.audd.fake_scenario'));
        }
    }
}
