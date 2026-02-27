<?php

namespace App\Http\Middleware;
use Auth;
use Closure;
use Illuminate\Http\Request;
use View;
use Redirect;

class AdminAuth
{
	/**
	 * Handle an incoming request.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \Closure  $next
	 * @return mixed
	 */
	public function handle($request, Closure $next, $guard = 'admins')
	{
		$RouteName      = \Request::route()->getName();
		$Prefix         = $request->route()->getPrefix();
		if ($Prefix == "/".rtrim(ADMIN_PREFIX,"/")) {
			if (!isset(Auth::guard('admins')->user()->adminuserid) || empty(Auth::guard('admins')->user()->adminuserid)) {
				$Exclude_Route  = array("main-login","do-login","do-logout");
				if (!in_array($RouteName,$Exclude_Route)) {
					return redirect('/'.ADMIN_PREFIX.'login');
				}
			}
		}
		return $next($request);
	}
}
