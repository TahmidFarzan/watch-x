<?php

use App\Http\Middleware\AdministratorOnly;
use App\Http\Middleware\HandleInertiaMiddleware;
use Illuminate\Foundation\Application;
use App\Http\Middleware\ResponseCache;
use App\Http\Middleware\XmlResponse;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            HandleInertiaMiddleware::class,
        ]);
        $middleware->alias([
            'handle.inertia.middleware' => HandleInertiaMiddleware::class,
            'xml.response'              => XmlResponse::class,
            'administrator.only'        => AdministratorOnly::class,
            'response.cache' => ResponseCache::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
