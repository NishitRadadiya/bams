<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Company\Entities\VendorItem;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\HsnCodeMaster;
use Modules\Company\Http\Requests\VendorItemRequest;
use Yajra\DataTables\Facades\DataTables;
use Modules\Company\Http\Requests\VendorItemApproveRequest;

class VendorItemController extends Controller
{
	/*
	Use 	: list of item
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function index(Request $request)
	{
		if ($request->ajax()) {
			$item_id 	= (isset($request->item_id) && (!empty($request->item_id)) ? $request->item_id : 0);
			$id 		= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
			$item_ids	= (!empty($item_id) ? $item_id : $id);
			$request->request->add(['web'=>1,'id'=>$item_ids]);
			$data 		= VendorItem::getAll($request);
			return DataTables::of($data)
				->addIndexColumn()
				->addColumn('is_approve_span', function ($row) {
					if ($row['is_approve'] == 1) {
						return '<span class="badge badge-glow bg-success" data-toggle="tooltip" data-row="'.$row["id"].'" title="Approve">A</span>';
					} elseif ($row['is_approve'] == 2) {
						return '<span class="badge badge-glow bg-danger" data-toggle="tooltip" data-row="'.$row["id"].'" title="Reject">R</span>';
					} else {
						return '<span class="badge badge-glow pe-auto bg-primary" data-toggle="tooltip" data-row="'.$row["id"].'" title="Pending">P</span>';
					}
				})
				->addColumn('status', function ($row) {
					if ($row['status'] == 1) {
						return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Active">A</span>';
					} else {
						return '<span class="badge badge-glow bg-danger" data-toggle="tooltip" title="Inactive">I</span>';
					}
				})
				->addColumn('created_by_name',function ($row) {
					if(!empty($row["vendor_id"])){
						$created_by_name= VendorMaster::where('id',$row["vendor_id"])->value('name');
					} else {
						$created_by_name= CompanyUser::where('companyuserid',$row["created_by"])->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
					}
					return $created_by_name;
				})
				->addColumn('created_date',function($row){
					return date(LIST_DATE_FORMAT,strtotime($row['created_at']));
				})
				->addColumn('approve_rejected_by_name', function ($row) {
					$approve_rejected_by_name 	= '';
					if(isset($row["is_approve"]) && $row["is_approve"]!=0){
						$approve_rejected_by_name= CompanyUser::where('companyuserid',$row["approve_by"])->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
					}
					return $approve_rejected_by_name;
				})
				->addColumn('action', function ($row) {
					$action = ['row' => $row];
					return view("company::items.action", $action)->render();
				})
				->rawColumns(['is_approve_span','created_by_name','approve_rejected_by_name','status','action'])
				->make(true);
		}
		return view('company::items.index');
	}

	/*
	Use 	: list of item
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function list(Request $request)
	{
		$active = Active;
		$request->request->add(['active' => $active]);
		$data 	= VendorItem::getAll($request);
		if ($data) {
			return sendResponse($data, 'Vendor Item List');
		}
		return sendError('Error', $data);
	}

	/*
	Use 	: item export excel
	Date 	: 27 May 2022
	Author 	: Shivam
	*/
	public function getItemExport(Request $request)
	{
		try {
			$keyword	= (isset($request->keyword) && (!empty($request->keyword)) ? $request->keyword : "");
			$hsn_code 	= (isset($request->hsn_code) && (!empty($request->hsn_code)) ? $request->hsn_code : "");
			$date_status= (isset($request->date_status) && (!empty($request->date_status)) ? $request->date_status : "");
			$is_approval= (isset($request->is_approval) && (!empty($request->is_approval)) ? $request->is_approval : "");
			$start_date = (isset($request->start_date) && (!empty($request->start_date)) ? $request->start_date : "");
			$end_date 	= (isset($request->end_date) && (!empty($request->end_date)) ? $request->end_date : "");
			$request->request->add(['web' => 1]);
			$data 		= VendorItem::getAll($request);
			$myFile 	= view('company::export.item-export')->with('data', $data);
			$filename 	= 'Item-'.date('Y-m-d').'.xls';
			$response 	=  array(
				'name' => $filename, //no extention needed
				'file' => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($myFile) //mime type of used format
			 );
			return $response;
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}    	
	}
	
	/*
	Use 	: view of create item
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function create()
	{
		return view('company::create');
	}

	/*
	Use 	: view of store item
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function store(VendorItemRequest $request)
	{
		$item = VendorItem::StoreItem($request);
		if (isset($item) && !empty($item)) {
			if (isset($request->id) && !empty($request->id)) {
				return sendResponse($item, 'Item updated successfully.');
			}
			return sendResponse($item, 'Item created successfully.');
		}
		return sendError('Error', []);
	}

	/*
	Use 	: view of store api
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function vendorItemstoreAPI(VendorItemRequest $request)
	{
		$item = VendorItem::StoreItem($request);
		if (isset($item) && !empty($item)) {
			if (isset($request->id) && !empty($request->id)) {
				return sendResponse($item, 'Item updated successfully.');
			}
			return sendResponse($item, 'Item created successfully.');
		}
		return sendError('Error', []);
	}



	/*
	Use 	: view of show
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function show($id)
	{
		return view('company::show');
	}

	/*
	Use 	: edit item
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function edit($id)
	{
		return view('company::edit');
	}

	/*
	Use 	: update item
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function update(Request $request, $id)
	{
		//
	}

	/*
	Use 	: destroy item
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function destroy(Request $request)
	{
		$request->merge(['status'=>0]);
		$item=VendorItem::destory($request);
		if($item){
			return sendResponse($item,'Status changed successfully.');
		}
		return sendError('Error',$item);
	}


	/*
	Use 	: Approve And Reject item
	Date 	: 10 March 2022
	Author 	: Knaiya
	*/
	public function Approve(VendorItemApproveRequest $request){
		try {
			$userid 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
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
	Use 	: auto Vendor Item
	Date 	: 12 April 2022
	Author 	: Hasmukhi
	*/
	public static function autoComplateVendorItem(Request $request) {
		$result = [];
		$data 	= VendorItem::autoComplateVendorItem($request);
		if(!empty($data)){
			$result = response()->json($data);		        	
		}
		return $result;
	}

	/*
	Use 	: Change status
	Date 	: 27 May 2022
	Author 	: Hasmukhi
	*/
	public function changeStatus(Request $request)
	{
		$company_id	= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 	= COMPANY_USER_TYPE;
		$item_id 	= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
		$request->request->add(['user_type' => $user_type]);
		$vendor 	= VendorItem::ChangeStatus($request,$item_id);
		if ($vendor == Active) {
			return sendResponse($vendor,'Vendor Marked as Active.');
		} else {
			return sendResponse($vendor,'Vendor Marked as In-Active.');
		}
		return sendError('Error while changing vendor status.',$vendor);
	}

	/*
	Use 	: auto Item HSN Code
	Date 	: 23 June 2022
	Author 	: Arun
	*/
	public static function autoComplateItemHSN(Request $request) {
		$result = [];
		$data 	= HsnCodeMaster::autoComplateItemHSN($request);
		if(!empty($data)){
			$result = response()->json($data);		        	
		}
		return $result;
	}

	/*
	Use 	: auto Item HSN Code
	Date 	: 23 June 2022
	Author 	: Arun
	*/
	public static function get_hsncode(Request $request){

		$result = [];
		$data 	= HsnCodeMaster::get_HSNCode($request);
		if(!empty($data)){
			$result = response()->json($data);		        	
		}
		return $result;
	}
}
