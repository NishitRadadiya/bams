<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\QuotationMaster;
use Auth;
use PDF;
use Modules\Company\Http\Requests\QuotationRequest;
use Modules\Company\Entities\CompanyParameter;


class QuotationController extends Controller
{
	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function quotationList(Request $request){
		try {
			if (\Auth::guard(VENDOR_GUARD_API)->check()) {
				$userid		= Auth::guard(VENDOR_GUARD_API)->user()->id;
				$user_type 	= VENDOR_TYPE;
			} else {
				$userid		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
				$user_type 	= COMPANY_USER_TYPE;
			}
			
			$quotation_id 	= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? $request->quotation_id : 0);
			$data 			= QuotationMaster::getQuotationList($request,$userid,$user_type);
			if(!empty($data)){
				return sendResponse($data,trans('message.RECORD_FOUND',array("name" => QUOTATION)));
			} else {
				return sendResponse($data,trans('message.RECORD_NOT_FOUND',array("name" => QUOTATION)),ERROR_STATUS);
			}			
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: item store
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function saveQuotation(QuotationRequest $request)
	{
		try {
			if (\Auth::guard(VENDOR_GUARD_API)->check()) {
				$userid		= Auth::guard(VENDOR_GUARD_API)->user()->id;
				$company_id	= Auth::guard(VENDOR_GUARD_API)->user()->company_id;
				$user_type 	= VENDOR_TYPE;
			} else {
				$userid		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
				$user_type 	= COMPANY_USER_TYPE;
				$company_id = Auth::guard(COMPANY_GUARD_API)->user()->company_id;
			}
			$quotation_id 	= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? $request->quotation_id : 0);
			// \Log::info('QuotationId'.$quotation_id);
			// \Log::info(print_r($request->all(),true));
			$request->merge(['company_id' => $company_id]);
			$data 			= QuotationMaster::StoreQuotation($request,$quotation_id,$userid,$user_type);
			$msg  			= ($data > 0) ? trans('message.CREATED',array("name" => QUOTATION)) : trans('message.UPDATED',array("name" => QUOTATION));
			return sendResponse($data,$msg);
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: Quotation PDF
	Date 	: 03 March  2022
	Author 	: Hasmukhi
	*/
	public function QuotationPDF(Request $request){
		$data 	= [];
		$msg 	= trans('message.RECORD_FOUND');
		try {
			$quotation_id 	= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? $request->quotation_id : 0);
			$data 			=  QuotationMaster::getQuotationPDF($request);
			$pdf        						= PDF::loadView('company::pdf.quotation',compact('data'));
			$pdf->setPaper("A4", "potrait");
			$timeStemp  						= date("Y-m-d")."_".time().".pdf";
			$pdf->stream("quotation");
			return $pdf->stream("quotation.pdf",array("Attachment" => false));
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}
	public function quotationExpiryDays(Request $request){
		$msg 	= trans('message.RECORD_FOUND');
		$data 	=  CompanyParameter::getParameterList(QUOTATION_EXPIRY_DAYS_PARAMETER);
		return sendResponse($data,$msg);
	}
}