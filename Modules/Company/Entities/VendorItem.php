<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use App\Facades\LiveServices;

class VendorItem extends Model
{
	protected $table 		= 'product_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	true;

	/*
	Use 	: Vendor Item List
	Date	: 12-02-2022
	Author 	: KANAIYALAL CHENVA
	*/
	public static function getAll($request,$vendor_id=0)
	{
		$table 			= new self;
		$table 			= $table->getTable();
		$result 		= [];
		$branch_id 		= (isset($request->branch_id) && (!empty($request->branch_id)) ? $request->branch_id : 0);
		$web 			= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$is_approval 	= (isset($request->is_approval)) ?  $request->is_approval : -1;
		$status 		= (isset($request->status)) ?  $request->status : -1;
		$keyword 		= (isset($request->keyword) && (!empty($request->keyword)))  ?  $request->keyword : "";
		$active 		= (isset($request->active) && (!empty($request->active)))  ?  $request->active : "";
		$companyuserid 	= (isset($request->user()->companyuserid) && (!empty($request->user()->companyuserid)) ? $request->user()->companyuserid : 0);
		$group_id 		= (isset($request->user()->user_type) && (!empty($request->user()->user_type)) ? $request->user()->user_type : 0);
		$start_date 	= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : "";
		$end_date 		= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		
		$query 			= self::where(DB::raw("$table.company_id"), '=', $request->user()->company_id)
								->select("$table.*",
										DB::raw("(
													CASE WHEN $table.is_approve = 1 THEN 'Approved'
														WHEN $table.is_approve = 2 THEN 'Rejected'
													ELSE 'Pending'
												END) AS approve_status_name"),
										DB::raw("(
													CASE WHEN $table.status = 1 THEN 'Active'
													ELSE 'Inactive'
												END) AS status_name"),
									);
		$query->orderBy("$table.created_at",'DESC');
		if (isset($request->keyword) && !empty($request->keyword)) {
			$query->where(function($query) use ($keyword,$table) {
				$query->where(DB::raw("$table.title"),"like","%".trim($keyword)."%");
			});
		}
		if(isset($is_approval)){
			if($is_approval == 1){
				$query->where(DB::raw("$table.is_approve"), '=', $is_approval);
				
			}else if($is_approval == 0){
				$query->where(DB::raw("$table.is_approve"), '=', 0);
				if(!empty($vendor_id)){
					$query->where(DB::raw("$table.vendor_id"), '=', $vendor_id);
				}
			} else if($is_approval == 2) {
				$query->where(DB::raw("$table.is_approve"), '=', $is_approval);
				if(!empty($vendor_id)){
					$query->where(DB::raw("$table.vendor_id"), '=', $vendor_id);
				}
			} else if($is_approval == -1){
				if(!empty($vendor_id)){
					$query->where(function($query) use ($table,$vendor_id) {
						$query->where("$table.vendor_id",$vendor_id);
					});
				}
			}
		}
		if (!empty($start_date) && !empty($end_date)) {
			$start_date = $start_date." 00:00:00";
			$end_date = $end_date." 23:59:59";
			$query->whereBetween("$table.created_at", [$start_date,$end_date]);
		} elseif (!empty($start_date) ) {
			$start_dates = $start_date." 00:00:00";
			$end_date = $start_date." 23:59:59";
			$query->whereBetween("$table.created_at", [$start_dates,$end_date]);
		 } elseif (!empty($end_date) ) {
			$end_dates = $end_date." 23:59:59";
			$start_date = $end_date." 00:00:00";
			$query->whereBetween("$table.created_at", [$start_date,$end_dates]);
		}
		if (isset($request->parent_id) && !empty($request->parent_id)) {
			$query->where(DB::raw("$table.parent_id"), '=', "{$request->parent_id}");
		}
		if (isset($request->sub_parent_id) && !empty($request->sub_parent_id)) {
			$query->where(DB::raw("$table.sub_parent_id"), '=', "{$request->sub_parent_id}");
		}
		if (isset($request->hsn_code) && !empty($request->hsn_code)) {
			$query->where(DB::raw("$table.hsn_code"), 'like', "%{$request->hsn_code}%");
		}
		if (isset($status)) {
			if($status == 1){
				$query->where(DB::raw("$table.status"), '=', 1);

			}else if($status == 0){
				$query->where(DB::raw("$table.status"), '=', 0);
			}
		}
		if (isset($request->id) && !empty($request->id)) {
			$query->where(DB::raw("$table.id"), '=', "{$request->id}");
		}
		if (isset($request->active) && !empty($request->active)) {
			$query->where(DB::raw("$table.status"), '=', "{$request->active}");
		}
		if (isset($request->limit) && !empty($request->limit)) {
			$data = $query->orderBy('id','desc')->paginate($request->limit);
			$result 						= $data->toArray();
			$result['isDetail']				= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnItemList,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			$result['isAdd'] 				= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnItemCreate,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			$result['isApprove']			= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnItemApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			$result['isDelete'] 			= false;
		} else {
			$result = $query->get();
		}
		return $result;
	}

