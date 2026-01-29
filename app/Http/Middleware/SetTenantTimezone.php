<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Carbon\Carbon;

class SetTenantTimezone
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->tenant) {
            $tenant = auth()->user()->tenant;
            
            // Set application timezone from tenant settings
            if ($tenant->timezone) {
                Config::set('app.timezone', $tenant->timezone);
                date_default_timezone_set($tenant->timezone);
                Carbon::setLocale(config('app.locale', 'en'));
            }
            
            // Make date format available in views
            if ($tenant->date_format) {
                Config::set('app.date_format', $tenant->date_format);
                view()->share('dateFormat', $tenant->date_format);
            }
        }
        
        return $next($request);
    }
}
