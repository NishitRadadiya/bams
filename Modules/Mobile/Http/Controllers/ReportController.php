<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Yajra\DataTables\Facades\DataTables;
use Modules\Company\Entities\ReportMaster;
use Modules\Company\Entities\NetSuitVendorBalanceMaster;
use Carbon\Carbon;

class ReportController extends Controller
{
	/*
	Use 	: ledger list
	Date 	: 23 Feb 2023
	Author 	: Arun
	*/
	public function ledgerList(Request $request)
	{
		if (\Auth::guard(VENDOR_GUARD_API)->check()) {
			$userid		= Auth::guard(VENDOR_GUARD_API)->user()->id;
			$user 		= Auth::guard(VENDOR_GUARD_API)->user();
			$user_type 	= VENDOR_TYPE;
		} else {
			$userid		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user 		= Auth::guard(COMPANY_GUARD_API)->user();
			$user_type 	= COMPANY_USER_TYPE;
		}
		$request->request->add(['user' => $user,"user_id" => $userid,"is_accounted"=>1]);
		$data 		= VendorPOInvoiceMaster::invoiceList($request,$user_type,$userid);
		$msg 	=  (!empty($data)) ? trans('message.RECORD_FOUND',array("name" => "Ledger Report")) : trans('message.RECORD_NOT_FOUND',array("name" => "Ledger Report"));
		return sendResponse($data,$msg);
	}

	/*
	Use 	: Get LR BAMS Ledger Report list
	Date 	: 15/05/23
	Author 	: Hardik
	*/
	public function getlrbamsReport(Request $request){
		if (\Auth::guard(VENDOR_GUARD_API)->check()) {
			$user_id	= Auth::guard(VENDOR_GUARD_API)->user()->id;
			$user 		= Auth::guard(VENDOR_GUARD_API)->user();
			$user_type 	= VENDOR_TYPE;
		} else {
			$user_id	= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user 		= Auth::guard(COMPANY_GUARD_API)->user();
			$user_type 	= COMPANY_USER_TYPE;
		}
		$request->request->add(['user' => $user]);
		$data 		= NetSuitVendorBalanceMaster::lrbamsReportList($request,$user_type,$user_id);
		$msg 		= 'Vendor Outstanding Ledger Report';
		return sendResponse($data,$msg);
	}
}