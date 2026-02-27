<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\TransporterPO;
use Modules\Company\Entities\PoGrnMaster;
use Modules\Company\Entities\VendorMaster;
//use Modules\mobile\Http\Requests\TransporterPORequest;
use Auth;

class TransporterPOController extends Controller
{
	/*
	Use 	: create Transporter po
	Date 	: 13 oct 2022
	Author 	: Arun
	*/
	public function POCreate(Request $request){
		
		try {
			$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$po_id 			= (isset($request->id) && (!empty($request->id)) ? $request->id : 0);
			$user_type 		= COMPANY_USER_TYPE;
			$branch_type 	= COMPANY_USER_TYPE;
			$user 			= Auth::guard(COMPANY_GUARD_API)->user();
			$user_id 		= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$request->request->add(["user_type" => $user_type,"branch_type" => $branch_type,"user_id"=>$user_id,"user" => $user]);
			$data 			=  TransporterPO::po_create($request,$vendor_id,$po_id);
			$msg 			=  ($po_id > 0) ? trans('message.PO_UPDATED') : trans('message.PO_CREATED');
			return sendResponse($data,$msg);
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	public function VendorDataForLR(Request $request)
	{
		$result = [];
		$data 	= VendorMaster::VendorAutoComplete($request);
		if(!empty($data)) {
			$result = $data;
		}
		return sendResponse($result, 'Vendor Found');
	}
}