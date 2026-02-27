<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Admin\Entities\StateMaster;
use App\Models\MediaMaster;
use App\Models\PushNotification;
use App\Models\PushNotificationAction;

class RequisitionVendorDetail extends Model
{
	protected $table 		= 'requisition_vendor_detail';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	true;

	/*
	use 	: store vendor branch
	Author 	: Hasmukhi
	date	: 23 feb 2021
	*/
	public static function StoreRequsitionVendors($request,$requisition_id=0,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		try {
			$vendor_data 			= (isset($request->vendor_data) && (!empty($request->vendor_data)) ? $request->vendor_data : "");
			$user_id_data 			= UserIdByUserType($user_type);
			$user_name_data			= UserNameByUserType($user_type);
			$requisition_vendor_id 	= 0;
			if(!is_array($vendor_data) && (!empty($vendor_data))) {
				$vendor_data 		= explode(",",$vendor_data);
			}
			if(!empty($vendor_data))
			{
		 		self::where("requisition_id",$requisition_id)->delete();
				foreach($vendor_data as $key=>$value){
					$RequisitionVendor 					= new self;
					$RequisitionVendor->vendor_id 		= $value;
					$RequisitionVendor->requisition_id 	= $requisition_id;
					$RequisitionVendor->created_by		= $user_id_data;
					$RequisitionVendor->updated_by		= $user_id_data;
					if($RequisitionVendor->save()) {
						$requisition_vendor_id = $RequisitionVendor->id;
					}
				}
			}
			//return $requisition_vendor_id;
		}  catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
 	Use 	: Requisition vendor list
 	Date 	: 11 April 2022
 	Author 	: Hasmukhi
	*/
	public static function requisitionVendorList($request,$requisition_id=0,$vendor_id=0){
		$data 	= self::select('requisition_vendor_detail.*',
								'VM.vendor_code as vendor_code',
								'VM.name as vendor_name',
								'VM.mobile',
								'VM.email',
								'VM.status',
								'VM.gst_registerd',
								'VM.is_msme_act'
							)
						->leftjoin('vendor_master as VM','VM.id','requisition_vendor_detail.vendor_id')
						->where("requisition_vendor_detail.requisition_id",$requisition_id);
		if(!empty($vendor_id)){
			$data->where('requisition_vendor_detail.vendor_id',$vendor_id);
		}
		$data 	= $data->get();
		return $data;
	}

	/*
 	Use 	: Requisition vendor list
 	Date 	: 11 April 2022
 	Author 	: Hasmukhi
	*/
	public static function GetVendorListForRequisition($requisition_id=0){
		$data 	= self::select(
				'VM.id as vendor_id',
				'requisition_vendor_detail.requisition_id',
				'VM.vendor_code as vendor_code',
				'VM.name as vendor_name',
				//'QM.expiry_date as quotation_expiry',
				'VM.mobile',
				'VM.email',
				'VM.status',
				'VM.gst_registerd'
			)
		->join('vendor_master as VM','VM.id','requisition_vendor_detail.vendor_id')
		//->leftjoin('quotation_master as QM','QM.requisition_id','requisition_vendor_detail.requisition_id')
		->where("requisition_vendor_detail.requisition_id",$requisition_id);
		$data 	= $data->get();
		return $data;
	}


	
}
