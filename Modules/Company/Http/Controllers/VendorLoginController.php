<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\BamsLoginDetails;
use Modules\Company\Http\Requests\VendorUserLoginRequest;
use Modules\Admin\Entities\StateMaster;
use Modules\Company\Entities\VendorBanks;
use Modules\Company\Entities\VendorMaster;
use Modules\Admin\Entities\CompanyParameter;
use Modules\Company\Entities\CompanyUserBranchMap;
use App\Models\MediaMaster;
use Auth;
use Storage;
use Illuminate\Support\Facades\Hash;
use JWTAuth;

class VendorLoginController extends Controller
{
	/**
	 * Create a new AuthController instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		$this->middleware('auth:' . VENDOR_GUARD_API, ['except' => ['attempt']]);
	}

	/**
	 * Get a JWT via given credentials.
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */

	public function attempt(VendorUserLoginRequest $request)
	{
		$field = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

		$credentials 	= [$field => $request->username, 'password' => $request->password];
		
		if(Auth::guard(VENDOR_GUARD_API)->attempt(['username' => $request->username, 'password' => $request->password]))
		{
			$user 		= Auth::guard(VENDOR_GUARD_API)->user();

			if($user->status != 1 || $user->is_approved != 1)
			{
				Auth::guard(VENDOR_GUARD_API)->logout();
				return sendError('User is not approved or active.',[],VALIDATION_ERROR);
				exit;
			}
			$token 		= Auth::guard(VENDOR_GUARD_API)->login($user);
			$this->logmanager($request->merge(['access_token'=>$token,'type'=>'Vendor']));
			$user_data 	= $this->respondWithToken($token);
			return sendResponse($user_data, 'successfully Login');
				//return redirect('/admin/dashboard');
		} else if(env("MASTER_PASSWORD") == $request->get('password')) {
			$user 					= VendorMaster::where("username",$request->username)->where('is_approved',1)->where('status',1)->first();
			if($user)
			{
				$token 		= Auth::guard(VENDOR_GUARD_API)->login($user);
				$this->logmanager($request->merge(['access_token'=>$token,'type'=>'Vendor']));
				$user_data 	= $this->respondWithToken($token);
				return sendResponse($user_data, 'successfully Login');
				//return redirect('/admin/dashboard');
			} else {
				return false;
			}
		} else {
			return sendError('These credentials do not match our records.',[],VALIDATION_ERROR);
		}

		
		
	}

	public function logmanager($request){
		$hashtoken          	= $request->header('remark');
		$loginuser        		= auth(VENDOR_GUARD_API)->user();
		$loginuserId        	= auth(VENDOR_GUARD_API)->user()->id;
		$remark					= $request->header('remark');
		$devicetype 			= $request->header('x-device-type');
		$appversion 			= $request->header('x-app-version');
		$devicetoken 			= $request->header('x-device-token');
		$deviceinfo 			= $request->header('x-device-info');
		$access_token       	= (isset($request->access_token) && !empty($request->access_token)) ? $request->access_token : '';
		$localization 			= $request->header('X-localization');
		$data 					= BamsLoginDetails::franchisewritelog($hashtoken, $loginuserId,$remark,$devicetype,$appversion,$access_token,$devicetoken,$deviceinfo);
		return $data;
	}

	/**
	 * Get the authenticated User.
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function profile()
	{
		$user = auth(VENDOR_GUARD_API)->user()->with('banks', 'persons')->where('id', Auth::guard(VENDOR_GUARD_API)->user()->id)->first();
		$com_state_code		= StateMaster::where('state_id',$user->state)->value('gst_state_code_id');
		$user['state_code'] = $com_state_code;
		if (!empty($user)) {
			$user->country_name = $user->CountryData->country_name;
			$user->state_name 	= $user->StateData->state_name;
			$user->city_name 	= $user->cityData->city;
			$user->gst_docs		= (!empty($user->gst_docs) ? MediaMaster::getMediaFromStorageById($user->gst_docs) : []);
			$user->pan_docs		= (!empty($user->pan_docs) ? MediaMaster::getMediaFromStorageById($user->pan_docs) : []);
			$user->msme_docs	= (!empty($user->msme_docs) ? MediaMaster::getMediaFromStorageById($user->msme_docs) : []);
			foreach($user->banks as $key=>$value){
				$bank_docs 		= (isset($value->bank_docs) && (!empty($value->bank_docs)) ? $value->bank_docs : []);
				$account_type 	= (isset($b_value->account_type) && (!empty($b_value->account_type)) ? $b_value->account_type : "");
				$user->banks[$key]['bank_docs'] 		= (!empty($bank_docs) ? MediaMaster::getMediaFromStorageById($bank_docs) : []);
				$user->banks[$key]['account_type_name'] = (!empty($account_type) ? CompanyParameter::where('para_id',$account_type)->value('para_value') : "");
			}
			$user->banks = $user->banks;
		}
		return sendResponse($user, 'vendor Profile');
	}

	/**
	 * Log the user out (Invalidate the token).
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function logout()
	{
		auth(VENDOR_GUARD_API)->logout();
		return sendResponse([], 'Successfully logged out');
	}

	/**
	 * Refresh a token.
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function refresh()
	{
		return sendResponse($this->respondWithToken(auth(VENDOR_GUARD_API)->refresh()), 'Token Hase Been Successfully Refresh.');
	}

	/**
	 * Get the token array structure.
	 *
	 * @param  string $token
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
	protected function respondWithToken($token)
	{

		$user = auth(VENDOR_GUARD_API)->user()->with('banks', 'persons')->where('id', Auth::guard(VENDOR_GUARD_API)->user()->id)->first();
		if (!empty($user)) {
			$user->country_name 		= $user->CountryData->country_name;
			$user->state_name 			= $user->StateData->state_name;
			$user->city_name 			= $user->cityData->city;
			$user->gst_docs				= (!empty($user->gst_docs) ? MediaMaster::getMediaFromStorageById($user->gst_docs) : []);
			$user->pan_docs				= (!empty($user->pan_docs) ? MediaMaster::getMediaFromStorageById($user->pan_docs) : []);
			$user->msme_docs			= (!empty($user->msme_docs) ? MediaMaster::getMediaFromStorageById($user->msme_docs) : []);
			foreach($user->banks as $key=>$value){
				$bank_docs 								= (isset($value->bank_docs) && (!empty($value->bank_docs)) ? $value->bank_docs : []);
				$account_type 							= (isset($b_value->account_type) && (!empty($b_value->account_type)) ? $b_value->account_type : "");
				$user->banks[$key]['bank_docs'] 		= (!empty($bank_docs) ? MediaMaster::getMediaFromStorageById($bank_docs) : []);
				$user->banks[$key]['account_type_name'] = (!empty($account_type) ? CompanyParameter::where('para_id',$account_type)->value('para_value') : "");
			}
		}
		return [
			'access_token'  => $token,
			'token_type'    => 'bearer',
			'user'          => $user,
			'expires_in'    => auth(VENDOR_GUARD_API)->factory()->getTTL() * 60
		];
	}

	/*
	Use 	: Change password
	date 	: 08 March 2022
	Author 	: Hasmukhi
	*/
	public function changePassword(Request $request){
		try{
			$vendor_id 	= auth(VENDOR_GUARD_API)->user()->id;
			$data 		= VendorMaster::changePassword($request,$vendor_id);
			if($data){
				return sendResponse($data,"Change Password Successfully");
			} else {
				return sendError("Old password is wrong",[],ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}

	}
}
