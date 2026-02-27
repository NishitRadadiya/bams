<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Admin\Entities\StateMaster;
use App\Models\MediaMaster;
use Modules\Admin\Entities\CityMaster;
use Modules\Admin\Entities\CountryMaster;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Entities\VendorPOItem;
use Illuminate\Http\Request;
use App\Models\TempProducMaster;
use App\Facades\LiveServices;

class RequisitionItemDetail extends Model
{
	protected $table 		= 'requisition_item_detail';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= true;

	/*
	use 	: store vendor branch
	Author 	: Hasmukhi
	date	: 23 feb 2021
	*/
	public static function StoreRequsitionItem($request,$requisition_id=0,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		try {
			$item 				= (isset($request->item) && (!empty($request->item)) ? $request->item : "");
			$user_id_data 		= UserIdByUserType($user_type);
			$user_name_data		= UserNameByUserType($user_type);
			$company_id 		= (isset($request->company_id) && (!empty($request->company_id)) ? $request->company_id : 0);
			$requisition_item_id= 0;
			$net_amount 		= 0;
			if(!is_array($item)) {
				$item 			= json_decode($item,true);
			}
			if(!empty($item))
			{
		 		$item_data 		= self::where("requisition_id",$requisition_id)->delete();
		 		foreach($item as $key=>$value)
				{
					
					$item_id		= (isset($value["item_id"]) && (!empty($value["item_id"])) ? $value["item_id"] : 0);
					$VendorItem 	= VendorItem::where('id',$item_id)->first();
					$name 			= (isset($VendorItem->title) && (!empty($VendorItem->title)) ? $VendorItem->title : "");
					$qty			= (isset($value["qty"]) && (!empty($value["qty"])) ? $value["qty"] : 0);
					$unit_rate		= (isset($value["unit_rate"]) && (!empty($value["unit_rate"])) ? $value["unit_rate"] : 0);
					$name			= (isset($value["name"]) && (!empty($value["name"])) ? $value["name"] : $name);
					$description	= (isset($value["description"]) && (!empty($value["description"])) ? $value["description"] : "");
					$uom			= (isset($value["uom"]) && (!empty($value["uom"])) ? $value["uom"] : "");
					$request->merge([	'name' 			=> $name, 
										'description' 	=> $description,
										'item_id' 		=> $item_id,
										'rate' 			=> $unit_rate,
										'requisition_id'=> $requisition_id,
										'company_id' 	=> $company_id,
										'user_id'		=> $user_id,
										'user_type' 	=> $user_type,
									]);
					$temp_item_id	= TempProducMaster::StoreItem($request);
					$RequisitionItem 					= new self;
					$RequisitionItem->item_id 			= $item_id;
					$RequisitionItem->name				= $name;
					$RequisitionItem->qty				= $qty;
					$RequisitionItem->unit_rate			= $unit_rate;
					$RequisitionItem->description		= $description;
					$RequisitionItem->uom				= $uom;
					$RequisitionItem->requisition_id	= $requisition_id;
					$RequisitionItem->created_by		= $user_id_data;
					$RequisitionItem->updated_by		= $user_id_data;
					$net_amount 						+= ($unit_rate * $qty);

					if($RequisitionItem->save()) {
						$requisition_item_id = $RequisitionItem->id;
						TempProducMaster::where('id',$temp_item_id)->update(["req_detail_id" => $requisition_item_id]);
						RequisitionMaster::where('id',$requisition_id)->update(['net_amount'=>$net_amount]);
					}
				}
			}
			//return $requisition_item_id;
		}  catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
 	Use 	: Requisition item list
 	Date 	: 11 APril 2022
 	Author 	: Hasmukhi
	*/
	public static function requisitionItemList($request,$requisition_id=0,$OnlyRate=false)
	{
		$arrResult 		= array();
		$VendorPOItem 	= 0; 
		$data 			= self::select('requisition_item_detail.*',
							'TPM.id as temp_item_id',
							'TPM.title as product_description',
							'TPM.description as product_description',
							'PM.hsn_code',
							'PM.hsn_code_id',
							'CP.para_value as uom_name',
							'TPM.rate as product_rate',
							'PM.cgst as product_cgst',
							'PM.sgst as product_sgst',
							'PM.igst as product_igst',
							'PM.status',
							'PM.is_approve')
						->leftjoin('temp_product_master as TPM','TPM.req_detail_id','requisition_item_detail.id')
						->leftjoin('product_master as PM','PM.id','requisition_item_detail.item_id')
						->leftjoin('company_parameter as CP','CP.para_id','requisition_item_detail.uom')
						->where("requisition_item_detail.requisition_id",$requisition_id)
						->get();
		$quotation_ids 	= QuotationMaster::where('requisition_id',$requisition_id)->pluck('id')->toArray();
		foreach($data as $key=>$value)
		{
			$item_id 		= (isset($value->item_id) && (!empty($value->item_id)) ? $value->item_id : 0);
			$temp_item_id 	= (isset($value->temp_item_id) && (!empty($value->temp_item_id)) ? $value->temp_item_id : 0);
			$hsn_code 		= (isset($value->hsn_code) && (!empty($value->hsn_code)) ? $value->hsn_code : 0);
			$hsn_code_id 	= (isset($value->hsn_code_id) && (!empty($value->hsn_code_id)) ? $value->hsn_code_id : 0);
			$req_uom 		= (isset($value->uom) && (!empty($value->uom)) ? $value->uom : 0);
			$req_uom_name	= (isset($value->uom_name) && (!empty($value->uom_name)) ? $value->uom_name : "");
			$requisition_id = (isset($value->requisition_id) && (!empty($value->requisition_id)) ? $value->requisition_id : 0);
			$req_item_qty 	= (isset($value->qty) && (!empty($value->qty)) ? $value->qty : 0);
			
			$request->request->add(array("item_id" => $item_id,"temp_item_id" => $temp_item_id));
			$quotation_data = QuotationItemDetail::quotationItemList($request,0);

			if ($OnlyRate) {
				$arrResult[$value->temp_item_id] = 0;
				if(!empty($quotation_data)) {
					foreach($quotation_data as $q_key=>$q_value) {
						$po_item_sum_qty 	= 0;
						$quotation_id 		= (isset($q_value->quotation_id) && (!empty($q_value->quotation_id)) ? $q_value->quotation_id : 0);
						$VendorPOItem 		= VendorPOItem::checkPoItemDetail($quotation_ids,$q_value->item_id,$q_value->temp_item_id);
						$VendorPOItemCount 	= VendorPOItem::poItemDetailCount(array($quotation_id));
						$po_item_sum_qty 	= VendorPOItem::GetPoItemQtySum($quotation_ids,$q_value->item_id,$q_value->temp_item_id);
						$allPOItemCount 	= VendorPOItem::poItemDetailCount($quotation_ids);
						$arrResult['rate'][$value->temp_item_id] 			= $q_value->rate;
						$arrResult['quotation_id'][$value->temp_item_id] 	= $q_value->quotation_id;
						$arrResult['quotation_no'][$value->temp_item_id] 	= $q_value->quotation_no;
						// $arrResult['item_count'][$value->temp_item_id] 		= $VendorPOItem->item_count;
						$arrResult['item_flag'][$value->temp_item_id] 		= ($req_item_qty > $po_item_sum_qty) ?  1 : 0;
					}
				}
			} else {
				$quotation_rate 			= 0;
				$quotation_cgst 			= 0;
				$quotation_sgst 			= 0;
				$quotation_igst 			= 0;
				$quotation_vat 				= 0;
				$quotation_id 				= 0;
				$quotation_item_detail_id	= 0;
				$quotation_cgst_amount		= 0;
				$quotation_sgst_amount		= 0;
				$quotation_igst_amount		= 0;
				$quotation_vat_amount		= 0;
				$quotation_gross_amount		= 0;
				$quotation_gst_amount		= 0;
				$quotation_net_amount		= 0;
				$quotation_hsn_code			= '';
				$quote_hsn_code_id			= '';
				$quote_uom					= '';
				$quote_uom_name				= '';
				$quotation_description 		= '';
				$quotation_data 			= QuotationItemDetail::quotationItemList($request,0);
				if(!empty($quotation_data))
				{
					foreach($quotation_data as $q_key=>$q_value)
					{
						$quotation_id 			= (isset($q_value->quotation_id) && (!empty($q_value->quotation_id)) ? $q_value->quotation_id : 0);
						$quotation_item_detail_id= (isset($q_value->id) && (!empty($q_value->id)) ? $q_value->id : 0);
						$quotation_rate 		= (isset($q_value->rate) && (!empty($q_value->rate)) ? $q_value->rate : 0);
						$quotation_cgst 		= (isset($q_value->cgst) && (!empty($q_value->cgst)) ? $q_value->cgst : 0);
						$quotation_cgst_amount	= (isset($q_value->cgst_amount) && (!empty($q_value->cgst_amount)) ? $q_value->cgst_amount : 0);
						$quotation_sgst 		= (isset($q_value->sgst) && (!empty($q_value->sgst)) ? $q_value->sgst : 0);
						$quotation_sgst_amount	= (isset($q_value->sgst_amount) && (!empty($q_value->sgst_amount)) ? $q_value->sgst_amount : 0);
						$quotation_igst 		= (isset($q_value->igst) && (!empty($q_value->igst)) ? $q_value->igst : 0);
						$quotation_igst_amount	= (isset($q_value->igst_amount) && (!empty($q_value->igst_amount)) ? $q_value->igst_amount : 0);
						$quotation_vat 			= (isset($q_value->vat) && (!empty($q_value->vat)) ? $q_value->vat : 0);
						$quotation_vat_amount	= (isset($q_value->vat_amount) && (!empty($q_value->vat_amount)) ? $q_value->vat_amount : 0);
						$quotation_gross_amount	= (isset($q_value->gross_amount) && (!empty($q_value->gross_amount)) ? $q_value->gross_amount : 0);
						$quotation_gst_amount	= (isset($q_value->gst_amount) && (!empty($q_value->gst_amount)) ? $q_value->gst_amount : 0);
						$quotation_net_amount	= (isset($q_value->net_amount) && (!empty($q_value->net_amount)) ? $q_value->net_amount : 0);
						$quotation_description	= (isset($q_value->description) && (!empty($q_value->description)) ? $q_value->description : '');
						$quote_hsn_code_id		= (isset($q_value->hsn_code_id) && (!empty($q_value->hsn_code_id)) ? $q_value->hsn_code_id : 0);
						$quotation_hsn_code		= (isset($q_value->quote_hsn_code) && (!empty($q_value->quote_hsn_code)) ? $q_value->quote_hsn_code : 0);
						$quote_uom				= (isset($q_value->uom) && (!empty($q_value->uom)) ? $q_value->uom : 0);
						$quote_uom_name			= (isset($q_value->uom_name) && (!empty($q_value->uom_name)) ? $q_value->uom_name : "");
						$VendorPOItem 			= VendorPOItem::poItemDetail($request);
					}
				}
				$data[$key]['quotation_id'] 			= $quotation_id;
				$data[$key]['quotation_item_detail_id']	= $quotation_item_detail_id;
				$data[$key]['quotation_rate'] 			= $quotation_rate;
				$data[$key]['quotation_cgst'] 			= $quotation_cgst;
				$data[$key]['quotation_sgst'] 			= $quotation_sgst;
				$data[$key]['quotation_igst'] 			= $quotation_igst;
				$data[$key]['quotation_vat'] 			= $quotation_vat;
				$data[$key]['quotation_cgst_amount'] 	= $quotation_cgst_amount;
				$data[$key]['quotation_sgst_amount'] 	= $quotation_sgst_amount;
				$data[$key]['quotation_igst_amount'] 	= $quotation_igst_amount;
				$data[$key]['quotation_vat_amount'] 	= $quotation_vat_amount;
				$data[$key]['quotation_gross_amount'] 	= $quotation_gross_amount;
				$data[$key]['quotation_gst_amount'] 	= $quotation_gst_amount;
				$data[$key]['quotation_net_amount'] 	= $quotation_net_amount;
				$data[$key]['quotation_description'] 	= $quotation_description;
				$data[$key]['VendorPOItem'] 			= $VendorPOItem;
				$data[$key]['hsn_code_id'] 				= (!empty($quote_hsn_code_id)) ? $quote_hsn_code_id : $hsn_code_id; 
				$data[$key]['hsn_code'] 				= (!empty($quotation_hsn_code)) ? $quotation_hsn_code : $hsn_code;
				$data[$key]['uom'] 						= (!empty($quote_uom)) ? $quote_uom : $req_uom;
				$data[$key]['uom_name'] 				= (!empty($quote_uom_name)) ? $quote_uom_name : $req_uom_name;
				$data[$key]['item_flag'] 				= ($VendorPOItem == 1) ? true : true;
			}
		}
		if ($OnlyRate) {
			return $arrResult;
		}
		return $data;
	}

	/*
 	Use 	: Requisition item list
 	Date 	: 11 APril 2022
 	Author 	: Hasmukhi
	*/
	// public static function requisitionItemList($request,$requisition_id=0,$OnlyRate=false)
	// {
	// 	$arrResult 		= array();
	// 	$VendorPOItem 	= 0; 
	// 	$data 			= self::select('requisition_item_detail.*',
	// 						'TPM.id as temp_item_id',
	// 						'TPM.title as product_description',
	// 						'TPM.description as product_description',
	// 						'PM.hsn_code',
	// 						'CP.para_value as uom_name',
	// 						'TPM.rate as product_rate',
	// 						'PM.cgst as product_cgst',
	// 						'PM.sgst as product_sgst',
	// 						'PM.igst as product_igst',
	// 						'PM.status',
	// 						'PM.is_approve')
	// 					->leftjoin('temp_product_master as TPM','TPM.req_detail_id','requisition_item_detail.id')
	// 					->leftjoin('product_master as PM','PM.id','requisition_item_detail.item_id')
	// 					->leftjoin('company_parameter as CP','CP.para_id','requisition_item_detail.uom')
	// 					->where("requisition_item_detail.requisition_id",$requisition_id)
	// 					->get();
	// 	$quotation_ids 	= QuotationMaster::where('requisition_id',$requisition_id)->pluck('id')->toArray();
	// 	foreach($data as $key=>$value)
	// 	{
	// 		$item_id 		= (isset($value->item_id) && (!empty($value->item_id)) ? $value->item_id : 0);
	// 		$temp_item_id 	= (isset($value->temp_item_id) && (!empty($value->temp_item_id)) ? $value->temp_item_id : 0);
	// 		$hsn_code 		= (isset($value->hsn_code) && (!empty($value->hsn_code)) ? $value->hsn_code : 0);
	// 		$req_uom 		= (isset($value->uom) && (!empty($value->uom)) ? $value->uom : 0);
	// 		$req_uom_name	= (isset($value->uom_name) && (!empty($value->uom_name)) ? $value->uom_name : "");
	// 		$req_item_qty 	= (isset($value->qty) && (!empty($value->qty)) ? $value->qty : 0);
	// 		$request->request->add(array("item_id" => $item_id,"temp_item_id" => $temp_item_id));
	// 		$quotation_rate 			= 0;
	// 		$quotation_cgst 			= 0;
	// 		$quotation_sgst 			= 0;
	// 		$quotation_igst 			= 0;
	// 		$quotation_vat 				= 0;
	// 		$quotation_id 				= 0;
	// 		$quotation_item_detail_id	= 0;
	// 		$quotation_cgst_amount		= 0;
	// 		$quotation_sgst_amount		= 0;
	// 		$quotation_igst_amount		= 0;
	// 		$quotation_vat_amount		= 0;
	// 		$quotation_gross_amount		= 0;
	// 		$quotation_gst_amount		= 0;
	// 		$quotation_net_amount		= 0;
	// 		$quotation_qty				= 0;
	// 		$quotation_hsn_code			= '';
	// 		$quote_hsn_code_id			= '';
	// 		$quote_uom					= '';
	// 		$quote_uom_name				= '';
	// 		$quotation_description 		= '';
	// 		$quotation_data 			= QuotationItemDetail::quotationItemList($request);
	// 		if(!empty($quotation_data))
	// 		{
	// 			foreach($quotation_data as $q_key=>$q_value)
	// 			{
	// 				$quotation_id 			= (isset($q_value->quotation_id) && (!empty($q_value->quotation_id)) ? $q_value->quotation_id : 0);
	// 				$quotation_item_detail_id= (isset($q_value->id) && (!empty($q_value->id)) ? $q_value->id : 0);
	// 				$quotation_rate 		= (isset($q_value->rate) && (!empty($q_value->rate)) ? $q_value->rate : 0);
	// 				$quotation_cgst 		= (isset($q_value->cgst) && (!empty($q_value->cgst)) ? $q_value->cgst : 0);
	// 				$quotation_cgst_amount	= (isset($q_value->cgst_amount) && (!empty($q_value->cgst_amount)) ? $q_value->cgst_amount : 0);
	// 				$quotation_sgst 		= (isset($q_value->sgst) && (!empty($q_value->sgst)) ? $q_value->sgst : 0);
	// 				$quotation_sgst_amount	= (isset($q_value->sgst_amount) && (!empty($q_value->sgst_amount)) ? $q_value->sgst_amount : 0);
	// 				$quotation_igst 		= (isset($q_value->igst) && (!empty($q_value->igst)) ? $q_value->igst : 0);
	// 				$quotation_igst_amount	= (isset($q_value->igst_amount) && (!empty($q_value->igst_amount)) ? $q_value->igst_amount : 0);
	// 				$quotation_vat 			= (isset($q_value->vat) && (!empty($q_value->vat)) ? $q_value->vat : 0);
	// 				$quotation_vat_amount	= (isset($q_value->vat_amount) && (!empty($q_value->vat_amount)) ? $q_value->vat_amount : 0);
	// 				$quotation_gross_amount	= (isset($q_value->gross_amount) && (!empty($q_value->gross_amount)) ? $q_value->gross_amount : 0);
	// 				$quotation_gst_amount	= (isset($q_value->gst_amount) && (!empty($q_value->gst_amount)) ? $q_value->gst_amount : 0);
	// 				$quotation_net_amount	= (isset($q_value->net_amount) && (!empty($q_value->net_amount)) ? $q_value->net_amount : 0);
	// 				$quotation_description	= (isset($q_value->description) && (!empty($q_value->description)) ? $q_value->description : '');
	// 				$quote_hsn_code_id		= (isset($q_value->hsn_code_id) && (!empty($q_value->hsn_code_id)) ? $q_value->hsn_code_id : 0);
	// 				$quotation_hsn_code		= (isset($q_value->quote_hsn_code) && (!empty($q_value->quote_hsn_code)) ? $q_value->quote_hsn_code : 0);
	// 				$quote_uom				= (isset($q_value->uom) && (!empty($q_value->uom)) ? $q_value->uom : 0);
	// 				$quote_uom_name			= (isset($q_value->uom_name) && (!empty($q_value->uom_name)) ? $q_value->uom_name : "");
	// 				$quotation_qty 			= (isset($q_value->qty) && (!empty($q_value->qty)) ? $q_value->qty : 0);
	// 				$VendorPOItem 			= VendorPOItem::poItemDetail($request);
	// 			}
	// 		}
	// 		$data[$key]['quotation_id'] 			= $quotation_id;
	// 		$data[$key]['quotation_item_detail_id']	= $quotation_item_detail_id;
	// 		$data[$key]['quotation_rate'] 			= $quotation_rate;
	// 		$data[$key]['quotation_cgst'] 			= $quotation_cgst;
	// 		$data[$key]['quotation_sgst'] 			= $quotation_sgst;
	// 		$data[$key]['quotation_igst'] 			= $quotation_igst;
	// 		$data[$key]['quotation_vat'] 			= $quotation_vat;
	// 		$data[$key]['quotation_cgst_amount'] 	= $quotation_cgst_amount;
	// 		$data[$key]['quotation_sgst_amount'] 	= $quotation_sgst_amount;
	// 		$data[$key]['quotation_igst_amount'] 	= $quotation_igst_amount;
	// 		$data[$key]['quotation_vat_amount'] 	= $quotation_vat_amount;
	// 		$data[$key]['quotation_gross_amount'] 	= $quotation_gross_amount;
	// 		$data[$key]['quotation_gst_amount'] 	= $quotation_gst_amount;
	// 		$data[$key]['quotation_net_amount'] 	= $quotation_net_amount;
	// 		$data[$key]['quotation_description'] 	= $quotation_description;
	// 		$data[$key]['VendorPOItem'] 			= $VendorPOItem;
	// 		$data[$key]['quotation_qty'] 			= $quotation_qty;
	// 		$data[$key]['hsn_code_id'] 				= $quote_hsn_code_id;
	// 		$data[$key]['hsn_code'] 				= (!empty($quotation_hsn_code)) ? $quotation_hsn_code : $hsn_code;
	// 		$data[$key]['uom'] 						= (!empty($quote_uom)) ? $quote_uom : $req_uom;
	// 		$data[$key]['uom_name'] 				= (!empty($quote_uom_name)) ? $quote_uom_name : $req_uom_name;
	// 		$data[$key]['item_flag'] 				= true;
	// 		$data[$key]['remain_qty'] 				= true;
	// 	}
	// 	return $data;
	// }


	/*
 	Use 	: Requisition item Data
 	Date 	: 11 APril 2022
 	Author 	: Axay Shah
	*/
	public static function requisitionItem($requisition_id=0,$vendor_id=0)
	{
		$arrResult 		= array();
		$VendorPOItem 	= 0; 
		$data 			= self::select(
							'requisition_item_detail.*',
							'TPM.id as temp_item_id',
							'TPM.title as product_description',
							'TPM.description as product_description',
							'PM.hsn_code',
							'CP.para_value as uom_name',
							'TPM.rate as product_rate',
							'PM.cgst as product_cgst',
							'PM.sgst as product_sgst',
							'PM.igst as product_igst',
							'PM.status',
							'PM.is_approve')
						->leftjoin('temp_product_master as TPM','TPM.req_detail_id','requisition_item_detail.id')
						->leftjoin('product_master as PM','PM.id','requisition_item_detail.item_id')
						->leftjoin('company_parameter as CP','CP.para_id','requisition_item_detail.uom')
						->where("requisition_item_detail.requisition_id",$requisition_id)
						->get()
						->toArray();
		if(!empty($data)){
			foreach($data as $key => $value){
				$temp_item_id 	= $value['temp_item_id'];
				
				$quotationData = QuotationMaster::join("quotation_item_detail as QID","quotation_master.id","=","QID.quotation_id")
				->where("quotation_master.requisition_id",$requisition_id)
				->where("QID.temp_item_id",$value['temp_item_id'])
				->where("quotation_master.vendor_id",$vendor_id)
				->first();
				$qty = $value['qty'];
				$quotation_id 		= ($quotationData) ? $quotationData->quotation_id : 0;
				$item_id 			= ($quotationData) ? $quotationData->item_id : 0;
				$quotationIdsArr 	= QuotationMaster::where("requisition_id",$value['requisition_id'])->pluck('id')->toArray();
				$OrderdQty 		= VendorPOItem::GetPoItemQtySum($quotationIdsArr,$item_id,$temp_item_id);
				$QuoOrderQty 	= VendorPOItem::GetPoItemQtySum(array($quotation_id),$item_id,$temp_item_id);
				$remain_qty 	= ($qty > 0) ? $qty - $OrderdQty : 0;
				$data[$key]['ordered_qty'] 			= $OrderdQty;
				$data[$key]['remain_qty'] 			= $remain_qty;
				$data[$key]['display_checkbox'] 	= ($remain_qty > 0) ? 1 : 0;
				$data[$key]['quotationIdsArr'] 		= $quotationIdsArr;
				$data[$key]['quotation_order_qty'] 	= $QuoOrderQty;
				$data[$key]["quotation_rate"] 		= ($quotationData) ? $quotationData->rate : 0;
				$data[$key]["quotation_id"] 		= ($quotationData) ? $quotationData->quotation_id : 0;
				$data[$key]["quotation_expiry"] 	= ($quotationData) ? $quotationData->expiry_date : 0;
				if(isset($quotationData->expiry_date) && !empty($quotationData->expiry_date) && (date('Y-m-d') > $quotationData->expiry_date)){
					$data[$key]["is_expired"] 			= 1;
				} else {
					$data[$key]["is_expired"] 			= 0;
				}
			}
		}
		return $data;
	}



}