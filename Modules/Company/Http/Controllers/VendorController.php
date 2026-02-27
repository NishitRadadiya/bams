<?php

namespace Modules\Company\Http\Controllers;

use App\Mail\SendVendorRegisterMail;
use App\Models\NetSuitMasterDataProcessMaster;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\CountryMaster;
use DB;
use Modules\Company\Http\Requests\VendorRequest;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorContactPerson;
use Modules\Company\Entities\VendorBanks;
use Modules\Company\Entities\CompanyParameter;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Mail;
use Modules\Admin\Entities\StateMaster;
use Modules\Admin\Entities\CityMaster;
use Modules\Company\Http\Requests\SendReferenceNumRequest;
use Modules\Company\Http\Requests\VendorApproveRequest;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\VendorUpdateLog;
use Modules\Company\Entities\VendorDisclosureOfRelPartyMaster;
use App\Models\ReferenceVerificationMaster;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\VendorServices;
use App\Models\MediaMaster;
use Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;


class VendorController extends Controller
{
	/*
	Use 	: list of vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function index(Request $request)
	{
		$msmeTypeList 			= CompanyParameter::getParameterList(MSME_TYPE_PARAMETER,'para_id');
		$onsCategoryList		= CompanyParameter::getParameterList(ONS_CATEGORY,'para_sort_order');
		if ($request->ajax()) {
			$user_type 	= COMPANY_USER_TYPE;
			$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$request->request->add(['web'=>1,'user_type' => $user_type,"user_id" => $user_id]);
			$data 		= VendorMaster::getVendorListWeb($request);
			return $data;
		}
		return view('company::vendor.index',compact('msmeTypeList','onsCategoryList'));
	}

	/*
	Use 	: list of vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function list(Request $request)
	{
		$user_id 		= Auth::guard(COMPANY_GUARD_API)->user();
		$request->request->add(['user' => $user_id]);
		$data 			= VendorMaster::getAll($request,1);
		return sendResponse($data, 'Company Vendor List');
	}
	/*
	Use 	: vendor export excel
	Date 	: 27 May 2022
	Author 	: Shivam
	*/
	public function export(Request $request)
	{	
		try {		
			$user_id 		= Auth::guard(COMPANY_GUARD_API)->user();
			$request->request->add(['user' => $user_id,'export' => 1]);
			$user_type 		= COMPANY_USER_TYPE;
			$vendor_code	= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->inv_number : "");
			$name 			= (isset($request->name) && (!empty($request->name)) ? $request->name : "");
			$city 			= (isset($request->city) && (!empty($request->city)) ? $request->city : "");
			$state 			= (isset($request->state) && (!empty($request->state)) ? $request->state : "");
			$is_approval 	= (isset($request->is_approval) && (!empty($request->is_approval)) ? $request->is_approval : "");
			$gst_no 		= (isset($request->gst_no) && (!empty($request->gst_no)) ? $request->gst_no : "");
			$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : "");
			$start_date 	= (isset($request->start_date) && (!empty($request->start_date)) ? $request->start_date : "");
			$end_date 		= (isset($request->end_date) && (!empty($request->end_date)) ? $request->end_date : "");		
			$data 			= VendorMaster::getAll($request,$user_type,$user_id);
			$myFile 		= view('company::export.vendor-export')->with('data', $data);
			
