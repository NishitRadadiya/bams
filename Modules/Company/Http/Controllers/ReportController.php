<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Company\Entities\VendorItem;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\CompanyParameter;
use Modules\Admin\Entities\CompanyUser;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Company\Entities\VendorBranches;
use Yajra\DataTables\Facades\DataTables;
use Modules\Company\Http\Requests\VendorInvoiceRequest;
use Modules\Company\Http\Requests\VendorInvoiceApproveRequest;
use Modules\Company\Entities\NetSuitClassMaster;
use Modules\Company\Entities\NetSuitExpenseMaster;
use Modules\Company\Entities\NetSuitDepartmentMaster;
use Modules\Company\Entities\VendorPOItem;
use Modules\Company\Entities\NetSuitTdsSectionMaster;
use Modules\Company\Entities\NetSuitVendorBalanceMaster;
use Modules\Company\Entities\ReportMaster;
use Modules\Company\Entities\CompanyProjects;
use Carbon\Carbon;
use Modules\Company\Entities\VendorInvoiceItemDetail;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;


class ReportController extends Controller
{
	/*
	Use 	: ledger list
	Date 	: 16 Jan 2023
	Author 	: Arun
	*/
	public function ledgerList(Request $request, $status=0){
		$is_approval = decode($status);
		$company_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$CompanyProjects	= CompanyProjects::getCompanyProjectDropdown($company_id);
		return view('company::reports.ledger-list',["is_approval" => $is_approval,"is_accounted"=>1,"CompanyProjects" => $CompanyProjects]);
	}

	/*
	Use 	: Get ledger list
	Date 	: 16 Jan 2023
	Author 	: Arun
	*/
	public function getLedgerList(Request $request){
		$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 	= COMPANY_USER_TYPE;
		$request->request->add(['user' => $user,'web' => 1,]);
		$data 		= ReportMaster::invoiceListWeb($request,$user_type,$user_id);
		return $data;
	}

	/*
	Use 	: Ledger Report export excel
	Date 	: 16 Jan 2023
	Author 	: Arun
	*/
	public function ledgerReportExport(Request $request)
	{	
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;
			$inv_number		= (isset($request->inv_number) && (!empty($request->inv_number)) ? $request->inv_number : "");
			$po_number 		= (isset($request->po_number) && (!empty($request->po_number)) ? $request->po_number : "");
			$vendor_code 	= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : "");
			$name 			= (isset($request->name) && (!empty($request->name)) ? $request->name : "");
			$request->request->add(['web' => 1,'user' => $user,'export' => 1]);	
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
	Use 	: Payment Tat Report 
	Date 	: 29/03/23
	Author 	: Hardik
	*/
	public function paymentTatReport(Request $request)
	{
		return view('company::reports.tat-report');
	}

	/*
	Use 	: Get TAT list
	Date 	: 29/03/23
	Author 	: Hardik
	*/
	public function getTatReport(Request $request){
		$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 	= COMPANY_USER_TYPE;
		$request->request->add(['user' => $user,'web' => 1,'tat' => 1,]);
		$data 		= ReportMaster::invoiceTatListWeb($request,$user_type,$user_id);
		//prd($data);
		return $data;
	}

