<?php

namespace Modules\Vendor\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request; 
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\PushNotification;
use Redirect;

class PushNotificationController extends Controller
{

	/*
	Use 	: Push notification list
	Date 	: 13 June 2022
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
			
			$request->request->add(['user_type' => $user_type, 'user_id' => $userid]);
			$data 		= PushNotification::notificationList($request);
			
			if (!empty($data)) {
				$msg 	=  '';
				return sendResponse($data,trans('message.RECORD_FOUND',array("name" => NOTIFICATION)),SUCCESS);
			} else {
				return sendResponse($data,trans('message.RECORD_NOT_FOUND',array("name" => NOTIFICATION)),ERROR_STATUS);
			}
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Push notification list view
	Date 	: 13 June 2022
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
		$request->request->add(['user_type' => $user_type, 'user_id' => $userid, "web" => 1]);
		
		$update 		= PushNotification::notificationUpdate($request,$userid);
		return view('vendor::notification.notification-show');
	}
	
	/*
	Use 	: All Push notification list
	Date 	: 13 June 2022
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
		$request->request->add(['user_type' => $user_type, 'user_id' => $userid]);
		$data 		= PushNotification::notificationListWeb($request,false);
		return $data;
	}
}
