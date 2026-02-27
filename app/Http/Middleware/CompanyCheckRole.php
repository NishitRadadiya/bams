<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CompanyCheckRole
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
        $CompanyUserRight = Session::get("companyuserrights");
        if (isset($CompanyUserRight) && in_array($Transaction_ID, $CompanyUserRight)) {
            return $next($request);
        }
        session()->flash('warning',UNAUTHORIZED_ACCESS_MESSAGE);
        abort(403, 'This action is unauthorized.');
    }
}
