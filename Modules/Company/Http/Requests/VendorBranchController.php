<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\VendorPO;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Company\Entities\VendorBranches;
use Auth;

class VendorBranchController extends Controller
{
	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function branchList(Request $request)
	{
		$company_id = Auth::guard(VENDOR_GUARD_API)->user()->company_id;
		$request->request->add(['company_id' => $company_id]);
		$data 		= CompanyBranch::getBranchListData($request);
        return sendResponse($data,'Branch List');
	}

	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function vendorBranchList(Request $request)
	{
		$company_id = Auth::guard(COMPANY_GUARD_API)->user()->company_id;
		$request->request->add(['company_id' => $company_id]);
		$data 		= CompanyBranch::getBranchListData($request);
        return sendResponse($data,'Branch List');
	}

	/*
	Use 	: branch list
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function vendorBranchListData(Request $request)
	{
		if (\Auth::guard(VENDOR_GUARD_API)->check()) {
			$company_id = Auth::guard(VENDOR_GUARD_API)->user()->company_id;
			$user_type 	= VENDOR_TYPE;
		} else {
			$company_id = Auth::guard(COMPANY_GUARD_API)->user()->company_id;
			$user_type 	= COMPANY_USER_TYPE;
		}
		
		$vendor_id 	= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : "");
		$request->request->add(['company_id' => $company_id]);
		$data 		= VendorBranches::getAll($request,$vendor_id);
        return sendResponse($data,'Branch List');
	}
}
