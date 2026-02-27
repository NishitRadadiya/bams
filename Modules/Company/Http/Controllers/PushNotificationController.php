<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Entities\QuotationMaster;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\VendorMaster;
use Modules\Admin\Entities\CompanyUser;
use App\Models\PushNotification;
use Redirect;

class PushNotificationController extends Controller
{
	/*
	Use 	: Push notification list
	Date 	: 02 June 2022
	Author 	: Shubham
	*/
	public function NotificationListView(Request $request)
	{
		if (\Auth::guard(VENDOR_GUARD_WEB)->check()) {
				
			$userid		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
			$user 		= Auth::guard(VENDOR_GUARD_WEB)->user();
			$user_type 	= VENDOR_TYPE;
		} else {
			
			$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 	= COMPANY_USER_TYPE;
		}
		$request->merge(['user_type' => $user_type, 'user_id' => $userid]);
		
		$update 		= PushNotification::notificationUpdate($request,$userid);
		return view('company::notification.notification-show');
	}

	/*
	Use 	: Push notification list
	Date 	: 02 June 2022
	Author 	: Shubham
	*/
	public function PushNotificationList(Request $request){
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
			$request->merge(['user_type' => $user_type, 'user_id' => $userid]);
			// $update 		= PushNotification::notificationUpdate($request);
			$notification 	= PushNotification::notificationList($request);
			
			if(!empty($notification)) {
				foreach($notification as $key => $val){
					$notification[$key]["created_date"] = timeAgo(strtotime($val['created_at']));
					$notification_action_id = (isset($val["notification_action_id"]) && (!empty($val["notification_action_id"])) ? $val["notification_action_id"] : "");
					$notification_value 	= (isset($val["notification_action_value"]) && (!empty($val["notification_action_value"])) ? $val["notification_action_value"] : "");
					$message 				= (isset($val["message"]) && (!empty($val["message"])) ? $val["message"] : "");
					$linktext 				= $message;
					//echo 'notification_action_id = '.$notification_action_id.'<br>';
					if(!empty($notification_action_id) && (in_array($notification_action_id,REQUISITION_REDIRECT_NOTIFICATION))) {
						$routeRequisitionDetail = (($user_type == COMPANY_USER_TYPE) ? route('company.users.requsition.list',['notification'=>encode($notification_value)]) : route('vendor.requisition',['notification'=>encode($notification_value)]));
						$requisition_no 		= RequisitionMaster::getRequisitionNumber($notification_value);
						$linktext 				= '<a href="'.$routeRequisitionDetail.'" class="text-primary view-details text-sm" data-toggle="tooltip" data-title="'.__('company::requisition.requisition_num_title').'# '.$requisition_no.'"><b class="text-sm">'.$message.'</b></a>';
					} else if(!empty($notification_action_id) && (in_array($notification_action_id,QUOTATION_REDIRECT_NOTIFICATION))) {
						$routeQuotationDetail 	= (($user_type == COMPANY_USER_TYPE) ? route('company.users.quotation.view-quotation',['id'=>encode($notification_value)]) : route('vendor.quotation.view-quotation',['id'=>encode($notification_value)]));
						$quotation_no 			= QuotationMaster::getQuotationNumber($notification_value);
						$linktext 				= '<a class="text-primary view-details text-sm" data-toggle="tooltip" onclick="javascript:return viewDetails(this);" data-url="'.$routeQuotationDetail.'" data-service-type="W" data-title="'.__('company::quotation.quotation_no').'# '.$quotation_no.'"><b class="text-sm">'.$message.'</b></a>';
					} else if(!empty($notification_action_id) && (in_array($notification_action_id,PO_REDIRECT_NOTIFICATION))) {
						$linktext 				= $notification_action_id;
						$routePODetail 			= ($user_type == COMPANY_USER_TYPE) ? route('company.po.index',['notification'=>encode($notification_value)]) : route('vendor.po.index',['notification'=>encode($notification_value)]);
						$po_number 				= VendorPO::getPONumber($notification_value);
						//$linktext 				= '<a data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.$routePODetail.'"  data-title="'.__('company::vendor_po.po_no').'# '.$po_number.'"><b class="text-sm">'.$message.'</b></a>';
						$linktext 				= '<a href="'.$routePODetail.'" class="text-primary view-details text-sm" data-toggle="tooltip" data-title="'.__('company::requisition.requisition_num_title').'# '.$po_number.'"><b class="text-sm">'.$message.'</b></a>';
					} else if (!empty($notification_action_id) && (in_array($notification_action_id,INVOICE_REDIRECT_NOTIFICATION))) {
						$routeInvDetail			= ($user_type == COMPANY_USER_TYPE) ? route("company.po.invoice.detail",["id"=>encode($notification_value)]) : route("vendor.po.invoice.detail",["id"=>encode($notification_value)]);
						$inv_number 			= VendorPOInvoiceMaster::getInvoiceNumber($notification_value);
						$linktext 				= '<a data-toggle="tooltip" class="text-primary view-details text-sm"  href="'.$routeInvDetail.'" target="_blank" ><b class="text-sm">'.$message.'</b></a>';
					} else if (!empty($notification_action_id) && (in_array($notification_action_id,array(22,23,24,25,27,28)))) {
						$routePettycashDetail 	= route('company.user.pettycash.detail',["id"=>encode($notification_value)]);
						$linktext 				= '<a href="'.$routePettycashDetail.'" class="text-primary view-details text-sm" data-toggle="tooltip" data-service-type="W"><b class="text-sm">'.$message.'</b></a>';
					} else if (!empty($notification_action_id) && (in_array($notification_action_id,array(26)))) {
						$route 					= route('company.pettycashuser');
						$linktext 				= '<a href="'.$route.'" class="text-primary view-details text-sm" data-toggle="tooltip" data-service-type="W"><b class="text-sm">'.$message.'</b></a>';
					} else if (!empty($notification_action_id) && (in_array($notification_action_id,array(29,30)))) {
						$route 					= route('company.vendor.branch.index');
						$linktext 				= '<a href="'.$route.'" class="text-primary view-details text-sm" data-toggle="tooltip" data-service-type="W"><b class="text-sm">'.$message.'</b></a>';
					} else if (!empty($notification_action_id)) {
						$routeVendorDetail			= ($user_type == COMPANY_USER_TYPE) ? route("company.vendor",["notification"=>encode($notification_value)]) : "";
						$vendor_number 				= VendorMaster::getVendorName($notification_value);
						
						//$linktext 					= '<a class="text-primary view-details text-sm" data-toggle="tooltip" onclick="javascript:return viewDetails(this);" data-url="'.$routeVendorDetail.'" data-service-type="W" ><b class="text-sm">'.$message.'</b></a>';
						$linktext 				= '<a href="'.$routeVendorDetail.'" class="text-primary view-details text-sm" data-toggle="tooltip"><b class="text-sm">'.$message.'</b></a>';
						
					}
					$notification[$key]["created_date"] = timeAgo(strtotime($val['created_at']));
					$notification[$key]["redirect_link"]= $linktext;
				}
			}
			
			if (!empty($notification)) {
				$msg 	=  '';
				return sendResponse($notification,trans('message.RECORD_FOUND',array("name" => NOTIFICATION)),SUCCESS);
			} else {
				return sendResponse($notification,trans('message.RECORD_NOT_FOUND',array("name" => NOTIFICATION)),ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Push notification list
	Date 	: 02 June 2022
	Author 	: Shubham
	*/
	public function AllNotification(Request $request){
		if (\Auth::guard(VENDOR_GUARD_WEB)->check()) {
				
			$userid		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
			$user 		= Auth::guard(VENDOR_GUARD_WEB)->user();
			$user_type 	= VENDOR_TYPE;
		} else {
			
			$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 		= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 	= COMPANY_USER_TYPE;
		}
		$request->merge(['user_type' => $user_type, 'user_id' => $userid]);
		$data 		= PushNotification::notificationListWeb($request,false);
		// dd($data);
		return $data;
		// return view('company::notification.notification-show',["data" => $data]);
		
	}
}
