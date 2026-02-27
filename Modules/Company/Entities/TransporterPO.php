<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Modules\Company\Entities\VendorPOItem;
use Modules\Company\Entities\VendorPODocument;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\VendorMaster;
use Modules\Admin\Entities\StateMaster;
use Modules\Company\Entities\CompanyLog;
use Modules\Company\Entities\UserPriceMatrix;
use Modules\Company\Entities\VendorItem;
use Modules\Company\Entities\HsnCodeMaster;
use Modules\Company\Entities\EprToBamsRequestLog;
use Modules\Company\Entities\UserActivityMatrixMaster;
use App\Models\MasterCodes;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use App\Models\SendSMSAction;
use App\Models\MediaMaster;
use App\Classes\SendSMS;
use App\Models\VendorPOQueryGenerateMaster;
use DataTables;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class TransporterPO extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'vendor_po';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= true;

	/*
	use 	: USE to generate PO From LR and EPR Both
	Author 	: Arun
	date	: 13-10-2022
	*/
	public static function po_create($request,$vendor_id=0,$po_id=0)
	{
		DB::beginTransaction();
		try {
			$VendorPO 		= new self;
			if(!empty($po_id)) {
				$VendorPO 	= self::find($po_id);
			}
			$quotation_id 			= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? $request->quotation_id : 0);
			$rcm_applicable 		= (isset($request->rcm_applicable) && (!empty($request->rcm_applicable)) ? $request->rcm_applicable : 0);
			$requisition_id 		= ((!empty($quotation_id)) ? QuotationMaster::where('id',$quotation_id)->value('requisition_id') : 0);
			$vendor_id 				= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$vendor_branch_id		= (isset($request->vendor_branch_id) && (!empty($request->vendor_branch_id)) ? $request->vendor_branch_id : 0);
			$branch_type 			= (isset($request->branch_type) && (!empty($request->branch_type)) ? $request->branch_type : 0);
			$user_type 				= COMPANY_USER_TYPE;
			$discount_amount		= (isset($request->discount_amount) && (!empty($request->discount_amount)) ? $request->discount_amount : 0);
			$cost_type				= (isset($request->cost_type) && (!empty($request->cost_type)) ? $request->cost_type : 0);
			$cost_type				= OPEX_PARAMETER;
			$adv_type				= (isset($request->adv_type) && (!empty($request->adv_type)) ? $request->adv_type : 0);
			$adv_amt				= (isset($request->adv_amt) && (!empty($request->adv_amt)) ? $request->adv_amt : 0);
			$user_id				= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
			$is_open_po				= (isset($request->is_open_po) && (!empty($request->is_open_po)) ? $request->is_open_po : 0);
			$po_expiry 				= (isset($request->po_expiry) && (!empty($request->po_expiry)) ? date("Y-m-d",strtotime($request->po_expiry)) : "");
			$terms_condition		= (isset($request->terms_condition) && (!empty($request->terms_condition)) ? $request->terms_condition : NULL);
			$user_id_data 			= UserIdByUserType($user_type);
			$user_name_data			= UserNameByUserType($user_type);
			$company_id				= (isset(Auth()->user()->company_id) && (!empty(Auth()->user()->company_id)) ? Auth()->user()->company_id : 0);
			$lr_record_id 			= (isset($request->lr_record_id) && (!empty($request->lr_record_id)) ? $request->lr_record_id : 0);
			$mrf_id 				= (isset($request->mrf_id) && (!empty($request->mrf_id)) ? $request->mrf_id : 0);
			$companyBranch 			= CompanyBranch::where("company_id",$company_id)->where("is_active",1)->where("is_head_qtr",1)->value('id');
			$branch_id 				= (isset($companyBranch) && (!empty($companyBranch)) ? $companyBranch : 0);
			$shipping_address_id 	= (isset($companyBranch) && (!empty($companyBranch)) ? $companyBranch : 0);
			$item 					= (isset($request->item) && (!empty($request->item)) ? $request->item : "");
			if(!empty($request->companyBranch) && $request->companyBranch > 0){
				$mrfBillingBranch 	= CompanyBranch::where("company_id",$company_id)->where("mrf_id",$request->companyBranch)->where("is_active",1)->value('id');
				$branch_id 			= (isset($mrfBillingBranch) && (!empty($mrfBillingBranch)) ? $mrfBillingBranch : 0);
			}
			############# EPR REQUEST PARAMETER - 26-12-2022 #############
			$epr_id 				= (isset($request->epr_id) && (!empty($request->epr_id)) ? $request->epr_id : 0);
			$wma_id 				= (isset($request->wma_id) && (!empty($request->wma_id)) ? $request->wma_id : 0);
			$vendor_code 			= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : "");
			$created_HRMS 			= (isset($request->created_HRMS) && (!empty($request->created_HRMS)) ? $request->created_HRMS : "");
			$verified_HRMS 			= (isset($request->verified_HRMS) && (!empty($request->verified_HRMS)) ? $request->verified_HRMS : "");
			$approved_HRMS 			= (isset($request->approved_HRMS) && (!empty($request->approved_HRMS)) ? $request->approved_HRMS : "");
			$created_date 			= (isset($request->created_date) && (!empty($request->created_date)) ? date("Y-m-d H:i:s",strtotime($request->created_date)) : "");
			$verified_date 			= (isset($request->verified_date) && (!empty($request->verified_date)) ? date("Y-m-d H:i:s",strtotime($request->verified_date)) : "");
			$approved_date 			= (isset($request->approved_date) && (!empty($request->approved_date)) ? date("Y-m-d H:i:s",strtotime($request->approved_date)) : "");
			$file 					= (isset($request->file) && (!empty($request->file)) ? $request->file : "");
			$from_epr 				= (isset($request->from_epr) && (!empty($request->from_epr)) ? $request->from_epr : "");
			$product_category 		= (isset($request->product_category) && (!empty($request->product_category)) ? $request->product_category : 0);
			$vendor_code 			= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : 0);
			$document_url 			= (isset($request->document_url) && (!empty($request->document_url)) ? $request->document_url : "");
			$po_documents_raw = $request->po_documents ?? null;
			$EPR_LOG_ID 			= 0;
			if($from_epr) {
				$EPR_LOG_ID = EprToBamsRequestLog::AddEprRequestLog($request->all());
			}
			if(!empty($vendor_code)) {
				$vendor_id = VendorMaster::where("vendor_code",$vendor_code)->value("id");
			}
			$CREATED_ID 	= 0;
			$VERIFIED_ID 	= 0;
			$APPROVED_ID 	= 0;
			if(!empty($created_HRMS)) {
				$CREATED_ID = CompanyUser::where("orange_hrms_code",$created_HRMS)->value('companyuserid');
			}
			if(!empty($verified_HRMS)) {
				$VERIFIED_ID = CompanyUser::where("orange_hrms_code",$verified_HRMS)->value('companyuserid');
			}
			if(!empty($approved_HRMS)) {
				$APPROVED_ID = CompanyUser::where("orange_hrms_code",$approved_HRMS)->value('companyuserid');
			}
			############# EPR REQUEST PARAMETER - 26-12-2022 #############
			if(!is_array($item)) {
				$item 	= json_decode($item,true);
			}
			if(!empty($item)) {
				$UOM 				= TRANSPORTER_ITEM_UNIT;
				$transportHSN 		= "";
				if($from_epr == 1) {
					$PRODUCT_ID 	= ($product_category == 1) ? EPR_WASTE_MANAGEMENT_SERVICES : EPR_PROCUREMENT_SERVICES;
					$VendorItem 	= VendorItem::where('id',$PRODUCT_ID)->first();
					$transportHSN 	= ($VendorItem) ? HsnCodeMaster::where('hsn_code',$VendorItem->hsn_code)->first() : "";
					$UOM 			= EPR_PRODUCT_UOM;
				}else{
					if($rcm_applicable == 1) {
						$transportHSN 	= HsnCodeMaster::where('hsn_code',((date('Y-m-d') >= TRANSPORTER_HSN_CODE_NEW_REGIME_APPLICABLE_FROM) ? TRANSPORTER_HSN_CODE_NEW_REGIME : TRANSPORTER_RCM_HSNCODE))->first();
					} else {
						$transportHSN 	= HsnCodeMaster::where('hsn_code',((date('Y-m-d') >= TRANSPORTER_HSN_CODE_NEW_REGIME_APPLICABLE_FROM) ? TRANSPORTER_HSN_CODE_NEW_REGIME : TRANSPORTER_HSNCODE))->first();
					}
					$VendorItem 	= VendorItem::where('title',TRANSPORTER_ITEM)->first();
				}
				foreach($item as $key=>$value){
					if($from_epr == 1) {
						$item[$key]['uom'] = $UOM;
					} else {
						$item[$key]['uom'] = ($UOM == $value['uom']) ? $UOM : $value['uom'];
					}
					$item[$key]['item_id']			= (isset($VendorItem->id) && (!empty($VendorItem->id)) ? $VendorItem->id : 0);
					$item[$key]['hsn_code']			= (isset($transportHSN->hsn_code) && (!empty($transportHSN->hsn_code)) ? $transportHSN->hsn_code : 0);
					$item[$key]['hsn_code_id']		= (isset($transportHSN->id) && (!empty($transportHSN->id)) ? $transportHSN->id : 0);
					$item[$key]['cgst']				= (isset($transportHSN->cgst) && (!empty($transportHSN->cgst)) ? $transportHSN->cgst : 0);
					$item[$key]['sgst']				= (isset($transportHSN->sgst) && (!empty($transportHSN->sgst)) ? $transportHSN->sgst : 0);
					$item[$key]['igst']				= (isset($transportHSN->igst) && (!empty($transportHSN->igst)) ? $transportHSN->igst : 0);
				}
			}
			$request->merge(['item' => $item]);
			if(!empty($mrf_id) && $mrf_id > 0){
				$mrfBranch 				= CompanyBranch::where("company_id",$company_id)->where("mrf_id",$mrf_id)->where("is_active",1)->value('id');
				$shipping_address_id 	= (isset($mrfBranch) && (!empty($mrfBranch)) ? $mrfBranch : 0);
			}
			$code_data 		= MasterCodes::getMasterCode(MASTER_CODES_TEMP_PO);
			$po_number 		= $code_data->prefix.LeadingZero($code_data->code_value+1);
			if(empty($po_id)) {
				$VendorPO->quotation_id		= $quotation_id;
				$VendorPO->po_number		= $po_number;
				if($cost_type == OPEX_PARAMETER){
					$VendorPO->material_received = 1;
				}
			}
			$vendorBranch 					= VendorBranches::where("vendor_id",$vendor_id)->where("is_approved",1)->where("is_head_qtr",1)->first();
			$vendor_branch_id 				= ($vendorBranch) ? $vendorBranch->id : 0;
			$request->request->add(['vendor_branch_id'=>$vendor_branch_id,'branch_id'=>$shipping_address_id]);
			$VendorPO->lr_record_id 		= $lr_record_id;
			$VendorPO->vendor_branch_id 	= ($vendorBranch) ? $vendorBranch->id : 0;
			$VendorPO->branch_id 			= $branch_id;
			$VendorPO->shipping_address_id 	= $shipping_address_id;
			$VendorPO->company_id 			= $company_id;
			$VendorPO->cost_type 			= $cost_type;
			$VendorPO->advance_type 		= $adv_type;
			$VendorPO->advance_in_amount	= $adv_amt;
			$VendorPO->po_expiry			= $po_expiry;
			$VendorPO->is_open_po			= $is_open_po;
			$VendorPO->branch_type			= $branch_type;
			$VendorPO->vendor_id 			= $vendor_id;
			$VendorPO->discount_amount 		= $discount_amount;
			$VendorPO->terms_condition 		= $terms_condition;
			$VendorPO->updated_by 			= $user_id;
			$VendorPO->updated_by_type 		= $user_type;
			$VendorPO->po_accepted 			= 1;
			$VendorPO->rcm_applicable 		= $rcm_applicable;
			if($from_epr == 1) {
				$VendorPO->created_by 		= $CREATED_ID;
				$VendorPO->verify_by 		= $VERIFIED_ID;
				$VendorPO->approved_by 		= $APPROVED_ID;
				$VendorPO->approve_by_type 	= $user_type;
				$VendorPO->created_by_type 	= $user_type;
				$VendorPO->verify_by_type 	= $user_type;
				$VendorPO->is_verify 		= 1;
				$VendorPO->is_approve 		= 1;
				$VendorPO->verify_at 		= $verified_date;
				$VendorPO->created_at 		= $created_date;
				$VendorPO->approved_at 		= $approved_date;
				$VendorPO->status 			= 1;
				$VendorPO->is_open_po 		= 1;
			} else {
				if (isset($request->id) && !empty($request->id)) {
					$VendorPO->updated_by  		= $user_id;
					$VendorPO->updated_by_type	= $user_type;
				} else {
					$VendorPO->created_by 		= $user_id;
					$VendorPO->created_by_type	= $user_type;
				}
			}
			if($VendorPO->save()) {
				$po_data_id 		= $VendorPO->id;
				$po_number 			= $VendorPO->po_number;
				$quotation_number 	= (!empty($quotation_id)) ? QuotationMaster::where("id",$VendorPO->quotation_id)->value('quotation_no') : "";
				if(!empty($vendor_id)) {
					$vendor_data = VendorMaster::where('id',$vendor_id)->first();
				}
				$vendor_gst_registerd 	= (isset($vendor_data->gst_registerd) && (!empty($vendor_data->gst_registerd)) ? $vendor_data->gst_registerd : 0);
				VendorPOItem::item_create($request,$po_data_id,$vendor_id,$vendor_gst_registerd,$rcm_applicable);
				VendorPODocument::item_document($request,$po_data_id,$vendor_id);
				############# USER ACTIVITY ENTRY ISSUE RESOLVE - 01-09-2023############
				if(empty($po_id) && $lr_record_id > 0) {
					MasterCodes::updateMasterCode(MASTER_CODES_TEMP_PO,($code_data->code_value+1));
					if($po_id == 0){
						/** Added By Kalpak As this was missed while PO created from THRID PARTY APPLICATION */
						if(empty($po_id)) {
							UserActivityMatrixMaster::AddPODetailsInActivity($po_data_id);
						}
						/** Added By Kalpak As this was missed while PO created from THRID PARTY APPLICATION */
						$PushData 	= UserPriceMatrix::GetBotttomToTopLevelUser($user_id);
						if(!empty($PushData)){
							if($PushData[0] != $user_id){
								$title 					= trans('message.NEW_PO_TITLE',['NO' => $po_number]);
								$message 				= trans('message.NEW_PO_MESSAGE',['NO' => $po_number, 'NAME' => $user_name_data]);
								$notification_action_id = (new PushNotificationAction)->actionPOApprove;
								$customeData 			= array("id" => $po_data_id,"status"=>(int)$notification_action_id);
								PushNotification::sendPushNotificationToUser($user_id,$PushData[0],COMPANY_USER_TYPE,COMPANY_USER_TYPE,$po_data_id,$notification_action_id,"vendor_po",$title,$message,$customeData);
							}
						}
					}
				} else if($from_epr == 1) {
					$code_data 	= MasterCodes::getMasterCode(MASTER_CODES_PO);
					MasterCodes::updateMasterCode(MASTER_CODES_PO,($code_data->code_value+1));
					$po_number 			= $code_data->prefix.LeadingZero($code_data->code_value+1);
					$VendorPO->po_number = $po_number;
					$VendorPO->save();
				}
				############# USER ACTIVITY ENTRY ISSUE RESOLVE - 01-09-2023############
				################ STORE EPR DOCUMENT ####################
				if(!empty($document_url)) {
					$path = VENDOR_PO_DOCUMENT ."/".$po_data_id;
					if(!is_dir(storage_path('app/public/'.$path))) {
						mkdir(storage_path('app/public/'.$path),0777,true);
					}
					$name 		= basename($document_url); // to get file name
			        $ext 		= pathinfo($document_url, PATHINFO_EXTENSION); // to get extension
			        if (!empty($ext) && !empty($name)) {
						file_put_contents(storage_path('app/public/'.$path)."/".strtolower($name),file_get_contents($document_url));
						$path 					= $path;
				      	$media_id 				= MediaMaster::AddMedia($name,$name,$path,$company_id);
				      	$PODocument 			= new VendorPODocument;
						$PODocument->po_id 		= $po_data_id;
						$PODocument->document 	= $media_id;
						$PODocument->created_by = $user_id;
						$PODocument->updated_by = $user_id;
						$PODocument->save();
					}
				}
				################ STORE EPR DOCUMENT ####################

     			// added by nishit 25-11-2025 
				################ STORE PO FROM LR DOCUMENT ####################
				// If single URL (string), convert to array; if array, use as-is; else, empty array
				if (is_string($po_documents_raw) && !empty($po_documents_raw)) {
					$po_documents = [$po_documents_raw]; // Single URL as array
				} elseif (is_array($po_documents_raw) && !empty($po_documents_raw)) {
					$po_documents = $po_documents_raw; // Multiple URLs
				} else {
					$po_documents = []; // No URLs
				}

				// Allowed file extensions (for basic validation; adjust as needed)
				$allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
				$po_documents = json_decode($request->input('po_documents'), true);
				if (!empty($po_documents) && is_array($po_documents)) {
					foreach ($po_documents as $file) {
						// Basic validation: ensure it's a non-empty string, valid URL, and has a valid extension
						if (!is_string($file) || empty($file) || !filter_var($file, FILTER_VALIDATE_URL)) {
							continue; // Skip invalid entries
						}

						$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
						if (!in_array($ext, $allowedExtensions)) {
							continue; // Skip unsupported file types
						}

						try {
							$mediaMaster = new MediaMaster();
							$mediaMaster->company_id = $company_id;
							$mediaMaster->s3url = $file; // Corrected: Directly save the URL (was incorrectly $file->po_documents)

							if ($mediaMaster->save()) {
								$media_id = $mediaMaster->id;

								if ($media_id > 0) {
									$PODocument = new VendorPODocument();
									$PODocument->po_id = $po_data_id;
									$PODocument->document = $media_id;
									$PODocument->created_by = $user_id;
									$PODocument->updated_by = $user_id;
									$PODocument->save();
								}
							}
						} catch (\Exception $e) {
							// Optional: Log the error for debugging
							// Log::error('Error saving PO document: ' . $e->getMessage());
							continue; // Skip to next URL on error
						}
					}
				}

				################ STORE PO FROM LR DOCUMENT ####################
				if(!empty($po_id)) {
					SaveCompanyActionLog((new CompanyLog)->actionVendorPOCreate,$po_data_id,"Vendor PO created","vendor_po",$user_id_data,$user_name_data);
				} else {
					SaveCompanyActionLog((new CompanyLog)->actionVendorPOEdit,$po_data_id,"Vendor PO edit","vendor_po",$user_id_data,$user_name_data);
				}
				DB::commit();
				$responseArray = array('po_id'=>$VendorPO->id,'po_number'=>$po_number,'status'=>$VendorPO->status,"wma_id"=>$wma_id,"epr_id"=>$epr_id);
				if($from_epr) {
					EprToBamsRequestLog::UpdateEprResponseLog($EPR_LOG_ID,$responseArray,$po_data_id);
				}
				return $responseArray;
			}
			return null;
		} catch (\Exception $e) {
			DB::rollBack();
			\Log::info($e->getMessage()." ".$e->getFile()." ".$e->getLine());
			return $e;
		}
	}
}