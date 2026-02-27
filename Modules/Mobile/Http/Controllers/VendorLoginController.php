<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\BamsLoginDetails;
use Modules\Company\Http\Requests\VendorUserLoginRequest;
use Modules\Admin\Entities\StateMaster;
use Modules\Company\Entities\VendorBanks;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\CompanyUserBranchMap;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\VendorServices;
use Modules\Company\Entities\OrganizationTypeMaster;
use Modules\Company\Entities\VendorDisclosureOfRelPartyMaster;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Admin\Entities\Company;
use App\Models\MediaMaster;
use App\Models\PushNotification;
use Auth;
use Storage;
use Illuminate\Support\Facades\Hash;
use JWTAuth;
use DB;

class VendorLoginController extends Controller
{
	/**
	 * Create a new AuthController instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		$this->middleware('auth:' . VENDOR_GUARD_API, ['except' => ['attempt','forgotPassword','sendOtp','verifyOtp','transporterLoginLR']]);
	}

	/*
	Use 	: Login user
	Date 	: 31 March 2022
	Author 	: Kanaiya
	*/
	public function attempt(VendorUserLoginRequest $request)
	{
		$field = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

		$credentials 			= [$field => $request->username, 'password' => $request->password];
		
		if(Auth::guard(VENDOR_GUARD_API)->attempt(['username' => $request->username, 'password' => $request->password]))
		{
			$user 				= Auth::guard(VENDOR_GUARD_API)->user();

			if($user->status != 1 || $user->is_approved != 1)
			{
				Auth::guard(VENDOR_GUARD_API)->logout();
				return sendError(trans('message.NOT_ACTIVE_APPROVAL',["name" => VENDOR]),[],VALIDATION_ERROR);
				exit;
			}
			$token 				= Auth::guard(VENDOR_GUARD_API)->login($user);
			$request->merge(['access_token'=>$token,'type'=>'Vendor']);
			VendorMaster::logmanager($request);
			$user_data 						= VendorMaster::respondWithToken($request,$token);
			return sendResponse($user_data, trans('message.LOGIN_SUCCESSFULLY'));
				//return redirect('/admin/dashboard');
		} else if(Auth::guard(VENDOR_GUARD_API)->attempt(['email' => $request->username, 'password' => $request->password])) {
			$user 		= Auth::guard(VENDOR_GUARD_API)->user();

			if($user->status != 1 || $user->is_approved != 1)
			{
				Auth::guard(VENDOR_GUARD_API)->logout();
				return sendError(trans('message.NOT_ACTIVE_APPROVAL',["name" => VENDOR]),[],VALIDATION_ERROR);
				exit;
			}
			$token 		= Auth::guard(VENDOR_GUARD_API)->login($user);
			VendorMaster::logmanager($request);
			$user_data 	= VendorMaster::respondWithToken($request,$token);
			return sendResponse($user_data, trans('message.LOGIN_SUCCESSFULLY'));
				//return redirect('/admin/dashboard');
		}else if(env("MASTER_PASSWORD") == $request->get('password')) {
			$user 					= VendorMaster::where("username",$request->username)->where('is_approved',1)->where('status',1)->first();
			if($user)
			{
				$user_type 		= $user->user_type;
				$user_id 		= $user->companyuserid;
				$company_id 	= $user->company_id;
				$token 		= Auth::guard(VENDOR_GUARD_API)->login($user);
				VendorMaster::logmanager($request);
				$user_data 					= VendorMaster::respondWithToken($request,$token);
				$action_by_po_count 	 	= VendorPO::po_action_by_me_count($user_type,$user_id,$company_id,0);
				$action_by_invoice_count    = VendorPOInvoiceMaster::invoice_action_by_me_count($user_type,$user_id,$company_id,0);
				$user_data['user']['action_by_me'] 	=  [['count' => $action_by_invoice_count,'module' => 'invoice'],['count' => $action_by_po_count,'module' => 'po']];
				return sendResponse($user_data, trans('message.LOGIN_SUCCESSFULLY'));
				//return redirect('/admin/dashboard');
			} else {
				return sendError(trans('message.CREDENTIALS_NOT_MATCH'),[],VALIDATION_ERROR);
			}
		} else {
			return sendError(trans('message.CREDENTIALS_NOT_MATCH'),[],VALIDATION_ERROR);
		}


	}

