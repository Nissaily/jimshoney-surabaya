<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))

    /*
    |--------------------------------------------------------------------------
    | ROUTING WEBSITE JIMSHONEY
    |--------------------------------------------------------------------------
    */
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    /*
    |--------------------------------------------------------------------------
    | MIDDLEWARE LOGIN DAN AKSES ADMIN
    |--------------------------------------------------------------------------
    */
    ->withMiddleware(function (Middleware $middleware): void {

        // Mendaftarkan middleware khusus admin
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureAdmin::class,
        ]);

        // Pengunjung yang belum login diarahkan ke Login Admin
        // saat mencoba membuka halaman yang dilindungi.
        $middleware->redirectGuestsTo(
            fn () => route('login.admin')
        );

    })

    /*
    |--------------------------------------------------------------------------
    | PENANGANAN ERROR
    |--------------------------------------------------------------------------
    */
    ->withExceptions(function (Exceptions $exceptions): void {

        // Mempertahankan konfigurasi JSON bawaan proyek
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) =>
                $request->is('api/*') || $request->expectsJson(),
        );

    })

    ->create();