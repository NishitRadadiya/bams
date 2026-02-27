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
use Modules\Company\Entities\PoGrnMaster;
use Modules\Company\Entities\PoGrnItems;
use Modules\Company\Entities\CompanyParameter;
use Modules\Admin\Entities\CompanyUser;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\CompanyTransaction;
use Yajra\DataTables\Facades\DataTables;
use Modules\Company\Http\Requests\VendorInvoiceRequest;
use Modules\Company\Http\Requests\VendorDirectInvoiceRequest;
use Modules\Company\Http\Requests\VendorInvoiceApproveRequest;
use Modules\Company\Http\Requests\InvoiceAccountingRequest;
use Modules\Company\Entities\NetSuitClassMaster;
use Modules\Company\Entities\NetSuitExpenseMaster;
use Modules\Company\Entities\NetSuitDepartmentMaster;
use Modules\Company\Entities\InvoicePaymentMaster;
use Modules\Company\Entities\InvoicePaymentMapping;
use Modules\Company\Entities\AccountingExportSheetMaster;
use Modules\Company\Entities\AccountingExportSheetDetailMaster;
use Modules\Company\Entities\VendorPOItem;
use Modules\Company\Entities\CompanyProjects;
use Modules\Company\Entities\NetSuitTdsSectionMaster;
use Modules\Company\Entities\TdsSectionRules;
use Illuminate\Support\Facades\Session;
use PDF;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Exports\PaymentSheetExport;
use Maatwebsite\Excel\Facades\Excel;
use Storage;
class UserInvoiceController extends Controller
{
	/*
	Use 	: view of show PO
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function invoiceCreate(Request $request,$invoice_id=0) {
		$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$company_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 		= COMPANY_USER_TYPE;
		$deocde_po_id 	= decode($invoice_id);
		$request->request->add(["user" => $user,'po_id' => $deocde_po_id]);
		$PO				= VendorPO::getById($request, $user_type, $user_id, $deocde_po_id,true);
		$businessSegments	= CompanyParameter::getParameterList(BUSINESS_SEGMENT,'para_sort_order');
		$currencyList		= CompanyParameter::getParameterList(CURRENCY_PARAMETER,'para_sort_order');
		$CompanyProjects	= CompanyProjects::getCompanyProjectDropdown($company_id);
		return view('company::po.invoice-create',[	"po_id" 			=> $invoice_id,
													"PO"				=> $PO,
													"invoice_id"		=> 0,
													"businessSegments" 	=> $businessSegments,
													"currencyList" 		=> $currencyList,
													"CompanyProjects" 	=> $CompanyProjects
												]);
	}

	/*
	Use 	: Invoice create from grn
	Date 	: 15 Sep 2022
	Author 	: Arun
	*/
	public function grnInvoiceCreate(Request $request,$invoice_id=0,$grn_id=0) {
		$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 		= COMPANY_USER_TYPE;
		$deocde_po_id 	= decode($invoice_id);
		$deocde_grn_id 	= decode($grn_id);
		$request->request->add(["user" => $user,'po_id' => $deocde_po_id,'grn_id' => 0]);
		$GRN			= PoGrnMaster::grnList($request,$user_type,$user_id);
		$businessSegments	= CompanyParameter::getParameterList(BUSINESS_SEGMENT,'para_id');
		$currencyList		= CompanyParameter::getParameterList(CURRENCY_PARAMETER,'para_sort_order');
		return view('company::po.grn-invoice-create',[	"po_id" 	=> $invoice_id,
													"GRN"		=> $GRN,
													"grn_id"	=>	$grn_id,
													"invoice_id"=> 0,
													"businessSegments" => $businessSegments,
													"currencyList" 	=> $currencyList,
													"MSME_INVOICE_DATE_ALLOW" => MSME_INVOICE_DATE_ALLOW
												]);
	}

	/*
	Use 	: Get grn Item list
	Date 	: 28 Sep 2022
	Author 	: Arun
	*/
	public function remainingGRNrnList(Request $request) {
		$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 		= COMPANY_USER_TYPE;
		$GRNItems		= PoGrnMaster::remainingGRNrnList($request);
		return sendResponse($GRNItems,'GRN List');
	}

	/*
	Use 	: Get grn Item list
	Date 	: 28 Sep 2022
	Author 	: Arun
	*/
	public function grnItemList(Request $request) {
		$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 		= COMPANY_USER_TYPE;
		$GRNItems		= PoGrnItems::grnItemList($request);
		return sendResponse($GRNItems,'GRN Item List');
	}

