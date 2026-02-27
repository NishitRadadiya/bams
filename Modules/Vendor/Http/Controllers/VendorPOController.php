<?php

namespace Modules\Vendor\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\PoGrnMaster;
use Illuminate\Routing\Controller;
use DataTables;
use Illuminate\Support\Facades\Auth;

class VendorPOController extends Controller
{
	/*
	USe 	: po create list
	Date 	: 28 March 2022
	Author 	: Kanaiya
	*/
	public function index(Request $request, $is_acknowledge=null)
	{
		$is_acknowledge = (!empty($is_acknowledge))?decode($is_acknowledge):'';
		$user 			= Auth::guard(VENDOR_GUARD_WEB)->user();
		$regional_segment = $user->regional_segment;
		if ($request->ajax()) {
			$user_id 		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
			$user_type 		= VENDOR_TYPE;
			$request->request->add(['user' => $user]);
			return VendorPO::poListWeb($request,$user_type,$user_id);
			return DataTables::of($data)
				->addIndexColumn()
				->addColumn('is_approve_btn', function ($row) {
					if ($row['is_approve']==1) {
						return '<span class="badge badge-glow bg-success">Approve</span>';
					} elseif($row['is_approve']==2) {
						return '<span class="badge badge-glow bg-danger">Rejected</span>';
					}else{
						return '<span style="cursor:pointer" class="badge badge-glow pandding-approval bg-warning" data-row="'.$row["id"].'">Panding</span>';
					}
				})
				->addColumn('action', function ($row) {
					// $row->encid = encode($row['id']);
					$action = ['row' => $row];
					return view("vendor::po.action", $action)->render();
				})
				->rawColumns([ 'is_approve_btn','action'])
				->make(true);
		}
		return view('vendor::po.index', compact('is_acknowledge','regional_segment'));
	}

	/*
	USe 	: show view of invoice data
	Date 	: 07 May 2022
	Author 	: Shubham
	*/
	public function show(Request $request,$po_id=0)
    {
        try {
        	if (\Auth::guard(VENDOR_GUARD_WEB)->check()) {
				$userid		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
				$user 		= Auth::guard(VENDOR_GUARD_WEB)->user();
				$user_type 	= VENDOR_TYPE;
			} else {
				$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
				$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
				$user_type 	= COMPANY_USER_TYPE;
			}
			$user_type 		= VENDOR_TYPE;
			$user			= Auth::guard(VENDOR_GUARD_WEB)->user();
			$po_id 			= (isset($request->id) && (!empty($request->id)) ? $request->id : 0);
			$decode_po_id 	= decode($po_id);
			$request->request->add(['po_id' => $decode_po_id,"web" => 1,'user' => $user,'is_approval' => "-1",'user_type' => $user_type, 'user_id' => $userid]);
			$poDetail		= VendorPO::getById($request,$user_type,$user->id,$decode_po_id,1);
			return view('company::po.po-view',["data" => $poDetail,"user_type"=>$user_type]);
		}
		catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
    }

