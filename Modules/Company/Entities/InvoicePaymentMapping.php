<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\VendorPO;
use App\Models\PushNotification;
use App\Models\PushNotificationAction;
use App\Models\SendSMSAction;
use App\Classes\SendSMS;

class InvoicePaymentMapping extends Model
{
    protected 	$table 		=	'invoice_payment_mapping';
	protected 	$guarded 	=	['id'];
	protected 	$primaryKey =	'id'; // or null
	public 		$timestamps = 	true;

	/*
	Use 	: To Store CSV Details Data
	Author 	: Axay Shah
	Date 	: 24-11-2022
	*/
	public static function addInvoiceDetails($payment_id,$invoice_id,$is_invoice,$amount=0,$paid_date,$status,$created_by,$updated_by,$bank_no,$ons_ref_id,$utr_ref="",$remark=""){
		$id 	= 0;
		$new 	= new self;
		$new->payment_id 	= $payment_id;
		$new->invoice_id 	= $invoice_id;
		$new->status 		= $status;
		$new->paid_amount 	= $amount;
		$new->ons_paid_date = $paid_date;
		$new->created_by 	= $created_by;
		$new->updated_by 	= $updated_by;
		$new->ons_ref_id 	= $ons_ref_id;
		$new->bank_no 		= $bank_no;
		$new->remark 		= $remark;
		$new->utr_ref 		= $utr_ref;
		$new->is_invoice 	= $is_invoice;
		if($new->save()){
			$new->status =  $status;
			$new->save();
			$id =  $new->id;
		}
		return $id;
	}

	/*
	Use 	: Process Payment
	Author 	: Arun Baghel
	Date 	: 10-07-2023
	*/
	public static function paymentProcess() {

		$user_id_data 		= 1;
		$user_name_data		= 'Admin';
		$send_sms 			= 0;
		$send_notification 	= 0;
		$remainingPayment = self::where('is_processed',0)->orderBy('id','ASC')->get();
		if(!empty($remainingPayment)){
			foreach ($remainingPayment as $key => $detail) {
				$id     		= isset($detail->id) ? $detail->id : 0;
				$invoice_id     = isset($detail->invoice_id) ? $detail->invoice_id : 0;
	        	$amount         = isset($detail->paid_amount) ? $detail->paid_amount : 0;

	        	if(!empty($invoice_id) && $amount > 0 && $detail->status == 1)
	        	{
	        		self::where('id',$id)->update(['is_processed' => 1]);
	        		$invoiceData = [];
	        		if($detail->is_invoice == 1){
						$invoiceData = VendorPOInvoiceMaster::find($invoice_id);
						if($invoiceData){
							if($invoiceData->status != 2){
								$paid_amount 				 = 0;
								$paid_amount 				 = ($amount + $invoiceData->total_paid_amt);
								$invoiceData->total_paid_amt = $paid_amount;
								$invoiceData->payment_status = (($paid_amount == $invoiceData->net_amount) || abs($paid_amount - $invoiceData->net_amount) < 1) ? 2 : 1;
								SaveCompanyActionLog((new CompanyLog)->actionUploadPaymentSheet,$invoice_id,"Upload payment sheet","invoice_payment_mapping",$user_id_data,$user_name_data);
								$invoiceData->save();
							}
						}
					}elseif($detail->is_invoice == 0){
						$invoiceData = VendorPO::find($invoice_id);
						if($invoiceData){
							if($invoiceData->status != 2){
								$paid_amount 				 = 0;
								$paid_amount 				 = ($amount + $invoiceData->total_paid_amt);
								$invoiceData->total_paid_amt = $paid_amount;
								$invoiceData->payment_status = (($paid_amount == $invoiceData->net_amount) || abs($paid_amount - $invoiceData->net_amount) < 1) ? 2 : 1;
								SaveCompanyActionLog((new CompanyLog)->actionUploadPaymentSheet,$invoice_id,"Upload payment sheet","invoice_payment_mapping",$user_id_data,$user_name_data);
								$invoiceData->save();
							}
						}
					}

					if (isset($invoiceData->status) && $invoiceData->status == 1) {

		        		$invoiceData = VendorPOInvoiceMaster::select('vendor_po_invoice_master.invoice_reference_no','VM.name','VM.id','VM.mobile')
		                    ->leftjoin('vendor_master as VM','VM.id',"vendor_po_invoice_master.vendor_id")
		                    ->where('vendor_po_invoice_master.id',$invoice_id)->first();

		                $notification_action_id = (new PushNotificationAction)->actionInvoicePayment;
			            $title      = trans('message.INVOICE_PAYMENT_TITLE',["NO" => $invoiceData->invoice_reference_no]);
			            $message    = trans('message.INVOICE_PAYMENT_MESSAGE',["NO" => $invoiceData->invoice_reference_no,"NAME" => $invoiceData->name, "AMT" => $amount]);
			            $customeData            = array("id" => $invoice_id,"status"=>$notification_action_id);
			            if ($send_notification == 1) {
			            	PushNotification::sendPushNotificationToUser('1',$invoiceData->id,COMPANY_USER_TYPE,VENDOR_TYPE,$invoice_id,$notification_action_id,"invoice_payment_master",$title,$message,$customeData);
			        	}
			            if (!empty($invoiceData->mobile) && ($send_sms == 1)) 
			            {
				            $smsactionid        = (new SendSMSAction)->invoicePayment;
				            $sms_text           = trans('message.PAYMENT_OF_INVOICE',["NO" => $invoiceData->invoice_reference_no,"NAME" => $invoiceData->name, "AMT" => $amount]);
				            SendSMS::sendMessage($invoiceData->id, $smsactionid, $invoiceData->mobile, VENDOR_TYPE, PAYMENT_OF_INVOICE,NULL, NULL, $sms_text);
				        }
				        self::where('id',$id)->update(['is_notify' => 1]);
				    }
	        	} else {
	        		self::where('id',$id)->update(['is_processed' => 2]);
	        	}
			}
		}
		
	}
}