	/*
	Use 	: TAT Report export excel
	Date 	: 29/03/23
	Author 	: Hardik
	*/
	public function tatReportExport(Request $request)
	{	
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;

			$request->request->add(['web' => 1,'user' => $user,'export' => 1]);
			$data 			= ReportMaster::tat_list($request);
			$myFile 		= view('company::export.tat-report-export')->with('data', $data);
			$filename 		= 'TAT-Report-'.date('Y-m-d').'.xls';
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
	Use 	: Expense Report 
	Date 	: 15/05/23
	Author 	: Hardik
	*/
	public function expenseReport(Request $request)
	{
		$ExpenseData 	= NetSuitExpenseMaster::GetExpenseList();
		return view('company::reports.expense-report',["ExpenseData"=>$ExpenseData]);
	}

	/*
	Use 	: Get Expense list
	Date 	: 15/05/23
	Author 	: Hardik
	*/
	public function getExpenseReport(Request $request){
		$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 	= COMPANY_USER_TYPE;
		$request->request->add(['user' => $user,'web' => 1]);
		$data 		= ReportMaster::expenseReportListWeb($request,$user_type,$user_id);
		//prd($data);
		return $data;
	}

	/*
	Use 	: LR BAMS Ledger Report 
	Date 	: 21/09/23
	Author 	: Hardik
	*/
	public function lrbamsledgerReport(Request $request)
	{
		return view('company::reports.lrbams-ledger-report');
	}

	/*
	Use 	: Get LR BAMS Ledger Report list
	Date 	: 15/05/23
	Author 	: Hardik
	*/
	public function getlrbamsReport(Request $request){
		$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 	= COMPANY_USER_TYPE;
		$request->request->add(['user' => $user,'web' => 1]);
		$data 		= NetSuitVendorBalanceMaster::lrbamsReportListWeb($request,$user_type,$user_id);
		//prd($data);
		return $data;
	}

	/*
	Use 	: Expense Report export excel
	Date 	: 15/05/23
	Author 	: Hardik
	*/
	public function expenseReportExport(Request $request)
	{	
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;

			$request->request->add(['web' => 1,'user' => $user,'export' => 1]);
			$data 			= VendorPOInvoiceMaster::ExpenseReport($request);
			$myFile 		= view('company::export.expense-report-export')->with('data', $data);
			$filename 		= 'Expense-Report-'.date('Y-m-d').'.xls';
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
	Use 	: Expense Report export excel
	Date 	: 15/05/23
	Author 	: Hardik
	*/
	public function lrbamsLedgerReportExport(Request $request)
	{	
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;

			$request->request->add(['web' => 1,'user' => $user,'export' => 1]);
			$data 			= NetSuitVendorBalanceMaster::lrbamsReportList($request);
			$myFile 		= view('company::export.lrbams-ledger-report-export')->with('data', $data);
			$filename 		= 'LRBAMS-Ledger-Report-'.date('Y-m-d').'.xls';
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
	Use 	: Vendor PO ledger Report
	Date 	: 22/09/2023
	Author 	: Arun
	*/
	public function vendorPoLedgerReport(Request $request, $status=0){
		$is_approval = decode($status);
		return view('company::reports.po-ledger-report',["is_approval" => $is_approval,"is_accounted"=>1]);
	}

	/*
	Use 	: Get Vendor PO ledger Data
	Date 	: 22/09/2023
	Author 	: Arun
	*/
	public function getVendorPoLedgerData(Request $request){
		$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 	= COMPANY_USER_TYPE;
		$request->request->add(['user' => $user,'web' => 1]);
		$data 		= ReportMaster::poLedgerReportWeb($request,$user_type,$user_id);
		return $data;
	}

	/*
	Use 	: Get Vendor PO List
	Date 	: 25/09/2023
	Author 	: Arun Baghel
	*/
	public function vendorPoList(Request $request)
	{
		$data = VendorPO::vendor_po_list($request);
		return view('company::reports.vendor-po-report-body',["data" => $data]);
	}

	/*
	Use 	: Po Report export excel
	Date 	: 26-09-2023
	Author 	: Arun Baghel
	*/
	public function poReportExport(Request $request)
	{	
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;

			$request->request->add(['web' => 1,'user' => $user,'export' => 1]);
			$data 	= VendorPO::poLedgerReport($request,$user_type,$user_id,2);
			$myFile 		= view('company::export.po-report-export')->with('data', $data);
			$filename 		= 'Vendor-Po-Report-'.date('Y-m-d').'.xls';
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
	Use 	: Vendor Invoice Report
	Date 	: 22/09/2023
	Author 	: Arun
	*/
	public function vendorInvoiceReport(Request $request, $status=0){
		$is_approval = decode($status);
		return view('company::reports.vendor-invoice-report',["is_approval" => $is_approval,"is_accounted"=>1]);
	}

	/*
	Use 	: Get Vendor Invoice Data
	Date 	: 22/09/2023
	Author 	: Arun
	*/
	public function getVendorInvoiceData(Request $request){
		$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 	= COMPANY_USER_TYPE;
		$request->request->add(['user' => $user,'web' => 1]);
		$data 		= ReportMaster::vendorInvoiceReportWeb($request,$user_type,$user_id);
		return $data;
	}

	/*
	Use 	: Get Vendor Invoice List
	Date 	: 25/09/2023
	Author 	: Arun Baghel
	*/
	public function vendorInvoiceList(Request $request)
	{
		$data = VendorPOInvoiceMaster::vendor_invoice_list($request);
		return view('company::reports.vendor-invoice-report-body',["data" => $data]);
	}

	/*
	Use 	: Invoice Report export excel
	Date 	: 26-09-2023
	Author 	: Arun Baghel
	*/
	public function invoiceReportExport(Request $request)
	{	
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;

			$request->request->add(['web' => 1,'user' => $user,'export' => 1]);
			$data 			= VendorPOInvoiceMaster::vendorInvoiceReport($request,$user_type,$user_id,2);
			$myFile 		= view('company::export.invoice-report-export')->with('data', $data);
			$filename 		= 'Vendor-Invoice-Report-'.date('Y-m-d').'.xls';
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
	Use 	: Vendor Item Wise PO Report 
	Date 	: 16/10/23
	Author 	: Hardik
	*/
	public function POItemReport(Request $request)
	{
		$CostTypeList		= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_id');
		$CompanyBranchData	= CompanyBranch::getAll($request);	
		return view('company::reports.po-item-report', compact('CostTypeList','CompanyBranchData'));
	}

	/*
	Use 	: Get Vendor Item Wise PO Report
	Date 	: 16/10/23
	Author 	: Hardik
	*/
	public function getPOItemReport(Request $request){
		$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 	= COMPANY_USER_TYPE;
		$request->request->add(['user' => $user,'web' => 1]);
		$data 		= VendorPOItem::POItemReportListWeb($request,$user_type,$user_id);
		return $data;
	}

	/*
	Use 	: Get Vendor Item Wise PO Report Export
	Date 	: 18/10/23
	Author 	: Hardik
	*/
	public function poItemReportExport(Request $request) {
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;

			$request->request->add(['web' => 1,'user' => $user,'export' => 1]);
			// $data 			= VendorPOItem::vendor_po_item_query_list($request,$user_type,$user_id,2)->toArray(); 
			$data 			= VendorPOItem::vendor_po_item_query_list($request,$user_type,$user_id,0)->toArray();/**Added By Jaimin @since 10-02-2025*/
			$myFile 		= view('company::export.po-item-report-export')->with('data', $data);
			$filename 		= 'Vendor-PO-Item-Report-'.date('Y-m-d').'.xls';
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
	Use 	: Vendor Item Wise Invoice Report 
	Date 	: 18/10/23
	Author 	: Hardik
	*/
	public function InvoiceItemReport(Request $request)
	{
		$CostTypeList= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_id');
		return view('company::reports.invoice-item-report', compact('CostTypeList'));
	}

	/*
	Use 	: Get Vendor Item Wise Invoice Report
	Date 	: 18/10/23
	Author 	: Hardik
	*/
	public function getInvoiceItemReport(Request $request){
		$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 	= COMPANY_USER_TYPE;
		$request->request->add(['user' => $user,'web' => 1]);
		$data 		= VendorInvoiceItemDetail::InvoiceItemReportListWeb($request,$user_type,$user_id);
		return $data;
	}

	/*
	Use 	: Get Vendor Item Wise Invoice Report Export
	Date 	: 18/10/23
	Author 	: Hardik
	*/
	public function invoiceItemReportExport(Request $request) {
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;

			$request->request->add(['web' => 1,'user' => $user,'export' => 1]);
			$data 			= VendorInvoiceItemDetail::vendor_invoice_item_query_list($request,$user_type,$user_id,2)->toArray();
			$myFile 		= view('company::export.invoice-item-report-export')->with('data', $data);
			$filename 		= 'Vendor-Invoice-Item-Report-'.date('Y-m-d').'.xls';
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
}