	/*
	use 	: Vendor Store
	Author 	: KANAIYALAL CHENVA
	date	: 16-02-2022
	*/
	public static function StoreItem($request)
	{
		try {
			$title    		= (isset($request->title) && !empty($request->title)) ? $request->title : "";
			$description 	= (isset($request->description) && !empty($request->description)) ? $request->description : "";
			$hsn_code 		= (isset($request->hsn_code) && !empty($request->hsn_code)) ? $request->hsn_code : "";
			$hsn_code_id	= (isset($request->hsn_code_id) && !empty($request->hsn_code_id)) ? $request->hsn_code_id : "";
			$vat 			= (isset($request->vat) && !empty($request->vat)) ? $request->vat : "0.00";
			$sgst    		= (isset($request->sgst) && !empty($request->sgst)) ?  $request->sgst : "0.00";
			$cgst    		= (isset($request->cgst) && !empty($request->cgst)) ? $request->cgst : "0.00";
			$igst    		= (isset($request->igst) && !empty($request->igst)) ? $request->igst : "0.00";
			$rate     		= (isset($request->rate) && !empty($request->rate)) ? $request->rate : "0.00";
			$title_md5 		= md5(strtolower(preg_replace('/[^a-zA-Z0-9\.]/','', $title)));
			$vendor_id 		= 0;
			$item 			= new self;
			$user       	= auth(VENDOR_GUARD_API)->user();
			$HsnCodeMaster 	= HsnCodeMaster::where('id',$hsn_code_id)->first();
			$cgst 			= (isset($HsnCodeMaster->cgst) && (!empty($HsnCodeMaster->cgst)) ? (float)$HsnCodeMaster->cgst : 0);
			$sgst 			= (isset($HsnCodeMaster->sgst) && (!empty($HsnCodeMaster->sgst)) ? (float)$HsnCodeMaster->sgst : 0);
			$igst 			= (isset($HsnCodeMaster->igst) && (!empty($HsnCodeMaster->igst)) ? (float)$HsnCodeMaster->igst : 0);
			if(Auth::guard(VENDOR_GUARD_API)->check()){
				$user 				= Auth::guard(VENDOR_GUARD_API)->user();
				$vendor_id 			= $user->id;
				$user_id 			= $user->id;
			}else if(Auth::guard(COMPANY_GUARD_API)->check()){
				$user 				= Auth::guard(COMPANY_GUARD_API)->user();
				$user_id 			= $user->companyuserid;
			} else if(Auth::guard(VENDOR_GUARD_WEB)->check()){
				$user 				= Auth::guard(VENDOR_GUARD_WEB)->user();
				$vendor_id 			= $user->id;
				$user_id 			= $user->id;
			}else{
				$user 				= Auth::guard(COMPANY_GUARD_WEB)->user();
				$user_id 			= $user->companyuserid;
			}
			if (isset($request->id) && !empty($request->id)) {
				$item 				= self::find($request->id);
				$item->updated_by	= $user_id;
			} else {
				$company_id			= $request->user()->company_id;
				$item->company_id 	= (isset($company_id) && !empty($company_id)) ? $company_id : 0;
				$item->vendor_id 	= (isset($vendor_id) && !empty($vendor_id))? $vendor_id : 0;
				$item->created_by 	= $user_id;
				$item->updated_by	= $user_id;
			}
			$item_exists = self::where("title_md5",$title_md5)->count();
			if($item_exists > 0){
				$item_id = self::where("title_md5",$title_md5)->value('id');
			} else {
				$item->title		= $title;
				$item->title_md5	= $title_md5;
				$item->description	= $description;
				$item->hsn_code		= $hsn_code;
				$item->hsn_code_id	= $hsn_code_id;
				$item->sgst			= $sgst;
				$item->cgst			= $cgst;
				$item->igst			= $igst;
				$item->vat			= $vat;
				$item->status		= 1;
				$item->is_approve	= 1;
				$item->approve_by	= $user_id;
				$item->approve_at	= CURRENTDATETIME();
				$item->save();
				$item_id = $item->id;
			}
			return $item_id;
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return $e;
		}
	}

