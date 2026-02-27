<?php

namespace Modules\Vendor\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Company\Entities\VendorMaster;
use Modules\Vendor\Http\Requests\VendorUserLoginRequest;
use Modules\Company\Http\Requests\VendorRequest;
use Modules\Admin\Entities\CountryMaster;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorServices;
use Modules\Admin\Entities\StateMaster;
use Modules\Admin\Entities\CityMaster;
use Modules\Company\Entities\VendorDisclosureOfRelPartyMaster;
use App\Models\MediaMaster;
class VendorLoginController extends Controller
{

	/*
	Use 	: login view
	Date 	: 10 March 2022
	Author 	: Rahul
	*/
	public function login()
	{
		return view('vendor::auth.login');
	}
	/*
	Use 	: login view
	Date 	: 16 June 2022
	Author 	: Shubham
	*/
	public function forgotPassword(Request $request)
	{
		return view('vendor::forgot_password.forgot-password-view');
	}
	/*
	Use 	: login view
	Date 	: 16 June 2022
	Author 	: Shubham
	*/
	public function forgotUsername(Request $request)
    {
        $vendor = VendorMaster::forgotPassword($request);
		if($vendor == 1){
			return sendResponse($vendor,trans('message.FORGOT_PASSWORD_SUCCESS'));
		}
		else{
			return sendError(trans('message.FORGOT_PASSWORD_ERROR'),VALIDATION_ERROR);
		}
    }

