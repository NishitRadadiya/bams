<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\QuotationMaster;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\CompanyProjects;
use Modules\Company\Requests\QuotationRequest;
use Auth;
use DataTables;

class QuotationController extends Controller
{
	/*
	Use 	: quotation list view
	Date 	: 06 MAy 2022
	Author 	: Hasmukhi
	*/
	public function quotationListView(Request $request)
	{
		return view('company::quotation.quotation-list');
	}

	/*
	Use 	: get quotation data
	Date 	: 06 MAy 2022
	Author 	: Hasmukhi
	*/
	public function getQuotationData(Request $request)
	{
		try {
			$userid			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 		= COMPANY_USER_TYPE;
			$quotation_id 	= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? $request->quotation_id : 0);
			$request->request->add(['web' => 1]);
			$data 			= QuotationMaster::getQuotationListWeb($request,$userid,$user_type);
			return $data;
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: get quotation data
	Date 	: 06 MAy 2022
	Author 	: Hasmukhi
	*/
	public function quotationDetailView(Request $request,$requisition_id=0)
	{
		$company_id				= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid					= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 				= COMPANY_USER_TYPE;
		$decode_requisition_id 	= decode($requisition_id);
		$request->request->add(['requisition_id' => $decode_requisition_id,"web" => 1]);

		$requisitionData 		= RequisitionMaster::getRequisitionList($request,$userid,$user_type);
		return view('company::quotation.quotation-detail',[	"company_id" 		=> $company_id,
															"RequisitionData" 	=> $requisitionData,
															'requisition_id' 	=> $requisition_id]);
	}

	/*
	Use 	: get quotation data
	Date 	: 06 MAy 2022
	Author 	: Hasmukhi
	*/
	public function quotationDetailViewV2(Request $request,$requisition_id=0)
	{
		$company_id				= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid					= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 				= COMPANY_USER_TYPE;
		$decode_requisition_id 	= decode($requisition_id);
		$request->request->add(['requisition_id' => $decode_requisition_id,"web" => 1]);
		// if($userid == 797){
			$requisitionData 		= RequisitionMaster::getRequisitionListV2($request,$userid,$user_type);

		// }else{
		// 	$requisitionData 		= RequisitionMaster::getRequisitionList($request,$userid,$user_type);
		// }
		
		// prd($requisitionData);
		return view('company::quotation.quotation-detailV2',[
					"company_id" 		=> $company_id,
					"RequisitionData" 	=> $requisitionData,
					'requisition_id' 	=> $requisition_id]);
	}

	/*
	Use 	: view quotation details
	Date 	: 14 May 2022
	Author 	: Kalpak
	*/
	public function viewsQuotation(Request $request,$quotation_id=0)
	{
		$company_id				= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid					= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$costTypeList 			= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_id');
		$user_type 				= COMPANY_USER_TYPE;
		$decode_quotation_id 	= decode($quotation_id);
		$AdvanceType 			= CompanyParameter::getParameterList(ADVANCE_TYPE_PARAMETER,'para_id');
		$request->request->add(['quotation_id' => $decode_quotation_id,"web" => 1]);
		$quotationDetail 		= QuotationMaster::getQuotationDetails($request);
		return view('company::quotation.quotation-view',[	"data" 			=> $quotationDetail,
															"user_type" 	=> $user_type,
															'AdvanceType' 	=> $AdvanceType,
															'CostTypeList'	=> $costTypeList,
														]);
	}

	/*
	Use 	: view quotation details
	Date 	: 14 May 2022
	Author 	: Kalpak
	*/
	public function viewsQuotationV2(Request $request,$quotation_id=0)
	{
		$company_id				= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid					= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$costTypeList 			= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_id');
		$user_type 				= COMPANY_USER_TYPE;
		$decode_quotation_id 	= decode($quotation_id);
		$AdvanceType 			= CompanyParameter::getParameterList(ADVANCE_TYPE_PARAMETER,'para_id');
		$currencyList			= CompanyParameter::getParameterList(CURRENCY_PARAMETER,'para_sort_order');
		$request->request->add(['quotation_id' => $decode_quotation_id,"web" => 1]);
		$quotationDetail 		= QuotationMaster::getQuotationDetails($request);
		$CompanyProjects		= CompanyProjects::getCompanyProjectDropdown($company_id);
		return view('company::quotation.quotation-view-V2',[	"data" 			=> $quotationDetail,
															"user_type" 	=> $user_type,
															'AdvanceType' 	=> $AdvanceType,
															'CostTypeList'	=> $costTypeList,
															'currencyList'	=> $currencyList,
															'CompanyProjects'=> $CompanyProjects
														]);
	}

	/*
	Use 	: quotation export excel
	Date 	: 27 May 2022
	Author 	: Shivam
	*/
	public function getQuotationExport(Request $request)
	{
		
		try {
			$quotation_no	= (isset($request->quotation_no) && (!empty($request->quotation_no)) ? $request->quotation_no : "");
			$requisition_no 		= (isset($request->requisition_no) && (!empty($request->requisition_no)) ? $request->requisition_no : "");
			$vendor_name 		= (isset($request->vendor_name) && (!empty($request->vendor_name)) ? $request-> vendor_name: "");
			
			$start_date 		= (isset($request->start_date) && (!empty($request->start_date)) ? $request->start_date : "");
			$end_date 			= (isset($request->end_date) && (!empty($request->end_date)) ? $request->end_date : "");
			$request->request->add(['web' => 1]);
		
			$data 		= QuotationMaster::getQuotationList($request);
			$myFile 			= view('company::export.quotation-export')->with('data', $data);
			
			$filename 			= 'Quotation-'.date('Y-m-d').'.xls';
			$response =  array(
				'name' => $filename, //no extention needed
				'file' => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($myFile) //mime type of used format
			 );
			return $response;
		
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}    	
	}
}