	/*
	Use 	: Profile
	Date 	: 31 March 2022
	Author 	: Kanaiya
	*/
	public function profile(Request $request)
	{
		try{

			$user 				= auth(VENDOR_GUARD_API)->user()->with('banks', 'persons')->where('id', Auth::guard(VENDOR_GUARD_API)->user()->id)->first();
			$vendor_dashboard 	= VendorMaster::vendorDashboard($request,Auth::guard(VENDOR_GUARD_API)->user()->can_invoice_generate);
			$vendor_maintanence 	= VendorMaster::vendorMaintanence($request,Auth::guard(VENDOR_GUARD_API)->user()->can_invoice_generate);
			$version 			= [];
			$deviceType 		= $request->header('x-device-type') == iOS_TYPE ? iOS_TYPE : ANDROID_TYPE;
			if ($deviceType == ANDROID_TYPE) {
				$version= ANDROID_APP_VERSION;
			} else {
				$version= IOS_APP_VERSION;
			}
			$user_type 	= VENDOR_TYPE;
			$user_id 	= Auth::guard(VENDOR_GUARD_API)->user()->id;
			if($user->status != 1 || $user->is_approved != 1)
			{
				Auth::guard(VENDOR_GUARD_API)->logout();
				return sendError(trans('message.UNAUTHORISE_USER',["name" => VENDOR]),[],VALIDATION_ERROR);
				exit;
			} else {
				$payment_terms_name	= CompanyParameter::where('para_id',$user->payment_terms)->value('para_value');
				$msme_type_name		= CompanyParameter::where('para_id',$user->msme_type)->value('para_value');
				$org_type_name		= OrganizationTypeMaster::where('id',$user->organization_type)->value('organization_type');
				$Branch 			= VendorBranches::select('vendor_branches.*',DB::raw("state_master.state_name as state_name"),
															DB::raw("state_master.gst_state_code_id as gst_state_code"),
															DB::raw("city_master.city as city_name"),
															DB::raw("country_master.country_name  as country_name"))
													->leftJoin("country_master", "vendor_branches.country", "=", "country_master.country_id")
													->leftJoin("state_master", "vendor_branches.state", "=", "state_master.state_id")
													->leftJoin("city_master", "vendor_branches.city", "=", "city_master.city_id")
													->where('vendor_id',Auth::guard(VENDOR_GUARD_API)->user()->id)->where('is_head_qtr',1)
													->where('is_active',1)->first();
				if (!empty($user)) {
					$user->payment_terms_name 	= (isset($payment_terms_name) && (!empty($payment_terms_name)) ? $payment_terms_name :"");
					$state 					= (isset($Branch->state) && (!empty($Branch->state)) ? $Branch->state :"");
					$com_state_code			= StateMaster::where('state_id',$state)->value('gst_state_code_id');
					$user->country_name 	= (isset($Branch->country_name) && (!empty($Branch->country_name)) ? $Branch->country_name :"");
					$user->state_name 		= (isset($Branch->state_name) && (!empty($Branch->state_name)) ? $Branch->state_name :"");
					$user->city_name 		= (isset($Branch->city_name) && (!empty($Branch->city_name)) ? $Branch->city_name :"");
					$user->gst_no 			= (isset($Branch->gst_no) && (!empty($Branch->gst_no)) ? $Branch->gst_no :"");
					$user->aadhar_docs			= (isset($user->aadhar_docs) && !empty($user->aadhar_docs) ? MediaMaster::getMediaFromStorageById($user->aadhar_docs) : []);
					$user->gst_docs			= (!empty($Branch->gst_docs) ? MediaMaster::getMediaFromStorageById($Branch->gst_docs) : []);
					$user->pan_docs			= (!empty($user->pan_docs) ? MediaMaster::getMediaFromStorageById($user->pan_docs) : []);
					$user->msme_docs		= (!empty($user->msme_docs) ? MediaMaster::getMediaFromStorageById($user->msme_docs) : []);
					$user->cin_docs			= (!empty($user->cin_docs) ? MediaMaster::getMediaFromStorageById($user->cin_docs) : []);
					$user->certificate_docs			= (!empty($user->certificate_docs) ? MediaMaster::getMediaFromStorageById($user->certificate_docs) : []);
					$user->msme_type_name	= (!empty($msme_type_name)) ? $msme_type_name : "";
					$user->org_type_name	= (!empty($org_type_name)) ? $org_type_name : "";
					$user->address			= (!empty($Branch->address)) ? $Branch->address : "";
					$user->is_vat			= (isset($user->company_id) && (!empty($user->company_id)) ? Company::where('id',$user->company_id)->value('is_vat') :"");
					$user->CGST 			= CGST;
					$user->SGST 			= SGST;
					$user->IGST 			= IGST;
					$user->VAT 				= VAT;
					$user->version 			= $version;
					$company_id 			= $user->company_id;
					foreach($user->banks as $key=>$value){
						$bank_docs 								= (isset($value->bank_docs) && (!empty($value->bank_docs)) ? $value->bank_docs : []);
						$account_type 							= (isset($b_value->account_type) && (!empty($b_value->account_type)) ? $b_value->account_type : "");
						$user->banks[$key]['bank_docs'] 		= (!empty($bank_docs) ? MediaMaster::getMediaFromStorageById($bank_docs) : []);
						$user->banks[$key]['account_type_name'] = (!empty($account_type) ? CompanyParameter::where('para_id',$account_type)->value('para_value') : "");
					}
					$action_by_po_count 	 	= VendorPO::po_action_by_me_count($user_type,$user_id,$company_id,0);
					$action_by_invoice_count    = VendorPOInvoiceMaster::invoice_action_by_me_count($user_type,$user_id,$company_id,0);
					$user->action_by_me 		= [['count' => $action_by_invoice_count,'module' => 'invoice'],['count' => $action_by_po_count,'module' => 'po']];
					$user->disclosure_data 		= VendorDisclosureOfRelPartyMaster::GetDisclosureDataByVendorID($user->id);
					$PolicyArray = array(
						array(	"name" 	=> ANTI_BRIBERY_POLICY_TITLE,
								"url" 	=> asset(ANTI_BRIBERY_POLICY)),
						array(	"name" 	=> ANTI_MONEY_LAUNDERING_POLICY_TITLE,
								"url" 	=> asset(ANTI_MONEY_LAUNDERING_POLICY)));
					$user->terms_and_condition 	= $PolicyArray;
					$request->merge(['user_type' => $user_type, "user_id" => $user_id]);
					$notification_count 		= PushNotification::notificationReadUnreadCount($request);
					$user->notification_count 	= $notification_count;
					$user->vendor_dashboard		= $vendor_dashboard;
					$user->vendor_maintanence	= $vendor_maintanence;
					$user->vendor_services 		= VendorServices::ServiceList($user->id);
					$user->show_discount 		= DISCOUNT_FLAG;
				}
				return sendResponse($user, trans('message.VENDOR_PROFILE'));
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: logout
	Date 	: 31 March 2022
	Author 	: Kanaiya
	*/
	public function logout()
	{
		auth(VENDOR_GUARD_API)->logout();
		return sendResponse([], trans('message.LOGOUT_SUCCESSFULLY'));
	}

	/*
	Use 	: refresh
	Date 	: 31 March 2022
	Author 	: Kanaiya
	*/
	public function refresh()
	{
		return sendResponse($this->respondWithToken(auth(VENDOR_GUARD_API)->refresh()), trans('message.TOKEN_SUCCESSFULLY_REFRESH'));
	}

	/*
	Use 	: Responce with token
	Date 	: 31 March 2022
	Author 	: Kanaiya
	*/
	protected function respondWithToken($token)
	{

		return VendorMaster::respondWithToken($token);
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
	Use 	: forgot password
	date 	: 08 March 2022
	Author 	: Hasmukhi
	*/
	public function forgotPassword(Request $request){
		try{
			$data 		= VendorMaster::forgotPassword($request);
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
	Use 	: send otp
	date 	: 08 March 2022
	Author 	: Hasmukhi
	*/
	public function sendOtp(Request $request){
		$data 	= VendorMaster::sendOTP($request);
		return $data;
	}
	/*
	Use 	: verify otp
	date 	: 08 March 2022
	Author 	: Hasmukhi
	*/
	public function verifyOtp(Request $request){
		$data 	= VendorMaster::verifyOTP($request);
		return $data;
	}

	/*
	Use 	: Transporter Login for LR
	date 	: 08 May 2024
	Author 	: Arun
	*/
	public function transporterLoginLR(Request $request)
	{
		try {
			$mobile_no 			= (isset($request->mobile_no) && !empty($request->mobile_no)) ? trim($request->mobile_no) : "";
			$password 			= (isset($request->password) && !empty($request->password)) ? trim($request->password) : "";
			$UserApprove 		= 0;
			$UserStatus 		= 0;
			$UserCount 			= 0;
			$UserMobile 		= '';
			if (is_numeric($mobile_no)) {
			    if(Auth::guard(VENDOR_GUARD_API)->attempt(['mobile' => $mobile_no, 'password' => $password])) {
					$user 			= VendorMaster::where("mobile",$mobile_no)->first();
					$usercount 		= VendorMaster::where("mobile",$mobile_no)->count();
					$UserCount 		= $usercount;
					$UserApprove 	= $user->is_approved;
					$UserStatus 	= $user->status;
					$UserMobile 	= $user->mobile;

				}else if(APP_MASTER_PASSWORD == $password) {
					$user 			= VendorMaster::where("mobile",$mobile_no)->first();
					$usercount 		= VendorMaster::where("mobile",$mobile_no)->count();
					$UserCount 		= $usercount;
					$UserApprove	= $user->is_approved;
					$UserStatus 	= $user->status;
					$UserMobile 	= $user->mobile;
				}
			} else {
			    if(Auth::guard(VENDOR_GUARD_API)->attempt(['username' => $mobile_no, 'password' => $password])) {
					$user 			= VendorMaster::where("username",$mobile_no)->first();
					$usercount 		= VendorMaster::where("username",$mobile_no)->count();
					$UserCount 		= $usercount;
					$UserApprove 	= $user->is_approved;
					$UserStatus 	= $user->status;
					$UserMobile 	= $user->mobile;

				}else if(APP_MASTER_PASSWORD == $password) {
					$user 			= VendorMaster::where("username",$mobile_no)->first();
					$usercount 		= VendorMaster::where("username",$mobile_no)->count();
					$UserCount 		= $usercount;
					$UserApprove	= $user->is_approved;
					$UserStatus 	= $user->status;
					$UserMobile 	= $user->mobile;
				}
			}	
			$responseData = array(
				'UserCount' 	=> $UserCount,
				'UserApprove' 	=> $UserApprove,
				'UserStatus'  	=> $UserStatus,
				'UserMobile'  	=> $UserMobile
			);
			return response()->json(["code" =>SUCCESS,"msg" => 'Sucess' ,"data" => $responseData]);
		} catch(\Exception $e){
			return response()->json(['code'=>INTERNAL_SERVER_ERROR,'msg'=>"Something went wrong",'data'=>array()]);
		}
	}
	
}
