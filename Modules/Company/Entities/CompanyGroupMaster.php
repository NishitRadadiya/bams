<?php

namespace Modules\Company\Entities;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\CompanyLog;
use DB;
use Auth;
use DataTables;

class CompanyGroupMaster extends Authenticatable
{
	//
	protected 	$table 		=	'company_groupmaster';
	protected 	$primaryKey =	'group_id'; // or null
	protected 	$guarded 	=	['group_id'];

	/**
	 * Use       : Get Group list
	 * Author    : KANAIYALAL CHENVA
	 * Date      : 25 january,2022
	 */

	public static function getAll($id = null)
	{

		try {
			$groups = self::all();
			if (isset($id) && !empty($id)) {
				$groups = self::find($id);
			}
			if (!empty($groups)) {
				return $groups;
			}

			return [];
		} catch (\Exception $th) {
			return $th;
		}
	}

	/**
	 * Use       : Get user list
	 * Author    : Hasmukhi
	 * Date      : 31 Aug,2018
	 */

	public function userType()
	{
		return $this->hasMany(CompanyUser::class, 'user_type');
	}

	public static function getUserType()
	{
		return self::where('company_id', Auth(COMPANY_GUARD_WEB)->user()->company_id)->select('group_id', 'group_desc', 'group_code')->get();
	}
	public static function addDefaultGroup($company_id)
	{
		$groupObj = self::create([
			'group_desc'    => 'Admin',
			'company_id'    => $company_id,
			'status'        => 'Active',
			'group_code'    => 'A',
			'created_by'    => Auth()->user()->companyuserid,
			'updated_by'    => Auth()->user()->companyuserid,
		]);
		return $groupObj->group_id;
	}

	/**
	 * Use       : Get group by id
	 * Author    : KANAIYALAL
	 * Date      : 27 January 2022
	 */
	public static function retriveGroupById($code)
	{
		return self::where(['group_id' => $code, 'status' => 'Active'])->first();
	}
	/**
	 * Use       : Get group by Code
	 * Author    : Hasmukhi
	 * Date      : 14 Oct 2021
	 */
	public static function retriveGroupByCode($code = "")
	{
		return self::whereIn('group_code', array($code))->company()->groupStatus()->get();
	}
	/*
	Use     : Add Role
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public static function addRole($request)
	{
		DB::beginTransaction();
		try {
			$user     							= Auth()->guard(COMPANY_GUARD_WEB)->user();
			$id                 				= (isset($request->id) && !empty($request->id)) ? $request->id : 0;
			$role 								= (!empty($id)) ? self::findOrFail($id) : new self;
			$role->group_desc             	    = (isset($request->group_desc) && !empty($request->group_desc)) ? trim($request->group_desc) : 0;
			$role->group_code         			= (isset($request->group_code) && !empty($request->group_code)) ? $request->group_code : 0;
			$role->company_id         			= $user->company_id;
			$count = self::checkUniqueGroupCode($role->group_code,$id);
			if($count) {
				return 1;
			}
			if ($role->save()) {
				$user_id_data 	= UserIdByUserType(COMPANY_USER_TYPE);
				$user_name_data	= UserNameByUserType(COMPANY_USER_TYPE);
				if(!empty($id)) {
					SaveCompanyActionLog((new CompanyLog)->actionRoleUpdate, $id, "Role Updated", "company_groupmaster", $user_id_data, $user_name_data);
				} else {
					SaveCompanyActionLog((new CompanyLog)->actionRoleCreate, $role->group_id, "Role Created", "company_groupmaster", $user_id_data, $user_name_data);
				}
				DB::commit();
				return ($role) ? $role : null;
			}
			return null;
		} catch (\Exception $e) {
			DB::rollback();
			return response()->json(['code' => INTERNAL_SERVER_ERROR, "msg" => $e->getMessage(), "data" => ""]);
		}
	}

	/*
	Use     : Unique Group Code
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public static function checkUniqueGroupCode($group_code,$id=0) 
	{
		$query 		= self::where('group_code',$group_code)->where('status','Active');
		if(!empty($id)) {
			$query = $query->where('group_id','!=',$id);
		}
		$rowcount 	= $query->count();
		
		if($rowcount > 0) {
			return true;
		}
		return false;
	}

	/*
	Use 	: Role Query
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public static function getRoleQuery($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		$query 			= self::select('company_groupmaster.*');
							// ->where('status','Active');

		if(isset($request->name) && !empty($request->name)){
			$query->where(DB::raw("company_groupmaster.group_desc"), 'LIKE', "%{$request->name}%");
		}
		if(isset($request->department_id) && $request->department_id!=''){
			$query->where(DB::raw("department_id"), '=', $request->department_id);
		}
		return $query;
	}

	/*
	Use 	: Role List
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public static function getRoleList($request,$user_id=0,$user_type=0,$count=0){
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);

		$data 			= self::getRoleQuery($request,$user_id,$user_type)->orderBy('group_id','desc');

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
	Use 	: Role List on Web
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public static function getRoleListWeb($request,$user_id,$user_type){
		$data 			= self::getRoleList($request,$user_id,$user_type);
		$totalRecord 	= self::getRoleList($request,$user_id,$user_type,1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" 		=> $totalRecord,
				"recordsFiltered" 	=> $totalRecord
			])
			->addIndexColumn()
			->editColumn('status',function($row) {
				if($row['status'] == 'Active'){
					return "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Accepted'>A</span>";
				} else {
					return "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
				}
			})
			->addColumn('action', function ($row) {
				$btn = '<button type="button" value="'.$row['group_id'].'" class="btn btn-icon btn-xs p-0 btn-edit btn-link"><i class="fa fa-edit"></i></button>';
				return $btn;
			})
			->rawColumns(['status','action'])
			->make(true);
	}
}
