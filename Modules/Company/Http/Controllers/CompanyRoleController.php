<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Designation;
use App\Models\Department;
use Modules\Company\Entities\CompanyGroupMaster;
use Illuminate\Support\Facades\DB;
use function PHPSTORM_META\type;
class CompanyRoleController extends Controller
{
	/*
	Use 	: view of company Designation list
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public function index(Request $request)
	{
		$departments             = Department::getAll();
		return view('company::role.index',compact('departments'));
	}

	/*
	Use 	: get company Designation list
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public function list(Request $request)
	{
		$userid			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 		= COMPANY_USER_TYPE;
		$data 			= CompanyGroupMaster::getRoleListWeb($request,$userid,$user_type);
		return $data;
	}

	/*
	Use 	: Add Company Designation
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public function store(Request $request)
	{
		$group=CompanyGroupMaster::addRole($request);
		if(!empty($group)){
			if(!is_object($group)==1) {
				return sendError($group, trans('message.ROLE_EXIST'));
			}
			if(isset($request->id) && !empty($request->id)){
				return sendResponse($group,trans('message.ROLE_UPDATED'));
			}
			return sendResponse($group,trans('message.ROLE_CREATED'));
		}
		else{
			return sendError($group, trans('message.ROLE_ERROR'));
		}
	}

	/**
	 * Show the specified resource.
	 * @param int $id
	 * @return Renderable
	 */
	public function show(Request $request)
	{
		if(isset($request->id) && !empty($request->id)){
			$id=$request->id;
			$role=CompanyGroupMaster::where(['group_id'=>$id])->first();
			return sendResponse($role,'Role List');
		}
		return sendError('Record Not Found');
	}
}
