<?php

use App\Http\Middleware\CaptureReferralCode;
use App\Http\Middleware\RedirectLegacyHtmlUrls;
use App\Http\Middleware\RedirectToInstallerIfNotInstalled;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(RedirectLegacyHtmlUrls::class);
        $middleware->web(prepend: [
            RedirectToInstallerIfNotInstalled::class,
        ]);
        $middleware->web(append: [
            CaptureReferralCode::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
