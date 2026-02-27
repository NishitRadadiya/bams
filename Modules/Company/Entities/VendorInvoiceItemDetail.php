<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Modules\Company\Entities\VendorItem;
use Modules\Company\Entities\VendorMaster;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\GstStateCodes;
use Modules\Admin\Entities\StateMaster;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\VendorPOItem;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;
use DataTables;
class VendorInvoiceItemDetail extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'vendor_invoice_item_detail';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	true;

	/*
	use 	: Vendor Invoice Item Data
	Author 	: HAsmukhi
	date	: 25 April 2022
	*/
	public static function itemCreate($request,$invoice_id=0,$user_id=0,$gst_registerd=0)
	{
		try {
			$item 				= (isset($request->item) && (!empty($request->item)) ? $request->item : "");
			$po_id 				= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$from_lr 			= (isset($request->from_lr) && (!empty($request->from_lr)) ? $request->from_lr : 0);
			$from_epr 			= (isset($request->from_epr) && (!empty($request->from_epr)) ? $request->from_epr : 0);
			$discount_amount 	= (isset($request->discount_amount) && (!empty($request->discount_amount)) ? $request->discount_amount : 0);

			if(!empty($po_id) && $po_id > 0){
				$po_data 			= VendorPO::where('id',$po_id)->first();
				$vendor_branch_id	= (isset($po_data->vendor_branch_id) && (!empty($po_data->vendor_branch_id)) ? $po_data->vendor_branch_id : 0);
				$branch_id			= (isset($po_data->branch_id) && (!empty($po_data->branch_id)) ? $po_data->branch_id : 0);
				$po_discount_amt 	= (isset($po_data->discount_amount) && (!empty($po_data->discount_amount)) ? $po_data->discount_amount : 0);
				$po_gross_amount 	= (isset($po_data->gross_amount) && (!empty($po_data->gross_amount)) ? $po_data->gross_amount : 0);
				$po_gst_amount 		= (isset($po_data->gst_amount) && (!empty($po_data->gst_amount)) ? $po_data->gst_amount : 0);
				$po_advance_amount 	= (isset($po_data->advance_amount) && (!empty($po_data->advance_amount)) ? $po_data->advance_amount : 0);
				$po_advance_type 	= (isset($po_data->advance_type) && (!empty($po_data->advance_type)) ? $po_data->advance_type : 0);
				$po_advance_in_amount 	= (isset($po_data->advance_in_amount) && (!empty($po_data->advance_in_amount)) ? $po_data->advance_in_amount : 0);
				$advance_amount 	= 0;
				$total_inv_adv_data = VendorPOInvoiceMaster::select(DB::RAW('SUM(advance_amount) as total_invoice_advance_amount'))->where('po_id',$po_id)->where('status','!=',2)->first();
				$total_adv_amt		= (isset($total_inv_adv_data->total_invoice_advance_amount) && (!empty($total_inv_adv_data->total_invoice_advance_amount))) ? $total_inv_adv_data->total_invoice_advance_amount : 0;
			} else {
				$vendor_branch_id	= (isset($request->vendor_branch_id) && (!empty($request->vendor_branch_id)) ? $request->vendor_branch_id : 0);
				$branch_id			= (isset($request->branch_id) && (!empty($request->branch_id)) ? $request->branch_id : 0);
				$discAmt 	= (isset($request->discount_amount) && (!empty($request->discount_amount)) ? $request->discount_amount : 0);
				$advance_amount 	= (isset($request->advance_amount) && (!empty($request->advance_amount)) ? $request->advance_amount : 0);
			}
			if(!is_array($item)){
				$item 		= json_decode($item,true);
			}
			$id 			= 0;
			$final_gross_amt= 0;
			$final_gst_amt	= 0;
			$final_net_amt	= 0;
			$flag 			= false;
			// dd($request->all());
			// die;
			if(!empty($item))
			{
				self::where("invoice_id",$invoice_id)->update(['status' => 2]);
				$gross_amount	= 0;
				$gst_amount		= 0;
				$net_amount		= 0;
				$cgst 			= 0;
				$sgst 			= 0;
				$igst 			= 0;
				$gross_amt		= 0;				
				$gst_amt		= 0;				
				$net_amt		= 0;	
				foreach($item as $key=>$value){
					$company_state_id	= CompanyBranch::where('id',$branch_id)->value('state');
					$com_state_code		= StateMaster::where('state_id',$company_state_id)->value('gst_state_code_id');
					$vendor_state_id	= VendorBranches::where('id',$vendor_branch_id)->value('state');
					$ven_state_code		= StateMaster::where('state_id',$vendor_state_id)->value('gst_state_code_id');
					$ven_state_code		= StateMaster::where('state_id',$vendor_state_id)->value('gst_state_code_id');
					$item_id			= (isset($value["item_id"]) && (!empty($value["item_id"])) ? $value["item_id"] : 0);
					$po_item_id			= (isset($value["id"]) && (!empty($value["id"])) ? $value["id"] : 0);
					$name				= (isset($value["name"]) && (!empty($value["name"])) ? $value["name"] : '');
					$description		= (isset($value["description"]) && (!empty($value["description"])) ? $value["description"] : "");
					$qty				= (isset($value["qty"]) && (!empty($value["qty"])) ? (float)$value["qty"] : 0);
					$rate				= (isset($value["rate"]) && (!empty($value["rate"])) ? (float)$value["rate"] : (float)$value["Trip_Cost"])?? 0;
					$uom				= (isset($value["uom"]) && (!empty($value["uom"])) ? (float)$value["uom"] : 0);
					$hsn_code_id		= (isset($value["hsn_code_id"]) && (!empty($value["hsn_code_id"])) ? (float)$value["hsn_code_id"] : 0);
					$hsn_code			= (isset($value["hsn_code"]) && (!empty($value["hsn_code"])) ? (float)$value["hsn_code"] : '');

					$cgst_amount		= 0;
					$sgst_amount		= 0;
					$igst_amount		= 0;
					$sameState 			= ($com_state_code == $ven_state_code) ? true : false;
					if(!empty($po_id) && $po_id){
						$VendorPOItemData	= VendorPOItem::where('po_id',$po_id)->where('id',$po_item_id)->where('item_id',$item_id)->first();
						if(isset($po_data->labour_contractor_po) && $po_data->labour_contractor_po != 1){
							$rate 				= (isset($VendorPOItemData->rate) && (!empty($VendorPOItemData->rate)) ? (float)$VendorPOItemData->rate : $rate);
						}
						$po_item_id 		= (isset($VendorPOItemData->id) && (!empty($VendorPOItemData->id)) ? $VendorPOItemData->id : 0);
						$uom 				= (isset($VendorPOItemData->uom) && (!empty($VendorPOItemData->uom)) ? (float)$VendorPOItemData->uom : 0);
						if((!empty($from_lr) && $from_lr > 0) || (!empty($from_epr) && $from_epr > 0)){
							$rate				= (isset($value["rate"]) && (!empty($value["rate"])) ? (float)$value["rate"] : 0);
							$uom				= (isset($value["uom"]) && (!empty($value["uom"])) ? (float)$value["uom"] : 0);
							if (!empty($from_epr) && $from_epr > 0) {
								$cgst			= (isset($value["cgst"]) && (!empty($value["cgst"])) ? (float)$value["cgst"] : 0);
								$sgst			= (isset($value["sgst"]) && (!empty($value["sgst"])) ? (float)$value["sgst"] : 0);
								$igst			= (isset($value["igst"]) && (!empty($value["igst"])) ? (float)$value["igst"] : 0);
							} else {
								$cgst 			= (isset($VendorPOItemData->cgst) && (!empty($VendorPOItemData->cgst)) ? (float)$VendorPOItemData->cgst : 0);
								$sgst 			= (isset($VendorPOItemData->sgst) && (!empty($VendorPOItemData->sgst)) ? (float)$VendorPOItemData->sgst : 0);
								$igst 			= (isset($VendorPOItemData->igst) && (!empty($VendorPOItemData->igst)) ? (float)$VendorPOItemData->igst : 0);
							}
						} else {
							if($com_state_code == $ven_state_code){
								$cgst 			= (isset($VendorPOItemData->cgst) && (!empty($VendorPOItemData->cgst)) ? (float)$VendorPOItemData->cgst : 0);
								$sgst 			= (isset($VendorPOItemData->sgst) && (!empty($VendorPOItemData->sgst)) ? (float)$VendorPOItemData->sgst : 0);
							} else {
								$igst 			= (isset($VendorPOItemData->igst) && (!empty($VendorPOItemData->igst)) ? (float)$VendorPOItemData->igst : 0);
							}
						}
					} else {
						if(isset($gst_registerd) && $gst_registerd == 1){
							if($com_state_code == $ven_state_code){
								$cgst 			= (isset($value['cgst']) && (!empty($value['cgst'])) ? (float)$value['cgst'] : 0);
								$sgst 			= (isset($value['sgst']) && (!empty($value['sgst'])) ? (float)$value['sgst'] : 0);
							} else {
								$igst 			= (isset($value['igst']) && (!empty($value['igst'])) ? (float)$value['igst'] : 0);
							}
						} else {
							$cgst = 0;
							$sgst = 0;
							$igst = 0;
						}
					}
					$VendorItemCount 	= VendorItem::where('id',$item_id)->count();

					if((empty($VendorItemCount) && $VendorItemCount == 0) || $item_id == 0){
						$request->merge(['title' => $name ]);
						$item_id = VendorItem::StoreItem($request);
					}
					
					$gst_data 			= [];
					$gst_data 			= GetGSTCalculation($qty,$rate,$sgst,$cgst,$igst,$sameState);
					if(!empty($gst_data)) {
						$gross_amt 		= $gst_data["TOTAL_GR_AMT"];
						$gst_amt 		= $gst_data["TOTAL_GST_AMT"];
						$net_amt 		= $gst_data["TOTAL_NET_AMT"];
						$cgst_amount	= $gst_data["CGST_AMT"];
						$sgst_amount	= $gst_data["SGST_AMT"];
						$igst_amount	= $gst_data["IGST_AMT"];
						$cgst			= $gst_data["CGST_RATE"];
						$sgst			= $gst_data["SGST_RATE"];
						$igst			= $gst_data["IGST_RATE"];
					}
					
					$VendorInvoiceItem 					= new self;
					$VendorInvoiceItem->invoice_id 		= $invoice_id;
					$VendorInvoiceItem->item_id 		= $item_id;
					$VendorInvoiceItem->po_item_id 		= $po_item_id;
					$VendorInvoiceItem->hsn_code_id 	= $hsn_code_id;
					$VendorInvoiceItem->hsn_code 		= $hsn_code;
					$VendorInvoiceItem->description 	= $description;
					$VendorInvoiceItem->qty 			= $qty;
					$VendorInvoiceItem->rate 			= $rate;
					$VendorInvoiceItem->uom 			= $uom;
					$VendorInvoiceItem->cgst 			= $cgst;
					$VendorInvoiceItem->cgst_amount 	= $cgst_amount;
					$VendorInvoiceItem->sgst 			= $sgst;
					$VendorInvoiceItem->sgst_amount 	= $sgst_amount;
					$VendorInvoiceItem->igst 			= $igst;
					$VendorInvoiceItem->igst_amount 	= $igst_amount;
					$VendorInvoiceItem->same_state_flag	= $sameState;
					$VendorInvoiceItem->gross_amount	= $gross_amt;
					$VendorInvoiceItem->gst_amount 		= $gst_amt;
					$VendorInvoiceItem->net_amount 		= $net_amt;
					$VendorInvoiceItem->created_by		= $user_id;
					$VendorInvoiceItem->updated_by		= $user_id;
					// print_r($rate);
					// die;
					$VendorInvoiceItem->save();
					$id 			=  $VendorInvoiceItem->id;					
					
					$gross_amount 	+= $gross_amt;
					$gst_amount 	+= $gst_amt;
					$net_amount 	+= $net_amt;
				}
				if(!empty($po_id) && $po_id > 0){
					$calcPerc 			= ($po_discount_amt) / ($po_gross_amount + $po_gst_amount);
					$discAmt 			= (($gross_amount + $gst_amount) * $calcPerc);

					$final_net_amt		= ($gross_amount + $gst_amount) - $discAmt;

					if((!empty($from_lr) && $from_lr > 0) || (!empty($from_epr) && $from_epr > 0)){
						if($po_advance_type == PERCENTAGE_PARAMETER) {
							$advance_amount 	= round((float)($gross_amount * $po_advance_in_amount) /100 ,2);
						} else if($po_advance_type == AMOUNT_PARAMETER) {
							$advance_amount 	= $po_advance_in_amount;
						}
					} else {
						$advance_amount 	= $po_advance_amount - $total_adv_amt;
						if($advance_amount >= $gross_amount) {
							$advance_amount = $gross_amount;
						}
					}
				} else {
					$final_net_amt		= ((float)$gross_amount + (float)$gst_amount) - (float)$discAmt;
				}
				VendorPOInvoiceMaster::where('id',$invoice_id)
					->update([	'gross_amount' 	=> $gross_amount,
						'gst_amount' 	=> $gst_amount, 
						'net_amount' 	=> $final_net_amt,
						'discount_amount'=>$discAmt,
						'advance_amount'=> $advance_amount,
					]
				);
			}
			return $id;
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return $e;
		}
	}
	/*
	Use 	: Vendor Invoice Item Query
	Date	: 18/10/2023
	Author 	: Hardik
	*/
	public static function vendor_invoice_item_query($request) {
		$vendor_name 			= (isset($request->vendor_name) && (!empty($request->vendor_name)) ? $request->vendor_name : 0);
		$hsn_code 				= (isset($request->hsn_code) && (!empty($request->hsn_code)) ? $request->hsn_code : 0);
		$title 					= (isset($request->title) && (!empty($request->title)) ? $request->title : 0);
		$start_date 			= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : '';
		$end_date 				= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : '';
		$invoice_number 		= (isset($request->invoice_number) && (!empty($request->invoice_number)) ? $request->invoice_number : 0);
		$cost_type 				= (isset($request->cost_type) && (!empty($request->cost_type)) ? $request->cost_type : 0);
		$status 				= (isset($request->status) && $request->status!='') ?  $request->status : "";
		$currentMonth  			= date('m');


		$table  = new VendorInvoiceItemDetail();
		$self   = $table->getTable();
		$query 	= self::select(
					'VM.name as Vendor_Name',
					'VB.address as vendor_address',
					'VPIM.invoice_date as Invoice_Date',
					'VPIM.invoice_no as Invoice_Number',
					'VPIM.invoice_reference_no as Invoice_Reference_No',
					'CP.para_value',
					'PM.title',
					"$self.description",
					"$self.hsn_code",
					'UOM_TBL.para_value as uom',
					"$self.qty",
					"$self.rate",
					"$self.cgst",
					"$self.sgst",
					"$self.igst",
					"$self.cgst_amount",
					"$self.sgst_amount",
					"$self.igst_amount",
					"$self.gross_amount",
					"$self.gst_amount",
					"$self.net_amount",
					DB::raw("(
							CASE 
								WHEN (VPIM.status = 1) THEN 'Approved'
								WHEN (VPIM.status = 2) THEN 'Rejected'
								WHEN (VPIM.status = 3) THEN 'Closed'
								WHEN (VPIM.status = 4) THEN 'Checked'
							 	WHEN (VPIM.status = 5) THEN 'Verify'
							 	WHEN (VPIM.status = 6) THEN 'Capex Approval'
						 	ELSE 'Pending'
						END) AS Status"),
					)
		->join('vendor_po_invoice_master as VPIM',"$self.invoice_id","VPIM.id")
		->join('vendor_branches as VB','VPIM.vendor_branch_id',"VB.id")
		->join('company_parameter as CP','VPIM.cost_type',"CP.para_id")
		->join('company_parameter as UOM_TBL',"$self.uom","UOM_TBL.para_id")
		->join('product_master as PM',"$self.item_id",'PM.id')
		->join("vendor_master as VM","VPIM.vendor_id","=","VM.id");
		// ->where(DB::raw('DATE_FORMAT(VPIM.invoice_date,"%m")'),'=',$currentMonth);

		if (!empty($vendor_name)) {
			$query->where(DB::raw("VM.name"),"LIKE","%".$vendor_name."%");
		}
		if (!empty($hsn_code)) {
			$query->where(DB::raw("$self.hsn_code"),$hsn_code);
		}
		if (!empty($title)) {
			$query->where(DB::raw("PM.title"),"LIKE","%".$title."%");
		}
		if (!empty($invoice_number)) {
			$query->where(function($q) use ($invoice_number) {
				$q->where(DB::raw("VPIM.invoice_no"),"LIKE","%".$invoice_number."%");
				$q->orWhere(DB::raw("VPIM.invoice_reference_no"),"LIKE","%".$invoice_number."%");
			});
		}
		if(!empty($cost_type)) {
			if($cost_type != ALL_PARAMETER) {
				$query->where(DB::raw("VPIM.cost_type"), $cost_type);
			}
		}
	
		if (!empty($start_date) && !empty($end_date)) {
			$query->whereBetween("VPIM.invoice_date", [$start_date." 00:00:00", $end_date." 23:59:59"]);
		} elseif (!empty($start_date)) {
			$query->where('VPIM.invoice_date', ">=", $start_date." 00:00:00")
				->where("VPIM.invoice_date", "<=", $start_date." 23:59:59");
		} elseif (!empty($end_date)) {
			$query->where('VPIM.invoice_date', ">=", $end_date." 00:00:00")
					->where("VPIM.invoice_date", "<=", $end_date." 23:59:59");
		}else{
			$query->where(DB::raw('DATE_FORMAT(VPIM.invoice_date,"%m")'),'=',$currentMonth);
		}
		if($status!='') {
			$query->where(DB::raw("VPIM.status"), '=', $status);
		}
		return $query;
	}

	/*
	Use 	: Vendor Invoice Item Report Data
	Date	: 18/10/2023
	Author 	: Hardik
	*/
	public static function vendor_invoice_item_query_list($request,$user_type=0,$user_id=0,$count=0) {
		$data 					= [];
		$vendor_id 				= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
		$web 					= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$data 					= self::vendor_invoice_item_query($request,$user_type,$user_id);

		$result 		= [];
		if(isset($count) && $count == 1){
			$result = $data->count();
		} else {
			$start 		= ($request->start) ? $request->start : 0;
			$length 	= ($request->length) ? $request->length : 10;
			if(isset($request->export) && $request->export == 1){
				$length = $data->count();
			}
			if($web) {
				$data 	= $data->skip($start)->take($length)->get();
			} else {
				$limit 	= (isset($request->export) && (!empty($request->export)) ? $data->count() : $limit);
				$data 	= $data->paginate($limit);
			}
			$result 				= $data;
		}
		return $result;
	}

	/*
	Use 	: Get Vendor Item Wise Invoice Report
	Date 	: 18/10/23
	Author 	: Hardik
	*/
	public static function InvoiceItemReportListWeb($request,$user_type,$user_id) {
		$data 			= self::vendor_invoice_item_query_list($request,$user_type,$user_id);
		$totalRecord 	= self::vendor_invoice_item_query_list($request,$user_type,$user_id,1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" 		=> $totalRecord,
				"recordsFiltered" 	=> $totalRecord,
			])
			->addIndexColumn()
			->editColumn('Status',function($row) {
				$status_name 		= "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
				if (isset($row['Status']) && ($row['Status'] == 'Approved')) {
					$status_name  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Approved'>A</span>";
				} else if(isset($row['Status']) && ($row['Status'] == 'Rejected')) {
					$status_name  	= "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Rejected'>R</span>";
				} else if(isset($row['Status']) && ($row['Status'] == 'Closed')) {
					$status_name  	= "<span class='badge badge-glow bg-dark' data-toggle='tooltip' title='Closed'>C</span>";
				} else if(isset($row['Status']) && ($row['Status'] == 'Checked')) {
					$status_name  	= "<span class='badge badge-glow bg-info' data-toggle='tooltip' title='Checked'>CK</span>";
				} else if(isset($row['Status']) && ($row['Status'] == 'Verify')) {
					$status_name  	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Verified'>V</span>";
				} else if(isset($row['Status']) && ($row['Status'] == 'Capex Approval')) {
					$status_name  	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Capex Approve Pending'>Capex Approve Pending</span>";
				}
				return $status_name;
			})
			->editColumn('para_value',function($row) {
				$cost_type = "-";
				if (isset($row['para_value']) && ($row['para_value'] == 'CAPEX')) {
					$cost_type  = "<span class='badge badge-glow bg-primary bg-darken-2' data-toggle='tooltip' title='Capex'>Cex.</span>";
				} else if($row['para_value'] == 'OPEX') {
					$cost_type  = "<span class='badge badge-glow bg-info bg-lighten-2' data-toggle='tooltip' title='Opex'>Oex.</span>";
				}
				return $cost_type;
			})
			->rawColumns(['Status','para_value'])
			->make(true);
	}
}
	