<?php

use App\Http\Middleware\ShareCart;
use App\Http\Middleware\checkLogin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias middleware (bisa dipanggil di route pakai nama)
        $middleware->alias([
            'checkLogin' => checkLogin::class,
            'shareCart'  => ShareCart::class,
        ]);

        // Kalau mau dipasang global (otomatis di semua request web)
        $middleware->append(ShareCart::class);

        // Atau kalau mau hanya untuk group 'web':
        // $middleware->group('web', [ ShareCart::class ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
