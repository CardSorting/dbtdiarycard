<?php

namespace App\Providers;

use App\Domain\Services\Interfaces\DashboardServiceInterface;
use App\Infrastructure\Services\Dashboard\DashboardServiceFactory;
use Illuminate\Support\ServiceProvider;

class DashboardServiceProvider extends ServiceProvider
{
    /**
     * Register any dashboard services.
     */
    public function register(): void
    {
        // Register the dashboard service factory
        $this->app->singleton(DashboardServiceFactory::class, function ($app) {
            return new DashboardServiceFactory($app);
        });
        
        // Register all dashboard services
        $factory = new DashboardServiceFactory($this->app);
        foreach ($factory->getServiceClasses() as $roleValue => $serviceClass) {
            $this->app->bind($serviceClass);
        }
    }
    
    /**
     * Bootstrap any dashboard services.
     */
    public function boot(): void
    {
        //
    }
}
