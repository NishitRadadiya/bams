<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\Company\Entities\BamsLoginDetails;
use Modules\Company\Entities\CompanyGroupMaster;
use Modules\Company\Entities\CompanyUserRights;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\CompanyUserBranchMap;
use Modules\Company\Http\Requests\CompanyUserLoginRequest;
use Tymon\JWTAuth\Facades\JWTAuth;
use Modules\Admin\Entities\StateMaster;
use App\Models\MediaMaster;
use Auth;


class CompanyUserLoginController extends Controller
{
	/**
	 * Create a new AuthController instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		$this->middleware('auth:' . COMPANY_GUARD_API, ['except' => ['login','forgotPassword']]);
	}

	/**
	 * Get a JWT via given credentials.
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */

	public function login(CompanyUserLoginRequest $request)
	{
		$field = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

		$credentials 	= [$field => $request->username, 'password' => $request->password];
		
		if(Auth::guard(COMPANY_GUARD_API)->attempt(['username' => $request->username, 'password' => $request->password]))
		{
			$user 		= Auth::guard(COMPANY_GUARD_API)->user();

			if($user->is_active != 1)
			{
				Auth::guard(COMPANY_GUARD_API)->logout();
				return sendError('User is not approved or active.',[],VALIDATION_ERROR);
				exit;
			}
			$token 		= Auth::guard(COMPANY_GUARD_API)->login($user);
			$this->logmanager($request->merge(['access_token'=>$token,'type'=>'Vendor']));
			$user_data 	= $this->respondWithToken($token,$request);
			return sendResponse($user_data, 'successfully Login');
				//return redirect('/admin/dashboard');
		} else if(Auth::guard(COMPANY_GUARD_API)->attempt(['orange_hrms_code' => $request->username, 'password' => $request->password])){
			$user 		= Auth::guard(COMPANY_GUARD_API)->user();

			if($user->is_active != 1)
			{
				Auth::guard(COMPANY_GUARD_API)->logout();
				return sendError('User is not approved or active.',[],VALIDATION_ERROR);
				exit;
			}
			$token 		= Auth::guard(COMPANY_GUARD_API)->login($user);
			$this->logmanager($request->merge(['access_token'=>$token,'type'=>'Vendor']));
			$user_data 	= $this->respondWithToken($token,$request);
			return sendResponse($user_data, 'successfully Login');
		} else {
			return sendError('These credentials do not match our records.',[],VALIDATION_ERROR);
		}
	}


    public function logmanager($request){
        $hashtoken          = $request->header('remark');
		$loginuserId        =  auth(COMPANY_GUARD_API)->user()->companyuserid;
		$remark				= $request->header('remark');
		$devicetype 		= $request->header('x-device-type');
		$appversion 		= $request->header('x-app-version');
		$devicetoken 		= $request->header('x-device-token');
		$deviceinfo 		= $request->header('x-device-info');
        $access_token       = (isset($request->access_token) && !empty($request->access_token)) ? $request->access_token : '';
		$localization 		= $request->header('X-localization');
	 	return BamsLoginDetails::franchisewritelog($hashtoken, $loginuserId,$remark,$devicetype,$appversion,$access_token,$devicetoken,$deviceinfo);
    }

