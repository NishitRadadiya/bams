<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class OrganizationTypeMaster extends Model
{
	use SoftDeletes;

	protected 	$table 		=	'organization_type_master';
	protected 	$guarded 	=	['id'];
	protected 	$primaryKey =	'id'; // or null
	public 		$timestamps = 	true;

	/*
	Use 	: Get department list
	Author 	: Hasmukhi
	Date 	: 17 Oct 2021
	*/
	public static function getOrganizationTypeList(){
		return $data = self::where('status','A')->get();

	}
}
