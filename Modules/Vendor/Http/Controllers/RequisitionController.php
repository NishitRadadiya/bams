<?php

namespace Modules\Vendor\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Entities\QuotationMaster;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Requests\RequisitionRequest;
use Auth;
use DataTables;

class RequisitionController extends Controller
{
	/*
	Use 	: view of requisiton list
	Date 	: 28 April 2022
	Author 	: Shubham
	*/
	public function index()
	{
		$user_type   = VENDOR_TYPE;
		return view('vendor::requisition.requisition-list',["user_type" => $user_type ]);
	}

	/*
	Use 	: get requisiton list
	Date 	: 28 April 2022
	Author 	: Shubham
	*/
	public function getRequisitionData(Request $request)
	{
		try {
			$userid			= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
			$user_type 		= VENDOR_TYPE;
			$requisition_id = (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : 0);
			$request->request->add(['web' => 1]);
			$data 			= RequisitionMaster::getRequisitionListForWeb($request,$userid,$user_type);
			return $data;
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: requsition get by id view in model
	Date 	: 16 May 2022
	Author 	: Hasmukhi
	*/
	public static function requisitionListShow(Request $request,$requisition_id=0)
	{
		try {
			$userid					= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
			$user_type 				= VENDOR_TYPE;
			$decode_requisition_id 	= decode($requisition_id);
			$request->request->add(['requisition_id' => $decode_requisition_id,"web" => 1]);
			$data 					= RequisitionMaster::getRequisitionList($request,$userid,$user_type);
			return view('company::requisition.requisition-view',["data"=>$data,"user_type" => $user_type]);
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}
}
