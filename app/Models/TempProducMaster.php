<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Facades\LiveServices;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\CompanyLog;
use Modules\Admin\Entities\CompanyUser;

class TempProducMaster extends Model
{
	protected $table 	= "temp_product_master";
	protected $guarded 	= ['id'];
	protected $cast  	= ['temp_item_id' => "integer"];

	/*
	use 	: Vendor Store
	Author 	: Hasmukhi
	date	: 20 June 2022
	*/
	public static function StoreItem($request)
	{
		try {
			$title			= (isset($request->name) && !empty($request->name)) ? $request->name : "";
			$item_id		= (isset($request->item_id) && !empty($request->item_id)) ? $request->item_id : "";
			$description	= (isset($request->description) && !empty($request->description)) ? $request->description : "";
			$hsn_code 		= (isset($request->hsn_code) && !empty($request->hsn_code)) ? $request->hsn_code : "";
			$sgst			= (isset($request->sgst) && !empty($request->sgst)) ? $request->sgst : "0.00";
			$cgst			= (isset($request->cgst) && !empty($request->cgst)) ? $request->cgst : "0.00";
			$igst			= (isset($request->igst) && !empty($request->igst)) ? $request->igst : "0.00";
			$vat			= (isset($request->vat) && !empty($request->vat)) ? $request->vat : "0.00";
			$rate			= (isset($request->rate) && !empty($request->rate)) ? $request->rate : "0.00";
			$req_detail_id	= (isset($request->req_detail_id) && !empty($request->req_detail_id)) ? $request->req_detail_id :0;
			$requisition_id	= (isset($request->requisition_id) && !empty($request->requisition_id)) ? $request->requisition_id : 0;
			$user_id		= (isset($request->user_id) && !empty($request->user_id)) ? $request->user_id : 0;
			$company_id		= (isset($request->company_id) && !empty($request->company_id)) ? $request->company_id : 0;
			$user_type		= (isset($request->user_type) && !empty($request->user_type)) ? $request->user_type : 0;
			
			$item					= new self;		
			if(!empty($requisition_id) && !empty($req_detail_id)) {
				$item 				= self::where('req_detail_id',$req_detail_id)->where('requisition_id',$requisition_id)->first();
			}	
			$item->title			= $title;
			$item->description		= $description;
			$item->hsn_code			= $hsn_code;
			$item->sgst				= $sgst;
			$item->cgst				= $cgst;
			$item->igst				= $igst;
			$item->vat				= $vat;
			$item->rate				= $rate;
			$item->item_id			= $item_id;
			$item->company_id		= $company_id;
			$item->created_by		= $user_id;
			$item->updated_by		= $user_id;
			$item->requisition_id 	= $requisition_id;
			$item->req_detail_id 	= $req_detail_id;
			$item->save();
			return $item->id;

		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return $e;
		}
	}
}