	/**
	 * Get the authenticated User.
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function profile(Request $request)
	{
		$user 		= auth(COMPANY_GUARD_API)->user();
		$version 	= '';
		$deviceType = $request->header('x-device-type') == iOS_TYPE ? iOS_TYPE : ANDROID_TYPE;
		if ($deviceType == ANDROID_TYPE) {
			$version= ANDROID_APP_VERSION;
		} else {
			$version= IOS_APP_VERSION;
		}
		$user_type 			= $user->user_type;
		$user_id 			= $user->companyuserid;
		$com_state_code		= StateMaster::where('state_id',$user->state_id)->value('gst_state_code_id');
		$company_user_rights= CompanyUserRights::CompanyUserRightsByRole(0,$user_type);
		$user_rights_falg 	= CompanyUserRights::CompnyUserDahsboardFlag(0,$user_type);
		$profile_photo		= (isset($user->profile_photo) && !empty($user->profile_photo) ? MediaMaster::getMediaById($user->profile_photo) : []);
		$default_branch_id	= 0;
		$assign_branch_id 	= 0;
		$default_branch_name= '';
		$assign_branch_name = '';
		$CompanyBranchData 	= CompanyUserBranchMap::select('company_user_branch_map.*','CB.ho_name as branch_name')
													->leftjoin('company_branches as CB','CB.id','company_user_branch_map.branch_id')
													->where('company_user_id',$user_id)->get();
		if(!empty($CompanyBranchData)){
			$assign_branch_id 			= '';
			$assign_branch_name 		= '';
			foreach($CompanyBranchData as $key=>$value){
				$is_default 			= (isset($value->is_default) && (!empty($value->is_default)) ? $value->is_default : 0);
				$branch_id 				= (isset($value->branch_id) && (!empty($value->branch_id)) ? $value->branch_id : 0);
				$branch_name 			= (isset($value->branch_name) && (!empty($value->branch_name)) ? $value->branch_name : 0);
				if($is_default == 1){
					$default_branch_id 	= $branch_id;
					$default_branch_name= $branch_name;
				} 
				if($is_default == 0){
					
					$assign_branch_id 	.= $branch_id.',';
					$assign_branch_name	.= $branch_name.',';
				}
			}
		}
		$user["default_branch_id"]	= $default_branch_id;
		$user["default_branch_name"]= $default_branch_name;
		$user["assign_branch_id"]	= $assign_branch_id;
		$user["assign_branch_name"]	= $assign_branch_name;
		$user['UserRights']			= $user_rights_falg;
		$user['profile_photo']		= $profile_photo;
		$user['state_code']			= $com_state_code;
		$user["CGST"] 				= CGST;
		$user["SGST"] 				= SGST;
		$user["IGST"] 				= IGST;
		$user["VAT"] 				= VAT;
		$user["version"] 			= $version;
		return sendResponse($user, 'User Profile');
	}

	/**
	 * Log the user out (Invalidate the token).
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function logout()
	{
		auth(COMPANY_GUARD_API)->logout();
		return sendResponse([], 'Successfully logged out');
	}

	/**
	 * Refresh a token.
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function refresh()
	{
		return sendResponse($this->respondWithToken(auth(COMPANY_GUARD_API)->refresh()), 'Token Hase Been Successfully Refresh.');
	}

	/**
	 * Get the token array structure.
	 *
	 * @param  string $token
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
	protected function respondWithToken($token,$request='')
	{
		$user 		= auth(COMPANY_GUARD_API)->user();
		$user_type 	= $user->user_type;
		$user_id 	= $user->companyuserid;
		$version 	= '';
		$deviceType = $request->header('x-device-type') == iOS_TYPE ? iOS_TYPE : ANDROID_TYPE;
		if ($deviceType == ANDROID_TYPE) {
			$version= ANDROID_APP_VERSION;
		} else {
			$version= IOS_APP_VERSION;
		}
		$company_user_rights		= CompanyUserRights::CompanyUserRightsByRole(0,$user_type);
		$user_rights_falg 			= CompanyUserRights::CompnyUserDahsboardFlag(0,$user_type);
		$com_state_code				= StateMaster::where('state_id',$user->state_id)->value('gst_state_code_id');
		$user['state_code'] 		= $com_state_code;
		$user['profile_photo']		= (!empty($user->profile_photo) ? MediaMaster::getMediaById($user->profile_photo) : []);
		$user['UserRights']			= $user_rights_falg;
		$default_branch_id			= 0;
		$assign_branch_id 			= 0;
		$default_branch_name 		= '';
		$assign_branch_name 		= '';
		$profile_photo				= (isset($user->profile_photo) && !empty($user->profile_photo) ? MediaMaster::getMediaFromStorageById($user->profile_photo) : []);
		$CompanyBranchData 			= CompanyUserBranchMap::select('company_user_branch_map.*','CB.ho_name as branch_name')
													->leftjoin('company_branches as CB','CB.id','company_user_branch_map.branch_id')
													->where('company_user_id',$user_id)->get();
		if(!empty($CompanyBranchData)){
			$assign_branch_id 		= '';
			$assign_branch_name 	= '';
			foreach($CompanyBranchData as $key=>$value){
				$is_default 			= (isset($value->is_default) && (!empty($value->is_default)) ? $value->is_default : 0);
				$branch_id 				= (isset($value->branch_id) && (!empty($value->branch_id)) ? $value->branch_id : 0);
				$branch_name 			= (isset($value->branch_name) && (!empty($value->branch_name)) ? $value->branch_name : 0);
				if($is_default == 1){
					$default_branch_id 	= $branch_id;
					$default_branch_name= $branch_name;
				} 
				if($is_default == 0){
					
					$assign_branch_id 	.= $branch_id.',';
					$assign_branch_name	.= $branch_name.',';
				}
			}
		}
		$user["default_branch_id"]	= $default_branch_id;
		$user["default_branch_name"]= $default_branch_name;
		$user["assign_branch_id"]	= $assign_branch_id;
		$user["assign_branch_name"]	= $assign_branch_name;
		$user['profile_photo']		= $profile_photo;
		$user['state_code']			= $com_state_code;
		$user["CGST"] 				= CGST;
		$user["SGST"] 				= SGST;
		$user["IGST"] 				= IGST;
		$user["VAT"] 				= VAT;
		$user["version"] 			= $version;
		return [
			'access_token'  => $token,
			'token_type'    => 'bearer',
            'user'          => auth(COMPANY_GUARD_API)->user(),
			'expires_in'    => auth(COMPANY_GUARD_API)->factory()->getTTL() * 60,
			//'user_rights'	=> $company_user_rights,
		];
	}

    public function UserInformation()
	{
        $data=[];
        $user        =  auth(COMPANY_GUARD_API)->user();


        return $data;
	}

	/*
	Use 	: Change password
	date 	: 08 March 2022
	Author 	: Hasmukhi
	*/
	public function changePassword(Request $request){
		try{
			$user_id 	= auth(COMPANY_GUARD_API)->user()->companyuserid;
			$data 		= CompanyUser::changePassword($request,$user_id);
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

	/*
	Use 	: Change password
	date 	: 08 March 2022
	Author 	: Hasmukhi
	*/
	public function changeProfile(Request $request){
		try{
			$user_id 	= auth(COMPANY_GUARD_API)->user()->companyuserid;
			$data 		= CompanyUser::changeProfile($request,$user_id);
			if($data > 0){
				return sendResponse($data,"Change Profile Successfully");
			} else {
				return sendError("Profile not changed",[],ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}

	}

	/*
	Use 	: Change password
	date 	: 08 March 2022
	Author 	: Hasmukhi
	*/
	public function forgotPassword(Request $request){
		try{
			$data 		= CompanyUser::forgotPassword($request);
			if($data > 0){
				return sendResponse($data,"Password send Successfully");
			} else {
				return sendError("Password not send",[],ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}

	}
	
	/*
	Use 	: Version Data
	Date 	: 14 April 2022
	Author 	: Hasmukhi
	*/
	public static function getVersion(Request $request){
		try{
			$deviceType = $request->header('x-device-type') == iOS_TYPE ? iOS_TYPE : ANDROID_TYPE;
			if ($deviceType == ANDROID_TYPE) {
				$version= ANDROID_APP_VERSION;
			} else {
				$version= IOS_APP_VERSION;
			}
			return sendResponse($data,"Version Fetch");
		} catch(\Exception $e){
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

}
