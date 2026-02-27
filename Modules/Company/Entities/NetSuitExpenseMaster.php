<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Company\Entities\VendorMaster;

class NetSuitExpenseMaster extends Model
{
    protected 	$table 		=	'net_suit_expense_master';
	protected 	$guarded 	=	['id'];
	protected 	$primaryKey =	'id'; // or null
	public 		$timestamps = 	false;

	/*
	Use 	: Function use for List Expense Master
	Author 	: Axay Shah
	Date 	: 19 Sep,2022
	*/
	public static function GetExpenseList(){
		return self::select("id",\DB::raw("CONCAT(ons_code,'-',name) as text"))->where("status",1)->orderBy("name","ASC")->get()->toArray();
	}
	
}
