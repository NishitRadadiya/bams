<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Facades\LiveServices;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\CompanyLog;
use Modules\Admin\Entities\CompanyUser;

class VendorPOQueryGenerateMaster extends Model
{
	protected $table 	= "vendor_po_query_generate_master";
	protected $guarded 	= ['id'];

	/*
	Use 	: Generate Query PO
	Date 	: 03 June 2022
	Author 	: Hasmukhi
	*/
	public static function generateQuery($request) {
		$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$to_user_type 	= (isset($request->to_user_type) && (!empty($request->to_user_type)) ? $request->to_user_type : 0);
		$user_id 		= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
		$remark 		= (isset($request->remark) && (!empty($request->remark)) ? $request->remark : "");
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : "");
		$is_resolved_remark = (isset($request->is_resolved_remark) && (!empty($request->is_resolved_remark)) ? $request->is_resolved_remark : 0);
		$user_id_data 	= UserIdByUserType($user_type);
		$user_name_data	= UserNameByUserType($user_type);
		$po_number 		= VendorPO::where('id',$po_id)->value('po_number');
		$POQueryGenerate 					= new self;
		$POQueryGenerate->po_id 			= $po_id;
		$POQueryGenerate->remark 			= $remark;
		$POQueryGenerate->created_by_type	= $user_type;
		$POQueryGenerate->updated_by_type	= $user_type;
		if($user_type == VENDOR_TYPE) {
			$POQueryGenerate->from_user 	= $vendor_id;
			$POQueryGenerate->from_user_type= $user_type;
			$POQueryGenerate->to_user 		= $user_id;
			$POQueryGenerate->to_user_type	= $to_user_type;
			$POQueryGenerate->created_by	= $vendor_id;
			$POQueryGenerate->updated_by	= $vendor_id;
		} else {
			$POQueryGenerate->from_user 	= $user_id;
			$POQueryGenerate->from_user_type= $user_type;
			$POQueryGenerate->to_user 		= $vendor_id;
			$POQueryGenerate->to_user_type	= $to_user_type;
			$POQueryGenerate->is_resolved_remark = $is_resolved_remark;
			$POQueryGenerate->created_by	= $user_id;
			$POQueryGenerate->updated_by	= $user_id;
		}
		if($POQueryGenerate->save()) {
			$query_generate_id 				= $POQueryGenerate->id;
			VendorPO::where('id',$po_id)->update([	'is_query_generate' => 2,
													'query_generate_at'	=> CURRENTDATETIME()
												]);
			if($user_type == VENDOR_TYPE) {
				$notification_action_id 	= (new PushNotificationAction)->actionPOQueryGenerate;
				if(!empty($vendor_id)){
					$title 			= trans('message.QUERY_GENERATE_TITLE_VENDOR',["NO" => $po_number]);
					$message 		= trans('message.QUERY_GENERATE_MESSAGE_VENDOR',["NO" => $po_number]);
					$customeData 			= array("id" => $po_id,"status"=>$notification_action_id);
					PushNotification::sendPushNotificationToUser($vendor_id,$user_id,VENDOR_TYPE,COMPANY_USER_TYPE,$po_id,$notification_action_id,"vendor_po_query_generate_master",$title,$message,$customeData);
				}
			} else {
				if(!empty($is_resolved_remark) && $is_resolved_remark == 1){
					$title 			= trans('message.QUERY_RESOLVED_TITLE_VENDOR',["NO" => $po_number]);
					$message 		= trans('message.QUERY_RESOLVED_MESSAGE_VENDOR',["NO" => $po_number]);
				} else {
					$title 			= trans('message.QUERY_GENERATE_TITLE_USER',["NO" => $po_number]);
					$message 		= trans('message.QUERY_GENERATE_MESSAGE_USER',["NO" => $po_number]);
				}
				$notification_action_id 	= (new PushNotificationAction)->actionPOQueryVendor;
				if(!empty($vendor_id)) {
					$customeData 			= array("id" => $po_id,"status"=>$notification_action_id);
					PushNotification::sendPushNotificationToUser($user_id,$vendor_id,COMPANY_USER_TYPE,VENDOR_TYPE,$po_id,$notification_action_id,"vendor_po_query_generate_master",$title,$message,$customeData);
				}
			}
			SaveCompanyActionLog((new CompanyLog)->actionPOQueryGenerate,$query_generate_id,"Vendor PO query generate","vendor_po_query_generate_master",$user_id_data,$user_name_data);

			
		}
		return $POQueryGenerate->id;
	}

	/*
	Use 	: Generate Query List
	Date 	: 03 June 2022
	Author 	: Hasmukhi
	*/
	public static function generateQueryList($request) {
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$user_id 		= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
		$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
		$head_user 		= '';
		if($user_type == COMPANY_USER_TYPE){
			$head_user 	= CompanyUser::getUserData($user_id);
		}

		$upper_user_ids = CompanyUser::where("assign_to",$user_id)->get(['companyuserid'])->toArray();
		$userarray = [];
		if(!empty($upper_user_ids)) {
			foreach($upper_user_ids as $k=>$v) {
				$userarray[] = $v['companyuserid'];
			}
		}
		$userarray[] = $user_id;

		$sendergenerateQueryList 	= DB::table("vendor_po_query_generate_master");
		$sendergenerateQueryList->select('vendor_po_query_generate_master.id',
										'vendor_po_query_generate_master.po_id',
										'vendor_po_query_generate_master.is_resolved',
										'vendor_po_query_generate_master.is_resolved_remark',
										'VP.po_number',
										'VP.created_by as po_created_by',
										'VP.vendor_id as po_vendor_id',
										'VP.is_approve as po_is_approve',
										'VP.cost_type as po_cost_type',
										'VP.is_capex_approve as po_is_capex_approve',
										'VP.is_close as po_is_close',
										'VP.material_received as po_is_material_received',
										'VP.is_query_generate as is_query_generate',
										'vendor_po_query_generate_master.from_user',
										'vendor_po_query_generate_master.to_user',
										'vendor_po_query_generate_master.remark',
										'vendor_po_query_generate_master.created_at',
										\DB::raw("(CASE
												WHEN vendor_po_query_generate_master.from_user_type = 1 THEN
													(SELECT CONCAT(firstname,' ',lastname) FROM company_user where companyuserid = from_user)
												WHEN vendor_po_query_generate_master.from_user_type = 2 THEN
													(SELECT name FROM vendor_master where id = from_user)
												ELSE ''
											END
										) AS sender_name"),
										\DB::raw("(CASE
												WHEN vendor_po_query_generate_master.to_user_type = 1 THEN
													(SELECT CONCAT(firstname,' ',lastname) FROM company_user where companyuserid = to_user)
												WHEN vendor_po_query_generate_master.to_user_type = 2 THEN
													(SELECT name FROM vendor_master where id = to_user)
												ELSE ''
											END
										) AS receiver_name"),
									)
								->leftjoin('vendor_po as VP','VP.id','vendor_po_query_generate_master.po_id')
								->leftjoin('company_user as CREATER','CREATER.companyuserid','VP.created_by')
								->where('vendor_po_query_generate_master.po_id',$po_id);
		if($user_type == COMPANY_USER_TYPE) {
			$sendergenerateQueryList->where(function($query) use ($user_type,$user_id,$head_user) {
				$query->where('vendor_po_query_generate_master.from_user_type',$user_type);
				$query->Orwhere('vendor_po_query_generate_master.from_user',$user_id);
			});

		} else {
			$sendergenerateQueryList->where(function($query) use ($user_type,$user_id) {
				$query->where('vendor_po_query_generate_master.from_user_type',$user_type);
				$query->Orwhere('vendor_po_query_generate_master.from_user',$user_id);
			});
		}
		$sendergenerateQueryList->orderBy('vendor_po_query_generate_master.created_at','asc');
		$receivergenerateQueryList 	= DB::table("vendor_po_query_generate_master");
		$receivergenerateQueryList->select('vendor_po_query_generate_master.id',
										'vendor_po_query_generate_master.po_id',
										'vendor_po_query_generate_master.is_resolved',
										'vendor_po_query_generate_master.is_resolved_remark',
										'VP.po_number',
										'VP.created_by as po_created_by',
										'VP.vendor_id as po_vendor_id',
										'VP.is_approve as po_is_approve',
										'VP.cost_type as cost_type',
										'VP.is_capex_approve as po_is_capex_approve',
										'VP.is_close as po_is_close',
										'VP.material_received as po_is_material_received',
										'VP.is_query_generate as is_query_generate',
										'vendor_po_query_generate_master.from_user',
										'vendor_po_query_generate_master.to_user',
										'vendor_po_query_generate_master.remark',
										'vendor_po_query_generate_master.created_at',
										\DB::raw("(CASE
												WHEN vendor_po_query_generate_master.from_user_type = 1 THEN
													(SELECT CONCAT(firstname,' ',lastname) FROM company_user where companyuserid = from_user)
												WHEN vendor_po_query_generate_master.from_user_type = 2 THEN
													(SELECT name FROM vendor_master where id = from_user)
												ELSE ''
											END
										) AS sender_name"),
										\DB::raw("(CASE
												WHEN vendor_po_query_generate_master.to_user_type = 1 THEN
													(SELECT CONCAT(firstname,' ',lastname) FROM company_user where companyuserid = to_user)
												WHEN vendor_po_query_generate_master.to_user_type = 2 THEN
													(SELECT name FROM vendor_master where id = to_user)
												ELSE ''
											END
										) AS receiver_name"),
									)
								->leftjoin('vendor_po as VP','VP.id','vendor_po_query_generate_master.po_id')
								->leftjoin('company_user as CREATER','CREATER.companyuserid','VP.created_by')
								
				
								->where('vendor_po_query_generate_master.po_id',$po_id);
		if($user_type == COMPANY_USER_TYPE) {
			$receivergenerateQueryList->where(function($query) use ($user_type,$user_id,$head_user) {
				$query->where('vendor_po_query_generate_master.to_user_type',$user_type);
				$query->Orwhere('vendor_po_query_generate_master.to_user',$user_id);
				
			});

		} else {
			$receivergenerateQueryList->where(function($query) use ($user_type,$user_id) {
				$query->where('vendor_po_query_generate_master.to_user_type',$user_type);
				$query->Orwhere('vendor_po_query_generate_master.to_user',$user_id);
			});
		}
		$receivergenerateQueryList->orderBy('vendor_po_query_generate_master.created_at','asc');
		$generateQueryList 			= $sendergenerateQueryList->unionall($receivergenerateQueryList)->orderBy('created_at','asc')->get();
		$is_query_generate  		= 0;
		$po_created_by 				= 0;
		$po_data					= (!empty($po_id)) ? VendorPO::where('id',$po_id)->first() : "";
		$po_number					= (isset($po_data->po_number) && !empty($po_data->po_number)) ? $po_data->po_number : "";;
		$po_created_by				= (isset($po_data->created_by) && !empty($po_data->created_by)) ? $po_data->created_by : 0;
		$po_is_approve				= (isset($po_data->is_approve) && !empty($po_data->is_approve)) ? $po_data->is_approve : 0;
		$po_cost_Type				= (isset($po_data->cost_type) && !empty($po_data->cost_type)) ? $po_data->cost_type : 0;
		$po_is_capex_approve  		= (isset($po_data->is_capex_approve) && !empty($po_data->is_capex_approve)) ? $po_data->is_capex_approve : 0;
		$po_is_close				= (isset($po_data->is_close) && !empty($po_data->is_close)) ? $po_data->is_close : 0;
		$data 						= [];
		$po_vendor_id 				= (isset($po_data->vendor_id) && !empty($po_data->vendor_id)) ? $po_data->vendor_id : 0;
		$po_is_material_received 	= (isset($po_data->material_received) && !empty($po_data->material_received)) ? $po_data->material_received : 0;
		$resolveFalse 				= false;
		if(!empty($generateQueryList)) {
			foreach($generateQueryList as $key=>$value) {
				$from_user 					= (isset($value->from_user) && (!empty($value->from_user)) ? $value->from_user : 0);
				$created_at 				= (isset($value->created_at) && (!empty($value->created_at)) ? $value->created_at : 0);
				$po_created_by 				= (isset($value->po_created_by) && (!empty($value->po_created_by)) ? $value->po_created_by : 0);
				$po_vendor_id 				= (isset($value->po_vendor_id) && (!empty($value->po_vendor_id)) ? $value->po_vendor_id : 0);
				$is_query_generate 			= (isset($value->is_query_generate) && (!empty($value->is_query_generate)) ? $value->is_query_generate : 0);
				$po_number					= (isset($value->po_number) && (!empty($value->po_number)) ? $value->po_number : "");
				$po_is_approve				= (isset($value->po_is_approve) && (!empty($value->po_is_approve)) ? $value->po_is_approve : 0);
				$po_cost_type				= (isset($value->po_cost_type) && (!empty($value->po_cost_type)) ? $value->po_cost_type : 0);
				$po_is_capex_approve		= (isset($value->po_is_capex_approve) && (!empty($value->po_is_capex_approve)) ? $value->po_is_capex_approve : 0);
				$po_is_close				= (isset($value->po_is_close) && (!empty($value->po_is_close)) ? $value->po_is_close : 0);
				$po_is_material_received	= (isset($value->po_is_material_received) && (!empty($value->po_is_material_received)) ? $value->po_is_material_received : 0);
				$resolved_count				= self::where('po_id',$po_id)->where('is_resolved',0)->count();

				$generateQueryList[$key]->receiver_name 	= ($value->receiver_name == NULL) ? $generateQueryList[$key]->receiver_name :  '';

				$generateQueryList[$key]->is_sender			= ($from_user == $user_id) ? true : false;
				$generateQueryList[$key]->generate_date 	= date(LIST_DATE_FORMAT,strtotime($created_at));				
			}
			
			$is_any_query_flag  					= (in_array($po_created_by, $userarray) && ($po_is_approve == 1) && ($po_is_close != 1) ) ? true : false;
			$data['is_any_query_flag']  			= (in_array($po_created_by, $userarray) && ($po_is_approve == 1) && ($po_is_close != 1) ) ? true : false;
			$data['resolved_flag'] 	   				= (($po_is_approve == 1) && ($is_query_generate == 2) && (in_array($po_created_by, $userarray)) && ($resolved_count > 0) ) ? true : false;
			$data['is_any_query_flag_vendor']		= (($is_query_generate != 1) && ($user_id == $po_vendor_id) && ($po_is_close != 1) ) ? true : false;
			$data['view_query_flag_vendor'] 		= true;
			if($po_cost_Type == CAPEX_PARAMETER) {
				$is_any_query_flag  				= (in_array($po_created_by, $userarray) && ($po_is_capex_approve == 1) && ($po_is_close != 1) && ($po_is_material_received != 1) ) ? true : false;
				$data['is_any_query_flag']  		= (in_array($po_created_by, $userarray) && ($po_is_capex_approve == 1) && ($po_is_close != 1) && ($po_is_material_received != 1) ) ? true : false;
				$data['resolved_flag'] 	   			= (($po_is_capex_approve == 1) && ($is_query_generate == 2) && (in_array($po_created_by, $userarray)) && ($resolved_count > 0) ) ? true : false;
				$data['is_any_query_flag_vendor']	= (($is_query_generate != 1) && ($user_id == $po_vendor_id) && ($po_is_close != 1) ) ? true : false;
				$data['view_query_flag_vendor'] 	= true;
			}
			$data['po_number']						= $po_number;
			$data['result'] 						= $generateQueryList;
		}
		return $data;
	}

	/*
	Use 	: generate query list
	Date 	: 06 June 2022
	Author 	: Hasmukhi
	*/
	public static function generateQueryListV3($request) {
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$user_id 		= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
		$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
		$head_user 		= '';
		
		if($user_type == COMPANY_USER_TYPE){
			$head_user 	= CompanyUser::getUserData($user_id);
		}
		$sendergenerateQueryList 	= DB::table("vendor_po_query_generate_master");
		$sendergenerateQueryList->select('vendor_po_query_generate_master.id',
										'vendor_po_query_generate_master.po_id',
										'VP.po_number',
										'VP.created_by as po_created_by',
										'VP.vendor_id as po_vendor_id',
										'VP.is_query_generate as is_query_generate',
										'vendor_po_query_generate_master.from_user',
										'vendor_po_query_generate_master.to_user',
										'vendor_po_query_generate_master.remark',
										'vendor_po_query_generate_master.created_at',
										\DB::raw("(CASE
												WHEN vendor_po_query_generate_master.from_user_type = 1 THEN
													(SELECT CONCAT(firstname,' ',lastname) FROM company_user where companyuserid = from_user)
												WHEN vendor_po_query_generate_master.from_user_type = 2 THEN
													(SELECT name FROM vendor_master where id = from_user)
												ELSE ''
											END
										) AS sender_name"),
										\DB::raw("(CASE
												WHEN vendor_po_query_generate_master.to_user_type = 1 THEN
													(SELECT CONCAT(firstname,' ',lastname) FROM company_user where companyuserid = to_user)
												WHEN vendor_po_query_generate_master.to_user_type = 2 THEN
													(SELECT name FROM vendor_master where id = to_user)
												ELSE ''
											END
										) AS receiver_name"),
									)
								->leftjoin('vendor_po as VP','VP.id','vendor_po_query_generate_master.po_id')
								->leftjoin('company_user as CREATER','CREATER.companyuserid','VP.created_by')
								->where('vendor_po_query_generate_master.po_id',$po_id);
		if($user_type == COMPANY_USER_TYPE) {
			$sendergenerateQueryList->where(function($query) use ($user_type,$user_id,$head_user) {
				$query->where('vendor_po_query_generate_master.from_user_type',$user_type);
				$query->where('vendor_po_query_generate_master.from_user',$user_id);
				/*if(!empty($head_user)){
					$query->orWhereIn('CREATER.companyuserid',$head_user);
				}*/
			});

		} else {
			$sendergenerateQueryList->where('vendor_po_query_generate_master.from_user_type',$user_type);
			$sendergenerateQueryList->where('vendor_po_query_generate_master.from_user',$user_id);
		}
		$generateQueryList 	= $sendergenerateQueryList->groupBy('vendor_po_query_generate_master.id')->orderBy('vendor_po_query_generate_master.id','asc')->get();
		$is_query_generate  = 0;
		$po_number          = "";
		$data 				= [];
		$po_created_by 		= 0;
		$po_vendor_id 		= 0;
		if(!empty($generateQueryList)) {
			foreach($generateQueryList as $key=>$value) {
				$from_user 			= (isset($value->from_user) && (!empty($value->from_user)) ? $value->from_user : 0);
				$created_at 		= (isset($value->created_at) && (!empty($value->created_at)) ? $value->created_at : 0);
				$po_created_by 		= (isset($value->po_created_by) && (!empty($value->po_created_by)) ? $value->po_created_by : 0);
				$po_vendor_id 		= (isset($value->po_vendor_id) && (!empty($value->po_vendor_id)) ? $value->po_vendor_id : 0);
				$is_query_generate 	= (isset($value->is_query_generate) && (!empty($value->is_query_generate)) ? $value->is_query_generate : 0);
				$po_number 	        = (isset($value->po_number) && (!empty($value->po_number)) ? $value->po_number : "");

				$generateQueryList[$key]->is_sender		= ($from_user == $user_id) ? true : false;
				$generateQueryList[$key]->generate_date	= date(LIST_DATE_FORMAT,strtotime($created_at));
				
			}
			$data['is_any_query_flag']  		= ($po_created_by == $user_id && ($is_query_generate != 1) ) ? true : false;
			$data['resolved_flag'] 	   			= (($is_query_generate == 1)) ? false : true;
			$data['is_any_query_flag_vendor']  	= ($po_vendor_id == $user_id && ($is_query_generate != 1) ) ? true : false;
			$data['view_query_flag_vendor'] 	= true;
			$data['po_number'] 	        		= $po_number;
			$data['result'] 					= $generateQueryList;

		}
		return $data;
	}
}