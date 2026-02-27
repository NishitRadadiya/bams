<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use DataTables;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Facades\LiveServices;

class CompanyDepartment extends Model
{
    protected $table    					= "department";
    protected $primarykey 					= 'id';
    public 	  $timestamps 					= true;


	/*
	Use 	: Department Query
	Date 	: 06/03/23
	Author 	: Hardik
	*/
	public static function getDepartmentQuery($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		$start_date 	= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : "";
		$end_date 		= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$query 			= self::select('department.*');


		if(isset($request->name) && !empty($request->name)){
			$query->where(DB::raw("name"), 'LIKE', "%{$request->name}%");
		}
		if(isset($request->status) && $request->status!=''){
			$query->where(DB::raw("status"), '=', $request->status);
		}
		if(isset($request->ho_approval) && $request->ho_approval!=''){
			$query->where(DB::raw("ho_approval"), '=', $request->ho_approval);
		}
		//LiveServices::toSqlWithBinding($query);
		return $query;
	}

	/*
	Use 	: Department List
	Date 	: 06/03/23
	Author 	: Hardik
	*/
	public static function getDepartmentList($request,$user_id=0,$user_type=0,$count=0){
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);

		$data 			= self::getDepartmentQuery($request,$user_id,$user_type)->orderBy('department.id','desc');

		$result 		= [];
		if(isset($count) && $count == 1){
			$result = $data->count();
		} else {
			$start 		= ($request->start) ? $request->start : 0;
			$length 	= ($request->length) ? $request->length : 10;
			if($count == 0) {
				$data 	= $data->skip($start)->take($length)->get();
			} 
			$result  = 	$data;
		}
		return $result;
	}

	/*
	Use 	: Department List on Web
	Date 	: 06/03/23
	Author 	: Hardik
	*/
	public static function getDepartmentListWeb($request,$user_id,$user_type){
		$data 			= self::getDepartmentList($request,$user_id,$user_type);
		$totalRecord 	= self::getDepartmentList($request,$user_id,$user_type,1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" 		=> $totalRecord,
				"recordsFiltered" 	=> $totalRecord
			])
			->addIndexColumn()
			->editColumn('ho_approval',function($row) {
				if($row['ho_approval'] == 1){
					return "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Required'>YES</span>";
				} else {
					return "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Not Required'>NO</span>";
				}
			})
			->editColumn('status',function($row) {
				if($row['status'] == 1){
					return "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Accepted'>A</span>";
				} else {
					return "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
				}
			})
			->addColumn('action', function ($row) {
				$btn = '<button type="button" value="'.$row['id'].'" class="btn btn-icon btn-xs p-0 btn-edit btn-link"><i class="fa fa-edit"></i></button>';
				return $btn;
			})
			->rawColumns(['status','ho_approval','action'])
			->make(true);
	}


	/*
	Use     : Add Department
	Date 	: 07/03/23
	Author 	: Hardik
	*/
	public static function addDepartment($request)
	{
		DB::beginTransaction();
		try {
			$userId     						= Auth()->guard(COMPANY_GUARD_WEB)->user();

			$id                 				= (isset($request->id) && !empty($request->id)) ? $request->id : 0;
			$department 						= (!empty($id)) ? self::findOrFail($id) : new self;

			$department->name             	    = (isset($request->name) && !empty($request->name)) ? trim($request->name) : 0;
			$department->name_md5             	= (isset($request->name) && !empty($request->name)) ? md5($department->name) : 0;
			$department->status                 = (isset($request->status)) ? $request->status : 1;
			$department->ho_approval            = (isset($request->ho_approval) && !empty($request->ho_approval)) ? $request->ho_approval : 0;

			if ($department->save()) {
				DB::commit();
				$user_id_data 	= UserIdByUserType(COMPANY_USER_TYPE);
				$user_name_data	= UserNameByUserType(COMPANY_USER_TYPE);
				if(!empty($id)) {
					SaveCompanyActionLog((new CompanyLog)->actionDepartmentUpdate, $id, "Department Updated", "department", $user_id_data, $user_name_data);
				} else {
					SaveCompanyActionLog((new CompanyLog)->actionDepartmentCreate, $department->id, "Department Created", "department", $user_id_data, $user_name_data);
				}
				return ($department) ? $department : null;
			}
			return null;
		} catch (\Exception $e) {
			DB::rollback();
			return response()->json(['code' => INTERNAL_SERVER_ERROR, "msg" => $e->getMessage(), "data" => ""]);
		}
	}
}