<?php

namespace Modules\Vendor\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Company\Entities\InvoiceQueryGenerateMaster;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Redirect;

class InvoiceQueryGenerateController extends Controller
{
	/*
	Use 	: Query Generate
	Date 	: 08 Jan 2023
	Author 	: Arun
	*/	
	public function InvoiceQueryGenerateview(Request $request,$id) {
		$userid		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
		$user_type 	= VENDOR_TYPE;
		$invoice_id		= decode($id);
		$request->request->add(['user_type' => $user_type, 
								'user_id' 	=> $userid,
								'invoice_id' 	=> $invoice_id,
							]);
		$queryList 	= InvoiceQueryGenerateMaster::generateQueryList($request);

		return view('company::invoice.query-generate',[	'invoice_id' 	=> $id,
														'QueryList'	=> $queryList,
													]);
	}
	
	/*
	Use 	: Query Generate
	Date 	: 02 Jan 2023
	Author 	: Arun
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
	Date 	: 02 Jan 2023
	Author 	: Arun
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
			$invoice_id 			= (!empty($request->invoice_id) && (!empty($request->invoice_id)) ? decode($request->invoice_id) : 0);
			$request->merge(['user_type' => $user_type, 'user_id' => $userid, "invoice_id" => $invoice_id]);
			$data 			= InvoiceQueryGenerateMaster::generateQueryList($request);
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

	/*
	Use 	: Query Generate
	Date 	: 19 Jan 2023
	Author 	: Arun
	*/	
	public function generateInvoiceQuery(Request $request){
		try {
			$invoice_id 				= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? decode($request->invoice_id) : 0);
			$VendorPOData 		= VendorPOInvoiceMaster::select('vendor_id','created_by')->where('id',$invoice_id)->first();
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
									'invoice_id' 	=> $invoice_id,
								]);
			$data 				= InvoiceQueryGenerateMaster::generateQuery($request);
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
}
