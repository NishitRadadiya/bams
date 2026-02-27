<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Parameter extends Model
{

	//
	protected 	$table 		=	'parameter';
	protected 	$guarded 	=	['para_id'];
	protected 	$primaryKey =	'para_id'; // or null
	public 		$timestamps = 	true;

	/**
	 * get all drop down of paramter table
	 * Author 	: Axay Shah
	 * Date 	: 19 Sep,2018
	 */
	public function scopeGetParameterType($query, $type)
	{
		return $query->whereIn('para_id', $type)->where('status', 'A');
	}
	public function scopeParentDropDown($query, $type)
	{
		return $query->where('para_parent_id', $type)->where('status', 'A');
	}
	public function children()
	{
		return $this->hasMany(Parameter::class, 'para_parent_id');
	}
	public function parent()
	{
		return $this->belongsTo(Parameter::class, 'para_parent_id');
	}

	/*
	Use     :   List parameter type
	Author  :   Axay Shah
	Date    :   01-10-2018
	*/
	public static function getParameterType($request)
	{

		return self::where('para_parent_id', 0)
			->get();
	}

	/**
	 * Use      : Add Master parameter
	 * Author   : Sachin Patel
	 * Date     : 14 Feb,2019
	 */


	public static function add($request)
	{

		DB::beginTransaction();
		$max = 1;
		try {
			$userId     = Auth()->user()->adminuserid;
			$priceGroup = new self();
			if (isset($request->para_parent_id) && !empty($request->para_parent_id)) {

				$max        = self::where('para_parent_id', $request->para_parent_id)->max('para_id');
				if ($max > 0) {
					$maxId  = $max + 1;
				} else {
					$maxId  = ($request->para_parent_id * 1000) + 1;
				}
			}
			$priceGroup->para_id                = $maxId;
			$priceGroup->para_level             = $request->para_level;
			$priceGroup->para_value             = $request->para_value;
			$priceGroup->para_desc              = $request->para_desc;
			$priceGroup->para_tech_desc         = $request->para_tech_desc;
			$priceGroup->created_by             = $userId;
			$priceGroup->para_parent_id         = (isset($request->para_parent_id) && !empty($request->para_parent_id)) ? $request->para_parent_id : 0;
			$priceGroup->para_sort_order        = (isset($request->para_sort_order) && !empty($request->para_sort_order)) ? $request->para_sort_order : 1;
			$priceGroup->status                 = (isset($request->status)  && !empty($request->status))    ? $request->status  : "A";
			$priceGroup->save();
			DB::commit();

            $user_id_data 		= AdminLog::GetLoginAdminUserID();
			$user_name_data		= AdminLog::GetLoginAdminUserName();
            SaveAdminActionLog((new AdminLog)->actionPerameterEdit,$priceGroup->para_id,"Perameter Created","parameter",$user_id_data,$user_name_data);

			return $priceGroup;
		} catch (\Exception $e) {
			DB::rollback();
			return false;
			return response()->json(['code' => INTERNAL_SERVER_ERROR, "msg" => $e->getMessage(), "data" => ""]);
		}
	}

	/*
	use     : update company parameter
	Author  : Axay Shah
	Date    : 01 Oct,2018
	*/
	public static function updateRecord($request)
	{
		DB::beginTransaction();
		try {
			$userId     = Auth(ADMIN_GUARD_WEB)->user()->adminuserid;
			$priceGroup = self::findOrFail($request->para_id);
			$priceGroup->para_level             = (isset($request->para_level) && !empty($request->para_level)) ? $request->para_level   : $priceGroup->para_level;
			$priceGroup->para_parent_id         = (isset($request->para_parent_id) && !empty($request->para_parent_id)) ? $request->para_parent_id  : $priceGroup->para_parent_id;
			$priceGroup->para_value             = (isset($request->para_value) && !empty($request->para_value)) ? $request->para_value   : $priceGroup->para_value;
			$priceGroup->para_desc              = (isset($request->para_desc) && !empty($request->para_desc)) ? $request->para_desc      : $priceGroup->para_desc;
			$priceGroup->para_tech_desc         = (isset($request->para_tech_desc) && !empty($request->para_tech_desc)) ? $request->para_tech_desc : $priceGroup->para_tech_desc;
			$priceGroup->para_sort_order        = (isset($request->para_sort_order) && !empty($request->para_sort_order)) ? $request->para_sort_order : $priceGroup->para_sort_order;
			$priceGroup->status                 = (isset($request->status)  && !empty($request->status))    ? $request->status  : $priceGroup->status;
            $priceGroup->updated_by             = $userId;
            $priceGroup->save();
			DB::commit();

            $user_id_data 		= AdminLog::GetLoginAdminUserID();
			$user_name_data		= AdminLog::GetLoginAdminUserName();
            SaveAdminActionLog((new AdminLog)->actionPerameterEdit,$priceGroup->para_id,"Perameter Updated","parameter",$user_id_data,$user_name_data);

			return $priceGroup;
		} catch (\Exception $e) {
			DB::rollback();
			return response()->json(['code' => INTERNAL_SERVER_ERROR, "msg" => $e->getMessage(), "data" => ""]);
		}
	}



	/*
	use     : Add Parent Parameter Type
	Author  : Axay Shah
	Date    : 01 Oct,2018
	*/
	// public static function addParameterType($request)
	// {
	// 	DB::beginTransaction();
	// 	try {
	// 		$userId     = Auth()->guard(ADMIN_GUARD_WEB)->user()->adminuserid;
	// 		$max        = self::where('para_parent_id', 0)->max('para_id');
	// 		$maxId      = ($max <= 0) ? 1 : $max + 1;
	// 		$priceGroup = new self;
	// 		$priceGroup->para_parent_id         = (isset($request->para_parent_id) && !empty($request->para_parent_id)) ? $request->para_parent_id : 0;
	// 		$priceGroup->para_id                = $maxId;
	// 		$priceGroup->para_level             = (isset($request->para_level) && !empty($request->para_level)) ? $request->para_level : 0;
	// 		$priceGroup->para_value             = (isset($request->para_value) && !empty($request->para_value)) ? $request->para_value : "";
	// 		$priceGroup->para_desc              = (isset($request->para_desc) && !empty($request->para_desc)) ? $request->para_desc : "";
	// 		$priceGroup->para_tech_desc         = (isset($request->para_tech_desc) && !empty($request->para_tech_desc)) ? $request->para_tech_desc : "";
	// 		$priceGroup->para_sort_order        = (isset($request->para_sort_order) && !empty($request->para_sort_order)) ? $request->para_sort_order : 1;
	// 		$priceGroup->status                 = (isset($request->status)  && !empty($request->status))    ? $request->status  : "A";
	// 		$priceGroup->created_by             = $userId;
	// 		$priceGroup->save();
	// 		DB::commit();

    //         $user_id_data 		= AdminLog::GetLoginAdminUserID();
	// 		$user_name_data		= AdminLog::GetLoginAdminUserName();
    //         SaveAdminActionLog((new AdminLog)->actionPerameterCreate,$priceGroup->para_id,"Perameter Created","parameter",$user_id_data,$user_name_data);

	// 		return $priceGroup;
	// 	} catch (\Exception $e) {
	// 		DB::rollback();
	// 		return response()->json(['code' => INTERNAL_SERVER_ERROR, "msg" => $e->getMessage(), "data" => ""]);
	// 	}
	// }

	public static function addParameterType($request)
	{
		DB::beginTransaction();
		try {
			$parameter = new self;

			$userId     					= Auth()->guard(ADMIN_GUARD_WEB)->user();
			$para_parent_id    				= (isset($request->para_parent_id) && !empty($request->para_parent_id)) ? $request->para_parent_id : 0;

			if ($para_parent_id != 0) {
				$max_para_parent        = self::where('para_parent_id', $para_parent_id)->max('para_id');
				$max_para_parent 		= (isset($max_para_parent) && !empty($max_para_parent)) ? $max_para_parent+1 : LeadingZero($para_parent_id,3,STR_PAD_RIGHT).'1';
				$parameter->para_id		=  $max_para_parent;
			} else {
				$max        = self::where('para_parent_id', 0)->max('para_id');
				$maxId      = ($max <= 0) ? 1 : $max + 1;
				$parameter->para_id		=  $maxId;
			}

			$parameter->para_parent_id         = (isset($para_parent_id) && !empty($para_parent_id)) ? $para_parent_id : 0;
			$parameter->para_level             = (isset($request->para_level) && !empty($request->para_level)) ? $request->para_level : 0;
			$parameter->para_value             = (isset($request->para_value) && !empty($request->para_value)) ? $request->para_value : "";
			$parameter->para_desc              = (isset($request->para_desc) && !empty($request->para_desc)) ? $request->para_desc : "";
			$parameter->para_tech_desc         = (isset($request->para_tech_desc) && !empty($request->para_tech_desc)) ? $request->para_tech_desc : "";
			$parameter->para_sort_order        = (isset($request->para_sort_order) && !empty($request->para_sort_order)) ? $request->para_sort_order : 1;
			$parameter->status                 = (isset($request->status)  && !empty($request->status))    ? $request->status  : "A";
			$parameter->created_by             = $userId;
			// dd($parameter);
			if ($parameter->save()) {
				DB::commit();
				$user_id_data 		= AdminLog::GetLoginAdminUserID();
				$user_name_data		= AdminLog::GetLoginAdminUserName();
				SaveAdminActionLog((new AdminLog)->actionPerameterCreate,$parameter->para_id,"Perameter Created","parameter",$user_id_data,$user_name_data);
				return ($parameter) ? $parameter : null;
			}
			return null;
		} catch (\Exception $e) {
			DB::rollback();
			return response()->json(['code' => INTERNAL_SERVER_ERROR, "msg" => $e->getMessage(), "data" => ""]);
		}
	}

	/*
	use     : update company Parameter Type
	Author  : Axay Shah
	Date    : 01 Oct,2018
	*/
	public static function updateParameterType($request)
	{
		DB::beginTransaction();
		try {
			$userId     = Auth()->guard(ADMIN_GUARD_WEB)->user()->adminuserid;
			$priceGroup = self::findOrFail($request->para_id);
			$priceGroup->para_parent_id         = (isset($request->para_parent_id) && !empty($request->para_parent_id)) ? $request->para_parent_id : $priceGroup->para_parent_id;
			$priceGroup->para_level             = (isset($request->para_level) && !empty($request->para_level)) ? $request->para_level   : $priceGroup->para_level;
			$priceGroup->para_value             = (isset($request->para_value) && !empty($request->para_value)) ? $request->para_value   : $priceGroup->para_value;
			$priceGroup->para_desc              = (isset($request->para_desc) && !empty($request->para_desc)) ? $request->para_desc      : $priceGroup->para_desc;
			$priceGroup->para_tech_desc         = (isset($request->para_tech_desc) && !empty($request->para_tech_desc)) ? $request->para_tech_desc : $priceGroup->para_tech_desc;
			$priceGroup->para_sort_order        = (isset($request->para_sort_order) && !empty($request->para_sort_order)) ? $request->para_sort_order : $priceGroup->para_sort_order;
			$priceGroup->status                 = (isset($request->status)  && !empty($request->status))    ? $request->status  : $priceGroup->status;
            $priceGroup->updated_by             = $userId;
            $priceGroup->save();
			DB::commit();

            $user_id_data 		= AdminLog::GetLoginAdminUserID();
			$user_name_data		= AdminLog::GetLoginAdminUserName();
            SaveAdminActionLog((new AdminLog)->actionPerameterEdit,$priceGroup->para_id,"Perameter Updated","parameter",$user_id_data,$user_name_data);


			return $priceGroup;
		} catch (\Exception $e) {
			DB::rollback();
			return response()->json(['code' => INTERNAL_SERVER_ERROR, "msg" => $e->getMessage(), "data" => ""]);
		}
	}

	/*
	Use     :   List parameter of company
	Author  :   Axay Shah
	Date    :   01-10-2018
	*/
	public static function parameterList($request)
	{
		$table  =  (new static)->getTable();
		$table1 =  (new static)->getTable();
		$sortBy         = ($request->has('sortBy')      && !empty($request->input('sortBy')))    ? $request->input('sortBy')    : "parameter.para_id";
		$sortOrder      = ($request->has('sortOrder')   && !empty($request->input('sortOrder'))) ? $request->input('sortOrder') : "DESC";
		$list           =   self::select("$table.*", DB::raw("P.para_value as para_parent_name"),DB::raw("CONCAT(au.firstname,' ',au.lastname) as create_by,CONCAT(au.firstname,' ',au.lastname) as update_by"))
			->leftjoin("$table1 as P", "$table.para_parent_id", "=", "P.para_id")
			->leftjoin("adminusers as au","$table.created_by","=","au.adminuserid");
		if (isset($request->para_parent_id) && !empty($request->para_parent_id)) {
			$list->where("$table.para_parent_id", $request->para_parent_id);
		}
		if (isset($request->para_sort_order) && !empty($request->para_sort_order)) {
			$list->where("$table.para_sort_order", $request->para_sort_order);
		}
		if (isset($request->flag_show) && !empty($request->flag_show)) {
			$list->where("$table.flag_show", $request->flag_show);
		}
		if (isset($request->para_value) && !empty($request->para_value)) {
			$list->where("$table.para_value", "like", "%" . $request->para_value . "%");
		}
		if (isset($request->para_desc) && !empty($request->$request->para_desc)) {
			$list->where("$table.para_desc", 'like', '%' . $request->$request->para_desc . '%');
		}
		if ($request->para_tech_desc && !empty($request->para_tech_desc)) {
			$list->where("$table.para_tech_desc", 'like', '%' . $request->para_tech_desc . '%');
		}
		if ($request->status && !empty($request->status)) {
			$list->where("$table.status", $request->status);
		}
		if ($request->id && !empty($request->id)) {
			return $list->where("$table.para_id", $request->id);
		}
		return $list->orderBy($sortBy, $sortOrder)->get();
	}
	/*
	*   Use     :   Change status of Company parameter
	*   Author  :   Axay Shah
	*   Date    :   29 Dec,2018
	*/
	public static function changeStatus($pricegroupId, $status)
	{
		$perameter=self::where('para_id', $pricegroupId)->update(['status' => $status]);

        $user_id_data 		= AdminLog::GetLoginAdminUserID();
        $user_name_data		= AdminLog::GetLoginAdminUserName();
        SaveAdminActionLog((new AdminLog)->actionPerameterChangeStatus,$pricegroupId,"Perameter Change Status","parameter",$user_id_data,$user_name_data);

        return $perameter;

	}

	/**
	 * Use      : GET PARAMETER
	 * Author   : Axay Shah
	 * Date     : 11 Dec,2019
	 */
	public static function getParameter($ParentId, $paraValue = 'para_value')
	{
		return self::where('para_parent_id', $ParentId)
			->where('status', 'A')
            ->whereNotNull('para_value')
			->orderBy($paraValue, 'Asc')
			->get();
	}
	public static function getParentParameter($ParentId, $paraValue = 'para_value')
	{
		return self::where('para_id', $ParentId)
		->where('status', 'A')
		->orderBy($paraValue, 'Asc')
		->get();
	}
}
