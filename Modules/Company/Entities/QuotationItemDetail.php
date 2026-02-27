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
use Modules\Admin\Entities\CompanyBranch;
use Modules\Company\Entities\QuotationMaster;
use Modules\Company\Entities\VendorBranches;
use App\Facades\LiveServices;
use Modules\Company\Entities\HsnCodeMaster;
use App\Models\TempProducMaster;

class QuotationItemDetail extends Model
{
	protected $table 		= 'quotation_item_detail';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	true;

	/*
	use 	: store vendor branch
	Author 	: Hasmukhi
	date	: 23 feb 2021
	*/
	public static function StoreQuotationItem($request,$quotation_id=0,$user_id=0,$user_type=COMPANY_USER_TYPE,$vendor_gst_registerd=0)
	{
		$item 				= (isset($request->item) && (!empty($request->item)) ? $request->item : "");

		$requisition_id 	= (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : "");
		$company_branch_id 	= (isset($request->requisition_id) && (!empty($request->requisition_id)) ? RequisitionMaster::where('id',$requisition_id)->value('company_branch_id') : "");
		$vendor_branch_id 	= (isset($request->vendor_branch_id) && (!empty($request->vendor_branch_id)) ? $request->vendor_branch_id : "");
		$user_id_data 		= UserIdByUserType($user_type);
		$user_name_data		= UserNameByUserType($user_type);
		$quotation_item_id	= 0;
		if(!is_array($item)) {
			$item 	= json_decode($item,true);
		}
		if(!empty($item))
		{
			$item_data 	= self::where("quotation_id",$quotation_id)->where('requisition_id',$requisition_id)->delete();
			$gross_amount	= 0;
			$gst_amount		= 0;
			$net_amount		= 0;
			$cgst 			= 0;
			$sgst 			= 0;
			$igst 			= 0;
			$gross_amt		= 0;				
			$gst_amt		= 0;				
			$net_amt		= 0;
			$cgst_amount	= 0;
			$sgst_amount	= 0;
			$igst_amount	= 0;
			$vat			= 0;
			$vat_amount		= 0;
			foreach($item as $key=>$value){
				$company_state_id	= CompanyBranch::where('id',$company_branch_id)->value('state');
				$com_state_code		= StateMaster::where('state_id',$company_state_id)->value('gst_state_code_id');
				$vendor_state_id	= VendorBranches::where('id',$vendor_branch_id)->value('state');
				$ven_state_code		= StateMaster::where('state_id',$vendor_state_id)->value('gst_state_code_id');
				
				$item_id			= (isset($value["item_id"]) && (!empty($value["item_id"])) ? $value["item_id"] : 0);
				$temp_item_id		= (isset($value["temp_item_id"]) && (!empty($value["temp_item_id"])) ? $value["temp_item_id"] : 0);
				$qty				= (isset($value["qty"]) && (!empty($value["qty"])) ? $value["qty"] : 0);
				$rate				= (isset($value["rate"]) && (!empty($value["rate"])) ? $value["rate"] : 0);
				$uom				= (isset($value["uom"]) && (!empty($value["uom"])) ? $value["uom"] : 0);
				$description 		= (isset($value["description"]) && (!empty($value["description"])) ? $value["description"] : "");
				$hsn_code_item		= (isset($value["hsn_code"]) && (!empty($value["hsn_code"])) ? $value["hsn_code"] : "");
				$hsn_code_id 		= (isset($value["hsn_code_id"]) && (!empty($value["hsn_code_id"])) ? $value["hsn_code_id"] : "");
				$VendorTempItem		= TempProducMaster::where('id',$temp_item_id)->first();
				$HsnCodeMaster 		= HsnCodeMaster::where('id',$hsn_code_id)->first();
				$hsn_code_data		= (isset($HsnCodeMaster->hsn_code) && (!empty($HsnCodeMaster->hsn_code)) ? $HsnCodeMaster->hsn_code : 0);

				$hsn_code 			= (!empty($hsn_code_item) ? $hsn_code_item : $hsn_code_data);

				$sameState 			= ($com_state_code == $ven_state_code) ? true : false;
				$name 				= (isset($VendorTempItem->title) && (!empty($VendorTempItem->title)) ? $VendorTempItem->title : NULL);
				if(!empty($vendor_gst_registerd) && $vendor_gst_registerd == 1){
					if($com_state_code == $ven_state_code){
						$cgst 			= (isset($value['cgst']) && (!empty($value['cgst'])) ? (float)$value['cgst'] : 0);
						$sgst 			= (isset($value['sgst']) && (!empty($value['sgst'])) ? (float)$value['sgst'] : 0);
					} else {
						$igst 			= (isset($value['igst']) && (!empty($value['igst'])) ? (float)$value['igst'] : 0);
					}
				}
				$gst_data 			= [];
				$gst_data 			= GetGSTCalculation($qty,$rate,$sgst,$cgst,$igst,$sameState);
				if(!empty($gst_data)) {
					$gross_amt 		= $gst_data["TOTAL_GR_AMT"];
					$gst_amt 		= $gst_data["TOTAL_GST_AMT"];
					$net_amt 		= $gst_data["TOTAL_NET_AMT"];
					$cgst_amount	= $gst_data["CGST_AMT"];
					$sgst_amount	= $gst_data["SGST_AMT"];
					$igst_amount	= $gst_data["IGST_AMT"];
					$cgst			= $gst_data["CGST_RATE"];
					$sgst			= $gst_data["SGST_RATE"];
					$igst			= $gst_data["IGST_RATE"];
				}
				$QuotationItem 					= new self;
				$QuotationItem->quotation_id 	= $quotation_id;
				$QuotationItem->requisition_id	= $requisition_id;
				$QuotationItem->item_id 		= $item_id;
				$QuotationItem->temp_item_id 	= $temp_item_id;
				$QuotationItem->name			= $name;
				$QuotationItem->description		= $description;
				$QuotationItem->hsn_code		= $hsn_code;
				$QuotationItem->hsn_code_id		= $hsn_code_id;
				$QuotationItem->qty				= $qty;
				$QuotationItem->rate			= $rate;
				$QuotationItem->uom				= $uom;
				$QuotationItem->cgst			= $cgst;
				$QuotationItem->cgst_amount		= $cgst_amount;
				$QuotationItem->sgst			= $sgst;
				$QuotationItem->sgst_amount		= $sgst_amount;
				$QuotationItem->igst			= $igst;
				$QuotationItem->igst_amount		= $igst_amount;
				$QuotationItem->vat				= $vat;
				$QuotationItem->vat_amount		= $vat_amount;
				$QuotationItem->same_state_flag	= $sameState;
				$QuotationItem->gst_amount		= $gst_amt;
				$QuotationItem->gross_amount	= $gross_amt;
				$QuotationItem->net_amount		= $net_amt;
				$QuotationItem->created_by		= $user_id_data;
				$QuotationItem->updated_by		= $user_id_data;
				
				$gross_amount 		+= $gross_amt;
				$gst_amount 		+= $gst_amt;
				$net_amount 		+= ($gst_amt + $gross_amt);
				if($QuotationItem->save()) {
					$quotation_item_id = $QuotationItem->id;
					TempProducMaster::where('id',$temp_item_id)->update([	'hsn_code' 		=> $hsn_code ,
																			'hsn_code_id' 	=> $hsn_code_id,
																			'cgst'			=> $cgst,
																			'sgst' 			=> $sgst,
																			'igst' 			=> $igst,
																		]);
					QuotationMaster::where('id',$quotation_id)->update(['gross_amount' => $gross_amount, 'gst_amount' => $gst_amount, 'net_amount' => ($net_amount)]);
				}
			}
		}
		return $quotation_item_id;
	}

