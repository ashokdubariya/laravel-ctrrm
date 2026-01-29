<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\TenantResolver;

class TenantMiddleware
{
    protected TenantResolver $tenantResolver;

    public function __construct(TenantResolver $tenantResolver)
    {
        $this->tenantResolver = $tenantResolver;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        if (!$user->tenant) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Your account is not associated with a valid tenant.');
        }

        if ($user->tenant->status === 'suspended') {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Your account has been suspended. Please contact support.');
        }

        // Set current tenant in resolver
        $this->tenantResolver->setTenant($user->tenant);

        return $next($request);
    }
}
