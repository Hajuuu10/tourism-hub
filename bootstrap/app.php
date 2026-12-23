<?php

use App\Http\Controllers\AuthController;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Pendaftaran middleware
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'tenant.approved' => \App\Http\Middleware\TenantApprovalMiddleware::class,
        ]);

        // Pengunjung belum login diarahkan ke portal login
        $middleware->redirectGuestsTo(function (Request $request) {
            return match (true) {
                $request->is('admin/*') => route('admin.login'),
                $request->is('umkm/*') => route('umkm.login'),
                default => route('login'),
            };
        });

        // User yang sudah login diarahkan sesuai role
        $middleware->redirectUsersTo(function (Request $request) {
            return route(
                AuthController::homeRoute($request->user()?->role)
            );
        });

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
