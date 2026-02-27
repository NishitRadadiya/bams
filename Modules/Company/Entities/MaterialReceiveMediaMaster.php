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
class MaterialReceiveMediaMaster extends Model
{
	protected $table 		= 'material_receive_media_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= 	false;

	/*
	use 	: store Material Media Data
	Author 	: Arun
	date	: 18 Aug 2021
	*/
	public static function SaveMaterialMedia($grn_id,$po_id,$media_id=0)
	{
		$save 					= new self;
		$save->grn_id 			= $grn_id;
		$save->po_id 			= $po_id;
		$save->media_id 		= $media_id;
		$save->created_at 		= date("Y-m-d H:i:s");
		$save->save();
	}


	/*
	use 	: Get Media Details
	Author 	: Arun
	date	: 18 Aug 2021
	*/
	public static function GetMaterialMediaData($grn_id=0)
	{
		$result = array();
		$media 	= new MediaMaster();
		$data 	= self::join($media->getTable()." AS MEDIA","material_receive_media_master.media_id","=","MEDIA.id")
		->where("material_receive_media_master.grn_id",$grn_id)
		->get()->toArray();
		if(!empty($data)){
			foreach($data as $key => $value){
				$result[]		= MediaMaster::getUploadMediaById($value['media_id']);
				
			}
		}
		return $result;
	}
}