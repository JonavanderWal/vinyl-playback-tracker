<?php

namespace App\Providers;

use App\Services\Audd\AuddClient;
use App\Services\Audd\AuddStub;
use Illuminate\Foundation\Console\ServeCommand;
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

        if ($this->app->runningInConsole()) {
            $this->makeUploadsWorkOnDevServer();
        }
    }

    /**
     * Geeft "php artisan serve" twee dingen mee die nodig zijn voor het uploaden:
     * - php/uploads.ini: PHP staat standaard uploads tot 2 MB toe, maar een fragment mag 10 MB zijn;
     * - TEMP en TMP: zonder deze variabelen kent PHP op Windows geen tijdelijke map voor uploads.
     */
    private function makeUploadsWorkOnDevServer(): void
    {
        // Een leeg deel voor het scheidingsteken betekent: ook de standaardmap van PHP blijven lezen.
        $_ENV['PHP_INI_SCAN_DIR'] = getenv('PHP_INI_SCAN_DIR').PATH_SEPARATOR.base_path('php');

        array_push(ServeCommand::$passthroughVariables, 'PHP_INI_SCAN_DIR', 'TEMP', 'TMP');
    }
}
