<?php

namespace Modules\Company\Entities;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\CompanyLog;
use DB;
use Auth;
use DataTables;
class CompanyProjects extends Authenticatable
{
	protected 	$table 		=	'company_project_master';
	protected 	$primaryKey =	'id'; // or null
	protected 	$guarded 	=	['id'];

	/*
	Use     : saveRecord
	Date 	: 10/04/24
	Author 	: Kalpak
	*/
	public static function saveRecord($request)
	{
		DB::beginTransaction();
		try {
			$user 								= Auth()->guard(COMPANY_GUARD_WEB)->user();
			$id 								= (isset($request->id) && !empty($request->id)) ? $request->id : 0;
			$CompanyProject 					= (!empty($id)) ? self::findOrFail($id) : new self;
			$CompanyProject->para_category_id 	= (isset($request->para_category_id) && !empty($request->para_category_id)) ? trim($request->para_category_id) : 0;
			$CompanyProject->para_status_id 	= (isset($request->para_status_id) && !empty($request->para_status_id)) ? trim($request->para_status_id) : PARA_STATUS_ACTIVE_ID;
			$CompanyProject->project_title 		= (isset($request->project_title) && !empty($request->project_title)) ? $request->project_title : "";
			$CompanyProject->company_id 		= $user->company_id;
			if (empty($id)) {
				$CompanyProject->created_by = $user->companyuserid;
			}
			$CompanyProject->updated_by = $user->companyuserid;
			if ($CompanyProject->save()) {
				$user_id_data 	= UserIdByUserType(COMPANY_USER_TYPE);
				$user_name_data	= UserNameByUserType(COMPANY_USER_TYPE);
				if(!empty($id)) {
					SaveCompanyActionLog((new CompanyLog)->actionCompanyProjectUpdate, $id, "Company Project Updated", "company_project_master", $user_id_data, $user_name_data);
				} else {
					SaveCompanyActionLog((new CompanyLog)->actionCompanyProjectCreate, $CompanyProject->id, "Company Project Created", "company_project_master", $user_id_data, $user_name_data);
				}
				DB::commit();
				return ($CompanyProject) ? $CompanyProject : null;
			}
			return null;
		} catch (\Exception $e) {
			DB::rollback();
			return response()->json(['code' => INTERNAL_SERVER_ERROR, "msg" => $e->getMessage(), "data" => ""]);
		}
	}

	/*
	Use     : getListQuery
	Date 	: 10/04/24
	Author 	: Kalpak
	*/
	public static function getListQuery($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		$query = self::select('company_project_master.*',
							DB::raw('company_parameter.para_value as ProjectCategory'),
							DB::raw('ProjectStatus.para_value as status'))
					->leftjoin("company_parameter","company_project_master.para_category_id","company_parameter.para_id")
					->leftjoin("company_parameter as ProjectStatus","company_project_master.para_status_id","ProjectStatus.para_id");
		if(isset($request->name) && !empty($request->name)){
			$query->where(DB::raw("company_project_master.project_title"), 'LIKE', "%{$request->name}%");
		}
		if(isset($request->para_category_id) && $request->para_category_id!='') {
			$query->where(DB::raw("company_project_master.para_category_id"), '=', $request->para_category_id);
		}
		return $query;
	}

	/*
	Use     : getRecordList
	Date 	: 10/04/24
	Author 	: Kalpak
	*/
	public static function getRecordList($request,$user_id=0,$user_type=0,$count=0)
	{
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$data 			= self::getListQuery($request,$user_id,$user_type)->orderBy('id','desc');
		$result 		= [];
		if(isset($count) && $count == 1) {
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
	Use     : getRecordListWeb
	Date 	: 10/04/24
	Author 	: Kalpak
	*/
	public static function getRecordListWeb($request,$user_id,$user_type)
	{
		$data 			= self::getRecordList($request,$user_id,$user_type);
		$totalRecord 	= self::getRecordList($request,$user_id,$user_type,1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with(["recordsTotal"=> $totalRecord,"recordsFiltered"=>$totalRecord])
			->addIndexColumn()
			->editColumn('status',function($row) {
				if(strtolower($row->status) == "active") {
					return "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Active'>Active</span>";
				} else {
					return "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='InActive'>".$row->status."</span>";
				}
			})
			->addColumn('action', function ($row) {
				$btn = '<button type="button" value="'.$row['id'].'" class="btn btn-icon btn-xs p-0 btn-edit btn-link"><i class="fa fa-edit"></i></button>';
				return $btn;
			})
			->rawColumns(['status','action'])
			->make(true);
	}

	/*
	Use     : getCompanyProjectDropdown
	Date 	: 10/04/24
	Author 	: Kalpak
	*/
	public static function getCompanyProjectDropdown($company_id=0)
	{
		$CompanyProjects = self::where("company_id",$company_id)
								->where("para_status_id",PARA_STATUS_ACTIVE_ID)
								->pluck("project_title","id")
								->toArray();
		return $CompanyProjects;
	}

	/*
	Use     : autoloadProject
	Date 	: 22/04/24
	Author 	: Arun
	*/
	public static function autoloadProject($request,$company_id=0)
	{
		$term = (isset($request->term) && !empty($request->term) ? $request->term : '');
		$CompanyProjects = self::select("project_title","id")
								->where("company_id",$company_id)
								->where("para_status_id",PARA_STATUS_ACTIVE_ID);
		if(!empty($term)) {
			$CompanyProjects->where(function($query) use ($terms) {
				$query->where("project_title","like","%".trim($terms)."%");
			});
		}
		return $CompanyProjects->get()->toArray();
	}
}