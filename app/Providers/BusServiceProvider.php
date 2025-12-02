<?php

namespace App\Providers;

use App\Support\CommandBus;
use App\Support\QueryBus;
use Illuminate\Support\ServiceProvider;

class BusServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CommandBus::class, function ($app) {
            $commandBus = new CommandBus();

            foreach (config('cqrs.commands', []) as $command => $handler) {
                $commandBus->register($command, $handler);
            }

            return $commandBus;
        });

        $this->app->singleton(QueryBus::class, function ($app) {
            $queryBus = new QueryBus();

            foreach (config('cqrs.queries', []) as $query => $handler) {
                $queryBus->register($query, $handler);
            }

            return $queryBus;
        });
    }

    public function boot(): void
    {
        //
    }
}