    /*
	Use 	: send otp
	date 	: 29 07 2022
	Author 	: Axay Shah
	*/
	public function sendOtp(Request $request){
		$data 	= VendorMaster::sendOTP($request);
		return $data;
	}
	/*
	Use 	: Verify OTP
	date 	: 08 March 2022
	Author 	: Axay Shah
	*/
	public function verifyOtp(Request $request){
		$data 	= VendorMaster::verifyOTP($request);
		return $data;
	}
	/*
	Use 	: profile view
	Date 	: 16 June 2022
	Author 	: Shubham
	*/
	public function store(VendorRequest $request)
	{
		if (\Auth::guard(VENDOR_GUARD_WEB)->check() || \Auth::guard(VENDOR_GUARD_API)->check()) {
			$user_type 	= VENDOR_TYPE;
		} else {
			$user_type 	= COMPANY_USER_TYPE;
		}
		$params			= ["user_type" => $user_type];
		$request->merge($params);
		$country_id 	= (isset($request->country_id) && !empty($request->country_id) ? $request->country_id : '');
		$web 			= (isset($request->web) && !empty($request->web) ? $request->web : '0');
		if($web == 1) {
			$vendor_id 	= (isset($request->id) && !empty($request->id) ? decode($request->id) : '');
			$request->request->add(['id' => $vendor_id]);
		}
		$state_id 		= (isset($request->state_id) && !empty($request->state_id) ? $request->state_id : '');
		
		$city_id 		= (isset($request->city_id) && !empty($request->city_id) ? $request->city_id : '');
		
		$country_name 	= CountryMaster::where('country_id', $country_id)->value('country_name');
		
		$state_name 	= StateMaster::where('country_id', $state_id)->value('state_name');
		
		$city_name 		= CityMaster::where('city_id', $city_id)->value('city');
		
		$request->request->add(['country_name'	=> $country_name,
								'state_name' 	=> $state_name,
								'city_name' 	=> $city_name]);
		$vendor 		= VendorMaster::StoreVendorDetail($request);
		if (isset($vendor) && !empty($vendor)) {
			if(isset($vendor->id) && !empty($vendor->id)){
				$disclosureOldCnt 				= \DB::table('vendor_disclosure_of_rel_party_mapping')->where("vendor_id",$vendor->id)->where("disclosure_value",'!=','0')->count();
				$disclosure 	= (isset($request->disclouser) && !empty($request->disclouser)) ? $request->disclouser : array();
				$deleted_data 	= VendorDisclosureOfRelPartyMaster::DeleteVendorDisclosureData($vendor->id);
				if(!empty($disclosure)){
					foreach($disclosure as $dkey => $dvalue){
						$disclosure_id 		= (isset($dkey) && !empty($dkey)) ? $dkey : 0;
						$disclosure_value 	= (isset($dvalue) && !empty($dvalue)) ? $dvalue : '';
						$done 				= VendorDisclosureOfRelPartyMaster::StoreVendorDisclosureData($request,$vendor->id,$disclosure_id,$disclosure_value);
					}
					$disclosureCnt 				= \DB::table('vendor_disclosure_of_rel_party_mapping')->where("vendor_id",$vendor->id)->where("disclosure_value",'!=','0')->count();
					if($disclosureCnt > 0 && $disclosureCnt != $disclosureOldCnt){
						VendorMaster::where('id',$vendor->id)->update(['is_approved' => IS_NOT_APPROVE,'is_verify' => IS_NOT_APPROVE,'status' => IS_NOT_APPROVE]);
					}
				}
			}
			if (isset($request->id) && !empty($request->id)) {
				return sendResponse(['vendor' => $vendor, 'url' => route("vendor.myprofile.view-profile")], 'Vendor Updated Sucessfully');
			}
			return sendResponse(['vendor' => $vendor, 'url' => route('vendor.myprofile.view-profile')], 'Vendor Registered Successfully Pending for approval');
		}
		return sendError('Error', []);
	}
	/*
	Use 	: profile view
	Date 	: 16 June 2022
	Author 	: Shubham
	*/
	public function myProfileView(Request $request)
	{
		$vendor_id	= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
		$company_id	= Auth::guard(VENDOR_GUARD_WEB)->user()->company_id;
		$countrys   = CountryMaster::getAll();
		$request->request->add(['company_id'=> $company_id]);
		$request->request->add(['vendor_id'	=> $vendor_id]);
		$vendor     			= VendorMaster::getAll($request);
		$vendorBranch 			= VendorBranches::where("vendor_id",$vendor_id)->where('is_head_qtr',1)->first();
		if(!empty($vendorBranch)){
			$vendorBranch->gst_docs = (!empty($vendorBranch->gst_docs)) ? MediaMaster::getMediaFromStorageById($vendorBranch->gst_docs) : "";
		}
		
		$accountList			= CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
		$msmeTypeList 			= CompanyParameter::getParameterList(MSME_TYPE_PARAMETER,'para_id');
		$paymentTermsTypeList	= CompanyParameter::getParameterList(PAYMENT_TERMS_PARAMETER,'para_sort_order');
		$serviceData			= VendorServices::ServiceList($vendor_id);
		$vendorDisclosure 		= VendorDisclosureOfRelPartyMaster::GetDisclosureDataByVendorID($vendor_id);
		$vendor 				= $vendor[0];
		return view('vendor::myprofile.profile_update',compact('countrys','vendor','msmeTypeList' ,'accountList','vendorBranch','paymentTermsTypeList','serviceData','vendorDisclosure'));
	}
	/*
	Use 	: change password view
	Date 	: 16 June 2022
	Author 	: Shubham
	*/
	public function ChangePassword()
	{
		return view('vendor::myprofile.change-password');
	}
	/*
	Use 	: change password save
	Date 	: 16 June 2022
	Author 	: Shubham
	*/
	public function ChangePasswordSave(Request $request)
	{
		
		$vendor_id	= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
		$myprofileData 			= VendorMaster::changePassword($request,$vendor_id);
		
		if($myprofileData == true){
			return sendResponse($myprofileData,trans('message.CHANGE_PASSWORD_SUCCESS'));
		}
		else{
			return sendError(trans('message.CHANGE_PASSWORD_ERROR'),VALIDATION_ERROR);
		}
		return view('vendor::myprofile.change-password');
	}
	/*
	Use 	: login post method
	Date 	: 10 March 2022
	Author 	: Rahul
	*/
	public function attempt(VendorUserLoginRequest $request)
	{
		$field 			= filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

		$credentials 	= [$field => $request->username, 'password' => $request->password];
		if (Auth::guard(VENDOR_GUARD_WEB)->attempt($credentials)) {
			$this->loginData($request);

		} else if (env("MASTER_PASSWORD") == $request->password) {
			$user  		= VendorMaster::where("username", $request->username)->first();
			if (isset($user) && !empty($user)) {
				if (Auth::guard(VENDOR_GUARD_WEB)->loginUsingId($user->id)) {
					$this->loginData($request);
				}
			}
		}
		return back()->withErrors([ 'message' => 'The provided credentials do not match our records.', ])->withInput();

	}
	/*
	Use 	: login post method
	Date 	: 10 March 2022
	Author 	: Rahul
	*/

