<?php
namespace App\Http\Middleware;

use JWTAuth;
use Illuminate\Support\Facades\Auth;

use Closure;

class CheckVersion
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
		//1.0.1 ios customer

		//dd($_SERVER);
		$anroidCustomerVersion 	= ANDROID_CUSTOMER_APP_VERSION;
		$androidDriverVersion 	= ANDROID_DRIVER_APP_VERSION;
		$androidFranchiseVersion= ANDROID_COMPANY_APP_VERSION;
		$iosCustomerVersion    	= IOS_CUSTOMER_APP_VERSION;
		$iosDriverVersion    	= IOS_DRIVER_APP_VERSION;
		$iosFranchiseVersion 	= IOS_FRANCHISE_APP_VERSION;
		$androidFOSVersion 		= ANDROID_FOS_APP_VERSION;
		$iosFOSVersion 			= IOS_FOS_APP_VERSION;
		if(empty($_SERVER['HTTP_X_DEVICE_TOKEN'])) {
			return response()->json(['status'=>UNAUTHENTICATED,'message'=>trans('message.DEVICE_TOKEN_REQUIRED'),'data'=>'','type'=> UNAUTHENTICATED],UNAUTHENTICATED);
		}
		if(empty($_SERVER['HTTP_X_APP_VERSION'])) {
			return response()->json(['status'=>UNAUTHENTICATED,'message'=>trans('message.APP_VERSION_NOT_FOUND'),'data'=>'','type'=> UNAUTHENTICATED],UNAUTHENTICATED);
		}

		if(empty($_SERVER['HTTP_X_DEVICE_TYPE'])) {
			return response()->json(['status'=>UNAUTHENTICATED,'message'=>trans('message.DEVICE_TYPE_NOT_FOUND'),'data'=>'','type'=> UNAUTHENTICATED],UNAUTHENTICATED);
		}


		// if(empty($_SERVER['HTTP_X_APP_TYPE'])) {
		// 	return response()->json(['status'=>UNAUTHENTICATED,'message'=>trans('message.APP_TYPE_NOT_FOUND'),'data'=>'','type'=> UNAUTHENTICATED],UNAUTHENTICATED);
		// }

		if($_SERVER['HTTP_X_DEVICE_TYPE']=="ANDROID") {
			if(isset($_SERVER['HTTP_X_APP_TYPE']) && $_SERVER['HTTP_X_APP_TYPE'] == CUSTOMER_X_APP_TYPE){
				if(!in_array($_SERVER['HTTP_X_APP_VERSION'],$anroidCustomerVersion)){
					return response()->json(['status'=>UNAUTHENTICATED,'message'=>trans('message.APP_VERSION_UPGRADE'),'data'=>'','type'=> UNAUTHENTICATED],UNAUTHENTICATED);
				}
			}
			if(!in_array($_SERVER['HTTP_X_APP_VERSION'],$androidDriverVersion)){
				if(isset($_SERVER['HTTP_X_APP_TYPE']) && $_SERVER['HTTP_X_APP_TYPE'] == DRIVER_X_APP_TYPE) {
					return response()->json(['status'=>UNAUTHENTICATED,'message'=>trans('message.APP_VERSION_UPGRADE'),'data'=>'','type'=> UNAUTHENTICATED],UNAUTHENTICATED);
				}
			}
			if(isset($_SERVER['HTTP_X_APP_TYPE']) && $_SERVER['HTTP_X_APP_TYPE'] == CUSTOMER_X_APP_TYPE) {
				if(!in_array($_SERVER['HTTP_X_APP_VERSION'],$androidFranchiseVersion)){
					return response()->json(['status'=>UNAUTHENTICATED,'message'=>trans('message.APP_VERSION_UPGRADE'),'data'=>'','type'=> UNAUTHENTICATED],UNAUTHENTICATED);
				}
			}
			if(isset($_SERVER['HTTP_X_APP_TYPE']) && $_SERVER['HTTP_X_APP_TYPE'] == FOS_X_APP_TYPE) {
				if(!in_array($_SERVER['HTTP_X_APP_VERSION'],$androidFOSVersion)){
					return response()->json(['status'=>UNAUTHENTICATED,'message'=>trans('message.APP_VERSION_UPGRADE'),'data'=>'','type'=> UNAUTHENTICATED],UNAUTHENTICATED);
				}
			}
		} else if($_SERVER['HTTP_X_DEVICE_TYPE']=="IOS") {
			if(isset($_SERVER['HTTP_X_APP_TYPE']) && $_SERVER['HTTP_X_APP_TYPE'] == CUSTOMER_X_APP_TYPE){
				if(!in_array($_SERVER['HTTP_X_APP_VERSION'],$iosCustomerVersion)) {
					return response()->json(['status'=>UNAUTHENTICATED,'message'=>trans('message.APP_VERSION_UPGRADE'),'data'=>'','type'=> UNAUTHENTICATED],UNAUTHENTICATED);
				}
			}
			if(isset($_SERVER['HTTP_X_APP_TYPE']) && $_SERVER['HTTP_X_APP_TYPE'] == DRIVER_X_APP_TYPE) {
				if(!in_array($_SERVER['HTTP_X_APP_VERSION'],$iosDriverVersion)) {
					return response()->json(['status'=>UNAUTHENTICATED,'message'=>trans('message.APP_VERSION_UPGRADE'),'data'=>'','type'=> UNAUTHENTICATED],UNAUTHENTICATED);
				}
			}
			if(isset($_SERVER['HTTP_X_APP_TYPE']) && $_SERVER['HTTP_X_APP_TYPE'] == CUSTOMER_X_APP_TYPE) {
				if(!in_array($_SERVER['HTTP_X_APP_VERSION'],$iosFranchiseVersion)) {
					return response()->json(['status'=>UNAUTHENTICATED,'message'=>trans('message.APP_VERSION_UPGRADE'),'data'=>'','type'=> UNAUTHENTICATED],UNAUTHENTICATED);
				}
			}
			if(isset($_SERVER['HTTP_X_APP_TYPE']) && $_SERVER['HTTP_X_APP_TYPE'] == FOS_X_APP_TYPE) {
				if(!in_array($_SERVER['HTTP_X_APP_VERSION'],$iosFOSVersion)) {
					return response()->json(['status'=>UNAUTHENTICATED,'message'=>trans('message.APP_VERSION_UPGRADE'),'data'=>'','type'=> UNAUTHENTICATED],UNAUTHENTICATED);
				}
			}
		} else {
			return response()->json(['status'=>UNAUTHENTICATED,'message'=>trans('message.PASS_CORRECT_DEVICE_TYPE'),'data'=>'','type'=> UNAUTHENTICATED],UNAUTHENTICATED);
		}
		return $next($request);
	}
}
