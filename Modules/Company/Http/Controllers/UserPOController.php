<?php

namespace Modules\Company\Http\Controllers;

use App\Models\MediaMaster;
use App\Models\PushNotification;
use App\Models\PushNotificationAction;
use App\Services\getOAuthAccessToken;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Company\Entities\VendorItem;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\PoGrnMaster;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorPOItem;
use Modules\Company\Entities\PoItemAmend;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\QuotationMaster;
use Modules\Company\Entities\QuotationItemDetail;
use Modules\Company\Entities\CompanyParameter;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\CompanyTransaction;
use Modules\Company\Entities\AccountingExportSheetMaster;
use Modules\Company\Entities\AccountingExportSheetDetailMaster;
use Modules\Company\Entities\CompanyProjects;
use Modules\Company\Http\Requests\UserPORequest;
use Modules\Company\Http\Requests\QuotationUserPORequest;
use Modules\Company\Http\Requests\VendorPOApproveRequest;
use Modules\Company\Http\Requests\POMaterialReceivedRequest;
use Modules\Company\Http\Requests\POCloseRequest;
use Yajra\DataTables\Facades\DataTables;
use Redirect;
use DB;
use Illuminate\Support\Facades\Validator;
use Modules\Company\Entities\VendorAcknowledgementRequest;
class UserPOController extends Controller
{
	protected $getOAuthAccessToken;
	public function __construct(getOAuthAccessToken $getOAuthAccessToken)
	{
		$this->getOAuthAccessToken = $getOAuthAccessToken;
	}

	/*
	Use 	: view of show PO
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function index(Request $request, $status = null, $location = null, $action_by_me = "")
	{
		$is_approval 	= (!empty($status)) ? decode($status) : '';
		$location 		= (!empty($location)) ? decode($location) : '';
		$action_by_me 	= (!empty($action_by_me)) ? decode($action_by_me) : "";
		$company_id     = Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		if (!empty($action_by_me)) {
			$is_approval 	= -1;
		}
		$userBranch	= '';
		if (!empty($location)) {
			$UserBranches	=	getLocationsWithName(array($location));
			$userBranch	= $UserBranches[0]['ho_name'];
		}

		$costTypeList		= CompanyParameter::getParameterList(COST_TYPE_PARAMETER, 'para_id');
		$CompanyProjects	= CompanyProjects::getCompanyProjectDropdown($company_id);
		if ($request->ajax()) {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;
			$request->request->add(['user' => $user]);
			$data 			= VendorPO::poListWeb($request, $user_type, $user_id);
			return $data;
		}
		
		return view('company::po.index', ["CostTypeList" => $costTypeList, "is_approval" => $is_approval, "location" => $location, "userBranch" => $userBranch, "action_by_me" => $action_by_me, "CompanyProjects" => $CompanyProjects]);
	}

	/*
	Use 	: view of PO Create
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function create(Request $request)
	{
		$CostTypeList	= CompanyParameter::getParameterList(COST_TYPE_PARAMETER, 'para_id');
		$user_type			= Auth::guard(COMPANY_GUARD_WEB)->user()->user_type;
		$company_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$POLabourRight 		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOLabourRight, true, 0, $user_type) == PERMISSION_ACCESS_CODE) ? true : false;
		$request->request->add(['is_approval' => 1, 'status' => 1, 'is_active' => 1]);
		$VendorData 		= VendorMaster::getAll($request);
		$CompnyBranchData 	= CompanyBranch::getAll($request);
		$VendorBranchData 	= VendorBranches::getAll($request);
		$AdvanceType 		= CompanyParameter::getParameterList(ADVANCE_TYPE_PARAMETER, 'para_id');
		$UOMList			= CompanyParameter::getParameterList(UOM_PARAMETER, 'para_id');
		$businessSegments	= CompanyParameter::getParameterList(BUSINESS_SEGMENT, 'para_sort_order');
		$currencyList		= CompanyParameter::getParameterList(CURRENCY_PARAMETER, 'para_sort_order');
		$CompanyProjects	= CompanyProjects::getCompanyProjectDropdown($company_id);
		return view('company::po.create', [
			'CostTypeList' 		=> $CostTypeList,
			'VendorData' 		=> $VendorData,
			'CompnyBranchData' 	=> $CompnyBranchData,
			'VendorBranchData' 	=> $VendorBranchData,
			'AdvanceType' 		=> $AdvanceType,
			'UOMList' 			=> $UOMList,
			'POLabourRight'		=> $POLabourRight,
			"businessSegments" 	=> $businessSegments,
			"currencyList" 		=> $currencyList,
			"CompanyProjects" 	=> $CompanyProjects
		]);
	}

	/*
	Use 	: po export excel
	Date 	: 27 May 2022
	Author 	: Shivam
	*/
	public function getPOExport(Request $request)
	{
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;
			$request->request->add(['user' => $user, 'export' => '1']);

			$po_number		= (isset($request->po_number) && (!empty($request->po_number)) ? $request->po_number : "");
			$vendor_code 	= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : "");
			$keyword 		= (isset($request->keyword) && (!empty($request->keyword)) ? $request->keyword : "");
			$stage_name 	= (isset($request->stage_name) && (!empty($request->stage_name)) ? $request->stage_name : "");
			$is_approval 	= (isset($request->is_approval) && (!empty($request->is_approval)) ? $request->is_approval : "");
			$start_date 	= (isset($request->start_date) && (!empty($request->start_date)) ? $request->start_date : "");
			$end_date 		= (isset($request->end_date) && (!empty($request->end_date)) ? $request->end_date : "");

