<?php

use App\Http\Middleware\hasCheckedIn;
use App\Http\Middleware\hasNotCheckedIn;
use App\Http\Middleware\hr;
use App\Http\Middleware\isNotAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'hasCheckedIn' => hasCheckedIn::class,
            'hasNotCheckedIn' => hasNotCheckedIn::class,
            'hr' => hr::class,
            'isNotAdmin' => isNotAdmin::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
