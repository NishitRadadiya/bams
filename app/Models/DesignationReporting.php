<?php
/**
 * Kalpak Prajapati Copyright (c) 2018.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;
use DataTables;

class DesignationReporting extends Model {

	/**
	 * Generated
	 */
	protected $table = 'designation_reporting';

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array
	 */
	protected $guarded = ['id'];

	public static function saveDepartmentDesignationMap($request,$designation_id)
	{
		$reporting_designation_id 	= (isset($request->reporting_designation_id) && (!empty($request->reporting_designation_id)) ? $request->reporting_designation_id : "");
		
		self::where('designation_id',$designation_id)->delete();
		if(!empty($reporting_designation_id)){
			foreach($reporting_designation_id as $key=>$value){

				$DepartmentDesignationMap							= new self;
				$DepartmentDesignationMap->designation_id			= $designation_id;
				$DepartmentDesignationMap->reporting_designation_id	= $value;
				$DepartmentDesignationMap->save();
				
			}
		}
		return $designation_id;
	}
}