			$filename 		= 'Vendor-'.date('Y-m-d').'.xls';
			$response 		=  array(
				'name' => $filename, //no extention needed
				'file' => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($myFile) //mime type of used format
			 );
			return $response;
		
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}    	
	}
	/*
	Use 	: create vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function create(Request $request)
	{
		$countrys 				= CountryMaster::getAll();
		$msmeTypeList 			= CompanyParameter::getParameterList(MSME_TYPE_PARAMETER,'para_id');
		$accountList 			= CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
		$paymentTermsTypeList	= CompanyParameter::getParameterList(PAYMENT_TERMS_PARAMETER,'para_sort_order');
		$contactTypeList		= CompanyParameter::getParameterList(CONTACT_TYPE_PARAMETER,'para_sort_order');
		$vendorDisclosure 		= VendorDisclosureOfRelPartyMaster::GetDisclosureDataByVendorID();
		return view('company::vendor.create',compact('countrys','msmeTypeList','accountList','paymentTermsTypeList','contactTypeList','vendorDisclosure'));
	}

	/*
	Use 	: List of country
	Date 	: 27 July 2023
	Author 	: Hardik
	*/
	public function countryList(Request $request,$id)
	{
		$request->request->add(['regional_segment' => $id]);
		$countryList = CountryMaster::getcountryList($request);
		return sendResponse($countryList,'Country List');
	}

	/*
	Use 	: store vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function storeV2(VendorRequest $request)
	{
		if (\Auth::guard(COMPANY_GUARD_WEB)->check()) {
			$user_type 	= COMPANY_USER_TYPE;
			$user 		= \Auth::guard(COMPANY_GUARD_WEB)->user();
		} else {
			$user_type 	= VENDOR_TYPE;
		}
		$RouteName 		= Route::currentRouteName();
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
			if($RouteName == "vendor.register"){
				return sendResponse(['vendor' => "", 'url' => route('company')], 'Vendor Registered Successfully Pending for approval');	
			} else {
				if (isset($request->id) && !empty($request->id)) {
					return sendResponse(['vendor' => $vendor, 'url' => route("company.vendor")], 'Vendor Updated Sucessfully');
				}
			}
			return sendResponse(['vendor' => $vendor, 'url' => route('company.vendor')], 'Vendor Registered Successfully Pending for approval');
		}
		return sendError('Error', []);
	}

	/*
	Use 	: store vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function store(VendorRequest $request)
	{
		if (\Auth::guard(COMPANY_GUARD_WEB)->check()) {
			$user_type 	= COMPANY_USER_TYPE;
			$user 		= \Auth::guard(COMPANY_GUARD_WEB)->user();
		} else {
			$user_type 	= VENDOR_TYPE;
		}
		$RouteName 		= Route::currentRouteName();
		$params			= ["user_type" => $user_type];
		$request->merge($params);
		$country_id 	= (isset($request->country_id) && !empty($request->country_id) ? $request->country_id : '');
		$company_id 	= (isset($user->company_id) && !empty($user->company_id) ? $user->company_id : '');
		$web 			= (isset($request->web) && !empty($request->web) ? $request->web : '0');
		if($web == 1) {
			$vendor_id 	= (isset($request->id) && !empty($request->id) ? decode($request->id) : '');
			$request->request->add(['id' => $vendor_id,"company_id" => $company_id]);
		}
		$state_id 		= (isset($request->state_id) && !empty($request->state_id) ? $request->state_id :'');
		$city_id 		= (isset($request->city_id) && !empty($request->city_id) ? $request->city_id : '');
		$country_name 	= CountryMaster::where('country_id', $country_id)->value('country_name');
		$state_name 	= StateMaster::where('state_id', $state_id)->value('state_name');
		$city_name 		= CityMaster::where('city_id', $city_id)->value('city');
		$request->request->add(['country_name'	=> $country_name,
								'state_name' 	=> $state_name,
								'city_name' 	=> $city_name,
								"is_active" 	=> 1]);
		$vendor 		= VendorMaster::StoreVendorDetail($request);
		if (isset($vendor) && !empty($vendor)) {
			if(isset($vendor->id) && !empty($vendor->id)){
				$disclosure 	= (isset($request->disclouser) && !empty($request->disclouser)) ? $request->disclouser : array();
				$deleted_data 	= VendorDisclosureOfRelPartyMaster::DeleteVendorDisclosureData($vendor->id);
				if(!empty($disclosure)){
					foreach($disclosure as $dkey => $dvalue){
						$disclosure_id 		= (isset($dkey) && !empty($dkey)) ? $dkey : 0;
						$disclosure_value 	= (isset($dvalue) && !empty($dvalue)) ? $dvalue : '';
						$done 				= VendorDisclosureOfRelPartyMaster::StoreVendorDisclosureData($request,$vendor->id,$disclosure_id,$disclosure_value);
					}
				}
			}
			if($RouteName == "vendor.store_data"){
				if (isset($request->id) && !empty($request->id)) {
					return sendResponse(['vendor' => $vendor, 'url' => route("vendor")], trans('message.VENDOR_UPDATED_SUCCESSFULLY'));
				} else {
					return sendResponse(['vendor' => "", 'url' => route('vendor')], trans('message.VENDOR_REGISTRATION_SUCCESSFULLY'));
				}
			} else {
				if (isset($request->id) && !empty($request->id)) {
					return sendResponse(['vendor' => $vendor, 'url' => route("company.vendor")], trans('message.VENDOR_UPDATED_SUCCESSFULLY'));
				} else {
					return sendResponse(['vendor' => $vendor, 'url' => route('company.vendor')], trans('message.VENDOR_REGISTRATION_SUCCESSFULLY'));
				}
			}
			return sendResponse(['vendor' => $vendor, 'url' => route('vendor')], trans('message.VENDOR_REGISTRATION_SUCCESSFULLY'));
		}
		return sendError('Error', []);
	}

	/*
	Use 	: show vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function show($id)
	{
		return view('company::show');
	}

	/*
	Use 	: approve vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function approveVendor(VendorApproveRequest $request)
	{
		if (isset($request) && !empty($request)) {
			if (isset($request->vendor_id) && !empty($request->vendor_id)) {
				$vendor_id 	= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? decode($request->vendor_id) : 0);
				$user_id 	= \Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;;
				$user_type 	= COMPANY_USER_TYPE;
				$vendor 	=  VendorMaster::approveVendor($request,$vendor_id,$user_id,$user_type);
				$status 	= (isset($request->status)) ? $request->status : 0;
				if($status == 1 ) {
					return sendResponse(['vendor' => $vendor], 'Vendor Approved.');
				} else if($status == 2 ) {
					return sendResponse(['vendor' => $vendor], 'Vendor Rejected.');
				} else {
					return sendResponse(['vendor' => $vendor], 'Vendor approval pending.');
				}
			}
			return sendError('Error', []);
		}
	}

	/*
    Use     : auto Complate Vendor Services
    Date    : 31 August 2022
    Author  : Arun
    */
    public function autoComplateVendorService(Request $request)
    {
        $result = [];
        $data   = VendorServices::autoComplateVendorService($request);
        if(!empty($data)) {
            $result = $data;
        }
        if(isset($request->web) && $request->web == 1){
            return $result;
        } else {
            return sendResponse($result, 'Vendor Services');
        }
    }
    
	/*
	Use 	: edit vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function edit(Request $request, $id)
	{
		$vendor_id 				= decode($id);
		$countrys   			= CountryMaster::getAll();
		$request->request->add(['company_id'=> $request->company_id]);
		$request->request->add(['vendor_id'	=> $vendor_id]);
		$vendor     			= VendorMaster::getAll($request);
		$vendorBranch 			= VendorBranches::where("vendor_id",$vendor_id)->where('is_head_qtr',1)->first();
		$accountList			= CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
		$msmeTypeList 			= CompanyParameter::getParameterList(MSME_TYPE_PARAMETER,'para_id');
		$paymentTermsTypeList	= CompanyParameter::getParameterList(PAYMENT_TERMS_PARAMETER,'para_sort_order');
		$contactTypeList		= CompanyParameter::getParameterList(CONTACT_TYPE_PARAMETER,'para_sort_order');
		$vendor 				= $vendor[0];
		$vendorDisclosure 		= VendorDisclosureOfRelPartyMaster::GetDisclosureDataByVendorID($vendor_id);
		$serviceData 			= VendorServices::ServiceList($vendor_id);
		return view('company::vendor.create', compact('countrys','vendor','msmeTypeList' ,'accountList','vendorBranch','paymentTermsTypeList','contactTypeList','vendorDisclosure','serviceData'));
	}

	/*
	Use 	: update vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function update(Request $request, $id)
	{
		//
	}

	/*
	Use 	: send link vendor
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function sendlink(Request $request)
	{
		$email 				= (isset($request->email) && !empty($request->email)) ? $request->email : '';
		$decode_vendor_id 	= (isset($request->id) && !empty($request->id)) ? decode($request->id) : '';
		$LoginUserID 		= (isset($request->user()->companyuserid) && (!empty($request->user()->companyuserid)) ? $request->user()->companyuserid : 0);
		if ($email) {
			$VendorData 	= VendorMaster::where('id',$decode_vendor_id)->first();
			$VendorData->send_link_at = CURRENTDATETIME();
			$VendorData->created_by = $LoginUserID;
			$VendorData->save();
			$maildata 		= ['title' => 'Vendor Registration','url' => url(route('vendor.register', ['id' => $request->id])),'vendor_data' => $VendorData];
			$send 			= Mail::to($email)->send(new SendVendorRegisterMail($maildata));
			return sendResponse($send, 'Vendor Register Link sent successfully');
			if ($send) {
			
			}
			return sendError('Error sending Link', $send);
		}
		return sendError('Please Provide email address');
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
			return sendResponse($vendor,'Vendor Marked as In-Active.');
		}
		return sendError('Error while changing vendor status.',$vendor);
	}

	/*
	Use 	: get By id
	Date 	: 04 March 2022
	Author 	: Hasmukhi
	*/
	public function getByIdVendor(Request $request)
	{
		$vendor_id = (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		$VendorData= VendorMaster::getById($request,$vendor_id);
		return sendResponse($VendorData, 'Fetch Vendor Data');
	}

	/*
	Use 	: register vendor
	Date 	: 10 March 2022
	Author 	: Hasmukhi
	*/
	public function register(Request $request, $id=0,$reference_no=0)
	{
		$countrys   		= CountryMaster::getAll();
		$accountList		= CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
		$contactTypeList	= CompanyParameter::getParameterList(CONTACT_TYPE_PARAMETER,'para_sort_order');
		$msmeTypeList 		= CompanyParameter::getParameterList(MSME_TYPE_PARAMETER,'para_id');
		$paymentTermsTypeList	= CompanyParameter::getParameterList(PAYMENT_TERMS_PARAMETER,'para_sort_order');
		$reference_no 		= decode($reference_no);
		$vendor_id 			= decode($id);
		$vendor_data		= VendorMaster::where('id',$vendor_id)->first();
		$reference_data		= VendorMaster::where('reference_no',$reference_no)->get();
		
		$send_link_at 		= (isset($vendor_data->send_link_at) && (!empty($vendor_data->send_link_at)) ? $vendor_data->send_link_at : "");
		$expire_time 		= (!empty($send_link_at) ? date('Y-m-d H:i:s',strtotime($send_link_at. " + 24 hours")) : "");
		$current_date_time 	= CURRENTDATETIME();
		$vendor_company_id 	= (isset($vendor_data->company_id) && (!empty($vendor_data->company_id)) ? $vendor_data->company_id : 0);
		$request->request->add(['company_id'=>$vendor_company_id]);
		if(!empty($id)){
			$vendor     	= VendorMaster::getById($request,$vendor_id);
		} else {
			$vendor 		= new VendorMaster;
		}
		$vendorBranch 		= VendorBranches::where("vendor_id",$vendor_id)->where('is_head_qtr',1)->first();
		$vendorDisclosure 	= VendorDisclosureOfRelPartyMaster::GetDisclosureDataByVendorID($vendor_id);
		$serviceData 		= VendorServices::ServiceList($vendor_id);
		$referencenumberUsed = 0;
		if(!empty($reference_no)){
			$referencenumberUsed = ReferenceVerificationMaster::where('reference_no',$reference_no)->value('is_used');
		}
		if($referencenumberUsed == 1){
			return view('company::vendor.expired',["message" => "Registration link expired. Please contact respective person for new link."]);
		} else {
			if(!empty($reference_no)){
				return view('company::vendor.register',["data" => $reference_no],compact('countrys','vendor', 'accountList','msmeTypeList','vendorBranch','contactTypeList','vendorDisclosure','serviceData'));
			}
			if(!empty($id)){
				if(strtotime($current_date_time) < strtotime($expire_time)){
					return view('company::vendor.register', compact('countrys','vendor', 'accountList','msmeTypeList','vendorBranch','contactTypeList','vendorDisclosure','serviceData'));
				} else {
					return redirect()->route('company')->with('message',"Registration link expired. Please contact respective person for new link.");
				}	
			} else {
				return view('company::vendor.register', compact('countrys','vendor', 'accountList','msmeTypeList','vendorBranch','contactTypeList','vendorDisclosure','serviceData'));
			}
		}
	}

	/*
	Use 	: send Reference No
	Date 	: 13 April 2022
	Author 	: Hasmukhi
	*/
	public function sendReferenceNo(SendReferenceNumRequest $request)
	{
		$user_id 			= \Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$company_id 	= \Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$request->request->add(['company_id'=>$company_id]);
		$user_type 		= COMPANY_USER_TYPE;
		$mobile 			= (isset($request->mobile) && (!empty($request->mobile)) ? $request->mobile : "");
		$email 				= (isset($request->email) && (!empty($request->email)) ? $request->email : "");
		$data 				= VendorMaster::sendReferenceNoToVendor($request,$user_id,$user_type);
		
		if($data > 0 && !empty($mobile) && !empty($email)) {
			return sendResponse($data, trans("message.SEND_LINK_IN_BOTH_SUCCESSFULLY"));
		} elseif(!empty($mobile) && $data > 0) {
			return sendResponse($data, trans("message.SEND_LINK_SUCCESSFULLY"));
		} elseif(!empty($email) && $data > 0) {
			return sendResponse($data, trans("message.SEND_LINK_EMAIL_SUCCESSFULLY"));
		} else {
			return sendError(trans('message.SEND_LINK_FAILURE'),"",ERROR_STATUS);
		}
	}

	/*
	Use 	: view Reference list
	Date 	: 12 April 2022
	Author 	: Hasmukhi
	*/
	public static function referenceNoListView(Request $request)
	{
		$payment_terms = CompanyParameter::getParameterList(PAYMENT_TERMS_PARAMETER,'para_sort_order');
		return view('company::vendor.reference-generate-list',compact('payment_terms'));
	}

	/*
	Use 	: view Reference list
	Date 	: 12 April 2022
	Author 	: Hasmukhi
	*/
	public static function getReferenceNo(Request $request)
	{
		$user_id 	= \Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$company_id	= \Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$user_type 	= COMPANY_USER_TYPE;
		$request->request->add(['web' => 1, "company_id" =>$company_id]);
		$data 		= ReferenceVerificationMaster::getReferenceNoList($request,$user_id,$user_type);
		return DataTables::of($data)
				->addColumn('status', function ($row) {
					if (!empty($row['is_used'])) {
						return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Used">Used</span>';
					} else {
						return '<span class="badge badge-glow bg-danger" data-toggle="tooltip"  title="Not Used">Not Used</span>';
					}
				})
				->editColumn('vendor_code',function($row){
					$routeVendorInvoiceDetail 	= (!empty($row->vendor_id)) ? route('company.vendor.view-vendor',['id'=>encode($row->vendor_id)]) : "";
					$linktext = '<a title="View Vendor Details" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.$routeVendorInvoiceDetail.'" data-service-type="W" data-title="'.__('company::vendor.vendor_code').'# '.$row->vendor_code.'"><b class="text-sm">'.$row->vendor_code.'</b></a>';
					return $linktext;
				})
				->addColumn('created_by_name',function ($row) {
					$created_by_name= CompanyUser::where('companyuserid',$row["created_by"])->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
					return $created_by_name;
				})
				->editColumn('created_at', '{{ dateFormat($created_at,LIST_DATE_FORMAT) }}')
				->rawColumns(['status','vendor_code','created_by_name'])
				->make(true);
	}

	/*
	Use 	: auto Complate Vendor
	Date 	: 12 April 2022
	Author 	: Hasmukhi
	*/
	public static function autoComplateVendor(Request $request)
	{
		$result = [];
		$data 	= VendorMaster::autoComplateVendor($request);
		if(!empty($data)) {
			$result = response()->json($data);		        	
		}
		return $result;
	}

	/*
	Use 	: auto Complate Vendor
	Date 	: 12 April 2022
	Author 	: Hasmukhi
	*/
	public static function autoComplateVendorBranch(Request $request)
	{
		$result = [];
		$data 	= VendorBranches::autoComplateVendorBranch($request);
		if(!empty($data)) {
			$result = response()->json($data);
		}
		return $result;
	}

	/*
	Use 	: Auto Complete Company User
	Date 	: 10/02/23
	Author 	: Hardik
	*/
	public static function autoCompleteCompanyUser(Request $request)
	{
		$result = [];
		$data 	= CompanyUser::UserList($request);
		if(!empty($data)) {
			$result = response()->json($data);
		}
		return $result;
	}

	/*
	Use 	: view vendr detail
	Date 	: 20 May 2022
	Author 	: Hasmukhi
	*/
	public function viewsVendor(Request $request,$id)
	{
		$company_id			= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid				= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 			= COMPANY_USER_TYPE;
		$decode_vendor_id 	= decode($id);
		$request->request->add(['id' => $decode_vendor_id,"web" => 1]);
		$vendorDetail 		= VendorMaster::getById($request,$decode_vendor_id);
		$vendorDetail['paymentTermsTypeList']	= CompanyParameter::getParameterList(PAYMENT_TERMS_PARAMETER,'para_sort_order');
		$vendorDetail['onsCategoryList']	= CompanyParameter::getParameterList(ONS_CATEGORY,'para_sort_order');
		$vendorDetail['expenseTypeList']	= CompanyParameter::getParameterList(EXPENSE_TYPE_CATEGORY,'para_sort_order');
		$vendorRejectReasonsList	= CompanyParameter::getParameterList(VENDOR_REJECTION_REASON,'para_sort_order');
		if($vendorDetail['regional_segment']==2) {
			unset($vendorRejectReasonsList[0],$vendorRejectReasonsList[2]);
			$vendorRejectReasonsList[0] = $vendorRejectReasonsList[1];
			unset($vendorRejectReasonsList[1]);
		}
		$vendorDetail['vendorRejectReasonsList'] = $vendorRejectReasonsList;
		$vendorDetail['msmeTypeList']	= CompanyParameter::getParameterList(MSME_TYPE_PARAMETER,'para_sort_order');
		return view('company::vendor.vendor-view',["data" => $vendorDetail]);
	}

	/*
	Use 	: Change status
	Date 	: 27 May 2022
	Author 	: Hasmukhi
	*/
	public function changeStatus(Request $request)
	{
		$company_id	= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 	= COMPANY_USER_TYPE;
		$vendor_id 	= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
		$request->request->add(['user_type' => $user_type]);
		$vendor 	= VendorMaster::ChangeStatus($request,$vendor_id);
		/**Changed By Jaimin @since 19-11-2024 */
		if ($vendor === Active) {
            return sendResponse($vendor,'Vendor Marked as Active.');
		} else if($vendor === Inactive) {
            return sendResponse($vendor,'Vendor Marked as In-Active.');
		}else{
            return sendError('Bank Account No Is already exists.',$vendor);
        }
        /**Changed By Jaimin @since 19-11-2024 */
		return sendError('Error while changing vendor status.',$vendor);
	}

	/*
	Use 	: Generate Invoice Status
	Date 	: 09/02/23
	Author 	: Hardik
	*/
	public function generateInvoiceStatus(Request $request)
	{
		$company_id	= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 	= COMPANY_USER_TYPE;
		$vendor_id 	= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
		$request->request->add(['user_type' => $user_type]);
		$vendor 	= VendorMaster::generateInvoiceStatus($request,$vendor_id);
		if ($vendor == Active) {
			return sendResponse($vendor,'Give permission to vendor about add invoice');
		} else {
			return sendResponse($vendor,'Reject permission to vendor about add invoice');
		}
		return sendError('Error while changing generate invoice status.',$vendor);
	}

	/*
	Use 	: view vendr detail by reference no
	Date 	: 14 July 2022
	Author 	: Hasmukhi
	*/
	public function viewsVendorDataByReferenceNo(Request $request)
	{
		$reference_no 	= (isset($request->reference_no) && (!empty($request->reference_no)) ? $request->reference_no : 0);
		$vendor_id 		= (!empty($reference_no)) ? ReferenceVerificationMaster::where('reference_no',$reference_no)->value('vendor_id') : "";
		$company_id		= (!empty($reference_no)) ? ReferenceVerificationMaster::where('reference_no',$reference_no)->value('company_id') : 0;
		$request->merge(['company_id' => $company_id]);
		if(isset($vendor_id) && !empty($vendor_id)){
			$vendorDetail 	= VendorMaster::getById($request,$vendor_id);
		} else {
			$vendorDetail   = ReferenceVerificationMaster::where('reference_no',$reference_no)->first();
		}
		return sendResponse($vendorDetail, trans('message.FETCH_VENDOR_DATA'));
	}

	
	/*
	Use 	: Import Vendor Data
	Date 	: 19 Octomber 2022
	Author 	: Arun Bhegal
	*/
	public function importVendor(){
		ini_set('max_execution_time', '-1'); 
		if (($open = fopen("Files/demo2.csv", "r")) !== FALSE)
		{
			$i = 1;
			while (($data = fgetcsv($open, 1000, ",")) !== FALSE)
			{
				if($i != 1){
					$vendordata = VendorMaster::importVendor($data);
				}
				$i++;
			}
			fclose($open);
			echo "done";
		}

    }

    /*
	Use 	: Display Company Image
	Date 	: 13-04-23
	Author 	: Hardik
	*/
    public function companyImage($docId = false){
    	/*if (Auth::guard(COMPANY_GUARD_API)->check()) {
			$auth_companyuser 			= Auth::guard(COMPANY_GUARD_API)->user();
		} elseif (Auth::guard(COMPANY_GUARD_WEB)->check()) {
			$auth_companyuser 			= Auth::guard(COMPANY_GUARD_WEB)->user();
		} else {
			return redirect()->route('company');
		}*/
    	$image = MediaMaster::companyImage($docId);
    	return $image;
    }

	/*
	Use 	: Vendor Mobile Number Chnage
	Date 	: 24-10-24
	Author 	: Nishit Radadiya
	*/

	public function updateMobile(Request $request)
    {
        $request->validate([
			'new_mobile' => 'required|integer|unique:vendor_master,mobile',
        ]);
  
        $vendorId  		= $request->vendor_id;
		$newMobile 		= $request->new_mobile;
		$oldMobile 		= $request->old_mobile;
		$loginUserId	=	Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;

        VendorUpdateLog::create([
            	'vendor_id' 	=> $vendorId,
            	'old_mobile' 	=> $oldMobile, 
            	'new_mobile' 	=> $newMobile,
            	'created_by' 	=> $loginUserId, 
        ]);

		DB::table('vendor_master')->where('id', $vendorId)->update(['mobile' => $newMobile]);

        return response()->json(['message' => 'Mobile number updated successfully!']);
    }

	/*
	Use 	: Add/update vendor data into oracle net suit 
	Date 	: 21-08-2025
	Author 	: Jaimin Parikh
	*/

	public function updateVendorInNetSuit(Request $request)
    {
		$request->validate([
			'vendor_id' => 'required',
		]);
  
		$vendorId  		= $request->vendor_id;
		NetSuitMasterDataProcessMaster::create([
				'table_name' 	=> 'vendor_master', 
				'record_id' 	=> $vendorId,
				'company_id' 	=> 1, 
				'process' 		=> 0, 
		]);
		return response()->json(['message' => 'Vendor Updated Into Oracle Successfully!']);
    }
	
	/*
	Use 	: Vendor Password Change
	Date 	: 10-02-2025
	Author 	: Nishit Radadiya
	*/

	public function updatePassword(Request $request)
    {

		$request->validate([
            'new_password' => 'required|min:8',
        ]);
		
		$vendorData 	= VendorMaster::where('id',$request->vendor_id)->first();
			if(!empty($vendorData))
			{
				$vendorData->update(['password'=>  Hash::make($request->new_password)]);

				
				return response()->json(['message' => 'Password updated successfully!']);
			}
			else
			{
				return response()->json(['message' => 'Vendor not found.'], 404);
			}
       
    }
}