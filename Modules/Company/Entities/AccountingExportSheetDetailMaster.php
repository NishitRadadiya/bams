<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountingExportSheetDetailMaster extends Model
{
    protected 	$table 		=	'accounting_export_sheet_detail_master';
	protected 	$guarded 	=	['id'];
	protected 	$primaryKey =	'id'; // or null
	public 		$timestamps = 	false;

	/*
	Use 	: Add Accounting Details to Master
	Author 	: Axay Shah
	Date 	: 07-12-2022
	*/
	public static function AddAccountingExportSheetDetailMaster($accounting_export_id,$reference_no,$trn_type,$invoice_id=0,$po_id=0,$amount=0,$created_by){
		$add 						= new self;
		$add->accounting_export_id 	= $accounting_export_id;
		$add->reference_no 			= $reference_no;
		$add->trn_type 				= $trn_type;
		$add->amount 				= $amount;
		$add->created_by 			= $created_by;
		$add->invoice_id 			= $invoice_id;
		$add->po_id 				= $po_id;
		$add->created_at 			=  date("Y-m-d H:i:s");
		if($add->save()){
			$id = $add->id;
		}
		return $id;
	}
}
