<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\CountryMaster;
use Modules\Admin\Http\Requests\CompanyBranchRequest;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;

use function PHPSTORM_META\type;

class CompanyBranchController extends Controller
{
	/**
	 * Display a listing of the resource.
	 * @return Renderable
	 */
	public function index(Request $request)
	{
        if($request->ajax()){
            $data = CompanyBranch::getAll($request);
            return DataTables::of($data)->make(true);
        }
		return view('company::branch.index');
	}

	/*
	Use 	: Branch List
	Date 	: 24 feb 2022
	Author 	: Kanaiya
	*/
	public function list(Request $request)
	{
		if (\Auth::guard(VENDOR_GUARD_API)->check()) {
			$userid		= Auth::guard(VENDOR_GUARD_API)->user()->id;
			$user 		= Auth::guard(VENDOR_GUARD_API)->user();
			$company_id	= Auth::guard(VENDOR_GUARD_API)->user()->company_id;
			$user_type 	= VENDOR_TYPE;
		} else {
			$userid		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user 		= Auth::guard(COMPANY_GUARD_API)->user();
			$company_id	= Auth::guard(COMPANY_GUARD_API)->user()->company_id;
			$user_type 	= COMPANY_USER_TYPE;
		}
		$request->merge(['company_id'=>$company_id]);
		$data = CompanyBranch::getBranchListData($request);
        return sendResponse($data,'Branch List');
	}

	/**
	 * Show the form for creating a new resource.
	 * @return Renderable
	 */
	public function create()
	{
		$countrys = CountryMaster::getAll();
		return view('company::branch.create', compact('countrys'));
	}

	/**
	 * Store a newly created resource in storage.
	 * @param Request $request
	 * @return Renderable
	 */
	public function store(CompanyBranchRequest $request)
	{
		$branch     =   CompanyBranch::StoreCompanyBranch($request->all());
		if ($branch) {
            return sendResponse($branch,'successfully Created  Company Branch');
		} else {
            return sendError('error',[]);
		}
	}

	/**
	 * Show the specified resource.
	 * @param int $id
	 * @return Renderable
	 */
	public function show($id)
	{
		return view('admin::show');
	}

	/**
	 * Show the form for editing the specified resource.
	 * @param int $id
	 * @return Renderable
	 */
	public function edit($id)
	{
		$branch = CompanyBranch::getBranch($id);
		$countrys = CountryMaster::getAll();
		return view('company::branch.edit', compact('branch', 'countrys'));
	}

	/**
	 * Update the specified resource in storage.
	 * @param Request $request
	 * @param int $id
	 * @return Renderable
	 */
	public function update(CompanyBranchRequest $request)
	{
		$branch     =   CompanyBranch::StoreCompanyBranch($request->all(), $request->id);
		if ($branch) {
            return sendResponse($branch,'successfully Updated Branch');
		}
        return sendError('error',[]);
	}

	/**
	 * Remove the specified resource from storage.
	 * @param int $id
	 * @return Renderable
	 */
	public function destroy(Request $request)
	{

		$branch = CompanyBranch::CompnayBranchDestroy($request->id,false);
		if ($branch) {
            return sendResponse([],'Successfully Delete Branch');
		}
        return sendError('Error Branch Deleting',[]);
	}

	public function CompnayBranchUploadLogo(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'company_logo' => 'required|mimes:png,jpg,jpeg|max:2048'
		]);

		if ($validator->fails()) {
			return response()->json(['status' => false, 'message' => $validator->errors()->first('company_logo')]);
		} else {
			$branch = CompanyBranch::CompnayBranchUploadLogo($request);
			return ($branch) ? "successfully Upload Logo" : "Error Uploading.";
		}
	}

	/*
	Use 	: auto Complate Vendor
	Date 	: 12 Jan 2023
	Author 	: Arun
	*/
	public static function autoComplateCompanyBranch(Request $request) {
		$result = [];
		$data 	= CompanyBranch::autoComplateCompanyBranch($request);
		if(!empty($data)){
			return sendResponse($data,'Branch List');       	
		}
		return sendError('error',[]);
	}
}