	/*
	Use 	: edit of show PO
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function invoiceEdit(Request $request,$invoice_id=0) {
		
		$user_id 			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$company_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$user 				= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 			= COMPANY_USER_TYPE;
		$deocde_invoice_id 	= decode($invoice_id);
		$request->request->add(["user" => $user,'po_id' => $deocde_invoice_id]);
		$PO					= VendorPOInvoiceMaster::invoiceGetById($request, $user_id, $deocde_invoice_id,true);
		$businessSegments	= CompanyParameter::getParameterList(BUSINESS_SEGMENT,'para_sort_order');
		$currencyList		= CompanyParameter::getParameterList(CURRENCY_PARAMETER,'para_sort_order');
		$CompanyProjects	= CompanyProjects::getCompanyProjectDropdown($company_id);
		return view('company::po.invoice-create',[	"invoice_id" 	=> $invoice_id,
													"PO"			=> $PO,
													"businessSegments" => $businessSegments,
													"currencyList" 	=> $currencyList,
													"CompanyProjects" => $CompanyProjects
												]);
	}



	/*
	Use 	: view of show PO
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function invoiceSave(VendorInvoiceRequest $request){
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? decode($request->po_id) : 0);
			$grn_id 		= (isset($request->grn_id) && (!empty($request->grn_id)) ? $request->grn_id : 0);
			$invoice_id 	= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? decode($request->invoice_id) : 0);
			$invoice_date	= (isset($request->invoice_date) && (!empty($request->invoice_date)) ? date('Y-m-d',strtotime($request->invoice_date)) : "");
			$item 			= (isset($request->item) && (!empty($request->item)) ? $request->item : "");
			$chk 			= (isset($request->chk) && (!empty($request->chk)) ? $request->chk : array());
			$checked_item 	= array(); 
			if (!empty($chk) && count($chk) > 0) {
				foreach($item as $key=>$value){
					if (in_array($value['item_no'], $chk)) {
						$checked_item[] = $value;
					}
				}
				$request->merge(['item' => $checked_item]);
			}
			$request->request->add(["user_id" => $user_id,"user"=>$user,"po_id"=>$po_id,"grn_id" => $grn_id,"invoice_id" => $invoice_id ,"invoice_date"=>$invoice_date]);

			$data['id'] 	=  VendorPOInvoiceMaster::invoiceCreate($request,$user_id);
			$data['url'] 	= route('company.po.invoice-list');
			return sendResponse($data,'Invoice Generated Successfully.');
			//return redirect()->route('company.po.invoice-list')->with('message','Invoice Generated Successfully.' );
			return sendError('Error',$data);
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Direct Invoice Create
	Date 	: 29 July 2022
	Author 	: Arun
	*/
	public function createDirectInvoice(Request $request) {
		$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$company_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 		= COMPANY_USER_TYPE;
		$CostTypeList	= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_id');
		$request->request->add(['is_approval' => 1,'status' => 1,'is_active' => 1]);
		$VendorData 		= VendorMaster::getAll($request);
		$CompnyBranchData 	= CompanyBranch::getAll($request);
		$VendorBranchData 	= VendorBranches::getAll($request);
		$AdvanceType 		= CompanyParameter::getParameterList(ADVANCE_TYPE_PARAMETER,'para_id');
		$UOMList			= CompanyParameter::getParameterList(UOM_PARAMETER,'para_id');
		$businessSegments	= CompanyParameter::getParameterList(BUSINESS_SEGMENT,'para_sort_order');
		$currencyList		= CompanyParameter::getParameterList(CURRENCY_PARAMETER,'para_sort_order');
		$CompanyProjects	= CompanyProjects::getCompanyProjectDropdown($company_id);
		return view('company::invoice.create',[	"user" 		=> $user,
												"user_type"	=> $user_type,
												"CostTypeList" 		=> $CostTypeList,
												"VendorData" 		=> $VendorData,
												"CompnyBranchData" 	=> $CompnyBranchData,
												"VendorBranchData" 	=> $VendorBranchData,
												"AdvanceType" 		=> $AdvanceType,
												"UOMList" 			=> $UOMList,
												"businessSegments" 	=> $businessSegments,
												"currencyList" 		=> $currencyList,
												"CompanyProjects" 	=> $CompanyProjects
											]);
	}

