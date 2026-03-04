<?php

namespace App\Providers;

use App\Contracts\Services\DataForSeoDataServiceContract;
use App\Contracts\Services\DataForSeoServiceContract;
use App\Services\DataForSeoDataService;
use App\Services\DataForSeoService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            DataForSeoDataServiceContract::class,
            DataForSeoDataService::class
        );

        $this->app->bind(
            DataForSeoServiceContract::class,
            fn() => new DataForSeoService(
                config('dataforseo.base_url'),
                config('dataforseo.login'),
                config('dataforseo.password'),
            )
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
