<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\VendorPOQueryGenerateMaster;
use Modules\Company\Entities\VendorPO;
use Redirect;

class POQueryGenerateController extends Controller
{
	/*
	Use 	: Query Generate
	Date 	: 08 June 2022
	Author 	: Hasmukhi
	*/	
	public function POQueryGenerateview(Request $request,$id) {
		$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 	= COMPANY_USER_TYPE;
		$po_id		= decode($id);
		$request->request->add(['user_type' => $user_type, 
								'user_id' 	=> $userid,
								'po_id' 	=> $po_id,
							]);
		$queryList 	= VendorPOQueryGenerateMaster::generateQueryList($request);
		return view('company::po.po-query-generate',[	'po_id' 	=> $id,
														'QueryList'	=> $queryList,
													]);
	}
	
	/*
	Use 	: Query Generate
	Date 	: 02 June 2022
	Author 	: Hasmukhi
	*/	
	public function generatePOQuery(Request $request){
		try {
			$po_id 				= (isset($request->po_id) && (!empty($request->po_id)) ? decode($request->po_id) : 0);
			$VendorPOData 		= VendorPO::select('vendor_id','created_by')->where('id',$po_id)->first();
			if (\Auth::guard(VENDOR_GUARD_WEB)->check()) {
				$vendor_id		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
				$user 			= Auth::guard(VENDOR_GUARD_WEB)->user();
				$user_type 		= VENDOR_TYPE;
				$to_user_type 	= COMPANY_USER_TYPE;
				$userid 		= (isset($VendorPOData->created_by) && (!empty($VendorPOData->created_by)) ? $VendorPOData->created_by : 0);
			} else {
				$userid			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
				$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
				$user_type 		= COMPANY_USER_TYPE;
				$to_user_type 	= VENDOR_TYPE;
				$vendor_id 		= (isset($VendorPOData->vendor_id) && (!empty($VendorPOData->vendor_id)) ? $VendorPOData->vendor_id : 0);
			}
			$request->request->add(['user_type' => $user_type, 
									'user_id' 	=> $userid,
									'vendor_id'	=> $vendor_id,
									'to_user_type'=>$to_user_type,
									'po_id' 	=> $po_id,
								]);
			$data 				= VendorPOQueryGenerateMaster::generateQuery($request);
			if (!empty($data)) {
				$msg 			= '';
				return sendResponse($data,trans('message.QUERY_GENERATE'),SUCCESS);
			} else {
				return sendResponse($data,trans('message.FAILURE_QUERY_GENERATE'),ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Query Generate List
	Date 	: 02 June 2022
	Author 	: Hasmukhi
	*/	
	public function generateQueryList(Request $request){
		try {
			if (\Auth::guard(VENDOR_GUARD_WEB)->check()) {
				$userid		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
				$user 		= Auth::guard(VENDOR_GUARD_WEB)->user();
				$user_type 	= VENDOR_TYPE;
			} else {
				$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
				$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
				$user_type 	= COMPANY_USER_TYPE;
			}
			$po_id 			= (!empty($request->po_id) && (!empty($request->po_id)) ? decode($request->po_id) : 0);
			$request->merge(['user_type' => $user_type, 'user_id' => $userid, "po_id" => $po_id]);
			$data 			= VendorPOQueryGenerateMaster::generateQueryList($request);
			if (!empty($data)) {
				$msg 		=  '';
				return sendResponse($data,trans('message.RECORD_FOUND'),SUCCESS);
			} else {
				return sendResponse($data,trans('message.RECORD_NOT_FOUND'),ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}
}
