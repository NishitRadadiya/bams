<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Facades\LiveServices;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\CompanyLog;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use Mail;

class InvoiceQueryGenerateMaster extends Model
{
	protected $table 	= "invoice_query_generate_master";
	protected $guarded 	= ['id'];

	/*
	Use 	: Generate Query PO
	Date 	: 03 June 2022
	Author 	: Hasmukhi
	*/
	public static function generateQuery($request) {
		$invoice_id 			= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? $request->invoice_id : 0);
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$to_user_type 	= (isset($request->to_user_type) && (!empty($request->to_user_type)) ? $request->to_user_type : 0);
		$user_id 		= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
		$remark 		= (isset($request->remark) && (!empty($request->remark)) ? $request->remark : "");
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : "");
		$is_resolved_remark = (isset($request->is_resolved_remark) && (!empty($request->is_resolved_remark)) ? $request->is_resolved_remark : 0);
		$user_id_data 	= UserIdByUserType($user_type);
		$user_name_data	= UserNameByUserType($user_type);
		$invoice_number 		= VendorPOInvoiceMaster::where('id',$invoice_id)->value('invoice_reference_no');
		$InvoiceQueryGenerate 					= new self;
		$InvoiceQueryGenerate->invoice_id 			= $invoice_id;
		$InvoiceQueryGenerate->remark 			= $remark;
		$InvoiceQueryGenerate->created_by_type	= $user_type;
		$InvoiceQueryGenerate->updated_by_type	= $user_type;
		if($user_type == VENDOR_TYPE) {
			$InvoiceQueryGenerate->from_user 	= $vendor_id;
			$InvoiceQueryGenerate->from_user_type= $user_type;
			$InvoiceQueryGenerate->to_user 		= $user_id;
			$InvoiceQueryGenerate->to_user_type	= $to_user_type;
			$InvoiceQueryGenerate->created_by	= $vendor_id;
			$InvoiceQueryGenerate->updated_by	= $vendor_id;
		} else {
			$InvoiceQueryGenerate->from_user 	= $user_id;
			$InvoiceQueryGenerate->from_user_type= $user_type;
			$InvoiceQueryGenerate->to_user 		= $vendor_id;
			$InvoiceQueryGenerate->to_user_type	= $to_user_type;
			$InvoiceQueryGenerate->is_resolved_remark = $is_resolved_remark;
			$InvoiceQueryGenerate->created_by	= $user_id;
			$InvoiceQueryGenerate->updated_by	= $user_id;
		}
		if($InvoiceQueryGenerate->save()) {
			$query_generate_id 				= $InvoiceQueryGenerate->id;
			if($user_type == VENDOR_TYPE) {
				$notification_action_id 	= (new PushNotificationAction)->actionInvoiceQueryGenerate;
				if(!empty($vendor_id)){
					$title 			= trans('message.INVOICE_QUERY_GENERATE_TITLE_VENDOR',["NO" => $invoice_number]);
					$message 		= trans('message.INVOICE_QUERY_GENERATE_MESSAGE_VENDOR',["NO" => $invoice_number]);
					$customeData 			= array("id" => $invoice_id,"status"=>$notification_action_id);
					PushNotification::sendPushNotificationToUser($vendor_id,$user_id,VENDOR_TYPE,COMPANY_USER_TYPE,$invoice_id,$notification_action_id,"invoice_query_generate_master",$title,$message,$customeData);
				}
			} else {
				if(!empty($is_resolved_remark) && $is_resolved_remark == 1){
					$title 			= trans('message.INVOICE_QUERY_RESOLVED_TITLE_VENDOR',["NO" => $invoice_number]);
					$message 		= trans('message.INVOICE_QUERY_RESOLVED_MESSAGE_VENDOR',["NO" => $invoice_number]);
				} else {
					$title 			= trans('message.INVOICE_QUERY_GENERATE_TITLE_USER',["NO" => $invoice_number]);
					$message 		= trans('message.INVOICE_QUERY_GENERATE_MESSAGE_USER',["NO" => $invoice_number]);
				}
				$notification_action_id 	= (new PushNotificationAction)->actionInvoiceQueryGenerate;
				if(!empty($vendor_id)) {
					$customeData 			= array("id" => $invoice_id,"status"=>$notification_action_id);
					PushNotification::sendPushNotificationToUser($user_id,$vendor_id,COMPANY_USER_TYPE,VENDOR_TYPE,$invoice_id,$notification_action_id,"invoice_query_generate_master",$title,$message,$customeData);
				}
			}
			SaveCompanyActionLog((new CompanyLog)->actionInvoiceQueryGenerate,$query_generate_id,"Invoice query generated","invoice_query_generate_master",$user_id_data,$user_name_data);

			
		}
		return $InvoiceQueryGenerate->id;
	}

	/*
	Use 	: Generate Query List
	Date 	: 03 June 2022
	Author 	: Hasmukhi
	*/
	public static function generateQueryList($request) {
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$user_id 		= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
		$invoice_id 			= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? $request->invoice_id : 0);
		$head_user 		= '';
	
		$sendergenerateQueryList = 	self::select('invoice_query_generate_master.id',
				'invoice_query_generate_master.invoice_id',
				'invoice_query_generate_master.is_resolved',
				'invoice_query_generate_master.is_resolved_remark',
				'VPI.invoice_reference_no as invoice_number',
				'VPI.created_by as invoice_created_by',
				'VPI.vendor_id as invoice_vendor_id',
				'VPI.is_approve as invoice_is_approve',
				'VPI.cost_type as invoice_cost_type',
				'invoice_query_generate_master.from_user',
				'invoice_query_generate_master.to_user',
				'invoice_query_generate_master.remark',
				'invoice_query_generate_master.created_at',
				\DB::raw("(CASE
						WHEN invoice_query_generate_master.from_user_type = 1 THEN
							(SELECT CONCAT(firstname,' ',lastname) FROM company_user where companyuserid = from_user)
						WHEN invoice_query_generate_master.from_user_type = 2 THEN
							(SELECT name FROM vendor_master where id = from_user)
						ELSE ''
					END
				) AS sender_name"),
				\DB::raw("(CASE
						WHEN invoice_query_generate_master.to_user_type = 1 THEN
							(SELECT CONCAT(firstname,' ',lastname) FROM company_user where companyuserid = to_user)
						WHEN invoice_query_generate_master.to_user_type = 2 THEN
							(SELECT name FROM vendor_master where id = to_user)
						ELSE ''
					END
				) AS receiver_name"),
			)
		->leftjoin('vendor_po_invoice_master as VPI','VPI.id','invoice_query_generate_master.invoice_id')
		->leftjoin('company_user as CREATER','CREATER.companyuserid','VPI.created_by')
		->where('invoice_query_generate_master.invoice_id',$invoice_id);
		if($user_type == COMPANY_USER_TYPE) {
			$sendergenerateQueryList->where(function($query) use ($user_type,$user_id,$head_user) {
				$query->where('invoice_query_generate_master.from_user_type',$user_type);
				$query->Orwhere('invoice_query_generate_master.from_user',$user_id);
			});

		} else {
			$sendergenerateQueryList->where(function($query) use ($user_type,$user_id) {
				$query->where('invoice_query_generate_master.from_user_type',$user_type);
				$query->Orwhere('invoice_query_generate_master.from_user',$user_id);
			});
		}
		$sendergenerateQueryList->orderBy('invoice_query_generate_master.created_at','asc');
		$receivergenerateQueryList 	= DB::table("invoice_query_generate_master");
		$receivergenerateQueryList->select('invoice_query_generate_master.id',
										'invoice_query_generate_master.invoice_id',
										'invoice_query_generate_master.is_resolved',
										'invoice_query_generate_master.is_resolved_remark',
										'VPI.invoice_reference_no as invoice_number',
										'VPI.created_by as invoice_created_by',
										'VPI.vendor_id as invoice_vendor_id',
										'VPI.is_approve as invoice_is_approve',
										'VPI.cost_type as invoice_cost_type',
										'invoice_query_generate_master.from_user',
										'invoice_query_generate_master.to_user',
										'invoice_query_generate_master.remark',
										'invoice_query_generate_master.created_at',
										\DB::raw("(CASE
												WHEN invoice_query_generate_master.from_user_type = 1 THEN
													(SELECT CONCAT(firstname,' ',lastname) FROM company_user where companyuserid = from_user)
												WHEN invoice_query_generate_master.from_user_type = 2 THEN
													(SELECT name FROM vendor_master where id = from_user)
												ELSE ''
											END
										) AS sender_name"),
										\DB::raw("(CASE
												WHEN invoice_query_generate_master.to_user_type = 1 THEN
													(SELECT CONCAT(firstname,' ',lastname) FROM company_user where companyuserid = to_user)
												WHEN invoice_query_generate_master.to_user_type = 2 THEN
													(SELECT name FROM vendor_master where id = to_user)
												ELSE ''
											END
										) AS receiver_name"),
									)
								->leftjoin('vendor_po_invoice_master as VPI','VPI.id','invoice_query_generate_master.invoice_id')
								->leftjoin('company_user as CREATER','CREATER.companyuserid','VPI.created_by')
								
				
								->where('invoice_query_generate_master.invoice_id',$invoice_id);
		if($user_type == COMPANY_USER_TYPE) {
			$receivergenerateQueryList->where(function($query) use ($user_type,$user_id,$head_user) {
				$query->where('invoice_query_generate_master.to_user_type',$user_type);
				$query->Orwhere('invoice_query_generate_master.to_user',$user_id);
				
			});

		} else {
			$receivergenerateQueryList->where(function($query) use ($user_type,$user_id) {
				$query->where('invoice_query_generate_master.to_user_type',$user_type);
				$query->Orwhere('invoice_query_generate_master.to_user',$user_id);
			});
		}
		$receivergenerateQueryList->orderBy('invoice_query_generate_master.created_at','asc');
		$generateQueryList 			= $sendergenerateQueryList->unionall($receivergenerateQueryList)->orderBy('created_at','asc')->get();
		$is_query_generate  		= 0;
		$po_created_by 				= 0;
		$po_data					= (!empty($invoice_id)) ? VendorPO::where('id',$invoice_id)->first() : "";
		$invoice_number					= (isset($po_data->invoice_number) && !empty($po_data->invoice_number)) ? $po_data->invoice_number : "";;
		$po_created_by				= (isset($po_data->created_by) && !empty($po_data->created_by)) ? $po_data->created_by : 0;
		$po_is_approve				= (isset($po_data->is_approve) && !empty($po_data->is_approve)) ? $po_data->is_approve : 0;
		$po_cost_Type				= (isset($po_data->cost_type) && !empty($po_data->cost_type)) ? $po_data->cost_type : 0;
		$po_is_capex_approve  		= (isset($po_data->is_capex_approve) && !empty($po_data->is_capex_approve)) ? $po_data->is_capex_approve : 0;
		$data 						= [];
		$po_vendor_id 				= (isset($po_data->vendor_id) && !empty($po_data->vendor_id)) ? $po_data->vendor_id : 0;
		$resolveFalse 				= false;
		if(!empty($generateQueryList)) {
			foreach($generateQueryList as $key=>$value) {
				$from_user 					= (isset($value->from_user) && (!empty($value->from_user)) ? $value->from_user : 0);
				$created_at 				= (isset($value->created_at) && (!empty($value->created_at)) ? $value->created_at : 0);
				$po_created_by 				= (isset($value->po_created_by) && (!empty($value->po_created_by)) ? $value->po_created_by : 0);
				$po_vendor_id 				= (isset($value->po_vendor_id) && (!empty($value->po_vendor_id)) ? $value->po_vendor_id : 0);
				$is_query_generate 			= (isset($value->is_query_generate) && (!empty($value->is_query_generate)) ? $value->is_query_generate : 0);
				$invoice_number					= (isset($value->invoice_number) && (!empty($value->invoice_number)) ? $value->invoice_number : "");
				$po_is_approve				= (isset($value->po_is_approve) && (!empty($value->po_is_approve)) ? $value->po_is_approve : 0);
				$po_cost_type				= (isset($value->po_cost_type) && (!empty($value->po_cost_type)) ? $value->po_cost_type : 0);
				$po_is_capex_approve		= (isset($value->po_is_capex_approve) && (!empty($value->po_is_capex_approve)) ? $value->po_is_capex_approve : 0);
				$resolved_count				= self::where('invoice_id',$invoice_id)->where('is_resolved',0)->count();

				$generateQueryList[$key]->receiver_name 	= ($value->receiver_name == NULL) ? $generateQueryList[$key]->receiver_name :  '';

				$generateQueryList[$key]->is_sender			= ($from_user == $user_id) ? true : false;
				$generateQueryList[$key]->generate_date 	= date(LIST_DATE_FORMAT,strtotime($created_at));				
			}
			
			/*$is_any_query_flag  					= ($po_created_by == $user_id && ($po_is_approve == 1) && ($po_is_close != 1) ) ? true : false;
			$data['is_any_query_flag']  			= ($po_created_by == $user_id && ($po_is_approve == 1) && ($po_is_close != 1) ) ? true : false;
			$data['resolved_flag'] 	   				= (($po_is_approve == 1) && ($is_query_generate == 2) && ($po_created_by == $user_id) && ($resolved_count > 0) ) ? true : false;
			$data['view_query_flag_vendor'] 		= true;*/
			if($po_cost_Type == CAPEX_PARAMETER) {
				$data['resolved_flag'] 	   			= (($po_is_capex_approve == 1) && ($is_query_generate == 2) && ($po_created_by == $user_id) && ($resolved_count > 0) ) ? true : false;
				$data['view_query_flag_vendor'] 	= true;
			}
			$data['invoice_number']						= $invoice_number;
			$data['result'] 						= $generateQueryList;
		}
		return $data;
	}
}