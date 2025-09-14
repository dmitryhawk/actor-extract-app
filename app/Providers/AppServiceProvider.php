<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use OpenAI\Client;
use OpenAI\Factory;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Client::class, function () {
            $factory = (new Factory())
                ->withApiKey(config('openai.api_key'))
                ->withBaseUri(config('openai.base_uri'));
            
            if (config('openai.organization')) {
                $factory->withOrganization(config('openai.organization'));
            }
            
            return $factory->make();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
