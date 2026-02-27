<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorItem;
use Modules\Company\Entities\CompanyProjects;
use Auth;
use Modules\Company\Http\Requests\UserPORequest;

class VendorPOController extends Controller
{
	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function create()
	{
		$user_type 			= COMPANY_USER_TYPE;
		$user_id 			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$company_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$CompanyProjects	= CompanyProjects::getCompanyProjectDropdown($company_id);
		dd($CompanyProjects);
		die;
		return view('company::vendor.po.create', compact('CompanyProjects'));
    }
	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function edit(Request $request,$id)
	{
		$id					= decode($id);
		$user_type 			= COMPANY_USER_TYPE;
		$user_id 			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$company_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$po					= VendorPO::getById($request, $user_type, $user_id, $id);
		$vendors			= VendorMaster::get();
		$items				= VendorItem::get();
		$CompanyProjects 	= CompanyProjects::getCompanyProjectDropdown($company_id);
		return view('company::vendor.po.edit', compact('vendors', 'items', 'po','CompanyProjects'));
    }

	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function POUpdate(Request $request)
	{
		try {
			$po_id			= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$user_type 		= COMPANY_USER_TYPE;
			$branch_type 	= COMPANY_USER_TYPE;
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$request->request->add(["user_type" => $user_type,"branch_type" => $branch_type,"user_id" => $user_id]);
			$data['id']			=  VendorPO::po_create($request,$vendor_id, $po_id);
			$data['url']		=  route('company.po.list');
			return sendResponse($data,"PO Updated successfully" );
		}
		catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function POCreate(Request $request)
	{
		try {
			$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$user_type 		= COMPANY_USER_TYPE;
			$branch_type 	= COMPANY_USER_TYPE;
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$request->request->add(["user_type" => $user_type,"branch_type" => $branch_type,"user_id" => $user_id]);
			$data['id']			=  VendorPO::po_create($request,$vendor_id);
			$data['url']		=  route('company.po.list');
			return sendResponse($data,"PO Create successfully" );
		}
		catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function poList(Request $request)
	{
		try {
			$user_id 		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user_type 		= COMPANY_USER_TYPE;
			$data 			= VendorPO::po_list($request,$user_type,$user_id);
			return sendResponse($data,"PO fetch successfully");
		}
		catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}  
	}

	/*
	Use 	: item Approve
	Date 	: 23 Feb 2022
	Author 	: Hasmukhi
	*/
	public function poApprove(Request $request)
	{
		try {
			$po_id 		= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$user_id 	= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$group_id 	= Auth::guard(COMPANY_GUARD_API)->user()->user_type;
			$user_type 	= COMPANY_USER_TYPE;
			$data 		= VendorPO::approvePO($request,$po_id,$user_id,$user_type,$group_id);
			if ($data > 0) {
				return sendResponse($data,trans('mobile::message.RECORD_APPROVED'));
			} else {
				return sendResponse($data,trans('mobile::message.RECORD_NOT_APPROVED'),ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}    	
	}
}
