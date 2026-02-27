<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {

                if($guard == ADMIN_GUARD_WEB){
                    //admin was authenticated with admin-web guard.
                    return redirect()->route('admin.dashboard');
                }
                if($guard == COMPANY_GUARD_WEB){
                    //company user was authenticated with company-web guard.
                    return redirect()->route('company.dashboard');
                }
                if($guard == VENDOR_GUARD_WEB){
                    //company user was authenticated with company-web guard.
                    return redirect()->route('vendor.dashboard');
                }
                return redirect(RouteServiceProvider::HOME);
            }
        }

        return $next($request);
    }
}
