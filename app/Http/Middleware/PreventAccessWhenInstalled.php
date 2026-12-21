<?php

namespace App\Http\Middleware;

use App\Services\InstallerService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventAccessWhenInstalled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (InstallerService::isInstalled()) {
            if ($request->routeIs('installer.complete') && $request->session()->get('install_completed')) {
                return $next($request);
            }

            if ($request->isMethod('GET')) {
                return redirect('/admin');
            }

            abort(403, 'Uygulama zaten kurulmuştur.');
        }

        return $next($request);
    }
}
