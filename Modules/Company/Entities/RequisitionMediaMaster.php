<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use DataTables;
use Illuminate\Support\Facades\Storage;
use App\Models\MediaMaster;
use App\Facades\LiveServices;
class RequisitionMediaMaster extends Model
{
	protected $table 		= 'requisition_media_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= 	false;

	/*
	use 	: store Requisition Media Data
	Author 	: Axay Shah
	date	: 18 Aug 2021
	*/
	public static function SaveRequisitionMedia($requisition_id,$media_id=0)
	{
		$save 					= new self;
		$save->requisition_id 	= $requisition_id;
		$save->media_id 		= $media_id;
		$save->created_at 		= date("Y-m-d H:i:s");
		$save->save();
	}


	/*
	use 	: Get Media Details
	Author 	: Axay Shah
	date	: 18 Aug 2021
	*/
	public static function GetRequisitionMediaData($requisition_id=0)
	{
		$result = array();
		$media 	= new MediaMaster();
		$data 	= self::join($media->getTable()." AS MEDIA","requisition_media_master.media_id","=","MEDIA.id")
		->where("requisition_media_master.requisition_id",$requisition_id)
		->get()->toArray();
		if(!empty($data)){
			foreach($data as $key => $value){
				$result[]		= MediaMaster::getUploadMediaById($value['media_id']);
				
			}
		}
		return $result;
	}
}