<?php

namespace Modules\vendor\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\NetSuitVendorBalanceMaster;
use Modules\Company\Entities\ReportMaster;
use Carbon\Carbon;

class ReportController extends Controller
{
	/*
	Use 	: ledger list
	Date 	: 17 Jan 2023
	Author 	: Arun
	*/
	public function ledgerList(Request $request, $status=0){
		$is_approval 	= decode($status);
		$user 			= Auth::guard(VENDOR_GUARD_WEB)->user();
		return view('vendor::reports.ledger-list',["is_approval" => $is_approval,"is_accounted"=>1]);
	}

	/*
	Use 	: Get ledger list
	Date 	: 17 Jan 2023
	Author 	: Arun
	*/
	public function getLedgerList(Request $request){
		$user_id 		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
		$user 			= Auth::guard(VENDOR_GUARD_WEB)->user();
		$user_type 		= VENDOR_TYPE;
		$request->request->add(['user' => $user]);
		$data 		= ReportMaster::invoiceListWeb($request,$user_type,$user_id);
		return $data;
	}

	/*
	Use 	: Ledger Report export excel
	Date 	: 17 Jan 2023
	Author 	: Arun
	*/
	public function ledgerReportExport(Request $request)
	{	
		try {
			$user_id 		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
			$user 			= Auth::guard(VENDOR_GUARD_WEB)->user();
			$user_type 		= VENDOR_TYPE;
			$inv_number		= (isset($request->inv_number) && (!empty($request->inv_number)) ? $request->inv_number : "");
			$po_number 		= (isset($request->po_number) && (!empty($request->po_number)) ? $request->po_number : "");
			$vendor_code 	= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : "");
			$name 			= (isset($request->name) && (!empty($request->name)) ? $request->name : "");
			$request->request->add(['web' => 1,'user' => $user,'export'=>1]);		
			$data 			= VendorPOInvoiceMaster::invoiceList($request,$user_type,$user_id);
			$myFile 		= view('company::export.ledger-report-export')->with('data', $data);
			$filename 		= 'Ledger-Report-'.date('Y-m-d').'.xls';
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
	/*
	Use 	: Get LR BAMS Ledger Report list API
	Date 	: 25/09/23
	Author 	: Hardik
	*/
	public function getlrbamsReport(Request $request){
		$user_id 	= Auth::guard(VENDOR_GUARD_WEB)->user()->companyuserid;
		$user 		= Auth::guard(VENDOR_GUARD_WEB)->user();
		$user_type 	= VENDOR_TYPE;
		$request->request->add(['user' => $user]);
		$data 		= NetSuitVendorBalanceMaster::lrbamsReportListWeb($request,$user_type,$user_id);
		//prd($data);
		return $data;
	}
}