<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use DataTables;
use Illuminate\Support\Facades\Storage;
use App\Models\MediaMaster;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\VendorInvoiceItemDetail;
use Modules\Company\Entities\VendorTotalTdsSectionWiseMaster;
use App\Facades\LiveServices;
class TdsSectionRules extends Model
{
	protected $table 		= 'tds_section_rules';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= 	false;

	/*
	use 	: TDS Calculation
	Author 	: Axay Shah
	date	: 14 March 2023
	*/
	/*
	use 	: TDS Calculation
	Author 	: Axay Shah
	date	: 14 March 2023
	*/
	public static function CalculateTDS($request,$accounting_flag=0)
	{
		$invoice_id 		= (isset($request->invoice_id) && !empty($request->invoice_id)) ? $request->invoice_id : 0;
		$tds_section 		= (isset($request->tds_section) && !empty($request->tds_section)) ? $request->tds_section : 0;
		$items 				= (isset($request->tds_items) && !empty($request->tds_items)) ? $request->tds_items : array();
		$tds_amount 		= 0;
		$FINANCIAL_DATE 	= getCurrentFinancialYear();
		$FIN_START_DATE 	= isset($FINANCIAL_DATE['start_date']) 	? $FINANCIAL_DATE['start_date'] : "";
		$FIN_END_DATE 		= isset($FINANCIAL_DATE['end_date']) 	? $FINANCIAL_DATE['end_date'] : "";
		$invoice_data 		= VendorPOInvoiceMaster::where("id",$invoice_id)->whereBetween("invoice_date",array($FIN_START_DATE,$FIN_END_DATE))->first();
		if($invoice_data){
			if (VENDOR_TDS_DEDUCTION == true) {
				$tds_section 		= array();
				$vendor_id 			= $invoice_data->vendor_id;
				$vendor_data 		= VendorMaster::find($vendor_id);
				$vendor_type 		= 3;
				$pan_no 			= "";
				if($vendor_data){
					$pan_no 		= $vendor_data->pan_no;
					if(!empty($pan_no)) {
						$individual_array 	= array("P","H");
						$forth_letter 		= substr($pan_no, 3, 1);
						if(in_array($forth_letter, $individual_array)){
							$vendor_type = 1;
						}else{
							$vendor_type = 2;
						}
					}
				}
				$temp_array = array();
				if(!empty($items)){
					$tds_section 	= array_column($items,'section_id');
					$record_id 		= array_column($items,'item_id');
					foreach($items as $key => $value){
						$section_id 		= $value['section_id'];
						$record_id 			= $value['item_id'];
						$is_manual 			= $value['is_manual'];
						$manual_amount 		= (isset($value['tds_amount']) && !empty($value['tds_amount'])) ? $value['tds_amount'] : 0;
						if ($is_manual == 1) {
							if($accounting_flag == 1) {
								$tdsid = VendorInvoiceTdsDetail::insertTdsData($request,$value['section_id'],$manual_amount);
							}
							$tds_amount += $manual_amount;
						} else {
							$ITEM_GROSS_AMT  	= 0;
							$ITEM_GROSS_AMT 	= VendorInvoiceItemDetail::where("id",$record_id)->value("gross_amount");
							if(array_key_exists($section_id,$temp_array)){
								$temp_array[$section_id] += _FormatNumberV2($ITEM_GROSS_AMT);
							}else{
								$temp_array[$section_id] = _FormatNumberV2($ITEM_GROSS_AMT);
							}
						}
					}
					IF(!empty($temp_array)){
						foreach($temp_array as $tds_key => $amount){
							$single_tds_amt 	= 0;
							$tds_data 			= self::where("section_id",$tds_key)->where("rule_for",$vendor_type)->where("status",1)->first();
							if($tds_data){
								$single_bill_cut_off 	= $tds_data->single_invoice_tds;
								$basic_cut_off 			= $tds_data->basic_cut_off;
								$rate 					= $tds_data->rate;
								$alreadyCalculatedTDS 	= VendorInvoiceTdsDetail::GetTdsDidcutedAmount($vendor_id,$tds_key);
								$alreadyPaidTDS 		= VendorInvoiceTdsDetail::GetTdsPaidAmount($vendor_id,$tds_key);

								if($alreadyCalculatedTDS == 0 && $single_bill_cut_off <= $amount){
									$total_gross_amount 	= self::GetGrossAmtOfInvByTdsSection($vendor_id,$tds_key);
									$amount 				+= $total_gross_amount; 
									$single_tds_amt = (!empty($rate) && !empty($amount)) ? _FormatNumberV2(($amount * $rate) / 100) : 0;
									if($accounting_flag == 1) {
										$tdsid = VendorInvoiceTdsDetail::insertTdsData($request,$tds_key,$single_tds_amt);
									}
									$tds_amount += $single_tds_amt;
								}elseif($alreadyCalculatedTDS > 0){
									$single_tds_amt = (!empty($rate) && !empty($amount)) ? _FormatNumberV2(($amount * $rate) / 100) : 0;
									if($accounting_flag == 1) {
										$tdsid = VendorInvoiceTdsDetail::insertTdsData($request,$tds_key,$single_tds_amt);
									}
									$tds_amount += $single_tds_amt;
								}elseif($basic_cut_off > 0){
									$total_gross_amount 	= self::GetGrossAmtOfInvByTdsSection($vendor_id,$tds_key);
									$amount 				+= $total_gross_amount;
									if($amount >= $basic_cut_off){
										$single_tds_amt = (!empty($rate) && !empty($amount)) ? _FormatNumberV2(($amount * $rate) / 100) : 0;
										if($accounting_flag == 1) {
											$tdsid = VendorInvoiceTdsDetail::insertTdsData($request,$tds_key,$single_tds_amt);
										}
										$tds_amount += $single_tds_amt;
									}
								}
								if($alreadyCalculatedTDS > $alreadyPaidTDS) {
									$remaining_tds = ($alreadyCalculatedTDS - $alreadyPaidTDS);
									$tds_amount += $remaining_tds;
								}
							}
						}
					}
				}
			}
		}
		return _FormatNumberV2($tds_amount);
	}

