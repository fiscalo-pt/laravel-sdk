<?php

namespace Fiscalo\Laravel;

use Fiscalo\Sdk\FiscaloClient;
use Illuminate\Support\ServiceProvider;

class FiscaloServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/fiscalo.php', 'fiscalo');

        $this->app->singleton(FiscaloClient::class, function (): FiscaloClient {
            return new FiscaloClient(
                apiKey: (string) config('fiscalo.api_key'),
                baseUrl: (string) config('fiscalo.base_url', 'https://api.fiscalo.pt/v1'),
                timeout: (int) config('fiscalo.timeout', 30),
            );
        });

        $this->app->singleton(FiscaloManager::class, function (): FiscaloManager {
            return new FiscaloManager($this->app->make(FiscaloClient::class));
        });

        $this->app->alias(FiscaloManager::class, 'fiscalo');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/fiscalo.php' => config_path('fiscalo.php'),
        ], 'fiscalo-config');
    }
}
