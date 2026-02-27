<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Modules\Company\Http\Requests\CompanyUserRequest;
use Modules\Company\Http\Requests\VendorPettyCashRequest;
use Modules\Company\Http\Requests\ExpenseRequest;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\CompanyUser;
use Modules\Admin\Entities\CountryMaster;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorBranches;
use Modules\Admin\Entities\StateMaster;
use Modules\Admin\Entities\CityMaster;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\CompanyGroupMaster;
use Modules\Company\Entities\CompanyTransaction;
use Modules\Company\Entities\CompanyUserBranchMap;
use Modules\Company\Entities\QuotationMaster;
use Modules\Company\Entities\PettycashDetailMaster;
use Modules\Company\Entities\PettycashMaster;
use Modules\Company\Entities\ExpenseMaster;
use Modules\Company\Entities\UserExpenseBalanceLog;
use Modules\Admin\Entities\CompanyBranch;
use DataTables;	
use Auth;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Illuminate\Support\Facades\DB;
use App\Models\Designation;
use App\Models\Department;
use App\Models\Role;
use App\Models\PushNotification;
use App\Facades\LiveServices;
use Carbon\Carbon;
use Redirect;

class HomeController extends Controller
{
	/**
	 * Display a listing of the resource.
	 * @return Renderable
	 */
	public function index(Request $request)
	{
		$payment_terms 				= CompanyParameter::getParameterList(PAYMENT_TERMS_PARAMETER,'para_sort_order');
		$user 						= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_id 					= $user->companyuserid;
		$group_id 					= $user->user_type;
		$company_id 				= $user->company_id;
		$pettycash_enable 			= $user->pettycash_enable;
		$user_type 					= COMPANY_USER_TYPE;
		$branch_id 					= 0;
		$request->request->add(["company_id" => $company_id]);
		$request->request->add(["web" => 1]);
		$UserPrimaryBranch			= CompanyUserBranchMap::where('company_user_id',$user_id)->where("is_default",1)->first();
		$primary_branch_id 			= isset($UserPrimaryBranch->branch_id)?$UserPrimaryBranch->branch_id:"";
		$UserLocations				= getAllowedLocations($user_id);
		$UserBranches				= getLocationsWithName($UserLocations);
		$expenses 					= ExpenseMaster::get();
        $isEnableBIDashboard		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnBIDashboardChart,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
        return view('company::home',compact('payment_terms','UserBranches','primary_branch_id',"branch_id","expenses","pettycash_enable","isEnableBIDashboard"));
	}

