<?php

namespace App\Models;
use Exception;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Services\getOAuthAccessToken;
use App\Models\PushNotificationLog;
use Modules\Company\Entities\BamsLoginDetails;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Entities\QuotationMaster;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\VendorMaster;
use Modules\Admin\Entities\CompanyUser;
use App\Facades\LiveServices;
use DataTables;
use Request;

class PushNotification extends Model {

	protected $table    		= "push_notification";
	protected $primaryKey 		= 'id';
	private static $getOAuthAccessToken;

    public static function setGetOAuthAccessToken(getOAuthAccessToken $getOAuthAccessToken)
    {
        self::$getOAuthAccessToken = $getOAuthAccessToken;
    }
	/*
	Use 	: send push notification
	Date 	: 07 April 2022
	Author 	: Hasmukhi
	*/
	public static function sendPushNotification($type,$deviceToken,$title="",$message="",$userId=0,$userType=COMPANY_USER_TYPE,$customData=[],$image="",$notificationType="",$project_type=BAMS_PROJECT_TYPE,$accessToken="")
	{
		$title      = (!empty($title)) ? $title : config('app.name');
		$message    = (!empty($message)) ? $message : "";
		//$type 		= ($type == "ANDROID") ? $type = "ANDROID" : $type="IOS";
		$customData = (!empty($customData)) ? $customData : "";
		$custom_id		= (!empty($customData["id"]))				? $customData["id"]		: "";
		$custom_status	= (!empty($customData["status"]))	? $customData["status"]  : "";
		$FCM_KEY 	= '';
		// prd($deviceToken);
		if($type == "ANDROID"){
			$accessToken	=	self::setGetOAuthAccessToken(new getOAuthAccessToken());
			$accessToken	=	self::$getOAuthAccessToken->getAccessToken();
			$FCM_KEY       	= 	config('app.FCM_PUSH_KEY');
			/**Changed By Jaimin @since 07-11-2024*/
			$url           = "https://fcm.googleapis.com/v1/projects/bams-nepra/messages:send"; 
					
			$notification   = array(
			    'image' => $image,
			    'title' => $title,
			    'msg' => $message,
			    'custom_id' =>(string) $custom_id,
			    'custom_status' => (string)$custom_status,
			);
			$arrayToSend    = array(
			    'message' => array(
			        'token' => $deviceToken,
			        'data' => $notification
			    )
			);
			$json           = json_encode($arrayToSend);//payload
			$headers        = array();
			$headers[]      = 'Content-Type: application/json';
			//authentication token
			$headers[] 		= "Authorization: Bearer $accessToken";
			/**Changes Ends Here*/
			$timeout 		= 120;
			$ch 			= curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
			/*curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);*/
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
			curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
			curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
			//Send the request
			$result 	= curl_exec($ch);
			
			$response 	= json_decode($result);
			//Close request
			if ($result === FALSE) {
				die('FCM Send Error: ' . curl_error($ch));
			}
			curl_close($ch);

			$PushNotificationLog 						= new PushNotificationLog;
			$PushNotificationLog->user_id 				= $userId;
			$PushNotificationLog->user_type 			= $userType;
			$PushNotificationLog->device_type 			= 1;
			$PushNotificationLog->device_token 			= $deviceToken;
			$PushNotificationLog->notification_type 	= $userType;
			$PushNotificationLog->fcm_key 				= $FCM_KEY;
			$PushNotificationLog->certificate_path 		= "";
			$PushNotificationLog->payload 				= $json;
			$PushNotificationLog->project_type 			= $project_type;
			$PushNotificationLog->response 				= json_encode($response);
			$PushNotificationLog->save();
			return $result;
		}elseif($type == "IOS") {
			// $url 				= "https://api.development.push.apple.com/3/device/$deviceToken";
			$url 				= "https://api.push.apple.com/3/device/$deviceToken"; 
			$tCert				= storage_path().'/Certificates/AuthKey_7HUGLF3754.p8';
			$authKeyId 			= IOS_NOTIFICATION_AUTH_KEY_ID;
			$teamId 			= IOS_NOTIFICATION_TEAM_ID;
			// Provide the Certificate and Key Data.
			$apns_bundle		= IOS_NOTIFICATION_BAMS_BUNDLE_ID;
			
			$token_key 	= file_get_contents($tCert);
			$jwt_header = ['alg' => 'ES256', 'kid' => $authKeyId];
			$jwt_payload= ['iss' => $teamId, 'iat' => time()];
			$raw_token_data = b64($jwt_header, true).".".b64($jwt_payload, true);

			$signature 	= '';
			openssl_sign($raw_token_data, $signature, $token_key, 'SHA256');
			$jwt_auth	= $raw_token_data.".".b64($signature);

			$tAlert 			= ['title' => $title,'body' => $message];
			$tPayload 			= $message;
			$tBody['aps'] 		= ['alert'=>$tAlert,'badge'=>1,'sound'=>'default','customData'=>$customData,"mutable-content"=> 1];
			$tBody['payload'] 	= $tPayload;
			$tBody['mediaUrl'] 	= $image;
			// Encode the body to JSON.
			$tBody 				= json_encode ($tBody);

			$headers 			= ["Content-Type: application/json","authorization: bearer $jwt_auth","apns-topic: $apns_bundle"];
			$ch 				= curl_init();
			//curl_setopt($ch, CURLOPT_SSLVERSION, 6);
			curl_setopt($ch, CURLOPT_URL, "{$url}");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $tBody);
			curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_2_0);
			curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
			
