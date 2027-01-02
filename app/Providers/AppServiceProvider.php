<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Shankar\LaravelBasicSetting\Commands\ActivePaymentCommand;
use Shankar\LaravelBasicSetting\Middleware\ExpectJsonResponse;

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
        Model::automaticallyEagerLoadRelationships();

        $this->app['router']->pushMiddlewareToGroup('api', ExpectJsonResponse::class);
        $this->commands([
            ActivePaymentCommand::class,
        ]);
    }
}
