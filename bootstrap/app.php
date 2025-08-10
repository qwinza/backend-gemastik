<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        // Uncomment jika menggunakan API:
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Middleware global (ditambahkan di akhir)
        $middleware->append(\Illuminate\Http\Middleware\HandleCors::class);

        // Tambahkan ke kelompok 'api' jika perlu
        $middleware->api(append: [
            \App\Http\Middleware\CustomApiMiddleware::class,
        ]);

        // Alias middleware untuk route
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
        ]);
    })
    ->withExceptions(function ($exceptions) {
        // Konfigurasi exception handler jika diperlukan
    })
    ->create();