	/*
    Use     : Ajax Dashboard
    Date    : 10/01/23
    Author  : Hardik
    */
	public function ajaxDashboard(Request $request)
	{
		$branch_id 						= $request->branch_id;
		$payment_terms 					= CompanyParameter::getParameterList(PAYMENT_TERMS_PARAMETER,'para_sort_order');
		$user 							= Auth::guard(COMPANY_GUARD_WEB)->user();
		$request->request->add(['user' => $user]);
		$user_id 						= $user->companyuserid;
		$user_type 						= $user->user_type;
		$company_id 					= $user->company_id;
		$user_type 						= COMPANY_USER_TYPE;
		$UserPrimaryBranch				= CompanyUserBranchMap::where('company_user_id',$user_id)->where("is_default",1)->first();
		$primary_branch_id 				= isset($UserPrimaryBranch->branch_id)?$UserPrimaryBranch->branch_id:"";
		$request->request->add(["company_id" => $company_id]);
		$request->request->add(["web" => 1]);
		$requisition_pending_count 		= 0;
		$requisition_approve_count 		= 0;
		$requisition_reject_count 		= 0;
		$po_approve_count		 		= 0;
		$po_pending_count 		 		= 0;
		$po_reject_count 		 		= 0;
		$po_closed_count 		 		= 0;
		$po_checked_count 		 		= 0;
		$po_expired_count 		 		= 0;
		$po_verified_count 		 		= 0;
		$po_extended_count 		 		= 0;
		$po_completed_count 	 		= 0;
		$invoice_pending_count 	 		= 0;
		$invoice_approve_count 	 		= 0;
		$invoice_reject_count 	 		= 0;
		$quotation_count 		 		= QuotationMaster::getQuotationCount($user_id,$user_type);
		$action_by_po_count 	 		= VendorPO::po_action_by_me_count($user_type,$user_id,$company_id,$branch_id);
		$action_by_invoice_count 		= VendorPOInvoiceMaster::invoice_action_by_me_count($user_type,$user_id,$company_id,$branch_id);
		$msme_invoice_count 	 		= VendorPOInvoiceMaster::invoice_action_by_me_count($user_type,$user_id,$company_id,$branch_id,1);
		$vendor_po_invoice_count 		= VendorPOInvoiceMaster::vendorPoInvoiceStatuscount($request,$user_type,$user_id,$branch_id,1);
		$vendor_po_invoice_reject_count = VendorPOInvoiceMaster::vendorPoInvoiceStatuscount($request,$user_type,$user_id,$branch_id);
		$vendor_po_invoice_count 		= array_merge($vendor_po_invoice_count,$vendor_po_invoice_reject_count);
		$pending_accounting_count		= VendorPOInvoiceMaster::pendingAccountingInvoiceCount($user_type,$user_id,$company_id,$branch_id);
		$pending_msme_accounting_count	= VendorPOInvoiceMaster::pendingAccountingInvoiceCount($user_type,$user_id,$company_id,$branch_id,1);
		$today_payment_date_count		= intval(VendorPOInvoiceMaster::paymentDueCount($user_id,$branch_id,1));
		$payment_OverDue_count			= intval(VendorPOInvoiceMaster::paymentDueCount($user_id,$branch_id));
		$isInvoiceAccountingRight		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceAccounting,false,0,$user_type) == PERMISSION_ACCESS_CODE) ? true : false;
		if(!empty($vendor_po_invoice_count)) {
			foreach ($vendor_po_invoice_count as $vendorpoinvoiceData) {
				switch($vendorpoinvoiceData['status_name']){
					case 1 : 
						$invoice_approve_count = $vendorpoinvoiceData['count'];
					break;
					case 0 : 
						$invoice_pending_count = $vendorpoinvoiceData['count'];
					break;
					case 2 : 
						$invoice_reject_count = $vendorpoinvoiceData['count'];
					break;
				}
			}
		}
		$Requisition_status_count = RequisitionMaster::requisition_status_count($user_type,$user_id,$branch_id);
		if(!empty($Requisition_status_count)) {
			foreach ($Requisition_status_count as $requisitionData) 
			{
				switch($requisitionData['status_name'])
				{
					case 1 : 
						$requisition_approve_count = $requisitionData['count'];
					break;
					case 0 : 
						$requisition_pending_count = $requisitionData['count'];
					break;
					case 2 : 
						$requisition_reject_count = $requisitionData['count'];
					break;
				}
			}
		}
		$po_status_count 	= VendorPO::po_status_count($user_type,$user_id,$company_id,$branch_id);
		$poData 			= $po_status_count[0];
		if(!empty($poData)) {
			$po_pending_count   = $poData['po_pending_count'];
			$po_checked_count   = $poData['po_checked_count'];
			$po_verified_count  = $poData['po_verified_count'];
			$po_approve_count   = $poData['po_approve_count'];
			$po_reject_count    = $poData['po_reject_count'];
			$po_closed_count    = $poData['po_closed_count'];
			$po_expired_count   = $poData['po_expired_count'];
			$po_extended_count  = $poData['po_extended_count'];
			$po_completed_count = $poData['po_completed_count'];
		}
		return view('company::ajaxDashboard',compact('payment_terms','requisition_pending_count','requisition_approve_count','requisition_reject_count','po_pending_count','po_approve_count','po_reject_count','po_closed_count','po_checked_count','po_verified_count','po_expired_count','invoice_pending_count','invoice_approve_count','invoice_reject_count','quotation_count','po_extended_count','po_completed_count','branch_id',"action_by_po_count","action_by_invoice_count","msme_invoice_count","primary_branch_id","pending_accounting_count","pending_msme_accounting_count","today_payment_date_count","payment_OverDue_count","isInvoiceAccountingRight"));
	}

	/*
    Use     : Ajax Bar Chart
    Date    : 10/10/23
    Author  : Hardik
    */
	public function ajaxChart(Request $request)
	{
		$todayDate 				= Carbon::today();
		$before80daydate 		= Carbon::now()->subDays(80);
		$timeslot61to80	 		= Carbon::now()->subDays(60);
		$timeslot41to60	 		= Carbon::now()->subDays(40);
		$timeslot21to40	 		= Carbon::now()->subDays(20);

		$invoiceData = VendorPOInvoiceMaster::select(
					DB::raw("SUM(vendor_po_invoice_master.gross_amount - vendor_po_invoice_master.total_paid_amt) as finale_total_amount"),
					DB::raw("(
								CASE 
									WHEN (invoice_date < '".$before80daydate."') THEN '80'
									WHEN (invoice_date < '".$timeslot61to80."' AND invoice_date >= '".$before80daydate."') THEN '60'
									WHEN (invoice_date < '".$timeslot41to60."' AND invoice_date >= '".$timeslot61to80."') THEN '40'
									WHEN (invoice_date < '".$timeslot21to40."' AND invoice_date >= '".$timeslot61to80."') THEN '20'
									WHEN (invoice_date <= '".$todayDate."' AND invoice_date >= '".$timeslot21to40."') THEN '19'
								ELSE 0
							END) AS labels"),
					DB::raw("(
								CASE 
									WHEN (invoice_date < '".$before80daydate."') THEN '> 80 days'
									WHEN (invoice_date < '".$timeslot61to80."' AND invoice_date >= '".$before80daydate."') THEN '61-80 days'
									WHEN (invoice_date < '".$timeslot41to60."' AND invoice_date >= '".$timeslot61to80."') THEN '41-60 days'
									WHEN (invoice_date < '".$timeslot21to40."' AND invoice_date >= '".$timeslot61to80."') THEN '21-40 days'
									WHEN (invoice_date <= '".$todayDate."' AND invoice_date >= '".$timeslot21to40."') THEN '<20 days'
								ELSE 0
							END) AS y_axis")
			)
		->where('vendor_po_invoice_master.status','!=',2)
		->groupBy('labels')
		->orderBy('labels',"DESC")
		->pluck('finale_total_amount', 'y_axis');

		$values = $invoiceData->values();

		$roundedValues = [];
		foreach($values as $key=>$val) {
			$roundedValues[] = round($val);
		}

		$data['labels'] 	= $invoiceData->keys();
        $data['data'] 		= $roundedValues;

        return $data;
	}

	/*
    Use     : Ajax Line Chart
    Date    : 17/10/23
    Author  : Hardik
    */
	public function ajaxLineChart(Request $request)
	{
		$limit 					= (isset($request->limit) && !empty($request->limit))?$request->limit:10;
		$branch_id 				= (isset($request->branch_id) && !empty($request->branch_id))?$request->branch_id:0;
		$todayDate 				= 	Carbon::today();
		$invoiceData = VendorPOInvoiceMaster::select('vendor_po_invoice_master.id','vendor_id','payment_date',
			DB::raw("(vendor_po_invoice_master.gross_amount - vendor_po_invoice_master.total_paid_amt) as finale_total_amount")
		)
		->leftjoin('vendor_master','vendor_po_invoice_master.vendor_id','=','vendor_master.id')
		->where('vendor_po_invoice_master.status','!=',2)
		->where('vendor_po_invoice_master.is_approve',1)
		->groupBy('vendor_id')
		->limit($limit)
		->orderBy('vendor_po_invoice_master.gross_amount','desc');

		if(!empty($branch_id)) {
			$invoiceData->where('vendor_po_invoice_master.branch_id',$branch_id);
		}

		$invoiceData = $invoiceData->get()->toArray();

		$weightedDays = [];
		foreach($invoiceData as $val) {
			$totalAmount 	= 0;
			$finaleAmount 	= 0;
			$avg_days   	= 0; 
			$vendorInvoiceData = VendorPOInvoiceMaster::select('vendor_po_invoice_master.id','vendor_id','vendor_code','payment_date'
				)
				->leftjoin('vendor_master','vendor_po_invoice_master.vendor_id','=','vendor_master.id')
				->where('vendor_po_invoice_master.status','!=',2)
				->where('vendor_po_invoice_master.is_approve',1)
				->where('vendor_po_invoice_master.vendor_id',$val['vendor_id'])
				->get()->toArray();

			$days 	  = 0;
			$finalAmt = 0;
			foreach($vendorInvoiceData as $key=>$value) {
				$vendorInvoiceData[$key]['diffdays'] = 0;
				$vendorInvoiceData[$key]['finalAmt'] = 0;
				if(!empty($value['payment_date'])) {
					if(strtotime($value['payment_date']) < strtotime($todayDate)) {
						$days 		= ((strtotime($todayDate) - strtotime($value['payment_date']))/86400);
						$vendorInvoiceData[$key]['diffdays'] = $days;
					}
					$finalAmt 	= _FormatNumberV2($val['finale_total_amount'] * $days);
				}
				$totalAmount  +=  $val['finale_total_amount'];
				$finaleAmount +=  $finalAmt;
			}
			$avg_days = ($totalAmount > 0)?_FormatNumberV2($finaleAmount/$totalAmount):0;
			$groupedItems[$key]['avg_days'] = round($avg_days);
			array_push($weightedDays, round($avg_days));
		}

		$vendorData = VendorPOInvoiceMaster::select(
					'vendor_master.vendor_code',
					'vendor_master.name',
					DB::raw("(SUM(vendor_po_invoice_master.gross_amount - vendor_po_invoice_master.total_paid_amt) / 100000) as finale_total_amount")
			)
		->leftjoin('vendor_master','vendor_po_invoice_master.vendor_id','=','vendor_master.id')
		->where('vendor_po_invoice_master.status','!=',2)
		->where('vendor_po_invoice_master.is_approve',1)
		->limit($limit)	
		->groupBy('vendor_id')
		->orderBy('finale_total_amount','desc');

		if(!empty($branch_id)) {
			$vendorData->where('vendor_po_invoice_master.branch_id',$branch_id);
		}

		$vendorData = $vendorData->pluck('finale_total_amount', 'name');

		$data['vendorLabels'] 		= $vendorData->keys()->toArray();
        $InvoiceData 				= $vendorData->values()->toArray();

        $vendorInvoiceData 			= [];
        foreach($InvoiceData as $v) {
        	$vendorInvoiceData[] = round($v);
        }
        $data['vendorInvoiceData']  = $vendorInvoiceData;
        $data['weightedDays'] 		= $weightedDays;

        return $data;
	}

	/*
    Use     : Save Pettycash
    Date    : 14/07/2023
    Author  : Hardik
    */
	public function savePettycash(ExpenseRequest $request) 
	{
		$postData = $request->all();
		$data = PettycashMaster::savePettyCash($postData);
		return sendResponse($data, trans('message.EXPENSE_CREATE'));
	}

	/*
	Use		: forgot password view
	Date	: 09 june 2022
	Author	: Shubham
	*/
	public function forgotPassword()
	{
		return view('company::forgot_password.forgot-password-view');
	}

	/*
	Use		: forgot password user
	Date	: 09 june 2022
	Author	: Shubham
	*/
	public function forgotUsername(Request $request)
	{
		
		$data = CompanyUser::forgotPassword($request);
		if($data == 1){
			return sendResponse($data,trans('message.FORGOT_PASSWORD_SUCCESS'));
		}
		else{
			return sendError(trans('message.FORGOT_PASSWORD_ERROR'),VALIDATION_ERROR);
		}
	}

	/*
	Use		: User view
	Date	: 18 August 2022
	Author	: Shubham
	*/
	public function myUser(Request $request)
	{
		$user = Auth::guard(COMPANY_GUARD_WEB)->user();
		$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 	= COMPANY_USER_TYPE;
		$group_id  	= (isset($user->user_type))?$user->user_type:'';
		$request->request->add(['group_id' => $group_id]);
		$CompanyGroupMaster = CompanyGroupMaster::where("status","Active")->orderby("group_desc","ASC")->pluck("group_desc","group_id");
		$designations       = Designation::getAll()->toArray();
		if($request->ajax()) {
			$data = CompanyUser::getUserListForWeb($request,$userid,$user_type);
			return $data;
		}
		return view('company::user.user-list',["CompanyGroupMaster"=>$CompanyGroupMaster, "designations"=>$designations]);
		
	}

	/*
	Use		: Pettycash User view
	Date	: 25/07/23
	Author	: Hardik
	*/
	public function myPettycashUser(Request $request)
	{
		$user		= Auth::guard(COMPANY_GUARD_WEB)->user();
		$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 	= COMPANY_USER_TYPE;
		$CompanyGroupMaster = CompanyGroupMaster::where("status","Active")->orderby("group_desc","ASC")->pluck("group_desc","group_id");
		$group_id   = (isset($user->user_type) && (!empty($user->user_type)) ? $user->user_type : 0);
		$request->request->add(['pettycash_enable' => 1,'pettycash' => 1,'group_id' => $group_id]);
		if($request->ajax()) {
			$data = CompanyUser::getUserListForWeb($request,$userid,$user_type);
			return $data;
		}
		$payment_methods		= CompanyParameter::getParameterList(PAYMENT_METHOD,'para_sort_order');
		return view('company::user.pettycash-user-list',["CompanyGroupMaster"=>$CompanyGroupMaster,"payment_methods" => $payment_methods]);
	}

	/*
	Use		: Update User Balance
	Date	: 26/07/23
	Author	: Hardik
	*/
	public function updateBalance(Request $request)
	{
		$data = UserExpenseBalanceLog::updateBalance($request);

		if(!empty($data)) {
			return sendResponse($data, trans('message.TOPUP_UPDATE'));
		} else {
			return sendError(trans('message.TOPUP_LIMIT_ERROR'),VALIDATION_ERROR);
		}
		
	}

	/*
	Use		: Get User Account Balance
	Date	: 26/07/23
	Author	: Hardik
	*/
	public function getUserAccountBalance(Request $request, $id=null) 
	{
		$user				= 	Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_id 			= 	(!empty($id))?decode($id):'';
		if($request->ajax()) {
			$data = UserExpenseBalanceLog::getBalanceWeb($request);
			//$data['total_given_amount'] = 700;
        	//$data['available_balance'] 	= $user->main_balance;
			return $data;
		}
		$payment_methods		= CompanyParameter::getParameterList(PAYMENT_METHOD,'para_sort_order');
		return view('company::user.pettycash-account-detail',compact('user_id','payment_methods'));
	}


	/*
	Use		: User create
	Date	: 18 August 2022
	Author	: Shubham
	*/
	public function listAll(Request $request)
	{
		$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_id 		= $user->companyuserid;
		$user_type 		= $user->user_type;
		$company_id 	= $user->company_id;
		$country 		= CountryMaster::getAll();
		$designation 	= Designation::getAll();
		$department 	= Department::getAll();
		$Roles  		= CompanyGroupMaster::select("group_desc","group_id")->where("status","Active")->get()->toArray();
		$request->request->add(['company_id' => $company_id]);
		$CompanyBranchData 		= CompanyBranch::getAll($request);
		$ReportingUsers			= CompanyUser::UserListDropDown($request);
		return view('company::user.create',compact('country','designation','department','Roles','CompanyBranchData','ReportingUsers'));
	}

	/*
	Use		: Get Reporting User department wise
	Date	: 25/01/2023
	Author	: Hardik
	*/
	public function getReportingUsers(Request $request)
	{
		$ReportingUsers		= 		CompanyUser::UserListDropDown($request,$request->companyuserid,$request->designation_id);
		return $ReportingUsers;
	}

	public function savemyUser(CompanyUserRequest $request)
	{
		$data = CompanyUser::storevalue($request);
		return view('company::user.user-list');
	}

	public function edit(Request $request,$id=0)
	{
		$user 					= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_id 				= $user->companyuserid;
		$user_type 				= $user->user_type;
		$company_id 			= $user->company_id;
		$country 				= CountryMaster::getAll();
		$designation 			= Designation::getAll();
		$department 			= Department::getAll();
		$data     				= CompanyUser::getById($request,$id);
		$request->request->add(['company_id' => $company_id]);
		$CompanyBranchData 		= CompanyBranch::getAll($request);
		$UserBranches			= CompanyUserBranchMap::where('company_user_id',$data->companyuserid)->pluck('branch_id')->toArray();
		$UserPrimaryBranch		= CompanyUserBranchMap::where('company_user_id',$data->companyuserid)->where("is_default",1)->first();
		$ReportingUsers			= CompanyUser::UserListDropDown($request,$id,$data->designation_id);
		$primary_branch_id 		= isset($UserPrimaryBranch->branch_id)?$UserPrimaryBranch->branch_id:"";
		$Roles  				= CompanyGroupMaster::select("group_desc","group_id")->where("status","Active")->get()->toArray();
		return view('company::user.create',compact('data','country','designation','department','Roles','CompanyBranchData','UserBranches','primary_branch_id','ReportingUsers'));
	}

	public function mystate(Request $request)
	{
		$country_id 	= $request->country_id;
		$state_detail 	= StateMaster::where('country_id', $country_id)->orderby("state_name","ASC")->get();
		return $state_detail;
	}
	public function mycity(Request $request)
	{
		$state_id 		= $request->state_id;
		$city_detail 	= CityMaster::where('state_id', $state_id)->orderby("city","ASC")->get();
		return $city_detail;
	}
	/*
	Use		: Redirect On Applocation
	Date	: 26 june 2022
	Author	: Shubham
	*/
	public function checkApplication(Request $request)
	{	
		$browser = $request->header('User-Agent');
		if (str_contains(strtolower($browser), 'mac os')) { 
			return Redirect::to(IOS_URL);
		} else {
			return Redirect::to(ANDROID_URL);
		}
	}

	/*
	Use		: Redirect On Applocation
	Date	: 26 june 2022
	Author	: Shubham
	*/
	public function checkLink(Request $request,$referenceno=0)
	{
		$vendor_id = 0;
		$reference_no 		= decode($referenceno);
		$countrys   		= CountryMaster::getAll();
		$vendor_data		= VendorMaster::where('reference_no',$reference_no)->first();
		$send_link_at 		= (isset($vendor_data->send_link_at) && (!empty($vendor_data->send_link_at)) ? $vendor_data->send_link_at : "");
		$expire_time 		= (!empty($send_link_at) ? date('Y-m-d H:i:s',strtotime($send_link_at. " + 24 hours")) : "");
		$current_date_time 	= CURRENTDATETIME();
		$vendor_company_id 	= (isset($vendor_data->company_id) && (!empty($vendor_data->company_id)) ? $vendor_data->company_id : 0);
		$request->request->add(['company_id'=>$vendor_company_id]);
		if(!empty($reference_no)){
			$vendor     	= VendorMaster::getById($request,$reference_no);
		} else {
			$vendor 		= new VendorMaster;
		}
		$accountList		= CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
		$vendorBranch 		= VendorBranches::where("vendor_id",$vendor_id)->where('is_head_qtr',1)->first();
		$msmeTypeList 		= CompanyParameter::getParameterList(MSME_TYPE_PARAMETER,'para_id');
		if(!empty($reference_no)) {
			return view('company::vendor.register', compact('countrys','vendor', 'accountList','msmeTypeList','vendorBranch'));
		} else {
			return view('company::vendor.register', compact('countrys','vendor', 'accountList','msmeTypeList','vendorBranch'));
		}
	}

	/*
	Use 	: User export excel
	Date 	: 16 Dec 2022
	Author 	: Arun
	*/
	public function export(Request $request)
	{
		try {		
			$request->request->add(['export' => 1]);
			$data = CompanyUser::ListCompanyUser($request);
			$myFile 		= view('company::export.user-export')->with('data', $data);
			$filename 		= 'Company-User-Details-'.date('Y-m-d').'.xls';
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

	/**
	* Function Name : SendPushNotification
	* @param $userid
	* @return $string
	* @author Kalpak Prajapati
	* @since 2023-04-21
	*/
	public static function SendPushNotification(Request $request,$userid="")
	{
		$NotificationResponse = CompanyUser::SendPushNotification($userid);
		if ($NotificationResponse['type'] == "success") {
			return sendResponse($NotificationResponse,$NotificationResponse['message']);
		} else {
			return sendError($NotificationResponse,$NotificationResponse['message'],INTERNAL_SERVER_ERROR);
		}
	}

	/*
    Use     : auto Complate Company Email
    Date    : 11 May 2023
    Author  : Arun
    */
    public static function autoComplateUserEmail(Request $request)
    {
        $result = [];
        $data   = CompanyUser::autoComplateUserEmail($request);
        if(!empty($data)) {
            $result = response()->json($data);                  
        }
        return $result;
    }
    /*
    Use     : auto Complate Department User
    Date    : 18 Oct 2023
    Author  : Arun
    */
    public static function autoComplateDepartmentUser(Request $request)
    {
        $result = [];
        $user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
        $user_id        = $user->companyuserid;
        $department_id 	= CompanyUser::where('companyuserid',$user_id)->value('department_id');
        $request->request->add(['department_id' => $department_id]);
        $data   		= CompanyUser::autoComplateUserEmail($request);
        if(!empty($data)) {
            $result = response()->json($data);                  
        }
        return $result;
    }

    /*
    Use     : User Enable Pettycase
    Date    : 12/07/2023
    Author  : Hardik
    */
    public function enablePettycash(VendorPettyCashRequest $request) 
	{
		$data = CompanyUser::enablePettycash($request);

		$message = ($request->pettycash_enable==1)?'Enabled Successfully!!!':'Disabled Successfully!!!';
		return sendResponse('success',$message);
	}

	/*
    Use     : Check Pettycase Accountno
    Date    : 14/07/2023
    Author  : Hardik
    */
	public function checkPettycashAccountno(Request $request) 
	{
		$count = CompanyUser::where("account_no",$request->account_no)->where('companyuserid','!=',$request->user_id)->count();
		return $count;
	}

	/*
    Use     : Pettycash List
    Date    : 18/07/23
    Author  : Hardik
    */
    public function pettycash(Request $request,$expense_id=null) 
    {
        $user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
        $user_id        = $user->companyuserid;
        $pettycash_enable = $user->pettycash_enable;
        $expense_id 	= (!empty($expense_id))?decode($expense_id):'';
        $user_type 		= COMPANY_USER_TYPE;
        $expenses 		= 	ExpenseMaster::get();
        if($request->ajax()) {
            $data = PettycashMaster::ListPettycash($request,$user_id);

            return  DataTables::of($data)
            ->addIndexColumn('id')
            ->addColumn('identification_no',function($row) {
            	$routePettycashViewDetail = route("company.user.pettycash.detail.view", ["id"=>encode($row->id)]);
				$linktext = '<div class="tooltips"><a data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-id="'.$row->id.'" data-url="'.$routePettycashViewDetail.'" data-title="Identification No # '.$row->identification_no.'"><b class="text-sm">'.$row->identification_no.'</b></a></div>';
				return $linktext;
            })->addColumn('action',function($row) use ($user_id,$pettycash_enable) {
            	$link = '';
            	if(($row->status==0 || $row->status==2) && $user_id==$row->created_by && $pettycash_enable==1) {
            		$link .= '<a href="javascript:;" class="btn btn-icon btn-xs p-0 btn-edit btn-link"><i class="fa fa-edit fa-1_3x" onclick="return editPettycase('.$row->id.')"></i></a>';
            	}
            	$route = route("company.user.pettycash.detail", ["id"=>encode($row->id)]);
                $link .= '<a href="'.$route.'" target="_blank" class="pandding-approval point-cursor btn-link" data-title="Approve Pettycash" data-toggle="tooltip" title="View"><i class="fa fa-eye fa-1_3x"></i></span>';
                return $link;
            })->addColumn('accounting_done',function($row){
                $accounting_status = $row->accounting_done;
                if ($accounting_status=='1') {
                    return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Approved">A</span>';
                } else if($accounting_status=='2') {
                    return '<span class="badge badge-glow bg-danger" data-toggle="tooltip"  title="Reject">R</span>';
                } else {
                	return '<span class="badge badge-glow bg-primary" data-toggle="tooltip"  title="Pending">P</span>';
                }
            })->addColumn('start_date',function($row){
                $start_date = $row->start_date;
                return date('Y-m-d', strtotime($start_date));
            })->addColumn('end_date',function($row){
                $end_date = $row->end_date;
                return date('Y-m-d', strtotime($end_date));
            })->addColumn('status',function($row){
                $status = $row->status;
                if ($status=='1') {
                    return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Approved">A</span>';
                } else if($status=='2') {
                    return '<span class="badge badge-glow bg-danger" data-toggle="tooltip"  title="Reject">R</span>';
                } else if($status=='4') {
                	return "<span class='badge badge-glow bg-info' data-toggle='tooltip' title='Checked'>CK</span>";
                } else if($status=='5') {
                	return "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Verified'>V</span>";
                } else {
                	return '<span class="badge badge-glow bg-primary" data-toggle="tooltip"  title="Pending">P</span>';
                }
            })
            ->rawColumns(['status','action','accounting_done','start_date','end_date','identification_no'])
        	->make(true);   
        }
        $users   		= 	CompanyUser::get()->toArray();
        return view('company::user.pettycash-list', compact('users','expenses'));
    }

    /*
    Use     : Expense List
    Date    : 18/07/23
    Author  : Hardik
    */
    public function pettyCashDetailsById(Request $request, $expense_id="") 
    {
    	$data 			= $request->all();
        $user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
        $user_id        = $user->companyuserid;
        $view 			= 1;
        $expense_id 	= (!empty($expense_id))?decode($expense_id):$data['id'];
        if($request->ajax()) {
        	$data = PettyCashMaster::GetPettyCashDetailByID($user,$expense_id,1);
        	return $data;
        }
        if(!empty($expense_id)) {
        	$data = PettyCashMaster::GetPettyCashDetailByID($user,$expense_id);
            return view('company::user.pettycash-detail', compact('data','view'));
        }
    }

    /*
    Use     : pettyCashDetailsView
    Date    : 07/08/23
    Author  : Hardik
    */
    public function pettyCashDetailsView($expense_id="") 
    {
        $user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
        $user_id        = $user->companyuserid;
        $expense_id 	= (!empty($expense_id))?decode($expense_id):$data['id'];
        $data = PettyCashMaster::GetPettyCashDetailByID($user,$expense_id);
        return view('company::user.pettycash-detail-view', compact('data'));
    }

    /*
    Use     : Get Current Pettycash Status
    Date    : 21/07/23
    Author  : Hardik
    */
    public function updatePettycashStatus(Request $request)
    {
        $data   		= PettycashMaster::PettycashStatus($request);
        return sendResponse($data, $data->success_message);
    }

    /*
    Use     : Delete Expense
    Date    : 04/08/23
    Author  : Hardik
    */
    public function deleteExpense(Request $request)
    {
    	$id 			= $request->id;
        $data   		= PettycashDetailMaster::deleteExpense($id);
        return sendResponse($data, 'Pettycash Expense Deleted Successfully');
    }
	/*
    Use     : User Active/Inactive
    Date    : 17/11/25
    Author  : Nishit
    */

	public function toggleActive(Request $request)
	{
		
		$user_type          		= COMPANY_USER_TYPE;
		$user_id_data 	= UserIdByUserType($user_type);
		$user_name_data	= UserNameByUserType($user_type);

		$user = CompanyUser::findOrFail($request->id);
		$user->status = $request->status;
		$user->save();

		SaveCompanyActionLog((new CompanyLog)->actionCompanyUserUpdate, $request->id, $request->remark, "company_user", $user_id_data, $user_name_data);

		return response()->json(['message' => 'User  status updated successfully']);
	}
}