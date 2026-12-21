<?php

namespace App\Http\Middleware;

use App\Services\InstallerService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectToInstallerIfNotInstalled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (InstallerService::isInstalled()) {
            return $next($request);
        }

        if (
            $request->is('install')
            || $request->is('install/*')
            || $request->is('app-ads.txt')
            || $request->is('up')
        ) {
            return $next($request);
        }

        return redirect()->route('installer.welcome');
    }
}
