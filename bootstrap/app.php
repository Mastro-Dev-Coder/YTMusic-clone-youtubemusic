<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'installer' => \App\Http\Middleware\CheckInstaller::class,
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\CheckInstaller::class,
            \App\Http\Middleware\SetLocale::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        $exceptions->render(function (\Illuminate\Database\QueryException $e, Request $request) {
            if ($request->is('installer*')) {
                return null;
            }
            $prev = $e->getPrevious();
            $code = $prev ? $prev->getCode() : null;
            if ($code === '42S02' || str_contains($e->getMessage(), 'Base table or view not found')) {
                if (file_exists(storage_path('installer.lock'))) {
                    @unlink(storage_path('installer.lock'));
                }
                return redirect()->route('installer.index');
            }
            return null;
        });
    })->create();
