<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Global exception handler untuk API
        $exceptions->render(function (Throwable $e, $request) {
            // Pastikan hanya untuk request API
            if ($request->is('api/*') || $request->expectsJson()) {

                $status = 500;
                $message = 'Terjadi kesalahan pada server.';
                $errors = null;

                // Validasi gagal
                if ($e instanceof ValidationException) {
                    $status = 422;
                    $message = 'Validasi gagal.';
                    $errors = $e->errors();
                }
                // Tidak ditemukan (model)
                elseif ($e instanceof ModelNotFoundException) {
                    $status = 404;
                    $message = 'Data tidak ditemukan.';
                }
                // Endpoint tidak ditemukan
                elseif ($e instanceof NotFoundHttpException) {
                    $status = 404;
                    $message = 'Endpoint tidak ditemukan.';
                }
                // Method salah (GET ke POST misalnya)
                elseif ($e instanceof MethodNotAllowedHttpException) {
                    $status = 405;
                    $message = 'Metode tidak diizinkan untuk endpoint ini.';
                }
                // Belum login / token invalid
                elseif ($e instanceof AuthenticationException) {
                    $status = 401;
                    $message = 'Anda belum login atau token tidak valid.';
                }
                // Error HTTP umum
                elseif ($e instanceof HttpException) {
                    $status = $e->getStatusCode();
                    $message = $e->getMessage() ?: 'Terjadi kesalahan HTTP.';
                }

                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'errors' => $errors,
                ], $status);
            }
        });
    })->create();
