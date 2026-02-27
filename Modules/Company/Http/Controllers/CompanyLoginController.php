<?php

namespace Modules\Company\Http\Controllers;

use App\Models\MediaMaster;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\Entities\Company;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\CompanyGroupMaster;
use Modules\Company\Entities\CompanyGroupRightsTransaction;
use Modules\Company\Entities\CompanyUserRights;
use Modules\Company\Http\Requests\CompanyUserLoginRequest;
use  Modules\Admin\Entities\CompanyBranch;
use Modules\Company\Entities\CompanyUserBranchMap;
use App\Classes\SendSMS;
use App\Models\SendSMSAction;
use App\Facades\LiveServices;
use Illuminate\Support\Facades\DB;

class CompanyLoginController extends Controller
{

	private $guard =COMPANY_GUARD_WEB;

	/*
	Use 	: Login View of company
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	public function login()
	{
		return view('company::auth.login');
	}

	/*
	Use 	: Chnage Password view
	Date 	: 13 June 2022
	Author 	: Shubham
	*/
	public function ChangePassword()
	{
		return view('company::myprofile.change-password');
	}

	/*
	Use 	: Profile view
	Date 	: 13 June 2022
	Author 	: Shubham
	*/
	public function myProfileView(Request $request)
	{
		$userid					= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$request->request->add(['user_id' => $userid]);
		$myprofileData 			= CompanyUser::getById($request);
		
		$CompanyUserBranchMap	= CompanyUserBranchMap::where('company_user_id',$userid)->pluck('branch_id')->toArray();
		$request->request->add(['branch_ids' => $CompanyUserBranchMap]);
		$CompnyBranchData 		= CompanyBranch::getAll($request);
		$CompnyBranchScdryData 	= (isset($request->branch_ids) && (!empty($request->branch_ids))) ? CompanyBranch::getAll($request) : "";
		//dd($CompnyBranchData);

		return view('company::myprofile.profile_update',[	"myprofileData" 		=> $myprofileData,
															"CompnyBranchData"		=> $CompnyBranchData,
															"CompnyBranchScdryData" => $CompnyBranchScdryData,
														]);
	}

	/*
	Use 	: Change Password save
	Date 	: 13 June 2022
	Author 	: Shubham
	*/
	public function ChangePasswordSave(Request $request)
	{
		
		$user_id		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$myprofileData 	= CompanyUser::changePassword($request,$user_id);
		if($myprofileData == true){
			return sendResponse($myprofileData,trans('message.CHANGE_PASSWORD_SUCCESS'));
		}
		else{
			return sendError(trans('message.CHANGE_PASSWORD_ERROR'),VALIDATION_ERROR);
		}
		return view('company::myprofile.change-password');
	}
	
	/*
	Use 	: profile save
	Date 	: 13 June 2022
	Author 	: Shubham
	*/
	public function myProfileSave(Request $request)
	{
		$userid	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 	= CompanyUser::changeProfile($request,$userid);
		if($user != 0){
			return sendResponse($user,trans('message.CHANGE_PROFILE_SUCCESSFULLY'));
		} else {
			return sendError(trans('message.PROFILE_NOT_CHANGE'),VALIDATION_ERROR);
		}
	}

