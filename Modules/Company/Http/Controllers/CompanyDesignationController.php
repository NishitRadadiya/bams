<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Designation;
use App\Models\Department;
use App\Models\DesignationReporting;
use Illuminate\Support\Facades\DB;
use function PHPSTORM_META\type;
class CompanyDesignationController extends Controller
{
	/*
	Use 	: view of company Designation list
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public function index(Request $request)
	{
		$departments             = Department::getAll();
		return view('company::designation.index',compact('departments'));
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
		$data 			= Designation::getDesignationListWeb($request,$userid,$user_type);
		return $data;
	}

	/*
	Use 	: Add Company Designation
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public function store(Request $request)
	{
		$designation=Designation::addDesignation($request);
		if(!empty($designation)){
			if(!is_object($designation)==1) {
				return sendError($designation, trans('message.DESIGNATION_EXIST'));
			}
			if(isset($request->id) && !empty($request->id)){
				return sendResponse($designation,trans('message.DESIGNATION_UPDATED'));
			}
			return sendResponse($designation,trans('message.DESIGNATION_CREATED'));
		}
		else{
			return sendError($designation, trans('message.DESIGNATION_ERROR'));
		}
	}

	/*
	Use 	: view of company Designation list
	Date 	: 01/11/23
	Author 	: Hardik
	*/
	public function designationDropDown(Request $request)
	{
		$designations       = Designation::autoCompleteDesignation($request);
		return $designations;
	}

	/**
	 * Show the specified resource.
	 * @param int $id
	 * @return Renderable
	 */
	public function show(Request $request)
	{
		if(isset($request->id) && !empty($request->id)){
			$id 			= $request->id;
			$designation 	= Designation::where(['id'=>$id])->first();

			$designation->reporting_to = DesignationReporting::select(
							'd.id',
							'd.name as reporting_designation'
					)
					->leftjoin('designation','designation.id','=','designation_reporting.designation_id')
					->leftjoin('designation as d','d.id','=','designation_reporting.reporting_designation_id')
					->where('designation_id',$designation->id)
					->get();

			return sendResponse($designation,'Designation List');
		}
		return sendError('Record Not Found');
	}
}
