<?php

namespace App\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;
use Closure;
use Illuminate\Support\Facades\Log;
use Modules\Admin\Entities\CompanyUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
class SecretHashKey extends Middleware
{
    /**
     * The names of the cookies that should not be encrypted.
     *
     * @var array
     */
    protected $except = [
        //
        ""
    ];
	public function handle($request, Closure $next)
	{
		$token 			= $request->bearerToken();
		$clientSecret 	= 'CtMMVTspdFP9JEdvNGYchqdj3ZV6BZXd';
		$x_hash_key 	= $request->header('x-secret-hash-key');
		$hash 			= hash_hmac('sha256',json_encode($request->post()), $clientSecret);
		$req 			= $request->post(); 
		$route_name 	= Route::currentRouteName();
		$fromLR 		= (isset($req['from_lr']) && !empty($req['from_lr'])) ? 1 : 0;
		$fromEPR 		= (isset($req['from_epr']) && !empty($req['from_epr'])) ? 1 : 0;
		try {
			if ($x_hash_key != $hash && $fromLR == 0 && $fromEPR == 0 && $route_name != "api.company.autoCompleteUser") {
				return response()->json(['status'=>201,'msg'=>"failed to match",'data'=>'',]);
			}
			/** Added By Kalpak to stop access for InActive User Access @since 08-12-2023 */
			if (isset(Auth::guard(COMPANY_GUARD_API)->user()->companyuserid) && !empty(Auth::guard(COMPANY_GUARD_API)->user()->companyuserid)) {
				$CompanyUser = CompanyUser::select("status")->where("companyuserid",Auth::guard(COMPANY_GUARD_API)->user()->companyuserid)->first();
				if (empty($CompanyUser) || $CompanyUser->status != "A") {
					return response()->json(['code'=>401,'msg'=>trans('message.INACTIVE_USER'),'data'=>''],401);
				}
			}
			/** Added By Kalpak to stop access for InActive User Access @since 08-12-2023 */
		} catch(\Exception $e) {
			Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
		}
		return $next($request);
 	}

}
