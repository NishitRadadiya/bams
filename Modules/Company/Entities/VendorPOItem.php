<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Modules\Company\Entities\VendorItem;
use Modules\Company\Entities\VendorMaster;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\GstStateCodes;
use Modules\Admin\Entities\StateMaster;
use Modules\Company\Entities\VendorBranches;
use App\Facades\LiveServices;
use App\Models\TempProducMaster;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;
use DataTables;

class VendorPOItem extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'vendor_po_item';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= true;

	/*
	use 	: Vendor PO Item Create
	Author 	: KANAIYALAL CHENVA
	date	: 16-02-2022
	*/
	public static function item_create($request,$po_id=0,$vendor_id=0,$vendor_gst_registerd=0,$rcm_applicable=0)
	{
		$item 				= (isset($request->item) && (!empty($request->item)) ? $request->item : "");
		$branch_id 			= (isset($request->branch_id) && (!empty($request->branch_id)) ? $request->branch_id : 0);
		$vendor_branch_id	= (isset($request->vendor_branch_id) && (!empty($request->vendor_branch_id)) ? $request->vendor_branch_id : 0);
		$user_id 			= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
		$discount_amount	= (isset($request->discount_amount) && (!empty($request->discount_amount)) ? $request->discount_amount : 0);
		$adv_amt			= (isset($request->adv_amt) && (!empty($request->adv_amt)) ? $request->adv_amt : 0);
		$quotation_id		= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? $request->quotation_id : 0);
		$adv_type			= (isset($request->adv_type) && (!empty($request->adv_type)) ? $request->adv_type : 0);
		if(!is_array($item)) {
			$item 			= json_decode($item,true);
		}
		$id 				= 0;
		$final_gross_amt	= 0;
		$final_gst_amt		= 0;
		$final_net_amt		= 0;
		$final_net_amt_adv	= 0;
		$flag 				= false;
		$advance__amt 		= 0;
		$com_state_code 	= CompanyBranch::GetGSTDisplayCodeForBranch($branch_id);
		$ven_state_code 	= VendorBranches::GetGSTDisplayCodeForVendorBranch($vendor_branch_id);
		if(!empty($item) && is_array($item))
		{
			$item_data 		= self::where("po_id",$po_id)->delete();
	 		$gross_amount	= 0;
			$gst_amount		= 0;
			$net_amount		= 0;
			$cgst 			= 0;
			$sgst 			= 0;
			$igst 			= 0;
			$gross_amt		= 0;
			$gst_amt		= 0;
			$net_amt		= 0;
			foreach($item as $key=>$value){
				$item_id			= (isset($value["item_id"]) && (!empty($value["item_id"])) ? $value["item_id"] : 0);
				$hsn_code 			= (isset($value["hsn_code"]) && (!empty($value["hsn_code"])) ? $value["hsn_code"] : 0);
				$qty				= (isset($value["qty"]) && (!empty($value["qty"])) ? (float)$value["qty"] : 0);
				$rate				= (isset($value["rate"]) && (!empty($value["rate"])) ? (float)$value["rate"] : 0);
				if(isset($request->lr_record_id) && !empty($request->lr_record_id) && $request->lr_record_id > 0) {
					$uom = 8002;
				}
				$uom				= (isset($value["uom"]) && (!empty($value["uom"])) ? $value["uom"] : 0);
				$name				= (isset($value["name"]) && (!empty($value["name"])) ? $value["name"] : "");
				$description		= (isset($value["description"]) && (!empty($value["description"])) ? $value["description"] : "");
				$temp_item_id		= (isset($value["temp_item_id"]) && (!empty($value["temp_item_id"])) ? $value["temp_item_id"] : 0);
				$hsn_code_id		= (isset($value["hsn_code_id"]) && (!empty($value["hsn_code_id"])) ? $value["hsn_code_id"] : 0);
				if($hsn_code_id > 0){
					$HsnCodeMaster 		= HsnCodeMaster::find($hsn_code_id);
					$hsn_code_data		= (isset($HsnCodeMaster->hsn_code) && (!empty($HsnCodeMaster->hsn_code)) ? $HsnCodeMaster->hsn_code : 0);
					if(empty($hsn_code)){
						$hsn_code = $hsn_code_data;
					}
				}
				$TempItemData 		= TempProducMaster::where('id',$temp_item_id)->first();	
				$VendorItemCount 	= VendorItem::where('id',$item_id)->count();
				if($quotation_id > 0) {
					$request->merge(['temp_item_id' => $temp_item_id,"quotation_id" => $quotation_id]);					
					$QuotationItemData 	= QuotationItemDetail::quotationItemListById($request);			
					$rate				= (isset($QuotationItemData["rate"]) && (!empty($QuotationItemData["rate"])) ? (float)$QuotationItemData["rate"] : 0);
					$uom				= (isset($QuotationItemData["uom"]) && (!empty($QuotationItemData["uom"])) ? (float)$QuotationItemData["uom"] : 0);
					$description		= (isset($QuotationItemData["product_description"]) && (!empty($QuotationItemData["product_description"])) ? $QuotationItemData["product_description"] : '');
					$hsn_code			= (isset($QuotationItemData["quote_hsn_code"]) && (!empty($QuotationItemData["quote_hsn_code"])) ? $QuotationItemData["quote_hsn_code"] : 0);
					$title 				= (isset($TempItemData->title) && (!empty($TempItemData->title)) ? $TempItemData->title : 0);
					$hsn_code_id		= (isset($QuotationItemData["hsn_code_id"]) && (!empty($QuotationItemData["hsn_code_id"])) ? $QuotationItemData["hsn_code_id"] : 0);
					$request->merge(['title'=>$title,'hsn_code_id'=>$hsn_code_id,'hsn_code'=>$hsn_code]);
					if(empty($VendorItemCount) && $VendorItemCount == 0){
						$item_id = VendorItem::StoreItem($request);
					}
					if(!empty($vendor_gst_registerd) && $vendor_gst_registerd == 1){
						if($com_state_code == $ven_state_code){
							$cgst 		= (isset($QuotationItemData['cgst']) && (!empty($QuotationItemData['cgst'])) ? (float)$QuotationItemData['cgst'] : 0);
							$sgst 		= (isset($QuotationItemData['sgst']) && (!empty($QuotationItemData['sgst'])) ? (float)$QuotationItemData['sgst'] : 0);
						} else {
							$igst 		= (isset($QuotationItemData['igst']) && (!empty($QuotationItemData['igst'])) ? (float)$QuotationItemData['igst'] : 0);
						}
					}
				} else {
					$request->merge(['title'=>$name,'hsn_code_id'=>$hsn_code_id,'hsn_code'=>$hsn_code]);
					if(empty($VendorItemCount) && $VendorItemCount == 0){
						$item_id = VendorItem::StoreItem($request);
					}
					if(!empty($vendor_gst_registerd) && $vendor_gst_registerd == 1){
						if($com_state_code == $ven_state_code){
							$cgst 		= (isset($value['cgst']) && (!empty($value['cgst'])) ? (float)$value['cgst'] : 0);
							$sgst 		= (isset($value['sgst']) && (!empty($value['sgst'])) ? (float)$value['sgst'] : 0);
						} else {
							$igst 		= (isset($value['igst']) && (!empty($value['igst'])) ? (float)$value['igst'] : 0);
						}
					}
				}
				/** IF RCM IS APPLICABLE REMOVE GST PERCENTAGE @SINCE 2022-12-05 By Kalpak Prajapati */
				if ($rcm_applicable == 1) {
					$sgst = 0;
					$cgst = 0;
					$igst = 0;
				}
				/** IF RCM IS APPLICABLE REMOVE GST PERCENTAGE @SINCE 2022-12-05 By Kalpak Prajapati */
				$VendorItem 	= VendorItem::where('id',$item_id)->first();
				$cgst_amount	= 0;
				$sgst_amount	= 0;
				$igst_amount	= 0;
				$sameState 		= ($com_state_code == $ven_state_code) ? true : false;
				$gst_data 		= [];
				$gst_data 		= GetGSTCalculation($qty,$rate,$sgst,$cgst,$igst,$sameState);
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
				$VendorPOItem 					= new self;
				$VendorPOItem->po_id    		= $po_id;
				$VendorPOItem->hsn_code_id 		= $hsn_code_id;
				$VendorPOItem->hsn_code 		= $hsn_code;
				$VendorPOItem->item_id 			= $item_id;
				$VendorPOItem->temp_item_id 	= $temp_item_id;
				$VendorPOItem->description 		= $description;
				$VendorPOItem->qty 				= $qty;
				$VendorPOItem->rate 			= $rate;
				$VendorPOItem->uom 				= $uom;
				$VendorPOItem->cgst 			= $cgst;
				$VendorPOItem->cgst_amount 		= $cgst_amount;
				$VendorPOItem->sgst 			= $sgst;
				$VendorPOItem->sgst_amount 		= $sgst_amount;
				$VendorPOItem->igst 			= $igst;
				$VendorPOItem->igst_amount 		= $igst_amount;
				$VendorPOItem->same_state_flag	= $sameState;
				$VendorPOItem->gross_amount 	= $gross_amt;
				$VendorPOItem->gst_amount 		= $gst_amt;
				$VendorPOItem->net_amount 		= $net_amt;
				$VendorPOItem->created_by		= $user_id;
				$VendorPOItem->updated_by		= $user_id;
				$VendorPOItem->save();
				$id 							= $VendorPOItem->id;
				$VendorItemApproveData 			= VendorItem::where('id',$item_id)->where('is_approve',IS_APPROVE)->count();
				if($VendorItemApproveData > 0){
					$flag = true;
				}
				$gross_amount 	+= $gross_amt;
				$gst_amount 	+= $gst_amt;
				$net_amount 	+= $net_amt;
			}
			$final_net_amt 		= ($net_amount-$discount_amount);
			$final_net_amt_adv 	= $final_net_amt - $adv_amt;
			if($adv_type == PERCENTAGE_PARAMETER) {
				$advance__amt 	= round((float)($gross_amount * $adv_amt) /100 ,2);
			} else if($adv_type == AMOUNT_PARAMETER) {
				$advance__amt 	= $adv_amt;
			}
			VendorPO::where('id',$po_id)->update(['gross_amount'=>$gross_amount,'gst_amount'=>$gst_amount,'net_amount'=>$final_net_amt,'advance_amount'=>$advance__amt]);
		}
		return $id;
	}

	/*
	use 	: Amend Item in PO
	Author 	: Arun Baghel
	date	: 20-09-2022
	*/
	public static function item_amend($request,$po_id=0,$vendor_id=0,$vendor_gst_registerd=0)
	{
		$VendorPO 			= VendorPO::find($po_id);
		if (empty($VendorPO)) return false;
		$RCM_APPLICABLE 	= $VendorPO->rcm_applicable;
		$item 				= (isset($request->item) && (!empty($request->item)) ? $request->item : "");
		$branch_id 			= (isset($request->branch_id) && (!empty($request->branch_id)) ? $request->branch_id : 0);
		$vendor_branch_id	= (isset($request->vendor_branch_id) && (!empty($request->vendor_branch_id)) ? $request->vendor_branch_id : 0);
		$user_id 			= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
		$user_type 			= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$adv_type			= (isset($request->adv_type) && (!empty($request->adv_type)) ? $request->adv_type : 0);
		$adv_amt			= (isset($request->adv_amt) && (!empty($request->adv_amt)) ? $request->adv_amt : 0);
		$discount_amount	= (isset($request->discount_amount) && (!empty($request->discount_amount)) ? $request->discount_amount : 0);
		$terms_condition	= (isset($request->terms_condition) && (!empty($request->terms_condition)) ? $request->terms_condition : '');
		$amendeditFlag		= (isset($request->amendeditFlag) && (!empty($request->amendeditFlag)) ? $request->amendeditFlag : 0);
		if(!is_array($item)) {
			$item 			= json_decode($item,true);
		}
		$final_gross_amt	= 0;
		$final_gst_amt		= 0;
		$final_net_amt		= 0;
		$final_net_amt_adv	= 0;
		$flag 				= false;
		$advance__amt 		= 0;
		$com_state_code 	= CompanyBranch::GetGSTDisplayCodeForBranch($branch_id);
		$ven_state_code 	= VendorBranches::GetGSTDisplayCodeForVendorBranch($vendor_branch_id);
		if(!empty($item) && is_array($item))
		{
			$poAmendId 		= 0;
			if (empty($amendeditFlag)) {
				$poItemAmend 					= new PoItemAmend();
				$poItemAmend->po_id 			= $po_id;
				$poItemAmend->number_of_item 	= count($item);
				$poItemAmend->created_at 		= date('Y-m-d H:i:s');
				$poItemAmend->created_by 		= $user_id;
				$poItemAmend->updated_at 		= date('Y-m-d H:i:s');	
				if($poItemAmend->save()) {
					$poAmendId =  $poItemAmend->id;
				}
			} else {
				$poAmendId 	= PoItemAmend::where('po_id',$po_id)->value('id');
			}
	 		$gross_amount	= 0;
			$gst_amount		= 0;
			$net_amount		= 0;
			$cgst 			= 0;
			$sgst 			= 0;
			$igst 			= 0;
			$gross_amt		= 0;
			$gst_amt		= 0;
			$net_amt		= 0;
			$po_item_list 	= self::where('po_id',$po_id)->where('amend_flag',0)->get();
			foreach ($po_item_list as $po_item) {
				$gross_amount 	+= $po_item->gross_amount;
				$gst_amount 	+= $po_item->gst_amount;
				$net_amount 	+= $po_item->net_amount;
			}
			foreach($item as $key=>$value) {
				$id					= (isset($value["id"]) && (!empty($value["id"])) ? $value["id"] : 0);
				$item_id			= (isset($value["item_id"]) && (!empty($value["item_id"])) ? $value["item_id"] : 0);
				$hsn_code 			= (isset($value["hsn_code"]) && (!empty($value["hsn_code"])) ? $value["hsn_code"] : 0);
				$qty				= (isset($value["qty"]) && (!empty($value["qty"])) ? (float)$value["qty"] : 0);
				$rate				= (isset($value["rate"]) && (!empty($value["rate"])) ? (float)$value["rate"] : 0);
				$uom				= (isset($value["uom"]) && (!empty($value["uom"])) ? $value["uom"] : 0);
				$name				= (isset($value["name"]) && (!empty($value["name"])) ? $value["name"] : "");
				$description		= (isset($value["description"]) && (!empty($value["description"])) ? $value["description"] : "");
				$temp_item_id		= (isset($value["temp_item_id"]) && (!empty($value["temp_item_id"])) ? $value["temp_item_id"] : 0);
				$hsn_code_id		= (isset($value["hsn_code_id"]) && (!empty($value["hsn_code_id"])) ? $value["hsn_code_id"] : 0);
				if($hsn_code_id > 0) {
					$HsnCodeMaster 	= HsnCodeMaster::find($hsn_code_id);
					$hsn_code_data	= (isset($HsnCodeMaster->hsn_code) && (!empty($HsnCodeMaster->hsn_code)) ? $HsnCodeMaster->hsn_code : 0);
					if(empty($hsn_code)) {
						$hsn_code = $hsn_code_data;
					}
				}
				$TempItemData 		= TempProducMaster::where('id',$temp_item_id)->first();	
				$VendorItemCount 	= VendorItem::where('id',$item_id)->count();
				if(empty($VendorItemCount) && $VendorItemCount == 0){
					$request->merge([	'title' 		=> $name,
										'hsn_code_id'	=> $hsn_code_id,
										'hsn_code' 		=> $hsn_code
									]);
					$item_id = VendorItem::StoreItem($request);
				}
				if(!empty($vendor_gst_registerd) && $vendor_gst_registerd == 1){
					if($com_state_code == $ven_state_code){
						$cgst 		= (isset($value['cgst']) && (!empty($value['cgst'])) ? (float)$value['cgst'] : 0);
						$sgst 		= (isset($value['sgst']) && (!empty($value['sgst'])) ? (float)$value['sgst'] : 0);
					} else {
						$igst 		= (isset($value['igst']) && (!empty($value['igst'])) ? (float)$value['igst'] : 0);
					}
				}
				/** IF RCM IS APPLICABLE REMOVE GST PERCENTAGE @SINCE 2022-12-05 By Kalpak Prajapati */
				if ($RCM_APPLICABLE == 1) {
					$sgst = 0;
					$cgst = 0;
					$igst = 0;
				}
				/** IF RCM IS APPLICABLE REMOVE GST PERCENTAGE @SINCE 2022-12-05 By Kalpak Prajapati */
				$VendorItem 	= VendorItem::where('id',$item_id)->first();
				$cgst_amount	= 0;
				$sgst_amount	= 0;
				$igst_amount	= 0;
				$sameState 		= ($com_state_code == $ven_state_code) ? true : false;
				$gst_data 		= [];
				$gst_data 		= GetGSTCalculation($qty,$rate,$sgst,$cgst,$igst,$sameState);
				if(!empty($gst_data)) {
					$gross_amt 	= $gst_data["TOTAL_GR_AMT"];
					$gst_amt 	= $gst_data["TOTAL_GST_AMT"];
					$net_amt 	= $gst_data["TOTAL_NET_AMT"];
					$cgst_amount= $gst_data["CGST_AMT"];
					$sgst_amount= $gst_data["SGST_AMT"];
					$igst_amount= $gst_data["IGST_AMT"];
					$cgst		= $gst_data["CGST_RATE"];
					$sgst		= $gst_data["SGST_RATE"];
					$igst		= $gst_data["IGST_RATE"];
				}	
				if(!empty($id)) {
					$VendorPOItem 			= self::find($id);
				} else {
					$VendorPOItem 			= new self;
				}		
				$VendorPOItem->po_id    	= $po_id;
				$VendorPOItem->amemded_id   = $poAmendId;
				$VendorPOItem->hsn_code_id 	= $hsn_code_id;
				$VendorPOItem->hsn_code 	= $hsn_code;
				$VendorPOItem->item_id 		= $item_id;
				$VendorPOItem->temp_item_id = $temp_item_id;
				$VendorPOItem->description 	= $description;
				$VendorPOItem->qty 			= $qty;
				$VendorPOItem->rate 		= $rate;
				$VendorPOItem->uom 			= $uom;
				$VendorPOItem->cgst 		= $cgst;
				$VendorPOItem->cgst_amount 	= $cgst_amount;
				$VendorPOItem->sgst 		= $sgst;
				$VendorPOItem->sgst_amount 	= $sgst_amount;
				$VendorPOItem->igst 		= $igst;
				$VendorPOItem->igst_amount 	= $igst_amount;
				$VendorPOItem->same_state_flag= $sameState;
				$VendorPOItem->amend_flag	= 1;
				$VendorPOItem->gross_amount = $gross_amt;
				$VendorPOItem->gst_amount 	= $gst_amt;
				$VendorPOItem->net_amount 	= $net_amt;
				$VendorPOItem->created_by	= $user_id;
				$VendorPOItem->updated_by	= $user_id;
				$VendorPOItem->save();
				
				$VendorItemApproveData 		= VendorItem::where('id',$item_id)->where('is_approve',IS_APPROVE)->count();
				if($VendorItemApproveData > 0){
					$flag 					= true;
				}
				$gross_amount 	+= $gross_amt;
				$gst_amount 	+= $gst_amt;
				$net_amount 	+= $net_amt;
			}
			$final_net_amt 		= ($net_amount-$discount_amount);
			$final_net_amt_adv 	= $final_net_amt-$adv_amt;
			VendorPO::where('id',$po_id)->update([	'gross_amount' 		=> $gross_amount,
													'gst_amount' 		=> $gst_amount,
													'net_amount' 		=> $final_net_amt,
													'terms_condition'	=> $terms_condition,
													'is_checked' 		=> 0,
													'checked_by' 		=> 0,
													'checked_at' 		=> NULL,
													'is_verify' 		=> 0,
													'verify_by' 		=> 0,
													'verify_by_type' 	=> 0,
													'verify_at' 		=> null,
													'is_ho_approve' 	=> 0,
													'ho_approve_by' 	=> 0,
													'ho_approve_at' 	=> NULL,
													'is_approve' 		=> 0,
													'approved_by' 		=> 0,
													'approve_by_type' 	=> 0,
													'approved_at' 		=> NULL,
													'remark' 			=> '',
													'is_capex_approve' 	=> 0,
													'capex_approved_by' => 0,
													'capex_approved_at' => NULL,
													'capex_remark' 		=> '',
													'status' 			=> 0,
													'is_completed' 		=> 0]);
			if (!empty($po_id)) {
				UserActivityMatrixMaster::where('record_id',$po_id)->where('record_type',1)->delete();
				UserActivityMatrixMaster::AddPODetailsInActivity($po_id);
			}
			$PushData 			= UserPriceMatrix::GetBotttomToTopLevelUser($user_id);
			$user_name_data		= UserNameByUserType($user_type);
			if(!empty($PushData)){
				foreach($PushData as $key => $value){
					if($value != $user_id){
						$title 					= trans('message.PO_AMEND_TITLE',['NO' => $VendorPO->po_number]);
						$message 				= trans('message.PO_AMEND_MESSAGE',['NO' => $VendorPO->po_number, 'NAME' => $user_name_data]);
						$notification_action_id = (new PushNotificationAction)->actionPOApprove;
						$customeData 			= array("id" => $po_id,"status"=>(int)$notification_action_id);
						PushNotification::sendPushNotificationToUser($user_id,$value,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$po_id,$notification_action_id,"vendor_po",$title,$message,$customeData);
					}
				}
			}
		}
	}

	/*
	Use 	: po item data by quotation id
	Date 	: 02 March 2022
	Author 	: Hasmukhi
	*/
	public static function poItemDetail($request,$itemCount=false)
	{
		$quotation_id 	= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? $request->quotation_id : 0);
		$quotation_ids 	= (isset($request->quotation_ids) && (!empty($request->quotation_ids)) ? $request->quotation_ids : 0);
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		$item_id 		= (isset($request->item_id) && (!empty($request->item_id)) ? $request->item_id : 0);
		$temp_item_id 	= (isset($request->temp_item_id) && (!empty($request->temp_item_id)) ? $request->temp_item_id : 0);
		$vendor_po_item = VendorPOItem::select(DB::raw("count(vendor_po_item.item_id) as item_count"))
							->leftjoin('product_master as PM','PM.id','vendor_po_item.item_id')
							->leftjoin('vendor_po as VP','VP.id','vendor_po_item.po_id');
		if(!empty($quotation_id)) {
			$vendor_po_item->where('VP.quotation_id',$quotation_id);	
		}
		if(!$itemCount) {
			if(!empty($item_id)) {
				$vendor_po_item->where('vendor_po_item.item_id',$item_id);
			}
			if(!empty($temp_item_id)) {
				$vendor_po_item->where('vendor_po_item.temp_item_id',$temp_item_id);
			}
		}
		$vendor_po_item = $vendor_po_item->first();
		$item_count 	= (isset($vendor_po_item->item_count) && (!empty($vendor_po_item->item_count)) ? $vendor_po_item->item_count : 0);
		return $item_count;
	}

	/*
	Use 	: po item request
	Date 	: 02 March 2022
	Author 	: Hasmukhi
	*/
	public static function poItemRequest($request,$item_data=""){
		$title 		= (isset($item_data->title) && (!empty($item_data->title)) ? (float)$item_data->title : 0);
		$hsn_code 	= (isset($item_data->hsn_code) && (!empty($item_data->hsn_code)) ? (float)$item_data->hsn_code : 0);
		$hsn_code_id= (isset($item_data->hsn_code_id) && (!empty($item_data->hsn_code_id)) ? (float)$item_data->hsn_code_id : 0);
		$request->request->add([	'title' 		=> $title,
									'hsn_code_id'	=> $hsn_code_id,
									'hsn_code' 		=> $hsn_code
							]);
		return $request;
	}

	/*
	Use 	: po item request
	Date 	: 02 March 2022
	Author 	: Hasmukhi
	*/
	public static function poItemDetailCount($quotation_ids,$item_id=0,$temp_item_id=0)
	{
		$vendor_po_item = VendorPOItem::select(DB::raw("count(vendor_po_item.item_id) as item_count"))
							->leftjoin('product_master as PM','PM.id','vendor_po_item.item_id')
							->leftjoin('vendor_po as VP','VP.id','vendor_po_item.po_id')
							->whereIn('VP.quotation_id',$quotation_ids);
		
		if(!empty($item_id)) {
			$vendor_po_item->where('vendor_po_item.item_id',$item_id);
		}
		if(!empty($temp_item_id)) {
			$vendor_po_item->where('vendor_po_item.temp_item_id',$temp_item_id);
		}
		$vendor_po_item = $vendor_po_item->first();
		$item_count 	= (isset($vendor_po_item->item_count) && (!empty($vendor_po_item->item_count)) ? $vendor_po_item->item_count : 0);
		return $item_count;
	}

	/*
	Use 	: po item request
	Date 	: 22 July 2022
	Author 	: Arun
	*/
	public static function checkPoItemDetail($quotation_ids,$item_id=0,$temp_item_id=0)
	{
		$vendor_po_item = VendorPOItem::select(DB::raw("count(vendor_po_item.item_id) as item_count"),"VP.quotation_id","vendor_po_item.item_id","vendor_po_item.temp_item_id")
							->leftjoin('product_master as PM','PM.id','vendor_po_item.item_id')
							->join('vendor_po as VP','VP.id','vendor_po_item.po_id')
							->whereIn('VP.quotation_id',$quotation_ids);
		
		if(!empty($item_id)) {
			$vendor_po_item->where('vendor_po_item.item_id',$item_id);
		}
		if(!empty($temp_item_id)) {
			$vendor_po_item->where('vendor_po_item.temp_item_id',$temp_item_id);
		}
		$vendor_po_item = $vendor_po_item->first();
		$item_count 	= (isset($vendor_po_item->item_count) && (!empty($vendor_po_item->item_count)) ? $vendor_po_item->item_count : 0);
		return $item_count;
		return $vendor_po_item;
	}

	/*
	Use 	: PO ITEM QTY SUM 
	Date 	: 01 Auguest 2022
	Author 	: Axay Shah
	*/
	public static function GetPoItemQtySum($quotation_ids,$item_id=0,$temp_item_id=0)
	{
		$SQL = "";
		if(!empty($item_id)) {
			$SQL .= " AND VPI.item_id= $item_id";
		}
		if(!empty($temp_item_id)) {
			$SQL .= " AND VPI.temp_item_id= $temp_item_id";
		}
		
		if(is_array($quotation_ids) && !empty($quotation_ids)){
			$quotation_ids = implode(",",$quotation_ids);
		}else{
			$quotation_ids = 0;
		}
		$SQL .= " AND VP.quotation_id IN ($quotation_ids)";
		
		$SQL_QUERY = "SELECT SUM(VPI.qty) AS QTY FROM vendor_po_item VPI INNER JOIN vendor_po VP ON VPI.po_id = VP.id WHERE VP.is_approve NOT IN (".PO_REJECTED_STATUS.") AND VP.status NOT IN (".PO_REJECTED_STATUS.") AND VP.po_accepted NOT IN (".PO_REJECTED_STATUS.") $SQL";
		$SQL_DATA 	= \DB::select($SQL_QUERY);
		$qty 		= (isset($SQL_DATA[0]->QTY) && $SQL_DATA[0]->QTY > 0) ? $SQL_DATA[0]->QTY : 0;
		return $qty;
	}
	/*
	Use 	: PO ITEM QTY SUM 
	Date 	: 01 Auguest 2022
	Author 	: Axay Shah
	*/
	public static function GetPOItem($quotation_ids,$item_id=0,$temp_item_id=0)
	{
		$vendor_po_item = VendorPOItem::join('vendor_po as VP','VP.id','vendor_po_item.po_id')
		->whereIn('VP.quotation_id',$quotation_ids)
		->where("status","!=",PO_REJECTED_STATUS);
		if(!empty($item_id)) {
			$vendor_po_item->where('vendor_po_item.item_id',$item_id);
		}
		if(!empty($temp_item_id)) {
			$vendor_po_item->where('vendor_po_item.temp_item_id',$temp_item_id);
		}
		$qty = $vendor_po_item->groupBy("vendor_po_item.po_id")->sum('vendor_po_item.qty');
		return $qty;
	}

	/*
	Use 	: get count poItem for Same Item Exist
	Date 	: 03 Feb 2023
	Author 	: Arun
	*/
	public static function getExistItemCount($request)
	{
		$po_id 				= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
		$web 				= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$itemArray 			= (isset($request->itemArray) && (!empty($request->itemArray)) ? $request->itemArray : array());
		$vendor_id 			= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		$company_branch_id 	= (isset($request->company_branch_id) && (!empty($request->company_branch_id)) ? $request->company_branch_id : 0);
		$user_type 			= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		if(!is_array($itemArray)) {
			$itemArray = json_decode($itemArray,true);
		}
		if(!empty($po_id) && $po_id > 0){
			$item_check		= self::leftjoin('vendor_po as VP','VP.id','vendor_po_item.po_id')
								->whereIn('vendor_po_item.item_id',$itemArray)
								->where('vendor_po_item.po_id','!=',$po_id)
								->where('VP.shipping_address_id',$company_branch_id)
								->where('VP.vendor_id',$vendor_id)
								->where('VP.status','!=',2)
								->where('VP.is_completed','!=',1)
								->where('VP.is_close','!=',1);
			$item_count 	= $item_check->count();
			$poData 		= $item_check->select('VP.id','VP.po_number')->groupBy("VP.id")->get();
		} else {
			$item_check		= self::leftjoin('vendor_po as VP','VP.id','vendor_po_item.po_id')
								->whereIn('vendor_po_item.item_id',$itemArray)
								->where('VP.shipping_address_id',$company_branch_id)
								->where('VP.vendor_id',$vendor_id)
								->where('VP.status','!=',2)
								->where('VP.is_completed','!=',1)
								->where('VP.is_close','!=',1);
			$item_count 	= $item_check->count();
			$poData 		= $item_check->select('VP.id','VP.po_number')->groupBy("VP.id")->get();
		}
		if($web == 1){
			if($item_count > 0){
				foreach($poData as $key => $value){
					$routeName = ($user_type == COMPANY_USER_TYPE) ? route("company.po.index")."?notification=".encode($value->id) : route("vendor.po.index")."?notification=".encode($value->id);
					$po_no_array[] = "<a title='View Invoice Details' href=".$routeName." target='_blank' data-toggle='tooltip' class='text-primary view-details text-sm p-1'><b class='text-sm'>".$value->po_number."</b></a>";
				}
				$poData = implode(" ",$po_no_array);
			}
		}
		return array('count' => $item_count, 'data' => $poData, 'msg' => trans('message.PO_ITEM_SAME'));
	}

	/*
	Use 	: Vendor PO Item Query
	Date	: 17/10/2023
	Author 	: Hardik
	*/
	public static function vendor_po_item_query($request,$user_type=0,$user_id=0,$count=0)
	{
		$vendor_name 			= (isset($request->vendor_name) && (!empty($request->vendor_name)) ? $request->vendor_name : 0);
		$hsn_code 				= (isset($request->hsn_code) && (!empty($request->hsn_code)) ? $request->hsn_code : 0);
		$title 					= (isset($request->title) && (!empty($request->title)) ? $request->title : 0);
		$start_date 			= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : '';
		$end_date 				= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : '';
		$po_number 				= (isset($request->po_number) && (!empty($request->po_number)) ? $request->po_number : 0);
		$is_open_po				= $request->is_open_po?? "";  /**Modified/Fixed By Jaimin @since 11-02-2025 */
		$labour_contractor_po	= $request->labour_contractor_po?? ""; /**Modified/Fixed By Jaimin @since 11-02-2025 */
		$cost_type 				= (isset($request->cost_type) && (!empty($request->cost_type)) ? $request->cost_type : 0);
		$status 				= (isset($request->status) && $request->status!='') ?  $request->status : "";
		$branch_id 				= (isset($request->branch_id) && $request->branch_id!='') ?  $request->branch_id : "";
		$currentMonth  			= date('m');
		$currentYear  			= date('Y');
		$table  				= new VendorPOItem();
		$self   				= $table->getTable();
		if ($count) {
			$query 	= self::select(	"$self.id as ItemID");
		} else {
			$query 	= self::select(	'VM.name as Vendor_Name','VM.vendor_code','VB.address as vendor_address','VP.po_date as PO_Date','VP.po_number as PO_Number','VP.po_expiry as PO_Expiry',DB::raw("IF(VP.is_open_po = 1, 'Yes', 'No') as Open_PO"),
									DB::raw("IF(VP.labour_contractor_po = 1, 'Yes', 'No') as Labour_Contractor_PO"),
									'CP.para_value','PM.title','PM.description',"$self.hsn_code",
									'UOM_TBL.para_value as uom',"$self.qty","$self.rate",
									"$self.cgst","$self.sgst","$self.igst",
									"$self.cgst_amount","$self.sgst_amount","$self.igst_amount",
									"$self.gross_amount","$self.gst_amount","$self.net_amount","VP.branch_id",
									DB::raw("branch.ho_name as BranchName"),
									DB::raw("(
											CASE
												WHEN (VP.status = 1) THEN 'Approved'
												WHEN (VP.status = 2) THEN 'Rejected'
												WHEN (VP.status = 3) THEN 'Closed'
												WHEN (VP.status = 4) THEN 'Checked'
											 	WHEN (VP.status = 5) THEN 'Verify'
											 	WHEN (VP.status = 6) THEN 'Capex Approval'
										 	ELSE 'Pending'
										END) AS Status"),
									);
		}
		$query 	= $query->leftJoin('vendor_po as VP',"$self.po_id","VP.id")
						->leftJoin('vendor_branches as VB','VP.vendor_branch_id',"VB.id")
						->leftJoin('company_parameter as CP','VP.cost_type',"CP.para_id")
						->leftJoin('company_parameter as UOM_TBL',"$self.uom","UOM_TBL.para_id")
						->leftJoin('product_master as PM',"$self.item_id",'PM.id')
						->leftJoin("vendor_master as VM","VP.vendor_id","=","VM.id")
						->rightJoin("company_user","company_user.companyuserid","=","VP.created_by")
						->leftjoin('company_user_branch_map', function($join) {
   							$join->on('company_user_branch_map.company_user_id', '=', 'company_user.companyuserid')
   								->on('company_user_branch_map.is_default', '=',DB::raw("1"));
						})
						->rightJoin("company_branches as branch","branch.id","=","VP.branch_id")
						->leftjoin("company_branches","company_branches.id","=","company_user_branch_map.branch_id");
		if (!empty($vendor_name)) {
			$query->where(DB::raw("VM.name"),"LIKE","%".$vendor_name."%");
		}
		/**Added By Jaimin To fileter records based on branch @since 11-02-2025 */
		if (!empty($branch_id)) {
			$query->where("VP.branch_id",$branch_id);
		}
		/**End */
		if (!empty($hsn_code)) {
			$query->where(DB::raw("$self.hsn_code"),$hsn_code);
		}
		if (!empty($title)) {
			$query->where(DB::raw("PM.title"),"LIKE","%".$title."%");
		}
		if (!empty($po_number)) {
			$query->where(DB::raw("VP.po_number"),$po_number);
		}
		if ($is_open_po !== "") {
			$query->where(DB::raw("VP.is_open_po"),intval($is_open_po));
		}
		if ($labour_contractor_po != "") {
			$query->where(DB::raw("VP.labour_contractor_po"),intval($labour_contractor_po));
		}
		if(!empty($cost_type)) {
			if($cost_type != ALL_PARAMETER) {
				$query->where(DB::raw("VP.cost_type"), $cost_type);
			}
		}
		if (!empty($start_date) && !empty($end_date)) {
			$query->whereBetween("VP.po_date", [$start_date." 00:00:00", $end_date." 23:59:59"]);
		} elseif (!empty($start_date)) {
			$query->whereBetween("VP.po_date", [$start_date." 00:00:00", $start_date." 23:59:59"]);
		} elseif (!empty($end_date)) {
			$query->whereBetween("VP.po_date", [$end_date." 00:00:00", $end_date." 23:59:59"]);
		} else {
			$query->where(DB::raw('DATE_FORMAT(VP.po_date,"%m")'),'=',$currentMonth)
					->where(DB::raw('DATE_FORMAT(VP.po_date,"%Y")'),'=',$currentYear);
		}
		if($status!='') {
			$query->where(DB::raw("VP.status"), '=', $status);
		}
		return $query;
	}

	/*
	Use 	: Vendor PO Item Report Data
	Date	: 16/10/2023
	Author 	: Hardik
	*/
	public static function vendor_po_item_query_list($request,$user_type=0,$user_id=0,$count=0)
	{
		$data 					= [];
		$vendor_id 				= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
		$web 					= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$data 					= self::vendor_po_item_query($request,$user_type,$user_id,$count);
		// dd(LiveServices::toSqlWithBinding($data));
		$result 		= [];
		if(isset($count) && $count == 1) {
			$result = $data->count();
		} else {
			$start 		= ($request->start) ? $request->start : 0;
			$length 	= ($request->length) ? $request->length : 10;
			if(isset($request->export) && $request->export == 1){
				$length = $data->count();
			}
			if($web) {
				$data 	= $data->skip($start)->take($length)->get();
			} else {
				$limit 	= (isset($request->export) && (!empty($request->export)) ? $data->count() : $limit);
				$data 	= $data->paginate($limit);
			}
			$result = $data;
		}
		return $result;
	}

	/*
	Use 	: Get Vendor Item Wise PO Report
	Date 	: 16/10/23
	Author 	: Hardik
	*/
	public static function POItemReportListWeb($request,$user_type,$user_id)
	{
		$data 			= self::vendor_po_item_query_list($request,$user_type,$user_id);
		$totalRecord 	= self::vendor_po_item_query_list($request,$user_type,$user_id,1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with(["recordsTotal" => $totalRecord,"recordsFiltered" => $totalRecord])
			->addIndexColumn()
			->editColumn('Status',function($row) {
				$status_name 		= "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
				if (isset($row['Status']) && ($row['Status'] == 'Approved')) {
					$status_name  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Approved'>A</span>";
				} else if(isset($row['Status']) && ($row['Status'] == 'Rejected')) {
					$status_name  	= "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Rejected'>R</span>";
				} else if(isset($row['Status']) && ($row['Status'] == 'Closed')) {
					$status_name  	= "<span class='badge badge-glow bg-dark' data-toggle='tooltip' title='Closed'>C</span>";
				} else if(isset($row['Status']) && ($row['Status'] == 'Checked')) {
					$status_name  	= "<span class='badge badge-glow bg-info' data-toggle='tooltip' title='Checked'>CK</span>";
				} else if(isset($row['Status']) && ($row['Status'] == 'Verify')) {
					$status_name  	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Verified'>V</span>";
				} else if(isset($row['Status']) && ($row['Status'] == 'Capex Approval')) {
					$status_name  	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Capex Approve Pending'>Capex Approve Pending</span>";
				}
				return $status_name;
			})
			->editColumn('Open_PO',function($row) {
				if($row['Open_PO'] == 'Yes'){
					return "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='YES'>YES</span>";
				} else {
					return "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='NO'>NO</span>";
				}
			})
			->editColumn('Labour_Contractor_PO',function($row) {
				if($row['Labour_Contractor_PO'] == 'Yes'){
					return "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='YES'>YES</span>";
				} else {
					return "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='NO'>NO</span>";
				}
			})
			->editColumn('para_value',function($row) {
				$cost_type = "-";
				if (isset($row['para_value']) && ($row['para_value'] == 'CAPEX')) {
					$cost_type  = "<span class='badge badge-glow bg-primary bg-darken-2' data-toggle='tooltip' title='Capex'>Cex.</span>";
				} else if($row['para_value'] == 'OPEX') {
					$cost_type  = "<span class='badge badge-glow bg-info bg-lighten-2' data-toggle='tooltip' title='Opex'>Oex.</span>";
				}
				return $cost_type;
			})
			->rawColumns(['Status','Open_PO','para_value','Labour_Contractor_PO'])
			->make(true);
	}
}