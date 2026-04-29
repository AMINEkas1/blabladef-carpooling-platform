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

        // Redirection par défaut
        $middleware->redirectTo(
            guests: '/login', // Les non-connectés vont vers la page de login
            users: '/missions/import' // Les connectés vont vers l'importateur
        );

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