	/*
	Use 	: Item APproval
	Date 	: 24 Feb 2022
	Author 	: Hasmukhi
	*/
	public static function approveItem($request,$item_id,$user_id=0){
		$remark 	= (isset($request->remark) && !empty($request->remark)) ? $request->remark : "";
		if(!is_array($item_id)) {
			$item_data_id = explode(",",$item_id);
		}
		$title 		= '';
		$message 	= '';
		$data 		= self::whereIn('id',$item_data_id)
							->update([	'is_approve' 	=> $request->status,
										'approve_by'	=> $user_id,
										'remark' 		=> $remark,
										'approve_at' 	=> CURRENTDATETIME()]);

		$productData = self::whereIn('id',$item_data_id)->get();
		if(!empty($productData)) {
			foreach($productData as $key=>$value){
				$vendor_id 	= (isset($value->vendor_id) && (!empty($value->vendor_id)) ? $value->vendor_id : 0);
				$item_id 	= (isset($value->id) && (!empty($value->id)) ? $value->id : 0);
				if(!empty($vendor_id)) {
					$notification_action_id = (new PushNotificationAction)->actionItemApprove;
					if($request->status) {
						$title 				= trans('message.APPROVE_ITEM_TITLE');
						$message 			= trans('message.APPROVE_ITEM_MESSAGE');
					} else if($request->status == 2) {
						$title 				= trans('message.REJECT_ITEM_TITLE');
						$message 			= trans('message.REJECT_ITEM_MESSAGE');
					}
					$customeData 			= array("id" => $item_id,"status"=>$notification_action_id);
					PushNotification::sendPushNotificationToUser($user_id,$vendor_id,COMPANY_USER_TYPE,VENDOR_TYPE,$item_id,$notification_action_id,"product_master",$title,$message,$customeData);
				}
			}
		}
		return $item_data_id;
	}

	/*
	Use : Item Change Status
	Date : 28-03-2022
	Author : Kanaiyalal
	*/
	public static function destory($request){
		if(isset($request->id) && !empty($request->id)){
			$status = (isset($request->status)) ? $request->status : true;
			$item=self::where('id',$request->id)->update(['status'=> $status]);
			if($item){
				return $item;
			}
			return false;
		}
	}

	/*
	Use 	: Autocomplate vendor item
	Date 	: 12 May 2022
	Author 	: Hasmukhi
	*/
	public static function autoComplateVendorItem($request){
		$result = [];
		$terms 	= (isset($request->terms) && (!empty($request->terms)) ) ?  $request->terms : "";
		$data 	= self::select('*')->where('status',1)->where('is_approve',1);
		if(!empty($terms)) {
			$data->where(function($query) use ($terms) {
				$query->where("title","like","%{$terms}%");
				$query->orWhere("hsn_code","like","%{$terms}%");
			});
			//LiveServices::toSqlWithBinding($data);
			$result = $data->get();
		}
		return $result;
	}

	/*
	Use 	: Change Status
	Date 	: 27 May 2022
	Author 	: Hasmukhi
	*/
	public static function ChangeStatus($request,$item_id) {
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$user_id_data 	= UserIdByUserType($user_type);
		$user_name_data	= UserNameByUserType($user_type);
		$VendorItemData = self::find($item_id);
		$change_by 		= UserNameByUserType($user_type);
		if (!empty($VendorItemData)) {
			if ($VendorItemData->status == 0) {
				$VendorItemData->status = 1;
				$VendorItemData->save();
				SaveCompanyActionLog((new CompanyLog)->actionItemChangeStatus,$item_id,"Item Activated","product_master",$user_id_data,$user_name_data);
				return $VendorItemData->status;
			} else {
				$VendorItemData->status = 0;
				$VendorItemData->save();
				SaveCompanyActionLog((new CompanyLog)->actionItemChangeStatus,$item_id,"Item In-Activated","product_master",$user_id_data,$user_name_data);
				return $VendorItemData->status;
			}
		}
	}
}
