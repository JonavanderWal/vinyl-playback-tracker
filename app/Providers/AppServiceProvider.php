<?php

namespace App\Providers;

use App\Services\Audd\AuddClient;
use App\Services\Audd\AuddStub;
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
        // AUDD_STUB=true in .env: verzoeken naar Audd.io krijgen een vast antwoord van de stub.
        if (config('services.audd.stub')) {
            AuddStub::register(config('services.audd.stub_scenario'));
        }
    }
}
