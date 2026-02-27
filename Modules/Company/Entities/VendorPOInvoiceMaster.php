<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Modules\Company\Entities\VendorPOItem;
use Modules\Company\Entities\VendorInvoiceDocument;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\StateMaster;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\PoGrnMaster;
use Modules\Company\Entities\VendorInvoiceItemDetail;
use Modules\Company\Entities\TdsSectionRules;
use Modules\Company\Entities\VendorDispatch;
use App\Models\MediaMaster;
use App\Models\MasterCodes;
use Carbon\Carbon;
use Modules\Company\Entities\CompanyLog;
use Modules\Company\Entities\UserPriceMatrix;
use Modules\Company\Entities\UserActivityMatrixMaster;
use Modules\Company\Entities\AccountingExportSheetDetailMaster;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use App\Facades\LiveServices;
use App\Classes\SendSMS;
use App\Models\SendSMSAction;
use DataTables;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;
use Mail;
use PDF;
class VendorPOInvoiceMaster extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'vendor_po_invoice_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= 	true;

	/*
	Use 	: Vendor Invoice
	Author 	: Hasmukhi
	Date	: 03 March 2022
	*/
	public static function invoiceCreate($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		try {
			$po_id 					= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$grn_id 				= (isset($request->grn_id) && (!empty($request->grn_id)) ? $request->grn_id : 0);
			$lr_record_id 			= (isset($request->lr_record_id) && (!empty($request->lr_record_id)) ? $request->lr_record_id : 0);
			$invoice_id 			= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? $request->invoice_id : 0);
			$invoice_date 			= (isset($request->invoice_date) && (!empty($request->invoice_date)) ? $request->invoice_date : NULL);
			$invoice_no 			= (isset($request->invoice_no) && (!empty($request->invoice_no)) ? $request->invoice_no : 0);
			$duplication_remark 	= (isset($request->duplication_remark) && (!empty($request->duplication_remark)) ? $request->duplication_remark : '');
			$discount_amount 		= (isset($request->discount_amount) && (!empty($request->discount_amount)) ? $request->discount_amount : 0);
			$company_id				= (isset($request->user->company_id) && (!empty($request->user->company_id)) ? $request->user->company_id : 0);
			$business_segment		= (isset($request->business_segment) && (!empty($request->business_segment)) ? $request->business_segment : NULL);
			$currency				= (isset($request->currency) && (!empty($request->currency)) ? $request->currency : DEFAULT_CURRENCY);
			$company_project_id		= (isset($request->company_project_id) && (!empty($request->company_project_id)) ? $request->company_project_id : 0);
			$user_id_data 			= UserIdByUserType($user_type);
			$user_name_data			= UserNameByUserType($user_type);
			$code_data 				= MasterCodes::getMasterCode(MASTER_CODES_INVOICE);
			$invoice_reference_no 	= $code_data->prefix.LeadingZero($code_data->code_value+1);

			if(!empty($invoice_id)){
				$VendorInvoice 						= self::find($invoice_id);
				$branch_id 			= $VendorInvoice->branch_id;
				$shipping_address_id= $VendorInvoice->shipping_address_id;
				$branch_type 		= $VendorInvoice->branch_type;
				$vendor_id 			= $VendorInvoice->vendor_id;
				$vendor_branch_id  	= $VendorInvoice->vendor_branch_id;
				$cost_type  		= $VendorInvoice->cost_type;
			} else {
				$VendorInvoice 						= new self;
				$VendorInvoice->invoice_reference_no= $invoice_reference_no;
				$VendorInvoice->created_by 				= $user_id;
				$VendorInvoice->created_by_type 		= $user_type;
				$branch_id 			= 0;
				$shipping_address_id= 0;
				$branch_type 		= 0;
				$vendor_id 			= 0;
				$vendor_branch_id  	= 0;
				$cost_type  		= 0;
			}
			/* For new developement direct invoice*/
			$is_open_po 			= 0;
			$vendorPOData 			= VendorPO::find($po_id);
			if($vendorPOData){
				$branch_id 			= $vendorPOData->branch_id;
				$shipping_address_id= $vendorPOData->shipping_address_id;
				$branch_type 		= $vendorPOData->branch_type;
				$vendor_id 			= $vendorPOData->vendor_id;
				$vendor_branch_id  	= $vendorPOData->vendor_branch_id ;
				$cost_type  		= $vendorPOData->cost_type ;
				$is_open_po  		= $vendorPOData->is_open_po;
			}
			$VendorInvoice->po_id    				= $po_id;
			//$VendorInvoice->grn_id    				= $grn_id;
			$VendorInvoice->invoice_no    			= $invoice_no;
			$VendorInvoice->invoice_date 			= $invoice_date;
			$VendorInvoice->company_id 				= $company_id;
			$VendorInvoice->branch_id 				= $branch_id;
			$VendorInvoice->shipping_address_id 	= $shipping_address_id;
			$VendorInvoice->company_project_id 		= $company_project_id;
			$VendorInvoice->branch_type 			= $branch_type;
			$VendorInvoice->vendor_id 				= $vendor_id;
			$VendorInvoice->vendor_branch_id  		= $vendor_branch_id ;
			$VendorInvoice->cost_type  				= $cost_type ;
			$VendorInvoice->business_segment		= $business_segment;
			$VendorInvoice->currency				= $currency;
			$VendorInvoice->stage 					= 0;
			$VendorInvoice->status 					= 0;
			$VendorInvoice->is_audited				= 0;
			$VendorInvoice->audited_by				= 0;
			$VendorInvoice->audited_at				= NULL;
			$VendorInvoice->is_checked				= 0;
			$VendorInvoice->checked_by				= 0;
			$VendorInvoice->checked_at				= NULL;
			$VendorInvoice->is_ho_approve			= 0;
			$VendorInvoice->ho_approve_by			= 0;
			$VendorInvoice->ho_approve_at			= NULL;
			$VendorInvoice->is_verify				= 0;
			$VendorInvoice->verify_by				= 0;
			$VendorInvoice->verify_at				= NULL;
			$VendorInvoice->is_approve				= 0;
			$VendorInvoice->approved_by				= 0;
			$VendorInvoice->approve_at				= NULL;
			$VendorInvoice->accounting_status		= 0;
			$VendorInvoice->accounting_by			= 0;
			$VendorInvoice->accounting_at			= NULL;
			$VendorInvoice->remark					= NULL;
			$VendorInvoice->duplication_no_remark	= $duplication_remark;
			$VendorInvoice->updated_by 				= $user_id;
			$VendorInvoice->updated_by_type 		= $user_type;
			$VendorInvoice->updated_at 				= CURRENTDATETIME();
			
			if($VendorInvoice->save()) {
				$invoice_data_id 					= $VendorInvoice->id;
				$invoice_no 						= $VendorInvoice->invoice_reference_no;
				if($user_type == VENDOR_TYPE) {
					$vendor_name 	= VendorMaster::getVendorName($user_id)->value('name');
				} else {
					$vendor_name	= UserNameByUserType($user_type);
				}
				if(empty($invoice_id)){
					MasterCodes::updateMasterCode(MASTER_CODES_INVOICE,($code_data->code_value+1));
					VendorPO::where('id',$po_id)->update(['is_invoice_generated' => IS_INVOICE_MAKE]);
				}
				if($lr_record_id > 0) {
					VendorDispatch::createDispatch($request,$invoice_data_id,$user_id,$user_type);
				}
				$gst_registerd = VendorMaster::where('id',$vendor_id)->value('gst_registerd');
				VendorInvoiceItemDetail::itemCreate($request,$invoice_data_id,$user_id,$gst_registerd);
				VendorInvoiceDocument::item_document($request,$invoice_data_id,$vendor_id);
				if(empty($invoice_id)){
					UserActivityMatrixMaster::AddInvoiceDetailsInActivity($invoice_data_id);
				} else {
					UserActivityMatrixMaster::where('record_id',$invoice_id)->where('record_type',2)->delete();
					UserActivityMatrixMaster::AddInvoiceDetailsInActivity($invoice_id);
				}
				if($request->hasFile('invoice_copy')) {
					$storage_path 		= 'invoice/invoice_copy/' . $invoice_data_id;
					$image				= $request->file('invoice_copy');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('invoice_copy'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['invoice_copy'=>$media_business_img->id]);
				}

				if($request->hasFile('eway_bill')) {
					\Log::info("eway_bill-".print_r($request->x,true));
					$storage_path 		= 'invoice/eway_bill/' . $invoice_data_id;
					$image				= $request->file('eway_bill');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('eway_bill'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['eway_bill'=>$media_business_img->id]);
				}

				if($request->hasFile('delivery_chalan')) {
					$storage_path 		= 'invoice/delivery_chalan/' . $invoice_data_id;
					$image				= $request->file('delivery_chalan');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('delivery_chalan'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['delivery_chalan'=>$media_business_img->id]);
				}

				if($request->hasFile('built_in')) {
					$storage_path 		= 'invoice/built_in/' . $invoice_data_id;
					$image				= $request->file('built_in');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('built_in'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['built_in'=>$media_business_img->id]);
				}

				if($request->hasFile('webridge')) {
					$storage_path 		= 'invoice/webridge/' . $invoice_data_id;
					$image				= $request->file('webridge');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('webridge'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['webridge'=>$media_business_img->id]);
				}

				if($request->hasFile('front_stamp')) {
					$storage_path 		= 'invoice/front_stamp/' . $invoice_data_id;
					$image				= $request->file('front_stamp');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('front_stamp'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['front_stamp'=>$media_business_img->id]);
				}

				if($request->hasFile('back_stamp')) {
					$storage_path 		= 'invoice/back_stamp/' . $invoice_data_id;
					$image				= $request->file('back_stamp');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('back_stamp'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['back_stamp'=>$media_business_img->id]);
				}
				
				if (!empty($po_id)) {
					$vendor_po_item 	= VendorPOItem::select(DB::raw("RemainInvoiceQty(vendor_po_item.id,vendor_po_item.po_id) as remain_qty"))
												->leftjoin('product_master as PM','PM.id','vendor_po_item.item_id')
												->where('vendor_po_item.po_id',$po_id)
												->orderBy('remain_qty','desc')
												->get();

					if(!empty($vendor_po_item))
					{
						$invoice_flag 		= false;
						foreach($vendor_po_item as $vpi_key=>$vpi_value)
						{
							$remain_qty 	= (isset($vpi_value->remain_qty) && (!empty($vpi_value->remain_qty)) ? $vpi_value->remain_qty : 0);
							if(!empty($remain_qty)) {
								$invoice_flag 	= true;
							}
						}
					}
					if(!empty($grn_id)){
						$grn_ids = explode(',', $grn_id);
						PoGrnMaster::whereIn('id',$grn_ids)->update(['invoice_id' => $invoice_data_id]);
					}
					if(!$invoice_flag) {
						VendorPO::where('id',$po_id)->update(['is_completed' => 1]);
					}

					$vendorPOData 	= VendorPO::find($po_id);
					$vendor_id 		= (isset($vendorPOData->vendor_id)&&(!empty($vendorPOData->vendor_id))?$vendorPOData->vendor_id:0);
					if($user_type == VENDOR_TYPE) {
						$title 		= trans('message.NEW_INVOICE_TITLE',['NO' => $invoice_no]);
						$message 	= trans('message.NEW_INVOICE_MESSAGE',['NO' => $invoice_no,'NAME' => $vendor_name]);
						$notification_action_id = (new PushNotificationAction)->actionInvoiceApproveToVendor;
						$customeData = array("id" => (int)$invoice_data_id,"status"=>(int)$notification_action_id);
						PushNotification::sendPushNotificationToUser($vendor_id,$vendorPOData->created_by,VENDOR_TYPE,COMPANY_USER_TYPE,$invoice_data_id,$notification_action_id,"vendor_po_invoice_master",$title,$message,$customeData);
						SaveCompanyActionLog((new CompanyLog)->actionInvoiceUploaded,$invoice_data_id,"Invoice Uploaded","vendor_po_invoice_master",$user_id_data,$user_name_data,'',VENDOR_TYPE);
					}

					$po_email		= (isset($vendorPOData->po_email) && (!empty($vendorPOData->po_email)) ? explode(',', $vendorPOData->po_email) : array());
					if(!empty($po_email)){
						$invoiceCareator = '';
						if (!empty($user_id)) {
							$invoiceCareator = CompanyUser::where('companyuserid',$user_id)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
						}
						/*------------------PDf Generate ------------*/
						$data 			=  self::invoiceGetById($request,0,$invoice_data_id);
						$pdf        	= PDF::loadView('company::pdf.po_invoice',compact('data'));
						$pdf->setPaper("A4", "potrait");
						$filename  		= date("Y-m-d")."_".time().".pdf";
						$pdf->render();
						$file = $pdf->output();
						file_put_contents($filename, $file);

						$FromEmail['Email'] = env("MAIL_FROM_ADDRESS");
						$FromEmail['Name'] 	= env("MAIL_FROM_NAME");
						$Subject 			= "Invoice No. - #".$invoice_reference_no." Generated";
						$sendEmail      	= Mail::send("company::emails.po_approve",array("Inv_NO"=>$invoice_reference_no,"USER_NAME"=>$invoiceCareator), function ($message) use ($po_email,$FromEmail,$Subject,$filename) {
							$message->from($FromEmail['Email'], $FromEmail['Name']);
							$message->to($po_email);
							$message->subject($Subject);
							$message->attach($filename);
						});
						if (file_exists(public_path($filename))){
 							unlink(public_path($filename));
 						}
					}
				}

				return $invoice_data_id;
			}
			return null;
		} catch (\Exception $th) {
			prd($th->getMessage());
			\Log::info($th->getMessage()." line".$th->getLine()." ".$th->getFile());
			return $th;
		}
	}

	/*
	Use 	: Create Direct Invoice
	Author 	: Arun
	Date	: 28 July 2022
	*/
	public static function directInvoiceCreate($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		try {
			$invoice_id 			= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? $request->invoice_id : 0);
			$invoice_date 			= (isset($request->invoice_date) && (!empty($request->invoice_date)) ? $request->invoice_date : NULL);
			$invoice_no 			= (isset($request->invoice_no) && (!empty($request->invoice_no)) ? $request->invoice_no : 0);
			$duplication_remark 	= (isset($request->duplication_remark) && (!empty($request->duplication_remark)) ? $request->duplication_remark : '');
			$user_type 				= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
			$discount_amount		= (isset($request->discount_amount) && (!empty($request->discount_amount)) ? $request->discount_amount : 0);
			$branch_id				= (isset($request->branch_id) && (!empty($request->branch_id)) ? $request->branch_id : 0);
			$shipping_address_id				= (isset($request->shipping_address_id) && (!empty($request->shipping_address_id)) ? $request->shipping_address_id : 0);
			$branch_type			= (isset($request->branch_type) && (!empty($request->branch_type)) ? $request->branch_type : 0);
			$vendor_id				= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$vendor_branch_id		= (isset($request->vendor_branch_id) && (!empty($request->vendor_branch_id)) ? $request->vendor_branch_id : 0);
			$cost_type				= (isset($request->cost_type) && (!empty($request->cost_type)) ? $request->cost_type : 0);
			$company_project_id		= (isset($request->company_project_id) && (!empty($request->company_project_id)) ? $request->company_project_id : 0);
			$business_segment		= (isset($request->business_segment) && (!empty($request->business_segment)) ? $request->business_segment : NULL);
			$currency				= (isset($request->currency) && (!empty($request->currency)) ? $request->currency : DEFAULT_CURRENCY);
			$advance_type			= (isset($request->advance_type) && (!empty($request->advance_type)) ? $request->advance_type : 0);
			$advance_in_amount		= (isset($request->advance_in_amount) && (!empty($request->advance_in_amount)) ? $request->advance_in_amount : 0);
			$advance_amount			= (isset($request->advance_amount) && (!empty($request->advance_amount)) ? $request->advance_amount : 0);
			$user_id				= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
			$terms_condition 		= (isset($request->terms_condition) && (!empty($request->terms_condition)) ? $request->terms_condition : NULL);
			$company_id				= (isset($request->user->company_id) && (!empty($request->user->company_id)) ? $request->user->company_id : 0);
			$code_data 				= MasterCodes::getMasterCode(MASTER_CODES_INVOICE);
			$invoice_reference_no 	= $code_data->prefix.LeadingZero($code_data->code_value+1);
			
			if(!empty($invoice_id)){
				$VendorInvoice 	= self::find($invoice_id);
			} else {
				$VendorInvoice 							= new self;
				$VendorInvoice->invoice_reference_no 	= $invoice_reference_no;
			}
			
			$VendorInvoice->invoice_no    			= $invoice_no;
			$VendorInvoice->invoice_date 			= $invoice_date;
			$VendorInvoice->company_id 				= $company_id;
			$VendorInvoice->branch_id 				= $branch_id;
			$VendorInvoice->shipping_address_id 	= $shipping_address_id;
			$VendorInvoice->company_project_id 		= $company_project_id;
			$VendorInvoice->branch_type 			= $branch_type;
			$VendorInvoice->vendor_id 				= $vendor_id;
			$VendorInvoice->vendor_branch_id  		= $vendor_branch_id ;
			$VendorInvoice->cost_type  				= $cost_type ;
			$VendorInvoice->business_segment		= $business_segment;
			$VendorInvoice->currency				= $currency;
			$VendorInvoice->stage 					= 0;
			$VendorInvoice->status 					= 0;
			$VendorInvoice->terms_condition 		= $terms_condition;
			$VendorInvoice->is_checked				= 0;
			$VendorInvoice->checked_by				= 0;
			$VendorInvoice->checked_at				= NULL;
			$VendorInvoice->is_verify				= 0;
			$VendorInvoice->verify_by				= 0;
			$VendorInvoice->verify_at				= NULL;
			$VendorInvoice->is_approve				= 0;
			$VendorInvoice->approved_by				= 0;
			$VendorInvoice->approve_at				= NULL;
			$VendorInvoice->duplication_no_remark	= $duplication_remark;
			$VendorInvoice->created_by 				= $user_id;
			$VendorInvoice->created_by_type 		= $user_type;
			$VendorInvoice->updated_by 				= $user_id;
			$VendorInvoice->updated_by_type 		= $user_type;
			if($VendorInvoice->save()) {
				$invoice_data_id 					= $VendorInvoice->id;
				$invoice_no 						= $VendorInvoice->invoice_reference_no;
				if(empty($invoice_id)){
					MasterCodes::updateMasterCode(MASTER_CODES_INVOICE,($code_data->code_value+1));
				}
				$gst_registerd = VendorMaster::where('id',$vendor_id)->value('gst_registerd');
				VendorInvoiceItemDetail::itemCreate($request,$invoice_data_id,$user_id,$gst_registerd);
				VendorInvoiceDocument::item_document($request,$invoice_data_id,$vendor_id);
				if(empty($invoice_id)){
					UserActivityMatrixMaster::AddInvoiceDetailsInActivity($invoice_data_id);
				}
				if($request->hasFile('invoice_copy')) {
					$storage_path 		= 'invoice/invoice_copy/' . $invoice_data_id;
					$image				= $request->file('invoice_copy');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('invoice_copy'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['invoice_copy'=>$media_business_img->id]);
				}
				if($request->hasFile('eway_bill')) {
					$storage_path 		= 'invoice/eway_bill/' . $invoice_data_id;
					$image				= $request->file('eway_bill');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('eway_bill'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['eway_bill'=>$media_business_img->id]);
				}
				if($request->hasFile('delivery_chalan')) {
					$storage_path 		= 'invoice/delivery_chalan/' . $invoice_data_id;
					$image				= $request->file('delivery_chalan');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('delivery_chalan'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['delivery_chalan'=>$media_business_img->id]);
				}
				if($request->hasFile('built_in')) {
					$storage_path 		= 'invoice/built_in/' . $invoice_data_id;
					$image				= $request->file('built_in');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('built_in'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['built_in'=>$media_business_img->id]);
				}
				if($request->hasFile('webridge')) {
					$storage_path 		= 'invoice/webridge/' . $invoice_data_id;
					$image				= $request->file('webridge');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('webridge'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['webridge'=>$media_business_img->id]);
				}
				if($request->hasFile('front_stamp')) {
					$storage_path 		= 'invoice/front_stamp/' . $invoice_data_id;
					$image				= $request->file('front_stamp');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('front_stamp'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['front_stamp'=>$media_business_img->id]);
				}
				if($request->hasFile('back_stamp')) {
					$storage_path 		= 'invoice/back_stamp/' . $invoice_data_id;
					$image				= $request->file('back_stamp');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('back_stamp'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['back_stamp'=>$media_business_img->id]);
				}
				if($user_type == VENDOR_TYPE) {
					$vendor_name 	= VendorMaster::where('id',$vendor_id)->value('name');
					$title 			= trans('message.NEW_INVOICE_TITLE',['NO' => $invoice_no]);
					$message 		= trans('message.NEW_INVOICE_MESSAGE',['NO' => $invoice_no,'NAME' => $vendor_name]);
					$notification_action_id = (new PushNotificationAction)->actionInvoiceApproveToVendor;
					$customeData 	= array("id" => (int)$invoice_data_id,"status"=>(int)$notification_action_id);
					PushNotification::sendPushNotificationToUser($vendor_id,$user_id,VENDOR_TYPE,COMPANY_USER_TYPE,$invoice_data_id,$notification_action_id,"vendor_po_invoice_master",$title,$message,$customeData);
					//SaveCompanyActionLog((new CompanyLog)->actionInvoiceUploaded,$invoice_data_id,"Invoice Uploaded","vendor_po_invoice_master",$user_id,$user_name_data,'',VENDOR_TYPE);
				} else {
					//SaveCompanyActionLog((new CompanyLog)->actionInvoiceGenerate,$invoice_data_id,"Invoice Generated","vendor_po_invoice_master",$user_id,$user_name_data);
				}
				return $invoice_data_id;
			}
			return null;
		} catch (\Exception $th) {
			\Log::info($th->getMessage()." line".$th->getLine()." ".$th->getFile());
			return $th;
		}
	}

	/*
	Use 	: Invoice List
	Author 	: Hasmukhi
	Date	: 03 March 2022
	*/
	public static function invoiceList($request,$user_type=0,$user_id=0,$count=0)
	{
		$hard_copy_received 	= (isset($request->hard_copy_received) && (!empty($request->hard_copy_received)) ? $request->hard_copy_received : 0);
		$action_by_me 			= (isset($request->action_by_me) && (!empty($request->action_by_me)) ? $request->action_by_me : 0);
		$is_transporter_invoice = (isset($request->is_transporter_invoice) && (!empty($request->is_transporter_invoice)) ? $request->is_transporter_invoice : 0);
		$po_number 				= (isset($request->po_number) && (!empty($request->po_number)) ? $request->po_number : 0);
		$vendor_code 			= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : 0);
		$vendor_name 			= (isset($request->vendor_name) && (!empty($request->vendor_name)) ? $request->vendor_name : 0);
		$page 					= (isset($request->page) && (!empty($request->page)) ? $request->page : PAGE_NUMBER);
		$limit 					= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$web 					= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$is_accounting 			= (isset($request->is_accounting) && (!empty($request->is_accounting)) ? $request->is_accounting : 0);
		$is_accounted 			= (isset($request->is_accounted) && (!empty($request->is_accounted)) ? $request->is_accounted : 0);
		$payment_due_status 	= (isset($request->payment_due_status) && (!empty($request->payment_due_status)) ? $request->payment_due_status : 0);
		$is_transporter 		= (isset($request->is_transporter) && (!empty($request->is_transporter)) ? $request->is_transporter : 0);
		$keyword 				= (isset($request->keyword) && (!empty($request->keyword)) ) ?  $request->keyword : "";
		$is_approval			= (isset($request->is_approval)) ?  $request->is_approval : "-1";
		$payment_status			= (isset($request->payment_status)) ?  $request->payment_status : "-1";
		$start_date 			= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : "";
		$end_date 				= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$payment_date 			= (isset($request->payment_date) && !empty($request->payment_date)) ? date("Y-m-d",strtotime($request->payment_date)) : "";
		$stage_name	 			= (isset($request->stage_name) && (!empty($request->stage_name)) ? $request->stage_name : 0);
		$cost_type 				= (isset($request->cost_type) && (!empty($request->cost_type)) ? $request->cost_type : 0);
		$msme_act 				= (isset($request->msme_act)) ?  $request->msme_act : -1;
		$group_id 				= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : "");
		$billing_address_id 	= (isset($request->billing_address_id) && (!empty($request->billing_address_id)) ? $request->billing_address_id : "");
		$location_id 			= (isset($request->location_id) && (!empty($request->location_id)) ? $request->location_id : "");
		$shipping_address_id 	= (isset($request->shipping_address_id) && (!empty($request->shipping_address_id)) ? $request->shipping_address_id : "");
		$ons_class_id 			= (isset($request->ons_class_id) && (!empty($request->ons_class_id)) ? $request->ons_class_id : "");
		$ons_department_id 		= (isset($request->ons_department_id) && (!empty($request->ons_department_id)) ? $request->ons_department_id : "");
		$accounting_status 		= (isset($request->accounting_status) && (!empty($request->accounting_status)) ? $request->accounting_status : 0);
		$invoice_reference_no 	= (isset($request->invoice_reference_no) && (!empty($request->invoice_reference_no)) ? $request->invoice_reference_no : "");
		$business_segment 		= (isset($request->business_segment) && (!empty($request->business_segment)) ? $request->business_segment : "");
		$company_project_id 		= (isset($request->company_project_id) && (!empty($request->company_project_id)) ? $request->company_project_id : "");
		$net_suit_class_id 		= (isset($request->net_suit_class_id) && (!empty($request->net_suit_class_id)) ? $request->net_suit_class_id : "");
		$net_suit_department_id = (isset($request->net_suit_department_id) && (!empty($request->net_suit_department_id)) ? $request->net_suit_department_id : "");
		$isHOApproveRight		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnHOApprovalRights,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
		$sameDepartmentUserids 	= [];
		if($isHOApproveRight == true) {
			$sameDepartmentUsers 	= CompanyUser::select(DB::raw("group_concat(companyuserid) as users"))->where('department_id',$request->user->department_id)->first();
			$sameDepartmentUserids 	= (isset($sameDepartmentUsers->users) && (!empty($sameDepartmentUsers->users)) ? explode(',',$sameDepartmentUsers->users) : array($user_id));
		}
		$status_name	= 0;
		$head_user 		= '';
		$record_ids 	= '';
		$records 		= [];
		if($user_type == COMPANY_USER_TYPE){
			$head_user 	= CompanyUser::getUserData($user_id);
			if(isset($cost_type) && $cost_type == CAPEX_PARAMETER){
				$head_user[] = CAPEX_USER_ID;
			}
			if($action_by_me == 1){
				$user_ids = CompanyUser::where("assign_to",$user_id)->pluck('companyuserid')->toArray();
				array_push($user_ids,$user_id);

				foreach($user_ids as $value) {
					$records[] = UserActivityMatrixMaster::GetActivityRecordIDS(USER_ACTIVITY_MATRIX_INVOICE,$value);
				}
				$record_ids = call_user_func_array('array_merge', $records);
			}
		}
		$data 	= self::select( 'vendor_po_invoice_master.invoice_date',
								'vendor_po_invoice_master.po_id',
								'vendor_po_invoice_master.net_amount as invoice_net_amount',
								'vendor_po_invoice_master.advance_amount',
								'vendor_po_invoice_master.gst_amount as invoice_gst_amount',
								'vendor_po_invoice_master.gross_amount as invoice_gross_amount',
								'vendor_po_invoice_master.discount_amount as invoice_discount_amount',
								'vendor_po_invoice_master.tds_amount',
								'vendor_po_invoice_master.id as invoice_id',
								'vendor_po_invoice_master.cost_type',
								'vendor_po_invoice_master.is_audited',
								'vendor_po_invoice_master.audited_by',
								'vendor_po_invoice_master.is_checked',
								'vendor_po_invoice_master.checked_by',
								'vendor_po_invoice_master.remark',
								'vendor_po_invoice_master.is_verify',
								'vendor_po_invoice_master.verify_by',
								'vendor_po_invoice_master.is_ho_approve',
								'vendor_po_invoice_master.ho_approve_by',
								'vendor_po_invoice_master.ho_approve_at',
								'vendor_po_invoice_master.is_approve',
								'vendor_po_invoice_master.approved_by',
								'vendor_po_invoice_master.invoice_no',
								'vendor_po_invoice_master.invoice_copy',
								'vendor_po_invoice_master.delivery_chalan',
								'vendor_po_invoice_master.eway_bill',
								'vendor_po_invoice_master.built_in',
								'vendor_po_invoice_master.webridge',
								'vendor_po_invoice_master.front_stamp',
								'vendor_po_invoice_master.back_stamp',
								'vendor_po_invoice_master.invoice_reference_no',
								'vendor_po_invoice_master.status',
								'vendor_po_invoice_master.payment_status',
								'vendor_po_invoice_master.payment_date',
								'vendor_po_invoice_master.accounting_by',
								'vendor_po_invoice_master.accounting_at',
								'vendor_po_invoice_master.checked_at',
								'vendor_po_invoice_master.verify_at',
								'vendor_po_invoice_master.accounting_status',
								'vendor_po_invoice_master.tds_remark',
								'vendor_po_invoice_master.total_paid_amt',
								'vendor_po_invoice_master.company_project_id',
									'VP.lr_record_id',
								DB::raw('(vendor_po_invoice_master.net_amount - vendor_po_invoice_master.total_paid_amt) as remaining_amt'),
								'vendor_po_invoice_master.hard_copy_received',
								'vendor_po_invoice_master.vendor_id',
								DB::raw("(
									CASE WHEN vendor_po_invoice_master.payment_status = 1 THEN 'Partial Paid'
									 	WHEN vendor_po_invoice_master.payment_status = 2 THEN 'Paid'
								 	ELSE 'Pending'
								END) AS payment_status_name"),
								DB::raw("(
									CASE WHEN vendor_po_invoice_master.payment_status = 1 THEN 'Partial Paid'
									 	WHEN vendor_po_invoice_master.payment_status = 2 THEN 'Paid'
								 	ELSE 'Pendig'
								END) AS account_payment_status_name"),
								\DB::raw("IF(vendor_po_invoice_master.net_suit_class_id > 0 AND vendor_po_invoice_master.net_suit_department_id > 0,0,1) as show_invoice_accounting"),
								'VP.id as po_id','VP.branch_id','VP.po_number',
								'vendor_po_invoice_master.id as invoice_id',
								'VM.is_msme_act',
								'VM.name as vendor_name',
								'VM.mobile as vendor_mobile',
								'VM.ons_code',
								'CP1.para_value as ons_category_name',
								'CP2.para_value as payment_term_name',
								'company.company_name',
								'company.company_email',
								'vendor_po_invoice_master.gross_amount',
								'vendor_po_invoice_master.id',
								'VP.branch_type',
								'VP.gst_amount',
								'VP.discount_amount',
								'VP.advance_amount as po_advance_amount',
								'VP.net_amount',
								'VP.is_invoice_generated',
								'VP.approved_by',
								'VP.approve_by_type',
								'VP.approved_at',
								'vendor_po_invoice_master.approve_at',
								'VP.company_id',
								'VP.created_by as po_creator',
								'VP.created_at as po_created_at',
								'vendor_po_invoice_master.cost_type',
								DB::raw("CP.para_value as cost_type_name"),
								'vendor_po_invoice_master.created_by',
								'vendor_po_invoice_master.created_by_type',
								'vendor_po_invoice_master.created_at',
								'vendor_po_invoice_master.updated_by',
								'vendor_po_invoice_master.updated_by_type',
								'VB.gst_no as vendor_gst_no',
								'CB.ho_name as branch_name',
								'VB.ho_name as vendor_branch_title',
								'QM.quotation_no as quotation_no',
								'QM.id as quotation_id',
								'requisition_master.requisition_no',
								'requisition_master.id as requisition_id',
								DB::raw("IF(CBS.ho_name IS NULL or CBS.ho_name = '', CB_IM.ho_name, CBS.ho_name) as location"),
								'NSCM.class_name',
								'NSDM.department_name',
								DB::raw("CONCAT(ACOM.firstname,' ',ACOM.lastname) AS accounting_by_name"),
								DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
								DB::raw("CONCAT(HO_APPROVER.firstname,' ',HO_APPROVER.lastname) AS ho_approver_name"),
								DB::raw("CONCAT(CHECKER.firstname,' ',CHECKER.lastname) AS checked_by_name"),
								DB::raw("CONCAT(VERIFIER.firstname,' ',VERIFIER.lastname) AS verified_by_name"),
								DB::raw("CONCAT(VB.address,',',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',VB.zipcode) as vendor_branch_address"),
								DB::raw("CONCAT(CB.address1,' ,',CB.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',CB.zipcode) as branch_address"),
								"COMU.reporting_to as creater_reporting_to",
								"CHECKER.reporting_to as checker_reporting_to",
								"VERIFIER.reporting_to as verifier_reporting_to",
								DB::raw("IF(CPM_I.project_title IS NULL,'-',CPM_I.project_title) AS project_title"),
								DB::raw("(
										CASE WHEN (vendor_po_invoice_master.is_approve = 2 OR vendor_po_invoice_master.is_checked = 2 OR vendor_po_invoice_master.is_ho_approve = 2 OR vendor_po_invoice_master.is_verify = 2 OR vendor_po_invoice_master.is_audited = 2 OR vendor_po_invoice_master.accounting_status = 2) THEN 2
											WHEN vendor_po_invoice_master.is_approve = 1 THEN 1
											WHEN vendor_po_invoice_master.is_verify = 1 THEN 5
											WHEN vendor_po_invoice_master.is_ho_approve = 1 THEN 5
										 	WHEN vendor_po_invoice_master.is_checked = 1 THEN 4
									 	ELSE 0
									END) AS status_name"),
								'VP.updated_at','VM.name','VM.mobile','VM.vendor_code')
					->leftjoin('vendor_po as VP','VP.id',"vendor_po_invoice_master.po_id")
					->leftjoin('company_master as company','company.id','vendor_po_invoice_master.company_id')
					->leftjoin('vendor_master as VM','vendor_po_invoice_master.vendor_id',"VM.id")
					->leftjoin('vendor_branches as VB','VB.id','vendor_po_invoice_master.vendor_branch_id')
					->leftjoin('company_parameter as CP1','VM.ons_category',"CP1.para_id")
					->leftjoin('company_parameter as CP2','VM.payment_terms',"CP2.para_id")
					->leftjoin('quotation_master as QM','QM.id','VP.quotation_id')
					->leftjoin('company_project_master as CPM_I','CPM_I.id','vendor_po_invoice_master.company_project_id')
					->leftJoin("requisition_master" ,function($SqlQuery) {
						$SqlQuery->on('QM.requisition_id','requisition_master.id');
					})
					->leftjoin('company_branches as CBS','CBS.id','vendor_po_invoice_master.shipping_address_id')
					->leftJoin("country_master as CBS_CN","CBS.country","=","CBS_CN.country_id")
					->leftJoin("state_master as CBS_SM","CBS.state","=","CBS_SM.state_id")
					->leftJoin("city_master as CBS_CM","CBS.city","=","CBS_CM.city_id")
					->leftjoin('company_branches as CB_IM','CB_IM.id','VP.shipping_address_id')
					->leftJoin("country_master as CB_IM_CN","CB_IM.country","=","CB_IM_CN.country_id")
					->leftJoin("state_master as CB_IM_SM","CB_IM.state","=","CB_IM_SM.state_id")
					->leftJoin("city_master as CB_IM_CM","CB_IM.city","=","CB_IM_CM.city_id")
					->leftjoin('company_branches as CB','CB.id',"vendor_po_invoice_master.branch_id")
					->leftJoin("country_master","CB.country","=","country_master.country_id")
					->leftJoin("state_master","CB.state","=","state_master.state_id")
					->leftJoin("city_master","CB.city","=","city_master.city_id")
					->leftjoin('company_user as APPROVER','vendor_po_invoice_master.approved_by','APPROVER.companyuserid')
					->leftjoin('company_user as HO_APPROVER','vendor_po_invoice_master.ho_approve_by','HO_APPROVER.companyuserid')
					->leftjoin('company_user as CHECKER','vendor_po_invoice_master.checked_by','CHECKER.companyuserid')
					->leftjoin('company_user as VERIFIER','vendor_po_invoice_master.verify_by','VERIFIER.companyuserid')
					->leftjoin('company_user as COMU','COMU.companyuserid','vendor_po_invoice_master.created_by')
					->leftjoin('company_parameter as CP','CP.para_id',"vendor_po_invoice_master.cost_type")
					->leftjoin('net_suit_class_master as NSCM','vendor_po_invoice_master.net_suit_class_id',"NSCM.id")
					->leftjoin('net_suit_department_master as NSDM','vendor_po_invoice_master.net_suit_department_id',"NSDM.id")
					->leftjoin('company_user as ACOM','ACOM.companyuserid','vendor_po_invoice_master.accounting_by')
					->leftjoin('department as invoice_department','invoice_department.id','COMU.department_id');
		if (isset($keyword) && !empty($keyword)) {

			$data->where(function($query) use ($keyword) {
				$query->where("VM.name","like","%".trim($keyword)."%");
				$query->orWhere("VP.po_number","like","%".trim($keyword)."%");
				$query->orWhere("vendor_po_invoice_master.invoice_reference_no","like","%".trim($keyword)."%");
				$query->orWhere("vendor_po_invoice_master.invoice_no","like","%".trim($keyword)."%");
				$query->orWhere("CB.ho_name","like","%".trim($keyword)."%");
			});
		}
		if(!empty($hard_copy_received)) {
			$hard_copy_received = ($hard_copy_received == "-1") ? "0" : "1";
			$data->where("vendor_po_invoice_master.hard_copy_received",$hard_copy_received);
		}
		if(!empty($accounting_status)) {
			$accounting_status = ($accounting_status == "-1") ? "0" : "1";
			$data->where("vendor_po_invoice_master.accounting_status",$accounting_status);
		}
		if(!empty($po_number)) {
			$data->Where("VP.po_number","like","%".$po_number."%");
		}
		if(!empty($invoice_reference_no)) {
			/** Changed by Kalpak to search with Invoice No */
			$data->Where("vendor_po_invoice_master.invoice_reference_no","like","%".$invoice_reference_no."%");
			// $data->Where("vendor_po_invoice_master.invoice_no","like","%".$invoice_reference_no."%");
			/** Changed by Kalpak to search with Invoice No */
		}
		if(!empty($vendor_code)) {
			$data->Where("VM.vendor_code","like","%".$vendor_code."%");
		}
		if(!empty($vendor_name)) {
			$data->Where("VM.name","like","%".$vendor_name."%");
		}
		if(isset($request->ons_code) && !empty($request->ons_code)){
			$data->Where("VM.ons_code","like","%".$request->ons_code."%");
		}
		if(!empty($ons_class_id)) {
			$data->Where("vendor_po_invoice_master.net_suit_class_id",$ons_class_id);
		}
		if(!empty($ons_department_id)) {
			$data->Where("vendor_po_invoice_master.net_suit_department_id",$ons_department_id);
		}
		if(!empty($location_id)) {
			$data->Where("vendor_po_invoice_master.shipping_address_id",$location_id);
		}
		if(!empty($billing_address_id)) {
			$data->where(function($query) use ($billing_address_id) {
				$query->Where('vendor_po_invoice_master.branch_id',$billing_address_id);
				$query->orWhere('VP.branch_id',$billing_address_id);
			});
		}
		if(!empty($location_id)) {
			$data->Where("VP.shipping_address_id",$location_id);
		}
		if($user_type == VENDOR_TYPE) {
			if(!empty($shipping_address_id)) {
				$data->Where("VP.shipping_address_id",$shipping_address_id);
			}
		}
		if(isset($is_approval)) {
			if($is_approval == 1) {
				$data->where(DB::raw("vendor_po_invoice_master.is_approve"), '=', $is_approval);
				$data->where(DB::raw("vendor_po_invoice_master.status"), '=', $is_approval);
			} else if($is_approval != '' && $is_approval == 0) {
				$data->where(DB::raw("vendor_po_invoice_master.is_approve"), '=', 0);
				$data->where(DB::raw("vendor_po_invoice_master.status"), '=', 0);
			} else if($is_approval == 4) {
				$data->where(DB::raw("vendor_po_invoice_master.status"), '=', 4);
			} else if($is_approval == 5) {
				$data->where(DB::raw("vendor_po_invoice_master.status"), '=', 5);
			} else if($is_approval == 2) {
				$data->where(function($query) use ($is_approval) {
					$query->where(DB::raw("vendor_po_invoice_master.is_approve"), '=', $is_approval);
					$query->orwhere(DB::raw("vendor_po_invoice_master.accounting_status"), '=', $is_approval);
					$query->orwhere(DB::raw("vendor_po_invoice_master.is_verify"), '=', $is_approval);
					$query->orwhere(DB::raw("vendor_po_invoice_master.is_checked"), '=', $is_approval);
					$query->orwhere(DB::raw("vendor_po_invoice_master.is_ho_approve"), '=', $is_approval);
					$query->orwhere(DB::raw("vendor_po_invoice_master.is_audited"), '=', $is_approval);
				});
			} else {
			}
		}
		if(isset($payment_status)) {
			if($payment_status == 1) {
				$data->where(DB::raw("vendor_po_invoice_master.payment_status"), '=', $payment_status);
			} else if($payment_status == 0) {
				$data->where(DB::raw("vendor_po_invoice_master.payment_status"), '=', 0);
			} else if($payment_status == 2) {
				$data->where(DB::raw("vendor_po_invoice_master.payment_status"), '=', $payment_status);
			} else {
			}
		}
		if(!empty($cost_type)) {
			if($cost_type != ALL_PARAMETER) {
				$data->where(DB::raw("VP.cost_type"), $cost_type);
			}
		}
		if(isset($msme_act)) {
			if($msme_act == 1) {
				$data->where(DB::raw("VM.is_msme_act"), '=', $msme_act);
			} else if($msme_act == 0) {
				$data->where(DB::raw("VM.is_msme_act"), '=', '0');
			}
		}
		if(!empty($is_accounted)) {
			$data->where("vendor_po_invoice_master.accounting_status", 1);
		}
		$isInvoiceAccountingRight	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceAccounting,true,0,$group_id) == PERMISSION_ACCESS_CODE)?true:false;
		$isAdminRight				= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnAdminRights,true,0,$group_id) == PERMISSION_ACCESS_CODE)?true:false;
		if(!empty($net_suit_class_id)) {
			$data->Where("vendor_po_invoice_master.net_suit_class_id",$net_suit_class_id);
		}
		if(!empty($net_suit_department_id)) {
			$data->Where("vendor_po_invoice_master.net_suit_department_id",$net_suit_department_id);
		}
		if(!empty($business_segment)) {
			$data->Where("vendor_po_invoice_master.business_segment",$business_segment);
		}
		if(!empty($company_project_id)) {
			$data->Where("vendor_po_invoice_master.company_project_id",$company_project_id);
		}
		if($is_transporter_invoice > 0){
			$data->where("vendor_po_invoice_master.advance_amount",">", 0);
			$data->where("vendor_po_invoice_master.payment_status", 0);
			$data->where("vendor_po_invoice_master.lr_record_id",">",0);
			$data->where("vendor_po_invoice_master.status",1);
		} elseif(($isInvoiceAccountingRight == true && $action_by_me != 1) || ($isAdminRight == true)) {
			$allowed_locations = (!empty($shipping_address_id))?array($shipping_address_id):getAllowedLocations($user_id);
			if (!empty($allowed_locations)) {
				$data->where(function($query) use ($allowed_locations) {
					$query->WhereIn('vendor_po_invoice_master.shipping_address_id',$allowed_locations);
					$query->orWhereIn('VP.shipping_address_id',$allowed_locations);
				});
			}
		} else {
			if($user_type == COMPANY_USER_TYPE) {
				if(!empty($is_transporter) && $is_transporter == 1) {
					$data->where("vendor_po_invoice_master.lr_record_id",">", 0);
				} else {
					$data->where("vendor_po_invoice_master.lr_record_id", 0);
				}
				if(!empty($invoice_id) && count($invoice_id) > 0){
					$data->whereIn("vendor_po_invoice_master.id", $invoice_id);
				} else {
					if($action_by_me == 1 && $user_type == COMPANY_USER_TYPE) {
						$data->whereIn("vendor_po_invoice_master.id",$record_ids);
						$data->where("vendor_po_invoice_master.status",'!=', INVOICE_REJECT_STATUS);
						$data->where("vendor_po_invoice_master.is_approve",'!=', INVOICE_REJECT_STATUS);
						$data->where("vendor_po_invoice_master.is_ho_approve",'!=', INVOICE_REJECT_STATUS);
					}else{
						$data->where(function($query) use ($user_type,$user_id,$head_user,$isHOApproveRight,$sameDepartmentUserids) {
							$query->orWhereIn('VP.created_by',$head_user);
							$query->orWhereIn('vendor_po_invoice_master.created_by',$head_user);

							if(!empty($head_user)) {
								$query->orWhereIn('COMU.companyuserid',$head_user);
								$query->orWhereIn('VERIFIER.companyuserid',$head_user);
								$query->orWhereIn('CHECKER.companyuserid',$head_user);
								$query->orWhereIn('APPROVER.companyuserid',$head_user);
								$query->orWhereIn('vendor_po_invoice_master.audited_by',$head_user);
								$query->orWhere('VP.checked_by',$user_id);
								$query->orWhere('VP.verify_by',$user_id);
								$query->orWhere('VP.approved_by',$user_id);
							}
							if($user_id == CAPEX_USER_ID){
								$query->OrWhere('vendor_po_invoice_master.cost_type',CAPEX_PARAMETER);
							}
							if($isHOApproveRight == true) {
								$query->orWhere('invoice_department.ho_approval',1);
								$query->orWhereIn('VP.created_by',$sameDepartmentUserids);
							}
						});
					}
				}
				$allowed_locations = (!empty($shipping_address_id))?array($shipping_address_id):getAllowedLocations($user_id);
				if (!empty($allowed_locations)) {
					$data->where(function($query) use ($allowed_locations) {
						$query->WhereIn('vendor_po_invoice_master.shipping_address_id',$allowed_locations);
						$query->orWhereIn('VP.shipping_address_id',$allowed_locations);
					});
				}
			} else {
				$data->where(function($query) use ($user_type,$user_id) {
					$query->orWhere('vendor_po_invoice_master.created_by',$user_id);
					$query->orWhere('VP.vendor_id',$user_id);
					$query->orWhere('vendor_po_invoice_master.vendor_id',$user_id);
				});
			}
		}
		if(!empty($payment_date)){
			$data->where('vendor_po_invoice_master.payment_date', "=", $payment_date);
		}
		if(!empty($payment_due_status)){
			if($payment_due_status == 1){
				$data->where('vendor_po_invoice_master.payment_date', ">", Carbon::now()->toDateString());
			} else if($payment_due_status == 2){
				$data->where('vendor_po_invoice_master.payment_date', "<=", Carbon::now()->toDateString());
			}
		}
		if(!empty($stage_name) && ((!empty($start_date)) || (!empty($end_date)))) {
			if($stage_name == CHECKER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('vendor_po_invoice_master.checked_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->where('vendor_po_invoice_master.checked_at', ">=", $start_date." 00:00:00")
						->where("vendor_po_invoice_master.checked_at", "<=", $start_date." 23:59:59");
				} elseif (!empty($end_date)) {
					$data->where('vendor_po_invoice_master.checked_at', ">=", $end_date." 00:00:00")
							->where("vendor_po_invoice_master.checked_at", "<=", $end_date." 23:59:59");
				}
			} else if($stage_name == VERIFIER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('vendor_po_invoice_master.verify_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->where('vendor_po_invoice_master.verify_at', ">=", $start_date." 00:00:00")
						->where("vendor_po_invoice_master.verify_at", "<=", $start_date." 23:59:59");
				} elseif (!empty($end_date)) {
					$data->where('vendor_po_invoice_master.verify_at', ">=", $end_date." 00:00:00")
							->where("vendor_po_invoice_master.verify_at", "<=", $end_date." 23:59:59");
				}
			} else if($stage_name == APPROVER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('vendor_po_invoice_master.approve_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->where('vendor_po_invoice_master.approve_at', ">=", $start_date." 00:00:00")
						->where("vendor_po_invoice_master.approve_at", "<=", $start_date." 23:59:59");
				} elseif (!empty($end_date)) {
					$data->where('vendor_po_invoice_master.approve_at', ">=", $end_date." 00:00:00")
							->where("vendor_po_invoice_master.approve_at", "<=", $end_date." 23:59:59");
				}
			} else if($stage_name == CREATER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('vendor_po_invoice_master.created_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->where('vendor_po_invoice_master.created_at', ">=", $start_date." 00:00:00")
						->where("vendor_po_invoice_master.created_at", "<=", $start_date." 23:59:59");
				} elseif (!empty($end_date)) {
					$data->where('vendor_po_invoice_master.created_at', ">=", $end_date." 00:00:00")
							->where("vendor_po_invoice_master.created_at", "<=", $end_date." 23:59:59");
				}
			}
		}
		if(isset($count) && $count == 1){
			$data = $data->count();
		} else {
			$data 		= $data->orderBy('vendor_po_invoice_master.id','desc');
			$start 		= ($request->start) ? $request->start : 0;
			$length 	= ($request->length == "-1") ? $data->count() : $request->length;
			if(isset($request->export) && $request->export == 1) {
				$length = $data->count();
			}
			if($web == 1) {
				$data 	= $data->skip($start)->take($length)->get();
			} else {
				$data 	= $data->paginate($limit);
			}
			foreach($data as $key=>$value) {
				$invoice_id 			= (isset($value->invoice_id) && (!empty($value->invoice_id)) ? $value->invoice_id : "");
				$po_id 					= (isset($value->po_id) && (!empty($value->po_id)) ? $value->po_id : "");
				$created_date			= (isset($value->created_at) && (!empty($value->created_at)) ? date('Y-m-d H:i:s',strtotime($value->created_at)) : "");
				$invoice_copy			= (isset($value->invoice_copy) && (!empty($value->invoice_copy)) ? MediaMaster::getMediaFromStorageById($value->invoice_copy)	: []);
				$delivery_chalan		= (isset($value->delivery_chalan) && (!empty($value->delivery_chalan)) ? MediaMaster::getMediaById($value->delivery_chalan)	: []);
				$cost_type				= (isset($value->cost_type) && (!empty($value->cost_type)) ? $value->cost_type : 0);
				$created_by_type		= (isset($value->created_by_type) && (!empty($value->created_by_type)) ? $value->created_by_type : 0);
				$created_by				= (isset($value->created_by) && (!empty($value->created_by)) ? $value->created_by : 0);
				$eway_bill				= (isset($value->eway_bill) && (!empty($value->eway_bill)) ? MediaMaster::getMediaById($value->eway_bill)	: []);
				$built_in				= (isset($value->built_in) && (!empty($value->built_in)) ? MediaMaster::getMediaById($value->built_in)	: []);
				$webridge				= (isset($value->webridge) && (!empty($value->webridge)) ? MediaMaster::getMediaById($value->webridge)	: []);
				$front_stamp			= (isset($value->front_stamp) && (!empty($value->front_stamp)) ? MediaMaster::getMediaById($value->front_stamp)	: []);
				$back_stamp				= (isset($value->back_stamp) && (!empty($value->back_stamp)) ? MediaMaster::getMediaById($value->back_stamp)	: []);
				$approved_by_name 		= (isset($value->approved_by_name) && (!empty($value->approved_by_name)) ? $value->approved_by_name : "");
				$checked_by_name 		= (isset($value->checked_by_name) && (!empty($value->checked_by_name)) ? $value->checked_by_name : "");
				$verified_by_name 		= (isset($value->verified_by_name) && (!empty($value->verified_by_name)) ? $value->verified_by_name : "");
				$created_by_name 		= '';
				if($created_by_type == COMPANY_USER_TYPE) {
					$created_by_name= CompanyUser::where('companyuserid',$created_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
				} else {
					$created_by_name	= VendorMaster::where('id',$created_by)->value('name');
				}
				$net_amount 			= (isset($value->net_amount) && (!empty($value->net_amount)) ? $value->net_amount : 0);
				$invoice_net_amount 			= (isset($value->invoice_net_amount) && (!empty($value->invoice_net_amount)) ? $value->invoice_net_amount : 0);
				$status_name 			= (isset($value->status_name) && (!empty($value->status_name)) ? $value->status_name : 0);
				$isInvoiceCheckRight	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceAccounting,false,0,$group_id) == INVOICE_ACCOUNTING_ID) ? 1 : 0;
				$isInvoiceApproveRight			= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				$isInvoiceVerifyRight			= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceVerify,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				$isInvoiceCheckRight			= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceAccounting,false,0,$group_id) == PERMISSION_ACCESS_CODE) ? 1 : 0;
				$CanDoInvoiceAccounting			= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceAccounting,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? 1 : 0;
				$CanDoInvoiceRejectAccounting	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceRejectFromAccount,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? 1 : 0;
				$request->merge(["price_limit" => $invoice_net_amount]);
				$PriceMatrix 			= UserPriceMatrix::UserPriceMatrixDataByType($request,$user_type,$user_id);
				$PriceMatrix 			= UserPriceMatrix::getUserPriceMatrixData($request,$user_type,$user_id);
				$approve_flag 			= $PriceMatrix["approve_flag"];
				$verify_flag 			= $PriceMatrix["verify_flag"];
				$checked_flag 			= $PriceMatrix["check_flag"];
				$InvoiceItem			= self::invoiceItemData($invoice_id);
				$InvoiceDocument		= VendorPO::invoiceDocumentData($po_id);

				if($user_type == COMPANY_USER_TYPE) {
					$data[$key]['isEdit'] 		= (isset($value->status_name) && (isset($value->created_by)) && ($value->created_by == $user_id) && ($value->status_name == 2) ? true : false);
				} else {
					$data[$key]['isEdit'] 		= (isset($value->status_name) && ($value->status_name == 2) ? true : false);
				}
				$data[$key]['InvoiceItem'] 		= $InvoiceItem;
				$data[$key]['InvoiceDocument'] 	= $InvoiceDocument;
				$data[$key]['approve_by_name'] 	= $approved_by_name;
				$data[$key]['checked_by_name'] 	= $checked_by_name;
				$data[$key]['verify_by_name'] 	= $verified_by_name;
				$data[$key]['create_by_name'] 	= $created_by_name;
				$data[$key]['created_date'] 	= $created_date;
				$data[$key]['approve_flag'] 	= $approve_flag;
				$data[$key]['verify_flag'] 		= $verify_flag;
				$data[$key]['checked_flag'] 	= $checked_flag;
				$data[$key]['inv_cpy_img'] 		= $invoice_copy;
				$data[$key]['del_cha_img'] 		= $delivery_chalan;
				$data[$key]['eway_bill_img'] 	= $eway_bill;
				$data[$key]['built_in'] 		= $built_in;
				$data[$key]['webridge'] 		= $webridge;
				$data[$key]['front_stamp'] 		= $front_stamp;
				$data[$key]['back_stamp'] 		= $back_stamp;
				$data[$key]['invoice_url'] 		= $invoice_copy;
				$approve_flag 					= 0;
				$verify_flag 					= 0;
				$checked_flag 					= 0;
				if($created_by_type == COMPANY_USER_TYPE) {
					$MatrixData 	= UserPriceMatrix::GetLevelWiseMatrixList($value['created_by'],$invoice_net_amount);
				} else {
					$MatrixData 	= UserPriceMatrix::GetLevelWiseMatrixList($value['po_creator'],$invoice_net_amount);			
				}
				if($cost_type == CAPEX_PARAMETER && !empty($MatrixData)){
					if(count($MatrixData) == 2 && isset($MatrixData[4])){
						$MatrixData[3] = $MatrixData[4];
						$MatrixData[4] = CAPEX_USER_ID;
					} elseif(count($MatrixData) > 2 && isset($MatrixData[4])){
						$MatrixData[4] = CAPEX_USER_ID;
					}
				}
				if(!empty($MatrixData)) {
					$multiMatrixData = [];
					foreach($MatrixData as $k=>$v) {
						$assign_to = CompanyUser::where("companyuserid",$v)->value('assign_to');
						$multiMatrixData[$k] = array($v,$assign_to);
					}
					foreach($multiMatrixData as $mat_key => $mat_val) {
						if($value['approved_by'] == 0 && isset($multiMatrixData[4]) &&  in_array($user_id, $multiMatrixData[4])) {
							if(count($multiMatrixData) > 2 && $value['verify_by'] > 0 && $value['approved_by'] == 0) {
								$approve_flag = 1;
							}elseif(count($multiMatrixData) <= 2 && $value['approved_by'] == 0) {
								$approve_flag = 1;
							}
						}
						if($value['checked_by'] == 0 && isset($multiMatrixData[2]) && in_array($user_id, $multiMatrixData[2]) && count($multiMatrixData) > 2 && $value['verify_by'] == 0 && $value['approved_by'] == 0) {
							$checked_flag = 1;
						}
						if($value['verify_by'] == 0 &&  isset($multiMatrixData[3]) && in_array($user_id, $multiMatrixData[3]) && count($multiMatrixData) == 3 && $value['approved_by'] == 0) {
							$verify_flag = 1;
						}elseif($value['verify_by'] == 0 &&  isset($multiMatrixData[3]) && in_array($user_id, $multiMatrixData[3]) && count($multiMatrixData) > 2 && $value['approved_by'] == 0 && $value['checked_by'] > 0) {
							$verify_flag = 1;
						}
					}
				}
				/*--------------------Next approver implementation------------------*/
				$is_department_ho_approve 	= self::checkHoApprovalDepartment($invoice_id,$created_by_type);
				$ho_approver_id = 0;
				if(!empty($is_department_ho_approve) && $is_department_ho_approve > 0) {
					$department_id 		= CompanyUser::where('companyuserid',$created_by)->value('department_id');
					$ho_approver_data 	= CompanyGroupRightsTransaction::getHoApproverId((new CompanyTransaction)->TrnHOApprovalRights,$department_id);
					$ho_approver_id 	= (isset($ho_approver_data->companyuserid) && (!empty($ho_approver_data->companyuserid)) ? $ho_approver_data->companyuserid : 0);
				}
				$nextapprover = '';
				if($value["status"] != 2 && $value["is_approve"] != 2 && $value["is_verify"] != 2 && $value['is_checked'] != 2 && $value['is_audited'] != 2){
					if($value["is_approve"] != 1 && $value["is_verify"] != 1 && $value['is_checked'] != 1 && $value['is_audited'] != 1){
						if($created_by_type == COMPANY_USER_TYPE) {
							$nextapprover = CompanyUser::where('companyuserid',$value['created_by'])->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
						} else {
							$nextapprover = CompanyUser::where('companyuserid',$value['po_creator'])->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
						}
					} elseif ($value["is_approve"] != 1 && $value["is_verify"] != 1 && $value['is_checked'] != 1 && $value['is_audited'] == 1) {
						if(count($MatrixData) > 2 && !empty($MatrixData[2]) && $MatrixData[2] > 0 && $value['is_checked'] != 1){
							$nextapprover = CompanyUser::where('companyuserid',$MatrixData[2])->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
						}elseif (!empty($MatrixData[3]) && $MatrixData[3] > 0 && $value['is_verify'] != 1){
							if ($is_department_ho_approve > 0 && $value['is_ho_approve'] == 0){
								$nextapprover = CompanyUser::where('companyuserid',$ho_approver_id)->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
							} else {
								$nextapprover = CompanyUser::where('companyuserid',$MatrixData[3])->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
							}
						} else {
							if ($is_department_ho_approve > 0 && $value['is_ho_approve'] == 0){
								$nextapprover = CompanyUser::where('companyuserid',$ho_approver_id)->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
							} else {
								$nextapprover = CompanyUser::where('companyuserid',$MatrixData[4])->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
							}
						}
					} elseif ($value["is_approve"] != 1 && $value["is_verify"] != 1 && $value['is_checked'] == 1 && !empty($MatrixData[3]) && $MatrixData[3] > 0) {
						if ($is_department_ho_approve > 0 && $value['is_ho_approve'] == 0){
							$nextapprover = CompanyUser::where('companyuserid',$ho_approver_id)->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
						} else {
							$nextapprover = CompanyUser::where('companyuserid',$MatrixData[3])->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
						}
					} elseif ($value["is_approve"] != 1 && $value["is_verify"] == 1 && !empty($MatrixData[4]) && $MatrixData[4] > 0) {
						$nextapprover = CompanyUser::where('companyuserid',$MatrixData[4])->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
					}
				}
				$data[$key]['next_approver'] = (isset($nextapprover->name) && (!empty($nextapprover->name)) ? $nextapprover->name : '');
				/*------------------------------------------------------------------*/
				/*-------------------------- Approver matrix list ------------------*/
				if($created_by_type == COMPANY_USER_TYPE) {
					$approverMatrixNameData = UserPriceMatrix::GetLevelWiseMatrixListName($value['created_by'],$invoice_net_amount,$value->cost_type,1);
				} else {
					$approverMatrixNameData = UserPriceMatrix::GetLevelWiseMatrixListName($value['po_creator'],$invoice_net_amount,$value->cost_type,1);
				}
				$approverMatrixData = array();
				foreach ($approverMatrixNameData as $matrix) {
					if($matrix['level'] == 1){
						$matrix['action_time'] 	= INDIAN_DATE_TIME($value['audited_at']);
						$matrix['time_diff'] 	= DIFF_IN_DAYS($value['created_at'],$value['audited_at']);
						$matrix['status']		= $value['is_audited'];
					} elseif ($matrix['level'] == 2) {
						$matrix['action_time'] 	= INDIAN_DATE_TIME($value['checked_at']);
						$matrix['time_diff'] 	= DIFF_IN_DAYS($value['audited_at'],$value['checked_at']);
						$matrix['status']		= $value['is_checked'];
					} elseif ($matrix['level'] == 3) {
						if((!isset($MatrixData[2]) || empty($MatrixData[2])) && !empty($value['checked_by'])){
							$checkedArray['level']		= 2;
							$checkedArray['name']		= '';
							$checkedArray['action_time'] = '';
							$checkedArray['time_diff'] 	= DIFF_IN_DAYS($value['audited_at'],$value['checked_at']);
							$checkedArray['status']		= $value['is_checked'];
							array_push($approverMatrixData,$checkedArray);
						}
						$matrix['action_time'] 	= INDIAN_DATE_TIME($value['verify_at']);
						if(!empty($value['checked_at'])){
							$matrix['time_diff'] 	= DIFF_IN_DAYS($value['checked_at'],$value['verify_at']);
						} else {
							$matrix['time_diff'] 	= DIFF_IN_DAYS($value['audited_at'],$value['verify_at']);
						}
						$matrix['status']		= $value['is_verify'];
					} elseif ($matrix['level'] == 4) {
						if((!isset($MatrixData[3]) || empty($MatrixData[3])) && !empty($value['checked_by'])){
							$checkedArray['level']		= 2;
							$checkedArray['name']		= '';
							$checkedArray['action_time'] = '';
							$checkedArray['time_diff'] 	= DIFF_IN_DAYS($value['audited_at'],$value['checked_at']);
							$checkedArray['status']		= $value['is_checked'];
							array_push($approverMatrixData,$checkedArray);
						}
						if((!isset($MatrixData[3]) || empty($MatrixData[3])) && !empty($value['verify_by'])){
							$verifiedArray['level']		= 3;
							$verifiedArray['name']		= '';
							$verifiedArray['action_time'] = '';
							$verifiedArray['time_diff'] 	= '';
							$verifiedArray['status']		= $value['is_verify'];
							array_push($approverMatrixData,$verifiedArray);
						}
						$matrix['action_time'] 	= INDIAN_DATE_TIME($value['approve_at']);
						if(!empty($value['verify_at'])){
							$matrix['time_diff'] 	= DIFF_IN_DAYS($value['verify_at'],$value['approve_at']);
						} else {
							$matrix['time_diff'] 	= DIFF_IN_DAYS($value['audited_at'],$value['approve_at']);
						}
						$matrix['status']		= $value['is_approve'];
					}
					array_push($approverMatrixData, $matrix);
				}
				$is_department_ho_approve 		= self::checkHoApprovalDepartment($invoice_id,$created_by_type);
				if ($is_department_ho_approve > 0) {
					$lastArrayKeyData 		= array();
					$SecondlastArrayKeyData = array();
					$HoArray['level']		= 6;
					$HoArray['action_time'] = INDIAN_DATE_TIME($value['ho_approve_at']);
					$HoArray['time_diff'] 	= '';
					$HoArray['status']		= $value['is_ho_approve'];
					$HoArray['name']		= HO_EMPTY_NAME;
					$lastArrayKeyData 		= end($approverMatrixData);
					array_pop($approverMatrixData);
					array_push($approverMatrixData, $HoArray);
					array_push($approverMatrixData, $lastArrayKeyData);
				}
				if ($value['accounting_status'] == 2) {
					$AccountingArray['level']		= 7;
					$AccountingArray['action_time'] = INDIAN_DATE_TIME($value['accounting_at']);
					$AccountingArray['time_diff'] 	= '';
					$AccountingArray['status']		= $value['accounting_status'];
					$AccountingArray['name']		= ACCOUNTING_EMPTY_NAME;
					array_push($approverMatrixData, $AccountingArray);
				}
				$data[$key]['approverMatrixData'] 	= $approverMatrixData;
				$data[$key]['approverMatrixCount'] 	= (isset($approverMatrixData) ? count($approverMatrixData):0);
				/*------------------------------------------------------------------*/
				$data[$key]["can_reject_invoice"] 			= ($CanDoInvoiceRejectAccounting == 1 && $value['is_approve'] == 1 && $value['status'] == 1) ? $CanDoInvoiceRejectAccounting : 0 ;
				$data[$key]["approve_flag"] 				= (($approve_flag) && ($isInvoiceApproveRight)) ? $approve_flag : 0 ;
				$data[$key]['verify_flag'] 					= (($verify_flag) && ($isInvoiceVerifyRight)) ? $verify_flag : 0 ;
				$data[$key]['checked_flag'] 				= (($checked_flag) && ($isInvoiceCheckRight)) ? $checked_flag : 0 ;
				$data[$key]['invoice_accounting'] 			= ($isInvoiceCheckRight == 1 && $value->status == 1 && $value->show_invoice_accounting == 1) ? 1 : 0 ;
				$data[$key]['accounting_sheet_generated'] 	= AccountingExportSheetDetailMaster::where("invoice_id",$invoice_id)->count();
				$data[$key]['encodedid']					= encode($invoice_id);
				$data[$key]['encodedvendorid']				= encode($value['vendor_id']);
				$po_date_lr 	= Carbon::parse($data[$key]['po_created_at'])->format('Y-m-d');
				if ($data[$key]['lr_record_id'] && $data[$key]['lr_record_id'] > 0 && $po_date_lr >= DISPATCH_MIN_DATE) {
					$data[$key]['isDispatch'] = 1;
				} else {
					$data[$key]['isDispatch'] = 0;
				}
			}
		}
		return $data;
	}

	/*
	Use 	: Export Invoice List
	Author 	: Arun Baghel
	Date	: 07 Aug 2024
	*/
	public static function exportInvoiceList($request,$user_type=0,$user_id=0,$count=0)
	{
		$hard_copy_received 	= (isset($request->hard_copy_received) && (!empty($request->hard_copy_received)) ? $request->hard_copy_received : 0);
		$action_by_me 			= (isset($request->action_by_me) && (!empty($request->action_by_me)) ? $request->action_by_me : 0);
		$is_transporter_invoice = (isset($request->is_transporter_invoice) && (!empty($request->is_transporter_invoice)) ? $request->is_transporter_invoice : 0);
		$po_number 				= (isset($request->po_number) && (!empty($request->po_number)) ? $request->po_number : 0);
		$vendor_code 			= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : 0);
		$vendor_name 			= (isset($request->vendor_name) && (!empty($request->vendor_name)) ? $request->vendor_name : 0);
		$is_accounting 			= (isset($request->is_accounting) && (!empty($request->is_accounting)) ? $request->is_accounting : 0);
		$is_accounted 			= (isset($request->is_accounted) && (!empty($request->is_accounted)) ? $request->is_accounted : 0);
		$payment_due_status 	= (isset($request->payment_due_status) && (!empty($request->payment_due_status)) ? $request->payment_due_status : 0);
		$is_transporter 		= (isset($request->is_transporter) && (!empty($request->is_transporter)) ? $request->is_transporter : 0);
		$keyword 				= (isset($request->keyword) && (!empty($request->keyword)) ) ?  $request->keyword : "";
		$is_approval			= (isset($request->is_approval)) ?  $request->is_approval : "-1";
		$payment_status			= (isset($request->payment_status)) ?  $request->payment_status : "-1";
		$start_date 			= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : "";
		$end_date 				= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$payment_date 			= (isset($request->payment_date) && !empty($request->payment_date)) ? date("Y-m-d",strtotime($request->payment_date)) : "";
		$stage_name	 			= (isset($request->stage_name) && (!empty($request->stage_name)) ? $request->stage_name : 0);
		$cost_type 				= (isset($request->cost_type) && (!empty($request->cost_type)) ? $request->cost_type : 0);
		$msme_act 				= (isset($request->msme_act)) ?  $request->msme_act : -1;
		$group_id 				= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : "");
		$billing_address_id 	= (isset($request->billing_address_id) && (!empty($request->billing_address_id)) ? $request->billing_address_id : "");
		$location_id 			= (isset($request->location_id) && (!empty($request->location_id)) ? $request->location_id : "");
		$shipping_address_id 	= (isset($request->shipping_address_id) && (!empty($request->shipping_address_id)) ? $request->shipping_address_id : "");
		$ons_class_id 			= (isset($request->ons_class_id) && (!empty($request->ons_class_id)) ? $request->ons_class_id : "");
		$ons_department_id 		= (isset($request->ons_department_id) && (!empty($request->ons_department_id)) ? $request->ons_department_id : "");
		$accounting_status 		= (isset($request->accounting_status) && (!empty($request->accounting_status)) ? $request->accounting_status : 0);
		$invoice_reference_no 	= (isset($request->invoice_reference_no) && (!empty($request->invoice_reference_no)) ? $request->invoice_reference_no : "");
		$business_segment 		= (isset($request->business_segment) && (!empty($request->business_segment)) ? $request->business_segment : "");
		$company_project_id 		= (isset($request->company_project_id) && (!empty($request->company_project_id)) ? $request->company_project_id : "");
		$net_suit_class_id 		= (isset($request->net_suit_class_id) && (!empty($request->net_suit_class_id)) ? $request->net_suit_class_id : "");
		$net_suit_department_id = (isset($request->net_suit_department_id) && (!empty($request->net_suit_department_id)) ? $request->net_suit_department_id : "");
		$isHOApproveRight		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnHOApprovalRights,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
		$sameDepartmentUserids 	= [];
		if($isHOApproveRight == true) {
			$sameDepartmentUsers 	= CompanyUser::select(DB::raw("group_concat(companyuserid) as users"))->where('department_id',$request->user->department_id)->first();
			$sameDepartmentUserids 	= (isset($sameDepartmentUsers->users) && (!empty($sameDepartmentUsers->users)) ? explode(',',$sameDepartmentUsers->users) : array($user_id));
		}
		$status_name	= 0;
		$head_user 		= '';
		$record_ids 	= '';
		$records 		= [];
		if($user_type == COMPANY_USER_TYPE){
			$head_user 	= CompanyUser::getUserData($user_id);
			if(isset($cost_type) && $cost_type == CAPEX_PARAMETER){
				$head_user[] = CAPEX_USER_ID;
			}
			if($action_by_me == 1){
				$user_ids = CompanyUser::where("assign_to",$user_id)->pluck('companyuserid')->toArray();
				array_push($user_ids,$user_id);

				foreach($user_ids as $value) {
					$records[] = UserActivityMatrixMaster::GetActivityRecordIDS(USER_ACTIVITY_MATRIX_INVOICE,$value);
				}
				$record_ids = call_user_func_array('array_merge', $records);
			}
		}
		$data 	= self::select( 'vendor_po_invoice_master.invoice_date',
								'vendor_po_invoice_master.po_id',
								'vendor_po_invoice_master.net_amount as invoice_net_amount',
								'vendor_po_invoice_master.advance_amount',
								'vendor_po_invoice_master.gst_amount as invoice_gst_amount',
								'vendor_po_invoice_master.gross_amount as invoice_gross_amount',
								'vendor_po_invoice_master.discount_amount as invoice_discount_amount',
								'vendor_po_invoice_master.tds_amount',
								'vendor_po_invoice_master.id as invoice_id',
								'vendor_po_invoice_master.cost_type',
								'vendor_po_invoice_master.is_audited',
								'vendor_po_invoice_master.audited_by',
								'vendor_po_invoice_master.is_checked',
								'vendor_po_invoice_master.checked_by',
								'vendor_po_invoice_master.remark',
								'vendor_po_invoice_master.is_verify',
								'vendor_po_invoice_master.verify_by',
								'vendor_po_invoice_master.is_ho_approve',
								'vendor_po_invoice_master.ho_approve_by',
								'vendor_po_invoice_master.ho_approve_at',
								'vendor_po_invoice_master.checked_at',
								'vendor_po_invoice_master.verify_at',
								'vendor_po_invoice_master.is_approve',
								'vendor_po_invoice_master.approved_by',
								'vendor_po_invoice_master.invoice_no',
								'vendor_po_invoice_master.invoice_copy',
								'vendor_po_invoice_master.delivery_chalan',
								'vendor_po_invoice_master.eway_bill',
								'vendor_po_invoice_master.built_in',
								'vendor_po_invoice_master.webridge',
								'vendor_po_invoice_master.front_stamp',
								'vendor_po_invoice_master.back_stamp',
								'vendor_po_invoice_master.invoice_reference_no',
								'vendor_po_invoice_master.status',
								'vendor_po_invoice_master.payment_status',
								'vendor_po_invoice_master.payment_date',
								'vendor_po_invoice_master.accounting_by',
								'vendor_po_invoice_master.accounting_at',
								'vendor_po_invoice_master.accounting_status',
								'vendor_po_invoice_master.tds_remark',
								'vendor_po_invoice_master.total_paid_amt',
								'vendor_po_invoice_master.company_project_id',
								'VP.lr_record_id',
								DB::raw('(vendor_po_invoice_master.net_amount - vendor_po_invoice_master.total_paid_amt) as remaining_amt'),
								'vendor_po_invoice_master.hard_copy_received',
								'vendor_po_invoice_master.vendor_id',
								DB::raw("(
									CASE WHEN vendor_po_invoice_master.payment_status = 1 THEN 'Partial Paid'
									 	WHEN vendor_po_invoice_master.payment_status = 2 THEN 'Paid'
								 	ELSE 'Pending'
								END) AS payment_status_name"),
								DB::raw("(
									CASE WHEN vendor_po_invoice_master.payment_status = 1 THEN 'Partial Paid'
									 	WHEN vendor_po_invoice_master.payment_status = 2 THEN 'Paid'
								 	ELSE 'Pendig'
								END) AS account_payment_status_name"),
								\DB::raw("IF(vendor_po_invoice_master.net_suit_class_id > 0 AND vendor_po_invoice_master.net_suit_department_id > 0,0,1) as show_invoice_accounting"),
								'VP.id as po_id','VP.branch_id','VP.po_number',
								'vendor_po_invoice_master.id as invoice_id',
								'VM.is_msme_act',
								'VM.name as vendor_name',
								'VM.mobile as vendor_mobile',
								'VM.ons_code',
								'CP1.para_value as ons_category_name',
								'CP2.para_value as payment_term_name',
								'company.company_name',
								'company.company_email',
								'vendor_po_invoice_master.gross_amount',
								'vendor_po_invoice_master.id',
								'VP.branch_type',
								'VP.gst_amount',
								'VP.discount_amount',
								'VP.advance_amount as po_advance_amount',
								'VP.net_amount',
								'VP.is_invoice_generated',
								'VP.approved_by',
								'VP.approve_by_type',
								'VP.approved_at',
								'vendor_po_invoice_master.approve_at',
								'VP.company_id',
								'VP.created_by as po_creator',
								'VP.created_at as po_created_at',
								'vendor_po_invoice_master.cost_type',
								DB::raw("CP.para_value as cost_type_name"),
								'vendor_po_invoice_master.created_by',
								'vendor_po_invoice_master.created_by_type',
								'vendor_po_invoice_master.created_at',
								'vendor_po_invoice_master.updated_by',
								'vendor_po_invoice_master.audited_at',
								'vendor_po_invoice_master.updated_by_type',
								'VB.gst_no as vendor_gst_no',
								'CB.ho_name as branch_name',
								'VB.ho_name as vendor_branch_title',
								'QM.quotation_no as quotation_no',
								'QM.id as quotation_id',
								'requisition_master.requisition_no',
								'requisition_master.id as requisition_id',
								DB::raw("IF(CBS.ho_name IS NULL or CBS.ho_name = '', CB_IM.ho_name, CBS.ho_name) as location"),
								'NSCM.class_name',
								'NSDM.department_name',
								DB::raw("CONCAT(ACOM.firstname,' ',ACOM.lastname) AS accounting_by_name"),
								DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
								DB::raw("CONCAT(CHECKER.firstname,' ',CHECKER.lastname) AS checked_by_name"),
								DB::raw("CONCAT(VERIFIER.firstname,' ',VERIFIER.lastname) AS verified_by_name"),
								DB::raw("CONCAT(VB.address,',',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',VB.zipcode) as vendor_branch_address"),
								DB::raw("CONCAT(CB.address1,' ,',CB.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',CB.zipcode) as branch_address"),
								"COMU.reporting_to as creater_reporting_to",
								"CHECKER.reporting_to as checker_reporting_to",
								"VERIFIER.reporting_to as verifier_reporting_to",
								DB::raw("CONCAT(AUDITED.firstname,' ',AUDITED.lastname) AS audited_by_name"),								DB::raw("IF(CPM_I.project_title IS NULL,'-',CPM_I.project_title) AS project_title"),
								DB::raw("(
										CASE WHEN (vendor_po_invoice_master.is_approve = 2 OR vendor_po_invoice_master.is_checked = 2 OR vendor_po_invoice_master.is_ho_approve = 2 OR vendor_po_invoice_master.is_verify = 2 OR vendor_po_invoice_master.is_audited = 2 OR vendor_po_invoice_master.accounting_status = 2) THEN 2
											WHEN vendor_po_invoice_master.is_approve = 1 THEN 1
											WHEN vendor_po_invoice_master.is_verify = 1 THEN 5
											WHEN vendor_po_invoice_master.is_ho_approve = 1 THEN 5
										 	WHEN vendor_po_invoice_master.is_checked = 1 THEN 4
									 	ELSE 0
									END) AS status_name"),
									DB::raw("CONCAT(HO_APPROVER.firstname,' ',HO_APPROVER.lastname) AS ho_approver_name"),
								'VP.updated_at','VM.name','VM.mobile','VM.vendor_code')
					->leftjoin('vendor_po as VP','VP.id',"vendor_po_invoice_master.po_id")
					->leftjoin('company_master as company','company.id','vendor_po_invoice_master.company_id')
					->leftjoin('vendor_master as VM','vendor_po_invoice_master.vendor_id',"VM.id")
					->leftjoin('company_user as HO_APPROVER','vendor_po_invoice_master.ho_approve_by','HO_APPROVER.companyuserid')
					->leftjoin('vendor_branches as VB','VB.id','vendor_po_invoice_master.vendor_branch_id')
					->leftjoin('company_parameter as CP1','VM.ons_category',"CP1.para_id")
					->leftjoin('company_parameter as CP2','VM.payment_terms',"CP2.para_id")
					->leftjoin('quotation_master as QM','QM.id','VP.quotation_id')
					->leftjoin('company_project_master as CPM_I','CPM_I.id','vendor_po_invoice_master.company_project_id')
					->leftJoin("requisition_master" ,function($SqlQuery) {
						$SqlQuery->on('QM.requisition_id','requisition_master.id');
					})
					->leftjoin('company_branches as CBS','CBS.id','vendor_po_invoice_master.shipping_address_id')
					->leftJoin("country_master as CBS_CN","CBS.country","=","CBS_CN.country_id")
					->leftJoin("state_master as CBS_SM","CBS.state","=","CBS_SM.state_id")
					->leftJoin("city_master as CBS_CM","CBS.city","=","CBS_CM.city_id")
					->leftjoin('company_branches as CB_IM','CB_IM.id','VP.shipping_address_id')
					->leftJoin("country_master as CB_IM_CN","CB_IM.country","=","CB_IM_CN.country_id")
					->leftJoin("state_master as CB_IM_SM","CB_IM.state","=","CB_IM_SM.state_id")
					->leftJoin("city_master as CB_IM_CM","CB_IM.city","=","CB_IM_CM.city_id")
					->leftjoin('company_branches as CB','CB.id',"vendor_po_invoice_master.branch_id")
					->leftJoin("country_master","CB.country","=","country_master.country_id")
					->leftJoin("state_master","CB.state","=","state_master.state_id")
					->leftJoin("city_master","CB.city","=","city_master.city_id")
					->leftjoin('company_user as APPROVER','vendor_po_invoice_master.approved_by','APPROVER.companyuserid')
					->leftjoin('company_user as CHECKER','vendor_po_invoice_master.checked_by','CHECKER.companyuserid')
					->leftjoin('company_user as VERIFIER','vendor_po_invoice_master.verify_by','VERIFIER.companyuserid')
					->leftjoin('company_user as AUDITED','vendor_po_invoice_master.audited_by','AUDITED.companyuserid')
					->leftjoin('company_user as COMU','COMU.companyuserid','vendor_po_invoice_master.created_by')
					->leftjoin('company_parameter as CP','CP.para_id',"vendor_po_invoice_master.cost_type")
					->leftjoin('net_suit_class_master as NSCM','vendor_po_invoice_master.net_suit_class_id',"NSCM.id")
					->leftjoin('net_suit_department_master as NSDM','vendor_po_invoice_master.net_suit_department_id',"NSDM.id")
					->leftjoin('company_user as ACOM','ACOM.companyuserid','vendor_po_invoice_master.accounting_by')
					->leftjoin('department as invoice_department','invoice_department.id','COMU.department_id');
		if (isset($keyword) && !empty($keyword)) {
			$data->where(function($query) use ($keyword) {
				$query->where("VM.name","like","%".trim($keyword)."%");
				$query->orWhere("VP.po_number","like","%".trim($keyword)."%");
				$query->orWhere("vendor_po_invoice_master.invoice_reference_no","like","%".trim($keyword)."%");
				$query->orWhere("vendor_po_invoice_master.invoice_no","like","%".trim($keyword)."%");
				$query->orWhere("CB.ho_name","like","%".trim($keyword)."%");
			});
		}
		if(!empty($hard_copy_received)) {
			$hard_copy_received = ($hard_copy_received == "-1") ? "0" : "1";
			$data->where("vendor_po_invoice_master.hard_copy_received",$hard_copy_received);
		}
		if(!empty($accounting_status)) {
			$accounting_status = ($accounting_status == "-1") ? "0" : "1";
			$data->where("vendor_po_invoice_master.accounting_status",$accounting_status);
		}
		if(!empty($po_number)) {
			$data->Where("VP.po_number","like","%".$po_number."%");
		}
		if(!empty($invoice_reference_no)) {
			$data->Where("vendor_po_invoice_master.invoice_reference_no","like","%".$invoice_reference_no."%");
		}
		if(!empty($vendor_code)) {
			$data->Where("VM.vendor_code","like","%".$vendor_code."%");
		}
		if(!empty($vendor_name)) {
			$data->Where("VM.name","like","%".$vendor_name."%");
		}
		if(isset($request->ons_code) && !empty($request->ons_code)){
			$data->Where("VM.ons_code","like","%".$request->ons_code."%");
		}
		if(!empty($ons_class_id)) {
			$data->Where("vendor_po_invoice_master.net_suit_class_id",$ons_class_id);
		}
		if(!empty($ons_department_id)) {
			$data->Where("vendor_po_invoice_master.net_suit_department_id",$ons_department_id);
		}
		if(!empty($location_id)) {
			$data->Where("vendor_po_invoice_master.shipping_address_id",$location_id);
		}
		if(!empty($billing_address_id)) {
			$data->where(function($query) use ($billing_address_id) {
				$query->Where('vendor_po_invoice_master.branch_id',$billing_address_id);
				$query->orWhere('VP.branch_id',$billing_address_id);
			});
		}
		if(!empty($location_id)) {
			$data->Where("VP.shipping_address_id",$location_id);
		}
		if($user_type == VENDOR_TYPE) {
			if(!empty($shipping_address_id)) {
				$data->Where("VP.shipping_address_id",$shipping_address_id);
			}
		}
		if(isset($is_approval)) {
			if($is_approval == 1) {
				$data->where(DB::raw("vendor_po_invoice_master.is_approve"), '=', $is_approval);
				$data->where(DB::raw("vendor_po_invoice_master.status"), '=', $is_approval);
			} else if($is_approval != '' && $is_approval == 0) {
				$data->where(DB::raw("vendor_po_invoice_master.is_approve"), '=', 0);
				$data->where(DB::raw("vendor_po_invoice_master.status"), '=', 0);
			} else if($is_approval == 4) {
				$data->where(DB::raw("vendor_po_invoice_master.status"), '=', 4);
			} else if($is_approval == 5) {
				$data->where(DB::raw("vendor_po_invoice_master.status"), '=', 5);
			} else if($is_approval == 2) {
				$data->where(function($query) use ($is_approval) {
					$query->where(DB::raw("vendor_po_invoice_master.is_approve"), '=', $is_approval);
					$query->orwhere(DB::raw("vendor_po_invoice_master.accounting_status"), '=', $is_approval);
					$query->orwhere(DB::raw("vendor_po_invoice_master.is_verify"), '=', $is_approval);
					$query->orwhere(DB::raw("vendor_po_invoice_master.is_checked"), '=', $is_approval);
					$query->orwhere(DB::raw("vendor_po_invoice_master.is_ho_approve"), '=', $is_approval);
					$query->orwhere(DB::raw("vendor_po_invoice_master.is_audited"), '=', $is_approval);
				});
			} else {
			}
		}
		if(isset($payment_status)) {
			if($payment_status == 1) {
				$data->where(DB::raw("vendor_po_invoice_master.payment_status"), '=', $payment_status);
			} else if($payment_status == 0) {
				$data->where(DB::raw("vendor_po_invoice_master.payment_status"), '=', 0);
			} else if($payment_status == 2) {
				$data->where(DB::raw("vendor_po_invoice_master.payment_status"), '=', $payment_status);
			} else {
			}
		}
		if(!empty($cost_type)) {
			if($cost_type != ALL_PARAMETER) {
				$data->where(DB::raw("VP.cost_type"), $cost_type);
			}
		}
		if(isset($msme_act)) {
			if($msme_act == 1) {
				$data->where(DB::raw("VM.is_msme_act"), '=', $msme_act);
			} else if($msme_act == 0) {
				$data->where(DB::raw("VM.is_msme_act"), '=', '0');
			}
		}
		if(!empty($is_accounted)) {
			$data->where("vendor_po_invoice_master.accounting_status", 1);
		}
		$isInvoiceAccountingRight	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceAccounting,true,0,$group_id) == PERMISSION_ACCESS_CODE)?true:false;
		$isAdminRight				= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnAdminRights,true,0,$group_id) == PERMISSION_ACCESS_CODE)?true:false;
		if(!empty($net_suit_class_id)) {
			$data->Where("vendor_po_invoice_master.net_suit_class_id",$net_suit_class_id);
		}
		if(!empty($net_suit_department_id)) {
			$data->Where("vendor_po_invoice_master.net_suit_department_id",$net_suit_department_id);
		}
		if(!empty($business_segment)) {
			$data->Where("vendor_po_invoice_master.business_segment",$business_segment);
		}
		if(!empty($company_project_id)) {
			$data->Where("vendor_po_invoice_master.company_project_id",$company_project_id);
		}
		if($is_transporter_invoice > 0){
			$data->where("vendor_po_invoice_master.advance_amount",">", 0);
			$data->where("vendor_po_invoice_master.payment_status", 0);
			$data->where("vendor_po_invoice_master.lr_record_id",">",0);
			$data->where("vendor_po_invoice_master.status",1);
		} elseif(($isInvoiceAccountingRight == true && $action_by_me != 1) || ($isAdminRight == true)) {
			$allowed_locations = (!empty($shipping_address_id))?array($shipping_address_id):getAllowedLocations($user_id);
			if (!empty($allowed_locations)) {
				$data->where(function($query) use ($allowed_locations) {
					$query->WhereIn('vendor_po_invoice_master.shipping_address_id',$allowed_locations);
					$query->orWhereIn('VP.shipping_address_id',$allowed_locations);
				});
			}
		} else {
			if($user_type == COMPANY_USER_TYPE) {
				if(!empty($is_transporter) && $is_transporter == 1) {
					$data->where("vendor_po_invoice_master.lr_record_id",">", 0);
				} else {
					$data->where("vendor_po_invoice_master.lr_record_id", 0);
				}
				if(!empty($invoice_id) && count($invoice_id) > 0){
					$data->whereIn("vendor_po_invoice_master.id", $invoice_id);
				} else {
					if($action_by_me == 1 && $user_type == COMPANY_USER_TYPE){
						$data->whereIn("vendor_po_invoice_master.id",$record_ids);
						$data->where("vendor_po_invoice_master.status",'!=', INVOICE_REJECT_STATUS);
					}else{
						$data->where(function($query) use ($user_type,$user_id,$head_user,$isHOApproveRight,$sameDepartmentUserids) {
							$query->orWhereIn('VP.created_by',$head_user);
							$query->orWhereIn('vendor_po_invoice_master.created_by',$head_user);

							if(!empty($head_user)) {
								$query->orWhereIn('COMU.companyuserid',$head_user);
								$query->orWhereIn('VERIFIER.companyuserid',$head_user);
								$query->orWhereIn('CHECKER.companyuserid',$head_user);
								$query->orWhereIn('APPROVER.companyuserid',$head_user);
								$query->orWhereIn('vendor_po_invoice_master.audited_by',$head_user);
								$query->orWhere('VP.checked_by',$user_id);
								$query->orWhere('VP.verify_by',$user_id);
								$query->orWhere('VP.approved_by',$user_id);
							}
							if($user_id == CAPEX_USER_ID){
								$query->OrWhere('vendor_po_invoice_master.cost_type',CAPEX_PARAMETER);
							}
							if($isHOApproveRight == true) {
								$query->orWhere('invoice_department.ho_approval',1);
								$query->orWhereIn('VP.created_by',$sameDepartmentUserids);
							}
						});
					}
				}
				$allowed_locations = (!empty($shipping_address_id))?array($shipping_address_id):getAllowedLocations($user_id);
				if (!empty($allowed_locations)) {
					$data->where(function($query) use ($allowed_locations) {
						$query->WhereIn('vendor_po_invoice_master.shipping_address_id',$allowed_locations);
						$query->orWhereIn('VP.shipping_address_id',$allowed_locations);
					});
				}
			} else {
				$data->where(function($query) use ($user_type,$user_id) {
					$query->orWhere('vendor_po_invoice_master.created_by',$user_id);
					$query->orWhere('VP.vendor_id',$user_id);
					$query->orWhere('vendor_po_invoice_master.vendor_id',$user_id);
				});
			}
		}
		if(!empty($payment_date)){
			$data->where('vendor_po_invoice_master.payment_date', "=", $payment_date);
		}
		if(!empty($payment_due_status)){
			if($payment_due_status == 1){
				$data->where('vendor_po_invoice_master.payment_date', ">", Carbon::now()->toDateString());
			} else if($payment_due_status == 2){
				$data->where('vendor_po_invoice_master.payment_date', "<=", Carbon::now()->toDateString());
			}
		}
		if(!empty($stage_name) && ((!empty($start_date)) || (!empty($end_date)))) {
			if($stage_name == CHECKER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('vendor_po_invoice_master.checked_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->where('vendor_po_invoice_master.checked_at', ">=", $start_date." 00:00:00")
						->where("vendor_po_invoice_master.checked_at", "<=", $start_date." 23:59:59");
				} elseif (!empty($end_date)) {
					$data->where('vendor_po_invoice_master.checked_at', ">=", $end_date." 00:00:00")
							->where("vendor_po_invoice_master.checked_at", "<=", $end_date." 23:59:59");
				}
			} else if($stage_name == VERIFIER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('vendor_po_invoice_master.verify_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->where('vendor_po_invoice_master.verify_at', ">=", $start_date." 00:00:00")
						->where("vendor_po_invoice_master.verify_at", "<=", $start_date." 23:59:59");
				} elseif (!empty($end_date)) {
					$data->where('vendor_po_invoice_master.verify_at', ">=", $end_date." 00:00:00")
							->where("vendor_po_invoice_master.verify_at", "<=", $end_date." 23:59:59");
				}
			} else if($stage_name == APPROVER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('vendor_po_invoice_master.approve_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->where('vendor_po_invoice_master.approve_at', ">=", $start_date." 00:00:00")
						->where("vendor_po_invoice_master.approve_at", "<=", $start_date." 23:59:59");
				} elseif (!empty($end_date)) {
					$data->where('vendor_po_invoice_master.approve_at', ">=", $end_date." 00:00:00")
							->where("vendor_po_invoice_master.approve_at", "<=", $end_date." 23:59:59");
				}
			} else if($stage_name == CREATER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('vendor_po_invoice_master.created_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->where('vendor_po_invoice_master.created_at', ">=", $start_date." 00:00:00")
						->where("vendor_po_invoice_master.created_at", "<=", $start_date." 23:59:59");
				} elseif (!empty($end_date)) {
					$data->where('vendor_po_invoice_master.created_at', ">=", $end_date." 00:00:00")
							->where("vendor_po_invoice_master.created_at", "<=", $end_date." 23:59:59");
				}
			}
		}
		$data 		= $data->orderBy('vendor_po_invoice_master.id','desc');
		$start 		= ($request->start) ? $request->start : 0;
		$length 	= $data->count();
		$data 		= $data->skip($start)->take($length)->get();
		return $data;
	}

	/*
	use 	: Invoice Action by Count
	Author 	: Hardik
	date	: 01-02-2023
	*/
	public static function invoice_action_by_me_count($user_type=0,$user_id=0,$company_id=0,$location=0,$msme_invoice=0)
	{
		$user_ids = CompanyUser::where("assign_to",$user_id)->pluck('companyuserid')->toArray();
		array_push($user_ids,$user_id);

		$data =  UserActivityMatrixMaster::whereIn("user_id",$user_ids)->where("activity_flag",0)->where("current_active",1)->where("record_type",USER_ACTIVITY_MATRIX_INVOICE);
		$data->join('vendor_po_invoice_master', function($join)
		 {
		   $join->on('vendor_po_invoice_master.id', '=', 'user_activity_matrix_master.record_id');
		});
		$data->leftjoin('vendor_po', function($join)
		 {
		   $join->on('vendor_po.id', '=', 'vendor_po_invoice_master.po_id');
		});
		if(!empty($msme_invoice) && $msme_invoice == 1) {
			$data->leftjoin('vendor_master', function($join)
			{
			   $join->on('vendor_master.id', '=', 'vendor_po_invoice_master.vendor_id');
			});
			$data->where("vendor_master.is_msme_act", $msme_invoice);
		}
		$data->where("vendor_po_invoice_master.lr_record_id", 0);
		$data->where("vendor_po_invoice_master.status",'!=', INVOICE_REJECT_STATUS);
		$data->where("vendor_po_invoice_master.is_approve",'!=', INVOICE_REJECT_STATUS);
		$data->where("vendor_po_invoice_master.is_ho_approve",'!=', INVOICE_REJECT_STATUS);

		if(!empty($location)){
			$data->where("vendor_po_invoice_master.shipping_address_id",$location);
		} else {
			$locations = [];
			foreach($user_ids as $user_id){
				$locations[] = getAllowedLocations($user_id);
			}
			$allowed_locations = call_user_func_array('array_merge', $locations);
			$data->where(function($query) use ($allowed_locations) {
				$query->WhereIn('vendor_po_invoice_master.shipping_address_id',$allowed_locations);
				$query->orWhereIn('vendor_po.shipping_address_id',$allowed_locations);
			});
		}
		// $SQL = LiveServices::toSqlWithBinding($data,true);
		// \Log::info("============KALPAK=============");
		// \Log::info($SQL);
		// \Log::info("============KALPAK=============");

		$result = $data->count();
		return $result;
	}

	public static function userTopToBottom($user_id,$tree=array()){
		$UnderMyReporting 	= CompanyUser::where("reporting_to",$user_id)->orWhere("companyuserid",$user_id)->pluck("companyuserid")->toArray();
		if(!empty($UnderMyReporting)){
			array_push($UnderMyReporting,$tree);	
		}
	}
	/*
	Use 	: Invoice List on Web
	Author 	: Hasmukhi
	Date	: 03 March 2022
	*/
	public static function invoiceListWeb($request,$user_type=0,$user_id=0) {

		$data 			= self::invoiceList($request,$user_type,$user_id);
		$totalRecord 	= self::invoiceList($request,$user_type,$user_id,1);
		$start = ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" => $totalRecord,
				"recordsFiltered" => $totalRecord,
			])
			->addIndexColumn()
			->editColumn('invoice_reference_no',function($row) use($user_type) {
				$routeVendorInvDetail	= ($user_type == COMPANY_USER_TYPE) ? route("company.po.invoice.detail",["id"=>encode($row["invoice_id"])]) : route("vendor.po.invoice.detail",["id"=>encode($row["invoice_id"])]);
				$linktext 				= '<a title="View Invoice Details" data-toggle="tooltip" class="text-primary view-details text-sm"  href="'.$routeVendorInvDetail.'" target="_blank" ><b class="text-sm">'.$row->invoice_reference_no.'</b></a>';
				return $linktext;
			})
			->editColumn('vendor_code',function($row) use($user_type) {
				if($user_type == COMPANY_USER_TYPE) {
					$linktext 			= '<a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row->vendor_id)]).'" data-service-type="W" data-title="'.__('company::vendor.vendor_code').'# '.$row->vendor_code.'"><b class="text-sm">'.$row->vendor_code.'</b></a>';
				} else {
					$linktext 			= '<span title="View Vendor Details" class="view-details text-sm">'.$row->vendor_code.'</span>';
				}
				return $linktext;
			})
			->editColumn('name',function($row) use ($user_type) {
				if($user_type == COMPANY_USER_TYPE) {
					if ($row['is_msme_act'] == 1) {
						$text = $row['vendor_name'].' <img src="'.asset("assets/images/icons/msme.png").'" style="width: 2.8em;margin-left: 5px">';
					} else {
						$text = $row['vendor_name'];
					}
				} else {
					$text = $row['vendor_name'];
				}
				return $text;
			})
			->editColumn('po_number',function($row) use($user_type) {
				// dd($row);
				$routeVendorPODetail 		= ($user_type == COMPANY_USER_TYPE) ? route('company.users.po.view-po',['id'=>encode($row['po_id'])]) : route('vendor.po.get-by-id',['id'=>encode($row['po_id'])]);
				if(isset($row->po_number) && !empty($row->po_number)){
					$linktext 					= '<a title="View PO Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.$routeVendorPODetail.'" data-service-type="W" data-title="PO No. # '.$row->po_number.'"><b class="text-sm">'.$row->po_number.'</b></a>';
				} else {
					$linktext = '-';
				}
				return $linktext;
			})
			->addColumn('state_country', function ($row) {
				return $row['state_name'] . '/' . $row['country_name'];
			})
			->addColumn('is_approve_btn', function ($row) {
				if ($row['is_approve']==1) {
					return '<span class="badge badge-glow bg-success">Approve</span>';
				} elseif($row['is_approve']==2) {
					return '<span class="badge badge-glow bg-danger">Rejected</span>';
				}else{
					return '<span style="cursor:pointer" class="badge badge-glow pandding-approval bg-warning" data-row="'.$row["id"].'">Panding</span>';
				}
			})
			->addColumn('created_by_name',function ($row) {
				if($row->created_by_type == COMPANY_USER_TYPE) {
					$created_by_name= CompanyUser::where('companyuserid',$row->created_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
				} else {
					$created_by_name= VendorMaster::where('id',$row->created_by)->value('name');
				}
				return $created_by_name;
			})
			->addColumn('invoice_created_date',function($row) {
				return date(LIST_DATE_FORMAT,strtotime($row['invoice_created_date']));
			})
			->editColumn('cost_type',function($row) {
				$cost_type = "-";
				if (isset($row['cost_type']) && ($row['cost_type'] == CAPEX_PARAMETER)) {
					$cost_type  = "<span class='badge badge-glow bg-primary bg-darken-2' data-toggle='tooltip' title='CAPEX'>Cex.</span>";
				} else if($row['cost_type'] == OPEX_PARAMETER) {
					$cost_type  = "<span class='badge badge-glow bg-info bg-lighten-2' data-toggle='tooltip' title='OPEX'>Oex.</span>";
				}
				return $cost_type;
			})
			->addColumn('status_by',function($row) {
				if($row->created_by_type == COMPANY_USER_TYPE) {
					$created_by_name= CompanyUser::where('companyuserid',$row->created_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
				} else {
					$created_by_name= VendorMaster::where('id',$row->created_by)->value('name');
				}
				$status_by 			= $created_by_name;
				if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
					$status_by 		= $row->approved_by_name;
				} else if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2)) {
					if ($row['is_checked'] == 2) {
						$status_by 	= $row->checked_by_name;
					} else if ($row['is_verify'] == 2) {
						$status_by 	= $row->verified_by_name;
					} else if ($row['is_approve'] == 2) {
						$status_by 	= $row->approved_by_name;
					}
				}  else if( isset($row['is_closed']) && $row['is_closed'] == 1) {
					$status_by 		= $row->approved_by_name;
				} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
					$status_by 		= $row->verified_by_name;
				} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
					$status_by 		= $row->checked_by_name;
				}
				return $status_by;
			})
			->addColumn('status_at',function($row) {
				$status_at 				= "-";
				if($row['created_at'] != "0000-00-00 00:00:00" && !empty($row['created_at'])) {
					$status_at 			= date(LIST_DATE_FORMAT,strtotime($row['created_at']));
				}
				if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
					if($row['approve_at'] != "0000-00-00 00:00:00" && !empty($row['approve_at'])) {
						$status_at 		= date(LIST_DATE_FORMAT,strtotime($row['approve_at']));
					}
				} else if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2)) {
					if ($row['is_checked'] == 2) {
						if($row['checked_at'] != "0000-00-00 00:00:00" && !empty($row['checked_at'])) {
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['checked_at']));
						}
					} else if ($row['is_verify'] == 2) {
						if($row['verify_at'] != "0000-00-00 00:00:00" && !empty($row['verify_at'])) {
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['verify_at']));
						}
					} else if ($row['is_approve'] == 2) {
						if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])) {
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
						}
					}
				}  else if( isset($row['is_closed']) && $row['is_closed'] == 1) {
					if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])) {
						$status_at 		= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
					}
				} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
					if($row['verify_at'] != "0000-00-00 00:00:00" && !empty($row['verify_at'])) {
						$status_at 		= date(LIST_DATE_FORMAT,strtotime($row['verify_at']));
					}
				} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
					if($row['checked_at'] != "0000-00-00 00:00:00" && !empty($row['checked_at'])) {
						$status_at 		= date(LIST_DATE_FORMAT,strtotime($row['checked_at']));
					}
				}
				return $status_at;
			})
			->addColumn('status',function($row) {
				$status_name 		= "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
				if ($row['is_checked'] == 2 || $row['is_ho_approve'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2) || ($row['is_audited'] == 2) || ($row['accounting_status'] == 2)) {
					$status_name  	= "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Rejected'>R</span>";
				} else if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
					$status_name  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Approved'>A</span>";
				}  else if( isset($row['is_closed']) && $row['is_closed'] == 1) {
					$status_name  	= "<span class='badge badge-glow bg-dark' data-toggle='tooltip' title='Closed'>C</span>";
				} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
					$status_name  	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Verified'>V</span>";
				} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
					$status_name  	= "<span class='badge badge-glow bg-info' data-toggle='tooltip' title='Checked'>CK</span>";
				}
				return $status_name;
			})
			->addColumn('payment_status',function($row) {
				$payment_status 	= "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>Pending</span>";
				if (isset($row['payment_status']) && ($row['payment_status'] == 1)) {
					$payment_status  	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Approved'>Partial Paid</span>";
				} else if(isset($row['payment_status']) && ($row['payment_status'] == 2)) {
					$payment_status  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Rejected'>Paid</span>";
				} 
				return $payment_status;
			})
			->addColumn('action', function ($row) use ($user_type) {
				$action = ['row' => $row];
				if($user_type == COMPANY_USER_TYPE) {
					return view("company::po.invoice-action", $action)->render();
				} else {
					return view("vendor::po.invoice-action", $action)->render();					
				}
			})
			->rawColumns(['invoice_reference_no','state_country','po_number','vendor_code','name', 'is_approve_btn', 'status_by', 'status_at', 'status', 'action','cost_type','payment_status'])
			->make(true);
	}

	/*
	Use 	: Invoice List
	Author 	: Hasmukhi
	Date	: 03 March 2022
	*/
	public static function invoiceGetById($request, $user_id = 0, $invoice_id = 0,$user_type=COMPANY_USER_TYPE)
	{
		$status_name= 0;
		$group_id 	= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : "");
		$data 		= self::select(
			'vendor_po_invoice_master.invoice_date',
			'vendor_po_invoice_master.net_amount as invoice_net_amount',
			'vendor_po_invoice_master.gst_amount as invoice_gst_amount',
			'vendor_po_invoice_master.gross_amount as invoice_gross_amount',
			'vendor_po_invoice_master.advance_amount as invoice_advance_amount',
			'vendor_po_invoice_master.tds_amount',
			'vendor_po_invoice_master.discount_amount',
			'vendor_po_invoice_master.po_id',
			'vendor_po_invoice_master.grn_id',
			DB::raw("IFNULL(vendor_po_invoice_master.grn_id,0) AS grn_id"),
			'vendor_po_invoice_master.invoice_no',
			'vendor_po_invoice_master.vehicle_no',
			'vendor_po_invoice_master.lr_record_id',
			'vendor_po_invoice_master.lr_invoice_no',
			'vendor_po_invoice_master.description',
			'vendor_po_invoice_master.id as invoice_id',
			'vendor_po_invoice_master.is_checked',
			'vendor_po_invoice_master.checked_by',
			'vendor_po_invoice_master.is_verify',
			'vendor_po_invoice_master.verify_by',
			'vendor_po_invoice_master.is_ho_approve',
			'vendor_po_invoice_master.ho_approve_by',
			'vendor_po_invoice_master.ho_approve_at',
			'vendor_po_invoice_master.is_approve',
			'vendor_po_invoice_master.remark',
			'vendor_po_invoice_master.duplication_no_remark',
			'vendor_po_invoice_master.approved_by',
			'vendor_po_invoice_master.approve_at',
			DB::raw("IFNULL(vendor_po_invoice_master.business_segment,VP.business_segment) AS business_segment"),
			DB::raw("IFNULL(vendor_po_invoice_master.company_project_id,VP.company_project_id) AS company_project_id"),
			'company_project_master.project_title',
			DB::raw("IFNULL(vendor_po_invoice_master.currency,VP.currency) AS currency"),
			'vendor_po_invoice_master.invoice_reference_no',
			'vendor_po_invoice_master.created_by',
			'vendor_po_invoice_master.created_at',
			'vendor_po_invoice_master.created_by_type',
			'vendor_po_invoice_master.invoice_copy',
			'vendor_po_invoice_master.delivery_chalan',
			'vendor_po_invoice_master.eway_bill',
			'vendor_po_invoice_master.built_in',
			'vendor_po_invoice_master.webridge',
			'vendor_po_invoice_master.front_stamp',
			'vendor_po_invoice_master.back_stamp',
			'vendor_po_invoice_master.accounting_status',
			'vendor_po_invoice_master.tds_remark',
			'vendor_po_invoice_master.payment_date',
			'vendor_po_invoice_master.is_audited',
			'vendor_po_invoice_master.audited_at',
			'vendor_po_invoice_master.audited_by',
			'vendor_po_invoice_master.status',
			'vendor_po_invoice_master.verify_at',
			'vendor_po_invoice_master.checked_at',
			'vendor_po_invoice_master.accounting_by',
			'vendor_po_invoice_master.accounting_at',
			'vendor_po_invoice_master.accounting_status',
			DB::raw("(
				CASE WHEN vendor_po_invoice_master.payment_status = 1 THEN 'Partial Paid'
				 	WHEN vendor_po_invoice_master.payment_status = 2 THEN 'Paid'
			 	ELSE 'Pending'
			END) AS payment_status_name"),
			'VM.vendor_code','VM.name as vendor_name','VM.mobile as vendor_mobile','VM.ons_code','VM.is_msme_act',
			'company.company_name',
			'company.company_email',
			'VP.id as po_id',
			'VP.branch_id',
			'VP.po_number',
			'VP.lr_record_id',
			'VP.shipping_address_id',
			'PGM.grn_code as grn_number',
			'VP.vendor_id',
			'VP.vendor_branch_id',
			'VP.gross_amount',
			'VP.branch_type',
			'VP.gst_amount',
			'VP.discount_amount as po_discount_amount',
			'VP.advance_amount as po_advance_amount',
			'VP.approved_at as created_date',
			DB::raw("
			CASE WHEN 1=1 THEN
			(
				SELECT IFNULL(SUM(advance_amount),0)
				FROM vendor_po_invoice_master
				WHERE vendor_po_invoice_master.po_id = VP.id AND vendor_po_invoice_master.status != 2
			) END AS total_invoice_advance_amount"),
			'VP.net_amount',
			'VP.is_invoice_generated',
			'VP.created_by as po_created_by',
			'VP.created_at as po_created_at',
			'VP.company_id',
			'VP.labour_contractor_po',
			'VP.approved_at as approve_date',
			DB::raw("IF(vendor_po_invoice_master.cost_type IS NULL or vendor_po_invoice_master.cost_type = '', VP.cost_type, vendor_po_invoice_master.cost_type) as cost_type"),
			DB::raw("CP.para_value as cost_type_name"),
			DB::raw("BS.para_value as business_segment_name"),
			DB::raw("CC.para_value as currency_name"),
			DB::raw("CC.para_tech_desc as currency_symbol"),
			'CB.ho_name as branch_name',
			DB::raw("CONCAT(CB.address1,' ,',CB.address2) as branch_address"),
			'country_master.country_name as branch_country_name',
			'state_master.state_name as branch_state_name',
			'state_master.gst_state_code_id as state_code',
			'SMVM.gst_state_code_id as ven_state_code',
			'city_master.city as branch_city_name',
			'CB.zipcode as branch_zipcode',
			'CB.gst_no as branch_gst_no',
			'CB.cin_no as branch_cin_no',
			'CB.mobile as branch_mobile',
			'VB.ho_name as vendor_branch_title',
			'QM.quotation_no as quotation_no',
			'QM.id as quotation_id',
			'requisition_master.requisition_no',
			'requisition_master.id as requisition_id',
			DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
			DB::raw("CONCAT(HO_APPROVER.firstname,' ',HO_APPROVER.lastname) AS ho_approver_name"),
			DB::raw("CONCAT(CHECKER.firstname,' ',CHECKER.lastname) AS checked_by_name"),
			DB::raw("CONCAT(VERIFIER.firstname,' ',VERIFIER.lastname) AS verified_by_name"),
			DB::raw("CONCAT(AUDITED.firstname,' ',AUDITED.lastname) AS audited_by_name"),
			DB::raw("CONCAT(ACOM.firstname,' ',ACOM.lastname) AS accounting_by_name"),
			'CREATER.assign_to as creater_assign_to',
			'CREATER.status as creater_status',
			'company_master.company_name as company_name',
			'company_master.company_logo as company_logo',
			'NSCM.class_name',
			'NSDM.department_name',
			\DB::raw("IF(vendor_po_invoice_master.net_suit_class_id > 0 AND vendor_po_invoice_master.net_suit_department_id,1,0) as show_invoice_accounting"),
			DB::raw("(
					CASE WHEN (vendor_po_invoice_master.is_approve = 2 OR vendor_po_invoice_master.is_checked = 2 OR vendor_po_invoice_master.is_verify = 2 OR vendor_po_invoice_master.is_audited = 2 OR vendor_po_invoice_master.is_ho_approve = 2 OR vendor_po_invoice_master.accounting_status = 2) THEN 2
						WHEN vendor_po_invoice_master.is_approve = 1 THEN 1
						WHEN vendor_po_invoice_master.is_verify = 1 THEN 5
					 	WHEN vendor_po_invoice_master.is_checked = 1 THEN 4
				 	ELSE 0
				END) AS status_name"),
			DB::raw("CONCAT(VM.address,',',VMCM.country_name,' ,',SMVM.state_name,' ,',CTVM.city,' ,',VM.zipcode) as vendor_address"),
			DB::raw("CONCAT(CBS.address1,' ,',CBS.address2,' ,',CBS_CM.city,' ,',CBS_SM.state_name,' ,',CBS_CN.country_name,' ,',CBS.zipcode) as po_shipping_address"),
			DB::raw("CONCAT(CB_IM.address1,' ,',CB_IM.address2,' ,',CB_IM_CM.city,' ,',CB_IM_SM.state_name,' ,',CB_IM_CN.country_name,' ,',CB_IM.zipcode) as invoice_shipping_address"),
			'VB.address as vendor_branch_address',
			DB::raw("IF(CBS.ho_name IS NULL or CBS.ho_name = '', CB_IM.ho_name, CBS.ho_name) as location"),
			'VM.name as vendor_name',
			'VB.address as vendor_address',
			'VM.mobile as vendor_mobile',
			'VM.regional_segment',
			'VB.gst_no  as vendor_gst_no',
			'VB.nearest_landmark as nearest_leadmark',
			DB::raw("RemainInvoiceAmt(VP.id) as remain_invoice_amount")
		)
		->leftjoin('vendor_po as VP', 'VP.id', "vendor_po_invoice_master.po_id")
		->leftjoin('company_branches as CBS','CBS.id','VP.shipping_address_id')
		->leftJoin("country_master as CBS_CN","CBS.country","=","CBS_CN.country_id")
		->leftJoin("state_master as CBS_SM","CBS.state","=","CBS_SM.state_id")
		->leftJoin("city_master as CBS_CM","CBS.city","=","CBS_CM.city_id")
		->leftjoin('company_branches as CB_IM','CB_IM.id','vendor_po_invoice_master.shipping_address_id')
		->leftJoin("country_master as CB_IM_CN","CB_IM.country","=","CB_IM_CN.country_id")
		->leftJoin("state_master as CB_IM_SM","CB_IM.state","=","CB_IM_SM.state_id")
		->leftJoin("city_master as CB_IM_CM","CB_IM.city","=","CB_IM_CM.city_id")
		->leftjoin('po_grn_master as PGM', 'PGM.id', "vendor_po_invoice_master.grn_id")
		->leftjoin('company_master as company','company.id','vendor_po_invoice_master.company_id')
		->leftjoin('vendor_master as VM', 'vendor_po_invoice_master.vendor_id', "VM.id")
		->leftjoin('vendor_branches as VB','VB.id','vendor_po_invoice_master.vendor_branch_id')
		->leftjoin('quotation_master as QM','QM.id','VP.quotation_id')
		->leftJoin("requisition_master" ,function($SqlQuery) {
			$SqlQuery->on('QM.requisition_id','requisition_master.id');
		})
		->leftJoin("country_master as VMCM", "VB.country", "=", "VMCM.country_id")
		->leftJoin("state_master as SMVM", "VB.state", "=", "SMVM.state_id")
		->leftJoin("city_master as CTVM", "VB.city", "=", "CTVM.city_id")
		->leftjoin('company_branches as CB', 'CB.id', "vendor_po_invoice_master.branch_id")
		->leftjoin('company_master',"vendor_po_invoice_master.company_id","=","company_master.id")
		->leftJoin("country_master", "CB.country", "=", "country_master.country_id")
		->leftJoin("state_master", "CB.state", "=", "state_master.state_id")
		->leftJoin("city_master", "CB.city", "=", "city_master.city_id")
		->leftjoin('company_user as APPROVER','vendor_po_invoice_master.approved_by','APPROVER.companyuserid')
		->leftjoin('company_user as HO_APPROVER','vendor_po_invoice_master.ho_approve_by','HO_APPROVER.companyuserid')
		->leftjoin('company_user as CHECKER','vendor_po_invoice_master.checked_by','CHECKER.companyuserid')
		->leftjoin('company_user as VERIFIER','vendor_po_invoice_master.verify_by','VERIFIER.companyuserid')
		->leftjoin('company_user as AUDITED','vendor_po_invoice_master.audited_by','AUDITED.companyuserid')
		->leftjoin('company_user as ACOM','ACOM.companyuserid','vendor_po_invoice_master.accounting_by')
		->leftjoin('company_user as CREATER','CREATER.companyuserid','VP.created_by')
		->leftjoin('company_project_master','company_project_master.id','vendor_po_invoice_master.company_project_id')
		->leftjoin('company_parameter as CP','CP.para_id',"vendor_po_invoice_master.cost_type")
		->leftjoin('company_parameter as BS','vendor_po_invoice_master.business_segment',"BS.para_id")
		->leftjoin('company_parameter as CC','vendor_po_invoice_master.currency',"CC.para_id")
		->leftjoin('net_suit_class_master as NSCM','vendor_po_invoice_master.net_suit_class_id',"NSCM.id")
		->leftjoin('net_suit_department_master as NSDM','vendor_po_invoice_master.net_suit_department_id',"NSDM.id")
		->where("vendor_po_invoice_master.id", $invoice_id)
		->first();
		$po_id 					= (isset($data->po_id) && (!empty($data->po_id)) ? $data->po_id : "");
		$branch_id 				= (isset($data->branch_id) && (!empty($data->branch_id)) ? $data->branch_id : "");
		$company_id 			= (isset($data->company_id) && (!empty($data->company_id)) ? $data->company_id : 0);
		$vendor_branch_id 		= (isset($data->vendor_branch_id) && (!empty($data->vendor_branch_id)) ? $data->vendor_branch_id : "");
		$created_date			= (isset($data->created_date) && (!empty($data->created_date)) ? date('Y-m-d H:i:s', strtotime($data->created_date)) : "");
		$po_created_date		= (isset($data->po_created_at) && (!empty($data->po_created_at)) ? date('Y-m-d H:i:s', strtotime($data->po_created_at)) : "");
		$created_by				= (isset($data->created_by) && (!empty($data->created_by)) ? $data->created_by : 0);
		$created_by_type		= (isset($data->created_by_type) && (!empty($data->created_by_type)) ? $data->created_by_type : 0);
		$po_created_by			= (isset($data->po_created_by) && (!empty($data->po_created_by)) ? $data->po_created_by : 0);
		$is_msme_act 			= (isset($data->is_msme_act) && (!empty($data->is_msme_act)) ? $data->is_msme_act : 0);
		$net_amount 			= (isset($data->net_amount) && (!empty($data->net_amount)) ? $data->net_amount : 0);
		$vendor_mobile 			= (isset($data->vendor_mobile) && (!empty($data->vendor_mobile)) ? $data->vendor_mobile : 0);
		$status_name 			= (isset($data->status_name) && (!empty($data->status_name)) ? $data->status_name : 0);
		$po_advance_amount 		= (isset($data->po_advance_amount) && (!empty($data->po_advance_amount)) ? ($data->po_advance_amount) : 0);
		$total_invoice_advance_amount = (isset($data->total_invoice_advance_amount) && (!empty($data->total_invoice_advance_amount)) ? ($data->total_invoice_advance_amount) : 0);
		$invoice_net_amount 	= (isset($data->invoice_net_amount) && (!empty($data->invoice_net_amount)) ? ($data->invoice_net_amount) : 0);
		$invoice_advance_amount = (isset($data->invoice_advance_amount) && (!empty($data->invoice_advance_amount)) ? ($data->invoice_advance_amount) : 0);
		$total_amount 			= abs($invoice_net_amount - $invoice_advance_amount);
		$cost_type 				= (isset($data->cost_type) && (!empty($data->cost_type)) ? $data->cost_type : "");
		$isGenerateFromQuote	= (isset($data->quotation_id) && (!empty($data->quotation_id)) ? true : false);
		$invoice_copy			= (isset($data->invoice_copy) && (!empty($data->invoice_copy)) ? MediaMaster::getMediaFromStorageById($data->invoice_copy,$user_id)	: []);//debug
		$delivery_chalan		= (isset($data->delivery_chalan) && (!empty($data->delivery_chalan)) ? MediaMaster::getMediaFromStorageById($data->delivery_chalan)	: []);
		$eway_bill				= (isset($data->eway_bill) && (!empty($data->eway_bill)) ? MediaMaster::getMediaFromStorageById($data->eway_bill)	: []);
		$built_in				= (isset($data->built_in) && (!empty($data->built_in)) ? MediaMaster::getMediaFromStorageById($data->built_in)	: []);
		$webridge				= (isset($data->webridge) && (!empty($data->webridge)) ? MediaMaster::getMediaFromStorageById($data->webridge)	: []);
		$front_stamp			= (isset($data->front_stamp) && (!empty($data->front_stamp)) ? MediaMaster::getMediaFromStorageById($data->front_stamp)	: []);
		$back_stamp				= (isset($data->back_stamp) && (!empty($data->back_stamp)) ? MediaMaster::getMediaFromStorageById($data->back_stamp)	: []);
		$isInvoiceApproveRight	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
		$isInvoiceVerifyRight	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceVerify,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
		$isInvoiceCheckRight	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceCheck,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
		$CanDoInvoiceRejectAccounting	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceRejectFromAccount,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? 1 : 0;
		$request->merge(["price_limit" => $invoice_net_amount]);
		$PriceMatrix 		= UserPriceMatrix::UserPriceMatrixDataByType($request,$user_type,$user_id);
		$PriceMatrix 		= UserPriceMatrix::getUserPriceMatrixData($request,$user_type,$user_id);
		############ LOGIC TO DISPLAY BUTTON IN VENDOR PO INVOICE ############
		$approve_flag 		= 0;
		$verify_flag 		= 0;
		$checked_flag 		= 0;
		if($created_by_type == COMPANY_USER_TYPE) {
			$MatrixData 	= UserPriceMatrix::GetLevelWiseMatrixList($created_by,$invoice_net_amount);
		} else {
			$MatrixData 	= UserPriceMatrix::GetLevelWiseMatrixList($po_created_by,$invoice_net_amount);			
		}
		############# INVOICE MUST BE CHECK BY WHO CREATED THE PO - TICKET NO - 00984 #################
		// if(!empty($data->po_created_by) && $data->po_created_by == $user_id && $user_type == COMPANY_USER_TYPE){
		// 	$MatrixData[2] = $user_id;
		// } elseif(empty($data->po_created_by) && $data->created_by == $user_id && $user_type == COMPANY_USER_TYPE){
		// 	$MatrixData[2] = $user_id;
		// }

		############# INVOICE MUST BE CHECK BY WHO CREATED THE PO - TICKET NO - 00984 #################
		if($cost_type == CAPEX_PARAMETER && !empty($MatrixData)){
			if(count($MatrixData) == 2 && isset($MatrixData[4])){
				$MatrixData[3] = $MatrixData[4];
				$MatrixData[4] = CAPEX_USER_ID;
			} elseif(count($MatrixData) > 2 && isset($MatrixData[4])){
				$MatrixData[4] = CAPEX_USER_ID;
			}
		}
		if(!empty($MatrixData)) {
			foreach($MatrixData as $key=>$value) {
				$assign_to = CompanyUser::where("companyuserid",$value)->value('assign_to');
				$MatrixData[$key] = array($value,$assign_to);
			}
			foreach($MatrixData as $mat_key => $mat_val) {
				if(isset($data->approved_by) && $data->approved_by == 0 && isset($MatrixData[4]) && in_array($user_id, $MatrixData[4])) {
					if((count($MatrixData) > 2 &&  $data->verify_by > 0 && $data->approved_by == 0)) {
						$approve_flag = 1;
					}elseif(count($MatrixData) <= 2 && $data->approved_by == 0) {
						$approve_flag = 1;
					}
				}

				if(isset($data->checked_by) && $data->checked_by == 0 && isset($MatrixData[2]) && in_array($user_id, $MatrixData[2]) && count($MatrixData) > 2 && $data->verify_by == 0 && $data->approved_by == 0 && $data->audited_by > 0) {
					$checked_flag = 1;
				}
				if(isset($data->verify_by) && $data->verify_by == 0 &&  isset($MatrixData[3]) && in_array($user_id, $MatrixData[3]) && count($MatrixData) == 3 && $data->approved_by == 0 && $data->audited_by > 0) {
					$verify_flag = 1;
				}elseif(isset($data->verify_by) &&	 $data->verify_by == 0 &&  isset($MatrixData[3]) && in_array($user_id, $MatrixData[3]) && $data->checked_by > 0 && count($MatrixData) > 2 && $data->approved_by == 0) {
					$verify_flag = 1;
				}
			}
		}
		$ho_approve_flag 				= self::checkHoApproval($invoice_id,$user_id,$group_id,$MatrixData,$created_by_type);
		// $ho_approve_flag 				= (in_array($invoice_id,EXCLUDE_INVICE_IDS)?1:$ho_approve_flag); //added to resolve issue of DUAL ACTION
		$data["ho_approve_flag"] 		= ($ho_approve_flag == 1 && ($data->is_audited == 1)) ? $ho_approve_flag : 0;
		$approve_flag 					= ($ho_approve_flag == 2 || $ho_approve_flag == 1) ? 0: $approve_flag;
		$verify_flag 					= ($ho_approve_flag == 2 || $ho_approve_flag == 1) ? 0: $verify_flag;
		$data["approve_flag"]			= (($approve_flag) && ($isInvoiceApproveRight) && ($data->is_audited == 1) && ($data->status != 2)) ? 1 : 0;
		$data['verify_flag'] 			= (($verify_flag) && ($isInvoiceVerifyRight) && ($data->is_audited == 1) && ($data->status != 2)) ? 1 : 0;
		$data['checked_flag']			= (($checked_flag) && ($isInvoiceCheckRight) && ($data->is_audited == 1)) ? 1 : 0;
		$data["can_reject_accounting"] 	= ($CanDoInvoiceRejectAccounting == 1 && $data['is_approve'] == 1 && $data['status'] == 1) ? $CanDoInvoiceRejectAccounting : 0 ;
		/*-------------------------- Approver matrix list ------------------*/
		if($created_by_type == COMPANY_USER_TYPE) {
			$approverMatrixNameData = UserPriceMatrix::GetLevelWiseMatrixListName($created_by,$invoice_net_amount,$cost_type,1);
		} else {
			$approverMatrixNameData = UserPriceMatrix::GetLevelWiseMatrixListName($po_created_by,$invoice_net_amount,$cost_type,1);
		}
		$approverMatrixData 			= array();
		$is_department_ho_approve 		= self::checkHoApprovalDepartment($invoice_id,$created_by_type);
		foreach ($approverMatrixNameData as $matrix) {
			if($matrix['level'] == 1){
				$matrix['action_time'] 	= INDIAN_DATE_TIME($data->audited_at);
				//$matrix['time_diff'] 	= DIFF_IN_DAYS($data->created_at,$data->audited_at);
				$matrix['time_diff'] 	= "";
				$matrix['status']		= $data->is_audited;
				if(!empty($data->audited_by)) {
					$matrix['name'] 		= CompanyUser::where('companyuserid',$data->audited_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
				}
			} elseif ($matrix['level'] == 2) {
				$matrix['action_time'] 	= INDIAN_DATE_TIME($data->checked_at);
				$matrix['time_diff'] 	= DIFF_IN_DAYS($data->audited_at,$data->checked_at);
				$matrix['status']		= $data->is_checked;
				if(!empty($data->checked_by)) {
					$matrix['name'] 		= CompanyUser::where('companyuserid',$data->checked_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
				}
			} elseif ($matrix['level'] == 3) {
				if((!isset($MatrixData[2]) || empty($MatrixData[2])) && !empty($data->checked_by)){
					$checkedArray['level']		= 2;
					$checkedArray['name']		= CompanyUser::where('companyuserid',$data->checked_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
					$checkedArray['action_time'] = INDIAN_DATE_TIME($data->checked_at);
					$checkedArray['time_diff'] 	= DIFF_IN_DAYS($data->audited_at,$data->checked_at);
					$checkedArray['status']		= $data->is_checked;
					array_push($approverMatrixData,$checkedArray);
				}
				if ($is_department_ho_approve > 0) {
					if(!empty($data->is_ho_approve)) {
						$ho_verification_name 	= CompanyUser::where('companyuserid',$data->ho_approve_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
						$ho_approval_diff 		= "";
						if(!empty($data->verify_at)){
							$ho_approval_diff 	= DIFF_IN_DAYS($data->verify_at,$data->ho_approve_at);
						} else {
							$ho_approval_diff 	= DIFF_IN_DAYS($data->created_at,$data->ho_approve_at);
						}
					} else {
						$ho_verification_name 	= "";
						$ho_approval_diff 		= "";
					}
					$HoArray 		= array();
					$HoArray['level']		= 6;
					$HoArray['name']		= (!empty($ho_verification_name)) ? $ho_verification_name : HO_EMPTY_NAME;
					$HoArray['action_time'] = INDIAN_DATE_TIME($data->ho_approve_at);
					$HoArray['time_diff'] 	= $ho_approval_diff;
					$HoArray['status']		= $data->is_ho_approve;
					array_push($approverMatrixData,$HoArray);
				}
				$matrix['action_time'] 	= INDIAN_DATE_TIME($data->verify_at);
				if(!empty($data->checked_at)){
					$matrix['time_diff'] 	= DIFF_IN_DAYS($data->checked_at,$data->verify_at);
				} else {
					$matrix['time_diff'] 	= DIFF_IN_DAYS($data->audited_at,$data->verify_at);
				}
				if(!empty($data->verify_by)) {
					$matrix['name'] 		= CompanyUser::where('companyuserid',$data->verify_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
				}
				$matrix['status']		= $data->is_verify;
			} elseif ($matrix['level'] == 4) {
				if((!isset($MatrixData[3]) || empty($MatrixData[3])) && !empty($data->checked_by)){
					$checkedArray['level']		= 2;
					$checkedArray['name']		= CompanyUser::where('companyuserid',$data->checked_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
					$checkedArray['action_time'] = INDIAN_DATE_TIME($data->checked_at);
					$checkedArray['time_diff'] 	= DIFF_IN_DAYS($data->audited_at,$data->checked_at);
					$checkedArray['status']		= $data->is_checked;
					array_push($approverMatrixData,$checkedArray);
				}
				if ($is_department_ho_approve > 0 && count($MatrixData) == 2) {
					if(!empty($data->is_ho_approve)) {
						$ho_verification_name 	= CompanyUser::where('companyuserid',$data->ho_approve_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
						$ho_approval_diff 		= "";
						if(!empty($data->verify_at)){
							$ho_approval_diff 	= DIFF_IN_DAYS($data->verify_at,$data->ho_approve_at);
						} else {
							$ho_approval_diff 	= DIFF_IN_DAYS($data->created_at,$data->ho_approve_at);
						}
					} else {
						$ho_verification_name 	= "";
						$ho_approval_diff 		= "";
					}
					$HoArray 		= array();
					$HoArray['level']		= 6;
					$HoArray['name']		= (!empty($ho_verification_name)) ? $ho_verification_name : HO_EMPTY_NAME;
					$HoArray['action_time'] = INDIAN_DATE_TIME($data->ho_approve_at);
					$HoArray['time_diff'] 	= $ho_approval_diff;
					$HoArray['status']		= $data->is_ho_approve;
					array_push($approverMatrixData,$HoArray);
				}
				if((!isset($MatrixData[3]) || empty($MatrixData[3])) && !empty($data->verify_by)){
					$verifiedArray['level']		= 3;
					$verifiedArray['name']		= CompanyUser::where('companyuserid',$data->verify_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
					$verifiedArray['action_time'] = INDIAN_DATE_TIME($data->checked_at);
					if(!empty($data->checked_at)){
						$matrix['time_diff'] 	= DIFF_IN_DAYS($data->checked_at,$data->verify_at);
					} else {
						$matrix['time_diff'] 	= DIFF_IN_DAYS($data->audited_at,$data->verify_at);
					}
					$verifiedArray['status']		= $data->is_verify;
					array_push($approverMatrixData,$verifiedArray);
				}
				$matrix['action_time'] 	= INDIAN_DATE_TIME($data->approve_at);
				if(!empty($data->verify_at)){
					$matrix['time_diff'] 	= DIFF_IN_DAYS($data->verify_at,$data->approve_at);
				} else {
					$matrix['time_diff'] 	= DIFF_IN_DAYS($data->audited_at,$data->approve_at);
				}
				if(!empty($data->approved_by)) {
					$matrix['name'] 		= CompanyUser::where('companyuserid',$data->approved_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
				}
				$matrix['status']		= $data->is_approve;
			}
			array_push($approverMatrixData, $matrix);
		}
		if ($data->accounting_status == 2) {
			$AccountingArray['level']		= 7;
			$AccountingArray['action_time'] = INDIAN_DATE_TIME($data->accounting_at);
			$AccountingArray['time_diff'] 	= DIFF_IN_DAYS($data->approve_at,$data->accounting_at);
			$AccountingArray['status']		= $data->accounting_status;
			$AccountingArray['name']		= (!empty($data->accounting_by_name)) ? $data->accounting_by_name : ACCOUNTING_EMPTY_NAME;
			array_push($approverMatrixData, $AccountingArray);
		}
		$data['approverMatrixData'] 	= $approverMatrixData;
		$data['approverMatrixCount'] 	= (isset($approverMatrixData) ? count($approverMatrixData):0);
		/*------------------------------------------------------------------*/
		
		############ LOGIC TO DISPLAY BUTTON IN VENDOR PO INVOICE ############
		$approved_by_name 	= (isset($data->approved_by_name) && (!empty($data->approved_by_name)) ? $data->approved_by_name : "");
		$checked_by_name 	= (isset($data->checked_by_name) && (!empty($data->checked_by_name)) ? $data->checked_by_name : "");
		$verified_by_name 	= (isset($data->verified_by_name) && (!empty($data->verified_by_name)) ? $data->verified_by_name : "");
		$created_by_type 	= (isset($data->created_by_type) && (!empty($data->created_by_type)) ? $data->created_by_type : "");
		$created_by 		= (isset($data->created_by) && (!empty($data->created_by)) ? $data->created_by : "");
		$is_approve 		= (isset($data->is_approve) && (!empty($data->is_approve)) ? $data->is_approve : 0);
		$approve_date 		= (isset($data->approve_date) && (!empty($data->approve_date)) ? $data->approve_date : 0);
		$created_by_name 	= '';
		if($created_by_type == COMPANY_USER_TYPE) {
			$created_by_name= CompanyUser::where('companyuserid',$created_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
		} else {
			$created_by_name= VendorMaster::where('id',$created_by)->value('name');
		}
		$CompanyHeadOfficeData= CompanyBranch::select(
										DB::raw("CONCAT(company_branches.address1,' ,', company_branches.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',zipcode) as com_register_office"),'company_branches.gst_no as com_register_gst_no')
										->where('company_id',$company_id)->where('is_head_qtr',1)
										->leftJoin("country_master", "company_branches.country", "=", "country_master.country_id")
										->leftJoin("state_master", "company_branches.state", "=", "state_master.state_id")
										->leftJoin("city_master", "company_branches.city", "=", "city_master.city_id")
										->first();
		$com_register_office= (isset($CompanyHeadOfficeData->com_register_office) && (!empty($CompanyHeadOfficeData->com_register_office)) ? $CompanyHeadOfficeData->com_register_office : "");
		$com_register_gst_no= (isset($CompanyHeadOfficeData->com_register_gst_no) && (!empty($CompanyHeadOfficeData->com_register_gst_no)) ? $CompanyHeadOfficeData->com_register_gst_no : "");

		$InvoiceItem		= self::invoiceItemData($invoice_id);
		$same_state_flag 	= (isset($InvoiceItem[0]['same_state_flag']) ? $InvoiceItem[0]['same_state_flag'] : 0);
		//$InvoiceDocument	= VendorPO::invoiceDocumentData($po_id);
		$InvoiceDocument	= VendorPO::singleinvoiceDocumentData($invoice_id);
		$other_supporting_document = [];
		$other_document	= VendorInvoiceDocument::where('invoice_id',$invoice_id)->get();
		if(!empty($other_document)){
			foreach($other_document as $vd_key=>$vd_value) {
				$other_supporting_document[] = (isset($vd_value->document) && (!empty($vd_value->document)) ? MediaMaster::getMediaFromStorageById($vd_value->document) : []);
			}
		}
		$company_logo_URL 	= "";
		$companyLogo 		= $data->company_logo;
		
		if($companyLogo > 0) {
			$companyLogoData= MediaMaster::find($companyLogo);
			if($companyLogoData) {
				$company_logo_URL = url('/')."/storage/".$companyLogoData->image_path."/".$companyLogoData->server_name;
			}
		}
		/*------------- Dispatch Data--------------*/
		if (isset($data['lr_record_id']) && $data['lr_record_id'] > 0 && !empty($po_created_by)) {
			$excludingDispatch 	= VendorDispatch::select(DB::raw("group_concat(Dispatch_ID) as Dispatch_IDs"))->where('po_id',$po_id)->where('invoice_id','!=',$invoice_id)->first();
			$existingDispatch 	= VendorDispatch::select(DB::raw("group_concat(Dispatch_ID) as Dispatch_IDs"))->where('po_id',$po_id)->where('invoice_id',$invoice_id)->first();
			$existingDispatchArray = explode(',', $existingDispatch->Dispatch_IDs);
			if (isset($data['creater_status']) && $data['creater_status'] == 'I' && !empty($data['creater_assign_to'])) {
				$assign_user_orange_code = CompanyUser::where('companyuserid',$data['creater_assign_to'])->value('orange_hrms_code');
				$data['dispachData'] 	= VendorDispatch::getDispatchData($assign_user_orange_code,$po_id,$excludingDispatch->Dispatch_IDs);
			} else {
				$orange_hrms_code 	= CompanyUser::where('companyuserid',$po_created_by)->value('orange_hrms_code');
				$data['dispachData'] 	= VendorDispatch::getDispatchData($orange_hrms_code,$po_id,$excludingDispatch->Dispatch_IDs);
			}
			if(!empty($data['dispachData'])) {
				foreach ($data['dispachData'] as $dispatch) {
					if($dispatch->vehicle_cost_type == PER_TONNE_ACTUAL_CAPACITY) {
						$dispatch->qty = $dispatch->Dispatch_Qty;
					} else {
						$dispatch->qty = '1';
					}
					if(in_array($dispatch->Dispatch_ID, $existingDispatchArray)) {
						$dispatch->is_existing = 1;
					} else {
						$dispatch->is_existing = 0;
					}
				}
			}
			$dispatchData = VendorDispatch::where('invoice_id',$invoice_id)->get();
			$data['invoiceDispatchList'] 		= (!empty($dispatchData) ? $dispatchData : array());
			$data['transporter_qty_editable'] 	= TRANSPORTER_INVOICE_QTY_EDITABLE;
		
			$vendor_po_item 	= VendorPOItem::select('vendor_po_item.*','PM.title','PM.description as product_description','PM.is_approve as item_is_approve',
														'PM.cgst as product_cgst','PM.sgst as product_sgst','PM.igst as product_igst',
														'CP.para_value as uom_name',
													DB::raw("RemainInvoiceQty(vendor_po_item.item_id,vendor_po_item.po_id) as remain_qty"))
									->leftjoin('product_master as PM','PM.id','vendor_po_item.item_id')
									->leftjoin('company_parameter as CP','CP.para_id','vendor_po_item.uom')
									->where('vendor_po_item.po_id',$po_id)
									->get();
			$data['vendor_po_item'] 				= $vendor_po_item;
		}

		/*------------------------------------------*/
		$data['shipping_address']				= (isset($data['po_shipping_address']) && !empty($data['po_shipping_address']) ? $data['po_shipping_address'] : $data['invoice_shipping_address']);
		$data['company_logo']					= $company_logo_URL;
		$data['po_advance_amount']				= $po_advance_amount;
		$data['remaining_adv_amount']			= $po_advance_amount - $total_invoice_advance_amount;
		$data['total_invoice_advance_amount']	= $total_invoice_advance_amount;
		$data['total_amount']					= $total_amount;
		$data['InvoiceItem'] 					= $InvoiceItem;
		$data['mobile'] 						= $vendor_mobile;
		$data['invoice_copy'] 					= $invoice_copy;
		$data['delivery_chalan'] 				= $delivery_chalan;
		$data['eway_bill'] 						= $eway_bill;
		$data['built_in'] 						= $built_in;
		$data['webridge'] 						= $webridge;
		$data['front_stamp'] 					= $front_stamp;
		$data['back_stamp'] 					= $back_stamp;
		$data['InvoiceDocument'] 				= $InvoiceDocument;
		$data['other_supporting_document'] 		= $other_supporting_document;
		$data['created_date'] 					= $created_date;
		$data['po_created_date'] 				= $po_created_date;
		$data['approve_date'] 					= (isset($is_msme_act) && $is_msme_act == 1) ? date('Y-m-d',strtotime('-'.MSME_INVOICE_DATE_ALLOW)) : $approve_date;
		$data['approve_by_name'] 				= $approved_by_name;
		$data['checked_by_name'] 				= $checked_by_name;
		$data['verify_by_name'] 				= $verified_by_name;
		$data['create_by_name'] 				= $created_by_name;
		$data['same_state_flag'] 				= ($same_state_flag == 1) ? true : false;
		$data['status_name'] 					= $status_name;
		$data['com_register_office']			= $com_register_office;
		$data['com_register_gst_no']			= $com_register_gst_no;
		$data['isItemDescriptionEdit']			= true;
		$data['isGenerateFromQuote']			= $isGenerateFromQuote;
		$data['invoice_url'] 					= $invoice_copy;
		$data['payment_reciept'] 				= url('api/company/po-pdf')."/".encode($po_id).".pdf";
		$data['po_pdf_url'] 					= url('api/company/invoice-pdf')."/".encode($invoice_id);
		$data['can_audit'] 						= 0;

		if(((!empty($data->po_created_by) && $data->po_created_by == $user_id && $user_type == COMPANY_USER_TYPE) || (isset($MatrixData[1]) && in_array($user_id, $MatrixData[1]) && $user_type == COMPANY_USER_TYPE)) && $data->is_audited == 0){
			$data['can_audit'] = 1;
		}
		if(count($MatrixData) == 1 && isset($MatrixData[4]) && in_array($user_id, $MatrixData[4]) && ($approve_flag) && ($isInvoiceApproveRight) && $user_type == COMPANY_USER_TYPE) {
			$data["approve_flag"] 	   = 1;
			$data['can_audit_approve'] = 1;
		}
		$data['turn_around_time'] 	= (!empty($data['created_at']) && !empty($data['approve_at']) && ($status_name != 2)) ? DIFF_IN_DAYS($data['created_at'],$data['approve_at']) : ""; 

		// echo "<pre>"; print_r($data->toArray()); die();

		return $data;
	}

	/*
	Use 	: po item data
	Date 	: 02 March 2022
	Author 	: Hasmukhi
	*/
	public static function invoiceItemData($invoice_id=0)
	{
		$vendor_invoice_item = VendorInvoiceItemDetail::select('vendor_invoice_item_detail.*',
																'PM.title',
																DB::raw("IF(HCM.hsn_code IS NULL or HCM.hsn_code = '', PM.hsn_code, HCM.hsn_code) as hsn_code"),
																'PM.description as product_description',
																'PM.is_approve as item_is_approve',
																DB::raw("RemainInvoiceQty(vendor_invoice_item_detail.po_item_id,VPIM.po_id) as remain_qty"),
																'CP.para_value as uom_name',
																'PM.cgst as product_cgst',
																'PM.sgst as product_sgst',
																'PM.igst as product_igst',
																\DB::raw("CONCAT(NSEM.ons_code,'-',NSEM.name) as expense_type"),
																\DB::raw("CONCAT(NSTSM.section_name) as tds_section_type"))
							->leftjoin('vendor_po_invoice_master as VPIM','VPIM.id','vendor_invoice_item_detail.invoice_id')
							->leftjoin('product_master as PM','PM.id','vendor_invoice_item_detail.item_id')
							->leftjoin('hsn_code_master as HCM','HCM.id','vendor_invoice_item_detail.hsn_code_id')
							->leftjoin('company_parameter as CP','CP.para_id','vendor_invoice_item_detail.uom')
							->leftjoin('net_suit_expense_master as NSEM','NSEM.id','vendor_invoice_item_detail.net_suit_expense_type')
							->leftjoin('net_suit_tds_section_master as NSTSM','vendor_invoice_item_detail.net_suit_tds_section_type','NSTSM.id')
							->where('vendor_invoice_item_detail.status',1)
							->where('vendor_invoice_item_detail.invoice_id',$invoice_id)
							->get();

		foreach($vendor_invoice_item as $vpi_key=>$vpi_value) {
			$cgst_amount								= (isset($vpi_value->cgst_amount) && (!empty($vpi_value->cgst_amount)) ? $vpi_value->cgst_amount : 0);
			$sgst_amount								= (isset($vpi_value->sgst_amount) && (!empty($vpi_value->sgst_amount)) ? $vpi_value->sgst_amount : 0);
			$igst_amount								= (isset($vpi_value->igst_amount) && (!empty($vpi_value->igst_amount)) ? $vpi_value->igst_amount : 0);
			$po_cgst									= (isset($vpi_value->cgst) && (!empty($vpi_value->cgst)) ? $vpi_value->cgst : 0);
			$po_sgst									= (isset($vpi_value->sgst) && (!empty($vpi_value->sgst)) ? $vpi_value->sgst : 0);
			$po_igst									= (isset($vpi_value->igst) && (!empty($vpi_value->igst)) ? $vpi_value->igst : 0);
			$gst_amount									= (isset($vpi_value->gst_amount) && (!empty($vpi_value->gst_amount)) ? $vpi_value->gst_amount : 0);
			$gross_amount								= (isset($vpi_value->gross_amount) && (!empty($vpi_value->gross_amount)) ? $vpi_value->gross_amount : 0);
			$net_amount									= (isset($vpi_value->net_amount) && (!empty($vpi_value->net_amount)) ? $vpi_value->net_amount : 0);
			$product_cgst								= (isset($vpi_value->product_cgst) && (!empty($vpi_value->product_cgst)) ? $vpi_value->product_cgst : 0);
			$product_sgst								= (isset($vpi_value->product_sgst) && (!empty($vpi_value->product_sgst)) ? $vpi_value->product_sgst : 0);
			$product_igst								= (isset($vpi_value->product_igst) && (!empty($vpi_value->product_igst)) ? $vpi_value->product_igst : 0);
			$po_cgst									= (isset($vpi_value->cgst) && (!empty($vpi_value->cgst)) ? $vpi_value->cgst : 0);
			$po_sgst									= (isset($vpi_value->sgst) && (!empty($vpi_value->sgst)) ? $vpi_value->sgst : 0);
			$po_igst									= (isset($vpi_value->igst) && (!empty($vpi_value->igst)) ? $vpi_value->igst : 0);
			$qty										= (isset($vpi_value->qty) && (!empty($vpi_value->qty)) ? $vpi_value->qty : 0);			
			$rate										= (isset($vpi_value->rate) && (!empty($vpi_value->rate)) ? $vpi_value->rate : 0);
			$cgst										= (isset($vpi_value->cgst) && (!empty($vpi_value->cgst)) ? $vpi_value->cgst : 0);
			$sgst										= (isset($vpi_value->sgst) && (!empty($vpi_value->sgst)) ? $vpi_value->sgst : 0);
			$igst										= (isset($vpi_value->igst) && (!empty($vpi_value->igst)) ? $vpi_value->igst : 0);
			$igst										= (isset($vpi_value->igst) && (!empty($vpi_value->igst)) ? $vpi_value->igst : 0);
			$item_is_approve							= (isset($vpi_value->item_is_approve) ? $vpi_value->item_is_approve : "0");
			$description								= (isset($vpi_value->description) && (!empty($vpi_value->description)) ? $vpi_value->description : '');
			$vendor_invoice_item[$vpi_key]["cgst_title"] 	= "CGST";
			$vendor_invoice_item[$vpi_key]["sgst_title"] 	= "SGST";
			$vendor_invoice_item[$vpi_key]["igst_title"] 	= "IGST";
			$vendor_invoice_item[$vpi_key]["cgst_amount"] 	= $cgst_amount;
			$vendor_invoice_item[$vpi_key]["sgst_amount"] 	= $sgst_amount;
			$vendor_invoice_item[$vpi_key]["igst_amount"] 	= $igst_amount;
			$vendor_invoice_item[$vpi_key]["gst_amount"] 	= $gst_amount;
			$vendor_invoice_item[$vpi_key]["gross_amount"] 	= $gross_amount;
			$vendor_invoice_item[$vpi_key]["net_amount"] 	= $net_amount;
			$vendor_invoice_item[$vpi_key]["qty"] 			= $qty;
			$vendor_invoice_item[$vpi_key]["rate"] 			= $rate;
			$vendor_invoice_item[$vpi_key]["cgst"] 			= $po_cgst;
			$vendor_invoice_item[$vpi_key]["sgst"] 			= $po_sgst;
			$vendor_invoice_item[$vpi_key]["igst"] 			= $po_igst;
			$vendor_invoice_item[$vpi_key]["po_cgst"] 		= $po_cgst;
			$vendor_invoice_item[$vpi_key]["po_sgst"] 		= $po_sgst;
			$vendor_invoice_item[$vpi_key]["po_igst"] 		= $po_igst;
			$vendor_invoice_item[$vpi_key]["is_approve"] 	= $item_is_approve;
			$vendor_invoice_item[$vpi_key]["description"] 	= $description;
		}
		// dd($vendor_invoice_item);
		return $vendor_invoice_item;
	}

	/*
	Use 	: Invoice Approval
	Date 	: 26 April 2022
	Author 	: Hasmukhi
	*/
	public static function approveInvoice($request,$invoice_id,$user_id,$user_type)
	{
		try{
			$InvoiceData 	= self::find($invoice_id);
			$user_id_data 	= UserIdByUserType($user_type);
			$user_name_data	= UserNameByUserType($user_type);
			$remark 		= (isset($request->remark) && (!empty($request->remark)) ? $request->remark : NULL);
			$approve_flag 	= (isset($request->approve_flag) && (!empty($request->approve_flag)) ? $request->approve_flag : 0);
			$ho_approve_flag 	= (isset($request->ho_approve_flag) && (!empty($request->ho_approve_flag)) ? $request->ho_approve_flag : 0);
			$verify_flag 	= (isset($request->verify_flag) && (!empty($request->verify_flag)) ? $request->verify_flag : 0);
			$checked_flag 	= (isset($request->checked_flag) && (!empty($request->checked_flag)) ? $request->checked_flag : 0);
			$audited_flag 	= (isset($request->audited_flag) && (!empty($request->audited_flag)) ? $request->audited_flag : 0);
			$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$invoice_data_id= 0;
			$title 			= '';
			$message 		= '';
			$invoice_generated_by_login_user = false;
			$cost_type 		= (isset($InvoiceData->cost_type) && (!empty($InvoiceData->cost_type)) ? $InvoiceData->cost_type : 0);
			$po_id 			= (isset($InvoiceData->po_id) && !empty($InvoiceData->po_id)) ? $InvoiceData->po_id : 0;
			$poData 		= VendorPO::where('id',$po_id)->first();
			$po_created_by 	= (isset($poData->created_by) && !empty($poData->created_by)) ? $poData->created_by : 0;
			$po_created_type = (isset($poData->created_by_type) && !empty($poData->created_by_type)) ? $poData->created_by_type : 0;
			$ho_approver_id =	0;
			if(!empty($InvoiceData)) {
				UserActivityMatrixMaster::UpdateRecordStatus($invoice_id,USER_ACTIVITY_MATRIX_INVOICE,$user_id,$status);
				$invoice_reference_no 				= ($InvoiceData) ? $InvoiceData->invoice_reference_no : "";
				$is_audited 						= (isset($InvoiceData->is_audited)) ? $InvoiceData->is_audited : 0;
				if($approve_flag == 1) {
					$InvoiceData->is_approve 		= $request->status;
					$InvoiceData->approved_by 		= $user_id;
					$InvoiceData->approve_at 		= CURRENTDATETIME();
					$InvoiceData->stage 			= APPROVER;
	 				$InvoiceData->status 			= $request->status;
	 				if(isset($request->two_status)){
	 					$InvoiceData->is_audited 		= $request->status;
						$InvoiceData->audited_by 		= $user_id;
						$InvoiceData->audited_at 		= CURRENTDATETIME();
	 				}
	 				$InvoiceData->remark 			= $remark;
	 			} else if($ho_approve_flag == 1) {
					$InvoiceData->is_ho_approve 	= $request->status;
					$InvoiceData->ho_approve_by 	= $user_id;
					$InvoiceData->ho_approve_at 	= CURRENTDATETIME();
					$InvoiceData->stage 			= VERIFIER;
					$InvoiceData->status 			= 5;
					$InvoiceData->remark 			= $remark;
					if($request->status == 2) {
						$InvoiceData->status 		= $request->status;
					}
				} else if($verify_flag == 1) {
					$InvoiceData->is_verify 		= $request->status;
					$InvoiceData->verify_by 		= $user_id;
					$InvoiceData->verify_at 		= CURRENTDATETIME();
					$InvoiceData->stage 			= VERIFIER;
					$InvoiceData->status 			= 5;
					$InvoiceData->remark 			= $remark;
					if($request->status == 2) {
						$InvoiceData->status 		= $request->status;
					}
				} else if($checked_flag ==  1) {
					$InvoiceData->is_checked 		= $request->status;
					$InvoiceData->checked_by 		= $user_id;
					$InvoiceData->checked_at 		= CURRENTDATETIME();
					$InvoiceData->stage 			= CHECKER;
					$InvoiceData->status 			= 4;
					$InvoiceData->remark 			= $remark;
					if($request->status == 2) {
						$InvoiceData->status 		= $request->status;
					}
				} else if($audited_flag == 1) {
					$InvoiceData->business_segment 	= $request->business_segment;
					$InvoiceData->is_audited 	= $request->status;
					$InvoiceData->audited_by 	= $user_id;
					$InvoiceData->audited_at 	= CURRENTDATETIME();
					$InvoiceData->remark 		= $remark;
					if($request->status == 2) {
						$InvoiceData->status 	= $request->status;
					}
				}
				if($InvoiceData->save()) {
					$invoice_data_id 	= $InvoiceData->id;
					$invoice_no 		= $InvoiceData->invoice_no;
					$inv_user_type		= (isset($InvoiceData->created_by_type) && !empty($InvoiceData->created_by_type)) ? $InvoiceData->created_by_type : 0;
					$po_id 				= (isset($InvoiceData->po_id) && !empty($InvoiceData->po_id)) ? $InvoiceData->po_id : 0;
					$net_amount 		= (isset($InvoiceData->net_amount) && !empty($InvoiceData->net_amount)) ? $InvoiceData->net_amount : 0;
					if($inv_user_type == VENDOR_TYPE) {
						$created_by 	= (!empty($po_id)) ? VendorPO::where('id',$po_id)->value('created_by') : 0;
					} else {
						$created_by 	= (isset($InvoiceData->created_by) && !empty($InvoiceData->created_by)) ? $InvoiceData->created_by : 0;
					}
					if(!empty($InvoiceData)) {
						$po_id 			= (isset($InvoiceData->po_id) && (!empty($InvoiceData->po_id)) ? $InvoiceData->po_id : 0);
						$poData 		= VendorPO::where('id',$po_id)->first();
						$po_net_amount 	= (isset($poData->net_amount) && !empty($poData->net_amount)) ? $poData->net_amount : 0;
						$MsgParams 		= ["NO" => $invoice_reference_no,'NAME' => $user_name_data];
						$TitleParams 	= ["NO" => $invoice_reference_no];
						$vendor_id 		= (isset($poData->vendor_id) && (!empty($poData->vendor_id)) ? $poData->vendor_id : 0);
						$vendor_data 	= VendorMaster::find($vendor_id);
						$vendor_name	= (!empty($vendor_data) ? $vendor_data->name : "Vendor");
						$mobile 		= (!empty($vendor_data) ? $vendor_data->mobile : "");
						$invoice_id 	= (isset($InvoiceData->id) && (!empty($InvoiceData->id)) ? $InvoiceData->id : 0);
						if($status == 2){
							if(!empty($po_id)){
								VendorPO::where('id',$po_id)->update(['is_completed' => 0]);
							}
							$smsactionid	= (new SendSMSAction)->invoiceRejected;
							$sms_text 		= trans('message.REJECT_INVOICE',['VENDOR' => $vendor_name,"NO"=>$invoice_reference_no]);
							SendSMS::sendMessage($vendor_id, $smsactionid, $mobile, VENDOR_TYPE, REJECT_INVOICE,NULL, NULL, $sms_text);
							############# SEND PUSH NOTIFICATION ######
							$title 					= trans('message.REJECT_INVOICE_TITLE',$TitleParams);
							$message 				= trans('message.REJECT_INVOICE_MESSAGE',$MsgParams);
							$notification_action_id = (new PushNotificationAction)->actionInvoiceApprove;
							$customeData 			= array("id" => $invoice_data_id,"status"=>$notification_action_id);
							$PushData 				= UserPriceMatrix::GetLevelWiseMatrixList($created_by,$net_amount);
							if(!empty($PushData)){
								foreach($PushData as $key => $value){
									if($value == $created_by){
										PushNotification::sendPushNotificationToUser($user_id,$created_by,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$invoice_data_id,$notification_action_id,"vendor_po_invoice_master",$title,$message,$customeData);
									}
								}
							}
							############# SEND PUSH NOTIFICATION TO VENDOR #######
							$customeData = array("id" => $invoice_data_id,"status"=>$notification_action_id);
							PushNotification::sendPushNotificationToUser($user_id,$vendor_id,COMPANY_USER_TYPE,VENDOR_TYPE,$invoice_data_id,$notification_action_id,"vendor_po_invoice_master",$title,$sms_text,$customeData);
							$remark = "Invoice Rejected";
							SaveCompanyActionLog((new CompanyLog)->actionVendorInvoiceRejected,$invoice_data_id,$remark,"vendor_po_invoice_master",$user_id_data,$user_name_data);
							############# SEND PUSH NOTIFICATION TO VENDOR #######
							############# SEND PUSH NOTIFICATION ######
						}else{
							if($approve_flag == 1) {
								$smsactionid= (new SendSMSAction)->invoiceBook;
								$sms_text 	= trans('message.BOOKING_INVOICE',['NAME' => $vendor_name]);
								$title_cu	= ($status == 1) ? trans('message.APPROVE_INVOICE_TITLE',$TitleParams) :  trans('message.REJECT_INVOICE_TITLE',$TitleParams);
								$message_cu	= ($status == 1) ? trans('message.APPROVE_INVOICE_MESSAGE',$MsgParams) :   trans('message.REJECT_INVOICE_MESSAGE',$MsgParams);
								$remark 	= ($status == 1) ? "Invoice approved" : "Invoice rejected";
								if(!empty($vendor_id)) {
									$notification_action_id 	= (new PushNotificationAction)->actionInvoiceApproveToVendor;
									$title 		= ($status == 1) ? trans('message.APPROVE_INVOICE_TITLE',$TitleParams) :  trans('message.REJECT_INVOICE_TITLE',$TitleParams);
									$message 	= ($status == 1) ? trans('message.APPROVE_INVOICE_MESSAGE_VENDOR',$MsgParams) :   trans('message.REJECT_INVOICE_MESSAGE',$MsgParams);
									$remark 	= ($status == 1) ? "Invoice approved" : "Invoice rejected";
									$customeData= array("id" => $invoice_id,"status"=>$notification_action_id);
									SendSMS::sendMessage($vendor_id, $smsactionid, $mobile, VENDOR_TYPE, BOOKING_INVOICE,NULL, NULL, $sms_text);
									PushNotification::sendPushNotificationToUser($user_id,$vendor_id,COMPANY_USER_TYPE,VENDOR_TYPE,$invoice_id,$notification_action_id,"vendor_po_invoice_master",$title,$message,$customeData);
								}
								SaveCompanyActionLog((new CompanyLog)->actionInvoiceApprove,$invoice_data_id,$remark,"vendor_po_invoice_master",$user_id_data,$user_name_data);
							} elseif($ho_approve_flag == 1) {
								$notification_action_id = (new PushNotificationAction)->actionInvoiceApprove;
								$title_cu 		= ($status == 1) ? trans('message.HO_VERIFY_INVOICE_TITLE',$TitleParams) :  trans('message.REJECT_INVOICE_TITLE',$TitleParams);
								$message_cu		= ($status == 1) ? trans('message.HO_VERIFY_INVOICE_MESSAGE',$MsgParams) :   trans('message.REJECT_INVOICE_MESSAGE',$MsgParams);
								$remark 		= ($status == 1) ? "HO Invoice verified" : "HO Invoice rejected";
								$customeData= array("id" => $invoice_id,"status"=>$notification_action_id);
								SaveCompanyActionLog((new CompanyLog)->actionVendorInvoiceVerify,$invoice_data_id,$remark,"vendor_po_invoice_master",$user_id_data,$user_name_data);
							} elseif($verify_flag == 1) {
								$notification_action_id = (new PushNotificationAction)->actionInvoiceApprove;
								$title_cu 		= ($status == 1) ? trans('message.APPROVE_VERIFY_INVOICE_TITLE',$TitleParams) :  trans('message.REJECT_INVOICE_TITLE',$TitleParams);
								$message_cu		= ($status == 1) ? trans('message.APPROVE_VERIFY_INVOICE_MESSAGE',$MsgParams) :   trans('message.REJECT_INVOICE_MESSAGE',$MsgParams);
								$remark 		= ($status == 1) ? "Invoice verified" : "Invoice rejected";
								$customeData= array("id" => $invoice_id,"status"=>$notification_action_id);
								SaveCompanyActionLog((new CompanyLog)->actionVendorInvoiceVerify,$invoice_data_id,$remark,"vendor_po_invoice_master",$user_id_data,$user_name_data);
							} else if($checked_flag ==  1) {
								$title_cu		= ($status == 1) ? trans('message.APPROVE_CHECK_INVOICE_TITLE',$TitleParams) :  trans('message.REJECT_INVOICE_TITLE',$TitleParams);
								$message_cu		= ($status == 1) ? trans('message.APPROVE_CHECK_INVOICE_MESSAGE',$MsgParams) :   trans('message.REJECT_INVOICE_MESSAGE',$MsgParams);
								$remark 		= ($status == 1) ? "Invoice checked" : "Invoice checked";
								SaveCompanyActionLog((new CompanyLog)->actionVendorInvoiceChecked,$invoice_data_id,$remark,"vendor_po_invoice_master",$user_id_data,$user_name_data);
							}elseif($audited_flag == 1){
								$title_cu		= ($status == 1) ? trans('message.APPROVE_AUDIT_INVOICE_TITLE',$TitleParams) :  trans('message.REJECT_INVOICE_TITLE',$TitleParams);
								$message_cu		= ($status == 1) ? trans('message.APPROVE_AUDIT_INVOICE_MESSAGE',$MsgParams) :   trans('message.REJECT_INVOICE_MESSAGE',$MsgParams);
								$remark 		= "Invoice Audited";
								SaveCompanyActionLog((new CompanyLog)->actionVendorInvoiceAudited,$invoice_data_id,$remark,"vendor_po_invoice_master",$user_id_data,$user_name_data);
							}
							############# SEND PUSH NOTIFICATION ######
							$notification_action_id = (new PushNotificationAction)->actionInvoiceApprove;
							$customeData 			= array("id" => $invoice_data_id,"status"=>$notification_action_id);
							$PushData 				= UserPriceMatrix::GetLevelWiseMatrixList($created_by,$net_amount);
							ksort($PushData);

							if ((count($PushData)  == 2 && $audited_flag == 1) || (count($PushData)  == 3 && $audited_flag == 1) || (count($PushData)  == 4 && $checked_flag == 1)) {
								$is_department_ho_approve 	= self::checkHoApprovalDepartment($invoice_id,$inv_user_type);
								if(!empty($is_department_ho_approve) && $is_department_ho_approve > 0) {
									$department_id 		= CompanyUser::where('companyuserid',$created_by)->value('department_id');
									$ho_approver_data 	= CompanyGroupRightsTransaction::getHoApproverId((new CompanyTransaction)->TrnHOApprovalRights,$department_id);
									$ho_approver_id 	= (isset($ho_approver_data->companyuserid) && (!empty($ho_approver_data->companyuserid)) ? $ho_approver_data->companyuserid : 0);
									if(!empty($ho_approver_id) && $ho_approver_id > 0){
										$customeData 	= array("id" => $po_id,"status"=>$notification_action_id);
										PushNotification::sendPushNotificationToUser($user_id,$ho_approver_id,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$invoice_data_id,$notification_action_id,"vendor_po_invoice_master",$title_cu,$message_cu,$customeData);
									}
								}
							}
							if(!empty($PushData)){
								$notify_flag = 0;
								foreach($PushData as $key => $value){
									if($ho_approver_id == 0){
										if($value == $user_id){
											$notify_flag = 1;
										}
										if($value != $user_id){
											if($notify_flag == 1){
												PushNotification::sendPushNotificationToUser($user_id,$value,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$invoice_data_id,$notification_action_id,"vendor_po_invoice_master",$title_cu,$message_cu,$customeData);
												$notify_flag = 0;
											}
										}
									}
									if($value == $created_by && $value != $user_id){
										PushNotification::sendPushNotificationToUser($user_id,$created_by,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$invoice_data_id,$notification_action_id,"vendor_po_invoice_master",$title_cu,$message_cu,$customeData);
									}
								}
								if($ho_approve_flag == 1) {
									$hoNotificationTo = (isset($PushData[3]) && !empty($PushData[3])) ? $PushData[3] : $PushData[4];
									PushNotification::sendPushNotificationToUser($user_id,$hoNotificationTo,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$invoice_data_id,$notification_action_id,"vendor_po_invoice_master",$title_cu,$message_cu,$customeData);
								}
							}
							############# SEND PUSH NOTIFICATION ######
						}
					}
				}
			}
			return $invoice_data_id;
		}catch(\Exception $e){
			prd($e->getMessage());
		}
			
	}

	/*
	Use 	: Invoice item count
	Date 	: 25 May 2022
	Author 	: Hasmukhi
	*/
	public static function invoiceItemCount($po_id=0)
	{
		$VendorInvoiceData 	= VendorInvoiceItemDetail::select(DB::raw('COUNT(vendor_invoice_item_detail.item_id) as invoice_item_count'))
													->leftjoin('vendor_po_invoice_master as VPIM','VPIM.id','vendor_invoice_item_detail.invoice_id')
													->leftjoin('vendor_po as VP','VP.id','VPIM.po_id')
													->groupBy('VPIM.po_id')
													->where('VPIM.po_id',$po_id)
													->first();
		$invoice_item_count	= (isset($VendorInvoiceData->invoice_item_count) && (!empty($VendorInvoiceData->invoice_item_count)) ? $VendorInvoiceData->invoice_item_count : 0 );
		return $invoice_item_count;
	}

	/*
	Use 	: get invoice number
	Date 	: 07 June 2022
	Author 	: Hasmukhi
	*/
	public static function getInvoiceNumber($invoice_id) {
		$po_number = self::where('id',$invoice_id)->value('invoice_no');
		return $po_number;
	}

	/*
	Use 	: Store invoice Accounting effect
	Date 	: 14 Sep 2022
	Author 	: Axay Shah
	*/
	public static function StoreInvoiceAccountingData($request) {
		$invoice_id 		= (isset($request->invoice_id) && !empty($request->invoice_id)) ? $request->invoice_id : 0;
		$item_data 			= (isset($request->item_data) && !empty($request->item_data)) ? json_decode($request->item_data) : array();
		$net_suit_class_id 	= (isset($request->net_suit_class_id) && !empty($request->net_suit_class_id)) ? $request->net_suit_class_id : 0;
		$net_suit_department_id = (isset($request->net_suit_department_id) && !empty($request->net_suit_department_id)) ? $request->net_suit_department_id : 0;
		$tds_data 				= (isset($request->tds_data) && !empty($request->tds_data)) ? json_decode($request->tds_data) : array();
		$business_segment 		= (isset($request->business_segment) && !empty($request->business_segment)) ? $request->business_segment : 0;
		$tds_remark 			= (isset($request->tds_remark) && !empty($request->tds_remark)) ? $request->tds_remark : '';
		$user_id 				= (isset($request->user->companyuserid) && (!empty($request->user->companyuserid)) ? $request->user->companyuserid : "");
		$user_id_data 			= UserIdByUserType(COMPANY_USER_TYPE);
		$user_name_data			= UserNameByUserType(COMPANY_USER_TYPE);
		$data = self::find($invoice_id);
		if($data){
			$data->net_suit_department_id 	= $net_suit_department_id;
			$data->net_suit_class_id 		= $net_suit_class_id;
			$data->tds_remark 				= $tds_remark;

			$vendor_id 		= (isset($data->vendor_id) && (!empty($data->vendor_id)) ? $data->vendor_id : 0);
			$vendor_data 	= VendorMaster::select('*',DB::raw("CP.para_value as payment_terms_name"))->leftjoin('company_parameter as CP','CP.para_id',"vendor_master.payment_terms")->where('vendor_master.id',$vendor_id)->first();
			$vendor_name	= (!empty($vendor_data) ? $vendor_data->name : "Vendor");
			$mobile 		= (!empty($vendor_data) ? $vendor_data->mobile : "");
			$payment_terms_name = (isset($vendor_data->payment_terms_name) && !empty($vendor_data->payment_terms_name) ? $vendor_data->payment_terms_name : "");

			/*------------------- Get Payment date ---------------------*/
			$data->payment_date 		= self::paymentdate($payment_terms_name);
			$data->business_segment 	= $business_segment;
			$data->accounting_status 	= 1;
			$data->accounting_by 		= $user_id;
			$data->accounting_at 		= date("Y-m-d H:i:s");
			$request->merge(['vendor_id' => $vendor_id,'invoice_date' => $data->invoice_date]);
			$tds_amount = TdsSectionRules::CalculateTDS($request,1);
			if(!empty($tds_amount) && $tds_amount > 0) {
				$data->tds_amount = $tds_amount;
				if($tds_amount >= $data->net_amount) {
					$data->tds_amount = $data->net_amount;
					$data->net_amount = 0;
				} else {
					$data->net_amount = $data->net_amount - $tds_amount;
				}
			}

			if($data->save()){
				if(!empty($item_data)){
					foreach($item_data as $key => $value){
						VendorInvoiceItemDetail::where("id",$value->id)->update(["net_suit_expense_type" => $value->net_suit_expense_id]);
					}
				}
				if(!empty($tds_data)){
					foreach($tds_data as $key => $value){
						VendorInvoiceItemDetail::where("id",$value->id)->update(["net_suit_tds_section_type" => $value->net_suit_tds_section]);
					}
				}
				$MsgParams 		= ["NO" => $data->invoice_reference_no,'NAME' => $user_name_data];
				$TitleParams 	= ["NO" => $data->invoice_reference_no];
				$title 			= trans('message.ACCOUNTING_INVOICE_TITLE',$TitleParams);
				$message 		= trans('message.ACCOUNTING_INVOICE_MESSAGE',$MsgParams);
				$notification_action_id = (new PushNotificationAction)->actionInvoiceApproveToVendor;
				$customeData 	= array("id" => (int)$invoice_id,"status"=>(int)$notification_action_id);
				PushNotification::sendPushNotificationToUser($user_id,$vendor_id,COMPANY_USER_TYPE,VENDOR_TYPE,$invoice_id,$notification_action_id,"vendor_po_invoice_master",$title,$message,$customeData);
				SaveCompanyActionLog((new CompanyLog)->actionInvoiceStoreAccounting,$invoice_id,"Store Invoice Accounting Data","vendor_po_invoice_master",$user_id_data,$user_name_data);
			}
			return true;
		}
		return false;;
	}

	/*
	Use 	: Calculate Payment Date
	Date 	: 30 Sep 2022
	Author 	: Arun Baghel
	*/
	public static function paymentdate($payment_terms_name){
		$payment_day 	= 'next '.PAYMENT_DAY;
		$date 			= date_create(date('Y-m-d'));
		$payment_date 	= '';
		if($payment_terms_name == 'Immediate'){
			$payment_date = date('Y-m-d');
		} elseif ($payment_terms_name == 'Milestone') {
			$payment_date = '';
		} else {
			date_add($date,date_interval_create_from_date_string($payment_terms_name));
			$term_date 		= date_format($date,"Y-m-d");
			$payment_date 	= date('Y-m-d', strtotime($payment_day, strtotime($term_date)));
		}
		return $payment_date;
	}
	/*
	Use 	: Invoice List on Web
	Author 	: Arun
	Date	: 01 November 2022
	*/
	public static function accountingListWeb($request,$user_type=0,$user_id=0) {

		$data 			= self::invoiceList($request,$user_type,$user_id);
		$totalRecord 	= self::invoiceList($request,$user_type,$user_id,1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" => $totalRecord,
				"recordsFiltered" => $totalRecord,
			])
			->addIndexColumn()
			->editColumn('invoice_reference_no',function($row) use($user_type) {
				$routeVendorInvDetail	= ($user_type == COMPANY_USER_TYPE) ? route("company.po.invoice.detail",["id"=>encode($row["invoice_id"])]) : route("vendor.po.invoice.detail",["id"=>encode($row["invoice_id"])]);
				$linktext 				= '<a title="View Invoice Details" data-toggle="tooltip" class="text-primary view-details text-sm"  href="'.$routeVendorInvDetail.'" target="_blank" ><b class="text-sm">'.$row->invoice_reference_no.'</b></a>';
				return $linktext;
			})
			->editColumn('vendor_code',function($row) use($user_type) {
				if($user_type == COMPANY_USER_TYPE) {
					$linktext 			= '<a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row->vendor_id)]).'" data-service-type="W" data-title="'.__('company::vendor.vendor_code').'# '.$row->vendor_code.'"><b class="text-sm">'.$row->vendor_code.'</b></a>';
				} else {
					$linktext 			= '<span title="View Vendor Details" class="view-details text-sm">'.$row->vendor_code.'</span>';
				}
				return $linktext;
			})
			->editColumn('po_number',function($row) use($user_type) {
				// dd($row);
				$routeVendorPODetail 		= ($user_type == COMPANY_USER_TYPE) ? route('company.users.po.view-po',['id'=>encode($row['po_id'])]) : route('vendor.po.get-by-id',['id'=>encode($row['po_id'])]);
				if(isset($row->po_number) && !empty($row->po_number)){
					$linktext 					= '<a title="View PO Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.$routeVendorPODetail.'" data-service-type="W" data-title="PO No. # '.$row->po_number.'"><b class="text-sm">'.$row->po_number.'</b></a>';
				} else {
					$linktext = '-';
				}
				return $linktext;
			})
			->addColumn('state_country', function ($row) {
				return $row['state_name'] . '/' . $row['country_name'];
			})
			->addColumn('is_approve_btn', function ($row) {
				if ($row['is_approve']==1) {
					return '<span class="badge badge-glow bg-success">Approve</span>';
				} elseif($row['is_approve']==2) {
					return '<span class="badge badge-glow bg-danger">Rejected</span>';
				}else{
					return '<span style="cursor:pointer" class="badge badge-glow pandding-approval bg-warning" data-row="'.$row["id"].'">Panding</span>';
				}
			})
			->addColumn('created_by_name',function ($row) {
				if($row->created_by_type == COMPANY_USER_TYPE) {
					$created_by_name= CompanyUser::where('companyuserid',$row->created_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
				} else {
					$created_by_name= VendorMaster::where('id',$row->created_by)->value('name');
				}
				return $created_by_name;
			})
			->addColumn('invoice_created_date',function($row) {
				return date(LIST_DATE_FORMAT,strtotime($row['invoice_created_date']));
			})
			->addColumn('payment_date_lable',function($row) {
				if($row['payment_date'] < Carbon::now()->toDateString()){
					$payment_date = "<span class='badge badge-glow bg-danger bg-lighten-2' data-toggle='tooltip'>".$row['payment_date']."</span>";
				} else {
					$payment_date = "<span class='badge badge-glow bg-info bg-lighten-2' data-toggle='tooltip'>".$row['payment_date']."</span>";
				}
				return $payment_date;
			})
			->addColumn('payment_status_label',function($row) {
				$payment_status 		= "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>Pending</span>";
				if (isset($row['payment_status']) && ($row['payment_status'] == 1)) {
					$payment_status  	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Partial Paid'>Partial Paid</span>";
				} else if(isset($row['payment_status']) && ($row['payment_status'] == 2)) {
					$payment_status  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Completed'>Completed</span>";
				}
				return $payment_status;
			})
			->editColumn('name',function($row) use ($user_type) {
				if($user_type == COMPANY_USER_TYPE) {
					if ($row['is_msme_act'] == 1) {
						$text = $row['vendor_name'].' <img src="'.asset("assets/images/icons/msme.png").'" style="width: 2.8em;margin-left: 5px">';
					} else {
						$text = $row['vendor_name'];
					}
				} else {
					$text = $row['vendor_name'];
				}
				return $text;
			})
			->editColumn('cost_type',function($row) {
				$cost_type = "-";
				if (isset($row['cost_type']) && ($row['cost_type'] == CAPEX_PARAMETER)) {
					$cost_type  = "<span class='badge badge-glow bg-primary bg-darken-2' data-toggle='tooltip' title='CAPEX'>Cex.</span>";
				} else if($row['cost_type'] == OPEX_PARAMETER) {
					$cost_type  = "<span class='badge badge-glow bg-info bg-lighten-2' data-toggle='tooltip' title='OPEX'>Oex.</span>";
				}
				return $cost_type;
			})
			->addColumn('status_by',function($row) {
				if($row->created_by_type == COMPANY_USER_TYPE) {
					$created_by_name= CompanyUser::where('companyuserid',$row->created_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
				} else {
					$created_by_name= VendorMaster::where('id',$row->created_by)->value('name');
				}
				$status_by 			= $created_by_name;
				if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
					$status_by 		= $row->approved_by_name;
				} else if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2)) {
					if ($row['is_checked'] == 2) {
						$status_by 	= $row->checked_by_name;
					} else if ($row['is_verify'] == 2) {
						$status_by 	= $row->verified_by_name;
					} else if ($row['is_approve'] == 2) {
						$status_by 	= $row->approved_by_name;
					}
				}  else if( isset($row['is_closed']) && $row['is_closed'] == 1) {
					$status_by 		= $row->approved_by_name;
				} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
					$status_by 		= $row->verified_by_name;
				} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
					$status_by 		= $row->checked_by_name;
				}
				return $status_by;
			})
			->addColumn('status_at',function($row) {
				$status_at 				= "-";
				if($row['created_at'] != "0000-00-00 00:00:00" && !empty($row['created_at'])) {
					$status_at 			= date(LIST_DATE_FORMAT,strtotime($row['created_at']));
				}
				if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
					if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])) {
						$status_at 		= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
					}
				} else if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2)) {
					if ($row['is_checked'] == 2) {
						if($row['checked_at'] != "0000-00-00 00:00:00" && !empty($row['checked_at'])) {
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['checked_at']));
						}
					} else if ($row['is_verify'] == 2) {
						if($row['verify_at'] != "0000-00-00 00:00:00" && !empty($row['verify_at'])) {
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['verify_at']));
						}
					} else if ($row['is_approve'] == 2) {
						if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])) {
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
						}
					}
				}  else if( isset($row['is_closed']) && $row['is_closed'] == 1) {
					if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])) {
						$status_at 		= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
					}
				} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
					if($row['verify_at'] != "0000-00-00 00:00:00" && !empty($row['verify_at'])) {
						$status_at 		= date(LIST_DATE_FORMAT,strtotime($row['verify_at']));
					}
				} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
					if($row['checked_at'] != "0000-00-00 00:00:00" && !empty($row['checked_at'])) {
						$status_at 		= date(LIST_DATE_FORMAT,strtotime($row['checked_at']));
					}
				}
				return $status_at;
			})
			->addColumn('status',function($row) {
				$status_name 		= "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
				if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
					$status_name  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Approved'>A</span>";
				} else if ($row['is_checked'] == 2 || $row['is_ho_approve'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2) || ($row['is_audited'] == 2) || ($row['accounting_status'] == 2)) {
					$status_name  	= "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Rejected'>R</span>";
				}  else if( isset($row['is_closed']) && $row['is_closed'] == 1) {
					$status_name  	= "<span class='badge badge-glow bg-dark' data-toggle='tooltip' title='Closed'>C</span>";
				} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
					$status_name  	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Verified'>V</span>";
				} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
					$status_name  	= "<span class='badge badge-glow bg-info' data-toggle='tooltip' title='Checked'>CK</span>";
				}
				return $status_name;
			})
			->addColumn('action', function ($row) use ($user_type) {
				$action = ['row' => $row];
				if($user_type == COMPANY_USER_TYPE) {
					return view("company::invoice.accounting-action", $action)->render();
				} else {
					return view("vendor::po.invoice-action", $action)->render();					
				}
			})
			->addColumn('hard_copy_received_flag',function($row) {
				$payment_status 		= "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>N</span>";
				if (isset($row['hard_copy_received']) && ($row['hard_copy_received'] == 1)) {
					$payment_status  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Completed'>Y</span>";
				} 
				return $payment_status;
			})
			->rawColumns(['invoice_reference_no','state_country','po_number','vendor_code','name', 'is_approve_btn','payment_date_lable','payment_status_label', 'status_by', 'status_at', 'action','cost_type','hard_copy_received','hard_copy_received_flag','status'])
			->make(true);
	}

	/*
	Use 	: Invoice List
	Author 	: Arun
	Date	: 02 Nov 2022
	*/
	public static function accountingExportList($request,$user_type=0,$user_id=0,$invoice_id) {
		$group_id 		= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : "");
		$status_name	= 0;
		$head_user 		= '';
		if($user_type == COMPANY_USER_TYPE) {
			$head_user 	= CompanyUser::getUserData($user_id);
			if(isset($cost_type) && $cost_type == CAPEX_PARAMETER){
				$head_user[] = CAPEX_USER_ID;
			}
		}
		if(!empty($invoice_id)){
			$data 	= VendorInvoiceItemDetail::select( 'vendor_invoice_item_detail.*',
				'vendor_po_invoice_master.invoice_date',
				'vendor_po_invoice_master.po_id',
				'vendor_po_invoice_master.net_amount as invoice_net_amount',
				'vendor_po_invoice_master.gst_amount as invoice_gst_amount',
				'vendor_po_invoice_master.gross_amount as invoice_gross_amount',
				'vendor_po_invoice_master.discount_amount as invoice_discount_amount',
				'vendor_po_invoice_master.advance_amount',
				'vendor_po_invoice_master.id as invoice_id',
				'vendor_po_invoice_master.is_checked',
				'vendor_po_invoice_master.checked_by',
				'vendor_po_invoice_master.remark',
				'vendor_po_invoice_master.is_verify',
				'vendor_po_invoice_master.verify_by',
				'vendor_po_invoice_master.is_approve',
				'vendor_po_invoice_master.approved_by',
				'vendor_po_invoice_master.invoice_no',
				'vendor_po_invoice_master.invoice_copy',
				'vendor_po_invoice_master.delivery_chalan',
				'vendor_po_invoice_master.eway_bill',
				'vendor_po_invoice_master.built_in',
				'vendor_po_invoice_master.webridge',
				'vendor_po_invoice_master.front_stamp',
				'vendor_po_invoice_master.back_stamp',
				'vendor_po_invoice_master.invoice_reference_no',
				'vendor_po_invoice_master.status',
				'vendor_po_invoice_master.payment_status',
				'vendor_po_invoice_master.payment_date',
				'vendor_po_invoice_master.accounting_status',
				DB::raw("(
					CASE WHEN vendor_po_invoice_master.payment_status = 1 THEN 'Partial Paid'
					 	WHEN vendor_po_invoice_master.payment_status = 2 THEN 'Paid'
				 	ELSE 'Pending'
				END) AS payment_status_name"),
				\DB::raw("IF(vendor_po_invoice_master.net_suit_class_id > 0 AND vendor_po_invoice_master.net_suit_department_id > 0,0,1) as show_invoice_accounting"),
				'VP.id as po_id','VP.branch_id','VP.po_number',
				'VP.vendor_id',
				'vendor_po_invoice_master.id as invoice_id',
				'VM.vendor_code',
				'VM.name as vendor_name',
				'VM.mobile as vendor_mobile',
				'company.company_name',
				'company.company_email',
				'VP.gross_amount',
				'vendor_po_invoice_master.id',
				'VP.branch_type',
				'VP.gst_amount',
				'VP.discount_amount',
				'VP.advance_amount as po_advance_amount',
				'VP.net_amount',
				'VP.is_invoice_generated',
				'VP.approved_by',
				'VP.approve_by_type',
				'VP.approved_at',
				'vendor_po_invoice_master.approve_at',
				'VP.company_id',
				'vendor_po_invoice_master.cost_type',
				DB::raw("CP.para_value as cost_type_name"),
				'vendor_po_invoice_master.created_by',
				'vendor_po_invoice_master.created_by_type',
				'vendor_po_invoice_master.created_at',
				'vendor_po_invoice_master.updated_by',
				'vendor_po_invoice_master.updated_by_type',
				'VB.gst_no as vendor_gst_no',
				'CB.ho_name as branch_name',
				'VB.ho_name as vendor_branch_title',
				'QM.quotation_no as quotation_no',
				'QM.id as quotation_id',
				'requisition_master.requisition_no',
				'requisition_master.id as requisition_id',
				DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
				DB::raw("CONCAT(CHECKER.firstname,' ',CHECKER.lastname) AS checked_by_name"),
				DB::raw("CONCAT(VERIFIER.firstname,' ',VERIFIER.lastname) AS verified_by_name"),
				DB::raw("CONCAT(VB.address,',',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',VB.zipcode) as vendor_branch_address"),
				DB::raw("CONCAT(CB.address1,' ,',CB.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',CB.zipcode) as branch_address"),
				DB::raw("(
						CASE WHEN (vendor_po_invoice_master.is_approve = 2 OR vendor_po_invoice_master.is_checked = 2 OR vendor_po_invoice_master.is_verify = 2 OR vendor_po_invoice_master.is_audited = 2 OR vendor_po_invoice_master.is_ho_approve = 2 OR vendor_po_invoice_master.accounting_status = 2) THEN 2
							WHEN vendor_po_invoice_master.is_approve = 1 THEN 1
							WHEN vendor_po_invoice_master.is_verify = 1 THEN 5
						 	WHEN vendor_po_invoice_master.is_checked = 1 THEN 4
					 	ELSE 0
					END) AS status_name"),
				'pm.title as product_name',
				'CPU.para_value as uom_name',
				'VP.updated_at','VM.name','VM.mobile','VM.vendor_code',
				'nsdm.department_name as net_suit_department',
				'nscm.class_name as net_suit_class',
				'vendor_po_invoice_master.accounting_status',
				DB::raw("IF(vendor_po_invoice_master.accounting_status = 1,'Done','Pending') as status_of_accounting"),
				DB::raw("CONCAT(ACOM.firstname,' ',ACOM.lastname) AS accounting_by_name"),
				DB::raw("vendor_po_invoice_master.accounting_at"),
				"CB1.ho_name as shipping_branch_name"
				)
				->leftjoin('product_master as pm','vendor_invoice_item_detail.item_id',"pm.id")
				->leftjoin('vendor_po_invoice_master','vendor_invoice_item_detail.invoice_id',"vendor_po_invoice_master.id")
				->leftjoin('vendor_po as VP','VP.id',"vendor_po_invoice_master.po_id")
				->leftjoin('company_master as company','company.id','vendor_po_invoice_master.company_id')
				->leftjoin('vendor_master as VM','vendor_po_invoice_master.vendor_id',"VM.id")
				->leftjoin('vendor_branches as VB','VB.id','vendor_po_invoice_master.vendor_branch_id')
				->leftjoin('quotation_master as QM','QM.id','VP.quotation_id')
				->leftJoin("requisition_master" ,function($SqlQuery) {
					$SqlQuery->on('QM.requisition_id','requisition_master.id');
				})
				->leftjoin('company_branches as CB','CB.id',"vendor_po_invoice_master.branch_id")
				->leftJoin("country_master","CB.country","=","country_master.country_id")
				->leftJoin("state_master","CB.state","=","state_master.state_id")
				->leftJoin("city_master","CB.city","=","city_master.city_id")
				->leftjoin('company_branches as CB1','vendor_po_invoice_master.shipping_address_id',"CB1.id")
				->leftjoin('company_user as APPROVER','vendor_po_invoice_master.approved_by','APPROVER.companyuserid')
				->leftjoin('company_user as CHECKER','vendor_po_invoice_master.checked_by','CHECKER.companyuserid')
				->leftjoin('company_user as VERIFIER','vendor_po_invoice_master.verify_by','VERIFIER.companyuserid')
				->leftjoin('company_user as COMU','COMU.companyuserid','vendor_po_invoice_master.created_by')
				->leftjoin('company_user as ACOM','ACOM.companyuserid','vendor_po_invoice_master.accounting_by')
				->leftjoin('company_parameter as CP','CP.para_id',"vendor_po_invoice_master.cost_type")
				->leftjoin('company_parameter as CPU','CPU.para_id','vendor_invoice_item_detail.uom')
				->leftjoin('net_suit_department_master as nsdm','nsdm.id',"vendor_po_invoice_master.net_suit_department_id")
				->leftjoin('net_suit_class_master as nscm','nscm.id',"vendor_po_invoice_master.net_suit_class_id");

			if(!empty($is_accounting)) {
				$data->where("vendor_po_invoice_master.accounting_status", 1);
				//$data->where("vendor_po_invoice_master.payment_date", Carbon::today());
			}
			if(!empty($invoice_id) && count($invoice_id) > 0){
				$data->whereIn("vendor_invoice_item_detail.invoice_id", $invoice_id);
			}
		}
		$data 	= $data->orderBy('vendor_invoice_item_detail.invoice_id','desc')->get();
		
		return $data;
	}
	/*
	Use 	: Invoice List
	Author 	: Arun
	Date	: 02 Nov 2022
	*/
	public static function paymentExportList($request,$user_type=0,$user_id=0,$invoice_id) {
		$group_id 		= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : "");
		$status_name	= 0;
		$head_user 		= '';
		if($user_type == COMPANY_USER_TYPE) {
			$head_user 	= CompanyUser::getUserData($user_id);
			if(isset($cost_type) && $cost_type == CAPEX_PARAMETER){
				$head_user[] = CAPEX_USER_ID;
			}
		}
		if(!empty($invoice_id)){
			$data 	= self::select('vendor_po_invoice_master.*',
				'VP.vendor_id',
				'VM.vendor_code',
				'VM.name as vendor_name',
				'VM.mobile as vendor_mobile',
				'VM.email',
				'CP1.para_value as ons_category_name',
				'net_suit_tds_section_master.section_name as tds_section_name',
				'net_suit_tds_section_master.section_ons_code',
				'VM.ons_code',
				'CB.ho_name as location',
				'VB.name_of_bank',
				'VB.branch_account_no as vendor_account_no',
				'VB.ifsc_code',
				'CP.para_value as cost_type',
				'VP.updated_at',
				'VP.shipping_address_id',
				'NSTSM.section_name',
				'nsdm.department_name as net_suit_department',
				'nscm.class_name as net_suit_class',
				"vendor_invoice_item_detail.item_id",
				"vendor_invoice_item_detail.hsn_code",
				"vendor_invoice_item_detail.net_suit_expense_type",
				"vendor_invoice_item_detail.gross_amount as item_gross_amount",
				"vendor_invoice_item_detail.cgst_amount as item_cgst_amount",
				"vendor_invoice_item_detail.sgst_amount as item_sgst_amount",
				"vendor_invoice_item_detail.igst_amount as item_igst_amount",
				"vendor_invoice_item_detail.gst_amount  as item_gst_amount",
				"vendor_invoice_item_detail.net_amount  as item_net_amount",
				\DB::raw("CONCAT(NSEM.ons_code,' ',NSEM.name) as expense_type")
				)
				->leftjoin('vendor_invoice_item_detail','vendor_invoice_item_detail.invoice_id',"vendor_po_invoice_master.id")
				->leftjoin('net_suit_tds_section_master','vendor_invoice_item_detail.net_suit_tds_section_type',"net_suit_tds_section_master.id")
				->leftjoin('vendor_po as VP','VP.id',"vendor_po_invoice_master.po_id")
				->leftjoin('company_branches as CB','VP.shipping_address_id',"CB.id")
				->leftjoin('company_master as company','company.id','vendor_po_invoice_master.company_id')
				->leftjoin('vendor_master as VM','vendor_po_invoice_master.vendor_id',"VM.id")
				->leftjoin('company_parameter as CP1','VM.ons_category',"CP1.para_id")
				->leftjoin('vendor_banks as VB','VB.vendor_id',"VM.id")
				->leftjoin('company_parameter as CP','CP.para_id',"vendor_po_invoice_master.cost_type")
				->leftjoin('net_suit_department_master as nsdm','nsdm.id',"vendor_po_invoice_master.net_suit_department_id")
				->leftjoin('net_suit_expense_master as NSEM','vendor_invoice_item_detail.net_suit_expense_type','NSEM.id')
				->leftjoin('net_suit_tds_section_master as NSTSM','vendor_invoice_item_detail.net_suit_tds_section_type','NSTSM.id')
				->leftjoin('net_suit_class_master as nscm','nscm.id',"vendor_po_invoice_master.net_suit_class_id");

			$data->where("vendor_invoice_item_detail.status", 1);
			if(!empty($is_accounting)) {
				$data->where("vendor_po_invoice_master.accounting_status", 1);
			}
			if(!empty($invoice_id) && count($invoice_id) > 0){
				$data->whereIn("vendor_po_invoice_master.id", $invoice_id);
			}
		}
		$data 	= $data->orderBy('vendor_po_invoice_master.id','desc')->get();
		
		return $data;
	}

	/*
	use 	: Invoice Dashboard Count
	Author 	: Hardik
	date	: 03 Jan 2023
	*/
	public static function vendorPoInvoiceStatuscount($request,$user_type=0,$user_id=0,$location=0,$status=false)
	{
		$is_approval						= 0;
		$group_id 							= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : "");

		if($user_type == COMPANY_USER_TYPE) {
			$head_user 	= CompanyUser::getUserData($user_id);
			if(isset($cost_type) && $cost_type == CAPEX_PARAMETER){
				$head_user[] = CAPEX_USER_ID;
			}
		}
		if($status==1) {
			$data 	= self::select(
				DB::raw("count(*) as count"),
				DB::raw("(
							CASE 
								WHEN (vendor_po_invoice_master.is_approve = 0 AND vendor_po_invoice_master.status = 0) THEN 0
								WHEN (vendor_po_invoice_master.is_approve = 1 AND vendor_po_invoice_master.status = 1) THEN 1
							ELSE 9
						END) AS status_name"));
		} else {
			$data 	= self::select(
				DB::raw("count(*) as count"),
				DB::raw("(
							CASE 
								WHEN (vendor_po_invoice_master.is_approve = 2 OR vendor_po_invoice_master.accounting_status = 2 OR vendor_po_invoice_master.is_verify = 2 OR vendor_po_invoice_master.is_checked = 2 OR vendor_po_invoice_master.is_ho_approve = 2 OR vendor_po_invoice_master.is_audited = 2) THEN 2
							ELSE 9
						END) AS status_name"));
		}
		$data 	= $data->leftjoin('vendor_po as VP','VP.id',"vendor_po_invoice_master.po_id")
			->leftjoin('company_user as APPROVER','vendor_po_invoice_master.approved_by','APPROVER.companyuserid')
			->leftjoin('company_user as CHECKER','vendor_po_invoice_master.checked_by','CHECKER.companyuserid')
			->leftjoin('company_user as VERIFIER','vendor_po_invoice_master.verify_by','VERIFIER.companyuserid')
			->leftjoin('company_user as CREATER','CREATER.companyuserid','vendor_po_invoice_master.created_by')
			->leftjoin('department as invoice_department','invoice_department.id','CREATER.department_id')
			->groupBy("status_name");

		$isHOApproveRight		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnHOApprovalRights,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
		$sameDepartmentUserids = [];
		if($isHOApproveRight == true) {
			$sameDepartmentUsers = CompanyUser::select(DB::raw("group_concat(companyuserid) as users"))->where('department_id',$request->user->department_id)->first();
			$sameDepartmentUserids 			= (isset($sameDepartmentUsers->users) && (!empty($sameDepartmentUsers->users)) ? explode(',',$sameDepartmentUsers->users) : array($user_id));
		}
		$isInvoiceAccountingRight	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceAccounting,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
		if($isInvoiceAccountingRight == true) {
			$allowed_locations = (!empty($location))?array($location):getAllowedLocations($user_id);
			if (!empty($allowed_locations)) {
				$data->where(function($query) use ($allowed_locations) {
					$query->WhereIn('vendor_po_invoice_master.shipping_address_id',$allowed_locations);
					$query->orWhereIn('VP.shipping_address_id',$allowed_locations);
				});
			}
		} else {
			if($user_type == COMPANY_USER_TYPE) {
				$isAdminRight		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnAdminRights,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				if ($isAdminRight != true) {
				$data->where("vendor_po_invoice_master.lr_record_id", 0);
				$data->where(function($query) use ($user_type,$user_id,$head_user,$isHOApproveRight,$sameDepartmentUserids) {
					$query->orWhere('VP.created_by',$head_user);
					$query->orwhere('vendor_po_invoice_master.created_by',$head_user);
					if(!empty($head_user)){
						$query->orWhereIn('CREATER.companyuserid',$head_user);
						$query->orWhereIn('VERIFIER.companyuserid',$head_user);
						$query->orWhereIn('CHECKER.companyuserid',$head_user);
						$query->orWhereIn('APPROVER.companyuserid',$head_user);
						$query->orWhereIn('vendor_po_invoice_master.audited_by',$head_user);
						$query->orWhere('VP.checked_by',$user_id);
						$query->orWhere('VP.verify_by',$user_id);
						$query->orWhere('VP.approved_by',$user_id);
					}
					if($user_id == CAPEX_USER_ID){
						$query->OrWhere('vendor_po_invoice_master.cost_type',CAPEX_PARAMETER);
					}
					if($isHOApproveRight == true) {
						$query->orWhere('invoice_department.ho_approval',1);
						$query->orWhereIn('VP.created_by',$sameDepartmentUserids);
					}
				});
				}
				$allowed_locations = (!empty($location))?array($location):getAllowedLocations($user_id);
				if (!empty($allowed_locations)) {
					$data->where(function($query) use ($allowed_locations) {
						$query->WhereIn('vendor_po_invoice_master.shipping_address_id',$allowed_locations);
						$query->orWhereIn('VP.shipping_address_id',$allowed_locations);
					});
				}
			} else {
				$data->where(function($query) use ($user_type,$user_id) {
					$query->orWhere('vendor_po_invoice_master.created_by',$user_id);
					$query->orWhere('VP.vendor_id',$user_id);
				});
			}
		}
		$result = $data->get()->toArray();
		array_pop($result);
		return $result;
	}
	public static function transporterInvoiceCreate($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		try {
			$po_id 				= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$invoice_date 			= (isset($request->invoice_date) && (!empty($request->invoice_date)) ? date("Y-m-d H:i:s",strtotime($request->invoice_date)) : NULL);
			$lr_invoice_no 			= (isset($request->lr_invoice_no) && (!empty($request->lr_invoice_no)) ? $request->lr_invoice_no : 0);
			$inv_no 				= (isset($request->invoice_no) && (!empty($request->invoice_no)) ? $request->invoice_no : 0);
			$lr_record_id 			= (isset($request->external_invoice_id) && (!empty($request->external_invoice_id)) ? $request->external_invoice_id : 0);
			$vehicle_no 			= (isset($request->vehicle_no) && (!empty($request->vehicle_no)) ? $request->vehicle_no : '');
			$discount_amount 		= (isset($request->discount_amount) && (!empty($request->discount_amount)) ? $request->discount_amount : 0);
			$advance_type			= (isset($request->adv_type) && (!empty($request->adv_type)) ? $request->adv_type : 0);
			$advance_in_amount		= (isset($request->adv_amt) && (!empty($request->adv_amt)) ? $request->adv_amt : 0);
			$advance_amount			= (isset($request->advance_amount) && (!empty($request->advance_amount)) ? $request->advance_amount : 0);
			$qty				= (isset($request->qty) && (!empty($request->qty)) ? $request->qty : 0);
			$rate				= (isset($request->rate) && (!empty($request->rate)) ? $request->rate : 0);
			$uom				= (isset($request->uom) && (!empty($request->uom)) ? $request->uom : 0);
			$invoice_description		= (isset($request->invoice_description) && (!empty($request->invoice_description)) ? $request->invoice_description : 0);
			$company_id			= (isset($request->user->company_id) && (!empty($request->user->company_id)) ? $request->user->company_id : 0);
			$code_data 			= MasterCodes::getMasterCode(MASTER_CODES_INVOICE);
			$invoice_reference_no 		= $code_data->prefix.LeadingZero($code_data->code_value+1);
			$VendorInvoice 			= new self;
			$VendorInvoice->invoice_reference_no = $invoice_reference_no;
			$branch_id 			= 0;
			$branch_type 			= 0;
			$vendor_id 			= 0;
			$vendor_branch_id  		= 0;
			$cost_type  			= 0;
			/* For new developement direct invoice*/
			############# EPR REQUEST PARAMETER - 28-12-2022 #############
			$item 			= (isset($request->item) && (!empty($request->item)) ? $request->item : "");
			$epr_id 		= (isset($request->epr_id) && (!empty($request->epr_id)) ? $request->epr_id : 0);
			$wma_id 		= (isset($request->wma_id) && (!empty($request->wma_id)) ? $request->wma_id : 0);
			$vendor_code 		= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : "");
			$created_HRMS 		= (isset($request->created_HRMS) && (!empty($request->created_HRMS)) ? $request->created_HRMS : "");
			$verified_HRMS 		= (isset($request->verified_HRMS) && (!empty($request->verified_HRMS)) ? $request->verified_HRMS : "");
			$approved_HRMS 		= (isset($request->approved_HRMS) && (!empty($request->approved_HRMS)) ? $request->approved_HRMS : "");
			$created_date 		= (isset($request->created_date) && (!empty($request->created_date)) ? date("Y-m-d H:i:s",strtotime($request->created_date)) : NULL);
			$verified_date 		= (isset($request->verified_date) && (!empty($request->verified_date)) ? date("Y-m-d H:i:s",strtotime($request->verified_date)) : NULL);
			$approved_date 		= (isset($request->approved_date) && (!empty($request->approved_date)) ? date("Y-m-d H:i:s",strtotime($request->approved_date)) : NULL);
			$from_epr 		= (isset($request->from_epr) && (!empty($request->from_epr)) ? $request->from_epr : "");
			$product_category 	= (isset($request->product_category) && (!empty($request->product_category)) ? $request->product_category : 0);
			$document_url 		= (isset($request->document_url) && (!empty($request->document_url)) ? $request->document_url : "");
			$epr_invoice_id 	= (isset($request->epr_invoice_id) && (!empty($request->epr_invoice_id)) ? $request->epr_invoice_id : "");
			$business_segment 	= (isset($request->business_segment) && (!empty($request->business_segment)) ? $request->business_segment : "");
			$EPR_LOG_ID 		= 0;
			if($from_epr){
				$EPR_LOG_ID = EprToBamsRequestLog::AddEprRequestLog($request->all(), $po_id);
				$business_segment = EPR_EXCUTION;
				$user_type = VENDOR_TYPE;
			}
			$CREATED_ID 			= 0;
			$VERIFIED_ID 			= 0;
			$APPROVED_ID 			= 0;
			if(!empty($created_HRMS)){
				$CREATED_ID = CompanyUser::where("orange_hrms_code",$created_HRMS)->value('companyuserid');
			}
			if(!empty($verified_HRMS)){
				$VERIFIED_ID = CompanyUser::where("orange_hrms_code",$verified_HRMS)->value('companyuserid');
			}
			if(!empty($approved_HRMS)){
				$APPROVED_ID = CompanyUser::where("orange_hrms_code",$approved_HRMS)->value('companyuserid');
			}
			############# EPR REQUEST PARAMETER - 28-12-2022 #############
			$vendorPOData 			= VendorPO::find($po_id);
			if($vendorPOData){
				$branch_id 			= $vendorPOData->branch_id;
				$branch_type 		= $vendorPOData->branch_type;
				$vendor_id 			= $vendorPOData->vendor_id;
				$vendor_branch_id  	= $vendorPOData->vendor_branch_id;
				$cost_type  		= $vendorPOData->cost_type ;
			}
			$VendorInvoice->po_id    				= $po_id;
			$VendorInvoice->invoice_no    			= $inv_no;
			$VendorInvoice->lr_invoice_no    		= $lr_invoice_no;
			$VendorInvoice->invoice_date 			= $invoice_date;
			$VendorInvoice->lr_record_id 			= $lr_record_id;
			$VendorInvoice->description 			= $invoice_description;
			$VendorInvoice->vehicle_no 				= $vehicle_no;
			$VendorInvoice->company_id 				= $company_id;
			$VendorInvoice->branch_id 				= $branch_id;
			$VendorInvoice->branch_type 			= $branch_type;
			$VendorInvoice->vendor_id 				= $vendor_id;
			$VendorInvoice->vendor_branch_id  		= $vendor_branch_id ;
			$VendorInvoice->cost_type  				= $cost_type ;
			$VendorInvoice->business_segment		= $business_segment;
			$VendorInvoice->advance_type  			= $advance_type ;
			$VendorInvoice->advance_in_amount  		= $advance_in_amount ;
			$VendorInvoice->stage 					= 0;
			$VendorInvoice->status 					= ($from_epr == 1) ? 1 : 0;
			$VendorInvoice->is_checked				= 0;
			$VendorInvoice->checked_by				= 0;
			$VendorInvoice->checked_at				= NULL;
			$VendorInvoice->is_audited				= ($CREATED_ID > 0) ? 1 : 0;
			$VendorInvoice->audited_by				= ($CREATED_ID > 0) ? $CREATED_ID : 0;
			$VendorInvoice->audited_at				= (!empty($created_date)) ? $created_date : date("Y-m-d H:i:s");
			$VendorInvoice->is_verify				= ($VERIFIED_ID > 0) ? 1 : 0;
			$VendorInvoice->verify_by				= ($VERIFIED_ID > 0) ? $VERIFIED_ID : 0;
			$VendorInvoice->verify_at				= $verified_date;
			$VendorInvoice->is_approve				= ($APPROVED_ID > 0) ? 1 : 0;
			$VendorInvoice->approved_by				= $APPROVED_ID;
			$VendorInvoice->approve_at				= $approved_date;
			$VendorInvoice->created_by 				= $vendor_id;
			$VendorInvoice->created_at 				= (!empty($created_date)) ? $created_date : date("Y-m-d H:i:s");
			$VendorInvoice->created_by_type 		= $user_type;
			$VendorInvoice->updated_by 				= $vendor_id;
			$VendorInvoice->updated_by_type 		= $user_type;
			if($VendorInvoice->save()) {
				$invoice_data_id 					= $VendorInvoice->id;
				$invoice_no 						= $VendorInvoice->invoice_reference_no;
				if($user_type == VENDOR_TYPE) {
					$vendor_name 	= VendorMaster::getVendorName($user_id)->value('name');
				} else {
					$vendor_name	= UserNameByUserType($user_type);
				}
				if(empty($invoice_id)){
					MasterCodes::updateMasterCode(MASTER_CODES_INVOICE,($code_data->code_value+1));
					VendorPO::where('id',$po_id)->update(['is_invoice_generated' => IS_INVOICE_MAKE]);
				}

				if(!is_array($item)) {
					$item 	= json_decode($item,true);
				}

				if($from_epr == 1){
					$PRODUCT_ID 	= ($product_category == 1) ? EPR_WASTE_MANAGEMENT_SERVICES : EPR_PROCUREMENT_SERVICES;
					$VendorItem 	= VendorItem::where('id',$PRODUCT_ID)->first();
					$transportHSN 	= ($VendorItem) ? HsnCodeMaster::where('hsn_code',$VendorItem->hsn_code)->first() : "";
					$UOM 			= EPR_PRODUCT_UOM;
				}else{
					$VendorItem 	= VendorItem::where('title',TRANSPORTER_ITEM)->first();
					$transportHSN 	= HsnCodeMaster::where('hsn_code',TRANSPORTER_HSNCODE)->first();
					if($po_id > 0){
						$item = VendorPOItem::where('po_id',$po_id)->first()->toArray();
					}

				}
				$item_array = array();
				if(!empty($item)){
					foreach($item as $key => $value){
						$item_array[$key]['uom']			= (isset($value['uom']) && (!empty($value['uom'])) ? $value['uom'] : $UOM);
						$item_array[$key]['item_id']		= (isset($VendorItem->id) && (!empty($VendorItem->id)) ? $VendorItem->id : 0);
						$item_array[$key]['hsn_code']		= (isset($transportHSN->hsn_code) && (!empty($transportHSN->hsn_code)) ? $transportHSN->hsn_code : 0);
						$item_array[$key]['hsn_code_id']	= (isset($transportHSN->id) && (!empty($transportHSN->id)) ? $transportHSN->id : 0);
						$item_array[$key]['cgst']			= (isset($transportHSN->cgst) && (!empty($transportHSN->cgst)) ? $transportHSN->cgst : 0);
						$item_array[$key]['sgst']			= (isset($transportHSN->sgst) && (!empty($transportHSN->sgst)) ? $transportHSN->sgst : 0);
						$item_array[$key]['igst']			= (isset($transportHSN->igst) && (!empty($transportHSN->igst)) ? $transportHSN->igst : 0);
						$item_array[$key]['qty']			= (isset($value['qty']) && (!empty($value['qty'])) ? $value['qty'] : 0);
						$item_array[$key]['rate']			= (isset($value['rate']) && (!empty($value['rate'])) ? $value['rate'] : 0);
						$item_array[$key]['description']	= (isset($value['description']) && (!empty($value['description'])) ? $value['description'] : "");
					}
				}
				$request->merge(['item' => $item_array]);
				VendorInvoiceItemDetail::itemCreate($request,$invoice_data_id);
				############# EPR INVOICE DOCUMENT URL ################
				if(isset($request->document_url) && !empty($request->document_url)){
					$document_url 	= (isset($request->document_url) && !empty($request->document_url)) ? $request->document_url: '';
					$mime_type 		= "";
					$name 			= basename($document_url); // to get file name
					$ext 			= pathinfo($document_url, PATHINFO_EXTENSION); // to get extension
					$extension 		= pathinfo($document_url, PATHINFO_EXTENSION);
					$storage_path 	= 'invoice/invoice_copy/' . $invoice_data_id;
					$contents 		= file_get_contents($document_url);
					$imageName  	= "media-".sha1(time()).".".$extension;
					if(!is_dir(storage_path('app/public/'.$storage_path))) {
						mkdir(storage_path('app/public/'.$storage_path),0777,true);
					}
					file_put_contents(storage_path('app/public/'.$storage_path).'/'.$imageName, $contents);
					$meadia_id = MediaMaster::addMediaData($imageName,$storage_path,$user_id,$extension,$mime_type,$company_id);
					self::where('id',$invoice_data_id)->update(['invoice_copy'=>$meadia_id]);
				}
				############# EPR INVOICE DOCUMENT URL ################
				if(isset($request->lr_invoice_url) && !empty($request->lr_invoice_url)){
					$url = (isset($request->lr_invoice_url['url']) && !empty($request->lr_invoice_url['url'])) ? $request->lr_invoice_url['url']: '';
					$mime_type = (isset($request->lr_invoice_url['mime_type']) && !empty($request->lr_invoice_url['mime_type'])) ? $request->lr_invoice_url['mime_type']: '';
					$extension 		= pathinfo($url, PATHINFO_EXTENSION);
					$storage_path 	= 'invoice/invoice_copy/' . $invoice_data_id;
					$contents 		= file_get_contents($url);
					$imageName  	= "media-".sha1(time()).".".$extension;
					if(!is_dir(storage_path('app/public/'.$storage_path))) {
						mkdir(storage_path('app/public/'.$storage_path),0777,true);
					}
					file_put_contents(storage_path('app/public/'.$storage_path).'/'.$imageName, $contents);
					$meadia_id = MediaMaster::addMediaData($imageName,$storage_path,$user_id,$extension,$mime_type,$company_id);
					self::where('id',$invoice_data_id)->update(['invoice_copy'=>$meadia_id]);
				}
				if(isset($request->eway_bill) && !empty($request->eway_bill)){
					$url = (isset($request->eway_bill['url']) && !empty($request->eway_bill['url'])) ? $request->eway_bill['url']: '';
					$mime_type = (isset($request->eway_bill['mime_type']) && !empty($request->eway_bill['mime_type'])) ? $request->eway_bill['mime_type']: '';
					$extension = pathinfo($url, PATHINFO_EXTENSION);
					$storage_path 		= 'invoice/eway_bill/' . $invoice_data_id;
					$contents = file_get_contents($url);
					$imageName  = "media-".sha1(time()).".".$extension;
					if(!is_dir(storage_path('app/public/'.$storage_path))) {
						mkdir(storage_path('app/public/'.$storage_path),0777,true);
					}
					file_put_contents(storage_path('app/public/'.$storage_path).'/'.$imageName, $contents);
					$meadia_id = MediaMaster::addMediaData($imageName,$storage_path,$user_id,$extension,$mime_type,$company_id);
					self::where('id',$invoice_data_id)->update(['eway_bill'=>$meadia_id]);
				}
				if(isset($request->delivery_chalan) && !empty($request->delivery_chalan)){
					$url = (isset($request->delivery_chalan['url']) && !empty($request->delivery_chalan['url'])) ? $request->delivery_chalan['url']: '';
					$mime_type = (isset($request->delivery_chalan['mime_type']) && !empty($request->delivery_chalan['mime_type'])) ? $request->delivery_chalan['mime_type']: '';
					$extension = pathinfo($url, PATHINFO_EXTENSION);
					$storage_path 		= 'invoice/delivery_chalan/' . $invoice_data_id;
					$contents = file_get_contents($url);
					$imageName  = "media-".sha1(time()).".".$extension;
					if(!is_dir(storage_path('app/public/'.$storage_path))) {
						mkdir(storage_path('app/public/'.$storage_path),0777,true);
					}
					file_put_contents(storage_path('app/public/'.$storage_path).'/'.$imageName, $contents);
					$meadia_id = MediaMaster::addMediaData($imageName,$storage_path,$user_id,$extension,$mime_type,$company_id);
					self::where('id',$invoice_data_id)->update(['delivery_chalan'=>$meadia_id]);
				}
				if(isset($request->built_in) && !empty($request->built_in)){
					$url = (isset($request->built_in['url']) && !empty($request->built_in['url'])) ? $request->built_in['url']: '';
					$mime_type = (isset($request->built_in['mime_type']) && !empty($request->built_in['mime_type'])) ? $request->built_in['mime_type']: '';
					$extension = pathinfo($url, PATHINFO_EXTENSION);
					$storage_path 		= 'invoice/built_in/' . $invoice_data_id;
					$contents = file_get_contents($url);
					$imageName  = "media-".sha1(time()).".".$extension;
					if(!is_dir(storage_path('app/public/'.$storage_path))) {
						mkdir(storage_path('app/public/'.$storage_path),0777,true);
					}
					file_put_contents(storage_path('app/public/'.$storage_path).'/'.$imageName, $contents);
					$meadia_id = MediaMaster::addMediaData($imageName,$storage_path,$user_id,$extension,$mime_type,$company_id);
					self::where('id',$invoice_data_id)->update(['built_in'=>$meadia_id]);
				}
				if(isset($request->webridge) && !empty($request->webridge)){
					$url = (isset($request->webridge['url']) && !empty($request->webridge['url'])) ? $request->webridge['url']: '';
					$mime_type = (isset($request->webridge['mime_type']) && !empty($request->webridge['mime_type'])) ? $request->webridge['mime_type']: '';
					$extension = pathinfo($url, PATHINFO_EXTENSION);
					$storage_path 		= 'invoice/webridge/' . $invoice_data_id;
					$contents = file_get_contents($url);
					$imageName  = "media-".sha1(time()).".".$extension;
					if(!is_dir(storage_path('app/public/'.$storage_path))) {
						mkdir(storage_path('app/public/'.$storage_path),0777,true);
					}
					file_put_contents(storage_path('app/public/'.$storage_path).'/'.$imageName, $contents);
					$meadia_id = MediaMaster::addMediaData($imageName,$storage_path,$user_id,$extension,$mime_type,$company_id);
					self::where('id',$invoice_data_id)->update(['webridge'=>$meadia_id]);
				}
				if($request->hasFile('front_stamp')) {
					$storage_path 		= 'invoice/front_stamp/' . $invoice_data_id;
					$image				= $request->file('front_stamp');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('front_stamp'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['front_stamp'=>$media_business_img->id]);
				}
				if($request->hasFile('back_stamp')) {
					$storage_path 		= 'invoice/back_stamp/' . $invoice_data_id;
					$image				= $request->file('back_stamp');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('back_stamp'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$invoice_data_id)->update(['back_stamp'=>$media_business_img->id]);
				}
				
				$vendor_po_item 	= VendorPOItem::select(DB::raw("RemainInvoiceQty(vendor_po_item.item_id,vendor_po_item.po_id) as remain_qty"))
											->leftjoin('product_master as PM','PM.id','vendor_po_item.item_id')
											->where('vendor_po_item.po_id',$po_id)
											->orderBy('remain_qty','desc')
											->get();

				if(!empty($vendor_po_item))
				{
					$invoice_flag 		= false;
					foreach($vendor_po_item as $vpi_key=>$vpi_value)
					{
						$remain_qty 	= (isset($vpi_value->remain_qty) && (!empty($vpi_value->remain_qty)) ? $vpi_value->remain_qty : 0);
						if(!empty($remain_qty)) {
							$invoice_flag 	= true;
						}
					}
				}
				if(!empty($grn_id)){
					$grn_ids = explode(',', $grn_id);
					PoGrnMaster::whereIn('id',$grn_ids)->update(['invoice_id' => $invoice_data_id]);
				}
				if(!$invoice_flag) {
					VendorPO::where('id',$po_id)->update(['is_completed' => 1]);
				}
				if($from_epr == 0){
					$vendorPOData 	= VendorPO::find($po_id);
					$vendor_id 		= (isset($vendorPOData->vendor_id)&&(!empty($vendorPOData->vendor_id))?$vendorPOData->vendor_id:0);
					//if($user_type !=  COMPANY_USER_TYPE) {
						if($vendorPOData) {
							$PushData = UserPriceMatrix::GetBotttomToTopLevelUser($vendorPOData->created_by);
							if(!empty($PushData)) {
								foreach($PushData as $key => $value) {
									$title 		= trans('message.NEW_INVOICE_TITLE',['NO' => $invoice_no]);
									$message 	= trans('message.NEW_INVOICE_MESSAGE',['NO' => $invoice_no,'NAME' => $vendor_name]);
									$notification_action_id = (new PushNotificationAction)->actionInvoiceApproveToVendor;
									$customeData = array("id" => (int)$invoice_data_id,"status"=>(int)$notification_action_id);
									PushNotification::sendPushNotificationToUser($user_id,$value,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$invoice_data_id,$notification_action_id,"vendor_po_invoice_master",$title,$message,$customeData);
									
								}
							}
						}
					//}
				}
				// return $invoice_data_id;
				return array("wma_id" => $wma_id,"po_id"=>$po_id,"epr_invoice_id" => $epr_invoice_id,"invoice_id" => $invoice_data_id,"epr_id"=>$epr_id);
			}
			return null;
		} catch (\Exception $th) {
		
			$var = $th->getMessage()." line".$th->getLine()." ".$th->getFile();
			prd($var);
			return $th;
		}
	}
	/*
	Use 	: Invoice List on Web
	Author 	: Arun
	Date	: 22 Nov 2022
	*/
	public static function transporterListWeb($request,$user_type=0,$user_id=0) {

		$data 			= self::invoiceList($request,$user_type,$user_id);
		$totalRecord 	= self::invoiceList($request,$user_type,$user_id,1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
		->setOffset($start)
		->with([
			"recordsTotal" => $totalRecord,
			"recordsFiltered" => $totalRecord,
		])
		->addIndexColumn()
		->editColumn('invoice_reference_no',function($row) use($user_type) {
			$routeVendorInvDetail	= ($user_type == COMPANY_USER_TYPE) ? route("company.po.invoice.detail",["id"=>encode($row["invoice_id"])]) : route("vendor.po.invoice.detail",["id"=>encode($row["invoice_id"])]);
			$linktext 				= '<a title="View Invoice Details" data-toggle="tooltip" class="text-primary view-details text-sm"  href="'.$routeVendorInvDetail.'" target="_blank" ><b class="text-sm">'.$row->invoice_reference_no.'</b></a>';
			return $linktext;
		})
		->editColumn('vendor_code',function($row) use($user_type) {
			if($user_type == COMPANY_USER_TYPE) {
				$linktext 			= '<a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row->vendor_id)]).'" data-service-type="W" data-title="'.__('company::vendor.vendor_code').'# '.$row->vendor_code.'"><b class="text-sm">'.$row->vendor_code.'</b></a>';
			} else {
				$linktext 			= '<span title="View Vendor Details" class="view-details text-sm">'.$row->vendor_code.'</span>';
			}
			return $linktext;
		})
		->editColumn('name',function($row) use ($user_type) {
			if($user_type == COMPANY_USER_TYPE) {
				if ($row['is_msme_act'] == 1) {
					$text = $row['vendor_name'].' <img src="'.asset("assets/images/icons/msme.png").'" style="width: 2.8em;margin-left: 5px">';
				} else {
					$text = $row['vendor_name'];
				}
			} else {
				$text = $row['vendor_name'];
			}
			return $text;
		})
		->editColumn('po_number',function($row) use($user_type) {
			// dd($row);
			$routeVendorPODetail 		= ($user_type == COMPANY_USER_TYPE) ? route('company.users.po.view-po',['id'=>encode($row['po_id'])]) : route('vendor.po.get-by-id',['id'=>encode($row['po_id'])]);
			if(isset($row->po_number) && !empty($row->po_number)){
				$linktext 					= '<a title="View PO Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.$routeVendorPODetail.'" data-service-type="W" data-title="PO No. # '.$row->po_number.'"><b class="text-sm">'.$row->po_number.'</b></a>';
			} else {
				$linktext = '-';
			}
			return $linktext;
		})
		->addColumn('state_country', function ($row) {
			return $row['state_name'] . '/' . $row['country_name'];
		})
		->addColumn('is_approve_btn', function ($row) {
			if ($row['is_approve']==1) {
				return '<span class="badge badge-glow bg-success">Approve</span>';
			} elseif($row['is_approve']==2) {
				return '<span class="badge badge-glow bg-danger">Rejected</span>';
			}else{
				return '<span style="cursor:pointer" class="badge badge-glow pandding-approval bg-warning" data-row="'.$row["id"].'">Panding</span>';
			}
		})
		->addColumn('created_by_name',function ($row) {
			if($row->created_by_type == COMPANY_USER_TYPE) {
				$created_by_name= CompanyUser::where('companyuserid',$row->created_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
			} else {
				$created_by_name= VendorMaster::where('id',$row->created_by)->value('name');
			}
			return $created_by_name;
		})
		->addColumn('invoice_created_date',function($row) {
			return date(LIST_DATE_FORMAT,strtotime($row['invoice_created_date']));
		})
		->editColumn('cost_type',function($row) {
			$cost_type = "-";
			if (isset($row['cost_type']) && ($row['cost_type'] == CAPEX_PARAMETER)) {
				$cost_type  = "<span class='badge badge-glow bg-primary bg-darken-2' data-toggle='tooltip' title='CAPEX'>Cex.</span>";
			} else if($row['cost_type'] == OPEX_PARAMETER) {
				$cost_type  = "<span class='badge badge-glow bg-info bg-lighten-2' data-toggle='tooltip' title='OPEX'>Oex.</span>";
			}
			return $cost_type;
		})
		->addColumn('status_by',function($row) {
			if($row->created_by_type == COMPANY_USER_TYPE) {
				$created_by_name= CompanyUser::where('companyuserid',$row->created_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
			} else {
				$created_by_name= VendorMaster::where('id',$row->created_by)->value('name');
			}
			$status_by 			= $created_by_name;
			if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
				$status_by 		= $row->approved_by_name;
			} else if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2)) {
				if ($row['is_checked'] == 2) {
					$status_by 	= $row->checked_by_name;
				} else if ($row['is_verify'] == 2) {
					$status_by 	= $row->verified_by_name;
				} else if ($row['is_approve'] == 2) {
					$status_by 	= $row->approved_by_name;
				}
			}  else if( isset($row['is_closed']) && $row['is_closed'] == 1) {
				$status_by 		= $row->approved_by_name;
			} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
				$status_by 		= $row->verified_by_name;
			} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
				$status_by 		= $row->checked_by_name;
			}
			return $status_by;
		})
		->addColumn('status_at',function($row) {
			$status_at 				= "-";
			if($row['created_at'] != "0000-00-00 00:00:00" && !empty($row['created_at'])) {
				$status_at 			= date(LIST_DATE_FORMAT,strtotime($row['created_at']));
			}
			if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
				if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])) {
					$status_at 		= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
				}
			} else if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2)) {
				if ($row['is_checked'] == 2) {
					if($row['checked_at'] != "0000-00-00 00:00:00" && !empty($row['checked_at'])) {
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['checked_at']));
					}
				} else if ($row['is_verify'] == 2) {
					if($row['verify_at'] != "0000-00-00 00:00:00" && !empty($row['verify_at'])) {
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['verify_at']));
					}
				} else if ($row['is_approve'] == 2) {
					if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])) {
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
					}
				}
			}  else if( isset($row['is_closed']) && $row['is_closed'] == 1) {
				if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])) {
					$status_at 		= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
				}
			} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
				if($row['verify_at'] != "0000-00-00 00:00:00" && !empty($row['verify_at'])) {
					$status_at 		= date(LIST_DATE_FORMAT,strtotime($row['verify_at']));
				}
			} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
				if($row['checked_at'] != "0000-00-00 00:00:00" && !empty($row['checked_at'])) {
					$status_at 		= date(LIST_DATE_FORMAT,strtotime($row['checked_at']));
				}
			}
			return $status_at;
		})
		->addColumn('status',function($row) {
			$status_name 		= "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
			if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
				$status_name  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Approved'>A</span>";
			} else if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2)) {
				$status_name  	= "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Rejected'>R</span>";
			}  else if( isset($row['is_closed']) && $row['is_closed'] == 1) {
				$status_name  	= "<span class='badge badge-glow bg-dark' data-toggle='tooltip' title='Closed'>C</span>";
			} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
				$status_name  	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Verified'>V</span>";
			} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
				$status_name  	= "<span class='badge badge-glow bg-info' data-toggle='tooltip' title='Checked'>CK</span>";
			}
			return $status_name;
		})
		->addColumn('action', function ($row) use ($user_type) {
			$action = ['row' => $row];
			if($user_type == COMPANY_USER_TYPE) {
				return view("company::invoice.transporter-action", $action)->render();
			} else {
				return view("vendor::invoice.transporter-action", $action)->render();					
			}
		})
		->rawColumns(['invoice_reference_no','state_country','po_number','vendor_code','name', 'is_approve_btn', 'status_by', 'status_at', 'status', 'action','cost_type'])
		->make(true);
	}

	/*
	Use 	: Invoice Hard Copy received 
	Author 	: Axay Shah
	Date	: 20 Dec 2022
	*/
	public static function hardCopyReceived($invoice_id,$status=0,$user_id=0,$user_type=1){
		$user_id_data 			= UserIdByUserType(COMPANY_USER_TYPE);
		$user_name_data			= UserNameByUserType(COMPANY_USER_TYPE);
		$data = ($status == 1) ? self::where("id",$invoice_id)->update(array("hard_copy_received"=>$status,"updated_by"=>$user_id,"updated_by_type"=>$user_type)) : false;
		SaveCompanyActionLog((new CompanyLog)->actionVendorHardCopyReceived,$invoice_id,"Invoice Hard Copy Received","vendor_po_invoice_master",$user_id_data,$user_name_data);
		return $data;
	}

	/*
	Use 	: Invoice Hard Copy received 
	Author 	: Axay Shah
	Date	: 20 Dec 2022
	*/
	public static function RejectInvoiceFromAccounting($request,$USER_ID=0){
		$user_id_data 	= UserIdByUserType(COMPANY_USER_TYPE);
		$user_name_data	= UserNameByUserType(COMPANY_USER_TYPE);
		$INVOICE_ID = (isset($request->invoice_id) && (!empty($request->invoice_id)) ? $request->invoice_id : 0);
		$STATUS 	= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
		$REASON 	= (isset($request->remark) && (!empty($request->remark)) ? $request->remark : "");
		$array 		= 	array(
							"accounting_status" => $STATUS,
							"accounting_by" 	=> $USER_ID,
							"accounting_at" 	=> CURRENTDATETIME(),
							"status" 			=> $STATUS,
							"remark" 			=> $REASON,
							"updated_by" 		=> $USER_ID
						) ;
		$invoice_data 	= self::find($INVOICE_ID);
		$EMAIL 			= "";
		if($invoice_data){
			$INVOICE_NO 	= $invoice_data->invoice_reference_no;
			$INVOICE_DATE 	= date("Y-m-d",strtotime($invoice_data->invoice_date));
			$EMAIL_ARRAY 	= array();
			$data 			= self::where("id",$INVOICE_ID)->where("is_approve",1)->where("status",1)->update($array);
			$VENDOR_EMAIL 	= VendorMaster::where("id",$invoice_data->vendor_id)->value("email");
			array_push($EMAIL_ARRAY,$VENDOR_EMAIL);
			if($invoice_data->created_by_type == COMPANY_USER_TYPE){
				$CREATED_ID = VendorPO::where("id",$invoice_data->po_id)->value("created_by"); 
				$EMAIL 		= CompanyUser::where("companyuserid",$CREATED_ID)->value("email");
				if(!empty($EMAIL)){
					array_push($EMAIL_ARRAY,$EMAIL);
				}
			}
			if(!empty($EMAIL_ARRAY)){
				foreach($EMAIL_ARRAY as $VALUE){
					if(!empty($VALUE)){
						$ToEmail 			= $VALUE;
		 				$FromEmail['Email'] = env("MAIL_FROM_ADDRESS");
		 				$FromEmail['Name'] 	= env("MAIL_FROM_NAME");
		 				$Subject 			= "Invoice Rejected From Accounting - #".$INVOICE_NO;
		 				$sendEmail      = Mail::send("company::emails.invoice_reject",['INVOICE_NO' => $INVOICE_NO,"INVOICE_DATE"=> $INVOICE_DATE,"REASON"=>$REASON], function($message) use ($FromEmail,$Subject,$ToEmail) {
			                                $message->from($FromEmail['Email'],$FromEmail['Name']);
			                                $message->to($ToEmail);
			                                $message->bcc("axay.shah@nepra.co.in");
			                                $message->subject($Subject);
			            });
		            }
				}
			}
			SaveCompanyActionLog((new CompanyLog)->actionInvoiceRejectedFromAccounting,$INVOICE_ID,"Invoice Rejected From Accounting","vendor_po_invoice_master",$user_id_data,$user_name_data);
		}
		return $data;
	}

	/*
	Use 	: Check Same Invoice No exist or Not
	Date 	: 13 Feb 2023
	Author 	: Arun
	*/
	public static function checkInvoiceNo($request)
	{
		$invoice_no 	= (isset($request->invoice_no) && (!empty($request->invoice_no)) ? $request->invoice_no : 0);
		$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
		$invoice_id 	= (isset($request->invoice_id) && (!empty($request->invoice_id)) ? decode($request->invoice_id) : 0);
		$user_type 			= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$web 			= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$invoice_date 	= (isset($request->invoice_date) && !empty($request->invoice_date) && ($request->invoice_date != "0000-00-00")) ? date('Y-m-d',strtotime($request->invoice_date)) : "";
		$invoiceCount 	= 0;
		$invoiceData 	= array();
		$po_data 		= array();

		if(!empty($po_id) && $po_id > 0){
			$po_data = VendorPO::find($po_id);
		}
		if(!empty($po_data) && !empty($po_id)){
			$vendor_id 			= (isset($po_data->vendor_id) && (!empty($po_data->vendor_id)) ? $po_data->vendor_id : 0);
			$vendor_branch_id 	= (isset($po_data->vendor_branch_id) && (!empty($po_data->vendor_branch_id)) ? $po_data->vendor_branch_id : 0);
			$net_amount 		= (isset($po_data->net_amount) && (!empty($po_data->net_amount)) ? round(floatval($po_data->net_amount)) : 0);
		} else {
			$vendor_id 			= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$vendor_branch_id 	= (isset($request->vendor_branch_id) && (!empty($request->vendor_branch_id)) ? $request->vendor_branch_id : 0);
			$net_amount 		= (isset($request->net_amount) && (!empty($request->net_amount)) ? round(floatval($request->net_amount)) : 0);
		}

		if (!empty($invoice_no) && !empty($invoice_id) && !empty($vendor_id) && !empty($invoice_date)) {
			$invoiceCheck 	= VendorPOInvoiceMaster::where('invoice_no',$invoice_no)
			->where('vendor_id',$vendor_id)
			->whereYear('invoice_date', date('Y', strtotime($invoice_date)))
			->where('id','!=',$invoice_id)
			->where('status','!=',INVOICE_REJECT_STATUS);
			$invoiceCheck->where(function($query) use ($invoice_no,$net_amount) {
				$query->where('invoice_no',$invoice_no);
				if(!empty($net_amount)) {
					//$query->orWhere('net_amount',$net_amount);
				}
			});
			$invoiceCount 	= $invoiceCheck->count();
			$invoiceData 	= $invoiceCheck->select('id','invoice_reference_no')->get();
		} elseif (!empty($invoice_no) && !empty($vendor_id) && !empty($invoice_date)) {
			$invoiceCheck 	= VendorPOInvoiceMaster::where('vendor_id',$vendor_id)
			->whereYear('invoice_date', date('Y', strtotime($invoice_date)))
			->where('status','!=',INVOICE_REJECT_STATUS);
			$invoiceCheck->where(function($query) use ($invoice_no,$net_amount) {
				$query->where('invoice_no',$invoice_no);
				if(!empty($net_amount)) {
					//$query->orWhere('net_amount',$net_amount);
				}
			});
			$invoiceCount 	= $invoiceCheck->count();
			$invoiceData 	= $invoiceCheck->select('id','invoice_reference_no')->get();
		}
		if($web == 1){
			if($invoiceCount > 0){
				foreach($invoiceData as $key => $value){
					$routeName = ($user_type == COMPANY_USER_TYPE) ? route("company.po.invoice.detail",["id"=>encode($value["id"])]) : route("vendor.po.invoice.detail",["id"=>encode($value["id"])]);
					$invoice_numbers_array[] = "<div class='col-4'><a title='View Invoice Details' href=".$routeName." target='_blank' data-toggle='tooltip' class='text-primary view-details text-sm p-1'><b class='text-sm'>".$value->invoice_reference_no."</b></a></div>";
				}
				$invoiceData = implode(" ",$invoice_numbers_array);
			}
		}
		$is_duplicate_allow = IS_DUPLICATE_INVOICE_ALLOW;
		return array('count' => $invoiceCount, 'is_duplicate_allow' => $is_duplicate_allow, 'data' => $invoiceData, 'msg' => trans('message.DUPLICATE_INVOICE_MSG'));
	}
	/*
	use 	: Action by Pending Accounting Invoice Count
	Author 	: Hardik
	date	: 15-02-2023
	*/
	public static function pendingAccountingInvoiceCount($user_type=0,$user_id=0,$company_id=0,$location=0,$msme_invoice=0)
	{
		$data 	= self::leftjoin('vendor_po as VP','VP.id',"vendor_po_invoice_master.po_id")
				->where("vendor_po_invoice_master.accounting_status",0)
				->where("vendor_po_invoice_master.is_approve",1)
				->where("vendor_po_invoice_master.status",1);
		if(!empty($msme_invoice) && $msme_invoice == 1) {
			$data->leftjoin('vendor_master', function($join)
			{
			   $join->on('vendor_master.id', '=', 'vendor_po_invoice_master.vendor_id');
			});
			$data->where("vendor_master.is_msme_act", $msme_invoice);
		}
		if($user_type == COMPANY_USER_TYPE) {
			$allowed_locations = (!empty($location))?array($location):getAllowedLocations($user_id);
			if (!empty($allowed_locations)) {
				$data->where(function($query) use ($allowed_locations) {
					$query->WhereIn('vendor_po_invoice_master.shipping_address_id',$allowed_locations);
					$query->orWhereIn('VP.shipping_address_id',$allowed_locations);
				});
			}
		}
		$result = $data->count();
		return $result;
	}
	/*
	use 	: Payment Due Count Invoice List
	Author 	: Hardik
	date	: 16/02/23
	*/
	public static function paymentDueCount($user_id=0,$location=0,$todayDue=0)
	{
		$data 	= self::select(\DB::raw("ROUND(SUM(vendor_po_invoice_master.net_amount) - SUM(vendor_po_invoice_master.total_paid_amt)) as total_amount"))->leftjoin('vendor_po as VP','VP.id',"vendor_po_invoice_master.po_id")
				->where("vendor_po_invoice_master.is_approve",1)
				->where("vendor_po_invoice_master.status",1)
				->whereIn("vendor_po_invoice_master.payment_status",[0]);

		if($todayDue==1){
			$data->where("vendor_po_invoice_master.payment_date",Carbon::today());
		} else {
			$data->where("vendor_po_invoice_master.payment_date",'<',Carbon::today());
		}
		
		$allowed_locations = (!empty($location))?array($location):getAllowedLocations($user_id);
		if (!empty($allowed_locations)) {
			$data->where(function($query) use ($allowed_locations) {
				$query->WhereIn('vendor_po_invoice_master.shipping_address_id',$allowed_locations);
				$query->orWhereIn('VP.shipping_address_id',$allowed_locations);
			});
		}
		$result = $data->get();
		
		$result = (isset($result[0]['total_amount']) && !empty($result[0]['total_amount'])) ? _FormatNumberV2($result[0]['total_amount']) : 0;
		return $result;
	}

	/*
	Use 	: Get Ho approval flag
	Date 	: 01 March 2023
	Author 	: Arun
	*/
	public static function checkHoApproval($invoice_id,$user_id=0,$group_id,$MatrixData,$created_by_type=COMPANY_USER_TYPE) 
	{
		$ho_approval_flag = 0;
		$is_department_ho_approve 	= self::checkHoApprovalDepartment($invoice_id,$created_by_type);
		if($is_department_ho_approve == 0){
			return $ho_approval_flag;
		}
		if($created_by_type == COMPANY_USER_TYPE) {
			$invoice_data = self::select('vendor_po_invoice_master.id','vendor_po_invoice_master.is_audited','vendor_po_invoice_master.is_checked','vendor_po_invoice_master.is_verify','vendor_po_invoice_master.is_ho_approve','vendor_po_invoice_master.ho_approve_by','vendor_po_invoice_master.is_approve','department.ho_approval','company_user.department_id')
				->leftjoin('company_user','company_user.companyuserid','vendor_po_invoice_master.created_by')
				->leftjoin('department','department.id','company_user.department_id')
				->where('vendor_po_invoice_master.id',$invoice_id)
				->first();
		} else {
			$invoice_data = self::select('vendor_po_invoice_master.id','vendor_po_invoice_master.is_audited','vendor_po_invoice_master.is_checked','vendor_po_invoice_master.is_verify','vendor_po_invoice_master.is_ho_approve','vendor_po_invoice_master.ho_approve_by','vendor_po_invoice_master.is_approve','department.ho_approval','company_user.department_id')
				->leftjoin('vendor_po','vendor_po.id','vendor_po_invoice_master.po_id')
				->leftjoin('company_user','company_user.companyuserid','vendor_po.created_by')
				->leftjoin('department','department.id','company_user.department_id')
				->where('vendor_po_invoice_master.id',$invoice_id)
				->first();
		}
		$user_department = CompanyUser::where('companyuserid',$user_id)->value('department_id');
		if($invoice_data->ho_approval == 1 && $invoice_data->is_approve != 2 && $invoice_data->is_verify != 2 && $invoice_data->is_checked != 2 && $invoice_data->is_ho_approve != 1) {
			$isHOApproveRight		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnHOApprovalRights,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			if($isHOApproveRight == true && in_array($user_id, array_merge(...array_values($MatrixData)))){
				$ho_approval_flag = 0;
			} else {
				//if($invoice_data->is_approve == 0 && isset($MatrixData[4]) &&  $user_id != $MatrixData[4] && $isHOApproveRight == true && $invoice_data->department_id == $user_department){
				if (((count($MatrixData)  == 2 && $invoice_data->is_audited == 1 && !in_array($user_id, $MatrixData[4])) || (count($MatrixData)  == 3 && $invoice_data->is_verify != 1 && !in_array($user_id, $MatrixData[3])) || (count($MatrixData)  == 4 && $invoice_data->is_checked == 1 && !in_array($user_id, $MatrixData[2]))) && $isHOApproveRight == true && $invoice_data->department_id == $user_department) {
					$ho_approval_flag = 1;
				} elseif($invoice_data->is_approve == 0 && (count($MatrixData)  == 2 && $invoice_data->is_audited == 1 && in_array($user_id, $MatrixData[4])) || (count($MatrixData)  == 3 && in_array($user_id, $MatrixData[3])) || (count($MatrixData)  == 4 && $invoice_data->is_checked == 1 && !in_array($user_id, $MatrixData[2]))){
					$ho_approval_flag = 2;
				}
			}
		}

		return $ho_approval_flag;
	}
	
	/*
	Use 	: Check Ho approval for user department
	Date 	: 03 March 2023
	Author 	: Arun
	*/
	public static function checkHoApprovalDepartment($invoice_id,$created_by_type) {
		$Ho_approval_count = 0;
		if($created_by_type == COMPANY_USER_TYPE) {
			$Ho_approval_count = self::select('vendor_po_invoice_master.id')
				->leftjoin('company_user','company_user.companyuserid','vendor_po_invoice_master.created_by')
				->leftjoin('company_user_branch_map','company_user_branch_map.company_user_id','company_user.companyuserid')
				->leftjoin('company_branches','company_branches.id','company_user_branch_map.branch_id')
				->leftjoin('department','department.id','company_user.department_id')
				->where('vendor_po_invoice_master.id',$invoice_id)
				->where('department.ho_approval',1)
				->where('company_user_branch_map.is_default',1)
				->where('company_branches.is_head_qtr','!=',1)
				->count();
		} else {
			$Ho_approval_count = self::select('vendor_po_invoice_master.id')
				->leftjoin('vendor_po','vendor_po.id','vendor_po_invoice_master.po_id')
				->leftjoin('company_user','company_user.companyuserid','vendor_po.created_by')
				->leftjoin('company_user_branch_map','company_user_branch_map.company_user_id','company_user.companyuserid')
				->leftjoin('company_branches','company_branches.id','company_user_branch_map.branch_id')
				->leftjoin('department','department.id','company_user.department_id')
				->where('vendor_po_invoice_master.id',$invoice_id)
				->where('department.ho_approval',1)
				->where('company_user_branch_map.is_default',1)
				->where('company_branches.is_head_qtr','!=',1)
				->count();
		}
		return $Ho_approval_count;
	}

	/*
	Use 	: Payment Tat Report
	Date	: 31/03/23
	Author 	: Hardik
	*/
	public static function PaymentTatReport($request,$user_type=0,$user_id=0) {
		$hard_copy_received 	= (isset($request->hard_copy_received) && (!empty($request->hard_copy_received)) ? $request->hard_copy_received : 0);
		$action_by_me 	= (isset($request->action_by_me) && (!empty($request->action_by_me)) ? $request->action_by_me : 0);
		$is_transporter_invoice = (isset($request->is_transporter_invoice) && (!empty($request->is_transporter_invoice)) ? $request->is_transporter_invoice : 0);
		$po_number 				= (isset($request->po_number) && (!empty($request->po_number)) ? $request->po_number : 0);
		$vendor_code 			= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : 0);
		$vendor_name 			= (isset($request->vendor_name) && (!empty($request->vendor_name)) ? $request->vendor_name : 0);
		$keyword 							= (isset($request->keyword) && (!empty($request->keyword)) ) ?  $request->keyword : "";
		$is_approval						= (isset($request->is_approval)) ?  $request->is_approval : "-1";
		$payment_status						= (isset($request->payment_status)) ?  $request->payment_status : "-1";
		$start_date 						= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : "";
		$end_date 							= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$payment_date 							= (isset($request->payment_date) && !empty($request->payment_date)) ? date("Y-m-d",strtotime($request->payment_date)) : "";
		$stage_name	 						= (isset($request->stage_name) && (!empty($request->stage_name)) ? $request->stage_name : 0);
		$tat_stage_name	 					= (isset($request->tat_stage_name) && (!empty($request->tat_stage_name)) ? $request->tat_stage_name : 0);
		$cost_type 							= (isset($request->cost_type) && (!empty($request->cost_type)) ? $request->cost_type : 0);
		$group_id 							= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : "");
		$location_id 						= (isset($request->location_id) && (!empty($request->location_id)) ? $request->location_id : "");
		$shipping_address_id 				= (isset($request->shipping_address_id) && (!empty($request->shipping_address_id)) ? $request->shipping_address_id : "");
		$tat 								= (isset($request->tat) && (!empty($request->tat)) ? $request->tat : "");
		$msme_act 							= (isset($request->msme_act)) ?  $request->msme_act : -1;
		$ons_class_id 						= (isset($request->ons_class_id) && (!empty($request->ons_class_id)) ? $request->ons_class_id : "");
		$ons_department_id 					= (isset($request->ons_department_id) && (!empty($request->ons_department_id)) ? $request->ons_department_id : "");
		$accounting_status 					= (isset($request->accounting_status) && (!empty($request->accounting_status)) ? $request->accounting_status : 0);
		$invoice_reference_no 				= (isset($request->invoice_reference_no) && (!empty($request->invoice_reference_no)) ? $request->invoice_reference_no : "");
		$payment_due_status 				= (isset($request->payment_due_status) && (!empty($request->payment_due_status)) ? $request->payment_due_status : 0);
		$status_name	= 0;
		$head_user 		= '';
		$record_ids 	= '';
		$data 	= self::select( 
					'vendor_po_invoice_master.*',
					"vendor_po_invoice_master.id as invoice_id",
					"vendor_po_invoice_master.payment_date as invoice_payment_date",
					"VP.approved_at as po_approve_date",
					"VM.is_msme_act",
					"VM.vendor_code",
					\DB::raw("VM.name as vendor_name"),
					\DB::raw("PT.para_value as payment_terms_name"),
					\DB::raw("CONCAT(ACOM.firstname,' ',ACOM.lastname) as accounting_by_name"),
					\DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) as approved_by_name")
			)
		->join('vendor_master as VM','vendor_po_invoice_master.vendor_id','VM.id')
		->leftjoin('company_parameter as PT','PT.para_id',"VM.payment_terms")
		->leftjoin('vendor_po as VP','VP.id',"vendor_po_invoice_master.po_id")
		->leftjoin('company_user as ACOM','ACOM.companyuserid','vendor_po_invoice_master.accounting_by')
		->leftjoin('company_user as APPROVER','vendor_po_invoice_master.approved_by','APPROVER.companyuserid')
		->leftjoin('company_parameter as CP','CP.para_id',"vendor_po_invoice_master.cost_type")
		->whereIn(DB::raw("vendor_po_invoice_master.payment_status"), [1,2]);

		if(!empty($invoice_reference_no)) {
			$data->Where("vendor_po_invoice_master.invoice_reference_no","like","%".$invoice_reference_no."%");
		}

		if (!empty($start_date) && !empty($end_date)) {
			$data->whereBetween('vendor_po_invoice_master.payment_date', [$start_date." 00:00:00", $end_date." 23:59:59"]);
		} elseif (!empty($start_date)) {
			$data->where('vendor_po_invoice_master.payment_date', ">=", $start_date." 00:00:00")
				->where("vendor_po_invoice_master.payment_date", "<=", $start_date." 23:59:59");
		} elseif (!empty($end_date)) {
			$data->where('vendor_po_invoice_master.payment_date', ">=", $end_date." 00:00:00")
					->where("vendor_po_invoice_master.payment_date", "<=", $end_date." 23:59:59");
		}

		if(isset($payment_status)) {
			if($payment_status == 1) {
				$data->where(DB::raw("vendor_po_invoice_master.payment_status"), '=', $payment_status);
			} else if($payment_status == 2) {
				$data->where(DB::raw("vendor_po_invoice_master.payment_status"), '=', $payment_status);
			} else {
			}
		}

		if(!empty($vendor_name)) {
			$data->Where("VM.name","like","%".$vendor_name."%");
		}
		if(!empty($vendor_code)) {
			$data->Where("VM.vendor_code","like","%".$vendor_code."%");
		}
		if(isset($msme_act)) {
			if($msme_act == 1) {
				$data->where(DB::raw("VM.is_msme_act"), '=', $msme_act);
			} else if($msme_act == 0) {
				$data->where(DB::raw("VM.is_msme_act"), '=', '0');
			}
		}
		if(!empty($payment_due_status)){
			if($payment_due_status == 1){
				$data->where('vendor_po_invoice_master.payment_date', ">=", \DB::raw("(select DATE_FORMAT(`invoice_payment_mapping`.`created_at`,'%Y-%m-%d') from `invoice_payment_mapping` left join company_user as ACOM on ACOM.companyuserid=invoice_payment_mapping.created_by where invoice_payment_mapping.is_invoice=1 and invoice_payment_mapping.status=1 and invoice_payment_mapping.invoice_id=vendor_po_invoice_master.id order by invoice_payment_mapping.id desc limit 1)"));
			} else if($payment_due_status == 2){
				$data->where('vendor_po_invoice_master.payment_date', "<", \DB::raw("(select DATE_FORMAT(`invoice_payment_mapping`.`created_at`,'%Y-%m-%d') from `invoice_payment_mapping` left join company_user as ACOM on ACOM.companyuserid=invoice_payment_mapping.created_by where invoice_payment_mapping.is_invoice=1 and invoice_payment_mapping.status=1 and invoice_payment_mapping.invoice_id=vendor_po_invoice_master.id order by invoice_payment_mapping.id desc limit 1)"));
			}
		}

		return $data;
	}

	/*
	Use 	: Expense Report
	Date	: 15/05/23
	Author 	: Hardik
	*/
	public static function ExpenseReport($request) {
		$hard_copy_received 	= (isset($request->hard_copy_received) && (!empty($request->hard_copy_received)) ? $request->hard_copy_received : 0);
		$action_by_me 	= (isset($request->action_by_me) && (!empty($request->action_by_me)) ? $request->action_by_me : 0);
		$is_transporter_invoice = (isset($request->is_transporter_invoice) && (!empty($request->is_transporter_invoice)) ? $request->is_transporter_invoice : 0);
		$po_number 				= (isset($request->po_number) && (!empty($request->po_number)) ? $request->po_number : 0);
		$vendor_code 			= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : 0);
		$vendor_name 			= (isset($request->vendor_name) && (!empty($request->vendor_name)) ? $request->vendor_name : 0);
		$keyword 							= (isset($request->keyword) && (!empty($request->keyword)) ) ?  $request->keyword : "";
		$is_approval						= (isset($request->is_approval)) ?  $request->is_approval : "-1";
		$payment_status						= (isset($request->payment_status)) ?  $request->payment_status : "-1";
		$start_date 						= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : "";
		$end_date 							= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$payment_date 							= (isset($request->payment_date) && !empty($request->payment_date)) ? date("Y-m-d",strtotime($request->payment_date)) : "";
		$stage_name	 						= (isset($request->stage_name) && (!empty($request->stage_name)) ? $request->stage_name : 0);
		$tat_stage_name	 					= (isset($request->tat_stage_name) && (!empty($request->tat_stage_name)) ? $request->tat_stage_name : 0);
		$cost_type 							= (isset($request->cost_type) && (!empty($request->cost_type)) ? $request->cost_type : 0);
		$group_id 							= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : "");
		$location_id 						= (isset($request->location_id) && (!empty($request->location_id)) ? $request->location_id : "");
		$shipping_address_id 				= (isset($request->shipping_address_id) && (!empty($request->shipping_address_id)) ? $request->shipping_address_id : "");
		$ons_class_id 						= (isset($request->ons_class_id) && (!empty($request->ons_class_id)) ? $request->ons_class_id : "");
		$ons_department_id 					= (isset($request->ons_department_id) && (!empty($request->ons_department_id)) ? $request->ons_department_id : "");
		$accounting_status 					= (isset($request->accounting_status) && (!empty($request->accounting_status)) ? $request->accounting_status : 0);
		$invoice_reference_no 				= (isset($request->invoice_reference_no) && (!empty($request->invoice_reference_no)) ? $request->invoice_reference_no : "");
		$expense_type 						= (isset($request->expense_type) && (!empty($request->expense_type)) ? $request->expense_type : 0);
		$status_name	= 0;
		$head_user 		= '';
		$record_ids 	= '';
		$data 	= self::select( 
					'vendor_po_invoice_master.*',
					"vendor_po_invoice_master.id as invoice_id",
					"vendor_po_invoice_master.payment_date as invoice_payment_date",
					"VP.approved_at as po_approve_date",
					"VM.vendor_code",
    				"VM.name AS vendor_name",
    				"VM.is_msme_act",
    				\DB::raw("IF(CB.ho_name IS NULL or CB.ho_name = '', CB_IM.ho_name, CB.ho_name) as location"),
					\DB::raw("CONCAT(nsem.ons_code,' ',nsem.name) as expense_type"),
					\DB::raw("SUM(vid.gross_amount) as gross_amount"),
					\DB::raw("SUM(vid.gst_amount) as gst_amount"),
					\DB::raw("SUM(vid.net_amount) as net_amount"),
					\DB::raw("VM.name as vendor_name"),
					\DB::raw("nsdm.department_name as department_name"),
					\DB::raw("PT.para_value as payment_terms_name"),
					\DB::raw("CONCAT(ACOM.firstname,' ',ACOM.lastname) as accounting_by_name"),
					\DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) as approved_by_name"),
					\DB::raw("CONCAT(VCU.firstname,' ',VCU.lastname) as verified_by_name"),
					\DB::raw("CONCAT(ACU.firstname,' ',ACU.lastname) as audited_by_name")
			)
		->leftjoin('vendor_master as VM','vendor_po_invoice_master.vendor_id','VM.id')
		->leftjoin('vendor_invoice_item_detail as vid','vid.invoice_id','vendor_po_invoice_master.id')
		->leftjoin('net_suit_expense_master as nsem','nsem.id','vid.net_suit_expense_type')
		->leftjoin('net_suit_class_master as nscm','nscm.id','vendor_po_invoice_master.net_suit_class_id')
		->leftjoin('net_suit_department_master as nsdm','nsdm.id','vendor_po_invoice_master.net_suit_department_id')
		->leftjoin('net_suit_tds_section_master as NSTSM','NSTSM.id','vid.net_suit_tds_section_type')
		->leftjoin('company_parameter as PT','PT.para_id',"VM.payment_terms")
		->leftjoin('vendor_po as VP','VP.id',"vendor_po_invoice_master.po_id")
		->leftjoin('company_branches as CB','CB.id',"VP.shipping_address_id")
		->leftjoin('company_branches as CB_IM','CB_IM.id','vendor_po_invoice_master.shipping_address_id')
		->leftjoin('company_master as company','company.id',"vendor_po_invoice_master.company_id")
		->leftjoin('company_user as ACOM','ACOM.companyuserid','vendor_po_invoice_master.accounting_by')
		->leftjoin('company_user as APPROVER','vendor_po_invoice_master.approved_by','APPROVER.companyuserid')
		->leftjoin('company_user as VCU','vendor_po_invoice_master.verify_by','VCU.companyuserid')
		->leftjoin('company_user as ACU','vendor_po_invoice_master.audited_by','ACU.companyuserid')
		->leftjoin('company_parameter as CP','CP.para_id',"vendor_po_invoice_master.cost_type")
		->where("vid.status", 1)
		->where("vendor_po_invoice_master.accounting_status", 1)
		->groupBy('vid.net_suit_expense_type','vendor_po_invoice_master.id');

		if(!empty($invoice_reference_no)) {
			$data->where(function($query) use ($invoice_reference_no) {
				$query->Where("vendor_po_invoice_master.invoice_reference_no","like","%".$invoice_reference_no."%");
				$query->orWhere("vendor_po_invoice_master.invoice_no","like","%".$invoice_reference_no."%");
			});
		}
		if(!empty($expense_type)) {
			$data->Where("nsem.id","=",$expense_type);
		}
		if (!empty($start_date) && !empty($end_date)) {
			$data->whereBetween('vendor_po_invoice_master.invoice_date', [$start_date." 00:00:00", $end_date." 23:59:59"]);
		} elseif (!empty($start_date)) {
			$data->where('vendor_po_invoice_master.invoice_date', ">=", $start_date." 00:00:00")
				->where("vendor_po_invoice_master.invoice_date", "<=", $start_date." 23:59:59");
		} elseif (!empty($end_date)) {
			$data->where('vendor_po_invoice_master.invoice_date', ">=", $end_date." 00:00:00")
					->where("vendor_po_invoice_master.invoice_date", "<=", $end_date." 23:59:59");
		}
		if(!empty($vendor_code)) {
			$data->Where("VM.vendor_code","like","%".$vendor_code."%");
		}
		if(!empty($vendor_name)) {
			$data->Where("VM.name","like","%".$vendor_name."%");
		}
		$data 	= 	$data->orderBy('vendor_po_invoice_master.id','desc')->get()->toArray();

		return $data;
	}

	/*
	Use 	: Get Last Three same invoice rate for transporter.
	Date	: 07 April 2023
	Author 	: Arun
	*/
	public static function getSameItemRate($invoice_id) {
		$sameInvoiceList = array();
		$itemDescription = self::leftjoin('vendor_invoice_item_detail','vendor_invoice_item_detail.invoice_id','vendor_po_invoice_master.id')
		->leftjoin('vendor_po','vendor_po.id','vendor_po_invoice_master.po_id')
		->where('vendor_po_invoice_master.id',$invoice_id)
		->where('vendor_po.lr_record_id','>',0)
		->select(DB::raw("REPLACE(vendor_invoice_item_detail.description,' ','') as description"),'vendor_po_invoice_master.po_id')
		->first();
		if(isset($itemDescription->description) && !empty($itemDescription->description) && !empty($itemDescription->po_id)) {
			$sameInvoiceList = self::select('vendor_po_invoice_master.id','vendor_po_invoice_master.invoice_reference_no','vendor_invoice_item_detail.rate','vendor_invoice_item_detail.description')
			->leftjoin('vendor_invoice_item_detail','vendor_invoice_item_detail.invoice_id','vendor_po_invoice_master.id')
			->leftjoin('vendor_po','vendor_po.id','vendor_po_invoice_master.po_id')
			->where(DB::raw("REPLACE(vendor_invoice_item_detail.description,' ','')"),$itemDescription->description)
			->where('vendor_po_invoice_master.id','!=',$invoice_id)
			->where('vendor_po.id','!=',$itemDescription->po_id)
			->where('vendor_po_invoice_master.status',1)
			->where('vendor_po.lr_record_id','>',0)
			->groupBy('vendor_po_invoice_master.po_id')
			->limit(3)
			->orderBy('vendor_po_invoice_master.id','DESC')
			->get();
		}
		return $sameInvoiceList;
	}

	/*
	use 	: Assing Invoice to User
	Author 	: Hardik
	date	: 31/05/23
	*/
	public static function assignUser($request,$user_type,$user_id=0,$invoice_ids=0)
	{
		try {
			DB::beginTransaction();
			self::whereIn('id',$invoice_ids)->update(['assign_to'=>$request->assign_to,'updated_by'=>$user_id,'updated_by_type'=>$user_type]);

			CompanyUser::where('companyuserid',$request->user_id)->update(['assign_to'=>$request->assign_to]);

			DB::commit();
			return true;
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			DB::rollBack();
			return $e;
		}
	}

	/*
	Use 	: Vendor Invoice Report
	Date	: 25/09/2023
	Author 	: Arun Baghel
	*/
	public static function vendorInvoiceReport($request,$user_type,$user_id,$count=0) {

		$vendor_code 			= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : 0);
		$vendor_name 			= (isset($request->vendor_name) && (!empty($request->vendor_name)) ? $request->vendor_name : 0);
		$amount_filter 			= (isset($request->amount_filter) && (!empty($request->amount_filter)) ? $request->amount_filter : "");
		$amount 				= (isset($request->amount) && (!empty($request->amount)) ? $request->amount : "");
		$start_date 			= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : '';
		$end_date 				= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : '';

		$data 	= self::select(
					\DB::raw("SUM(vendor_po_invoice_master.gross_amount) as gross_amount"),
					\DB::raw("COUNT(vendor_po_invoice_master.id) as no_of_invoice"),
					"VM.id AS vendor_id",
					"VM.vendor_code",
    				"VM.name AS vendor_name",
    				"VM.is_msme_act",
			)
		->leftjoin('vendor_master as VM','vendor_po_invoice_master.vendor_id','VM.id')
		->where('vendor_po_invoice_master.status','!=',2)
		->groupBy('VM.id');

		if (!empty($start_date) && !empty($end_date)) {
			$data->whereBetween('vendor_po_invoice_master.created_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
		} elseif (!empty($start_date)) {
			$data->where('vendor_po_invoice_master.created_at', ">=", $start_date." 00:00:00")
				->where("vendor_po_invoice_master.created_at", "<=", $start_date." 23:59:59");
		} elseif (!empty($end_date)) {
			$data->where('vendor_po_invoice_master.created_at', ">=", $end_date." 00:00:00")
					->where("vendor_po_invoice_master.created_at", "<=", $end_date." 23:59:59");
		}

		if(!empty($vendor_code)) {
			$data->Where("VM.vendor_code","like","%".$vendor_code."%");
		}

		if(!empty($vendor_name)) {
			$data->Where("VM.name","like","%".$vendor_name."%");
		}
		if(!empty($amount_filter) && !empty($amount)) {
			$data->having("gross_amount",$amount_filter,$amount);
		}

		$result         = [];
        if(isset($count) && $count == 1){
            $result = $data->get()->count();
        } else {
            $start      = ($request->start) ? $request->start : 0;
            $length     = ($request->length) ? $request->length : 10;

            if($count == 0) {
                $data   = $data->skip($start)->take($length);
            }
            $result = $data->orderBy('VM.is_msme_act','DESC')->orderBy('gross_amount','DESC')->get()->toArray();
        }
        return $result;
	}

	/*
	Use 	: Vendor Po List
	Date	: 25/09/2023
	Author 	: Arun Baghel
	*/
	public static function vendor_invoice_list($request) {
		$data 					= [];
		$vendor_id 				= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
		$vendor_name 			= (isset($request->vendor_name) && (!empty($request->vendor_name)) ? $request->vendor_name : 0);
		$start_date 			= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : '';
		$end_date 				= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : '';
		if (!empty($vendor_id)) {
			$data 	= self::select(
						"vendor_po_invoice_master.id",
						"vendor_po_invoice_master.invoice_reference_no",
						"vendor_po_invoice_master.gross_amount",
						"vendor_po_invoice_master.cost_type",
						"vendor_po_invoice_master.status",
						"vendor_po_invoice_master.is_audited",
						"vendor_po_invoice_master.audited_by",
						"vendor_po_invoice_master.audited_at",
						"vendor_po_invoice_master.is_checked",
						"vendor_po_invoice_master.checked_by",
						"vendor_po_invoice_master.checked_at",
						"vendor_po_invoice_master.is_verify",
						"vendor_po_invoice_master.verify_by",
						"vendor_po_invoice_master.verify_at",
						"vendor_po_invoice_master.is_ho_approve",
						"vendor_po_invoice_master.ho_approve_by",
						"vendor_po_invoice_master.ho_approve_at",
						"vendor_po_invoice_master.is_approve",
						"vendor_po_invoice_master.approved_by",
						"vendor_po_invoice_master.approve_at",
						"vendor_po_invoice_master.accounting_status",
						"vendor_po_invoice_master.accounting_by",
						"vendor_po_invoice_master.accounting_at",
						"vendor_po_invoice_master.created_at",
						"vendor_po_invoice_master.created_by_type",
						"vendor_po_invoice_master.updated_by",
						"vendor_po_invoice_master.updated_by_type",
						"VM.id AS vendor_id",
						"VM.vendor_code",
	    				"VM.name AS vendor_name",
	    				"VM.is_msme_act",
	    				DB::raw("IF(vendor_po_invoice_master.created_by_type = 1,CONCAT(CREATER.firstname,' ',CREATER.lastname),'Created By Vendor') as create_by_name"),
	    				DB::raw("IF(vendor_po_invoice_master.updated_by_type = 1,CONCAT(UPDATER.firstname,' ',UPDATER.lastname),'Updated By Vendor') as updated_by_name"),
	    				DB::raw("CONCAT(ACOM.firstname,' ',ACOM.lastname) AS accounting_by_name"),
						DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
						DB::raw("CONCAT(CHECKER.firstname,' ',CHECKER.lastname) AS checked_by_name"),
						DB::raw("CONCAT(VERIFIER.firstname,' ',VERIFIER.lastname) AS verified_by_name"),
	    				DB::raw("DATE(vendor_po_invoice_master.created_at) AS created_date"),
	    				DB::raw("DATE(vendor_po_invoice_master.updated_at) AS updated_date")
				)
			->leftjoin('vendor_master as VM','vendor_po_invoice_master.vendor_id','VM.id')
			->leftjoin('company_user as CREATER','CREATER.companyuserid','vendor_po_invoice_master.created_by')
			->leftjoin('company_user as UPDATER','UPDATER.companyuserid','vendor_po_invoice_master.updated_by')
			->leftjoin('company_user as APPROVER','vendor_po_invoice_master.approved_by','APPROVER.companyuserid')
			->leftjoin('company_user as CHECKER','vendor_po_invoice_master.checked_by','CHECKER.companyuserid')
			->leftjoin('company_user as VERIFIER','vendor_po_invoice_master.verify_by','VERIFIER.companyuserid')
			->leftjoin('company_user as ACOM','ACOM.companyuserid','vendor_po_invoice_master.accounting_by')
			->where('vendor_po_invoice_master.vendor_id',$vendor_id)
			->where('vendor_po_invoice_master.status','!=',2);
			if (!empty($start_date) && !empty($end_date)) {
				$data->whereBetween('vendor_po_invoice_master.created_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
			} elseif (!empty($start_date)) {
				$data->where('vendor_po_invoice_master.created_at', ">=", $start_date." 00:00:00")
					->where("vendor_po_invoice_master.created_at", "<=", $start_date." 23:59:59");
			} elseif (!empty($end_date)) {
				$data->where('vendor_po_invoice_master.created_at', ">=", $end_date." 00:00:00")
						->where("vendor_po_invoice_master.created_at", "<=", $end_date." 23:59:59");
			}
			$data 	= 	$data->orderBy('vendor_po_invoice_master.created_at','asc')->get()->toArray();
		}
		return $data;
	}

		/*
	Use 	: Po Invoice Change Date
	Date 	: 17/12/2024
	Author 	: Nishit
	*/
	public static function ChangeDate($request,$vendor_id) {
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$user_id_data 	= UserIdByUserType($user_type);

		$VendorData 	= self::find($vendor_id);
		$user_name_data	= UserNameByUserType($user_type);

		if (!empty($VendorData)) {
			if ($VendorData->invoice_date) {
				$VendorData->invoice_date = $request->date;
				$VendorData->save();
				SaveCompanyActionLog((new CompanyLog)->actionInvoiceUpdate,$vendor_id,$request->remark,"vendor_po_invoice_master",$user_id_data,$user_name_data);
				return $VendorData->date;
			} 
		}
	}

	/*
	Use 	: Change Status
	Date 	: 10/02/2025
	Author 	: Nishit
	*/
	public static function ChangeStatus($request,$vendor_id) {
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$user_id_data 	= UserIdByUserType($user_type);
		$user_name_data	= UserNameByUserType($user_type);
		$VendorData 	= self::find($vendor_id);
		$change_by 		= UserNameByUserType($user_type);
		if (!empty($VendorData)) {
			if ($request->status == 0) {
				$VendorData->status = 0;
				$VendorData->save();
				SaveCompanyActionLog((new CompanyLog)->actionVendorChangeStatus,$vendor_id,$request->remark,"vendor_po_invoice_master",$user_id_data,$user_name_data);
				return $VendorData->status;
			}
			if($request->status == 2) {

				$VendorData->status = 2;
				$VendorData->is_audited = 2;
				$VendorData->save();
				SaveCompanyActionLog((new CompanyLog)->actionVendorChangeStatus,$vendor_id,$request->remark,"vendor_po_invoice_master",$user_id_data,$user_name_data);
				return $VendorData->status;
			}
		}
	}
}