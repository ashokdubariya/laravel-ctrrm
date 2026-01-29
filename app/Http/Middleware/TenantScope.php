<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TenantScope
{
    /**
     * Handle an incoming request and set the tenant scope.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->tenant_id) {
            // Set the current tenant ID in the container for global access
            app()->instance('current_tenant_id', Auth::user()->tenant_id);
        }

        return $next($request);
    }
}
