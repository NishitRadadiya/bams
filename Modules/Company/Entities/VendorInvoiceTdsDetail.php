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
class VendorInvoiceTdsDetail extends Model
{
	protected $table 		= 'vendor_invoice_tds_detail';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= true;
	/*
	use 	: Add TDS Data
	Author 	: Axay Shah
	date	: 15 March 2023
	*/
	public static function insertTdsData($req,$tds_section_id=0,$tds_amount=0)
	{
		$vendor_id 		=  (isset($req->vendor_id) && !empty($req->vendor_id)) ? $req->vendor_id : 0;
		$invoice_id 	=  (isset($req->invoice_id) && !empty($req->invoice_id)) ? $req->invoice_id : 0;
		$tds_section_id =  (isset($req->tds_section_id) && !empty($req->tds_section_id)) ? $req->tds_section_id : $tds_section_id;
		$tds_amount 	=  (isset($req->tds_amount) && !empty($req->tds_amount)) ? $req->tds_amount : $tds_amount;
		$invoice_date 	=  (isset($req->invoice_date) && !empty($req->invoice_date)) ? date("Y-m-d",strtotime($req->invoice_date)) : date("Y-m-d");
		$invoice_date 	= VendorPOInvoiceMaster::where("id",$invoice_id)->value("invoice_date");
		$self 					= new self;
		$self->vendor_id 		= $vendor_id;	
		$self->invoice_id 		= $invoice_id;
		$self->tds_section_id 	= $tds_section_id;
		$self->tds_amount 		= $tds_amount;
		$self->invoice_date 	= $invoice_date;
		if($self->save()){
			return $self->id;
		}
		return 0;
	}

	public static function GetTdsDidcutedAmount($vendor_id,$tds_section_id)
	{
		$FINANCIAL_DATE = getCurrentFinancialYear();
		$START_DATE 	= isset($FINANCIAL_DATE['start_date']) 	? $FINANCIAL_DATE['start_date'] : "";
		$END_DATE 		= isset($FINANCIAL_DATE['end_date']) 	? $FINANCIAL_DATE['end_date'] : "";
		$TDS_AMT 		= self::where("vendor_id",$vendor_id)->where("tds_section_id",$tds_section_id)->whereBetween("invoice_date",array($START_DATE,$END_DATE))->sum("tds_amount");
		return $TDS_AMT;
	}

	/*
	use 	: Get count of record
	Author 	: Axay Shah
	date	: 15 March 2023
	*/
	public static function GetTdsDidcutedCnt($vendor_id,$tds_section_id)
	{
		$FINANCIAL_DATE = getCurrentFinancialYear();
		$START_DATE 	= isset($FINANCIAL_DATE['start_date']) 	? $FINANCIAL_DATE['start_date'] : "";
		$END_DATE 		= isset($FINANCIAL_DATE['end_date']) 	? $FINANCIAL_DATE['end_date'] : "";
		$cnt 			= self::where("vendor_id",$vendor_id)->where("tds_section_id",$tds_section_id)->whereBetween("invoice_date",array($START_DATE,$END_DATE))->count();
		return $cnt;
	}

	/*
	use 	: Paid TDS amount
	Author 	: Arun Baghel
	date	: 16 March 2023
	*/
	public static function GetTdsPaidAmount($vendor_id,$tds_section_id)
	{
		$FINANCIAL_DATE = getCurrentFinancialYear();
		$START_DATE 	= isset($FINANCIAL_DATE['start_date']) 	? $FINANCIAL_DATE['start_date'] : "";
		$END_DATE 		= isset($FINANCIAL_DATE['end_date']) 	? $FINANCIAL_DATE['end_date'] : "";
		$TDS_AMT 		= self::leftjoin('vendor_po_invoice_master','vendor_po_invoice_master.id',"vendor_invoice_tds_detail.invoice_id")
						->where("vendor_invoice_tds_detail.vendor_id",$vendor_id)
						->where("vendor_invoice_tds_detail.tds_section_id",$tds_section_id)
						->whereBetween("vendor_invoice_tds_detail.invoice_date",array($START_DATE,$END_DATE))
						->sum("vendor_po_invoice_master.tds_amount");
		return $TDS_AMT;
	}
}