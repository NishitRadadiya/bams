<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\PoGrnMaster;
use Auth;
use Modules\Company\Http\Requests\VendorPORequest;

class VendorPOController extends Controller
{
	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function POCreate(VendorPORequest $request){
		try {
			$vendor_id 		= Auth::guard(VENDOR_GUARD_API)->user()->id;
			$user 			= Auth::guard(VENDOR_GUARD_API)->user();
			$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$user_type 		= VENDOR_TYPE;
			$branch_type 	= COMPANY_USER_TYPE;
			$request->request->add(["user_type" => $user_type,"branch_type" => $branch_type,"user_id" => $vendor_id,"user" => $user]);
			$data 			=  VendorPO::po_create($request,$vendor_id,$po_id);
			$msg 			=  ($po_id > 0) ? trans('message.PO_UPDATED') : trans('message.PO_CREATED');
			return sendResponse($data,$msg);
		}catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function poList(Request $request){
		$vendor_id 		= Auth::guard(VENDOR_GUARD_API)->user()->id;
		$user 			= Auth::guard(VENDOR_GUARD_API)->user();
		$user_type 		= VENDOR_TYPE;
		$request->request->add(["user_type" => $user_type,"user_id" => $vendor_id,"user" => $user]);
		$data 	= VendorPO::po_list($request,$user_type,$vendor_id);
		$msg 	=  (!empty($data)) ? trans('message.RECORD_FOUND',array("name" => PO)) : trans('message.RECORD_NOT_FOUND',array("name" => PO));
		return sendResponse($data,$msg);
	}

	/*
	Use 	: get by id po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function getByIdPO(Request $request){
		try {
			$user_type 		= VENDOR_TYPE;
			$user			= Auth::guard(VENDOR_GUARD_API)->user();
			$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$request->request->add(['user' => $user,'is_approval' => "-1"]);
			$data 			= VendorPO::getById($request,$user_type,$user->id,$po_id,true);
			$msg 	=  ($po_id > 0) ? trans('message.RECORD_FOUND',array("name" => PO)) : trans('message.RECORD_NOT_FOUND',array("name" => PO));
			return sendResponse($data,$msg);
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}  
	}

	/*
	Use 	: Po Acceptance
	Date 	: 02 sep 2022
	Author 	: Arun
	*/	
	public function poAcceptance(Request $request){
		try {
			$po_id 		= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$user 				= Auth::guard(VENDOR_GUARD_API)->user();
			$vendor_id 			= $user->id;
			$user_type 			= VENDOR_TYPE;
			$request->merge(['user_type' => $user_type, 'vendor_id' => $vendor_id]);
			$data 		= VendorPO::poAcceptance($request,$po_id);
			if ($data > 0) {
				$msg 	=  ($status == 1) ? 'Po Accepted Successfully.' : 'Po Rejected Successfully.';
				return sendResponse($data,$msg,SUCCESS);
			} else {
				return sendResponse($data,'Record Not Found.',ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Grn List
	Date 	: 14 Sep 2022
	Author 	: Arun
	*/
	public function grnList(Request $request){
		try {
			$user_type 		= VENDOR_TYPE;
			$user 				= Auth::guard(VENDOR_GUARD_API)->user();
			$vendor_id 			= $user->id;
			$request->request->add(['user' => $user]);
			$data 			= PoGrnMaster::grnList($request,$user_type,$vendor_id);
			$msg 	=  (!empty($data)) ? trans('message.RECORD_FOUND',array("name" => PO)) : trans('message.RECORD_NOT_FOUND',array("name" => PO));
			return sendResponse($data,$msg);
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}
}
