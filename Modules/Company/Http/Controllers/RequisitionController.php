<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Entities\RequisitionVendorDetail;
use Modules\Company\Entities\RequisitionItemDetail;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorItem;
use Modules\Company\Entities\CompanyProjects;
use App\Models\TempProducMaster;
use Modules\Company\Http\Requests\RequisitionRequest;
use  Modules\Admin\Entities\CompanyBranch;
use Auth;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Http\Requests\RequisitionApproveRequest;

class RequisitionController extends Controller
{

	/*
	Use 	: requsition list view
	Date 	: 19 April 2022
	Author 	: Hasmukhi
	*/
	public static function requisitionListView(Request $request,$status=0)
	{
		$is_approval = decode($status);
		$user_type   = COMPANY_USER_TYPE;
		$costTypeList= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_sort_order');
		return view('company::requisition.requisition-list',[	"user_type" 	=> $user_type,
																"CostTypeList" 	=> $costTypeList,
																"is_approval"	=> $is_approval
															]);
	}

	/*
	Use 	: get requsition list
	Date 	: 19 April 2022
	Author 	: Hasmukhi
	*/
	public function getRequisitionData(Request $request)
	{
		try {
			$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 	= COMPANY_USER_TYPE;
			$requisition_id = (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : 0);
			$request->request->add(['web' => 1]);
			return RequisitionMaster::getRequisitionListForWeb($request,$userid,$user_type);
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: requsition add view
	Date 	: 19 April 2022
	Author 	: Hasmukhi
	*/
	public static function requisitionCreateView(Request $request)
	{
		$company_id				= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$user_type 				= COMPANY_USER_TYPE;
		$request->request->add(["web" => 1,'status'=>1]);
		$requisition_id 		= 0;
		$ItemData 				= [];
		$RequisitionItemData	= [];
		$RequisitionVendorData	= [];
		$request->request->add(['vendor_ids' => $RequisitionVendorData,'status' =>1]);
		$VendorData 			= VendorMaster::getAll($request);
		$TempItemData 			= TempProducMaster::get();
		$CompnyBranchData 		= CompanyBranch::getAll($request);
		$CostTypeList			= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_id');
		$UOMList				= CompanyParameter::getParameterList(UOM_PARAMETER,'para_id');
		$CompanyProjects		= CompanyProjects::getCompanyProjectDropdown($company_id);
		return view('company::requisition.requisition-create',[	"company_id" 			=> $company_id,
																"requisition_id" 		=> $requisition_id,
																"requisitionData" 		=> new RequisitionMaster,
																"ItemData" 				=> $ItemData,
																"VendorData" 			=> $VendorData,
																"RequisitionItemData"	=> $RequisitionItemData,
																"RequisitionVendorData"	=> $RequisitionVendorData,
																"CostTypeList" 			=> $CostTypeList,
																"CompnyBranchData" 		=> $CompnyBranchData,
																"TempItemData" 			=> $TempItemData,
																"UOMList" 				=> $UOMList,
																"CompanyProjects" 		=> $CompanyProjects]);
	}

	/*
	Use 	: Requisition Save
	Date 	: 28 April 2022
	Author 	: Hasmukhi
	*/
	public function saveRequsition(RequisitionRequest $request)
	{
		try {
			$companyuserid	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$requisition_id = (isset($request->requisition_id) && (!empty($request->requisition_id)) ? decode($request->requisition_id) : 0);
			$data 			= RequisitionMaster::StoreRequsition($request,$requisition_id,$companyuserid,COMPANY_USER_TYPE);
			if (isset($request->id) && !empty($request->id)) {
				return redirect()->route('company.users.requsition.list')->withSuccess(trans('message.REQUISITION_UPDATED'));
			}
			return redirect()->route('company.users.requsition.list')->withSuccess(trans('message.REQUISITION_CREATED') );
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	
	}

	/*
	Use 	: requsition edit view
	Date 	: 19 April 2022
	Author 	: Hasmukhi
	*/
	public static function requisitionEditView(Request $request,$requisition_id=0)
	{
		$company_id				= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$user_type 				= COMPANY_USER_TYPE;
		$decode_requisition_id 	= decode($requisition_id);
		$request->request->add(['requisition_id' => $decode_requisition_id,"web" => 1]);
		$requisitionData 		= RequisitionMaster::where('id',$decode_requisition_id)->first();
		$CompnyBranchData 		= CompanyBranch::getAll($request);
		$ItemData 				= VendorItem::getAll($request);
		$RequisitionVendorData	= RequisitionVendorDetail::where('requisition_id',$decode_requisition_id)->pluck('vendor_id')->toArray();
		$request->request->add(['vendor_ids' => $RequisitionVendorData,'status' =>1]);
		$VendorData 			= VendorMaster::getAll($request);
		$RequisitionItemData 	= RequisitionItemDetail::requisitionItemList($request,$decode_requisition_id);
		$TempItemData 			= TempProducMaster::where('requisition_id',$decode_requisition_id)->get();
		$CostTypeList			= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_id');
		$UOMList				= CompanyParameter::getParameterList(UOM_PARAMETER,'para_id');
		$CompanyProjects		= CompanyProjects::getCompanyProjectDropdown($company_id);
		return view('company::requisition.requisition-create',[	"company_id" 			=> $company_id,
																"requisitionData" 		=> $requisitionData,
																"VendorData" 			=> $VendorData,	
																"RequisitionVendorData" => $RequisitionVendorData,
																"ItemData"				=> $ItemData,
																"RequisitionItemData" 	=> $RequisitionItemData,
																"requisition_id" 		=> $requisition_id,
																"CompnyBranchData" 		=> $CompnyBranchData,
																"CostTypeList" 			=> $CostTypeList,
																"TempItemData" 			=> $TempItemData,
																"UOMList" 				=> $UOMList,
																"UOMList" 				=> $CompanyProjects]);
	}

	/*
	Use 	: requsition get by id view in model
	Date 	: 05 May 2022
	Author 	: Shubham
	*/
	public static function requisitionListShow(Request $request,$requisition_id=0)
	{
		try {
			$userid					= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 				= COMPANY_USER_TYPE;
			$decode_requisition_id 	= decode($requisition_id);
			$request->request->add(['requisition_id' => $decode_requisition_id,"web" => 1]);
			$data 					= RequisitionMaster::getRequisitionList($request,$userid,$user_type);
			return view('company::requisition.requisition-view',["data"=>$data,"user_type" => $user_type]);
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: requisition Approve
	Date 	: 22 april 2022
	Author 	: Hasmukhi
	*/
	public function requisitionApprove(RequisitionApproveRequest $request)
	{
		try {
			$requisition_id	= (isset($request->requisition_id) && (!empty($request->requisition_id)) ? decode($request->requisition_id) : 0);
			$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 		= COMPANY_USER_TYPE;
			$data 			= RequisitionMaster::approveRequisition($request,$requisition_id,$user_id,$user_type);
			$approve_flag 	= (isset($request->approve_flag) && (!empty($request->approve_flag)) ? $request->approve_flag : 0);
			$verify_flag 	= (isset($request->verify_flag) && (!empty($request->verify_flag)) ? $request->verify_flag : 0);
			$checked_flag 	= (isset($request->checked_flag) && (!empty($request->checked_flag)) ? $request->checked_flag : 0);
			if ($data > 0) {
				if($approve_flag) {
					$msg 	=  ($status == 1) ? trans('message.APPROVED',array("name" => REQUISITION)) : trans('message.REJECTED',array("name" => REQUISITION));
				} else if($verify_flag) {
					$msg 	=  ($status == 1) ? trans('message.VERIFIED',array("name" => REQUISITION)) : trans('message.REJECTED',array("name" => REQUISITION));
				} else if($checked_flag) {
					$msg 	=  ($status == 1) ? trans('message.CHECKED',array("name" => REQUISITION)) : trans('message.REJECTED',array("name" => REQUISITION));
				}
				return sendResponse($data,$msg,SUCCESS);
			} else {
				return sendResponse($data,trans('message.RECORD_NOT_FOUND',array("name" => REQUISITION)),ERROR_STATUS);
			}
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: requsition list export
	Date 	: 27 May 2022
	Author 	: Shubham	
	*/	
	public function requisitionExport(Request $request)
	{
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 		= COMPANY_USER_TYPE;
			$requisition_no	= (isset($request->requisition_no) && (!empty($request->requisition_no)) ? $request->requisition_no : "");
			$requisition_title 		= (isset($request->requisition_title) && (!empty($request->requisition_title)) ? $request->requisition_title : "");
			$stage_name 		= (isset($request->stage_name) && (!empty($request->stage_name)) ? $request->stage_name : "");
			$is_approval 		= (isset($request->is_approval) && (!empty($request->is_approval)) ? $request->is_approval : "");
			$start_date 		= (isset($request->start_date) && (!empty($request->start_date)) ? $request->start_date : "");
			$end_date 			= (isset($request->end_date) && (!empty($request->end_date)) ? $request->end_date : "");
			$request->request->add(['web' => 1]);
			$data 				= RequisitionMaster::getRequisitionList($request,$user_id,$user_type);
			$myFile 			= view('company::export.requisition-export')->with('data', $data);
			$filename 			= 'Requisition-'.date('Y-m-d').'.xls';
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