			$data 			= VendorPO::export_po_list($request, $user_type, $user_id);
			$myFile 		= view('company::export.po-export')->with('data', $data);
			$filename 		= 'Po-' . date('Y-m-d') . '.xls';
			$response 		=  array(
				'name' => $filename, //no extention needed
				'file' => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64," . base64_encode($myFile) //mime type of used format
			);
			return $response;
		} catch (\Exception $e) {
			\Log::info($e->getMessage() . " line" . $e->getLine() . " " . $e->getFile());
			return sendError($e->getMessage(), [], INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: view of PO show
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function show($id)
	{
		return view('company::show');
	}

	/*
	Use 	: view of PO edit
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function edit(Request $request, $id)
	{
		$id					= decode($id);
		$user_type 			= COMPANY_USER_TYPE;
		$user_id 			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 				= Auth::guard(COMPANY_GUARD_WEB)->user();
		$request->merge(['po_id' => $id, 'web' => 1, "user" => $user]);
		$po					= VendorPO::getById($request, $user_type, $user_id, $id, true);
		$vendor_id 			= (isset($po->vendor_id) && (!empty($po->vendor_id)) ? $po->vendor_id : 0);
		$vendor				= VendorMaster::getById($request, $vendor_id);
		$items				= VendorItem::get();
		$CostTypeList		= CompanyParameter::getParameterList(COST_TYPE_PARAMETER, 'para_id');
		$request->request->add(['is_approval' => 1, 'status' => 1, 'is_active' => 1]);
		$VendorData 		= VendorMaster::getAll($request);
		$CompnyBranchData 	= CompanyBranch::getAll($request);
		$VendorBranchData 	= VendorBranches::getAll($request);
		$AdvanceType 		= CompanyParameter::getParameterList(ADVANCE_TYPE_PARAMETER, 'para_id');
		$UOMList			= CompanyParameter::getParameterList(UOM_PARAMETER, 'para_id');
		$businessSegments	= CompanyParameter::getParameterList(BUSINESS_SEGMENT, 'para_sort_order');
		$currencyList		= CompanyParameter::getParameterList(CURRENCY_PARAMETER, 'para_sort_order');
		$CompanyProjects	= CompanyProjects::getCompanyProjectDropdown($user->company_id);
		$POLabourRight 		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOLabourRight, true, 0, $user->user_type) == PERMISSION_ACCESS_CODE) ? true : false;
		$amendItemCount 	= VendorPOItem::where('po_id', $id)->where('amend_flag', 1)->where('amemded_id', '>', 0)->count();
		if ($amendItemCount > 0) {
			return view('company::po.amend', [
				'CostTypeList' 		=> $CostTypeList,
				'CompnyBranchData' 	=> $CompnyBranchData,
				'VendorBranchData' 	=> $VendorBranchData,
				'vendor' 			=> $vendor,
				'items'				=> $items,
				'po' 				=> $po,
				'AdvanceType' 		=> $AdvanceType,
				'UOMList' 			=> $UOMList,
				'amendeditFlag'		=> $amendItemCount,
				'CompanyProjects'	=> $CompanyProjects
			]);
		}
		return view('company::po.edit', [
			'CostTypeList' 		=> $CostTypeList,
			'VendorData' 		=> $VendorData,
			'CompnyBranchData' 	=> $CompnyBranchData,
			'VendorBranchData' 	=> $VendorBranchData,
			'vendor' 			=> $vendor,
			'items'				=> $items,
			'po' 				=> $po,
			'AdvanceType' 		=> $AdvanceType,
			'UOMList' 			=> $UOMList,
			'POLabourRight'		=> $POLabourRight,
			"businessSegments" 	=> $businessSegments,
			"currencyList" 		=> $currencyList,
			"vendor_id" 		=> $vendor_id,
			"CompanyProjects" 	=> $CompanyProjects
		]);
	}

	/*
	Use 	: view of PO edit
	Date 	: 19 Sep 2022
	Author 	: Arun
	*/
	public function amend(Request $request, $id)
	{
		$id					= decode($id);
		$user_type 			= COMPANY_USER_TYPE;
		$user_id 			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 				= Auth::guard(COMPANY_GUARD_WEB)->user();
		$request->merge(['po_id' => $id, 'web' => 1, "user" => $user]);
		$po					= VendorPO::getById($request, $user_type, $user_id, $id, true);
		$vendor_id 			= (isset($po->vendor_id) && (!empty($po->vendor_id)) ? $po->vendor_id : 0);
		$vendor				= VendorMaster::getById($request, $vendor_id);
		$items				= VendorItem::get();
		$CostTypeList		= CompanyParameter::getParameterList(COST_TYPE_PARAMETER, 'para_id');
		$request->request->add(['is_approval' => 1, 'status' => 1, 'is_active' => 1]);
		$CompnyBranchData 	= CompanyBranch::getAll($request);
		$VendorBranchData 	= VendorBranches::getAll($request);
		$AdvanceType 		= CompanyParameter::getParameterList(ADVANCE_TYPE_PARAMETER, 'para_id');
		$UOMList			= CompanyParameter::getParameterList(UOM_PARAMETER, 'para_id');
		return view('company::po.amend', [
			'CostTypeList' 		=> $CostTypeList,
			'CompnyBranchData' 	=> $CompnyBranchData,
			'VendorBranchData' 	=> $VendorBranchData,
			'vendor' 			=> $vendor,
			'items'				=> $items,
			'po' 				=> $po,
			'AdvanceType' 		=> $AdvanceType,
			'UOMList' 			=> $UOMList,
		]);
	}

	/*
	Use 	: PO update
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function POUpdate(UserPORequest $request)
	{
		try {
			$po_id			= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$user_type 		= COMPANY_USER_TYPE;
			$branch_type 	= COMPANY_USER_TYPE;
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$file 			= (isset($request->file) && (!empty($request->file)) ? $request->file : []);
			$file_count 	= (!empty($file)) ? count($file) : 0;
			$request->request->add([
				"user_type" 	=> $user_type,
				"branch_type" 	=> $branch_type,
				"user_id" 		=> $user_id,
				"web"			=> 1,
				"file_count" 	=> $file_count
			]);
			$data['id']		= VendorPO::po_create($request, $vendor_id, $po_id);
			$data['url']	= route('company.po.index');
			return sendResponse($data, "PO Updated successfully");
		} catch (\Exception $e) {
			\Log::info($e->getMessage() . " line" . $e->getLine() . " " . $e->getFile());
			return sendError($e->getMessage(), [], INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: PO amend items
	Date 	: 20 sep 2022
	Author 	: Arun
	*/
	public function POAmend(Request $request)
	{
		try {
			$po_id			= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$user_type 		= COMPANY_USER_TYPE;
			$branch_type 	= COMPANY_USER_TYPE;
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$file 			= (isset($request->file) && (!empty($request->file)) ? $request->file : []);
			$file_count 	= (!empty($file)) ? count($file) : 0;
			$request->request->add([
				"user_type" 	=> $user_type,
				"branch_type" 	=> $branch_type,
				"user_id" 		=> $user_id,
				"web"			=> 1,
				"file_count" 	=> $file_count
			]);
			if (!empty($vendor_id)) {
				$vendor_data = VendorMaster::where('id', $vendor_id)->first();
			}
			$vendor_gst_registerd 	= (isset($vendor_data->gst_registerd) && (!empty($vendor_data->gst_registerd)) ? $vendor_data->gst_registerd : 0);
			$data['id']				= VendorPOItem::item_amend($request, $po_id, $vendor_id, $vendor_gst_registerd);
			$data['url']			= route('company.po.index');
			return sendResponse($data, "PO Amended successfully");
		} catch (\Exception $e) {
			\Log::info($e->getMessage() . " line" . $e->getLine() . " " . $e->getFile());
			return sendError($e->getMessage(), [], INTERNAL_SERVER_ERROR);
		}
	}


	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function POCreate(UserPORequest $request)
	{
		try {
			$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$file 			= (isset($request->file) && (!empty($request->file)) ? $request->file : []);
			$user_type 		= COMPANY_USER_TYPE;
			$branch_type 	= COMPANY_USER_TYPE;
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$file 			= (isset($request->file) && (!empty($request->file)) ? $request->file : []);
			$file_count 	= (!empty($file)) ? count($file) : 0;
			$request->request->add([
				"user_type" 	=> $user_type,
				"branch_type" 	=> $branch_type,
				"user_id" 		=> $user_id,
				'web' 			=> 1,
				"file_count" 	=> $file_count
			]);
			$data['id']		= VendorPO::po_create($request, $vendor_id);
			$data['url']	= route('company.po.index');
			return sendResponse($data, trans('message.PO_CREATED'));
		} catch (\Exception $e) {
			\Log::info($e->getMessage() . " line" . $e->getLine() . " " . $e->getFile());
			return sendError($e->getMessage(), [], INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: PO Approve
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function poApprove(VendorPOApproveRequest $request)
	{
		try {
			$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? decode($request->po_id) : 0);
			$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$approve_flag 	= (isset($request->approve_flag) && (!empty($request->approve_flag)) ? $request->approve_flag : 0);
			$ho_approve_flag 	= (isset($request->ho_approve_flag) && (!empty($request->ho_approve_flag)) ? $request->ho_approve_flag : 0);
			$verify_flag 	= (isset($request->verify_flag) && (!empty($request->verify_flag)) ? $request->verify_flag : 0);
			$checked_flag 	= (isset($request->checked_flag) && (!empty($request->checked_flag)) ? $request->checked_flag : 0);
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$group_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->user_type;
			$user_type 		= COMPANY_USER_TYPE;
			$data 			= VendorPO::approvePO($request, $po_id, $user_id, $user_type, $group_id);
			if ($data > 0) {
				if ($approve_flag == 1) {
					$msg 	=  ($status == 1) ? trans('message.APPROVED', array("name" => PO)) : trans('message.REJECTED', array("name" => PO));
				} else if ($ho_approve_flag == 1) {
					$msg 	=  ($status == 1) ? trans('message.APPROVED', array("name" => PO)) : trans('message.REJECTED', array("name" => PO));
				} else if ($verify_flag == 1) {
					$msg 	=  ($status == 1) ? trans('message.VERIFIED', array("name" => PO)) : trans('message.NOT_VERIFIED', array("name" => PO));
				} else if ($checked_flag == 1) {
					$msg 	=  ($status == 1) ? trans('message.CHECKED', array("name" => PO)) : trans('message.NOT_CHECKED', array("name" => PO));
				}
				return sendResponse($data, $msg, SUCCESS);
			} else {
				return sendResponse($data, trans('message.RECORD_NOT_FOUND', array("name" => PO)), ERROR_STATUS);
			}
		} catch (\Exception $e) {
			\Log::info($e->getMessage() . " line" . $e->getLine() . " " . $e->getFile());
			return sendError($e->getMessage(), [], INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: get by id po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function getByIdPO(Request $request)
	{
		try {
			$user_type 		= COMPANY_USER_TYPE;
			$user			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? decode($request->po_id) : 0);
			$request->request->add(['user' => $user, 'is_approval' => "-1"]);

			if (isset($request->user_id) && !empty($request->user_id)) {
				$user->companyuserid = $request->user_id;
				$request->request->add(['po_number' => $request->invoice_po, 'assign' => 1]);
				$data 		= VendorPO::po_list($request, $user_type, $user->companyuserid);
				return sendResponse($data, "PO fetch successfully");
			}

			$data 			= VendorPO::getById($request, $user_type, $user->companyuserid, $po_id);
			$data["id_enc"] = (isset($data->id) && !empty($data->id)) ? encode($data->id) : 0;
			return sendResponse($data, "PO fetch successfully");
		} catch (\Exception $e) {
			return sendError($e->getMessage(), [], INTERNAL_SERVER_ERROR);
		}
	}

	/*
	USe 	: po create from quotation
	Date 	: 07 May 2022
	Author 	: Hasmukhi
	*/
	public function GetItemDataFromQuotation(QuotationUserPORequest $request)
	{
		$result 		= (isset($request->post_arr) && (!empty($request->post_arr)) ? $request->post_arr : "");
		//dd(encode(urlencode(serialize($item))));
		try {
			foreach ($result as $key => $value) {
				$vendor_id 			= (isset($value["vendor_id"]) && (!empty($value["vendor_id"])) ? $value["vendor_id"] : 0);
				$requisition_id 	= (isset($value["requisition_id"]) && (!empty($value["requisition_id"])) ? decode($value["requisition_id"]) : 0);
				$vendor_branch_id 	= (isset($value["vendor_branch_id"]) && (!empty($value["vendor_branch_id"])) ? $value["vendor_branch_id"] : 0);
				$quotation_id 		= (isset($value["quotation_id"]) && (!empty($value["quotation_id"])) ? $value["quotation_id"] : 0);
				$branch_id 			= (isset($value["branch_id"]) && (!empty($value["branch_id"])) ? $value["branch_id"] : 0);
				$item 				= (isset($value["item"]) && (!empty($value["item"])) ? $value["item"] : 0);
				$user_type 			= COMPANY_USER_TYPE;
				$branch_type 		= COMPANY_USER_TYPE;
				$user_id 			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
				$data 				= [
					"user_type" 			=> $user_type,
					"branch_type" 		=> $branch_type,
					"user_id" 			=> $user_id,
					"vendor_id" 		=> $vendor_id,
					"vendor_branch_id" 	=> $vendor_branch_id,
					"quotation_id" 		=> $quotation_id,
					"item" 				=> $item,
					"branch_id" 		=> $branch_id
				];

				//$request->request->add(['quotation_id' => $quotation_id,"web" => 1]);
				$url 				= route("company.po.generate", [
					'vendor_id'		=> encode($vendor_id),
					'quotation_id' 	=> encode($quotation_id),
					'item' 			=> urlencode(serialize($item)),
				]);
				return sendResponse(['data' => $data, 'url' => $url], "", $url);
			}
		} catch (\Exception $e) {
			\Log::info($e->getMessage() . " line" . $e->getLine() . " " . $e->getFile());
			return sendError($e->getMessage(), [], INTERNAL_SERVER_ERROR);
		}
	}

	/*
	USe 	: unique array
	Date 	: 08 May 2022
	Author 	: Hasmukhi
	*/
	public function super_unique($array)
	{
		$unique_array = [];
		foreach ($array as $element) {
			foreach ($element as $ele) {
				$hash = $ele["vendor_id"];
				$unique_array[$hash] = $ele;
			}
		}
		$result = array_values($unique_array);
		return $result;
	}

	/*
	Use 	: view quotation details
	Date 	: 14 May 2022
	Author 	: Hasmukhi
	*/
	public function viewsPO(Request $request, $po_id = 0)
	{
		$company_id		= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user			= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 		= COMPANY_USER_TYPE;
		$decode_po_id 	= decode($po_id);
		$request->request->add(['po_id' => $decode_po_id, "web" => 1, 'user' => $user, 'is_approval' => "-1"]);
		$poDetail 		= VendorPO::getById($request, $user_type, $userid, $decode_po_id, 1);
		return view('company::po.po-view', ["data" => $poDetail, "user_type" => $user_type]);
	}

	/*
	Use 	: PO Approve
	Date 	: 23 Feb 2022
	Author 	: Hasmukhi
	*/
	public function POClose(POCloseRequest $request)
	{
		try {
			$po_id 		= (isset($request->po_id) && (!empty($request->po_id)) ? decode($request->po_id) : 0);
			$status 	= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 	= COMPANY_USER_TYPE;
			$request->merge(['user_type' => $user_type, 'user_id' => $user_id]);
			$data 		= VendorPO::POClose($request, $po_id);
			if ($data > 0) {
				$msg 	=  ($status == 1) ? trans('message.CLOSED', array("name" => PO)) : trans('message.NOT_CLOSED', array("name" => PO));
				return sendResponse($data, $msg, SUCCESS);
			} else {
				return sendResponse($data, trans('message.RECORD_NOT_FOUND', array("name" => PO)), ERROR_STATUS);
			}
		} catch (\Exception $e) {
			\Log::info($e->getMessage() . " line" . $e->getLine() . " " . $e->getFile());
			return sendError($e->getMessage(), [], INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: PO Create view from quotation
	Date 	: #0 May 2022
	Author 	: Hasmukhi
	*/
	public function PODataTransfer(Request $request, $vendor_id = 0, $quotation_id = 0, $item = "")
	{
		/*$QuotationData	= Session()->get('QUOTATION_DATA');
		$QuotationItemData 	= Session()->get('QUOTATION_ITEM_DATA');*/
		$vendor_id 			= (isset($vendor_id) && (!empty($vendor_id)) ? decode($vendor_id) : 0);
		$quotation_id 		= (isset($quotation_id) && (!empty($quotation_id)) ? decode($quotation_id) : 0);
		$item 				= unserialize(urldecode(str_replace("@", "", $item)));
		$request->request->add(['quotation_id' => $quotation_id, "web" => 1, 'vendor_id' => $vendor_id]);
		$QuotationData 		= QuotationMaster::getQuotationDetails($request);
		foreach ($item as $i_key => $i_value) {
			$QuotationItemData	= [];
			$request->request->add(['item_id' => $i_value["item_id"]]);
			$QuotationItem[$i_key] 	= QuotationItemDetail::quotationItemList($request, $quotation_id);
			array_push($QuotationItemData, $QuotationItem);
			array_merge($QuotationItemData);
		}

		$CostTypeList		= CompanyParameter::getParameterList(COST_TYPE_PARAMETER, 'para_id');
		$AdvanceType 		= CompanyParameter::getParameterList(ADVANCE_TYPE_PARAMETER, 'para_id');
		return view('company::po.quotation-po-create', [
			'QuotationData' 	=> $QuotationData,
			'QuotationItemData' => $QuotationItemData,
			'CostTypeList' 		=> $CostTypeList,
			"AdvanceType" 		=> $AdvanceType,
		]);
	}

	/*
	Use 	: PO Create view from quotation
	Date 	: #0 May 2022
	Author 	: Hasmukhi
	*/
	public function PODataTransferV2(Request $request)
	{

		$chkItem 			= (isset($request->chk) && (!empty($request->chk)) ? $request->chk : "");
		$vendor_id 			= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? decode($request->vendor_id) : "");
		$branch_id 			= (isset($request->branch_id) && (!empty($request->branch_id)) ? decode($request->branch_id) : "");
		$shipping_address_id = (isset($request->shipping_address_id) && (!empty($request->shipping_address_id)) ? decode($request->shipping_address_id) : "");
		$vendor_branch_id 	= (isset($request->vendor_branch_id) && (!empty($request->vendor_branch_id)) ? decode($request->vendor_branch_id) : "");
		$quotation_id 		= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? decode($request->quotation_id) : "");
		$user_type 			= COMPANY_USER_TYPE;
		$branch_type 		= COMPANY_USER_TYPE;
		$user_id 			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$file 				= (isset($request->file) && (!empty($request->file)) ? $request->file : []);
		$file_count 		= (!empty($file)) ? count($file) : 0;
		$item_data 	 		= [];
		$item 		 		= [];

		$request->request->add([
			"user_type" 		=> $user_type,
			"branch_type" 		=> $branch_type,
			"user_id" 			=> $user_id,
			'web' 				=> 1,
			"file_count" 		=> $file_count,
			// 'item' 				=> $item,
			'quotation_id' 		=> $quotation_id,
			'branch_id' 		=> $branch_id,
			'shipping_address_id' => $shipping_address_id,
			'vendor_id' 		=> $vendor_id,
			'vendor_branch_id' 	=> $vendor_branch_id
		]);
		$data['id']		= VendorPO::po_create($request, $vendor_id);
		return sendResponse($data, trans('message.PO_CREATED'), ERROR_STATUS);
	}

	/*
	Use 	: PO Material Received
	Date 	: 23 Feb 2022
	Author 	: Hasmukhi
	*/
	public function POMaterialReceived(POMaterialReceivedRequest $request)
	{
		try {
			$po_id 		= (isset($request->po_id) && (!empty($request->po_id)) ? decode($request->po_id) : 0);
			$status 	= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 	= COMPANY_USER_TYPE;
			$request->merge(['user_type' => $user_type, 'user_id' => $user_id]);
			$data 		= VendorPO::MaterialReceived($request, $po_id);
			if ($data > 0) {
				$msg 	=  ($status == 1) ? trans('message.MATERIAL_RECEIVED', array("name" => PO)) : trans('message.MATERIAL_RECEIVED', array("name" => PO));
				return sendResponse($data, $msg, SUCCESS);
			} else {
				return sendResponse($data, trans('mobile::message.RECORD_NOT_FOUND', array("name" => PO)), ERROR_STATUS);
			}
		} catch (\Exception $e) {
			\Log::info($e->getMessage() . " line" . $e->getLine() . " " . $e->getFile());
			return sendError($e->getMessage(), [], INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: PO Resolved
	Date 	: 24 May 2022
	Author 	: Hasmukhi
	*/
	public function resolvedGeneratedQuery(Request $request)
	{
		try {
			$po_id 		= (isset($request->po_id) && (!empty($request->po_id)) ? decode($request->po_id) : 0);
			$status 	= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 	= COMPANY_USER_TYPE;
			$request->merge(['user_type' => $user_type, 'user_id' => $user_id, "po_id" => $po_id]);
			$data 		= VendorPO::resolvedGeneratedQuery($request);
			if ($data > 0) {
				$msg 	=  ($status == 1) ? trans('message.RESOLVED') : trans('message.NOT_RESOLVED', array("name" => PO));
				return sendResponse($data, $msg, SUCCESS);
			} else {
				return sendResponse($data, trans('message.RECORD_NOT_FOUND'), ERROR_STATUS);
			}
		} catch (\Exception $e) {
			\Log::info($e->getMessage() . " line" . $e->getLine() . " " . $e->getFile());
			return sendError($e->getMessage(), [], INTERNAL_SERVER_ERROR);
		}
	}
	/*
	Use 	: PO Material Received
	Date 	: 23 Feb 2022
	Author 	: Shubham
	*/
	public function POMaterialShow(Request $request, $id = 0)
	{
		$company_id		= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user			= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 		= COMPANY_USER_TYPE;
		$decode_po_id 	= decode($id);
		$request->request->add(['po_id' => $decode_po_id, "web" => 1, 'user' => $user, 'is_approval' => "-1"]);
		$poDetail 		= VendorPO::getById($request, $user_type, $userid, $decode_po_id, 1);

		return view('company::po.material-receive-view', ["data" => $poDetail]);
	}

	/*
	Use 	: PO Material Received
	Date 	: 14 Sep 2022
	Author 	: Shubham
	*/
	public function POMaterialReceivedData(POMaterialReceivedRequest $request)
	{
		try {
			$po_id 		= (isset($request->po_id) && (!empty($request->po_id)) ? decode($request->po_id) : 0);
			$status 	= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 	= COMPANY_USER_TYPE;
			$request->merge(['user_type' => $user_type, 'user_id' => $user_id]);
			$data 		= PoGrnMaster::storeGRN($request, $po_id);
			if ($data > 0) {
				$msg 	=  ($status == 1) ? trans('message.MATERIAL_RECEIVED', array("name" => PO)) : trans('message.MATERIAL_RECEIVED', array("name" => PO));
				return sendResponse($data, $msg, SUCCESS);
			} else {
				return sendResponse($data, trans('mobile::message.RECORD_NOT_FOUND', array("name" => PO)), ERROR_STATUS);
			}
		} catch (\Exception $e) {
			\Log::info($e->getMessage() . " line" . $e->getLine() . " " . $e->getFile());
			return sendError($e->getMessage(), [], INTERNAL_SERVER_ERROR);
		}
	}
	/*
	Use		: grn view list
	Date	: 18 August 2022
	Author	: Shubham
	*/
	public function GrnDatalist(Request $request)
	{
		//try {
		$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 		= COMPANY_USER_TYPE;
		$data 			= PoGrnMaster::grnList($request, $user_type, $user_id);
		if ($request->ajax()) {
			return  DataTables::of($data)
				->addIndexColumn('id')
				->addColumn('status', function ($row) {
					if (!empty($row['status'])) {
						return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Active">A</span>';
					} else {
						return '<span class="badge badge-glow bg-danger" data-toggle="tooltip" title="Inactive">I</span>';
					}
				})->editColumn('po_number', function ($row) {
					$po_id = (isset($row['po_id']) && (!empty($row['po_id'])) ? encode($row['po_id']) : "");
					$po_number = (isset($row['po_number']) && (!empty($row['po_number'])) ? $row['po_number'] : "");

					$routeVendorPODetail 	=  route('company.users.po.view-po', ['id' => encode($po_id)]);
					$linktext = '<a title="View PO Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="' . $routeVendorPODetail . '"  data-title="' . __('company::vendor_po.po_no') . '# ' . $po_number . '"><b class="text-sm">' . $po_number . '</b></a>';
					return $linktext;
				})->editColumn('grn_code', function ($row) {
					$po_id = (isset($row['po_id']) && (!empty($row['po_id'])) ? encode($row['po_id']) : "");
					$id = (isset($row['id']) && (!empty($row['id'])) ? encode($row['id']) : "");
					$grn_code = (isset($row['grn_code']) && (!empty($row['grn_code'])) ? $row['grn_code'] : "");
					$routeVendorPODetail 	=  route('company.po.grn-item', ['po_id' => $po_id, 'grn_id' => $id]);
					$linktext1 = '<a title="View PO Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="viewmaterialDetails(this)" data-url="' . $routeVendorPODetail . '"  data-title="# ' . $grn_code . '"><b class="text-sm">' . $grn_code . '</b></a>';
					return $linktext1;
				})
				->rawColumns(['status', 'po_number', 'grn_code', 'action'])
				->make(true);
		}
		return view('company::po.grn-list');
		/*}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}*/
	}
	/*
	Use		: grn item view
	Date	: 18 August 2022
	Author	: Shubham
	*/
	public function POgrnItemShow(Request $request, $po_id = 0, $grn_id = 0)
	{
		$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 		= COMPANY_USER_TYPE;
		$po_id 			= (isset($po_id) && (!empty($po_id)) ? decode($po_id) : 0);
		$grn_id 		= (isset($grn_id) && (!empty($grn_id)) ? decode($grn_id) : 0);
		$request->merge(['po_id' => $po_id, 'grn_id' => $grn_id]);
		$data 			= PoGrnMaster::grnList($request, $user_type, $user_id);
		return view('company::po.material-item-view', ["data" => $data]);
	}

	/*
	Use 	: view of show PO
	Date 	: 22 Dec 2022
	Author 	: Arun
	*/
	public function advancePOList(Request $request)
	{
		$costTypeList = CompanyParameter::getParameterList(COST_TYPE_PARAMETER, 'para_id');
		if ($request->ajax()) {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;
			$request->request->add(['user' => $user]);
			$data 			= VendorPO::advancePOListWeb($request, $user_type, $user_id);
			return $data;
		}
		return view('company::po.advancePOList', ["CostTypeList" => $costTypeList]);
	}

	/*
	Use 	: Generate Payment Sheet from Invoice.
	Date 	: 21 Nov 2022
	Author 	: Arun
	*/
	public function GenerateAdvanceOnsSheet(Request $request)
	{
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 		= COMPANY_USER_TYPE;
			$po_id 	= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : "");
			$request->request->add(['web' => 1]);
			if (!empty($po_id) && count($po_id) > 0) {
				$data = VendorPO::paymentExportList($request, $user_type, $user_id, $po_id);

				$csv_filename 	= "payment_" . rand() . "_" . time() . ".csv";
				$fd 			= fopen($csv_filename, "w");
				$csvData 		= "Bank Name,Bank Account Number,IFSC ,Email,Date,Type,Document Number,Name,Account,Memo,Status,Amount,Due Amount,Due Date/Receive By,Days Open,Department,Class,Location,Internal ID,Remark";
				$csvData 		= "Reference No.,Invoice No.,Vendor Name,Date,Memo,Approval status,Next Approver,Vendor Invoice Date,Department,Class,Location,Place of Supply,	Next approval role,Category,Account,Amount,Memo,Department,Class,Location,INDIA TAX SECTION CODE,INDIA TAX HSN OR SAC CODE,INDIA TAX, NATURE";
				$file = storage_path('app/public/accounting_export/') . $csv_filename;
				$path = storage_path('app/public/accounting_export');
				if (!file_exists($path)) {
					mkdir($path, 0777, true);
				}

				if (!empty($data)) {
					$export_id 	= AccountingExportSheetMaster::AddAccountingExportSheetMaster("accounting_export", $csv_filename, $user_id);

					$i = 1;
					foreach ($data as $key => $value) {
						$branch 	= VendorBranches::find($value->vendor_branch_id);
						$state 		= (isset($branch->state_name) && !empty($branch->state_name)) ? $branch->state_name : "";
						$gst_code 	= \DB::table("state_master")->where("state_id", $branch->state_id)->value("gst_state_code_id");
						$state 		= (!empty($gst_code)) ? $gst_code . "-" . $state : $state;
						$status_name = $value->status;
						if ($status_name == 0) {
							$status = "Pending";
						}
						if ($status_name == 1) {
							$status = "Approve";
						}
						if ($status_name == 2) {
							$status = "Reject";
						}
						if ($status_name == 3) {
							$status = "Close";
						}
						if ($status_name == 4) {
							$status = "Check";
						}
						if ($status_name == 5) {
							$status = "Verify";
						}
						// $csvData .= "\n".$value->name_of_bank.",".$value->vendor_account_no.",".$value->ifsc_code.",".$value->email.",,Bill,".$value->invoice_no.",".$value->ons_code." ".$value->vendor_name.",132000 Trade Payable,,Open,".$value->net_amount.",".($value->net_amount - $value->advance_amount).",".$value->payment_date.",,".$value->net_suit_department.",".$value->net_suit_class.",".$value->location.",".$value->invoice_reference_no.",".$value->location.": ".$value->cost_type;

						$csvData .= "\n" . $i . "," . $value->po_number . "," . $value->vendor_code . " " . $value->vendor_name . "," . $value->invoice_date . ",," . $status . ", ," . $value->invoice_date . "," . $value->net_suit_department . "," . $value->net_suit_class . "," . $value->location . "," . $state . ",Administrator,," . $value->vendor_account_no . "," . $value->advance_amount . ",," . $value->net_suit_department . "," . $value->net_suit_class . "," . $value->location . ",,,Goods";

						if ($export_id > 0) {
							AccountingExportSheetDetailMaster::AddAccountingExportSheetDetailMaster($export_id, $value->po_number, 2, 0, $value->id, $value->advance_amount, $user_id);
							VendorPO::where('id', $value->id)->update(['is_advance_accounting' => 1, 'advance_accounting_at' => CURRENTDATETIME()]);
						}
						$i++;
					}
				}
				file_put_contents($file, $csvData);
			}

			$url = url("/") . "/storage/accounting_export/" . $csv_filename;
			$msg = "Success";
			return sendResponse($url, $msg, SUCCESS);
		} catch (\Exception $e) {
			\Log::info($e->getMessage() . " line" . $e->getLine() . " " . $e->getFile());
			return sendError($e->getMessage(), [], INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Update Po status to LR
	Date 	: 26 Dec 2022
	Author 	: Arun
	*/
	public function syncPoToLR(Request $request)
	{
		try {
			$po_id 		= (isset($request->po_id) && (!empty($request->po_id)) ? decode($request->po_id) : 0);
			$status 	= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 	= COMPANY_USER_TYPE;
			$request->merge(['user_type' => $user_type, 'user_id' => $user_id]);
			$data 		= VendorPO::updateLRStatus($request, $po_id);
			if ($data > 0) {
				return sendResponse($data, "Po Status Updated successfully.", SUCCESS);
			} else {
				return sendError('Failed to update PO status.', [], ERROR_STATUS);
			}
		} catch (\Exception $e) {
			return sendError($e->getMessage(), [], INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Check po for Same Item Exist
	Date 	: 03 Feb 2023
	Author 	: Arun
	*/
	public function checkExistItem(Request $request)
	{
		$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 		= COMPANY_USER_TYPE;
		$request->merge(["user_type" => $user_type]);
		$poData 		= array();
		if (!empty($request->itemArray)) {
			$poData 	= VendorPOItem::getExistItemCount($request);
		}
		return $poData;
	}

	/*
	Use 	: Get Amended Item detail
	Date 	: 16 May 2023
	Author 	: Arun
	*/
	public function poAmendDetail($po_id = 0)
	{
		$company_id		= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user			= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 		= COMPANY_USER_TYPE;
		$decode_po_id 	= decode($po_id);
		$ItemList 		= PoItemAmend::getAmendedItemList($user_type, $userid, $decode_po_id);
		return view('company::po.po-amend-view', ["ItemList" => $ItemList, "user_type" => $user_type]);
	}

	/**
	 *  @author Jaimin Parikh <jaimin.parikh@nepra.co.in>
	 *  @use    "To Send Push Notification to the users".
	 *  @param  \Illuminate\Http\Request $request
	 *  @return mixed|\Illuminate\Http\JsonResponse
	 */
	public function sendPushNotification($po_data_id = 0, $po_number = 0, $next_approver_name = "", $next_approver_id)
	{
		// $po_data_id				=	decode($po_data_id);
		// $po_number				=	decode($po_number);
		// $next_approver_name		=	decode($next_approver_name);
		$next_approver_id		=	decode($next_approver_id);
		// dd($po_data_id,$po_number,$next_approver_id,$next_approver_name);
		$accessToken 			= $this->getOAuthAccessToken->getAccessToken();
		$title 					= 	trans('message.NEW_PO_TITLE', ['NO' => $po_number]);
		$message 				= 	trans('message.NEW_PO_MESSAGE', ['NO' => $po_number, 'NAME' => $next_approver_name]);
		$notification_action_id = 	(new PushNotificationAction)->actionPOApprove;
		$customData 			= 	array("id" => $po_data_id, "status" => (string)$notification_action_id);
		PushNotification::sendPushNotificationToUser(0, (int)$next_approver_id, 0, 1, 0, $notification_action_id, "", $title, $message, $customData, "", 0, 0, $accessToken);
		return redirect('company/vendor/po');
	}

	/*
	Use 	: Change status
	Date 	: 13/12/2024
	Author 	: Nishit
	*/
	public function changeStatus(Request $request)
	{
		$company_id	= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 	= COMPANY_USER_TYPE;
		if ($request->id) {
			$vendor_id 	= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
		} else {
			$vendor_id 	= (isset($request->vendorId) && (!empty($request->vendorId)) ? $request->vendorId : 0);
		}

		$request->request->add(['user_type' => $user_type]);
		$vendor 	= VendorPo::ChangeStatus($request, $vendor_id);
		if ($vendor == Active) {
			return sendResponse($vendor, 'Vendor Marked as Active.');
		} else {
			return sendResponse($vendor, 'Vendor Marked as In-Active.');
		}
		return sendError('Error while changing vendor status.', $vendor);
	}


	/*
	Use 	: Po  Extend Day
	Date 	: 17/12/2024
	Author 	: Nishit
	*/
	public function extendDay(Request $request)
	{
		$user_type 	= COMPANY_USER_TYPE;
		if ($request->id) {
			$vendor_id 	= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
		}
		$request->request->add(['user_type' => $user_type]);
		$vendor 	= VendorPo::extendDay($request, $vendor_id);
		return sendResponse($vendor, 'Vendor Po Extend Day.');
	}


	/*
	Use 	: Change Open PO
	Date 	: 27/12/2024
	Author 	: Nishit
	*/
	public function openPo(Request $request)
	{
		$company_id	= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 	= COMPANY_USER_TYPE;
		if ($request->id) {
			$vendor_id 	= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
		} else {
			$vendor_id 	= (isset($request->vendorId) && (!empty($request->vendorId)) ? $request->vendorId : 0);
		}

		$request->request->add(['user_type' => $user_type]);
		$vendor 	= VendorPo::OpenPo($request, $vendor_id);
		if ($vendor == Active) {
			return sendResponse($vendor, 'Vendor Marked as Open PO Yes.');
		} else {
			return sendResponse($vendor, 'Vendor Marked as Open PO No.');
		}
		return sendError('Error while changing vendor status.', $vendor);
	}


	/*
	Use 	: Get Approve Po Api
	Date 	: 30/04/2025
	Author 	: Nishit
	*/
	public function getApprovePo(Request $request)
	{
		$data = DB::table('vendor_po')
			->select('id', 'po_number')
			->where('status', 1)
			->get();
		return sendResponse($data, 'Get Record Approve Po.');
	}

		public function requestPoAcknowledge(Request $request)
	{
		\DB::beginTransaction();

		$company_id		= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$poId 			= (isset($request->po_id) && (!empty($request->po_id)) ? decode($request->po_id) : 0);
		$vendorId 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? decode($request->vendor_id) : 0);

		$request->merge(['po_id' => $poId, 'vendor_id' => $vendorId]);

		// Validate Request
		$validator			= Validator::make($request->all(), [
			'po_id' => 'required|exists:vendor_po,id',
			'vendor_id' => 'required|exists:vendor_master,id',
		]);

		if($validator->fails()) {
			return sendError('Validation Error.', $validator->errors(), 401);
		}

		$data		= [];
		$mediaId 	= 0;
		if($request->hasFile('image')){
			$path		= 'acknowledgement';
			$mediaId 	= MediaMaster::ImageUploadNew($request, "image", $path, 0, $company_id);
		}

		$company_id	= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;

		// Prepare DTO
		$data = [
			"po_id" 			=> $poId,
			"vendor_id" 		=> $vendorId,
			"media_id" 			=> $mediaId,
			"created_by" 		=> $userid,
			"updated_by" 		=> $userid,
			"requested_by" 		=> $userid,
			"requested_at" 		=> now(),
			"requested_remarks"	=> $request->remarks ?? "",
			"company_id" 		=> $company_id
		];
		$vendor 	= VendorAcknowledgementRequest::createAcknowledgementRequest($data);
		\DB::commit();
		if($vendor === false) {
			return sendError('Error while creating vendor acknowledgement request.', $vendor);
		}
		return sendResponse($vendor, 'Acknowledgement request created successfully.');
	}


	public function getPoAcknowledgeDetails(Request $request){
		$decode_po_id 	= decode($request->po_id);
		$poDetail 		= VendorAcknowledgementRequest::getAcknowledgementRequestDetails($decode_po_id);
		return sendResponse($poDetail, 'PO details retrieved successfully.');
	}
	private function findAndValidateAcknowledgementRequest(int $id): VendorAcknowledgementRequest|JsonResponse
	{
		$requestRecord = VendorAcknowledgementRequest::find($id);

		if (!$requestRecord) {
			return sendError('Acknowledgement request not found.', [], 404);
		}

		if ($requestRecord->status != 0) {
			return sendError('Acknowledgement request already processed.', [], 400);
		}

		return $requestRecord;
	}

	public function approvePoAcknowledge(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'id' => 'required',
		]);

		if ($validator->fails()) {
			return sendError('Validation Error.', $validator->errors(), 401);
		}

		$requestRecord = $this->findAndValidateAcknowledgementRequest($request->id);
		if ($requestRecord instanceof JsonResponse) {
			return $requestRecord;
		}

		$userid = Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$data   = VendorAcknowledgementRequest::approveAcknowledgementRequest($request->id, $userid);

		if ($data === false) {
			return sendError('Error while approving PO acknowledgement request.', []);
		}

		return sendResponse($data, 'PO Acknowledgement approved successfully.');
	}

	public function rejectPoAcknowledge(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'id'      => 'required',
			'remarks' => 'required|string',
		]);

		if ($validator->fails()) {
			return sendError('Validation Error.', $validator->errors(), 401);
		}

		$requestRecord = $this->findAndValidateAcknowledgementRequest($request->id);
		if ($requestRecord instanceof JsonResponse) {
			return $requestRecord;
		}

		$userid = Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$data   = VendorAcknowledgementRequest::rejectAcknowledgementRequest($request->id, $request->remarks, $userid,$request->finalReject ?? false);

		if ($data === false) {
			return sendError('Error while rejecting PO acknowledgement request.', []);
		}

		return sendResponse($data, 'PO Acknowledgement rejected successfully.');
	}
}