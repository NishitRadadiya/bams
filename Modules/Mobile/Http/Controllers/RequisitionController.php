<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Http\Requests\RequisitionRequest;
use Modules\Company\Http\Requests\RequisitionApproveRequest;
use Auth;

class RequisitionController extends Controller
{
	/*
	Use 	: create requisition
	Date 	: 22 april 2022
	Author 	: Hasmukhi
	*/
	public function requisitionList(Request $request){
		try {
			if (\Auth::guard(VENDOR_GUARD_API)->check()) {
				$userid		= Auth::guard(VENDOR_GUARD_API)->user()->id;
				$user_type 	= VENDOR_TYPE;
			} else {
				$userid		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
				$user_type 	= COMPANY_USER_TYPE;
			}
			
			$requisition_id = (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : 0);
			$data 			= RequisitionMaster::getRequisitionList($request,$userid,$user_type);

			if(count($data['result']) != 0){
				return sendResponse($data,trans('message.RECORD_FOUND',array("name" => REQUISITION)));
			} else {
				return sendResponse($data,trans('message.RECORD_NOT_FOUND',array("name" => REQUISITION)));
			}			
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: requisition store
	Date 	: 22 april 2022
	Author 	: Hasmukhi
	*/
	public function saveRequsition(RequisitionRequest $request)
	{
		try {
			$companyuserid	= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$requisition_id = (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : 0);
			$data 			= RequisitionMaster::StoreRequsition($request,$requisition_id,$companyuserid,COMPANY_USER_TYPE);
			$msg 			= (!empty($requisition_id)) ? trans('message.REQUISITION_UPDATED') : trans('message.REQUISITION_CREATED');
			return sendResponse($data,$msg);
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}
	
	/*
	Use 	: requisition Approve
	Date 	: 22 april 2022
	Author 	: Hasmukhi
	*/
	public function requisitionApprove(RequisitionApproveRequest $request){
		try {
			$requisition_id	= (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : 0);
			$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$user_id 		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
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
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}    	
	}

	/*
	Use 	: Requisition by id
	Date 	: 01 Auguest 2022
	Author 	: Axay Shah
	*/
	public function GetRequisitionDataById(Request $request){
		try {
			if (\Auth::guard(VENDOR_GUARD_API)->check()) {
				$userid		= Auth::guard(VENDOR_GUARD_API)->user()->id;
				$user_type 	= VENDOR_TYPE;
			} else {
				$userid		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
				$user_type 	= COMPANY_USER_TYPE;
			}
			$data 			= RequisitionMaster::getRequisitionDetailsByID($request,$userid,$user_type);
			if(!empty($data)){
				return sendResponse($data,trans('message.RECORD_FOUND',array("name" => REQUISITION)));
			} else {
				return sendResponse($data,trans('message.RECORD_NOT_FOUND',array("name" => REQUISITION)));
			}			
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: Requisition by id
	Date 	: 01 Auguest 2022
	Author 	: Axay Shah
	*/
	public function requisitionByIdToGeneratePO(Request $request){
		try {
			if (\Auth::guard(VENDOR_GUARD_API)->check()) {
				$userid		= Auth::guard(VENDOR_GUARD_API)->user()->id;
				$user_type 	= VENDOR_TYPE;
			} else {
				$userid		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
				$user_type 	= COMPANY_USER_TYPE;
			}
			$data 			= RequisitionMaster::requisitionByIdToGeneratePO($request,$userid,$user_type);
			if(!empty($data)){
				return sendResponse($data,trans('message.RECORD_FOUND',array("name" => REQUISITION)));
			} else {
				return sendResponse($data,trans('message.RECORD_NOT_FOUND',array("name" => REQUISITION)));
			}			
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}
}