	/*
	use 	: GET TOTAL GROSS AMOUNT OF INVOICE FOR SPECIFIC TDS SECTION
	Author 	: Axay Shah
	date	: 14 March 2023
	*/
	public static function GetGrossAmtOfInvByTdsSection($vendor_id,$tds_id){
		$GROSS_AMOUNT 	= 0;
		$FINANCIAL_DATE = getCurrentFinancialYear();
		$START_DATE 	= isset($FINANCIAL_DATE['start_date']) 	? $FINANCIAL_DATE['start_date'] : "";
		$END_DATE 		= isset($FINANCIAL_DATE['end_date']) 	? $FINANCIAL_DATE['end_date'] : "";
		$GET_INV_DATA = VendorInvoiceItemDetail::select(\DB::raw("SUM(vendor_invoice_item_detail.gross_amount) as gross_amount"))
						->join("vendor_po_invoice_master","vendor_invoice_item_detail.invoice_id","=","vendor_po_invoice_master.id")
						->where("vendor_po_invoice_master.accounting_status",1)
						->where("vendor_po_invoice_master.status",1)
						->where("vendor_invoice_item_detail.status",1)
						->where("vendor_po_invoice_master.vendor_id",$vendor_id)
						->whereBetween("vendor_po_invoice_master.invoice_date",array($START_DATE,$END_DATE))
						->where("vendor_invoice_item_detail.net_suit_tds_section_type",$tds_id)
						->groupBy("vendor_invoice_item_detail.net_suit_tds_section_type")
						->get()
						->toArray();
		// LiveServices::toSqlWithBinding($GET_INV_DATA);
		if(!empty($GET_INV_DATA)){
			foreach($GET_INV_DATA AS $VALUE){
				$GROSS_AMOUNT += _FormatNumberV2($VALUE['gross_amount']);
			}
		}
		return $GROSS_AMOUNT;
	}


}