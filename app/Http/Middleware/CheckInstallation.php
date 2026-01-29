<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckInstallation
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip installer checks in testing environment
        if (app()->environment('testing')) {
            return $next($request);
        }

        // Redirect to installer if not installed
        if (!file_exists(storage_path('installed')) && !$request->is('install*')) {
            return redirect('/install');
        }

        return $next($request);
    }
}
