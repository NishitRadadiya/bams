<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Company\Entities\VendorMaster;

class NetSuitDepartmentMaster extends Model
{
    protected 	$table 		=	'net_suit_department_master';
	protected 	$guarded 	=	['id'];
	protected 	$primaryKey =	'id'; // or null
	public 		$timestamps = 	false;

	/*
	Use 	: Function use for List Department Master
	Author 	: Axay Shah
	Date 	: 19 Sep,2022
	*/
	public static function GetDepartmentList(){
		return self::where("status",1)->orderBy("department_name","ASC")->get();
	}
}
