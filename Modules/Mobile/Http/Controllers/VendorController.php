<?php

namespace Modules\Mobile\Http\Controllers;

use App\Mail\SendVendorRegisterMail;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Modules\Company\Http\Requests\VendorDisclosureOfRelPartyRequest;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\CountryMaster;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Http\Requests\VendorRequest;
use Modules\Company\Http\Requests\VendorBasicDetailRequest;
use Modules\Company\Http\Requests\VendorGstDataRequest;
use Modules\Company\Http\Requests\VendorPANCINDataRequest;
use Modules\Company\Http\Requests\VendorBankDataRequest;
use Modules\Company\Http\Requests\VendorMSMEDataRequest;
use Modules\Company\Http\Requests\VendorContactDataRequest;
use Modules\Company\Http\Requests\CheckRefNoRequest;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorContactPerson;
use Modules\Company\Entities\VendorBanks;
use Modules\Company\Entities\VendorServices;
use Modules\Company\Entities\CompanyParameter;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Mail;
use Modules\Admin\Entities\StateMaster;
use Modules\Admin\Entities\CityMaster;
use Auth;
use Illuminate\Support\Facades\Route;
use Modules\Company\Http\Requests\SendReferenceNumRequest;
use Modules\Company\Http\Requests\VendorApproveRequest;
use App\Models\ReferenceVerificationMaster;
use Modules\Company\Entities\VendorDisclosureOfRelPartyMaster;
use DB;
class VendorController extends Controller
{

