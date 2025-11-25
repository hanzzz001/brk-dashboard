<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // DAFTARKAN ALIAS DI SINI
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'pimpinan' => \App\Http\Middleware\PimpinanMiddleware::class, // << INI YANG BARU
            'prevent-back-history' => \App\Http\Middleware\PreventBackHistory::class,
        ]);
        
        // Jika Anda ingin menggunakan append untuk global middleware,
        // Anda bisa tetap menambahkannya seperti kode lama Anda:
        $middleware->web(append: [
            \App\Http\Middleware\PreventBackHistory::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();