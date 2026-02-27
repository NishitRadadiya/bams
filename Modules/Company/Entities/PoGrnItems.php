<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;

class PoGrnItems extends Model
{
	protected $table 		= 'po_grn_items';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	false;

	/*
	Use 	: Store Po grn Items
	Date 	: 12 Sep 2022
	Author 	: Arun
	*/
	public static function storeGRNItems($request,$grn_id){

		$grn_items 			= (isset($request->grn_items) && (!empty($request->grn_items)) ? $request->grn_items : "");
		if(!is_array($grn_items)){
			$grn_items 		= json_decode($grn_items,true);
		}
		$id 			= 0;
		if(!empty($grn_items) && is_array($grn_items))
		{
			foreach($grn_items as $key=>$value){
				$item_id			= (isset($value["id"]) && (!empty($value["id"])) ? $value["id"] : 0);
				$received_qty		= (isset($value["qty"]) && (!empty($value["qty"])) ? (float)$value["qty"] : 0);
				$grnItems 				= new self;
				$grnItems->grn_id 		= $grn_id;
				$grnItems->po_item_id 	= $item_id;
				$grnItems->received_qty	= $received_qty;

				if($grnItems->save()) {
					$id 		= $grnItems->id;
				}
			}
		}
		return $id;
	}	

	/*
	Use 	: Get GRN Item List
	Author 	: Arun Baghel
	Date 	: 28 Sep,2022
	*/
	public static function grnItemList($request){
		$po_id 		= (isset($request->po_id) && !empty($request->po_id)) ? $request->po_id : 0;
		$grn_ids 	= (isset($request->grn_ids) && !empty($request->grn_ids)) ? $request->grn_ids : 0;
		$itemList  	= [];
		if(!is_array($grn_ids)){
			$grn_ids = explode(',', $grn_ids);
		}
		if(!empty($grn_ids)){
			$itemList = self::select('grn_id','po_item_id as item_id',
				DB::raw("SUM(received_qty) AS qty"),
				'vpi.item_id as id','vpi.hsn_code_id','vpi.hsn_code','vpi.rate','vpi.cgst_amount','vpi.cgst','vpi.sgst_amount','vpi.sgst','vpi.igst_amount','vpi.igst','vpi.gross_amount','vpi.gst_amount','vpi.net_amount','vpi.same_state_flag','vpi.uom','CP.para_value as uom_name','PM.title','PM.description as product_description')
			->leftjoin('vendor_po_item as vpi','po_grn_items.po_item_id','=','vpi.id')
			->leftjoin('product_master as PM','PM.id','vpi.item_id')
			->leftjoin('company_parameter as CP','CP.para_id','vpi.uom')
			->whereIn('grn_id',$grn_ids)->groupBy('po_item_id')->get()->toArray();
		}
		return $itemList;
	}
}