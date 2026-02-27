<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use DataTables;
use Modules\Company\Entities\UserPriceMatrix;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Admin\Entities\CompanyUser;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;
use Mail;
use Carbon\Carbon;
class UserActivityMatrixMaster extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'user_activity_matrix_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= true;
	/*
	Use    : Store Activity Matrix
	Author : Axay Shah
	Date   : 14/02/2023  
	*/
	public static function AddActivityMatrix($record_type,$record_id,$user_id,$activity_stage,$activity_flag,$current_active=0){
		$addActivity = new self;
		$addActivity->record_type 		= $record_type;
		$addActivity->record_id 		= $record_id;
		$addActivity->user_id 			= $user_id;
		$addActivity->activity_stage 	= $activity_stage;
		$addActivity->activity_flag 	= $activity_flag;
		$addActivity->current_active 	= $current_active;
		$addActivity->save();
	}
	/*
	Use    : Update Matrix record Status
	Author : Axay Shah
	Date   : 14/02/2023  
	*/
	public static function UpdateRecordStatus($record_id,$record_type,$user_id,$status=0){
		if($status == 2){
			$data = self::where("record_id",$record_id)->where("record_type",$record_type)->update(["activity_flag"=>1]);
		}else{
			$data = self::where("record_id",$record_id)->where("user_id",$user_id)->where("record_type",$record_type)->where("current_active",1)->first();
			if($data){
				$data->activity_flag 	= 1;
				$data->current_active 	= 0;
				if($data->save()){
					$next_data = self::where("record_id",$record_id)->where("activity_flag",0)->where("activity_stage",">",$data->activity_stage)->first();
					if($next_data){
						$next_data->current_active = 1;
						$next_data->save();
					}
				}
			} else {
				$data = self::where("record_id", $record_id)->where("record_type", $record_type)->where("current_active", 1)->first();
				// $data = self::where("record_id", $record_id)->where("record_type", $record_type)->where("current_active", 1)->value('user_id');
				// dd($data);
				if ($data) {				
					$assignUser  = CompanyUser::where('companyuserid', $data->user_id)->value('assign_to');
					if ($user_id == $assignUser) {
						$data->activity_flag 	= 1;
						$data->current_active 	= 0;
						if ($data->save()) {
							$next_data = self::where("record_id", $record_id)->where("activity_flag", 0)->where("activity_stage", ">", $data->activity_stage)->first();
							if ($next_data) {
								$next_data->current_active = 1;
								$next_data->save();
							}
						}
					}
				}
			}
		}
	}
	/*
	Use    : Update Matrix Activity Count
	Author : Axay Shah
	Date   : 14/02/2023  
	*/
	public static function GetActivityRecordIDS($record_type,$user_id){
		return self::where("user_id",$user_id)->where("activity_flag",0)->where("current_active",1)->where("record_type",$record_type)->pluck("record_id")->toArray();
	}
	/*
	Use    : Add PO Details on Activity
	Author : Axay Shah
	Date   : 14/02/2023  
	*/
	public static function AddPODetailsInActivity($po_id){
		$net_amount = 0;
	   	$po_data 	= VendorPO::where("id",$po_id)->first();
	   	if(!empty($po_data)){
	   		$net_amount =  (isset($po_data->net_amount) && !empty($po_data->net_amount)) ? $po_data->net_amount : 0;
	   		$data       = UserPriceMatrix::GetLevelWiseMatrixList($po_data->created_by,$net_amount);
	   		$i 			= 0;
	 		if(!empty($data)){
				ksort($data);
				foreach($data as $key =>$value){
					if($value != $po_data->created_by){
						$current_active = ($i == 0) ? 1 : 0; 
						self::AddActivityMatrix(1,$po_id,$value,$key,0,$current_active);
						$i++;
					}
				}
		   	}
		   	if($po_data->cost_type == CAPEX_PARAMETER){
		   		if(!in_array(CAPEX_USER_ID,$data)) {
					self::AddActivityMatrix(1,$po_id,CAPEX_USER_ID,5,0,0);
				}
		   	}
	   	}
	}
	/*
	Use    : Add PO Details on Activity
	Author : Axay Shah
	Date   : 14/02/2023  
	*/
	public static function AddInvoiceDetailsInActivity($invoice_id){
		$post = VendorPOInvoiceMaster::find($invoice_id);
		if($post){
			$invoice_id = $post->id;
			$po_id   	= $post->po_id;
			$userid  	= $post->created_by;
			$user_type 	= $post->created_by_type;
			$net_amount = $post->net_amount;
			if($user_type == VENDOR_TYPE){
				$userid = VendorPO::where("id",$po_id)->value("created_by");
			}
			$Exits = UserActivityMatrixMaster::where("record_id",$invoice_id)
					->where("record_type",USER_ACTIVITY_MATRIX_INVOICE)
					->first();
			if(!$Exits){
				$data        = UserPriceMatrix::GetLevelWiseMatrixList($userid,$net_amount);
				$i 			= 0;
				if(!empty($data)){
					ksort($data);
					foreach($data as $key =>$value){
						$current_active = ($i == 0) ? 1 : 0; 
						if($key == 4 && count($data) > 2 && $post->cost_type == CAPEX_PARAMETER) {
							UserActivityMatrixMaster::AddActivityMatrix(2,$invoice_id,CAPEX_USER_ID,$key,0,0);
						}else{
							UserActivityMatrixMaster::AddActivityMatrix(2,$invoice_id,$value,$key,0,$current_active);
						}
						$i++;
					}
					if($post->cost_type == CAPEX_PARAMETER && count($data) <= 2){
						UserActivityMatrixMaster::AddActivityMatrix(2,$invoice_id,CAPEX_USER_ID,5,0,0);
					}
				}
			}
		}
	}

	/*
	Use    : Update Activity matrix for user
	Author : Arun Baghel
	Date   : 28-11-2023
	*/
	public static function updateUserActivityMatrix($userid){
		$head_user 		= CompanyUser::getUserData($userid);
		/*---------------------- Po Activity Update-------------------*/
		self::updatePoActivityMatrix($userid,$head_user);
		/*-------------------Invoice Activity Update-------------------*/
		self::updateInvoiceActivityMatrix($userid,$head_user);
	}

	/*
	Use    : Update Activity matrix of Po for user
	Author : Arun Baghel
	Date   : 29-11-2023
	*/
	public static function updatePoActivityMatrix($userid,$head_user)
	{
		$po_list_query = VendorPO::select('vendor_po.id','vendor_po.status','vendor_po.is_approve','vendor_po.is_verify','vendor_po.is_checked','vendor_po.net_amount','vendor_po.created_by')
			->leftjoin('company_user as CREATER','CREATER.companyuserid','vendor_po.created_by')
			->where("vendor_po.status","!=",IS_APPROVE)
			->where("vendor_po.is_approve","!=",IS_APPROVE)
			->where("vendor_po.is_completed","!=",IS_APPROVE)
			->where("vendor_po.is_close","!=",IS_APPROVE)
			->where("vendor_po.status","!=",PO_REJECTED_STATUS)
			->where("vendor_po.status","!=",PO_CLOSED_STATUS)
			->where(DB::raw("vendor_po.po_expiry"), '>', Carbon::today());

		$po_list_query->where(function($query) use ($userid,$head_user) {
			if(!empty($head_user)){
				$query->orwhere('vendor_po.created_by',$userid);
				$query->orWhereIn('CREATER.companyuserid',$head_user);
			} else {
				$query->where("vendor_po.created_by",$userid);
			}
		});
		$po_list = $po_list_query->get()->toArray();
		foreach ($po_list as $key => $po) {
			if(!empty($po['id']) && $po['status'] == 0) {
				self::where('record_id',$po['id'])->where('record_type',1)->delete();
				self::AddPODetailsInActivity($po['id']);
			} elseif (!empty($po['id']) && $po['status'] == 4) {

				$matrix 	= UserPriceMatrix::GetLevelWiseMatrixList($po['created_by'],$po['net_amount']);
				self::where("record_id",$po['id'])->where("record_type",1)->where("activity_flag",0)->where("activity_stage","!=",5)->delete();
				foreach ($matrix as $mkey => $mvalue) {
					$current_active = ($mkey == 3) ? 1 : 0;
					$count = self::where("record_id",$po['id'])->where("record_type",1)->where("activity_stage",$mkey)->count();
					if($count == 0) {
						self::AddActivityMatrix(1,$po['id'],$mvalue,$mkey,0,$current_active);
					}
				}
			} elseif (!empty($po['id']) && $po['status'] == 5) {
				$matrix 	= UserPriceMatrix::GetLevelWiseMatrixList($po['created_by'],$po['net_amount']);
				self::where("record_id",$po['id'])->where("record_type",1)->where("activity_flag",0)->where("activity_stage","!=",5)->delete();
				foreach ($matrix as $mkey => $mvalue) {
					$current_active = ($mkey == 4) ? 1 : 0;
					$count = self::where("record_id",$po['id'])->where("record_type",1)->where("activity_stage",$mkey)->count();
					if($count == 0) {
						self::AddActivityMatrix(1,$po['id'],$mvalue,$mkey,0,$current_active);
					}
				}
			}
		}
	}

	/*
	Use    : Update Activity matrix of Invoice for user
	Author : Arun Baghel
	Date   : 28-11-2023
	*/
	public static function updateInvoiceActivityMatrix($userid,$head_user)
	{	
		$invoice_list_query = VendorPOInvoiceMaster::select('vendor_po_invoice_master.id','vendor_po_invoice_master.status','vendor_po_invoice_master.is_approve','vendor_po_invoice_master.is_verify','vendor_po_invoice_master.is_checked','vendor_po_invoice_master.is_audited','vendor_po_invoice_master.created_by','vendor_po_invoice_master.created_by_type','vendor_po_invoice_master.net_amount','vendor_po_invoice_master.cost_type')
			->leftjoin('vendor_po as VP','VP.id',"vendor_po_invoice_master.po_id")
			->where("vendor_po_invoice_master.status","!=",IS_APPROVE)
			->where("vendor_po_invoice_master.status","!=",PO_REJECTED_STATUS)
			->where("vendor_po_invoice_master.is_approve","!=",IS_APPROVE)
			->where("vendor_po_invoice_master.created_by_type",IS_APPROVE);

		$invoice_list_query->where(function($query) use ($userid,$head_user) {
			$query->orWhereIn('VP.created_by',$head_user);
			$query->orWhereIn('vendor_po_invoice_master.created_by',$head_user);
		});

		$invoice_list = $invoice_list_query->get()->toArray();

		foreach ($invoice_list as $key => $invoice) {
			if(!empty($invoice['id']) && $invoice['status'] == 0 && $invoice['is_audited'] != 1) {
				self::where('record_id',$invoice['id'])->where('record_type',2)->delete();
				self::AddPODetailsInActivity($invoice['id']);
			} elseif (!empty($invoice['id']) && $invoice['status'] == 0 && $invoice['is_audited'] == 1) {
				$matrix 	= UserPriceMatrix::GetLevelWiseMatrixList($invoice['created_by'],$invoice['net_amount']);
				self::where("record_id",$invoice['id'])->where("record_type",2)->where("activity_flag",0)->where("activity_stage","!=",5)->delete();
				$i = 1;
				foreach ($matrix as $mkey => $mvalue) {
					$current_active = ($i == 1) ? 1 : 0;
					$count = self::where("record_id",$invoice['id'])->where("record_type",2)->where("activity_stage",$mkey)->count();
					if($count == 0) {
						if($mkey == 4 && count($matrix) > 2 && $invoice['cost_type'] == CAPEX_PARAMETER) {
							self::AddActivityMatrix(2,$invoice['id'],CAPEX_USER_ID,$mkey,0,$current_active);
						}else{
							self::AddActivityMatrix(2,$invoice['id'],$mvalue,$mkey,0,$current_active);
						}
						$i++;
					}
				}
			} elseif (!empty($invoice['id']) && $invoice['status'] == 4) {
				$matrix 	= UserPriceMatrix::GetLevelWiseMatrixList($invoice['created_by'],$invoice['net_amount']);
				self::where("record_id",$invoice['id'])->where("record_type",2)->where("activity_flag",0)->where("activity_stage","!=",5)->delete();
				foreach ($matrix as $mkey => $mvalue) {
					$current_active = ($mkey == 3) ? 1 : 0;
					$count = self::where("record_id",$invoice['id'])->where("record_type",2)->where("activity_stage",$mkey)->count();
					if($count == 0) {
						if($mkey == 4 && count($matrix) > 2 && $invoice['cost_type'] == CAPEX_PARAMETER) {
							self::AddActivityMatrix(2,$invoice['id'],CAPEX_USER_ID,$mkey,0,$current_active);
						}else{
							self::AddActivityMatrix(2,$invoice['id'],$mvalue,$mkey,0,$current_active);
						}
					}
				}
			} elseif (!empty($invoice['id']) && $invoice['status'] == 5) {
				$matrix 	= UserPriceMatrix::GetLevelWiseMatrixList($invoice['created_by'],$invoice['net_amount']);
				self::where("record_id",$invoice['id'])->where("record_type",2)->where("activity_flag",0)->where("activity_stage","!=",5)->delete();
				foreach ($matrix as $mkey => $mvalue) {
					$current_active = ($mkey == 4) ? 1 : 0;
					$count = self::where("record_id",$invoice['id'])->where("record_type",2)->where("activity_stage",$mkey)->count();
					if($count == 0) {
						if($mkey == 4 && count($matrix) > 2 && $invoice['cost_type'] == CAPEX_PARAMETER) {
							self::AddActivityMatrix(2,$invoice['id'],CAPEX_USER_ID,$mkey,0,$current_active);
						}else{
							self::AddActivityMatrix(2,$invoice['id'],$mvalue,$mkey,0,$current_active);
						}
					}
				}
			}
		}
	}
}