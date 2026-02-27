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
class QuotationMediaMaster extends Model
{
	protected $table 		= 'quotation_media_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= 	false;

	/*
	use 	: store quotation Media Data
	Author 	: Axay Shah
	date	: 18 Aug 2021
	*/
	public static function SaveQuotationMedia($quotation_id,$media_id=0)
	{
		$save 					= new self;
		$save->quotation_id 	= $quotation_id;
		$save->media_id 		= $media_id;
		$save->created_at 		= date("Y-m-d H:i:s");
		$save->save();
	}


	/*
	use 	: Get Media Details
	Author 	: Axay Shah
	date	: 18 Aug 2021
	*/
	public static function GetQuotationMediaData($quotation_id=0)
	{
		$result = array();
		$media 	= new MediaMaster();
		$data 	= self::join($media->getTable()." AS MEDIA","quotation_media_master.media_id","=","MEDIA.id")
		->where("quotation_media_master.quotation_id",$quotation_id)
		->get()->toArray();
		if(!empty($data)){
			foreach($data as $key => $value){
				$result[]		= MediaMaster::getUploadMediaById($value['media_id']);
				
			}
		}
		return $result;
	}
}