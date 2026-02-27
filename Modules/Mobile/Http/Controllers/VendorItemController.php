<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\VendorItem;
use Modules\Company\Entities\HsnCodeMaster;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Http\Requests\VendorItemRequest;
use Modules\Company\Http\Requests\VendorItemApproveRequest;
use Auth;

class VendorItemController extends Controller
{
	/*
	Use 	: create po
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function list(Request $request){
		$vendor_id 	= Auth::guard(VENDOR_GUARD_API)->user()->id;
		$active 	= Active;
		$request->request->add(['active' => $active]);
		$data 		= VendorItem::getAll($request,$vendor_id);
		$msg 		=  (!empty($data)) ? trans('mobile::message.RECORD_FOUND',array("name" => ITEM)) : trans('mobile::message.RECORD_NOT_FOUND',array("name" => ITEM));
		return sendResponse($data,$msg);
	}

	/*
	Use 	: item store
	Date 	: 23 feb 2022
	Author 	: Hasmukhi
	*/
	public function store(VendorItemRequest $request)
	{
		try {
			$itemID = (isset($request->id) && !empty($request->id)) ? $request->id : 0;
			$item 	= VendorItem::StoreItem($request);
			$msg  	=  ($itemID > 0) ? trans('mobile::message.CREATED',array("name" => ITEM)) : trans('mobile::message.UPDATED',array("name" => ITEM));
			return sendResponse($item,$msg);
		}catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: item Approve
	Date 	: 23 Feb 2022
	Author 	: Hasmukhi
	*/
	public function itemApprove(VendorItemApproveRequest $request){
		try {
			$userid 	= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$item_id 	= (isset($request->item_id) && (!empty($request->item_id)) ? $request->item_id : 0);
			$status 	= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$data 		= VendorItem::approveItem($request,$item_id,$userid);
			if ($data > 0) {
				$msg 	=  ($status == 1) ? trans('mobile::message.APPROVED',array("name" => ITEM)) : trans('mobile::message.REJECTED',array("name" => ITEM));
				return sendResponse($data,$msg,ERROR_STATUS);
			} else {
				return sendResponse($data,trans('mobile::message.RECORD_NOT_FOUND',array("name" => ITEM)),ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}    	
	}

	/*
	Use 	: Hsn Code List
	Date 	: 17 June 2022
	Author 	: Arun
	*/
	public function hsnCodeList(Request $request){
		
		$hsnCodeList = HsnCodeMaster::getHsnCodeList($request);
		return sendResponse($hsnCodeList,'Hsn Code List');
	}
}
