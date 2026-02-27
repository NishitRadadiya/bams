<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Company\Entities\VendorMaster;

class NetSuitTdsSectionMaster extends Model
{
    protected 	$table 		=	'net_suit_tds_section_master';
	protected 	$guarded 	=	['id'];
	protected 	$primaryKey =	'id'; // or null
	public 		$timestamps = 	false;

	/*
	Use 	: Function use for List Expense Master
	Author 	: Axay Shah
	Date 	: 19 Sep,2022
	*/
	public static function GetTdsSectionList(){
		return self::select("id",\DB::raw("CONCAT(section_name) as text"),"is_manual_tds")->where("status",1)->orderBy("section_name","ASC")->get()->toArray();
	}
	
}
