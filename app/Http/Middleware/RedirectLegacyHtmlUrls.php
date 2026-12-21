<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectLegacyHtmlUrls
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = ltrim($request->getPathInfo(), '/');

        if ($path === 'index' || $path === 'index.html') {
            $query = $request->getQueryString();
            $target = '/'.($query ? '?'.$query : '');

            return redirect($target, 301);
        }

        if (str_ends_with(strtolower($path), '.html')) {
            $clean = '/'.substr($path, 0, -5);
            $query = $request->getQueryString();
            if ($query) {
                $clean .= '?'.$query;
            }

            return redirect($clean, 301);
        }

        return $next($request);
    }
}
