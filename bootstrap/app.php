<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnsureRole;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureRole::class,
            'api.basic' => \App\Http\Middleware\AuthenticateApiBasic::class,
        ]);
        // PBI 14, 15, 16 - FeatureApiErrors harus membungkus throttle agar 429 ikut berformat { message, errors }.
        $middleware->prependToPriorityList(\Illuminate\Routing\Middleware\ThrottleRequests::class, \App\Http\Middleware\FeatureApiErrors::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
