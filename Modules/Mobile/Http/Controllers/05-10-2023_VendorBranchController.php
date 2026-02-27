<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\VendorPO;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\VendorBranchVerification;
use Modules\Company\Http\Requests\VendorBranchRequest;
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
		try {
			$company_id = Auth::guard(VENDOR_GUARD_API)->user()->company_id;
			$request->request->add(['company_id' => $company_id]);
			$data 		= CompanyBranch::getBranchListData($request);
			return sendResponse($data,trans('message.BRANCH_LIST'));
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function vendorBranchList(Request $request)
	{
		try{
			$company_id = Auth::guard(COMPANY_GUARD_API)->user()->company_id;
			$request->request->add(['company_id' => $company_id]);
			$data 		= CompanyBranch::getBranchListData($request);
			return sendResponse($data,trans('message.BRANCH_LIST'));
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: branch list
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function vendorBranchListData(Request $request)
	{
		try{
			$vendor_id 		= 0;
			if (\Auth::guard(VENDOR_GUARD_API)->check()) {
				$company_id = Auth::guard(VENDOR_GUARD_API)->user()->company_id;
				$vendor_id 	= Auth::guard(VENDOR_GUARD_API)->user()->id;
				$user_type 	= VENDOR_TYPE;
			} else {
				$company_id = Auth::guard(COMPANY_GUARD_API)->user()->company_id;
				$user_type 	= COMPANY_USER_TYPE;
			}			
			$request->merge(['company_id' => $company_id]);
			$data 		= VendorBranches::autoComplateVendorBranch($request);
			return sendResponse($data,trans('message.BRANCH_LIST'));
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: store vendor branch
	Date 	: 29 June 2022
	Author 	: Hasmukhi
	*/
	public function storeVendorBranch(VendorBranchRequest $request)
	{
		try{
			$auth_vendor 	= auth(VENDOR_GUARD_API)->user();
			$request->merge(['company_id' => $auth_vendor->company_id]);
			$request->merge(['created_by' => $auth_vendor->id]);
			$vendor_id 		= $auth_vendor->id;
			$vendor 		= 0;
			$branch_id 		= (isset($request->branch_id) && !empty($request->branch_id) ? $request->branch_id : 0);
			if(VENDOR_BRANCH_VERIFY_FLAG){
				$vendor 	= VendorBranchVerification::StoreBranch($request,$vendor_id);
			} else {
				$vendor 	= VendorBranches::StoreBranch($request, $branch_id, $vendor_id, true);
			}
			$msg 			= (!empty($branch_id)) ? trans('message.VENDOR_BRANCH_UPDATED') : trans('message.VENDOR_BRANCH_SAVED');
			return sendResponse($vendor,$msg);
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: branch get By Id
	Date 	: 29 June 2022
	Author 	: Hasmukhi
	*/
	public function getBranchById(Request $request) 
	{
		try{
			$auth_vendor= auth(VENDOR_GUARD_API)->user();
			$company_id = Auth::guard(VENDOR_GUARD_API)->user()->company_id;
			$user_type 	= VENDOR_TYPE;
			$vendor_id 	= $auth_vendor->id;
			$branch_id 	= (isset($request->branch_id) && !empty($request->branch_id) ? $request->branch_id : 0);
			$data 		= VendorBranches::getBranchById($request,$vendor_id,$branch_id);
			return sendResponse($data,trans('message.BRANCH_DATA_FETCH'));
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: all branch list
	Date 	: 29 June 2022
	Author 	: Hasmukhi
	*/
	public function vendorAllBranchList(Request $request)
	{
		try{
			if (\Auth::guard(VENDOR_GUARD_API)->check()) {
				$company_id = Auth::guard(VENDOR_GUARD_API)->user()->company_id;
				$user_type 	= VENDOR_TYPE;
				$vendor_id 	= Auth::guard(VENDOR_GUARD_API)->user()->id;
			} else {
				$company_id = Auth::guard(COMPANY_GUARD_API)->user()->company_id;
				$user_type 	= COMPANY_USER_TYPE;
			}
			$request->request->add(['company_id' => $company_id,"vendor_id" => $vendor_id]);
			$data 		= VendorBranches::getAll($request,$vendor_id,true);
			return sendResponse($data,trans('message.BRANCH_LIST'));
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: Change status
	Date 	: 29 June 2022
	Author 	: Hasmukhi
	*/
	public function changeStatus(Request $request)
	{
		try{
			$company_id	= Auth::guard(VENDOR_GUARD_API)->user()->company_id;
			$vendor_id	= Auth::guard(VENDOR_GUARD_API)->user()->id;
			$user_type 	= VENDOR_TYPE;
			$branch_id 	= (isset($request->branch_id) && (!empty($request->branch_id)) ? $request->branch_id : 0);
			$request->request->add(['user_type' => $user_type]);
			$vendor 	= VendorBranches::ChangeStatus($request,$branch_id);
			if ($vendor == Active) {
				return sendResponse($vendor,trans('message.BRANCH_ACTIVE'));
			} else {
				return sendResponse($vendor,trans('message.BRANCH_INACTIVE'));
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}
}