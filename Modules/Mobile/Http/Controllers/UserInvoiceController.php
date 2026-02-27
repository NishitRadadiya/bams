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
use Modules\Company\Http\Requests\VendorInvoiceApproveRequest;
use Auth;
use PDF;

class UserInvoiceController extends Controller
{
	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function InvoiceCreate(VendorInvoiceRequest $request){
		try {
			$invoice_id		= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? $request->invoice_id : "");
			if (\Auth::guard(VENDOR_GUARD_API)->check()) {
				$userid		= Auth::guard(VENDOR_GUARD_API)->user()->id;
				$user 		= Auth::guard(VENDOR_GUARD_API)->user();
				$user_type 	= VENDOR_TYPE;
			} else {
				$userid		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
				$user 		= Auth::guard(COMPANY_GUARD_API)->user();
				$user_type 	= COMPANY_USER_TYPE;
			}
			$request->request->add(["user_id" => $userid,"user"=>$user]);
			$data 			=  VendorPOInvoiceMaster::invoiceCreate($request,$userid,$user_type);
			if(!empty($invoice_id)) {
				return sendResponse($data,trans('message.INVOICE_UPDATE_SUCCESSFULLY'));
			} else {
				return sendResponse($data,trans('message.INVOICE_CREATE_SUCCESSFULLY'));
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: Create Direct Invoice.
	Date 	: 28 July 2022
	Author 	: Arun
	*/
	public function directInvoiceCreate(VendorDirectInvoiceRequest $request){
		try {
			$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$user_type 		= COMPANY_USER_TYPE;
			$branch_type 	= COMPANY_USER_TYPE;
			$user_id 		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_API)->user();
			$request->request->add(["user_type" => $user_type,"branch_type" => $branch_type,"user_id"=>$user_id,"user" => $user]);
			$data 			=  VendorPOInvoiceMaster::directInvoiceCreate($request,$user_id,$user_type);
			if(!empty($invoice_id)) {
				return sendResponse($data,trans('message.INVOICE_UPDATE_SUCCESSFULLY'));
			} else {
				return sendResponse($data,trans('message.INVOICE_CREATE_SUCCESSFULLY'));
			}
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Transporter Invoice Create
	Date 	: 18 Nov 2022
	Author 	: Arun
	*/
	public function transporterInvoiceCreate(Request $request){
		try {
			$invoice_id		= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? $request->invoice_id : "");
			$userid		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user 		= Auth::guard(COMPANY_GUARD_API)->user();
			$user_type 	= COMPANY_USER_TYPE;
			$request->request->add(["user_id" => $userid,"user"=>$user]);
			$data 			=  VendorPOInvoiceMaster::transporterInvoiceCreate($request,$userid,$user_type);
			
			if(!empty($invoice_id)) {
				return sendResponse($data,trans('message.INVOICE_UPDATE_SUCCESSFULLY'));
			} else {
				return sendResponse($data,trans('message.INVOICE_CREATE_SUCCESSFULLY'));
			}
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
	public function InvoiceList(Request $request){
		try {
			$user_type 		= COMPANY_USER_TYPE;
			$user_id 		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_API)->user();
			$request->request->add(["user_type" => $user_type,"user_id" => $user_id, 'user' => $user]);
			$data 			=  VendorPOInvoiceMaster::invoiceList($request,$user_type,$user_id);
			return sendResponse($data,trans('message.INVOICE_FETCH_SUCCESSFULLY'));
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
			$user_type 		= COMPANY_USER_TYPE;
			$user_id 		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_API)->user();
			$request->request->add(['user' => $user]);
			$invoice_id 	= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? $request->invoice_id : 0);
			$data 			=  VendorPOInvoiceMaster::invoiceGetById($request,$user_id,$invoice_id,COMPANY_USER_TYPE);
			return sendResponse($data,"Invoice fetch successfully");
			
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
	public function InvoicePDF(Request $request){
		$data 	= [];
		$msg 	= trans('message.RECORD_FOUND');
		try {
			$invoice_id 	= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? decode($request->invoice_id) : 0);
			$data 			=  VendorPOInvoiceMaster::invoiceGetById($request,0,$invoice_id);
			$pdf        						= PDF::loadView('company::pdf.po_invoice',compact('data'));
			$pdf->setPaper("A4", "potrait");
			$timeStemp  						= date("Y-m-d")."_".time().".pdf";
			$pdf->stream("po_invoice");
			return $pdf->stream("po_invoice.pdf",array("Attachment" => false));
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}


	/*
	Use 	: invoice Approve
	Date 	: 26 April 2022
	Author 	: Hasmukhi
	*/
	public function invoiceApprove(VendorInvoiceApproveRequest $request){
		try {
			$invoice_id 	= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? $request->invoice_id : 0);
			$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$approve_flag 	= (isset($request->approve_flag) && (!empty($request->approve_flag)) ? $request->approve_flag : 0);
			$ho_approve_flag 	= (isset($request->ho_approve_flag) && (!empty($request->ho_approve_flag)) ? $request->ho_approve_flag : 0);
			$verify_flag 	= (isset($request->verify_flag) && (!empty($request->verify_flag)) ? $request->verify_flag : 0);
			$checked_flag 	= (isset($request->checked_flag) && (!empty($request->checked_flag)) ? $request->checked_flag : 0);
			$audited_flag 	= (isset($request->audited_flag) && (!empty($request->audited_flag)) ? $request->audited_flag : 0);
			$user_id 		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user_type 		= COMPANY_USER_TYPE;
			$data 			= VendorPOInvoiceMaster::approveInvoice($request,$invoice_id,$user_id,$user_type);
			if ($data > 0) {
				$msg 		= trans('message.NOT_GET_STATUS',array("name" => INVOICE));
				if($approve_flag == 1){
					$msg 	=  ($status == 1) ? trans('message.APPROVED',array("name" => INVOICE)) : trans('message.REJECTED',array("name" => INVOICE));
				} else if($ho_approve_flag == 1){
					$msg 	=  ($status == 1) ? trans('message.APPROVED',array("name" => INVOICE)) : trans('message.REJECTED',array("name" => INVOICE));
				} else if($verify_flag == 1) {
					$msg 	=  ($status == 1) ? trans('message.VERIFIED',array("name" => INVOICE)) : trans('message.REJECTED',array("name" => INVOICE));
				} else if($checked_flag == 1) {
					$msg 	=  ($status == 1) ? trans('message.CHECKED',array("name" => INVOICE)) : trans('message.REJECTED',array("name" => INVOICE));
				} else if($audited_flag == 1) {
					$msg 	= ($status == 1) ? trans('message.AUDITED',array("name" => INVOICE)) : trans('message.REJECTED',array("name" => INVOICE));
				}
				return sendResponse($data,$msg,SUCCESS);
			} else {
				return sendResponse($data,trans('message.RECORD_NOT_FOUND',array("name" => PO)),ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}    	
	}	

	/*
	Use 	: Get grn Item list
	Date 	: 28 Sep 2022
	Author 	: Arun
	*/
	public function remainingGRNrnList(Request $request) {
		$user_type 		= COMPANY_USER_TYPE;
		$user_id 		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
		$user 			= Auth::guard(COMPANY_GUARD_API)->user();
		$GRNItems		= PoGrnMaster::remainingGRNrnList($request);
		return sendResponse($GRNItems,'GRN List');
	}

	/*
	Use 	: Get grn Item list
	Date 	: 28 Sep 2022
	Author 	: Arun
	*/
	public function grnItemList(Request $request) {
		$user_type 		= COMPANY_USER_TYPE;
		$user_id 		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
		$user 			= Auth::guard(COMPANY_GUARD_API)->user();
		$GRNItems		= PoGrnItems::grnItemList($request);
		return sendResponse($GRNItems,'GRN Item List');
	}

	/*
	Use 	: Check same invoice no exist or Not
	Date 	: 13 Feb 2023
	Author 	: Arun
	*/
	public function checkInvoiceNo(Request $request){
		if(Auth::guard(COMPANY_GUARD_WEB)->check()){
			$user_id 	= auth(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 		= COMPANY_USER_TYPE;
		}else if(Auth::guard(COMPANY_GUARD_API)->check()){
			$user_id 	= auth(COMPANY_GUARD_API)->user()->companyuserid;
			$user_type 		= COMPANY_USER_TYPE;
		}
		$web 			= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$invoiceData 	= VendorPOInvoiceMaster::checkInvoiceNo($request);

		if($web == 1){
			return $invoiceData;
		} else {
			return sendResponse($invoiceData,'Same Invoice No List');
		}
	}
}