	/*
	Use 	: list of vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function list(Request $request)
	{
		
		if (\Auth::guard(VENDOR_GUARD_WEB)->check() || \Auth::guard(VENDOR_GUARD_API)->check()) {
			$user_type 	= VENDOR_TYPE;
			$user_id 	= Auth::guard(VENDOR_GUARD_API)->user()->id;
			$user 		= Auth::guard(VENDOR_GUARD_API)->user();
		} else {
			$user_type 	= COMPANY_USER_TYPE;
			$user_id 	= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user 		= Auth::guard(COMPANY_GUARD_API)->user();
		}
		$request->request->add(['user' => $user_id,"user_type"=>$user_type,"user"=>$user]);
		$data 			= VendorMaster::getAll($request,1);
		return sendResponse($data, trans('message.COMPANY_VENDOR_LIST'));
	}

	/*
	Use 	: store vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function store(VendorRequest $request)
	{
		try {
			if (\Auth::guard(VENDOR_GUARD_WEB)->check() || \Auth::guard(VENDOR_GUARD_API)->check()) {
				$user_type 	= VENDOR_TYPE;
			} else {
				$user_type 	= COMPANY_USER_TYPE;
			}

			$params			= ["user_type" => $user_type];
			$request->merge($params);
			$country_id 			= (isset($request->country_id) && !empty($request->country_id) ? $request->country_id : '');
			$web 					= (isset($request->web) && !empty($request->web) ? $request->web : '0');
			if($web == 1){
				$vendor_id 				= (isset($request->id) && !empty($request->id) ? decode($request->id) : '');
				$request->request->add(['id' => $vendor_id]);
			}
			$state_id 				= (isset($request->state_id) && !empty($request->state_id) ? $request->state_id : '');
			$city_id 				= (isset($request->city_id) && !empty($request->city_id) ? $request->city_id : '');
			$country_name 			= CountryMaster::where('country_id', $country_id)->value('country_name');
			$state_name 			= StateMaster::where('country_id', $state_id)->value('state_name');
			$city_name 				= CityMaster::where('city_id', $city_id)->value('city');

			$request->request->add(['country_name'	=> $country_name,
									'state_name' 	=> $state_name,
									'city_name' 	=> $city_name]);
			$vendor = VendorMaster::StoreVendorDetail($request);
			if (isset($vendor->id) && !empty($vendor->id)) {
				if (isset($request->id) && !empty($request->id)) {
					return sendResponse(['vendor' => $vendor, 'url' => route('company.vendor')], trans('message.VENDOR_UPDATED_SUCCESSFULLY'));
				}
				//return sendResponse($data,trans('message.RECORD_NOT_FOUND',array("name" => PO)),ERROR_STATUS);
				return sendResponse(['vendor' => $vendor, 'url' => route('company.vendor')], trans('message.VENDOR_REGISTRATION_SUCCESSFULLY'));
			}
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
		//return sendError('Error', []);
	}

	/*
	Use 	: approve vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function approveVendor(Request $request)
	{
		if (isset($request) && !empty($request)) {
			if (isset($request->vendor_id) && !empty($request->vendor_id)) {
				$vendor_id 			= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
				$user_id 			= \Auth::guard(COMPANY_GUARD_WEB)->check();
				$user_type 			= COMPANY_USER_TYPE;
				$vendor 			=  VendorMaster::approveVendor($request,$vendor_id,$user_id,$user_type);
				$status 			= (isset($request->status)) ? $request->status : 0;
				if($status == 1 ) {
					return sendResponse(['vendor' => $vendor], trans('message.VENDOR_APPROVAL_SUCCESSFULLY'));
				}else if($status == 3 ) {
					return sendResponse(['vendor' => $vendor], trans('message.VENDOR_VERIFIED_SUCCESSFULLY'));
				}else if($status == 2 ) {
					return sendResponse(['vendor' => $vendor], trans('message.VENDOR_REJECTED_SUCCESSFULLY'));
				} else {
					return sendResponse(['vendor' => $vendor], trans('message.VENDOR_NOT_APPROVAL_SUCCESSFULLY'));
				}
			}
			return sendError('Error', []);
		}
	}
	
	/*
	Use 	: destroy vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function destroy(Request $request)
	{
		$vendor = VendorMaster::VendorDestroy($request);
		if ($vendor) {
			return sendResponse($vendor,trans('message.VENDOR_INACTIVE_SUCCESSFULLY'));
		}
		return sendError(trans('message.ERROR_BRANCH_DELETE'),$vendor);
	}

	/*
	Use 	: get By id
	Date 	: 04 March 2022
	Author 	: Hasmukhi
	*/
	public function getByIdVendor(Request $request){
		$vendor_id = (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		$VendorData= VendorMaster::getById($request,$vendor_id);
		return sendResponse($VendorData, trans('message.FETCH_VENDOR_DATA'));
	}

	/*
	Use 	: store vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function checkRefNo(CheckRefNoRequest $request)
	{
		try {
			$data 	= VendorMaster::checkRefNo($request);
			if (!empty($data)) {
				return sendResponse($data, trans('message.REFERENCE_NO_FOUND'));
			}
			return sendError(trans('message.RECORD_NOT_FOUND',["name"=>"Reference no."]),$data,ERROR_STATUS);
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: store vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function saveRegister(VendorBasicDetailRequest $request)
	{
		try {
			if (\Auth::guard(COMPANY_GUARD_API)->check()) {
				$user_type 	= COMPANY_USER_TYPE;
				$user 		= \Auth::guard(COMPANY_GUARD_API)->user();
			} else {
				$user_type 	= VENDOR_TYPE;
			}
			$RouteName 		= Route::currentRouteName();
			$step 			= (isset($request->step) && (!empty($request->step)) ? $request->step : 0);
			$company_id 	= (isset($user->company_id) && (!empty($user->company_id)) ? $user->company_id : 0);
			$user 			= (isset($user) && (!empty($user)) ? $user : 0);
			$request->merge(["user_type" => $user_type, "company_id" => $company_id, "user" => $user]);
			$data 			= VendorMaster::saveRegister($request);
			
			if (!empty($data)) {
				if($RouteName == "api.vendor.register"){
					$vendor_id 	= (isset($data->vendor_id) && (!empty($data->vendor_id)) ? $data->vendor_id : 0);
					VendorMaster::where('id',$vendor_id)->update(['step_no'=>$step]);
					return sendResponse($data, trans('message.BASIC_DETAIL_STORED'));
				} else {
					return sendResponse($data, trans('message.BASIC_DETAIL_STORED'));
				}

			}
			return sendError(trans('message.RECORD_NOT_FOUND',["name"=>"Vendor"]),$data,ERROR_STATUS);
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: store vendor gst data
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function saveVendorGstData(VendorGstDataRequest $request)
	{
		try {
			if (\Auth::guard(COMPANY_GUARD_API)->check()) {
				$user_type 	= COMPANY_USER_TYPE;
				$user 		= \Auth::guard(COMPANY_GUARD_API)->user();
			} else {
				$user_type 	= VENDOR_TYPE;
			}
			$RouteName 		= Route::currentRouteName();
			$step 			= (isset($request->step) && (!empty($request->step)) ? $request->step : 0);
			$company_id 	= (isset($user->company_id) && (!empty($user->company_id)) ? $user->company_id : 0);
			$user 			= (isset($user) && (!empty($user)) ? $user : 0);
			$request->merge(["user_type" => $user_type, "company_id" => $company_id, "user" => $user,"is_active"=>1]);
			$data 			= VendorMaster::saveVendorGstData($request,$user_type);
			if (!empty($data)) {
				if($RouteName == "api.vendor.gst-data"){
					$vendor_id 	= (isset($data->vendor_id) && (!empty($data->vendor_id)) ? $data->vendor_id : 0);
					VendorMaster::where('id',$vendor_id)->update(['step_no'=>$step]);
					return sendResponse($data, trans('message.GST_DATA_STORED'));
				} else {
					return sendResponse($data, trans('message.GST_DATA_STORED'));
				}

			}
			return sendError(trans('message.RECORD_NOT_FOUND',["name"=>"Vendor"]),$data,ERROR_STATUS);
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: store pan and cin data
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function saveVendorPANCINData(VendorPANCINDataRequest $request)
	{
		try {
			if (\Auth::guard(COMPANY_GUARD_API)->check()) {
				$user_type 	= COMPANY_USER_TYPE;
				$user 		= \Auth::guard(COMPANY_GUARD_API)->user();
			} else {
				$user_type 	= VENDOR_TYPE;
				$user 		= '';
			}
			$RouteName 		= Route::currentRouteName();
			$step 			= (isset($request->step) && (!empty($request->step)) ? $request->step : 0);
			$user 			= (isset($user) && (!empty($user)) ? $user : "");
			$request->request->add(["user_type" => $user_type]);
			$request->merge(["user"=>$user, "user_type" => $user_type ]);
			$data 			= VendorMaster::saveVendorPANCINData($request,$user_type);
			if (!empty($data)) {
				if($RouteName == "api.vendor.pan-cin-data"){
					$vendor_id 	= (isset($data['vendor_id']) && (!empty($data['vendor_id'])) ? $data['vendor_id'] : 0);
					VendorMaster::where('id',$vendor_id)->update(['step_no'=>$step]);
					return sendResponse($data, trans('message.PANCIN_DATA_STORED'));
				} else {
					return sendResponse($data, trans('message.PANCIN_DATA_STORED'));
				}

			}
			return sendError(trans('message.RECORD_NOT_FOUND',["name"=>"Vendor"]),$data,ERROR_STATUS);
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: store bank data
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function saveVendorBankData(VendorBankDataRequest $request)
	{
		try {
			if (\Auth::guard(COMPANY_GUARD_API)->check()) {
				$user_type 	= COMPANY_USER_TYPE;
				$user 		= \Auth::guard(COMPANY_GUARD_API)->user();
			} else {
				$user_type 	= VENDOR_TYPE;
				$user 		= '';
			}
			$RouteName 		= Route::currentRouteName();
			$step 			= (isset($request->step) && (!empty($request->step)) ? $request->step : 0);
			$user 			= (isset($user) && (!empty($user)) ? $user : "");
			$request->request->add(["user_type" => $user_type]);
			$request->merge(["user"=>$user, "user_type" => $user_type ]);
			$data 			= VendorMaster::saveVendorBankData($request,$user_type);
			if (!empty($data)) {
				if($RouteName == "api.vendor.bank-data"){
					$vendor_id 	= (isset($data->vendor_id) && (!empty($data->vendor_id)) ? $data->vendor_id : 0);
					VendorMaster::where('id',$vendor_id)->update(['step_no'=>$step]);
					return sendResponse($data, trans('message.BANK_DETAIL_STORED'));
				} else {
					return sendResponse($data, trans('message.BANK_DETAIL_STORED'));
				}
				
			}
			return sendError(trans('message.RECORD_NOT_FOUND',["name"=>"Vendor"]),$data,ERROR_STATUS);
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: store bank data
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function saveVendorMSMEData(VendorMSMEDataRequest $request)
	{
		try {
			if (\Auth::guard(COMPANY_GUARD_API)->check()) {
				$user_type 	= COMPANY_USER_TYPE;
				$user 		= \Auth::guard(COMPANY_GUARD_API)->user();
			} else {
				$user_type 	= VENDOR_TYPE;
			}
			$RouteName 		= Route::currentRouteName();
			$step 			= (isset($request->step) && (!empty($request->step)) ? $request->step : 0);
			$user 			= (isset($user) && (!empty($user)) ? $user : "");
			$request->request->add(["user_type" => $user_type]);
			$request->merge(["user"=>$user, "user_type" => $user_type ]);
			$data 			= VendorMaster::saveVendorMSMEData($request,$user_type);
			if (!empty($data)) {
				if($RouteName == "api.vendor.msme-data"){
					$vendor_id 	= (isset($data["vendor_id"]) && (!empty($data["vendor_id"])) ? $data["vendor_id"] : 0);
					VendorMaster::where('id',$vendor_id)->update(['step_no'=>$step]);

				}
				return sendResponse($data, trans('message.MSME_DETAIL_STORED'));
			}
			return sendError(trans('message.RECORD_NOT_FOUND',["name"=>"Vendor"]),$data,ERROR_STATUS);
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: store bank data
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function saveVendorContactPerson(VendorContactDataRequest $request)
	{
		try {
			if (\Auth::guard(COMPANY_GUARD_API)->check()) {
				$user_type 	= COMPANY_USER_TYPE;
				$user 		= \Auth::guard(COMPANY_GUARD_API)->user();
			} else {
				$user_type 	= VENDOR_TYPE;
			}
			$RouteName 		= Route::currentRouteName();
			$step 			= (isset($request->step) && (!empty($request->step)) ? $request->step : 0);
			$user 			= (isset($user) && (!empty($user)) ? $user : "");
			$request->request->add(["user_type" => $user_type]);
			$request->merge(["user"=>$user, "user_type" => $user_type ]);
			$data 			= VendorMaster::saveVendorRegisterContactPerson($request,$user_type);
			if (!empty($data)) {
				$vendor_id 	= (isset($data->id) && (!empty($data->id)) ? $data->id : 0);
				$edit_data 	= (isset($data->edit_data) && (!empty($data->edit_data)) ? $data->edit_data : 0);
				if($edit_data == 1){
					return sendResponse($data, trans('message.VENDOR_UPDATED_SUCCESSFULLY'));
				} else {
					return sendResponse($data, trans('message.VENDOR_REGISTRATION_SUCCESSFULLY'));
				}
			}
			return sendError(trans('message.RECORD_NOT_FOUND',["name"=>"Vendor"]),$data,ERROR_STATUS);
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}
	
	/*
	Use 	: send Reference No
	Date 	: 12 April 2022
	Author 	: Hasmukhi
	*/
	public function sendReferenceNo(SendReferenceNumRequest $request){
		$user_id 	= \Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
		$company_id	= \Auth::guard(COMPANY_GUARD_API)->user()->company_id;
		$request->merge(['company_id' => $company_id]);
		$user_type 	= COMPANY_USER_TYPE;
		$data 		= VendorMaster::sendReferenceNoToVendor($request,$user_id,$user_type);
		if($data > 0){
			if((isset($request->mobile) && !empty($request->mobile)) && (isset($request->email) && !empty($request->email))){
				return sendResponse($data, trans('message.SEND_EMAIL_SMS_SUCCESSFULLY'));
			} elseif(isset($request->mobile) && !empty($request->mobile)){
				return sendResponse($data, trans('message.SEND_LINK_SUCCESSFULLY'));
			} elseif (isset($request->email) && !empty($request->email)) {
				return sendResponse($data, trans('message.SEND_EMAIL_SUCCESSFULLY'));
			}
		} else {
			return sendError(trans('message.SEND_LINK_FAILURE'),"",ERROR_STATUS);
		}
	}

	/*
	Use 	: get Reference list
	Date 	: 12 April 2022
	Author 	: Hasmukhi
	*/
	public static function getReferenceNo(Request $request){
		$user_id 	= \Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
		$company_id = \Auth::guard(COMPANY_GUARD_API)->user()->company_id;
		$user_type 	= COMPANY_USER_TYPE;
		$request->merge(['company_id'=>$company_id]);
		$data 		= ReferenceVerificationMaster::getReferenceNoList($request,$user_id,$user_type);
		if(!empty($data)){
			return sendResponse($data, trans('message.RECORD_FOUND',['name' => "referece no"]));
		} else {
			return sendError(trans('message.RECORD_NOT_FOUND',['name' => "referece no"]),"",ERROR_STATUS);
		}
	}
	/*
	Use 	: Vendor Party Disclosure Store
	Date 	: 09 Auguest 2022
	Author 	: Axay Shah
	*/
	public function StoreVendorDisclosureData(VendorDisclosureOfRelPartyRequest $request){
		
		$route 			= \Request::route()->getName();
		$from_edit 		= (isset($request->from_edit) && !empty($request->from_edit)) ?  $request->from_edit : 0;
		$vendor_id 		= (isset($request->vendor_id) && !empty($request->vendor_id)) ?  $request->vendor_id : 0;
		$disclosure 	= (isset($request->disclosure_data) && !empty($request->disclosure_data)) ? json_decode($request->disclosure_data) : array();
		$deleted_data 	= VendorDisclosureOfRelPartyMaster::DeleteVendorDisclosureData($vendor_id);
		if(!empty($disclosure)){
			foreach($disclosure as $key => $value){
				$disclosure_id 		= (isset($value->disclosure_id) && !empty($value->disclosure_id)) ? $value->disclosure_id : 0;
				$disclosure_value 	= (isset($value->disclosure_value) && !empty($value->disclosure_value)) ? $value->disclosure_value : '';
				$done 				= VendorDisclosureOfRelPartyMaster::StoreVendorDisclosureData($request,$vendor_id,$disclosure_id,$disclosure_value);
			}
		}
		// $msg 	= ($route == "api.vendor.profile.disclosure.data") ? 'Details updated successfully' : 'Vendor Registration Successfully';
		$msg 	= ($from_edit == 1) ? trans('message.VENDOR_UPDATED_SUCCESSFULLY') : trans('message.VENDOR_REGISTRATION_SUCCESSFULLY');
		$data 	= VendorMaster::getById($request,$vendor_id);
		
		if(!empty($data)){
			return sendResponse($data,$msg);
		} else {
			return sendError("Something Wrong","",ERROR_STATUS);
		}
	}

	/*
	Use 	: auto Complate Vendor Services
	Date 	: 16 August 2022
	Author 	: Arun
	*/
	public function autoComplateVendorService(Request $request)
	{
		$result = [];
		$data 	= VendorServices::autoComplateVendorService($request);
		if(!empty($data)) {
			$result = $data;
		}
		return sendResponse($result, 'Vendor Services');
	}


	/*
	Use 	: Vendor Send Link
	Date 	: 16 August 2022
	Author 	: Arun
	*/
	public function sendlinkToVendor(Request $request)
	{
		$email 		= (isset($request->email) && !empty($request->email)) ? $request->email : '';
		$mobile_no 	= (isset($request->mobile_no) && !empty($request->mobile_no)) ? $request->mobile_no : '';
		$vendor_id 	= (isset($request->vendor_id) && !empty($request->vendor_id)) ? $request->vendor_id : 0;
		if (!empty($email) && !empty($mobile_no)) {
			$VendorData 	= VendorMaster::where('id',$vendor_id)->first();
			if($VendorData){
				$VendorData->mobile 		= $mobile_no;
				$VendorData->email 			= $email;
				$VendorData->send_link_at 	= CURRENTDATETIME();
				$VendorData->save();
			}
			$maildata 		= ['title' => 'Vendor Registration','url' => url(route('vendor.register', ['id' => $request->id])),'vendor_data' => $VendorData];
			$send 			= Mail::to($email)->send(new SendVendorRegisterMail($maildata));
			return sendResponse($send, 'Vendor Register Link sent successfully');
			
		}
		return sendError('Please Provide email address');
	}

	/*
	Use 	: Update Vendor Detail
	Date 	: 16 Nov 2022
	Author 	: Arun
	*/
	public function updateVendorDetail(Request $request)
	{
		if (isset($request) && !empty($request)) {
			if (isset($request->vendor_id) && !empty($request->vendor_id)) {
				$vendor_id 			= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
				$user_id 			= \Auth::guard(COMPANY_GUARD_WEB)->check();
				$user_type 			= COMPANY_USER_TYPE;
				$vendor 			=  VendorMaster::updateVendorDetail($request);
				if(!empty($vendor)){
					return sendResponse(['vendor' => $vendor], trans('message.VENDOR_UPDATED_SUCCESSFULLY'));
				}
			}
			return sendError('Error', []);
		}
	}

	/*
    Use     : Auto Complete Company User
    Date    : 10/02/23
    Author  : Hardik
    */
    public static function autoCompleteCompanyUser(Request $request)
    {
        $result = [];
        $data   = CompanyUser::UserList($request);
        return sendResponse($data, 'Company User List');
    }
    /*
	Use 	: API BAMS Vendor Ledger Report
	Date 	: 15/09/23
	Author 	: Hardik
	*/
	public function BAMSVendorLedgerReport(Request $request)
	{
		if (\Auth::guard(VENDOR_GUARD_WEB)->check() || \Auth::guard(VENDOR_GUARD_API)->check()) {
			$user_type 	= VENDOR_TYPE;
			$user_id 	= Auth::guard(VENDOR_GUARD_API)->user()->id;
			$user 		= Auth::guard(VENDOR_GUARD_API)->user();
		} else {
			$user_type 	= COMPANY_USER_TYPE;
			$user_id 	= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user 		= Auth::guard(COMPANY_GUARD_API)->user();
		}
		$data 			= DB::table('net_suit_vendor_balance_master')
							->leftjoin('vendor_master as VM','VM.vendor_code','=','net_suit_vendor_balance_master.vendor_code')
							->where('net_suit_vendor_balance_master.vendor_code',"like",'B'."%")
							->get();
		return sendResponse($data, trans('message.BAMS_LEDGER_REPORT'));
	}

	/*
	Use 	: API LR Vendor Ledger Report
	Date 	: 15/09/23
	Author 	: Hardik
	*/
	public function LRVendorLedgerReport(Request $request)
	{
		$start_from_id 	= (isset($request->start_from_id) && !empty($request->start_from_id) ? $request->start_from_id : '');
		$query 		= DB::table('net_suit_vendor_balance_master')
						->where('net_suit_vendor_balance_master.vendor_code',"not like", 'B'."%");

		if(!empty($start_from_id)) {
			$query 		= $query->where('id', '>', $start_from_id);
		}
							
		$result		= $query->get();
		return sendResponse($result, trans('message.LR_LEDGER_REPORT'));
	}
}