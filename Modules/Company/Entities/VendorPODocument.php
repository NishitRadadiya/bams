<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Modules\Admin\Entities\StateMaster;
use App\Models\MediaMaster;

class VendorPODocument extends Model
{
	protected $table 		= 'vendor_po_document';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	true;

	/*
	use 	: Vendor PO Item Document
	Author 	: Hasmukhi
	date	: 23-02-2022
	*/
	public static function item_document($request,$po_id=0,$vendor_id=0)
	{
		$imageIds 	= array();
		$user_id 	= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
		$web 		= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$file_count	= (isset($request->file_count) && (!empty($request->file_count)) ? $request->file_count : 0);
		if(!empty($file_count) && $file_count > 0) {
			$document_data 	= self::where("po_id",$po_id)->delete();
			$path 			= VENDOR_PO_DOCUMENT ."/".$po_id;
			if($web) {
				if($request->hasfile('file')) {
					foreach($request->file('file') as $file)
					{		
						self::imageUpload($request,$file,$po_id);
					}
				}
			} else {
				for($i=0;$i<=$request->file_count;$i++){
					if($request->hasfile('file'.$i)) {
						self::imageUpload($request,$request->file('file'.$i),$po_id);
					}
				}
			}			
		}
	}

	/*
	use 	: save PO Item Document
	Author 	: Hasmukhi
	date	: 23-02-2022
	*/
	public static function imageUpload($request,$file,$po_id,$vendor_id=0) {
		$user_id 	= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
		$mediaObj 	= new MediaMaster();
		$path 		= VENDOR_PO_DOCUMENT ."/".$po_id;
		$media_business_img = $mediaObj->uploadImageToStorage(array('filename' => $file, 'user_id' => $vendor_id, "path" => $path, "company_id" => 0));
		if (isset($media_business_img->id)) {
			$imageId 		= $media_business_img->id;
		}
		$PODocument 			= new self;
		$PODocument->po_id 		= $po_id;
		$PODocument->document 	= $imageId;
		$PODocument->created_by = $user_id;
		$PODocument->updated_by = $user_id;
		$PODocument->save();
		return $PODocument->id;
	}

}
