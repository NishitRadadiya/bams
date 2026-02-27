<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\CompanyProjects;
use Illuminate\Support\Facades\DB;
use function PHPSTORM_META\type;
class CompanyProjectsController extends Controller
{
	/*
	Use 	: view of company Projects list
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public function index(Request $request)
	{
		$ProjectCategories	= CompanyParameter::getParameterList(PARA_PROJECT_CATEGORY_PARA_ID);
		$ProjectStatus 		= CompanyParameter::getParameterList(PARA_STATUS_PARA_ID);
		return view('company::company-projects.index',compact('ProjectCategories','ProjectStatus'));
	}

	/*
	Use 	: get company Projects list
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public function list(Request $request)
	{
		$userid			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 		= COMPANY_USER_TYPE;
		$data 			= CompanyProjects::getRecordListWeb($request,$userid,$user_type);
		return $data;
	}

	/*
	Use 	: Add/Edit COMPANY PROJECT
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public function store(Request $request)
	{
		$CompanyProject = CompanyProjects::saveRecord($request);
		if(!empty($CompanyProject)){
			if(!is_object($CompanyProject) == 1) {
				return sendError($CompanyProject, trans('message.COMPANY_PROJECT_EXIST'));
			}
			if(isset($request->id) && !empty($request->id)) {
				return sendResponse($CompanyProject,trans('message.COMPANY_PROJECT_UPDATED'));
			}
			return sendResponse($CompanyProject,trans('message.COMPANY_PROJECT_CREATED'));
		}
		else{
			return sendError($CompanyProject, trans('message.COMPANY_PROJECT_ERROR'));
		}
	}

	/**
	 * Show the specified resource.
	 * @param int $id
	 * @return Renderable
	 */
	public function show(Request $request)
	{
		if(isset($request->id) && !empty($request->id)) {
			$id 				= $request->id;
			$COMPANY_PROJECT 	= CompanyProjects::where(['id'=>$id])->first();
			return sendResponse($COMPANY_PROJECT,'COMPANY PROJECT DETAILS');
		}
		return sendError('Record Not Found');
	}
}
