<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountingExportSheetMaster extends Model
{
    protected 	$table 		=	'accounting_export_sheet_master';
	protected 	$guarded 	=	['id'];
	protected 	$primaryKey =	'id'; // or null
	public 		$timestamps = 	true;

	/*
	Use 	: Add Accounting Details to Master
	Author 	: Axay Shah
	Date 	: 07-12-2022
	*/
	public static function AddAccountingExportSheetMaster($file_path,$file_name,$created_by,$id=0){
		if($id > 0){
			$add = self::find($id);
		}else{
			$add = new self;
		}
		$add->exported_date 	= date("Y-m-d");
		$add->file_path 		= $file_path;
		$add->file_name 		= $file_name;
		$add->created_by 		= $created_by;
		$add->updated_by 		= $created_by;
		if($add->save()){
			$id = $add->id;
		}
		return $id;
	}
}