	/*
	Use 	: Requisition item list
	Date 	: 11 APril 2022
	Author 	: Hasmukhi
	*/
	public static function quotationItemList($request,$quotation_id=0){
		$requisition_id = (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : 0);
		$item_id 		= (isset($request->item_id) && (!empty($request->item_id)) ? $request->item_id : 0);
		$temp_item_id 	= (isset($request->temp_item_id) && (!empty($request->temp_item_id)) ? $request->temp_item_id : 0);
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		// $quotation_id 	= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? $request->quotation_id : $quotation_id);
		$data 	= self::select(
				'quotation_item_detail.*',
				'PM.title as product_title',
				'quotation_item_detail.description as product_description',
				'HCM.hsn_code as quote_hsn_code',
				'CP.para_value as uom_name',
				'PM.rate as product_rate',
				'PM.cgst as product_cgst',
				'PM.sgst as product_sgst',
				'PM.igst as product_igst',
				'PM.vat as product_vat',
				'QM.quotation_no as quotation_no',
				'QM.expiry_date',
				'QM.requisition_id')
		->leftjoin('temp_product_master as PM','PM.id','quotation_item_detail.temp_item_id')
		->leftjoin('quotation_master as QM','QM.id','quotation_item_detail.quotation_id')
		->leftjoin('hsn_code_master as HCM','HCM.id','quotation_item_detail.hsn_code_id')
		->leftjoin('company_parameter as CP','CP.para_id','quotation_item_detail.uom');
		if(!empty($quotation_id)) {
			$data->where("quotation_item_detail.quotation_id",$quotation_id);
		}
		if(!empty($requisition_id)) {
			$data->where('QM.requisition_id',$requisition_id);
		}
		if(!empty($vendor_id)) {
			$data->where('QM.vendor_id',$vendor_id);
		}
		if(!empty($item_id)) {
			$data->where('quotation_item_detail.item_id',$item_id);
		}
		if(!empty($temp_item_id)) {
			$data->where('quotation_item_detail.temp_item_id',$temp_item_id);
		}
		$data 	= $data->get();
		foreach($data as $key => $val) {
			$qty 			= (isset($val->qty) && (!empty($val->qty)) ? $val->qty : 0);
			$quotation_id 	= (isset($val->quotation_id) && (!empty($val->quotation_id)) ? $val->quotation_id : 0);
			$temp_item_id 	= (isset($val->temp_item_id) && (!empty($val->temp_item_id)) ? $val->temp_item_id : 0);
			$item_id 		= (isset($val->item_id) && (!empty($val->item_id)) ? $val->item_id : 0);
			$request->merge([	
				'quotation_id' 	=> $quotation_id,
				'item_id' 		=> $item_id,
				'temp_item_id' 	=> $temp_item_id]);
			
			$quotationIdsArr 	= QuotationMaster::where("requisition_id",$val->requisition_id)->pluck('id')->toArray();
			$OrderdQty 			= VendorPOItem::GetPoItemQtySum($quotationIdsArr,$item_id,$temp_item_id);
			$QuoOrderQty 		= VendorPOItem::GetPoItemQtySum(array($quotation_id),$item_id,$temp_item_id);
			
			$remain_qty 						= ($qty > 0) ? $qty - $OrderdQty : 0;
			$data[$key]['ordered_qty'] 			= $OrderdQty;
			$data[$key]['remain_qty'] 			= $remain_qty;
			$data[$key]['item_flag'] 			= ($remain_qty > 0) && (date('Y-m-d') <= $val->expiry_date ) ? true : false;
			$data[$key]['quotationIdsArr'] 		= $quotationIdsArr;
			$data[$key]['quotation_order_qty'] 	= $QuoOrderQty;
		}
		
		return $data;
	}

