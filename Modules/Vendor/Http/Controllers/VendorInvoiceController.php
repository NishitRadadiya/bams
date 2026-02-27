<?php

namespace Modules\Vendor\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\PoGrnMaster;
use Modules\Company\Entities\PoGrnItems;
use Modules\Company\Http\Requests\VendorInvoiceRequest;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Http\Requests\VendorDirectInvoiceRequest;
use Carbon\Carbon;
use DB;
use Auth;

class VendorInvoiceController extends Controller
{
	/*
	Use 	: view of show PO
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function invoiceCreate(Request $request,$invoice_id=0) {
		$user_id 		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
		$user 			= Auth::guard(VENDOR_GUARD_WEB)->user();
		$user_type 		= VENDOR_TYPE;
		$deocde_po_id 	= decode($invoice_id);
		$request->request->add(["user" => $user,'po_id'=>$deocde_po_id]);
		$PO				= VendorPO::getById($request, $user_type, $user_id, $deocde_po_id,1);
		$po_date_lr 	= $PO->created_at->format('Y-m-d H:i:s');
// dd($PO);
		if(isset($PO->lr_record_id) && $PO->lr_record_id > 0 && ($po_date_lr >= DISPATCH_MIN_DATE)) {
			return view('vendor::po.transporter-invoice-create',["po_id"=> $invoice_id,"PO"=> $PO,"invoice_id" 	=> 0]);
		} else {
			return view('vendor::po.invoice-create',[	"po_id" 		=> $invoice_id,
														"PO"			=> $PO,
														"invoice_id" 	=> 0
													]);
		}
	}

	/*
	Use 	: Invoice create from grn
	Date 	: 16 Sep 2022
	Author 	: Arun
	*/
	public function grnInvoiceCreate(Request $request,$invoice_id=0,$grn_id=0) {
		$user_id 		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
		$user 			= Auth::guard(VENDOR_GUARD_WEB)->user();
		$user_type 		= VENDOR_TYPE;
		$deocde_po_id 	= decode($invoice_id);
		$deocde_grn_id 	= decode($grn_id);
		$request->request->add(["user" => $user,'po_id' => $deocde_po_id,'grn_id' => $deocde_grn_id]);
		$GRN			= PoGrnMaster::grnList($request,$user_type,$user_id);
		return view('vendor::po.grn-invoice-create',[	"po_id" 	=> $invoice_id,
													"GRN"		=> $GRN,
													"grn_id"	=>	$grn_id,
													"invoice_id"=> 0
												]);
	}

