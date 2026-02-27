<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\PoGrnMaster;
use Modules\Company\Entities\PoGrnItems;
use Modules\Company\Http\Requests\VendorInvoiceRequest;
use Modules\Company\Http\Requests\VendorDirectInvoiceRequest;
use Auth;
use PDF;

class VendorInvoiceController extends Controller
{
	/*
	Use 	: PO List
	Date 	: 03 March  2022
	Author 	: Hasmukhi
	*/
	public function InvoiceList(Request $request){
		try {
			$user_type 		= VENDOR_TYPE;
			$user_id 		= Auth::guard(VENDOR_GUARD_API)->user()->id;
			$user 			= Auth::guard(VENDOR_GUARD_API)->user();
			$request->request->add(["user_type" => $user_type,"user_id" => $user_id,'user' => $user]);
			$data 			=  VendorPOInvoiceMaster::invoiceList($request,$user_type,$user_id);
			return sendResponse($data,trans('message.INVOICE_CREATE_SUCCESSFULLY'));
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
	public function InvoiceGetById(Request $request){
		try {
			$user_type 		= VENDOR_TYPE;
			$user_id 		= Auth::guard(VENDOR_GUARD_API)->user()->id;
			$invoice_id 	= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? $request->invoice_id : 0);
			$data 			=  VendorPOInvoiceMaster::invoiceGetById($request,0,$invoice_id,VENDOR_TYPE);
			return sendResponse($data,trans('message.INVOICE_FETCH_SUCCESSFULLY'));
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: Get grn Item list
	Date 	: 28 Sep 2022
	Author 	: Arun
	*/
	public function remainingGRNrnList(Request $request) {
		$user_type 		= VENDOR_TYPE;
		$user_id 		= Auth::guard(VENDOR_GUARD_API)->user()->id;
		$request->request->add(["user_type" => $user_type,"user_id" => $user_id]);
		$GRNItems		= PoGrnMaster::remainingGRNrnList($request);
		return sendResponse($GRNItems,'GRN List');
	}

	/*
	Use 	: Get grn Item list
	Date 	: 28 Sep 2022
	Author 	: Arun
	*/
	public function grnItemList(Request $request) {
		$user_type 		= VENDOR_TYPE;
		$user_id 		= Auth::guard(VENDOR_GUARD_API)->user()->id;
		$request->request->add(["user_type" => $user_type,"user_id" => $user_id]);
		$GRNItems		= PoGrnItems::grnItemList($request);
		return sendResponse($GRNItems,'GRN Item List');
	}

	/*
	Use 	: Check same invoice no exist or Not
	Date 	: 13 Feb 2023
	Author 	: Arun
	*/
	public function checkInvoiceNo(Request $request){
		if(Auth::guard(VENDOR_GUARD_WEB)->check()){
			$vendor_id 		= auth(VENDOR_GUARD_WEB)->user()->id;
			$user_type 		= VENDOR_TYPE;
		} else if(Auth::guard(VENDOR_GUARD_API)->check()){
			$vendor_id 		= auth(VENDOR_GUARD_API)->user()->id;
			$user_type 		= VENDOR_TYPE;
		}
		$web 				= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$request->merge(["vendor_id" => $vendor_id]);
		$invoiceData 		= VendorPOInvoiceMaster::checkInvoiceNo($request);
		
		if($web == 1){
			return $invoiceData;
		} else {
			return sendResponse($invoiceData,'Same Invoice No List');
		}
	}
	/*
	Use 	: Vendor Store Direct Invoice
	Date 	: 13/02/23
	Author 	: Hardik
	*/
	public function storeInvoice(VendorDirectInvoiceRequest $request){
		try {
			$user_id 		= Auth::guard(VENDOR_GUARD_API)->user()->id;
			$user 			= Auth::guard(VENDOR_GUARD_API)->user();
			$invoice_id 	= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? decode($request->invoice_id) : 0);
			$company_user_id = (isset($request->company_user_id) && (!empty($request->company_user_id)) ? $request->company_user_id : 0);
			$invoice_date	= (isset($request->invoice_date) && (!empty($request->invoice_date)) ? date('Y-m-d',strtotime($request->invoice_date)) : "");
			$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$file 			= (isset($request->file) && (!empty($request->file)) ? $request->file : []);
			$user_type 		= COMPANY_USER_TYPE;
			$branch_type 	= VENDOR_TYPE;
			$file 			= (isset($request->file) && (!empty($request->file)) ? $request->file : []);
			$file_count 	= (!empty($file)) ? count($file) : 0;
			$request->request->add(["user_type" 	=> $user_type,
									"branch_type" 	=> $branch_type,
									"user_id" 		=> $company_user_id,
									"user"			=> $user,
									"invoice_id" 	=> $invoice_id,
									"invoice_date"	=> $invoice_date,
									'web' 			=> 1,
									"file_count" 	=> $file_count,
									"user_type" 	=> $user_type
								]);
			$data 	=  VendorPOInvoiceMaster::directInvoiceCreate($request,$company_user_id);
			if(isset($data) && !empty($data)){
				return sendResponse($data,'Invoice Generated Successfully.');
			}
			return sendError('Error',$data);
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}
}
