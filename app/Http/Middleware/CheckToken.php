<?php
namespace App\Http\Middleware;

use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenBlacklistedException;
use Closure;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Tymon\JWTAuth\Facades\JWTAuth;

class CheckToken
{
	/**
	 * Handle an incoming request.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \Closure  $next
	 * @return mixed
	 */
	public function handle($request, Closure $next)
	{
		$token = $request->bearerToken();
		try {
			if(empty($token)) {
				return response()->json(['status'=>CODE_UNAUTHORISED,'message'=>trans('message.UNAUTHORIZED_ACCESS_MESSAGE'),'data'=>'','type'=> CODE_UNAUTHORISED],CODE_UNAUTHORISED);
			}
			if (!$token = JWTAuth::parseToken()->authenticate()) {
				return response()->json(['status'=>NOT_FOUND,'message'=>trans('message.USER_NOT_FOUND'),'data'=>'','type'=> NOT_FOUND],NOT_FOUND);
			}
		} catch(\Exception $exception) {
			if ($exception instanceof \Tymon\JWTAuth\Exceptions\TokenExpiredException) {
				return response()->json(['status'=>CODE_UNAUTHORISED,'message'=>trans('message.TOKEN_EXPIRED'),'data'=>'','type'=> CODE_UNAUTHORISED],CODE_UNAUTHORISED);
			} else if ($exception instanceof \Tymon\JWTAuth\Exceptions\TokenInvalidException) {
				return response()->json(['status'=>CODE_UNAUTHORISED,'message'=>trans('message.TOKEN_INVALID'),'data'=>'','type'=> CODE_UNAUTHORISED],CODE_UNAUTHORISED);
			} else if ($exception instanceof \Tymon\JWTAuth\Exceptions\TokenBlacklistedException) {
				return response()->json(['status'=>CODE_UNAUTHORISED,'message'=>trans('message.TOKEN_BLACK_LISTED'),'data'=>'','type'=> CODE_UNAUTHORISED]);
		 	} else if ($exception instanceof \Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException){
				return response()->json(['status'=>CODE_UNAUTHORISED,'message'=>trans('message.TOKEN_INVALID'),'data'=>'','type'=> CODE_UNAUTHORISED],CODE_UNAUTHORISED);
		 	} else if ($exception instanceof ThrottleRequestsException) {
				return response()->json(['status'=>CODE_UNAUTHORISED,'message'=>trans('message.TO_MANY_ATTEMPTS'),'data'=>'','type'=> CODE_UNAUTHORISED],CODE_UNAUTHORISED);
		 	}
		}
		return $next($request);
 	}
}
