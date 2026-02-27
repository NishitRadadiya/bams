<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Modules\Company\Entities\VendorPOItem;
use Auth;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class PoItemAmend extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'po_item_amend_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= true;

	/*
	Use 	: Get Amended Item List
	Date 	: 16 May 2023
	Author 	: Arun
	*/
	public static function getAmendedItemList($user_type,$userid,$po_id=0) {
		$poItemList = [];
		if(!empty($po_id)) {
			$poItemList = VendorPOItem::select('vendor_po_item.*','PM.title','PM.description as product_description','PM.is_approve as item_is_approve','PM.cgst as product_cgst','PM.sgst as product_sgst','PM.igst as product_igst','CP.para_value as uom_name')
				->leftjoin('product_master as PM','PM.id','vendor_po_item.item_id')
				->leftjoin('company_parameter as CP','CP.para_id','vendor_po_item.uom')
				->where('vendor_po_item.po_id',$po_id)
				->where('amemded_id','>',0)
				->get();
		}
		return $poItemList;
	}

}