    /*
	Use 	: Po Acceptance
	Date 	: 05 sep 2022
	Author 	: Arun
	*/	
	public function poAcceptance(Request $request){
		try {
			$po_id 		= (isset($request->po_id) && (!empty($request->po_id)) ? decode($request->po_id) : 0);
			$status 	= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$remark 	= (isset($request->remark) && (!empty($request->remark)) ? $request->remark : "");
			$user 				= Auth::guard(VENDOR_GUARD_WEB)->user();
			$vendor_id 			= $user->id;
			$user_type 			= VENDOR_TYPE;
			$request->merge(['user_type' => $user_type, 'vendor_id' => $vendor_id]);
			if($status != 1 && empty($remark)){
				return sendError('Please enter remark.',[]);
			} else {
				$data['id'] 		= VendorPO::poAcceptance($request,$po_id);
				$data['url']		= route('vendor.po.index');
				if ($data > 0) {
					$msg 	=  ($status == 1) ? 'Po Accepted Successfully.' : 'Po Rejected Successfully.';
					return sendResponse($data,$msg);
				} else {
					return sendResponse($data,'Record Not Found.',ERROR_STATUS);
				}
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use		: grn view list
	Date	: 18 August 2022
	Author	: Shubham
	*/
	public function GrnDatalist(Request $request)
	{
		try {
			$user_id 		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
			$user 			= Auth::guard(VENDOR_GUARD_WEB)->user();
			$user_type 		= VENDOR_TYPE;
			$request->request->add(['user' => $user]);
			$data 			= PoGrnMaster::grnList($request,$user_type,$user_id);
			if($request->ajax()){
				return  DataTables::of($data)
				->addIndexColumn('id')
				/*->addColumn('action', function ($row) {
					$po_id = (isset($row['po_id']) && (!empty($row['po_id'])) ? encode($row['po_id']) : "");
					$id = (isset($row['id']) && (!empty($row['id'])) ? encode($row['id']) : "");
					$routeVendorInvoiceDetail 	=  route('vendor.po.grn-invoice-create',['invoice_id'=>$po_id,'grn_id'=>$id]);
					if(isset($row['invoice_id']) && $row['invoice_id'] > 0){
						$btn = '';
					} else {
						$btn = '<a href="'.$routeVendorInvoiceDetail.'" title="Add Invoice" class="btn btn-icon btn-xs p-0 btn-edit btn-link"><i class="fas fa-file-invoice fa-1_3x"></i></a>';
					}
					return $btn;
					})*/
				->addColumn('status',function($row){
						if (!empty($row['status'])) {
							return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Active">A</span>';
						} else {
							return '<span class="badge badge-glow bg-danger" data-toggle="tooltip" title="Inactive">I</span>';
						}
					})
				->editColumn('po_number',function($row) {
						$po_id = (isset($row['po_id']) && (!empty($row['po_id'])) ? encode($row['po_id']) : "");
						$po_number = (isset($row['po_number']) && (!empty($row['po_number'])) ? $row['po_number'] : "");
						
					$routeVendorPODetail 	=  route('vendor.po.get-by-id',['id'=>encode($po_id)]);
					$linktext = '<a title="View PO Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.$routeVendorPODetail.'"  data-title="'.__('company::vendor_po.po_no').'# '.$po_number.'"><b class="text-sm">'.$po_number.'</b></a>';
					return $linktext;
				})->editColumn('grn_code',function($row) {
						$po_id = (isset($row['po_id']) && (!empty($row['po_id'])) ? encode($row['po_id']) : "");
						$id = (isset($row['id']) && (!empty($row['id'])) ? encode($row['id']) : "");
						$grn_code = (isset($row['grn_code']) && (!empty($row['grn_code'])) ? $row['grn_code'] : "");
					$routeVendorPODetail 	=  route('vendor.po.grn-item',['po_id'=>$po_id,'grn_id'=>$id]);
					$linktext1 = '<a title="View PO Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="viewmaterialDetails(this)" data-url="'.$routeVendorPODetail.'"  data-title="# '.$grn_code.'"><b class="text-sm">'.$grn_code.'</b></a>';
					return $linktext1;
				})
					->rawColumns(['status','po_number','grn_code','action'])
				->make(true);	
			}
			return view('vendor::po.grn-list');
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}
	/*
	Use		: grn item view
	Date	: 18 August 2022
	Author	: Shubham
	*/
	public function POgrnItemShow(Request $request,$po_id=0,$grn_id=0)
	{
		$user_id 		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
		$user 			= Auth::guard(VENDOR_GUARD_WEB)->user();
		$user_type 		= VENDOR_TYPE;
		$request->request->add(['user' => $user]);
		$po_id 			= (isset($po_id) && (!empty($po_id)) ? decode($po_id) : 0);
		$grn_id 		= (isset($grn_id) && (!empty($grn_id)) ? decode($grn_id) : 0);
		$request->merge(['po_id' => $po_id, 'grn_id' => $grn_id]);
		$data 			= PoGrnMaster::grnList($request,$user_type,$user_id);
		return view('vendor::po.material-item-view',["data" => $data]);
	}
}
