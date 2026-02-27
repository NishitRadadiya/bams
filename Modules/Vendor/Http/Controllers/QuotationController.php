<?php

namespace Modules\Vendor\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\QuotationMaster;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\VendorItem;
use Modules\Company\Entities\QuotationItemDetail;
use Modules\Company\Http\Requests\QuotationRequest;
use Auth;
use DataTables;
use Modules\Company\Entities\CompanyParameter;

class QuotationController extends Controller
{
	/*
	Use 	: view of quotation list
	Date 	: 29 April 2022
	Author 	: Shubham
	*/
	public function quotationListView(Request $request)
	{
		return view('vendor::quotation.quotation-list');
	}

	/*
	Use 	: quotation list
	Date 	: 29 April 2022
	Author 	: Shubham
	*/
	public function getQuotationData(Request $request)
	{

		try {
			$userid			= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
			$user_type 		= VENDOR_TYPE;
			$quotation_id 	= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? $request->quotation_id : 0);
			$request->request->add(['web' => 1]);
			$data 			= QuotationMaster::getQuotationListWeb($request,$userid,$user_type);
			return $data;
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: view of quotation create
	Date 	: 29 April 2022
	Author 	: Hasmukhi
	*/
	public function quotationCreateView(Request $request,$requisition_id=0,$quotation_id=0)
	{

		$userid					= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
		$company_id 			= Auth::guard(VENDOR_GUARD_WEB)->user()->company_id;
		$user_type 				= VENDOR_TYPE;
		$decode_requisition_id 	= decode($requisition_id);
		$request->request->add(["requisition_id" => $decode_requisition_id,"web" => 1]);		
		$request->request->add(['vendor_id'=>$userid]);
		$vendor_branch 			= VendorBranches::getAll($request);
		$ItemData				= VendorItem::getAll($request, $userid);
		$dec_quotation_id 		= decode($quotation_id);
		$UOMList				= CompanyParameter::getParameterList(UOM_PARAMETER,'para_id');
		$quotation_expiry				= CompanyParameter::getParameterList(QUOTATION_EXPIRY_DAYS_PARAMETER);
		if(!empty($quotation_id)) {
			$request->request->add(["quotation_id" => $dec_quotation_id]);
			$requisition_data 	= RequisitionMaster::getRequisitionList($request,$userid,$user_type);
			$quotationData 		= QuotationMaster::getQuotationList($request,$userid,$user_type);
			//$quotationItemData= QuotationItemDetail::quotationItemList($request,$dec_quotation_id);
			return view('vendor::quotation.quotation-create',[	'requisition_id' 	=> $requisition_id,
																'RequisitionData'	=> $requisition_data,
																'VendorBranchData'	=> $vendor_branch,
																'company_id' 		=> $company_id,
																'ItemData' 			=> $ItemData,
																'quotation_id'		=> $quotation_id,
																'QuotationData' 	=> $quotationData,
																'vendor_id' 		=> $userid,
																'UOMList'			=> $UOMList,
																'quotation_expiry'	=> $quotation_expiry,
															]);
		} else {
			$requisition_data 	= RequisitionMaster::getRequisitionList($request,$userid,$user_type);
			return view('vendor::quotation.quotation-create',[	'requisition_id' 	=> $requisition_id,
																'RequisitionData'	=> $requisition_data,
																'VendorBranchData'	=> $vendor_branch,
																'company_id' 		=> $company_id,
																'ItemData' 			=> $ItemData,
																'quotation_id'		=> $quotation_id,
																'QuotationData' 	=> new QuotationMaster,
																'vendor_id' 		=> $userid,
																'UOMList' 			=> $UOMList,
																'quotation_expiry'	=> $quotation_expiry,
															]);
		}
	}

	/*
	Use 	: quotation store
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function saveQuotation(QuotationRequest $request)
	{
		try {
			$userid		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
			$company_id	= Auth::guard(VENDOR_GUARD_WEB)->user()->company_id;
			$user_type 	= VENDOR_TYPE;
			$quotation_id 	= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? decode($request->quotation_id) : 0);
			$requisition_id = (isset($request->requisition_id) && (!empty($request->requisition_id)) ? decode($request->requisition_id) : 0);
			$request->merge(['company_id' => $company_id, 'requisition_id' => $requisition_id, "vendor_id"=>$userid ]);
			$data 			= QuotationMaster::StoreQuotation($request,$quotation_id,$userid,$user_type);
			if (isset($request->quotation_id) && !empty($request->quotation_id)) {
				return redirect()->route('vendor.requisition')->withSuccess(trans('mobile::message.UPDATED',array("name" => QUOTATION)));
			}
			return redirect()->route('vendor.requisition')->withSuccess(trans('mobile::message.CREATED',array("name" => QUOTATION)) );
			
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: view quotation details
	Date 	: 16 May 2022
	Author 	: Hasmukhi
	*/
	public function viewsQuotation(Request $request,$quotation_id=0)
	{
		$company_id				= Auth::guard(VENDOR_GUARD_WEB)->user()->company_id;
		$userid					= Auth::guard(VENDOR_GUARD_WEB)->user()->companyuserid;
		$user_type 				= VENDOR_TYPE;
		$decode_quotation_id 	= decode($quotation_id);
		$request->request->add(['quotation_id' => $decode_quotation_id,"web" => 1]);
		$quotationDetail 		= QuotationMaster::getQuotationDetails($request);
		return view('vendor::quotation.quotation-view',["data" => $quotationDetail]);
	}
}
