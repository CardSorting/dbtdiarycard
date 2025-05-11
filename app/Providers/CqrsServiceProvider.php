<?php

namespace App\Providers;

use App\Application\Commands\CommandBusInterface;
use App\Application\Queries\QueryBusInterface;
use App\Infrastructure\Commands\CommandBus;
use App\Infrastructure\Queries\QueryBus;
use Illuminate\Support\ServiceProvider;

class CqrsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(CommandBusInterface::class, CommandBus::class);
        $this->app->singleton(QueryBusInterface::class, QueryBus::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
