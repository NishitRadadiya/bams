<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\Company\Entities\CompanyDepartment;
use Modules\Company\Http\Requests\DepartmentRequest;
use Illuminate\Support\Facades\DB;
use function PHPSTORM_META\type;
class CompanyDepartmentController extends Controller
{
	/*
	Use 	: view of company Department list
	Date 	: 17/01/2023
	Author 	: Hardik
	*/
	public function index(Request $request)
	{
		return view('company::department.index');
	}

	/*
	Use 	: get company Department list
	Date 	: 17/01/2023
	Author 	: Hardik
	*/
	public function list(Request $request)
	{
		$userid			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 		= COMPANY_USER_TYPE;
		$data 			= CompanyDepartment::getDepartmentListWeb($request,$userid,$user_type);
		return $data;
	}

	/*
	Use 	: Add Company Department
	Date 	: 07/03/2023
	Author 	: Hardik
	*/
	public function store(DepartmentRequest $request)
	{
		$isExist=self::exist($request);
		if($isExist) {
			return sendError(trans("message.DEPARTMENT_EXIST"));
		}
		$department=CompanyDepartment::addDepartment($request);
		if(!empty($department)){
			if(isset($request->id) && !empty($request->id)){
				return sendResponse($department,trans('message.DEPARTMENT_UPDATED'));
			}
			return sendResponse($department,trans('message.DEPARTMENT_CREATED'));
		}
		else{
			return redirect()->route('company.department')->withInput()->withErrors('message',trans('message.DEPARTMENT_ERROR'));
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
			$department=CompanyDepartment::where(['id'=>$id])->first();
			return sendResponse($department,'Department List');
		}
		return sendError('Record Not Found');
	}

	/*
	Use 	: Check Company Department Exists or not
	Date 	: 10/03/2023
	Author 	: Hardik
	*/
	public function exist(Request $request)
	{
		$query = CompanyDepartment::where(['name'=>trim(strtolower($request->name))]);
		if(isset($request->id) && !empty($request->id)){
			$query = $query->where('id','!=',$request->id);
		}
		$totalcount = $query->count();
		return ($totalcount > 0)?true:false;		
	}
}