	/*
	Use 	: edit of show PO
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function invoiceEdit(Request $request,$invoice_id=0) {
		$user_id 			= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
		$user 				= Auth::guard(VENDOR_GUARD_WEB)->user();
		$user_type 			= COMPANY_USER_TYPE;
		$deocde_invoice_id 	= decode($invoice_id);
		$request->request->add(["user" => $user,'po_id' => $deocde_invoice_id]);
		$PO					= VendorPOInvoiceMaster::invoiceGetById($request, $user_id, $deocde_invoice_id,true);
		$po_date_lr 		= Carbon::parse($PO->po_created_at)->format('Y-m-d');
		if(isset($PO->lr_record_id) && $PO->lr_record_id > 0 && ($po_date_lr >= DISPATCH_MIN_DATE)) {
			return view('vendor::po.transporter-invoice-create',["invoice_id"=> $invoice_id,"PO"=> $PO]);
		} else {
			return view('vendor::po.invoice-create',["invoice_id" => $invoice_id, "PO" => $PO ]);
		}
	}

	/*
	Use 	: view of show PO
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function invoiceSave(VendorInvoiceRequest $request){
		try {
			// dd($request->all());
			$user_id 		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
			$user 			= Auth::guard(VENDOR_GUARD_WEB)->user();
			$user_type 		= VENDOR_TYPE;
			$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? decode($request->po_id) : 0);
			$grn_id 		= (isset($request->grn_id) && (!empty($request->grn_id)) ? $request->grn_id : 0);
			$invoice_id 	= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? decode($request->invoice_id) : 0);
			$invoice_date	= (isset($request->invoice_date) && (!empty($request->invoice_date)) ? date('Y-m-d',strtotime($request->invoice_date)) : "");
			$item 			= (isset($request->item) && (!empty($request->item)) ? $request->item : "");
			$dispatchData 	= (isset($request->dispatchData) && (!empty($request->dispatchData)) ? $request->dispatchData : "");
			$chk 			= (isset($request->chk) && (!empty($request->chk)) ? $request->chk : array());
			$dispatch_chk 	= (isset($request->dispatch_chk) && (!empty($request->dispatch_chk)) ? $request->dispatch_chk : array());
			$checked_item 	= array(); 
			$checked_dispatch 	= array(); 
			if (!empty($chk) && count($chk) > 0) {
				foreach($item as $key=>$value){
					if (in_array($value['id'], $chk)) {
						$checked_item[] = $value;
					}
				}
				$request->merge(['item' => $checked_item]);
			}
			if(!is_array($dispatchData)){
				$dispatchData 		= json_decode($dispatchData,true);
			}
			if (!empty($dispatch_chk) && count($dispatch_chk) > 0) {
				foreach($dispatchData as $dkey=>$dvalue){
					if (in_array($dkey, $dispatch_chk)) {
						$checked_dispatch[] = $dvalue;
					}
				}
				$request->merge(['dispatchData' => $checked_dispatch]);
			}

			$request->request->add(["user_id" => $user_id,"user"=>$user,"po_id"=>$po_id,"grn_id" => $grn_id,"invoice_id" => $invoice_id, "invoice_date"=>$invoice_date]);
			// dd($request->all());
			$data['id'] 	=  VendorPOInvoiceMaster::invoiceCreate($request,$user_id,$user_type);
			$data['url'] 	= route('vendor.po.invoice-list');
			// dd($data);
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
	public function invoiceList(Request $request, $status=null){
		$user 	= Auth::guard(VENDOR_GUARD_WEB)->user();
		$user_generate_invoice 	= Auth::guard(VENDOR_GUARD_WEB)->user()->can_invoice_generate;
		$regional_segment = $user->regional_segment;
		$is_approval = (!empty($status))?decode($status):'';
		return view('vendor::po.invoice-list',["is_approval" => $is_approval, "user_generate_invoice" => $user_generate_invoice,"regional_segment" => $regional_segment]);
	}

	/*
	Use 	: get invoice list
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function getInvoiceList(Request $request){
		$user_id 	= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
		$user 		= Auth::guard(VENDOR_GUARD_WEB)->user();
		$user_type 	= VENDOR_TYPE;
		$request->request->add(['user' => $user]);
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
			$pdf 		= PDF::loadView('vendor::pdf.po_invoice',compact('data'));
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
	Use 	: Get Invoice Details By ID
	Date 	: 13 May 2022
	Author 	: Axay Shah
	*/
	public function InvoiceDetailByID(Request $request){
		$data 	= [];
		try {
			$invoice_id = (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
			$data 		= VendorPOInvoiceMaster::invoiceGetById($request,0,$invoice_id);
			return view('vendor::po.invoice-detail',["data" => $data]);
		}
		catch (\Exception $e) {
			prd($e->getMessage());
		}
	}

	/*
	Use 	: Get grn Item list
	Date 	: 28 Sep 2022
	Author 	: Arun
	*/
	public function grnItemList(Request $request) {
		$user_id 	= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
		$user 		= Auth::guard(VENDOR_GUARD_WEB)->user();
		$user_type 	= VENDOR_TYPE;
		$GRNItems		= PoGrnItems::grnItemList($request);
		return sendResponse($GRNItems,'GRN Item List');
	}

	/*
	Use 	: Create Invoice
	Date 	: 10/02/2023
	Author 	: Hardik
	*/
	public function createDirectInvoice(Request $request,$invoice_id=0) {
		$user_id 		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
		$user 			= Auth::guard(VENDOR_GUARD_WEB)->user();

		if(isset($user) && empty($user->can_invoice_generate)){
			return redirect()->route('vendor.po.invoice-list')->with('message',"You don't have permission to generate invoice" );
		}

		$user_type 		= VENDOR_TYPE;
		$CostTypeList	= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_id');
		$request->request->add(['is_approval' => 1,'status' => 1,'is_active' => 1,'vendor_id' => $user_id]);
		$VendorData 		= VendorMaster::getAll($request);
		$CompnyBranchData 	= CompanyBranch::getAll($request);
		$VendorBranchData 	= VendorBranches::getAll($request);
		$BranchData 		= VendorBranches::autoComplateVendorBranch($request);
		$AdvanceType 		= CompanyParameter::getParameterList(ADVANCE_TYPE_PARAMETER,'para_id');
		$UOMList			= CompanyParameter::getParameterList(UOM_PARAMETER,'para_id');
		$currencyList		= CompanyParameter::getParameterList(CURRENCY_PARAMETER,'para_sort_order');
		return view('vendor::invoice.create',[	"user" 				=> $user,
												"user_id"			=> $user_id,
												"user_type"			=> $user_type,
												"CostTypeList" 		=> $CostTypeList,
												"VendorData" 		=> $VendorData,
												"CompnyBranchData" 	=> $CompnyBranchData,
												"VendorBranchData" 	=> $VendorBranchData,
												"AdvanceType" 		=> $AdvanceType,
												"UOMList" 			=> $UOMList,
												"BranchData"		=> $BranchData,
												"currencyList" 		=> $currencyList
											]);
	}

	/*
	Use 	: Vendor Store Direct Invoice
	Date 	: 13/02/23
	Author 	: Hardik
	*/
	public function storeInvoice(VendorDirectInvoiceRequest $request){
		try {
			$user_id 		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
			$user 			= Auth::guard(VENDOR_GUARD_WEB)->user();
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
			$data['id'] 	=  	VendorPOInvoiceMaster::directInvoiceCreate($request,$company_user_id);
			$data['url'] 	= 	route('vendor.po.invoice-list');
			if(isset($data['id']) && !empty($data['id'])){
				return sendResponse($data,'Invoice Generated Successfully.');
			}
			return sendError('Error',$data);
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Check same invoice no exist or Not
	Date 	: 17 Feb 2023
	Author 	: Arun
	*/
	public function checkInvoiceNo(Request $request)
	{
		$user_id 		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
		$user_type 		= VENDOR_TYPE;
		$web 			= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$request->merge(["user_type" => $user_type]);
		$invoiceData 	= VendorPOInvoiceMaster::checkInvoiceNo($request);
		if($web == 1){
			return $invoiceData;
		} else {
			return sendResponse($invoiceData,'Same Invoice No List');
		}
	}
}
