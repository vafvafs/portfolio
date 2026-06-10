<?php

namespace App\Providers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        if ($this->app->environment('local')) {
            $caBundle = env('CURL_CA_BUNDLE', storage_path('cacert.pem'));

            if (is_string($caBundle) && $caBundle !== '' && file_exists($caBundle)) {
                Http::globalOptions(['verify' => $caBundle]);
            }
        }
    }
}
