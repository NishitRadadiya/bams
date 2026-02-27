<?php

namespace App\Http\Middleware;
use Auth;
use Closure;
use Illuminate\Http\Request;
use View;
use Redirect;

class CustomerAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = 'customers')
    {
        $RouteName      = \Request::route()->getName();
        $Prefix         = $request->route()->getPrefix();
        $LoginUserID    = 0;
        if ($Prefix == "/customer") {
            if (!isset(Auth::guard('customers')->user()->id) || empty(Auth::guard('customers')->user()->id)) {
                $Exclude_Route  = array("frontend-home-page","register-now","customer-login","customer-logout");
                if (!in_array($RouteName,$Exclude_Route)) {
                    return redirect('/');
                }
            } else {
                $LoginUserID = Auth::guard('customers')->user()->id;
            }
        }
        View::share([ 'LoginUserID' => $LoginUserID ]);
        return $next($request);
    }
}
