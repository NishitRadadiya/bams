<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminCheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next,$Transaction_ID)
    {
        $AdminUserRight = Session::get("adminuserrights");
        if (isset($AdminUserRight) && in_array($Transaction_ID, $AdminUserRight)) {
            return $next($request);
        }
        session()->flash('warning',UNAUTHORIZED_ACCESS_MESSAGE);
        abort(403, 'This action is unauthorized.');
    }
}
