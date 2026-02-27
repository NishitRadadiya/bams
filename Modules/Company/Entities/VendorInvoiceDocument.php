<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Modules\Admin\Entities\StateMaster;
use App\Models\MediaMaster;

class VendorInvoiceDocument extends Model
{
	protected $table 		= 'vendor_invoice_document';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	true;

	/*
	use 	: Vendor Invoice Item Document
	Author 	: Arun
	date	: 04-01-2023
	*/
	public static function item_document($request,$invoice_id=0,$vendor_id=0)
	{
		$user_id 	= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
		$file_count	= (isset($request->other_docs_count) && (!empty($request->other_docs_count)) ? $request->other_docs_count : 0);
		if(!empty($other_docs_count) && $other_docs_count > 0) {
			$document_data 	= self::where("invoice_id",$invoice_id)->delete();
			$path 			= 'invoice/other_docs/' . $invoice_id;
			for($i=0;$i<=$other_docs_count;$i++){
				if($request->hasfile('other_docs'.$i)) {
					self::imageUpload($request,$request->file('other_docs'.$i),$invoice_id);
				}
			}		
		} else if($request->hasfile('other_docs')){
			$document_data 	= self::where("invoice_id",$invoice_id)->delete();
			$path 			= 'invoice/other_docs/' . $invoice_id;
			foreach($request->file('other_docs') as $file)
			{		
				self::imageUpload($request,$file,$invoice_id);
			}
		}
	}

	/*
	use 	: save Invoice Item Document
	Author 	: Arun
	date	: 04-01-2023
	*/
	public static function imageUpload($request,$file,$invoice_id,$vendor_id=0) {
		$user_id 	= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
		$mediaObj 	= new MediaMaster();
		$path 		= 'invoice/other_docs/' . $invoice_id;
		$media_business_img = $mediaObj->uploadImageToStorage(array('filename' => $file, 'user_id' => $vendor_id, "path" => $path, "company_id" => 0));
		if (isset($media_business_img->id)) {
			$imageId 		= $media_business_img->id;
		}
		$InvoiceDocument 			= new self;
		$InvoiceDocument->invoice_id = $invoice_id;
		$InvoiceDocument->document 	= $imageId;
		$InvoiceDocument->created_by = $user_id;
		$InvoiceDocument->updated_by = $user_id;
		$InvoiceDocument->save();
		return $InvoiceDocument->id;
	}

}