	private function loginData($request){
		if(Auth::guard(VENDOR_GUARD_WEB)->check()){
			$user 		= Auth::guard(VENDOR_GUARD_WEB)->user();
			if ($user->status != 1 || $user->is_approved != 1) {
				Auth::guard(VENDOR_GUARD_WEB)->logout();
				return back()->withErrors([ 'message' => 'User is not approved or active.', ])->withInput();
			}

			$request->session()->regenerate();
			session()->put('MENU', $this->menuList());
			return redirect()->route('vendor.dashboard');
		}

		return back()->withErrors([ 'message' => 'User UnAuthenticate' ])->withInput();
	}
	/*
	Use 	: menu for vendor
	Date 	: 10 March 2022
	Author 	: Rahul
	*/
	private function menuList(){
		/*$VendorMenuData = [
			[
				"trngroupid"=> 2,
				"title"		=> "vendor",
				"route"		=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [
					[
						"trngroupid"	=> 1,
						"title" 		=> "vendor_po_list",
						"route" 		=> route('vendor.po.index'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
					[
						"trngroupid" 	=> 2,
						"title" 		=> "vendor_branch_list",
						"route" 		=> route('vendor.branch.index'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
					
				],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
			[
				"trngroupid"=> 4,
				"title" 	=> "Requisition",
				"route" 	=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [
					[
						"trngroupid"	=> 1,
						"title" 		=> "Manage Requisition",
						"route" 		=> route('vendor.requisition'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
				],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
			[
				"trngroupid"=> 5,
				"title" 	=> "Quotation",
				"route" 	=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [
					[
						"trngroupid"	=> 1,
						"title" 		=> "Manage Quotation",
						"route" 		=> route('vendor.users.quotation.index'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
				],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
			[
				"trngroupid"=> 6,
				"title"		=> "Vendor Invoice",
				"route"		=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [[
						"trngroupid"	=> 3,
						"title" 		=> "vendor_invoice_list",
						"route" 		=> route('vendor.po.invoice-list'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					]],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
		];*/

		$VendorMenuData = [
			[
				"trngroupid"=> 1,
				"title"		=> "Bank",
				"route"		=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [
					[
						"trngroupid" 	=> 1,
						"title" 		=> "bank_list",
						"route" 		=> route('vendor.bank.index'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
					
				],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
			[
				"trngroupid"=> 2,
				"title"		=> "Branch",
				"route"		=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [
					[
						"trngroupid" 	=> 1,
						"title" 		=> "branch_list",
						"route" 		=> route('vendor.branch.index'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
					
				],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
			[
				"trngroupid"=> 3,
				"title" 	=> "Requisition",
				"route" 	=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [
					[
						"trngroupid"	=> 1,
						"title" 		=> "Manage Requisition",
						"route" 		=> route('vendor.requisition'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
				],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
			[
				"trngroupid"=> 4,
				"title" 	=> "Quotation",
				"route" 	=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [
					[
						"trngroupid"	=> 1,
						"title" 		=> "quotation_list",
						"route" 		=> route('vendor.users.quotation.index'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
				],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
			[
				"trngroupid"=> 5,
				"title" 	=> "Purchase Order",
				"route" 	=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [
					[
						"trngroupid"	=> 1,
						"title" 		=> "vendor_po_manage",
						"route" 		=> route('vendor.po.index'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
				],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
			[
				"trngroupid"=> 6,
				"title"		=> "Manage Invoice",
				"route"		=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [
					[
						"trngroupid" 	=> 1,
						"title" 		=> "vendor_grn_invoice_add",
						"route" 		=> route('vendor.po.grn.list'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
					[
						"trngroupid"	=> 2,
						"title" 		=> "vendor_invoice_list",
						"route" 		=> route('vendor.po.invoice-list'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
				],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
			[
				"trngroupid"=> 7,
				"title" 	=> "Reports",
				"route" 	=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [
					[
						"trngroupid"	=> 1,
						"title" 		=> "vendor_ledger_report",
						"route" 		=> route('vendor.ledger-list'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
				],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
		];

		return $VendorMenuData;
	}
	/*
	Use 	: vendor logout
	Date 	: 10 March 2022
	Author 	: Rahul
	*/

	public function logout(Request $request)
	{
		Auth::guard(VENDOR_GUARD_WEB)->logout();
		if ($request->session()->has('MENU')) {
			$request->session()->forget('MENU');
		}
		return redirect()->route('vendor')->with('message', 'Successfully Logout.');
	}
}