	/*
	Use 	: Store Direct Invoice
	Date 	: 29 July 2022
	Author 	: Arun
	*/
	public function storeInvoice(VendorDirectInvoiceRequest $request){
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$invoice_id 	= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? decode($request->invoice_id) : 0);
			$invoice_date	= (isset($request->invoice_date) && (!empty($request->invoice_date)) ? date('Y-m-d',strtotime($request->invoice_date)) : "");
			$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$file 			= (isset($request->file) && (!empty($request->file)) ? $request->file : []);
			$user_type 		= COMPANY_USER_TYPE;
			$branch_type 	= COMPANY_USER_TYPE;
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$file 			= (isset($request->file) && (!empty($request->file)) ? $request->file : []);
			$file_count 	= (!empty($file)) ? count($file) : 0;
			$request->request->add(["user_type" 	=> $user_type,
									"branch_type" 	=> $branch_type,
									"user_id" 		=> $user_id,
									"user"			=> $user,
									"invoice_id" 	=> $invoice_id,
									"invoice_date"	=> $invoice_date,
									'web' 			=> 1,
									"file_count" 	=> $file_count
								]);
			$data['id'] 	=  	VendorPOInvoiceMaster::directInvoiceCreate($request,$user_id);
			$data['url'] 	= 	route('company.po.invoice-list');
			return sendResponse($data,'Invoice Generated Successfully.');
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: view of list
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function invoiceList(Request $request, $status=null, $location=null,$action_by_me=0)
	{
		$company_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$is_approval 		= (!empty($status))?decode($status):'';
		$location 	 		= (!empty($location))?decode($location):'';
		$action_by_me 		= (!empty($action_by_me)) ? decode($action_by_me) : ((!empty($request->msmeActive)) ? decode($request->msmeActive) : "");
		$msmeActiveInvoice 	= (!empty($request->msmeActive)) ? decode($request->msmeActive) : "";
		$is_msme_act 		= (!empty($msmeActiveInvoice) && $msmeActiveInvoice == 1) ? 1 : "";
		if(!empty($action_by_me)) {
			$is_approval = -1;
		}
		$userBranch	= '';
		if(!empty($location)) {
			$UserBranches	= getLocationsWithName(array($location));
			$userBranch		= $UserBranches[0]['ho_name'];
		}
		$costTypeList 		= CompanyParameter::getParameterList(COST_TYPE_PARAMETER);
		$NetSuitDepartments = NetSuitDepartmentMaster::GetDepartmentList();
		$NetSuitClass 		= NetSuitClassMaster::GetClassList();
		$BUSINESS_SEGMENT 	= CompanyParameter::getParameterList(BUSINESS_SEGMENT);
		$CompanyProjects	= CompanyProjects::getCompanyProjectDropdown($company_id);
		return view('company::po.invoice-list',["CostTypeList" => $costTypeList, "is_approval" => $is_approval, "location" => $location, "userBranch" => $userBranch, "CompanyProjects" => $CompanyProjects,
												"action_by_me" => $action_by_me,"msmeActiveInvoice" => $msmeActiveInvoice,"is_msme_act" => $is_msme_act,
												"NetSuitDepartments"=>$NetSuitDepartments,"NetSuitClass"=>$NetSuitClass,"BUSINESS_SEGMENT"=>$BUSINESS_SEGMENT]);
	}

