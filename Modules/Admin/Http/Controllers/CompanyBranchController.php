<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\CountryMaster;
use Modules\Admin\Entities\StateMaster;
use Modules\Admin\Entities\CityMaster;
use Modules\Admin\Http\Requests\CompanyBranchRequest;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;

use function PHPSTORM_META\type;

class CompanyBranchController extends Controller
{
	/*
	Use 	: view of company branch list
	Date 	: 30 MArch 2022
	Author 	: Kanaiya
	*/
	public function index(Request $request)
	{
		if($request->ajax()){
			$request->merge(['company_id'=>Auth::guard(COMPANY_GUARD_WEB)->user()->company_id]);
			$data = CompanyBranch::getAllBranchWeb($request);
			return $data;
		}
		return view('company::branch.index');
	}

	/*
	Use 	: get company branch list
	Date 	: 30 March 2022
	Author 	: Kanaiya
	*/
	public function list(Request $request)
	{
		$data = CompanyBranch::getBranchListData($request);
		return sendResponse($data,'Branch List');
	}

	/*
	Use 	: Create company branch
	Date 	: 30 March 2022
	Author 	: Kanaiya
	*/
	public function create()
	{
		$countrys = CountryMaster::getAll();
		return view('company::branch.create', compact('countrys'));
	}

	/*
	Use 	: Store company branch
	Date 	: 30 March 2022
	Author 	: Kanaiya
	*/
	public function store(CompanyBranchRequest $request)
	{
		$branch     =   CompanyBranch::StoreCompanyBranch($request->all());
		if ($branch) {
			if(Auth::guard(ADMIN_GUARD_WEB)->check()){
				$route =route('admin.company-index');
			}else if(Auth::guard(COMPANY_GUARD_WEB)->check()){
				$route =route('company.branch');
			}else{
				$route=null;
			}
			return sendResponse($branch,'successfully Created  Company Branch',$route);
		} else {
			return sendError('error',[]);
		}
	}

	/*
	Use 	: Edit view of company branch
	Date 	: 30 March 2022
	Author 	: Kanaiya
	*/
	public function edit($id)
	{
		$decode_id 	= decode($id);
		$branch 	= CompanyBranch::getBranch($decode_id);
		$countrys 	= CountryMaster::getAll();
		if(isset($branch['country']) && !empty($branch['country'])){

			$states 	= StateMaster::getStateBycountry($branch['country']);
		}
		if(isset($branch['state']) && !empty($branch['state'])){

			$cities 	= CityMaster::gecityBystate($branch['state']);
		}
		return view('company::branch.edit', [	'branch' 	=> $branch, 
												'countrys'	=> $countrys,
												'states'	=> !empty($states)?$states:array(),
												'cities'	=> !empty($cities)?$cities:array(),
												'id' 		=> $id,
											]);
	}

	/*
	Use 	: Update data of company branch
	Date 	: 30 March 2022
	Author 	: Kanaiya
	*/
	public function update(CompanyBranchRequest $request)
	{
		$company_id = Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$branch_id 	= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
		$request->request->add(['company_id' => $company_id]);
		$branch     = CompanyBranch::StoreCompanyBranch($request->all(), $branch_id);
		if ($branch) {
			if(Auth::guard(ADMIN_GUARD_WEB)->check()){
				$route =route('admin.company-index');
			}else if(Auth::guard(COMPANY_GUARD_WEB)->check()){
				$route =route('company.branch');
			}else{
				$route=null;
			}
			return sendResponse($branch,'successfully Updated Branch',$route);
		}
		return sendError('error',[]);
	}

	/*
	Use 	: destory data of company branch
	Date 	: 30 March 2022
	Author 	: Kanaiya
	*/
	public function destroy(Request $request)
	{
		$id 		= (isset($request->id) && (!empty($request->id)) ? $request->id : 0);
		$decode_id 	= decode($id);
		$branch 	= CompanyBranch::CompnayBranchDestroy($decode_id,false);
		if ($branch) {
			return sendResponse([],'Successfully Delete Branch');
		}
		return sendError('Error Branch Deleting',[]);
	}

	/*
	Use 	: auto Complate Vendor
	Date 	: 12 April 2022
	Author 	: Hasmukhi
	*/
	public static function autoComplateCompanyBranch(Request $request) {
		$result = [];
		$data 	= CompanyBranch::autoComplateCompanyBranch($request);
		if(!empty($data)){
			$result = response()->json($data);		        	
		}
		return $result;
	}
}