	/*
	Use 	: Requisition item list
	Date 	: 11 APril 2022
	Author 	: Hasmukhi
	*/
	public static function quotationItemListById($request,$quotation_id=0){
		$requisition_id = (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : 0);
		$item_id 		= (isset($request->item_id) && (!empty($request->item_id)) ? $request->item_id : 0);
		$temp_item_id 	= (isset($request->temp_item_id) && (!empty($request->temp_item_id)) ? $request->temp_item_id : 0);
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		
		$data 	= self::select('quotation_item_detail.*',
								'PM.title as product_title',
								'quotation_item_detail.description as product_description',
								'HCM.hsn_code as quote_hsn_code',
								'CP.para_value as uom_name',
								'PM.rate as product_rate',
								'PM.cgst as product_cgst',
								'PM.sgst as product_sgst',
								'PM.igst as product_igst',
								'PM.vat as product_vat',
								'QM.quotation_no as quotation_no'
							)
						->leftjoin('temp_product_master as PM','PM.id','quotation_item_detail.temp_item_id')
						->leftjoin('quotation_master as QM','QM.id','quotation_item_detail.quotation_id')
						->leftjoin('hsn_code_master as HCM','HCM.id','quotation_item_detail.hsn_code_id')
						->leftjoin('company_parameter as CP','CP.para_id','quotation_item_detail.uom')
						/*>leftJoin("requisition_item_detail" ,function($SqlQuery) {
							$SqlQuery->on('requisition_item_detail.requisition_id','quotation_item_detail.requisition_id');
							$SqlQuery->where('quotation_item_detail.item_id',"requisition_item_detail.item_id");
						})*/;

		if(!empty($quotation_id)) {
			$data->where("quotation_item_detail.quotation_id",$quotation_id);
		}
		if(!empty($requisition_id)) {
			$data->where('QM.requisition_id',$requisition_id);
		}
		if(!empty($vendor_id)) {
			$data->where('QM.vendor_id',$vendor_id);
		}
		if(!empty($item_id)) {
			$data->where('quotation_item_detail.item_id',$item_id);
		}
		if(!empty($temp_item_id)) {
			$data->where('quotation_item_detail.temp_item_id',$temp_item_id);
		}
		$data 	= $data->first();
		$quotation_id 				= (isset($data->quotation_id) && (!empty($data->quotation_id)) ? $data->quotation_id : 0);
		$quotation_item_detail_id 	= (isset($data->id) && (!empty($data->id)) ? $data->id : 0);
		$temp_item_id 				= (isset($data->temp_item_id) && (!empty($data->temp_item_id)) ? $data->temp_item_id : 0);
		$item_id 					= (isset($data->item_id) && (!empty($data->item_id)) ? $data->item_id : 0);
		return $data;
	}