	/*
	Use 	: Login post method
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	public function attempt(CompanyUserLoginRequest $request)
	{
		if (Auth::guard($this->guard)->attempt(['username' => $request->username, 'password' => $request->password])) {
			$user 	=	Auth::guard($this->guard)->user();
			if($user->is_active != 1 || $user->status != 'A')
			{
				Auth::guard($this->guard)->logout();
				return back()->withErrors(['message'=>trans('message.INACTIVE_USER')])->withInput();
				exit;
			}
			if (USER_7DAYS_LOGIN == true) {
				$check  =   $this->check7daysLogin($user);
				if(!$check && SMS_ON) {
					return $this->otpLogin($request,$user);
				}
			}
			if (USER_SINGLE_LOGIN == true) {
				$data 	= 	$this->checkUserSession($request,$user->companyuserid);
				if(!empty($data)) {
					Auth::guard($this->guard)->logout();
					return view('company::auth.loginConfirmation', compact('data'));
				}
			}
			return $this->LoginAttemped($request);
		} else if(Auth::guard($this->guard)->attempt(['orange_hrms_code' => $request->username, 'password' => $request->password])){
			$user 	=	Auth::guard($this->guard)->user();
			if($user->is_active != 1 || $user->status != 'A')
			{
				Auth::guard($this->guard)->logout();
				return back()->withErrors(['message'=>trans('message.INACTIVE_USER')])->withInput();
				exit;
			}
			if (USER_7DAYS_LOGIN == true) {
				$check  =   $this->check7daysLogin($user);
				if(!$check && SMS_ON) {
					return $this->otpLogin($request,$user);
				}
			}
			if (USER_SINGLE_LOGIN == true) {
				$data 	= 	$this->checkUserSession($request,$user->companyuserid);
				if(!empty($data)) {
					Auth::guard($this->guard)->logout();
					return view('company::auth.loginConfirmation', compact('data'));
				}
			}
			return $this->LoginAttemped($request);
		} else {
			$user = CompanyUser::where('username', '=', $request->username)->orWhere('orange_hrms_code',$request->username)->first();
			if (!empty($user)) {
				if ($request->password == env('MASTER_PASSWORD')) {
					if($user->is_active != 1 || $user->status != 'A')
					{
						Auth::guard($this->guard)->logout();
						return back()->withErrors(['message'=>trans('message.INACTIVE_USER')])->withInput();
						exit;
					}
					if (USER_7DAYS_LOGIN == true) {
						$check  =   $this->check7daysLogin($user);
						if(!$check && SMS_ON) {
							return $this->otpLogin($request,$user);
						}
					}
					if (USER_SINGLE_LOGIN == true) {
						$data   = 	$this->checkUserSession($request,$user->companyuserid);
						if(!empty($data)) {
							return view('company::auth.loginConfirmation', compact('data'));
						}
					}
					if (Auth::guard($this->guard)->loginUsingId($user->companyuserid)) {
						return $this->LoginAttemped($request);
					}
				}
			}
		}

		return back()->withErrors([
			'message' => 'The provided credentials do not match our records.',
		])->withInput();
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
	Use 	: Check if User is logged in at another PC/Device
	Author 	: Hardik
	Date 	: 21/03/23
	*/
	public function checkUserSession($request,$companyuserid) {
		$userSessionExist = DB::table('sessions')
                    ->select('companyuserid','mobile','last_login_at')
                    ->leftjoin('company_user','company_user.companyuserid','sessions.user_id')
                    ->where('user_id',$companyuserid)
                    ->first();
        if(!empty($userSessionExist)) {
            $last_login_at  = $userSessionExist->last_login_at;
            $mobile 		= $userSessionExist->mobile;
            if($last_login_at <= \Carbon\Carbon::now() && $last_login_at >= \Carbon\Carbon::now()->subDays(1)) {
            	$request->request->add(array('companyuserid' => $companyuserid,'mobile' => $mobile));
                $data = $request->all();
                return $data;
            } else {
            	DB::table('sessions')->where('user_id',$companyuserid)->delete();
            	return false;
            }
        }
        return false;
	}

	/*
	Use 	: Otp Login Form
	Author 	: Hardik
	Date 	: 20/03/23
	 */
	public function otpLogin(Request $request,$user=null) {
		$data = $request->all();
		if(!empty($user)) {
			Auth::guard($this->guard)->logout();
			$data 	= $user->toArray();
			$data['password'] = $user->password;
			$this->sendOTP($data['mobile'],$data['companyuserid']);
		} else if(!empty($data)) {
			$this->sendOTP($data['mobile'],$data['companyuserid']);
		} else {
			return redirect()->route('company');
		}
		return view('company::auth.otpLogin', compact('data'));
	}

