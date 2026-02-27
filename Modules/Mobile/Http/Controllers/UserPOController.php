<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\PoGrnMaster;
use Modules\Company\Entities\VendorPOItem;
use Auth;
use Modules\Company\Http\Requests\UserPORequest;
use Modules\Company\Http\Requests\VendorPOApproveRequest;
use Modules\Mobile\Http\Requests\POCloseRequest;
use Modules\Mobile\Http\Requests\POMaterialReceivedRequest;
use PDF;

class UserPOController extends Controller
{
	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function POCreate(UserPORequest $request){
		try {
			$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$user_type 		= COMPANY_USER_TYPE;
			$branch_type 	= COMPANY_USER_TYPE;
			$user_id 		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_API)->user();
			$request->request->add(["user_type" => $user_type,"branch_type" => $branch_type,"user_id"=>$user_id,"user" => $user]);
			$data 			=  VendorPO::po_create($request,$vendor_id,$po_id);
			$msg 			=  ($po_id > 0) ? trans('message.PO_UPDATED') : trans('message.PO_CREATED');
			return sendResponse($data,$msg);
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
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
			$gst_registered = (isset($request->gst_registered) && (!empty($request->gst_registered)) ? $request->gst_registered : 0);
			$user_type 		= COMPANY_USER_TYPE;
			$branch_type 	= COMPANY_USER_TYPE;
			$user_id 		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_API)->user();
			$file 			= (isset($request->file) && (!empty($request->file)) ? $request->file : []);
			$file_count 	= (!empty($file)) ? count($file) : 0;
			$request->request->add(["user_type" 	=> $user_type,
									"branch_type" 	=> $branch_type,
									"user_id" 		=> $user_id,
									"web"			=> 1,
									"file_count" 	=> $file_count
								]);
			$data['id']		= VendorPOItem::item_amend($request,$po_id,$vendor_id,$gst_registered);
			return sendResponse($data,"PO Amended successfully" );
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function poList(Request $request){
		try {
			$user_type 		= COMPANY_USER_TYPE;
			$user			= Auth::guard(COMPANY_GUARD_API)->user();
			$request->request->add(['user' => $user]);
			$data 			= VendorPO::po_list($request,$user_type,$user->companyuserid);
			$msg 	=  (!empty($data)) ? trans('message.RECORD_FOUND',array("name" => PO)) : trans('message.RECORD_NOT_FOUND',array("name" => PO));
			return sendResponse($data,$msg);
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: PO Approve
	Date 	: 23 Feb 2022
	Author 	: Hasmukhi
	*/
	public function poApprove(VendorPOApproveRequest $request){
		try {
			$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$approve_flag 	= (isset($request->approve_flag) && (!empty($request->approve_flag)) ? $request->approve_flag : 0);
			$ho_approve_flag 	= (isset($request->ho_approve_flag) && (!empty($request->ho_approve_flag)) ? $request->ho_approve_flag : 0);
			$verify_flag 	= (isset($request->verify_flag) && (!empty($request->verify_flag)) ? $request->verify_flag : 0);
			$checked_flag 	= (isset($request->checked_flag) && (!empty($request->checked_flag)) ? $request->checked_flag : 0);
			$user_id 		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$group_id 		= Auth::guard(COMPANY_GUARD_API)->user()->user_type;
			$user_type 		= COMPANY_USER_TYPE;
			$data 			= VendorPO::approvePO($request,$po_id,$user_id,$user_type,$group_id);
			if ($data > 0) {
				if($approve_flag == 1){
					$msg 	=  ($status == 1) ? trans('message.APPROVED',array("name" => PO)) : trans('message.REJECTED',array("name" => PO));
				} else if($ho_approve_flag == 1){
					$msg 	=  ($status == 1) ? trans('message.APPROVED',array("name" => PO)) : trans('message.REJECTED',array("name" => PO));
				} else if($verify_flag == 1) {
					$msg 	=  ($status == 1) ? trans('message.VERIFIED',array("name" => PO)) : trans('message.NOT_VERIFIED',array("name" => PO));
				} else if($checked_flag == 1) {
					$msg 	=  ($status == 1) ? trans('message.CHECKED',array("name" => PO)) : trans('message.NOT_CHECKED',array("name" => PO));
				}
				return sendResponse($data,$msg,SUCCESS);
			} else {
				return sendResponse($data,trans('message.RECORD_NOT_FOUND',array("name" => PO)),ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: get by id po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function getByIdPO(Request $request){
		try {
			$user_type 		= COMPANY_USER_TYPE;
			$user			= Auth::guard(COMPANY_GUARD_API)->user();
			$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$request->request->add(['user' => $user,'is_approval' => "-1"]);
			$data 			= VendorPO::getById($request,$user_type,$user->companyuserid,$po_id,true);
			$msg 			= ($po_id > 0) ? trans('message.RECORD_FOUND',array("name" => PO)) : trans('message.RECORD_NOT_FOUND',array("name" => PO));
			return sendResponse($data,$msg);
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}  
	}

	/*
	Use 	: PO List
	Date 	: 03 March  2022
	Author 	: Hasmukhi
	*/
	public function POPDF(Request $request){
		$data 	= [];
		$msg 	= trans('message.RECORD_FOUND');
		try {
			$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? decode($request->po_id) : 0);
			$data 			=  VendorPO::GeneratePOPdf($po_id);
			/**Changes made by Jaimin @since 13-02-2025*/
			$finalView		= view('company::pdf.po',compact('data'))->render();
			$pdf 			= PDF::loadHTML($finalView);
			$pdf->setPaper("A4", "potrait");
			$timeStemp  	= date("Y-m-d")."_".time().".pdf";
			$pdf->stream("po");
			return $pdf->stream($timeStemp);
			/**END */
		}
		catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: PO Closed
	Date 	: 24 May 2022
	Author 	: Hasmukhi
	*/
	public function POClose(POCloseRequest $request){
		try {
			$po_id 		= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$status 	= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$user_id 	= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user_type 	= COMPANY_USER_TYPE;
			$request->merge(['user_type' => $user_type, 'user_id' => $user_id]);
			$data 		= VendorPO::POClose($request,$po_id);
			if ($data > 0) {
				$msg 	=  ($status == 1) ? trans('message.CLOSED',array("name" => PO)) : trans('message.NOT_CLOSED',array("name" => PO));
				return sendResponse($data,$msg,SUCCESS);
			} else {
				return sendResponse($data,trans('message.RECORD_NOT_FOUND',array("name" => PO)),ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}


	/*
	Use 	: PO Material Received
	Date 	: 23 Feb 2022
	Author 	: Hasmukhi
	*/
	public function POMaterialReceived(POMaterialReceivedRequest $request){
		try {
			$po_id 		= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$status 	= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$user_id 	= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user_type 	= COMPANY_USER_TYPE;
			$request->merge(['user_type' => $user_type, 'user_id' => $user_id]);
			$data 		= PoGrnMaster::storeGRN($request,$po_id);
			if ($data > 0) {
				$msg 	=  ($status == 1) ? trans('message.GRN_GENERATED',array("name" => PO)) : trans('message.GRN_GENERATED',array("name" => PO));
				return sendResponse($data,$msg,SUCCESS);
			} else {
				return sendResponse($data,trans('message.RECORD_NOT_FOUND',array("name" => PO)),ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: PO Resolved
	Date 	: 24 May 2022
	Author 	: Hasmukhi
	*/
	public function resolvedGeneratedQuery(Request $request){
		try {
			$status 	= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$user_id 	= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user_type 	= COMPANY_USER_TYPE;
			$request->merge(['user_type' => $user_type, 'user_id' => $user_id]);
			$data 		= VendorPO::resolvedGeneratedQuery($request);
			if ($data > 0) {
				$msg 	=  ($status == 1) ? trans('message.RESOLVED') : trans('message.NOT_RESOLVED',array("name" => PO));
				return sendResponse($data,$msg,SUCCESS);
			} else {
				return sendResponse($data,trans('message.RECORD_NOT_FOUND'),ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Grn List
	Date 	: 12 Sep 2022
	Author 	: Arun
	*/
	public function grnList(Request $request){
		try {
			$user_type 		= COMPANY_USER_TYPE;
			$user			= Auth::guard(COMPANY_GUARD_API)->user();
			$request->request->add(['user' => $user]);
			$data 			= PoGrnMaster::grnList($request,$user_type,$user->companyuserid);
			$msg 	=  (!empty($data)) ? trans('message.RECORD_FOUND',array("name" => PO)) : trans('message.RECORD_NOT_FOUND',array("name" => PO));
			return sendResponse($data,$msg);
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Check po for Same Item Exist
	Date 	: 16 Feb 2023
	Author 	: Arun
	*/
	public function checkExistItem(Request $request){
		$user_type 		= COMPANY_USER_TYPE;
		$user			= Auth::guard(COMPANY_GUARD_API)->user();
		$poData 		= array();
		if(!empty($request->itemArray)){
			$poData = VendorPOItem::getExistItemCount($request);
		}
		return sendResponse($poData,'Same Item po list');
	}

	/**
	 * to fetch po number and status based on lr_record_id for LR.
	 * @author  JAIMIN PARIKH
	 * @since  06-11-2024
	 * @param \Illuminate\Http\Request $request
	 * @return mixed
	 */
	public function checkPOStatus(Request $request){
		$validator		=	Validator::make($request->all(),["ids"=>"required"]);
		
		if($validator->fails()){
			return response()->json(['code'=>422,'msg'=>$validator->errors(),'data'=>""]);
		}else{
			$data			=	VendorPO::checkPOStatus($request);
			$message		=	(isset($data) && !empty($data)) ? trans("message.RECORD_FOUND",["name"=>PO]) : trans("message.RECORD_NOT_FOUND",["name"=>PO]);
			return sendResponse($data,$message);
		}
	}
}
