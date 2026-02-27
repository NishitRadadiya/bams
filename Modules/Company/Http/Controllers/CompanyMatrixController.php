<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\UserPriceMatrix;
use Modules\Company\Entities\CompanyParameter;
use App\Models\Department;
use Modules\Company\Entities\CompanyGroupMaster;
use Illuminate\Support\Facades\DB;
use function PHPSTORM_META\type;

class CompanyMatrixController extends Controller
{
	/*
	Use 	: view of company Designation list
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public function index(Request $request)
	{
		$users             	= CompanyUser::get();
		$CostTypeList		= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_id');
		return view('company::matrix.index',compact('users','CostTypeList'));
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
		$data 			= UserPriceMatrix::getMatrixListWeb($request,$userid,$user_type);
		return $data;
	}

	/*
	Use 	: Add Company Matrix
	Date 	: 24/08/23
	Author 	: Hardik
	*/
	public function store(Request $request)
	{
		$matrix=UserPriceMatrix::addMatrix($request);
		if(!empty($matrix)) {
			if(!is_object($matrix)==1) {
				return sendError('error',trans('message.MATRIX_EXIST'));
			}
			if(isset($request->id) && !empty($request->id)){
				return sendResponse($matrix,trans('message.MATRIX_UPDATED'));
			}
			return sendResponse($matrix,trans('message.MATRIX_CREATED'));
		}
		else{
			return sendError('error', trans('message.MATRIX_ERROR'));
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
			$matrix=UserPriceMatrix::where(['id'=>$id])->first();
			return sendResponse($matrix,'Matrix List');
		}
		return sendError('Record Not Found');
	}

	/**
	 * Remove the specified resource from storage.
	 * @param int $id
	 * @return Renderable
	 */
	public function delete(Request $request)
	{
		$matrix=UserPriceMatrix::deleteMatrix($request);
		if(!empty($matrix)){
			return sendResponse([],'Succesfully Delete parameter.');
		}
		else{
			return sendError('Error.');
		}
	}
}