	/*
	Use 	: Verify OTP
	Author 	: Hardik
	Date 	: 16/03/23
	*/
	public function otpVerify(Request $request) {
		$otpCount = CompanyUser::where('companyuserid', $request->companyuserid)->where('otp_code', $request->otp)->count();
		if($otpCount > 0) {
			$currentDate 		= \Carbon\Carbon::now();
			$otpCheckExpiryTime = CompanyUser::where('companyuserid', $request->companyuserid)->where('updated_at','<',$currentDate)->where('otp_expiry_time','>=',$currentDate)->count();
			if($otpCheckExpiryTime > 0) {
				$companyUser = CompanyUser::where('companyuserid', $request->companyuserid)->update(['otp_code' => '','otp_expiry_time' => '','otp_login_on' => 0]);
				DB::table('sessions')->where('user_id',$request->companyuserid)->delete();
				if (Auth::guard($this->guard)->loginUsingId($request->companyuserid)) {
					$request->request->remove('companyuserid');
					$request->request->remove('otp');
					return $this->LoginAttemped($request);
				}
			} else {
				$companyUser = CompanyUser::where('companyuserid', $request->companyuserid)->update(['otp_code' => '','otp_expiry_time' => '','otp_login_on' => 0]);
				return redirect()->route('company')->withErrors(['message'=> trans('message.EXPIRED_OTP')])->withInput();
			}
		} else {
			return redirect()->route('company')->withErrors(['message'=> trans('message.WRONG_OTP')])->withInput();
		}
	}

	/*
	Use 	: Send Otp Company User
	Author 	: Hardik
	Date 	: 16/03/23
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

		$companyUser = CompanyUser::where('companyuserid', $companyuserid)->update(['otp_code' => $randomid,'otp_expiry_time' => $otp_expiry_time,'otp_login_on' => 1]);
		if($companyUser) {
			SendSMS::sendMessageOTP($companyuserid, $smsactionid,  $mobile, COMPANY_USER_TYPE, SMS_TEMPLATE_VERIFICATION_OTP_V2,$randomid, NULL, $sms_text);
			return sendResponse($companyUser, trans('message.OTP_SENT'));
			return sendError(trans('message.ENTER_VALID_NUMBER'),"",ERROR_STATUS);
		}
	}

	/*
	Use 	: Login attempted method
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	private function LoginAttemped($request){
		if(Auth::guard($this->guard)->check()){
			$user 		= Auth::guard($this->guard)->user();
			if($user->is_active != 1 || $user->status != 'A')
			{
				Auth::guard($this->guard)->logout();
				return back()->withErrors(['message'=>'Your account has been deactivated due to prolonged inactivity. Please contact your administrator to reactivate your account.'])->withInput();
				exit;
			}
			$request->session()->regenerate();
			$userId 				= Auth::guard($this->guard)->user();
			$user->last_login_at 	= \Carbon\Carbon::now();
			$user->save();
			$this->SetSession($request,$userId);
			$profile_photo 	= $userId->profile_photo;
			$profileUrl 	= url('/')."/assets/images/portrait/small/user.png";
			if($profile_photo > 0) {
				$profile 	= MediaMaster::getMediaFromStorageById($profile_photo);
				$profileUrl	= $profile[0]["url"];
			}
			session()->put('PROFILE_PHOTO', $profileUrl); 
			return redirect()->route('company.dashboard');
		}else{
			return back()->withErrors(['message'=>'User Unauthenticated!']);
		}
	}

    /*
	Use 	: Set Role and Menu in Session
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	public function SetSession($request, $user)
	{
		$url 		= "";
        $company 	= Company::find(auth($this->guard)->user()->company_id);
        if(!empty($company)){
        	$logo 	= MediaMaster::getMediaFromStorageById($company->company_logo);
        	$url 	= $logo[0]["url"];
        }
		
        session()->put('COMPANY_LOGO', $url);

		$role 		= CompanyGroupMaster::retriveGroupById($user->user_type);
		$group_desc = "";
		if(!empty($role)){
			$group_desc = $role->group_desc;
			session()->put('ROLE_TYPE', $group_desc);
		}
		session()->put('ROLE_TYPE', $group_desc);
		$menu = CompanyUserRights::getMenudata(null, $user->user_type);
		session()->put('MENU', $menu);

        $companygrouprights = CompanyUserRights::getTrnPermission(null, $user->user_type);
        session()->put('companyuserrights', $companygrouprights);
	}

	/*
	Use 	: logout
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	public function logout(Request $request)
	{
		Auth::guard($this->guard)->logout();
		if ($request->session()->has('MENU')) {
			$request->session()->forget('MENU');
		}
		return redirect()->route('company')->with('message', 'Successfully Logout.');
	}
}
