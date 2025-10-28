<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        
        web: base_path('routes/web.php'),

        
        api: base_path('routes/api.php'),

        // PASTIKAN INI 'commands:', BUKAN 'routes:'
        commands: base_path('routes/console.php'), 
        
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // --- DARI LANGKAH 3 RENCANA ---
        // Ini adalah tempat mendaftarkan alias middleware Anda
        $middleware->alias([
            'is.admin' => \App\Http\Middleware\IsAdmin::class,
        ]);
        // ---------------------------------

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

