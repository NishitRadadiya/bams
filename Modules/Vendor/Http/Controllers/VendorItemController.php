<?php

namespace Modules\Vendor\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Company\Entities\VendorItem;
use Modules\Company\Http\Requests\VendorItemRequest;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\HsnCodeMaster;
use Yajra\DataTables\Facades\DataTables;

class VendorItemController extends Controller
{
	/*
	use 	: get Vendor With Item  Details
	Author 	: Rahul Verma
	date	: 11-03-2022
	*/
	public function index(Request $request)
	{
		if ($request->ajax()) {
			$vendor_id		=	Auth::guard(VENDOR_GUARD_WEB)->user()->id;
			$data = VendorItem::getAll($request, $vendor_id);
			return DataTables::of($data)
				->addIndexColumn()
				->addColumn('is_approve_span', function ($row) {
					if ($row['is_approve'] == 1) {
						return '<span class="badge badge-glow bg-success pandding-approval point-cursor" data-row="' . $row["id"] . '" title="Approve">Approve</span>';
					} elseif ($row['is_approve'] == 2) {
						return '<span class="badge badge-glow bg-danger pandding-approval point-cursor" data-row="' . $row["id"] . '" title="Reject">Reject</span>';
					} else {
						return '<span style="cursor:pointer" class="badge badge-glow pandding-approval bg-warning point-cursor" data-row="' . $row["id"] . '" title="Pending">Pending</span>';
					}
				})
				->addColumn('status', function ($row) {
					if ($row['status'] == true) {
						return '<span class="badge badge-glow bg-success" title="Active">A</span>';
					} else {
						return '<span class="badge badge-glow bg-warning" title="Inactive">I</span>';
					}
				})
				->addColumn('created_by_name', function ($row) {
					if (!empty($row["vendor_id"])) {
						$created_by_name = VendorMaster::where('id', $row["vendor_id"])->value('name');
					} else {
						$created_by_name = CompanyUser::where('companyuserid', $row["created_by"])->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
					}
					return $created_by_name;
				})
				->addColumn('action', function ($row) {
					$action = ['row' => $row];
					return view("vendor::items.action", $action)->render();
				})
				->rawColumns(['is_approve_span', 'created_by_name', 'status', 'action'])
				->make(true);
		}
		return view('vendor::items.index');
	}

	/*
	use 	: Store Vendor With Item  Details
	Author 	: Rahul Verma
	date	: 11-03-2022
	*/
	public function store(VendorItemRequest $request)
	{
		$item = VendorItem::StoreItem($request);
		if (isset($item) && !empty($item)) {
			if (isset($request->id) && !empty($request->id)) {
				return sendResponse($item, 'Sucessfully Updated Vendor Item');
			}
			return sendResponse($item, 'Sucessfully Create Vendor Item');
		}
		return sendError('Error', []);
	}

	/*
	use 	: destroy Vendor With Item  Details
	Author 	: Rahul Verma
	date	: 11-03-2022
	*/
	public function destroy(Request $request)
	{
		$item = VendorItem::changestatus($request->id,0);
		if ($item) {
			return sendResponse($item, 'Successfully Change Status');
		}
		return sendError('Error', $item);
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

	/*
	Use 	: auto Vendor Item
	Date 	: 13/02/23
	Author 	: Hardik
	*/
	public static function autoComplateVendorItem(Request $request) {
		$result = [];
		$data 	= VendorItem::autoComplateVendorItem($request);
		if(!empty($data)){
			$result = response()->json($data);		        	
		}
		return $result;
	}
}
