<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfInstalled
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

        if (File::exists(storage_path('installed'))) {
            return redirect('/');
        }

        return $next($request);
    }
}
