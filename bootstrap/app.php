<?php

use App\Http\Middleware\admin_auth;
use App\Http\Middleware\ChakeTime;
use App\Http\Middleware\CheckShop;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        $middleware->alias(
            [
                'order.time'=>ChakeTime::class,
                'admin'=>admin_auth::class,
                'shop.open'=>CheckShop::class
            ]
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        
    })->create();