			$result 	= curl_exec($ch);
			$result 	= ($result)?"1":"0";
			$response 	= json_decode($result);
			$httpcode	= curl_getinfo($ch, CURLINFO_HTTP_CODE);
			/*if ($result == "0") {
				die('APNS Send Error: ' . curl_error($ch));
			}*/
			
			curl_close($ch);

			$PushNotificationLog 						= new PushNotificationLog;
			$PushNotificationLog->device_type 			= 0;
			$PushNotificationLog->user_id 				= $userId;
			$PushNotificationLog->user_type 			= $userType;
			$PushNotificationLog->device_token 			= $deviceToken;
			$PushNotificationLog->notification_type 	= $notificationType;
			$PushNotificationLog->fcm_key 				= "";
			$PushNotificationLog->certificate_path 		= basename($tCert);
			$PushNotificationLog->payload 				= $tBody;			
			$PushNotificationLog->project_type 			= $project_type;
			$PushNotificationLog->response 				= json_encode($response);
			$PushNotificationLog->save();

			return json_encode(["success"=>$result]);
		} else {
			
		}
	}

	/*
	Use 	: save push notification
	Date 	: 07 April 2022
	Author 	: Hasmukhi
	*/
	public static function saveNotification($data)
	{
		$status 							= (isset($data['status']) && !empty($data['status']) ? $data['status'] : 0);
		$notification_by					= (isset($data['notification_by']) && !empty($data['notification_by']) ? $data['notification_by'] : 0);
		$notification_to					= (isset($data['notification_to']) && !empty($data['notification_to']) ? $data['notification_to'] : 0);
		$notification_by_type				= (isset($data['notification_by_type']) && !empty($data['notification_by_type']) ? $data['notification_by_type'] : 0);
		$notification_to_type				= (isset($data['notification_to_type']) && !empty($data['notification_to_type']) ? $data['notification_to_type'] : 0);
		$notification_action_value 			= (isset($data['notification_action_value']) && !empty($data['notification_action_value']) ? $data['notification_action_value'] : 0);
		$notification_action_id 			= (isset($data['notification_action_id']) && !empty($data['notification_action_id']) ? $data['notification_action_id'] : 0);
		$notification_action_value_table 	= (isset($data['notification_action_value_table']) && !empty($data['notification_action_value_table']) ? $data['notification_action_value_table'] : 0);
		$api_status 						= (isset($data['api_status']) && !empty($data['api_status']) ? $data['api_status'] : 0);
		$title 								= (isset($data['title']) && !empty($data['title']) ? $data['title'] : NULL);
		$message 							= (isset($data['message']) && !empty($data['message']) ? $data['message'] : NULL);
		$project_type 						= (isset($data['project_type']) && !empty($data['project_type']) ? $data['project_type'] : 0);
		$is_display							= 0;

		$NotificationData 									= new self;
		$NotificationData->notification_by 					= $notification_by;
		$NotificationData->notification_to 					= $notification_to;
		$NotificationData->notification_by_type				= $notification_by_type;
		$NotificationData->notification_to_type				= $notification_to_type;
		$NotificationData->notification_action_value 		= $notification_action_value;
		$NotificationData->notification_action_id 			= $notification_action_id;
		$NotificationData->notification_action_value_table 	= $notification_action_value_table;
		$NotificationData->api_status 						= $api_status;
		$NotificationData->title 							= $title;
		$NotificationData->message 							= $message;
		$NotificationData->project_type 					= $project_type;
		$NotificationData->is_display 						= $is_display;
		$NotificationData->created_by 						= $notification_by;
		$NotificationData->updated_by 						= $notification_by;
		if($NotificationData->save()) {
			return true;
		}
		return false;
	}

	/*
	Use 	: save push notification
	Date 	: 07 April 2022
	Author 	: Hasmukhi
	*/
	public static function sendPushNotificationToUser($notification_by=0,$notification_to=0,$notification_by_type=0,$notification_to_type=0,$notification_action_value=0,$notification_action_id=0,$notification_action_value_table="",$title="",$message="",$customData=[],$image="",$api_status=0,$single=0){
		if(empty($single)) {
			$result = CompanyUser::where("companyuserid",$notification_to)->first(['assign_to']);

			$notification_to_Array = array($notification_to);

			if(!empty($result->assign_to)){
				array_push($notification_to_Array,$result->assign_to);
			}
		} else {
			$notification_to_Array = array($notification_to);
		}
		if(!empty($notification_to_Array)) {
			foreach ($notification_to_Array as $notification_to) {
				// $notification_to = 23;
				$UserDetails 		= BamsLoginDetails::where('login_user_type',$notification_to_type)->where('login_user_id',$notification_to)->orderBy('id','desc')->first();
				$deviceType 		= (isset($UserDetails->device_type) && (!empty($UserDetails->device_type)) ? $UserDetails->device_type : "");
				$deviceToken 		= (isset($UserDetails->device_token) && (!empty($UserDetails->device_token)) ? $UserDetails->device_token : "");
				$project_app_type	= Request::header('x-app-type');
				$project_type 		= ($project_app_type == NCA_PROJECT_TYPE) ? NCA_PROJECT_TYPE : BAMS_PROJECT_TYPE;
				
				$data = self::sendPushNotification($deviceType,$deviceToken,$title,$message,$notification_to,$notification_to_type,$customData,$image,$project_type);
				self::saveNotification(array(	"notification_by" 				=> $notification_by,
												"notification_to" 				=> $notification_to,
												"notification_by_type" 			=> $notification_by_type,
												"notification_to_type" 			=> $notification_to_type,
												"notification_action_value" 	=> $notification_action_value,
												"notification_action_id" 		=> $notification_action_id,
												"notification_action_value_table"=> $notification_action_value_table,
												"api_status" 					=> $api_status,
												"title" 						=> $title,
												"message" 						=> $message,
												"project_type" 					=> $project_type,
									));
			}
		}
	}

	/*
	Use 	: Push notification List
	Date 	: 02 June 2022
	Author 	: Hasmukhi
	*/
	public static function notificationList($request,$paginate = true) {
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$user_id 		= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$start_date 	= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)): "";
		$end_date 		= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$keyword 		= (isset($request->keyword) && (!empty($request->keyword)) ? $request->keyword : "");
		$notification 	= self::select('push_notification.id',
										'push_notification.notification_by',
										'push_notification.notification_to',
										'push_notification.title',
										'push_notification.message',
										'push_notification.is_read',
										'push_notification.notification_action_id',
										'push_notification.created_at',
										'push_notification.notification_action_value',
										'push_notification.project_type',
										\DB::raw("(CASE
												WHEN push_notification.notification_by_type = 1 THEN
													(SELECT CONCAT(firstname,' ',lastname) FROM company_user where companyuserid = notification_by)
												WHEN push_notification.notification_by_type = 2 THEN
													(SELECT name FROM vendor_master where id = notification_by)
												ELSE ''
											END
										) AS notification_sender_name"),
										\DB::raw("(SELECT count(is_read) FROM push_notification where notification_to = $user_id AND is_read = 0) AS count"),
										\DB::raw("(CASE
												WHEN push_notification.notification_to_type = 1 THEN
													(SELECT CONCAT(firstname,' ',lastname) FROM company_user where companyuserid = notification_to)
												WHEN push_notification.notification_to_type = 2 THEN
													(SELECT name FROM vendor_master where id = notification_by)
												ELSE ''
											END
										) AS notification_receiver_name"),
										'push_notification.created_at as created_date',
									)
								->leftjoin("push_notification_action as PNA", "PNA.notification_action_id", "=", "push_notification.notification_action_value")
								->where('push_notification.notification_to_type',$user_type)
								->where('push_notification.notification_to',$user_id)
								->orderBy("push_notification.id","DESC");
		if (!empty($keyword)) {
			$notification->where(function($query) use ($keyword) {
				$query->where(DB::raw("push_notification.title"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("push_notification.message"),"like","%".trim($keyword)."%");
			});
		}
		if (!empty($start_date) && !empty($end_date)) {
			$notification->whereBetween('push_notification.created_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
		} elseif (!empty($start_date)) {
			$notification->where('push_notification.created_at', ">=", $start_date." 00:00:00")
				->where("push_notification.created_at", "<=", $start_date." 23:59:59");
		} elseif (!empty($end_date)) {
			$notification->where('push_notification.created_at', ">=", $end_date." 00:00:00")
					->where("push_notification.created_at", "<=", $end_date." 23:59:59");
		}
		if($paginate){
			$notification =	$notification->orderBy('created_at','desc')->paginate($limit);
		} else {
			return $notification;
			$notification =	$notification->orderBy('created_at','desc')->get();
		}
		
		return $notification;
	}

	/*
	Use 	: Push notification List for web
	Date 	: 02 June 2022
	Author 	: shubham
	*/
	public static function notificationListWeb($request,$paginate = true) {
		$user_type 	= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$notification 		= self::notificationList($request,false);
		$notification  		= $notification->orderBy('created_at','desc')->get();

		return DataTables::of($notification)
			->addIndexColumn()
			->editColumn('created_at',function($row) {
				$created_date 		= "-";
				if($row['created_at'] != "0000-00-00 00:00:00" && !empty($row['created_at'])){
					$created_date 	= date(LIST_DATE_FORMAT,strtotime($row['created_at']));
				} 
				return $created_date;
			})
			
			->addColumn('message',function ($row) use ($user_type) {
				$notification_action_id = (isset($row->notification_action_id) && (!empty($row->notification_action_id)) ? $row->notification_action_id : "");
				$notification_value 	= (isset($row->notification_action_value) && (!empty($row->notification_action_value)) ? $row->notification_action_value : "");
				$message 	 			= (isset($row->message) && (!empty($row->message)) ? $row->message : "");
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
					$linktext 				= '<a href="'.$routeVendorDetail.'" class="text-primary view-details text-sm" data-toggle="tooltip"><b class="text-sm">'.$message.'</b></a>';
				}
				return $linktext;
			})
			->rawColumns(['created_at','message'])
			->make(true);
	}

	/*
	Use 	: Push notification update
	Date 	: 02 June 2022
	Author 	: shubham
	*/
	public static function notificationUpdate($request, $user_id = 0)
	{
		$is_read = '1';
		self::where('notification_to', $user_id)->update(['is_read' =>  $is_read]);
	}

	/*
	Use 	: Pushnotification count
	Date 	: 29 June 2022
	Author 	: Hasmukhi
	*/
	public static function notificationReadUnreadCount($request) {
		$user_type 			= (isset($request->user_type) && ($request->user_type) ? $request->user_type : 0);
		$user_id 			= (isset($request->user_id) && ($request->user_id) ? $request->user_id : 0);
		$countNotification 	= self::where('is_read',0)->where('notification_to_type',$user_type)->where('notification_to',$user_id)->count();
		return $countNotification;
	}
}