<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\MediaMaster;
use App\Models\MasterCodes;
use App\Facades\LiveServices;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use Log;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class PettycashDetailMediaMaster extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'pettycash_detail_media_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	true;
	public function getCreatedAtAttribute($date)
	{
		return date('Y-m-d H:i:s',strtotime($date));
	}
	public function getUpdatedAtAttribute($date)
	{
		 return date('Y-m-d H:i:s',strtotime($date));
	}

	/*
    Use     : User Save Expense
    Date    : 14/07/2023
    Author  : Hardik
    */
	public static function saveMedia($data,$expense_docs,$pettycash_detail_master_id,$user_id,$company_id)
	{
		if(!empty($expense_docs)) {
			foreach ($expense_docs as $key=>$value) {
				$expense 		= new self;

				$expense->pettycash_detail_master_id  	= 	$pettycash_detail_master_id;
				$expense->created_by  	= 	$user_id;
				$expense->updated_by  	= 	$user_id;
				$company_id 			=  	$company_id;
		
				if($expense->save()) {
					$pettycash_detail_media_master_id 	= $expense->id;
					$storage_path 	= 'pettycash/'.$pettycash_detail_master_id;
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $value, 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$pettycash_detail_media_master_id)->update(['expense_docs'=>$media_business_img->id]);
				}
			}
		}
		return $pettycash_detail_media_master_id;
	}
}