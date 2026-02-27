<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\InvoicePaymentMaster;
use Yajra\DataTables\Facades\DataTables;
use Redirect;

class PaymentController extends Controller
{
	/*
	Use 	: Payment List
	Date 	: 08 Nov 2022
	Author 	: Arun
	*/
	public function index(Request $request)
	{
		//try {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;
			$data 			= InvoicePaymentMaster::paymentProcessingList($request,$user_type,$user_id);
			if($request->ajax()){
				return  DataTables::of($data)
				->addIndexColumn('id')
				->addColumn('status',function($row)  {
					$str = "";
					if (!empty($row['status']) && $row['status'] == 1) {
						$str .=  '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Done">Done</span>';
					} elseif (!empty($row['status']) && $row['status'] == 3) {
						$str .=  '<span class="badge badge-glow bg-warning" data-toggle="tooltip" title="Partial Payment">Partial Payment</span>';
					} elseif (!empty($row['status']) && $row['status'] == 2) {
						$str .=  '<span class="badge badge-glow bg-danger" data-toggle="tooltip" title="Failed">Failed</span>';
					} else {
						$str .=  '<span class="badge badge-glow bg-primary" data-toggle="tooltip" title="Pending">Pending</span>';
					}
					if ($row['errorCnt'] > 0) {
						$url = url("/")."/assets/images/danger.gif";
						$str .=  " &nbsp; <img src=".$url." style='width:25px;height:25px;'>";
					} 
					return $str;
				})->addColumn('action', function ($row){
					$action = ['row' => $row];
					return view("company::payment.action", $action)->render();
				})
				->addColumn('errorCnt',function($row){
					if ($row['errorCnt'] > 0) {
						$url = url("/")."/assets/images/danger.gif";
						return "<img src=".$url." style='width:25px;height:25px;'>";
					} 
				})
				->rawColumns(['status','generated_date','total_invoice_amt','action','errorCnt'])
				->make(true);	
			}
			return view('company::payment.index');
		/*}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}*/
	}

	public function uploadPaymentSheet(Request $request){
		try {
			$payment_id 		= (isset($request->payment_id) && (!empty($request->payment_id)) ? decode($request->payment_id) : 0);
			$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$company_id	= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
			$user_type 	= COMPANY_USER_TYPE;
			$request->merge(['user_type' => $user_type, 'user_id' => $user_id]);
			$data 		= InvoicePaymentMaster::savePaymentSheet($request,$payment_id,$company_id);
			if ($data > 0 && $data != 2) {
				$msg 	=  "Payment sheet uploaded successfully.";
				return sendResponse([],$msg,SUCCESS);
			}elseif($data == 2){
				$msg 	=  "Payable amount is not correct.";
				//return sendResponse($data,$msg,ERROR_STATUS);
				return sendError($msg,[],ERROR_STATUS);
			} else {
				$msg 	=  "Something went wrong.";
				return sendError($msg,[],ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Payment List
	Date 	: 08 Nov 2022
	Author 	: Arun
	*/
	public function ViewTrasactionList(Request $request)
	{
		
		$data 			= InvoicePaymentMaster::ViewTrasactionList($request);
		
		if($request->ajax()){
			return  DataTables::of($data)
			->addIndexColumn('id')
			->addColumn('status',function($row){
				if (!empty($row->status) && $row->status == PAYMENT_PAID) {
					return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Done">Paid</span>';
				} elseif (!empty($row->status) && $row->status == PAYMENT_PARTIAL_PAID) {
					return '<span class="badge badge-glow bg-warning" data-toggle="tooltip" title="Partial Payment">Partial Payment</span>';
				} elseif (!empty($row->status) && $row->status == PAYMENT_FAILED) {
					return '<span class="badge badge-glow bg-danger" data-toggle="tooltip" title="Failed">Failed</span>';
				} else {
					return '<span class="badge badge-glow bg-primary" data-toggle="tooltip" title="Pending">Pending</span>';
				}
			})
			
			->rawColumns(['status','generated_date','total_invoice_amt','action'])
			->make(true);	
		}
		return view('company::payment.index');
	}
}