	/*
	Use 	: get invoice list
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function getInvoiceList(Request $request){
		$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 	= COMPANY_USER_TYPE; 	 	 
			 	 	 	 	 	 	 	 	 	 	 	
		$request->request->add(['user' => $user]);

		if(isset($request->user_id) && !empty($request->user_id)) {
			$user_id = $request->user_id;
			$request->request->add(['invoice_reference_no' => $request->invoice_po]);
			$data 	 = VendorPOInvoiceMaster::invoiceList($request,$user_type,$user_id);
			return $data;
		}
		
		$data 		= VendorPOInvoiceMaster::invoiceListWeb($request,$user_type,$user_id);
		return $data;
	}
	/*
	Use 	: Invoice PDF
	Date 	: 17 March  2022
	Author 	: KANAIYALAL CHENVA
	*/
	public function InvoicePDF(Request $request){
		$data 	= [];
		try {
			$invoice_id = (isset($request->invoice_id) && (!empty($request->invoice_id)) ? decode($request->invoice_id) : 1);
			$data 		= VendorPOInvoiceMaster::invoiceGetById($request,0,$invoice_id);
			$pdf 		= PDF::loadView('company::pdf.po_invoice',compact('data'));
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
	Use 	: invoice export excel
	Date 	: 27 May 2022
	Author 	: Shivam
	*/
	public function getInvoiceExport(Request $request)
	{
		try {
			set_time_limit(0);
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;
			$inv_number		= (isset($request->inv_number) && (!empty($request->inv_number)) ? $request->inv_number : "");
			$po_number 		= (isset($request->po_number) && (!empty($request->po_number)) ? $request->po_number : "");
			$vendor_code 	= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : "");
			$vendor_name 	= (isset($request->vendor_name) && (!empty($request->vendor_name)) ? $request->vendor_name : "");
			$date_status 	= (isset($request->date_status) && (!empty($request->date_status)) ? $request->date_status : "");
			$is_approval 	= (isset($request->is_approval) && (!empty($request->is_approval)) ? $request->is_approval : "");
			$start_date 	= (isset($request->start_date) && (!empty($request->start_date)) ? $request->start_date : "");
			$end_date 		= (isset($request->end_date) && (!empty($request->end_date)) ? $request->end_date : "");
			$request->request->add(['web' => 1,'user' => $user,'export' => 1]);
			$data 			= VendorPOInvoiceMaster::exportInvoiceList($request,$user_type,$user_id);
			$myFile 		= view('company::export.invoice-export')->with('data', $data);
			$filename 		= 'Invoice-'.date('Y-m-d').'.xls';
			$response 		= array('name' => $filename, //no extention needed
									'file' => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($myFile));
			return $response;		
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: invoice export excel
	Date 	: 30 Dec 2022
	Author 	: Arun
	*/
	public function getAccountingExport(Request $request)
	{	
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;
			$inv_number		= (isset($request->inv_number) && (!empty($request->inv_number)) ? $request->inv_number : "");
			$po_number 		= (isset($request->po_number) && (!empty($request->po_number)) ? $request->po_number : "");
			$vendor_code 	= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : "");
			$name 			= (isset($request->name) && (!empty($request->name)) ? $request->name : "");
			$date_status 	= (isset($request->date_status) && (!empty($request->date_status)) ? $request->date_status : "");
			$is_approval 	= (isset($request->is_approval) && (!empty($request->is_approval)) ? $request->is_approval : "");
			$start_date 	= (isset($request->start_date) && (!empty($request->start_date)) ? $request->start_date : "");
			$end_date 		= (isset($request->end_date) && (!empty($request->end_date)) ? $request->end_date : "");
			$request->request->add(['web' => 1,'user' => $user,'export' => 1]);		
			$data 			= VendorPOInvoiceMaster::invoiceList($request,$user_type,$user_id);
			$myFile 		= view('company::export.invoice-accounting-report-export')->with('data', $data);
			$filename 		= 'Invoice-'.date('Y-m-d').'.xls';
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
	Use 	: invoice export excel
	Date 	: 3 oct 2022
	Author 	: Arun
	*/
	public function exportAccountingInvoice(Request $request)
	{
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 		= COMPANY_USER_TYPE;
			$invoice_id 	= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? $request->invoice_id : "");
			$request->request->add(['web' => 1]);
			if(!empty($invoice_id) && count($invoice_id) > 0){
				// VendorPOInvoiceMaster::whereIn('id',$invoice_id)->update(['payment_status' => 1]);
			}

			/*if(!empty($invoice_id)){
				$total_amount 	= VendorPOInvoiceMaster::whereIn('id',$invoice_id)->value(DB::raw("sum(net_amount)"));
				$invoicePayment = new InvoicePaymentMaster;
				$invoicePayment->generated_date = Carbon::now();
				$invoicePayment->total_invoice_amt = $total_amount;
				$invoicePayment->available_invoice_amt = $total_amount;
				$invoicePayment->total_paid_amt = 0;
				$invoicePayment->total_tds_amt = 0;
				$invoicePayment->created_by = $user_id;
				$invoicePayment->created_at = Carbon::now();
				if($invoicePayment->save()){
					$payment_id = $invoicePayment->id;
					foreach($invoice_id as $key => $invoice_id_value){
						$paymentMapping = new InvoicePaymentMapping;
						$paymentMapping->payment_id = $payment_id;
						$paymentMapping->invoice_id = $invoice_id_value;
						$paymentMapping->status 	= 0;
						$paymentMapping->created_by = $user_id;
						$paymentMapping->created_at = Carbon::now();
						$paymentMapping->save();
					}
				}
			}*/

			$data 			= VendorPOInvoiceMaster::accountingExportList($request,$user_type,$user_id,$invoice_id);
			
			$myFile 		= view('company::export.invoice-accounting-export')->with('data', $data);
			$filename 		= 'Invoice-'.date('Y-m-d').'.xls';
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
	Use 	: invoice export excel
	Date 	: 3 oct 2022
	Author 	: Arun
	*/
	public function exportAccountingTransporterInvoice(Request $request)
	{
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 		= COMPANY_USER_TYPE;
			$invoice_id 	= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? $request->invoice_id : "");
			$request->request->add(['web' => 1]);
			if(!empty($invoice_id) && count($invoice_id) > 0){
				// VendorPOInvoiceMaster::whereIn('id',$invoice_id)->update(['payment_status' => 1]);
			}

			$data 			= VendorPOInvoiceMaster::accountingExportList($request,$user_type,$user_id,$invoice_id);
			
			$myFile 		= view('company::export.transporter-invoice-accounting-export')->with('data', $data);
			$filename 		= 'Invoice-'.date('Y-m-d').'.xls';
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
	Use 	: Generate Payment Sheet from Invoice.
	Date 	: 21 Nov 2022
	Author 	: Arun
	*/
	public function generatePaymentSheetV2(Request $request)
	{
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 		= COMPANY_USER_TYPE;
			$invoice_id 	= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? $request->invoice_id : "");
			$request->request->add(['web' => 1]);
			if(!empty($invoice_id) && count($invoice_id) > 0){
				// VendorPOInvoiceMaster::whereIn('id',$invoice_id)->update(['payment_status' => 1]);






			}

			if(!empty($invoice_id)){
				/*$total_amount 	= VendorPOInvoiceMaster::whereIn('id',$invoice_id)->value(DB::raw("sum(net_amount)"));
				$invoicePayment = new InvoicePaymentMaster;
				$invoicePayment->generated_date = Carbon::now();
				$invoicePayment->total_invoice_amt = $total_amount;
				$invoicePayment->available_invoice_amt = $total_amount;
				$invoicePayment->total_paid_amt = 0;
				$invoicePayment->total_tds_amt = 0;
				$invoicePayment->created_by = $user_id;
				$invoicePayment->created_at = Carbon::now();
				if($invoicePayment->save()){
					$payment_id = $invoicePayment->id;
					foreach($invoice_id as $key => $invoice_id_value){
						$paymentMapping = new InvoicePaymentMapping;
						$paymentMapping->payment_id = $payment_id;
						$paymentMapping->invoice_id = $invoice_id_value;
						$paymentMapping->status 	= 0;
						$paymentMapping->created_by = $user_id;
						$paymentMapping->created_at = Carbon::now();
						$paymentMapping->save();
					}
				}*/
			}

			$data 			= VendorPOInvoiceMaster::paymentExportList($request,$user_type,$user_id,$invoice_id);

			$csv_filename = "payment_".date("Y-m-d_H-i",time()).".csv";
			$csvData = "Bank Name,Bank Account Number,IFSC ,Email,Date,Type,Document Number,Name,Account,Memo,Status,Amount,Due Amount,Due Date/Receive By,Days Open,Department,Class,Location,Internal ID,Remark";
			if(!empty($data)){
				foreach($data as $key => $value){
					
					$csvData .= "\n".$value->name_of_bank.",".$value->vendor_account_no.",".$value->ifsc_code.",".$value->email.",,Bill,".$value->invoice_no.",".$value->ons_code." ".$value->vendor_name.",132000 Trade Payable,,Open,".$value->net_amount.",".($value->net_amount - $value->advance_amount).",".$value->payment_date.",,".$value->net_suit_department.",".$value->net_suit_class.",".$value->location.",".$value->invoice_reference_no.",".$value->location.": ".$value->cost_type;
				}
			}
			$file = storage_path('app/public/payment/').$csv_filename;
			file_put_contents($file, $csvData);
			$url = "https://staging-bams.nepra.co.in/storage/payment/".$csv_filename;
			$msg = "Success";
			return sendResponse($url,$msg,SUCCESS);
			exit;
			
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}
	/*
	Use 	: Generate Payment Sheet from Invoice.
	Date 	: 21 Nov 2022
	Author 	: Arun
	*/
	public function GenerateAccountingExportSheet(Request $request)
	{
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 		= COMPANY_USER_TYPE;
			$invoice_id 	= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? $request->invoice_id : "");
			$from_po 		= (isset($request->from_po) && (!empty($request->from_po)) ? $request->from_po : 0);
			$request->request->add(['web' => 1]);
			if(!empty($invoice_id) && count($invoice_id) > 0){
				if($from_po == 1){

				}else{
					$data = VendorPOInvoiceMaster::paymentExportList($request,$user_type,$user_id,$invoice_id);
				}
				$csv_filename 	= "payment_".rand()."_".time().".csv";
				$csvData 		= "Reference No.,Vendor Name,Date,Memo,Approval status,Next Approver,Vendor Invoice Date,Department,Class,Location,Place of Supply,	Expense Account,Amount,Memo,Department,Class,Location,INDIA TAX SECTION CODE,INDIA TAX HSN OR SAC CODE, INDIA TAX NATURE,SGST,CGST,IGST,BAMS Trn ID";
				$file = storage_path('app/public/accounting_export/').$csv_filename;
				$path = storage_path('app/public/accounting_export');
				if(!file_exists($path)){
					mkdir($path, 0777,true);
				}
				if(!empty($data)){
					$export_id 	= AccountingExportSheetMaster::AddAccountingExportSheetMaster("accounting_export",$csv_filename,$user_id);
					
					$i = 1;
					foreach($data as $key => $value){
						$branch 		= CompanyBranch::find($value->shipping_address_id);
						$state 			= (isset($branch->state_name) && !empty($branch->state_name)) ? $branch->state_name : "";
						$gst_code 		= "";
						if($branch){
							$gst_code 	= \DB::table("state_master")->where("state_id",$branch->state)->value("gst_state_code_id");
						}
						$state 			= (!empty($gst_code)) ? $gst_code."-".$state : $state;
						$status_name 	= $value->status;
						$currentDate 	= date("d-m-Y");
						// prd($value);
						if($status_name == 0)
						{
							$status = "Pending";
						}
						if($status_name == 1)
						{
							$status = "Approved";
						}
						if($status_name == 2)
						{
							$status = "Rejected";
						}
						if($status_name == 3)
						{
							$status = "Closed";
						}
						if($status_name == 4)
						{
							$status = "Checked";
						}
						if($status_name == 5)
						{
							$status = "Verified";
						}
						$hsn_code 		= VendorPOItem::where("po_id",$value->po_id)->where("item_id",$value->item_id)->value("hsn_code");
						$due_amount 	= ($value->net_amount - $value->advance_amount);
						$due_amount 	= ($value->item_gross_amount);
						$vendor_name 	= (!empty($value->ons_code)) ? $value->ons_code." ".$value->vendor_name : $value->vendor_name;
						$csvData .= "\n".$value->invoice_no.",".$vendor_name.",".$currentDate.",,".$status.", ,".$value->invoice_date.",".$value->net_suit_department.",".$value->net_suit_class.",".$value->location.",".$state.",".$value->expense_type.",".$due_amount.",,".$value->net_suit_department.",".$value->net_suit_class.",".$value->location.",".$value->section_name.",".$hsn_code.",service,".$value->item_sgst_amount.",".$value->item_cgst_amount.",".$value->item_igst_amount.",".$value->invoice_reference_no;
						
						if($export_id > 0){
							AccountingExportSheetDetailMaster::AddAccountingExportSheetDetailMaster($export_id,$value->invoice_reference_no,2,$value->id,$value->po_id,$due_amount,$user_id);
						}
						$i++;
					}
				}
				file_put_contents($file, $csvData);
			}

			$url = url("/")."/storage/accounting_export/".$csv_filename;
			$msg = "Success";
			return sendResponse($url,$msg,SUCCESS);
			
			
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}


	/*
	Use 	: Get Invoice Details By ID
	Date 	: 13 May 2022
	Author 	: Axay Shah
	*/
	public function InvoiceDetailByID(Request $request){
		
		$data 	= [];
		try {
			$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_id	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$invoice_id = (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
			$request->request->add(['user' => $user]);
			$data 		= VendorPOInvoiceMaster::invoiceGetById($request,$user_id,$invoice_id);
			$sameItemWithRate 	= VendorPOInvoiceMaster::getSameItemRate($invoice_id);
			$businessSegments	= CompanyParameter::getParameterList(BUSINESS_SEGMENT,'para_sort_order');
			return view('company::po.invoice-detail',["data" => $data,"sameItemWithRate" => $sameItemWithRate, "businessSegments" 	=> $businessSegments]);
		}
		catch (\Exception $e) {
			prd($e->getMessage());
		}
	}

	/*
	Use 	: invoice Approve
	Date 	: 20 feb 2022
	Author 	: Hasmukhi
	*/
	public function invoiceApprove(VendorInvoiceApproveRequest $request){
		try {
			$invoice_id 	= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? decode($request->invoice_id) : 0);
			$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$approve_flag 	= (isset($request->approve_flag) && (!empty($request->approve_flag)) ? $request->approve_flag : 0);
			$ho_approve_flag 	= (isset($request->ho_approve_flag) && (!empty($request->ho_approve_flag)) ? $request->ho_approve_flag : 0);
			$verify_flag 	= (isset($request->verify_flag) && (!empty($request->verify_flag)) ? $request->verify_flag : 0);
			$checked_flag 	= (isset($request->checked_flag) && (!empty($request->checked_flag)) ? $request->checked_flag : 0);
			$audited_flag 	= (isset($request->audited_flag) && (!empty($request->audited_flag)) ? $request->audited_flag : 0);
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user_type 		= COMPANY_USER_TYPE;
			$data 			= VendorPOInvoiceMaster::approveInvoice($request,$invoice_id,$user_id,$user_type);
			if ($data > 0) {
				$msg 		= trans('message.NOT_GET_STATUS',array("name" => INVOICE));
				if($approve_flag == 1){
					$msg 	= ($status == 1) ? trans('message.APPROVED',array("name" => INVOICE)) : trans('message.REJECTED',array("name" => INVOICE));
				} else if($ho_approve_flag == 1){
					$msg 	= ($status == 1) ? trans('message.APPROVED',array("name" => INVOICE)) : trans('message.REJECTED',array("name" => INVOICE));
				} else if($verify_flag == 1) {
					$msg 	= ($status == 1) ? trans('message.VERIFIED',array("name" => INVOICE)) : trans('message.REJECTED',array("name" => INVOICE));
				} else if($checked_flag == 1) {
					$msg 	= ($status == 1) ? trans('message.CHECKED',array("name" => INVOICE)) : trans('message.REJECTED',array("name" => INVOICE));
				} else if($audited_flag == 1) {
					$msg 	= ($status == 1) ? trans('message.AUDITED',array("name" => INVOICE)) : trans('message.REJECTED',array("name" => INVOICE));
				}
				return sendResponse($data,$msg,SUCCESS);
			} else {
				return sendResponse($data,trans('message.RECORD_NOT_FOUND',array("name" => INVOICE)),ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}    	
	}	

	/*
	Use 	: Get Invoice Details For Accounting
	Date 	: 14 September 2022
	Author 	: Axay Shah
	*/
	public function InvoiceAccountingDetails(Request $request){
		$data 	= [];
		try {
			$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_id	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$invoice_id = (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
			$request->request->add(['user' => $user]);
			$data 			= VendorPOInvoiceMaster::invoiceGetById($request,$user_id,$invoice_id);
			$ClassData 		= NetSuitClassMaster::GetClassList();
			$DepartmentData = NetSuitDepartmentMaster::GetDepartmentList();
			$ExpenseData 	= NetSuitExpenseMaster::GetExpenseList();
			$TdsSection 	= NetSuitTdsSectionMaster::GetTdsSectionList();
			$businessSegments	= CompanyParameter::getParameterList(BUSINESS_SEGMENT,'para_sort_order');
			return view('company::po.invoice-accounting-detail',["data" => $data,"ClassData"=>$ClassData,"DepartmentData"=>$DepartmentData,"ExpenseData"=>$ExpenseData,"TdsSection"=>$TdsSection,"businessSegments" => $businessSegments]);
		}
		catch (\Exception $e) {
			prd($e->getMessage());
		}
	}

	/*
	Use 	: Get Invoice Details For Accounting
	Date 	: 14 September 2022
	Author 	: Axay Shah
	*/
	public function StoreInvoiceAccountingData(Request $request){
		$data 	= [];
		try {
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_id		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$invoice_id 	= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
			$request->request->add(['user' => $user]);
			$data 			= VendorPOInvoiceMaster::StoreInvoiceAccountingData($request);
			$msg 			= ($data) ? "Invoice Accounting updated successfully" : "Something went wrong";
			$response 		= ($data) ? sendResponse($data,$msg,SUCCESS) : sendError($msg,[],INTERNAL_SERVER_ERROR);;
			return $response;
		}
		catch (\Exception $e) {
			return sendError($e->getMessage()." ".$e->getLine()." ".$e->getFile(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: view Invoice Payment list
	Date 	: 30 Sep 2022
	Author 	: Arun Baghel
	*/
	public function invoiceAccountingList(Request $request, $payment_due=0, $location=0){
		$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_id 		= $user->companyuserid;
		$company_id 	= $user->company_id;
		$payment_due 	= decode($payment_due);
		$user_type 		= COMPANY_USER_TYPE;
		$locationID 	= (!empty($location))?decode($location):'';
		$costTypeList 	= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_id');
		$classList 		= NetSuitClassMaster::GetClassList();
		$departmentList = NetSuitDepartmentMaster::GetDepartmentList();
		$location 		= CompanyBranch::GetLocationList();
		$is_accounting 	= ($payment_due > 0) ? 1 : "-1";
		$payment_OverDue_count		= VendorPOInvoiceMaster::paymentDueCount($user_id,$locationID);
		$isInvoiceAccountingRight	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceAccounting,false,0,$user_type) == PERMISSION_ACCESS_CODE) ? true : false;
		$msmeActiveInvoice 	= (!empty($request->msmeActive)) ? decode($request->msmeActive) : "";
		$is_msme_act 		= (!empty($msmeActiveInvoice) && $msmeActiveInvoice == 1) ? 1 : "";
		$is_approval 		= (!empty($msmeActiveInvoice) && $msmeActiveInvoice == 1) ? 1 : "";
		$CompanyProjects	= CompanyProjects::getCompanyProjectDropdown($company_id);
		return view('company::invoice.accounting-list',["CostTypeList" => $costTypeList,"classList" => $classList,"departmentList" => $departmentList,"location"=>$location,"is_transporter_invoice"=>0,"is_accounting"=>$is_accounting,"payment_due" => $payment_due,"locationID" => $locationID,"payment_OverDue_count" => $payment_OverDue_count,"isInvoiceAccountingRight" => $isInvoiceAccountingRight,"is_msme_act" => $is_msme_act,"is_approval"=>$is_approval,"CompanyProjects" => $CompanyProjects]);
	}

	/*
	Use 	: Get Invoice Payment List
	Date 	: 30 Sep 2022
	Author 	: Arun Baghel
	*/
	public function getInvoiceAccountingList(Request $request){
		$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 	= COMPANY_USER_TYPE;
		$request->request->add(['user' => $user]);
		$data 		= VendorPOInvoiceMaster::accountingListWeb($request,$user_type,$user_id);
		return $data;
	}

	/*
	Use 	: Transporter invoice listing
	Date 	: 22 Nov 2022
	Author 	: Arun Baghel
	*/
	public function invoiceTransporterList(Request $request){
		$costTypeList= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_id');
		return view('company::invoice.transporter-list',["CostTypeList" => $costTypeList]);
	}

	/*
	Use 	: Get Invoice Transporter List
	Date 	: 22 Nov 2022
	Author 	: Arun Baghel
	*/
	public function getInvoiceTransporterList(Request $request){
		$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 	= COMPANY_USER_TYPE;
		$request->request->add(['user' => $user,'is_transporter' => 1]);
		$data 		= VendorPOInvoiceMaster::transporterListWeb($request,$user_type,$user_id);
		return $data;
	}

	public function TransporterinvoiceAccountingList(Request $request){

		$costTypeList 	= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_id');
		$classList 		= NetSuitClassMaster::GetClassList();
		$departmentList = NetSuitDepartmentMaster::GetDepartmentList();
		$location 		= CompanyBranch::GetLocationList();
		return view('company::invoice.transporter-adv-amt-invoice-accounting-list',["CostTypeList" => $costTypeList,"classList" => $classList,"departmentList" => $departmentList,"location"=>$location,"is_transporter_invoice"=>1,"is_accounting"=>0]);
	}
	/*
	Use 	: Get Invoice Payment List
	Date 	: 30 Sep 2022
	Author 	: Arun Baghel
	*/
	public function getTransferInvoiceAccountingList(Request $request){
		$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 	= COMPANY_USER_TYPE;
		$request->request->add(['user' => $user,'is_transporter_invoice' => 1]);
		//$data 		= VendorPOInvoiceMaster::invoiceListWeb($request,$user_type,$user_id);
		$data 		= VendorPOInvoiceMaster::accountingListWeb($request,$user_type,$user_id);
		return $data;
	}
	/*
	Use 	: Get Invoice Payment List
	Date 	: 30 Sep 2022
	Author 	: Arun Baghel
	*/
	public function hardCopyReceived(Request $request){
		$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$status 	= (isset($request->status) && !empty($request->status)) ? $request->status : 0;
		$user_type 	= COMPANY_USER_TYPE;
		$invoice_id = (isset($request->invoice_id) && !empty($request->invoice_id)) ? $request->invoice_id : 0;
		$data 		= VendorPOInvoiceMaster::hardCopyReceived($invoice_id,$status,$user_id);
		$res 		= ($data) ?  sendResponse($data, trans('message.HARD_COPY_RECEIVED')) :  sendError(trans('message.ERROR'),[],ERROR_STATUS);
		return $res;
	}
	/*
	Use 	: Reject Invoice From Accounting
	Date 	: 29 December 2022
	Author 	: Axay Shah
	*/
	public function RejectInvoiceFromAccounting(InvoiceAccountingRequest $request){
		$data 	= [];
		try {
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_id		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$request->request->add(['user' => $user]);
			$data 			= VendorPOInvoiceMaster::RejectInvoiceFromAccounting($request,$user_id);
			$msg 			= ($data) ? "Invoice rejected successfully" : "Something went wrong";
			$response 		= ($data) ? sendResponse($data,$msg,SUCCESS) : sendError($msg,[],INTERNAL_SERVER_ERROR);;
			return $response;
		}
		catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Check same invoice no exist or Not
	Date 	: 14 Feb 2023
	Author 	: Arun
	*/
	public function checkInvoiceNo(Request $request)
	{
		$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 		= COMPANY_USER_TYPE;
		$web 			= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$request->merge(["user_type" => $user_type]);
		$invoiceData 	= VendorPOInvoiceMaster::checkInvoiceNo($request);
		if($web == 1){
			return $invoiceData;
		} else {
			return sendResponse($invoiceData,'Same Invoice No List');
		}
	}

	/*
	Use 	: TDS Calculation
	Date 	: 13 March 2023
	Author 	: Arun
	*/
	public function tdsAmountCalculation(Request $request)
	{
		$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 		= COMPANY_USER_TYPE;
		$vendor_id 		= (isset($request->vendor_id) && !empty($request->vendor_id)) ? $request->vendor_id : 0;
		$invoice_id 	= (isset($request->invoice_id) && !empty($request->invoice_id)) ? $request->invoice_id : 0;
		$tds_id 		= (isset($request->tds_id) && !empty($request->tds_id)) ? $request->tds_id : 0;
		$DATA 			= TdsSectionRules::CalculateTDS($request);
		return sendResponse($DATA,'Amount Found');;
	}

	/*
	Use 	: Po Invoice Change Date
	Date 	: 17/12/2024
	Author 	: Nishit
	*/
	public function changeDate(Request $request)
	{
		$user_type 	= COMPANY_USER_TYPE;
		if($request->id){
			$vendor_id 	= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
		}
		$request->request->add(['user_type' => $user_type]);
		$vendor 	= VendorPOInvoiceMaster::ChangeDate($request,$vendor_id);
		
		return sendResponse($vendor,'Vendor Invoice Change Date.');
	} 

	/*
	Use 	: Change status
	Date 	: 10/02/2025
	Author 	: Nishit
	*/
	public function changeStatus(Request $request)
	{
		$company_id	= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 	= COMPANY_USER_TYPE;
		if($request->id){
			$vendor_id 	= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
		}else{
			$vendor_id 	= (isset($request->vendorId) && (!empty($request->vendorId)) ? $request->vendorId : 0);
		}

		$request->request->add(['user_type' => $user_type]);
		$vendor 	= VendorPOInvoiceMaster::ChangeStatus($request,$vendor_id);
		if ($request->status == 0) {
			return sendResponse($vendor,'Invoice Marked as Pending.');
		} else {
			return sendResponse($vendor,'Invoice Marked as Rejected.');
		}
		return sendError('Error while changing vendor status.',$vendor);
	}
}