	/*
	Use 	: Requisition item list
	Date 	: 11 APril 2022
	Author 	: Hasmukhi
	*/
	public static function quotationItemData($request){
		$requisition_id = (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : 0);
		$item_id 		= (isset($request->item_id) && (!empty($request->item_id)) ? $request->item_id : 0);
		$temp_item_id 	= (isset($request->temp_item_id) && (!empty($request->temp_item_id)) ? $request->temp_item_id : 0);
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		$quotation_id 	= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? $request->quotation_id : $quotation_id);
		if(!empty($temp_item_id) && !is_array($temp_item_id)){
			$temp_item_id =  explode(",",$temp_item_id);
		}
		$data 	= self::select('quotation_item_detail.*',
								'PM.title as product_title',
								'quotation_item_detail.description as product_description',
								'HCM.hsn_code as quote_hsn_code',
								'CP.para_value as uom_name',
								'PM.rate as product_rate',
								'PM.cgst as product_cgst',
								'PM.sgst as product_sgst',
								'PM.igst as product_igst',
								'PM.vat as product_vat',
								'QM.quotation_no as quotation_no'
							)
						->leftjoin('temp_product_master as PM','PM.id','quotation_item_detail.temp_item_id')
						->leftjoin('quotation_master as QM','QM.id','quotation_item_detail.quotation_id')
						->leftjoin('hsn_code_master as HCM','HCM.id','quotation_item_detail.hsn_code_id')
						->leftjoin('company_parameter as CP','CP.para_id','quotation_item_detail.uom')
						/*>leftJoin("requisition_item_detail" ,function($SqlQuery) {
							$SqlQuery->on('requisition_item_detail.requisition_id','quotation_item_detail.requisition_id');
							$SqlQuery->where('quotation_item_detail.item_id',"requisition_item_detail.item_id");
						})*/;

		if(!empty($quotation_id)) {
			$data->where("quotation_item_detail.quotation_id",$quotation_id);
		}
		if(!empty($requisition_id)) {
			$data->where('QM.requisition_id',$requisition_id);
		}
		if(!empty($vendor_id)) {
			$data->where('QM.vendor_id',$vendor_id);
		}
		if(!empty($item_id)) {
			$data->where('quotation_item_detail.item_id',$item_id);
		}
		if(!empty($temp_item_id)) {
			$data->where('quotation_item_detail.temp_item_id',$temp_item_id);
		}
		$data 	= $data->get();
		foreach($data as $q_key=>$q_value) {
			$quotation_id 				= (isset($q_value->quotation_id) && (!empty($q_value->quotation_id)) ? $q_value->quotation_id : 0);
			$quotation_item_detail_id 	= (isset($q_value->id) && (!empty($q_value->id)) ? $q_value->id : 0);
			$temp_item_id 				= (isset($q_value->temp_item_id) && (!empty($q_value->temp_item_id)) ? $q_value->temp_item_id : 0);
			$item_id 					= (isset($q_value->item_id) && (!empty($q_value->item_id)) ? $q_value->item_id : 0);
			$data[$q_key]['remain_qty'] 	= ($VendorPOItem > 0) ? false : true;
		}
		return $data;
	}


}