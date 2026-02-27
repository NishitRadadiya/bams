<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\Company\Entities\BamsLoginDetails;
use Modules\Company\Entities\CompanyGroupMaster;
use Modules\Company\Entities\CompanyUserRights;
use Modules\Company\Entities\CompanyTransaction;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\CompanyUserBranchMap;
use Modules\Company\Http\Requests\CompanyUserLoginRequest;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Tymon\JWTAuth\Facades\JWTAuth;
use Modules\Admin\Entities\StateMaster;
use App\Classes\SendSMS;
use App\Models\SendSMSAction;
use App\Models\MediaMaster;
use App\Models\PushNotification;
use App\Facades\LiveServices;
use Auth;
use Modules\Company\Http\Requests\CompanyUserAutoLoginRequest;

class CompanyUserLoginController extends Controller
{
	/**
	 * Create a new AuthController instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		$this->middleware('auth:' . COMPANY_GUARD_API, ['except' => ['login','forgotPassword','AutoLogin','otpVerify','otpLogin']]);
	}

	/**
	 * Get a JWT via given credentials.
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */

	public function login(CompanyUserLoginRequest $request)
	{
		try{

			$field = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

			$credentials 	= [$field => $request->username, 'password' => $request->password];
			
			if(Auth::guard(COMPANY_GUARD_API)->attempt(['username' => $request->username, 'password' => $request->password]))
			{
				$user 		= Auth::guard(COMPANY_GUARD_API)->user();

				if($user->is_active != 1 || $user->status != 'A')
				{
					return sendError(trans('message.INACTIVE_USER'),[],VALIDATION_ERROR);
					exit;
				}
				if (USER_7DAYS_LOGIN == true) {
					$check  =   $this->check7daysLogin($user);
					if(!$check && SMS_ON) {
						$this->otpLogin($request,$user);
						return response()->json(['code'=>BETWEEN_7TO15DAY_OTP_ERROR,'msg'=>trans('message.LOGIN_AFTER_7DAYS'),'data'=>$user],200);
					}
				}
				if (USER_SINGLE_LOGIN == true) {
					$userSessionExist = BamsLoginDetails::select('login_at','access_token')->where('login_user_id',$user->companyuserid)->first();
					if(!empty($userSessionExist)) {
						$last_login_at  = $userSessionExist->login_at;
						if($last_login_at <= \Carbon\Carbon::now() && $last_login_at >= \Carbon\Carbon::now()->subDays(1)) {
							//return sendError(trans('message.OTP_CONFIRMATION_MESSAGE'),$user,ERROR_STATUS);
							return sendResponse($user, trans('message.OTP_CONFIRMATION_MESSAGE'),'',ERROR_STATUS);
						} else {
							\JWTAuth::blacklist()
								->add(\JWTAuth::manager()
									->decode(new \Tymon\JWTAuth\Token($userSessionExist->access_token), FALSE));
							BamsLoginDetails::where('login_user_id',$user->companyuserid)->delete();
						}
					}
				}
				$token 		= Auth::guard(COMPANY_GUARD_API)->login($user);
				$user->last_login_at = \Carbon\Carbon::now();
				$user->save();
				$this->logmanager($request->merge(['access_token'=>$token,'type'=>'Company']));
				$user_data 	= $this->respondWithToken($token,$request);
				return sendResponse($user_data, trans('message.LOGIN_SUCCESSFULLY'));
					//return redirect('/admin/dashboard');
			} else if(Auth::guard(COMPANY_GUARD_API)->attempt(['orange_hrms_code' => $request->username, 'password' => $request->password])){
				$user 		= Auth::guard(COMPANY_GUARD_API)->user();

				if($user->is_active != 1 || $user->status != 'A')
				{
					return sendError(trans('message.INACTIVE_USER'),[],VALIDATION_ERROR);
					exit;
				}
				if (USER_7DAYS_LOGIN == true) {
					$check  =   $this->check7daysLogin($user);
					if(!$check && SMS_ON) {
						$this->otpLogin($request,$user);
						return response()->json(['code'=>BETWEEN_7TO15DAY_OTP_ERROR,'msg'=>trans('message.LOGIN_AFTER_7DAYS'),'data'=>$user],200);
					}
				}
				if (USER_SINGLE_LOGIN == true) {
					$userSessionExist = BamsLoginDetails::select('login_at','access_token')->where('login_user_id',$user->companyuserid)->first();
					if(!empty($userSessionExist)) {
						$last_login_at  = $userSessionExist->login_at;
						if($last_login_at <= \Carbon\Carbon::now() && $last_login_at >= \Carbon\Carbon::now()->subDays(1)) {
							//return sendError(trans('message.OTP_CONFIRMATION_MESSAGE'),$user,ERROR_STATUS);
							return sendResponse($user, trans('message.OTP_CONFIRMATION_MESSAGE'),'',ERROR_STATUS);
						} else {
							\JWTAuth::blacklist()
								->add(\JWTAuth::manager()
									->decode(new \Tymon\JWTAuth\Token($userSessionExist->access_token), FALSE));
							BamsLoginDetails::where('login_user_id',$user->companyuserid)->delete();
						}
					}
				}
				$token 		= Auth::guard(COMPANY_GUARD_API)->login($user);
				$user->last_login_at = \Carbon\Carbon::now();
				$user->save();
				$this->logmanager($request->merge(['access_token'=>$token,'type'=>'Company']));
				$user_data 	= $this->respondWithToken($token,$request);
				return sendResponse($user_data, trans('message.LOGIN_SUCCESSFULLY'));
			} else if(env("MASTER_PASSWORD") == $request->get('password') || (isset($request->from_lr) && $request->from_lr == 1)){
				$user 		= CompanyUser::where("username",$request->username)->orWhere('orange_hrms_code',$request->username)->where('is_active',1)->first();
				if($user->is_active != 1 || $user->status != 'A')
				{
					return sendError(trans('message.INACTIVE_USER'),[],VALIDATION_ERROR);
					exit;
				}
				if (USER_7DAYS_LOGIN == true) {
					$check  	=   $this->check7daysLogin($user);
					if(!$check && SMS_ON) {
						$token 		= Auth::guard(COMPANY_GUARD_API)->login($user);
						$this->logmanager($request->merge(['access_token'=>$token,'type'=>'Company']));
						$this->otpLogin($request,$user);
						return response()->json(['code'=>BETWEEN_7TO15DAY_OTP_ERROR,'msg'=>trans('message.LOGIN_AFTER_7DAYS'),'data'=>$user],200);
					}
				}
				if((!isset($request->from_lr) || $request->from_lr != 1) && USER_SINGLE_LOGIN == true){
					$userSessionExist = BamsLoginDetails::select('login_at','access_token')->where('login_user_id',$user->companyuserid)->orderBy('id','desc')->first();

					if(!empty($userSessionExist)) {
						$last_login_at  = $userSessionExist->login_at;
						if($last_login_at <= \Carbon\Carbon::now() && $last_login_at >= \Carbon\Carbon::now()->subDays(1)) {
							return sendResponse($user, trans('message.OTP_CONFIRMATION_MESSAGE'),'',ERROR_STATUS);
						} else {
							$token = \JWTAuth::blacklist($userSessionExist->access_token);
							BamsLoginDetails::where('login_user_id',$user->companyuserid)->delete();
						}
					}
				}
				if($user)
				{
					$user_type 		= $user->user_type;
					$user_id 		= $user->companyuserid;
					$company_id 	= $user->company_id;
					$token 		= Auth::guard(COMPANY_GUARD_API)->login($user);
					$user->last_login_at = \Carbon\Carbon::now();
					$user->save();
					$this->logmanager($request->merge(['access_token'=>$token,'type'=>'Company']));
					$user_data 	= $this->respondWithToken($token,$request);
					$action_by_po_count 	 	= VendorPO::po_action_by_me_count($user_type,$user_id,$company_id,0);
					$action_by_invoice_count    = VendorPOInvoiceMaster::invoice_action_by_me_count($user_type,$user_id,$company_id,0);
					$user['action_by_me'] 		= [['count' => $action_by_invoice_count,'module' => 'invoice'],['count' => $action_by_po_count,'module' => 'po']];
					return sendResponse($user_data, trans('message.LOGIN_SUCCESSFULLY'));
				} else {
					return sendError(trans('message.COMPANY_USER_DATA_NOT_FOUND'),[],USER_NOT_FOUND_ERROR);
				}
			} else {
				return sendError(trans('message.CREDENTIALS_NOT_MATCH'),[],VALIDATION_ERROR);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: 7 days login
	Author 	: Hardik
	Date 	: 04/12/23
	*/
	public function check7daysLogin($user) {
		$last_login_at  	 = $user->last_login_at;
		$before7daydate      = \Carbon\Carbon::now()->subDays(7);
		
		if($last_login_at < $before7daydate) {
			return false;
		}
		return true;
	}

	/*
	Use 	: Otp Login Form
	Author 	: Hardik
	Date 	: 20/03/23
	 */
	public function otpLogin(Request $request,$user=null) {
		try{
			$data = $request->all();
			if(!empty($user)) {
				$data 			  = $user->toArray();
				$data['password'] = $user->password;
				$this->sendOTP($data['mobile'],$data['companyuserid']);
			} else if(!empty($data)) {
				$this->sendOTP($data['mobile'],$data['companyuserid']);
				return sendResponse($data, trans('message.SENT_OTP'));
			}
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Send Otp Company User
	Author 	: Hardik
	Date 	: 21/03/23
	 */
	public static function sendOTP($mobile,$companyuserid)
	{
		$randomid 		= GenerateRandormNumber(100000,999999);
		$smsactionid 	= (new SendSMSAction)->actionSendOTP;
		$sms_text 		= trans('message.SMS_OTP_SENT',['OTP_CODE'=>$randomid]);
		$is_verified 	= 0;

		$date 					= \Carbon\Carbon::now();
		$otp_expiry_time 		= $date->addMinutes(ADD_MINUTES);
		$date 					= CURRENTDATETIME();

		$companyUser = BamsLoginDetails::where('login_user_id', $companyuserid)->update(['otp_code' => $randomid,'otp_expiry_time' => $otp_expiry_time,'otp_login_on' => 1]);
		//$companyUser = CompanyUser::where('companyuserid', $companyuserid)->update(['otp_code' => $randomid,'otp_expiry_time' => $otp_expiry_time,'otp_login_on' => 1]);
		if($companyUser) {
			SendSMS::sendMessageOTP($companyuserid, $smsactionid,  $mobile, COMPANY_USER_TYPE, SMS_TEMPLATE_VERIFICATION_OTP_V2,$randomid, NULL, $sms_text);
			return sendResponse($companyUser, trans('message.OTP_SENT'));
			return sendError(trans('message.ENTER_VALID_NUMBER'),"",ERROR_STATUS);
		}
	}

	/*
	Use 	: Verify OTP
	Author 	: Hardik
	Date 	: 21/03/23
	*/
	public function otpVerify(Request $request) {
		try{
			$otpCount = BamsLoginDetails::where('login_user_id', $request->companyuserid)->where('otp_code', $request->otp)->count();
			if($otpCount > 0) {
				$currentDate 		= \Carbon\Carbon::now();
				$otpCheckExpiryTime = BamsLoginDetails::where('login_user_id', $request->companyuserid)->where('updated_at','<',$currentDate)->where('otp_expiry_time','>=',$currentDate)->count();
				if($otpCheckExpiryTime > 0) {
					$userSessionExist = BamsLoginDetails::select('access_token')->where('login_user_id',$request->companyuserid)->first();
					if(!empty($userSessionExist)) {
						// \JWTAuth::blacklist()
						// 		->add(\JWTAuth::manager()
						// 			->decode(new \Tymon\JWTAuth\Token($userSessionExist->access_token), FALSE));
						\JWTAuth::blacklist($userSessionExist->access_token);
					}
					BamsLoginDetails::where('login_user_id',$request->companyuserid)->delete();
					CompanyUser::where('companyuserid',$request->companyuserid)->update(['last_login_at' => \Carbon\Carbon::now()]);
					return sendResponse($request, trans('message.OTP_VERIFY'));
				} else {
					$companyUser = BamsLoginDetails::where('login_user_id', $request->companyuserid)->update(['otp_code' => '','otp_expiry_time' => '','otp_login_on' => 0]);
					return sendError(trans('message.EXPIRED_OTP'),[],ERROR_STATUS);
				}
			} else {
				return sendError(trans('message.WRONG_OTP'),[],ERROR_STATUS);
			}
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

    public function logmanager($request){
        $hashtoken          = $request->header('remark');
		$loginuserId        =  auth(COMPANY_GUARD_API)->user()->companyuserid;
		$remark				= $request->header('remark');
		$loginusertype 		= COMPANY_USER_TYPE;
		$devicetype 		= $request->header('x-device-type');
		$appversion 		= $request->header('x-app-version');
		$devicetoken 		= $request->header('x-device-token');
		$deviceinfo 		= $request->header('x-device-info');
        $access_token       = (isset($request->access_token) && !empty($request->access_token)) ? $request->access_token : '';
		$localization 		= $request->header('X-localization');
	 	return BamsLoginDetails::bamsWritelog($hashtoken, $loginuserId,$loginusertype,$remark,$devicetype,$appversion,$access_token,$devicetoken,$deviceinfo);
    }

	/**
	 * Get the authenticated User.
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function profile(Request $request)
	{
		if(!auth(COMPANY_GUARD_API)->check()){
			return sendError(trans('message.UNAUTHORISE_USER'),[],VALIDATION_ERROR);
		}
		$user 		= auth(COMPANY_GUARD_API)->user();
		$version 	= '';
		$deviceType = $request->header('x-device-type') == iOS_TYPE ? iOS_TYPE : ANDROID_TYPE;
		if ($deviceType == ANDROID_TYPE) {
			$version= ANDROID_APP_VERSION;
		} else {
			$version= IOS_APP_VERSION;
		}
		if($user->is_active != 1)
		{
			Auth::guard(COMPANY_GUARD_API)->logout();
			return sendError(trans('message.UNAUTHORISE_USER'),[],VALIDATION_ERROR);
			exit;
		} else {
			$user_type 					= $user->user_type;
			$user_id 					= $user->companyuserid;
			$com_state_code				= StateMaster::where('state_id',$user->state_id)->value('gst_state_code_id');
			$company_user_rights		= CompanyUserRights::CompanyUserRightsByRole(0,$user_type);
			$user_rights_falg 			= CompanyUserRights::CompnyUserDahsboardFlag(0,$user_type);
			$company_maintanence_falg 	= CompanyUserRights::CompnyMaintanenceFlag();
			$profile_photo				= (isset($user->profile_photo) && !empty($user->profile_photo) ? MediaMaster::getMediaFromStorageById($user->profile_photo) : []);
			$default_branch_id			= 0;
			$assign_branch_id 			= 0;
			$default_branch_name		= '';
			$assign_branch_name 		= '';
			$CompanyBranchData 			= CompanyUserBranchMap::select('company_user_branch_map.*','CB.ho_name as branch_name')
											->leftjoin('company_branches as CB','CB.id','company_user_branch_map.branch_id')
											->where('company_user_id',$user_id)
											->get();
			if(!empty($CompanyBranchData)) {
				$assign_branch_id 			= '';
				$assign_branch_name 		= '';
				foreach($CompanyBranchData as $key=>$value) {
					$is_default 			= (isset($value->is_default) && (!empty($value->is_default)) ? $value->is_default : 0);
					$branch_id 				= (isset($value->branch_id) && (!empty($value->branch_id)) ? $value->branch_id : 0);
					$branch_name 			= (isset($value->branch_name) && (!empty($value->branch_name)) ? $value->branch_name : "");
					if($is_default == 1){
						$default_branch_id 	= $branch_id;
						$default_branch_name= $branch_name;
					}
					if($is_default == 0) {
						$assign_branch_id 	.= $branch_id.',';
						$assign_branch_name	.= $branch_name.',';
					}
				}
			}
			$POLabourRight 				= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOLabourRight,true,0,$user_type) == PERMISSION_ACCESS_CODE)?true:false;
			$request->merge(['user_type' => $user_type, "user_id" => $user_id]);
			$company_id 				= $user->company_id;
			$pettycash_enable 			= $user->pettycash_enable;
			$notification_count 		= PushNotification::notificationReadUnreadCount($request);
			$user["default_branch_id"]	= $default_branch_id;
			$user["default_branch_name"]= $default_branch_name;
			$user["assign_branch_id"]	= $assign_branch_id;
			$user["assign_branch_name"]	= $assign_branch_name;
			$user_rights_falg['PettycashCreate'] = ($pettycash_enable==1)?true:false;
			$user['UserRights']			= $user_rights_falg;
			$user['company_maintanence']= $company_maintanence_falg;
			$user['profile_photo']		= $profile_photo;
			$user['state_code']			= $com_state_code;
			$user["CGST"] 				= CGST;
			$user["SGST"] 				= SGST;
			$user["IGST"] 				= IGST;
			$user["VAT"] 				= VAT;
			$user["version"] 			= $version;
			$user["notification_count"] = $notification_count;
			$user["show_discount"] 		= DISCOUNT_FLAG;
			$user['poLabourRight'] 		= $POLabourRight;
			$action_by_po_count 	 	= VendorPO::po_action_by_me_count($user_type,$user_id,$company_id,0);
			$action_by_invoice_count    = VendorPOInvoiceMaster::invoice_action_by_me_count($user_type,$user_id,$company_id,0);
			$msme_invoice_count    		= VendorPOInvoiceMaster::invoice_action_by_me_count($user_type,$user_id,$company_id,0,1);
			$user['action_by_me'] 		= [['count' => $msme_invoice_count,'module' => 'msme_invoice'],['count' => $action_by_invoice_count,'module' => 'invoice'],['count' => $action_by_po_count,'module' => 'po']];
			return sendResponse($user, 'User Profile');
		}
	}

	/**
	 * Log the user out (Invalidate the token).
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function logout()
	{
		if (USER_SINGLE_LOGIN == true) {
			$user_id 	= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			BamsLoginDetails::where('login_user_id',$user_id)->delete();
		}
		auth(COMPANY_GUARD_API)->logout();
		return sendResponse([], trans('message.LOGOUT_SUCCESSFULLY'));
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
	protected function respondWithToken($token,$request = '')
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
		$user_rights_falg['PettycashCreate'] = ($user->pettycash_enable==1)?true:false;
		$company_maintanence_falg 	= CompanyUserRights::CompnyMaintanenceFlag();
		$company_maintanence_falg['PettycashList'] 	 = $user_rights_falg['PettycashList'];
		$company_maintanence_falg['PettycashCreate'] = $user_rights_falg['PettycashCreate'];
		$com_state_code				= StateMaster::where('state_id',$user->state_id)->value('gst_state_code_id');
		$user['state_code'] 		= $com_state_code;
		$profile_photo				= (isset($user->profile_photo) && !empty($user->profile_photo) ? MediaMaster::getMediaById($user->profile_photo) : []);
		$user['UserRights']			= $user_rights_falg;
		$user['company_maintanence']= $company_maintanence_falg;
		$default_branch_id			= 0;
		$assign_branch_id 			= 0;
		$default_branch_name 		= '';
		$assign_branch_name 		= '';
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
		$request->merge(['user_type' => $user_type, "user_id" => $user_id]);
		$notification_count 		= PushNotification::notificationReadUnreadCount($request);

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
		$user["notification_count"] = $notification_count;
		$user["show_discount"] 		= DISCOUNT_FLAG;
		$user["poLabourRight"] 		=  (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOLabourRight,true,0,$user_type) == PERMISSION_ACCESS_CODE) ? true : false;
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
				return sendResponse($data,trans('message.CHANGE_PASSWORD_SUCCESSFULLY'));
			} else {
				return sendError(trans('message.OLD_PASSWORD_WRONG'),[],ERROR_STATUS);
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
				return sendResponse($data,trans('message.CHANGE_PROFILE_SUCCESSFULLY'));
			} else {
				return sendError(trans('message.PROFILE_NOT_CHANGE'),[],ERROR_STATUS);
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
				return sendResponse($data,trans('message.PASSWORD_SEND_SUCCESSFULLY'));
			} else {
				return sendError(trans('message.PASSWORD_NOT_SEND'),[],ERROR_STATUS);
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
			return sendResponse($data,trans('message.VERSION_FETCH'));
		} catch(\Exception $e){
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Auto login
	Date 	: 16 May 2022
	Author 	: Hasmukhi
	*/
	public function AutoLogin(CompanyUserAutoLoginRequest $request){
		try {
			$employee_code 	= (isset($request->employee_code) && !empty($request->employee_code)) ? $request->employee_code : "";
			if(!empty($employee_code)) {
				$user 			= CompanyUser::where('orange_hrms_code',$employee_code)->where('is_active',1)->first();
				if($user)
				{
					$token 		= Auth::guard(COMPANY_GUARD_API)->login($user);
					$user->last_login_at = \Carbon\Carbon::now();
					$user->save();
					$this->logmanager($request->merge(['access_token'=>$token,'type'=>'Company']));
					$user_data 	= $this->respondWithToken($token,$request);
					return sendResponse($user_data, trans('message.LOGIN_SUCCESSFULLY'));
					//return redirect('/admin/dashboard');
				} else {
					return sendError(trans('message.COMPANY_USER_DATA_NOT_FOUND'),[],USER_NOT_FOUND_ERROR);
				}
			} else {
				return sendError(trans('message.EMPLOYEE_CODE_NOT_GETIT'),[],VALIDATION_ERROR);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

}

