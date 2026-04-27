<?php

use App\Http\Middleware\HasCompanyContext;
use App\Http\Middleware\AuthorizeRole;
use App\Http\Middleware\AdminCompanyRestriction;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'company.context' => HasCompanyContext::class,
            'authorize.role' => AuthorizeRole::class,
            'admin.company.restriction' => AdminCompanyRestriction::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
