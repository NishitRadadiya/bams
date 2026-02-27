<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MediaMaster;
use Modules\Admin\Entities\CompanyUser;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PaymentImport;
use Modules\Company\Entities\InvoicePaymentMapping;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\VendorPO;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class InvoicePaymentMaster extends Model implements Auditable
{
	use AuditableTrait;
    protected 	$table 		=	'invoice_payment_master';
	protected 	$guarded 	=	['id'];
	protected 	$primaryKey =	'id'; // or null
	public 		$timestamps = 	false;


	/*
	Use 	: Payment processing List
	Author 	: Arun Baghel
	Date 	: 08 nov,2022
	*/
	public static function paymentProcessingList($request,$user_type,$user_id){
		$head_user 		= '';
		$cost_type_user = '';
		if($user_type == COMPANY_USER_TYPE){
			$head_user 		= CompanyUser::getUserData($user_id);
			$cost_type_user	= UserPriceMatrix::GetTypeWisePriceMatrixUser("",$user_id);
		}
		$paymentData 	= self::select('invoice_payment_master.*',DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS created_by_name"))
							->leftjoin('company_user as CREATER','CREATER.companyuserid','invoice_payment_master.created_by');
		$paymentData->orderBy('invoice_payment_master.id','desc');
		$paymentData = $paymentData->get()->toArray();
		if(!empty($paymentData)){
			foreach($paymentData as $key => $value){
				$errorCnt = InvoicePaymentMapping::where("payment_id",$value['id'])->where("status",2)->count();
				$paymentData[$key]['errorCnt'] = $errorCnt;
			}
		}
		return $paymentData;
	}




	/*
	Use 	: Save Payment Sheet
	Author 	: Arun Baghel
	Date 	: 08 nov,2022
	*/
	public static function savePaymentSheet($request,$payment_id,$company_id=0){
		$totalPaidAmount 		= 0;
		$USER_ID 				= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
		$TOTAL_INVOICE_AMOUNT 	= 0;
		$TOTAL_REMAIN_AMOUNT 	= 0;
		$TOTAL_PAID_AMOUNT 		= 0;
		$available_invoice_amt 	= 0;
		$STATUS 				= 0;
		if($request->hasFile('payment_sheet')){
			$filedata 		= self::UploadPaymentSheet($request,$payment_id,$company_id);
			$payment_data 	= new self;
			$payment_data->file_name 	= $filedata['file_name'];
			$payment_data->file_path 	= $filedata['file_path'];
			$payment_data->created_at 	= Carbon::now();
			$payment_data->updated_by 	= $USER_ID;
			$payment_data->created_by 	= $USER_ID;
			if($payment_data->save()){
				$PAYMENT_ID = $payment_data->id; 
				$filepath 	= storage_path('app/public/'.$filedata['file_path'].$filedata['file_name']);
				if (($file 	= fopen($filepath, "r")) !== FALSE)
				{
					$i = 1;
					while (($filedata 		= fgetcsv($file, 10000, ",")) !== FALSE) {
						$IS_INVOICE 		= 1;
						$INVOICE_REF_NO 	= isset($filedata[9]) ? $filedata[9] : "";
						$PAID_AMOUNT 		= isset($filedata[12]) ? str_replace( ',', '', $filedata[12] ) : 0;
						$BANK_NO 			= isset($filedata[3]) ? $filedata[3] : "";
						$ONS_REF_ID 		= isset($filedata[10]) ? $filedata[10] : "";
						$ONS_PAID_DATE 		= isset($filedata[1]) && !empty($filedata[1]) ? date("Y-m-d",strtotime($filedata[1])) : "";
						$TRN_ID 			= isset($filedata[13]) && !empty($filedata[13]) ? $filedata[13] : "";
						$INVOICE_REF_DATA 	= VendorPOInvoiceMaster::where("invoice_reference_no",trim($INVOICE_REF_NO))->first();
						########### FOR PO TRANSACTION ################
						if(!$INVOICE_REF_DATA){
							$INVOICE_REF_DATA 	= VendorPO::where("po_number",trim($INVOICE_REF_NO))->first();
							if($INVOICE_REF_DATA){
								$IS_INVOICE 	= 	0;
								$INVOICE_ID 	=  (isset($INVOICE_REF_DATA->id)) ? $INVOICE_REF_DATA->id : 0;
								$NET_AMOUNT 	=  (isset($INVOICE_REF_DATA->net_amount)) ? $INVOICE_REF_DATA->net_amount + $INVOICE_REF_DATA->advance_amount: 0;
								$TOTAL_INVOICE_AMOUNT 	+= $NET_AMOUNT;
								$TOTAL_PAID_AMOUNT 		+= (float)$PAID_AMOUNT;
								### CHECK FOR INVOICE VALIDATION ###########
								$ALREADY_PAID_AMT 	= 0;
								$ALREADY_PAID_AMT 	= InvoicePaymentMapping::where("invoice_id",$INVOICE_ID)->whereIn("status",array(1))->sum("paid_amount");
								$ALREADY_PAID_AMT 	= VendorPO::where("id",$INVOICE_ID)->whereIn("status",array(1,3))->sum("total_paid_amt");
								$REMAINING_PAID_AMT = ($NET_AMOUNT - $ALREADY_PAID_AMT);
								$REMARK 			= "";
								$PAYMENT_STATUS 	= PAYMENT_PAID;
								if($INVOICE_REF_DATA->payment_status == 2){
									$REMARK 			= "Full payment already done for this PO.";
									$PAYMENT_STATUS 	= PAYMENT_FAILED;
									$TOTAL_PAID_AMOUNT -= (float)$PAID_AMOUNT;
								}elseif(($REMAINING_PAID_AMT + 1) < (float)$PAID_AMOUNT){
									$REMARK 			= "You are going to paid more then remaining amount.";
									$PAYMENT_STATUS 	= PAYMENT_FAILED;
									$TOTAL_PAID_AMOUNT -= (float)$PAID_AMOUNT;
								}
								$STATUS = PAYMENT_FAILED;
								InvoicePaymentMapping::addInvoiceDetails($PAYMENT_ID,$INVOICE_ID,$IS_INVOICE,$PAID_AMOUNT,$ONS_PAID_DATE,$PAYMENT_STATUS,$USER_ID,$USER_ID,$BANK_NO,$ONS_REF_ID,$TRN_ID,$REMARK);
								$STATUS = PAYMENT_PAID;
							}
							########### FOR INVOICE TRANSACTION ################
						}elseif($INVOICE_REF_DATA){
							$INVOICE_ID 	=  (isset($INVOICE_REF_DATA->id)) ? $INVOICE_REF_DATA->id : 0;
							$NET_AMOUNT 	=  (isset($INVOICE_REF_DATA->net_amount)) ? $INVOICE_REF_DATA->net_amount : 0;
							$TOTAL_INVOICE_AMOUNT 	+= $NET_AMOUNT;
							$TOTAL_PAID_AMOUNT 		+= (float)$PAID_AMOUNT;
						### CHECK FOR INVOICE VALIDATION ###########
							$ALREADY_PAID_AMT 	= 0;
							$ALREADY_PAID_AMT 	= InvoicePaymentMapping::where("invoice_id",$INVOICE_ID)->where("status",1)->sum("paid_amount");
							$ALREADY_PAID_AMT 	= VendorPOInvoiceMaster::where("id",$INVOICE_ID)->where("status",1)->sum("total_paid_amt");
							$REMAINING_PAID_AMT = ($NET_AMOUNT - $ALREADY_PAID_AMT);
							$REMARK 			= "";
							$PAYMENT_STATUS 	= PAYMENT_PAID;
							if($INVOICE_REF_DATA->payment_status == PAYMENT_FAILED){
								$REMARK 			= "Full payment already done for this invoice.";
								$PAYMENT_STATUS 	= PAYMENT_FAILED;
								$TOTAL_PAID_AMOUNT -= (float)$PAID_AMOUNT;
							}elseif(($REMAINING_PAID_AMT + 1) < $PAID_AMOUNT){
								$REMARK 			= "You are going to paid more then remaining amount.";
								$PAYMENT_STATUS 	= PAYMENT_FAILED;
								$TOTAL_PAID_AMOUNT -= (float)$PAID_AMOUNT;
							}
							### CHECK FOR INVOICE VALIDATION ###########
							$STATUS = PAYMENT_FAILED;
							InvoicePaymentMapping::addInvoiceDetails($PAYMENT_ID,$INVOICE_ID,$IS_INVOICE,$PAID_AMOUNT,$ONS_PAID_DATE,$PAYMENT_STATUS,$USER_ID,$USER_ID,$BANK_NO,$ONS_REF_ID,$TRN_ID,$REMARK);
							$STATUS = PAYMENT_PAID;
						}
					}
					$STATUS = PAYMENT_PAID;
					$TOTAL_REMAIN_AMOUNT = ($TOTAL_INVOICE_AMOUNT - $ALREADY_PAID_AMT - $TOTAL_PAID_AMOUNT); 
					InvoicePaymentMaster::where("id",$PAYMENT_ID)->update(["total_paid_amt" => $TOTAL_PAID_AMOUNT,"total_invoice_amt" => $TOTAL_INVOICE_AMOUNT,"total_remaining_amt" => $TOTAL_REMAIN_AMOUNT,"process_no" => 2,"status" => $STATUS]);
					fclose($file);
					return $STATUS;
				}
			}
		}
	}
	/*
	Use 	: upload payment sheet
	Author 	: Arun Baghel
	Date 	: 08 nov,2022
	*/
	public static function UploadPaymentSheet($REQUEST,$payment_id=0,$COMPANY_ID=0){
		$PATH 	= PAYMENT_SHEET_PATH."/".$payment_id."/";
		if($file=$REQUEST->file('payment_sheet')){
			$fileName  = "media-".sha1(time().rand()). '.' . $file->getClientOriginalExtension();
			$uploadPath = (isset($PATH) && (!empty($PATH)) ? $PATH : "");
			if(!is_dir(storage_path('app/public/'.$uploadPath))) {
				mkdir(storage_path('app/public/'.$uploadPath),0777,true);
			}
			$mime_type 	= $file->getClientOriginalExtension();
			$file->move(storage_path('app/public/'.$uploadPath),$fileName);
			$type 		= 0;
			$user_id 	= 0;
			/*$mediaData = MediaMaster::create(array(    
				'server_name'	=> $fileName,
				'image_path' 	=> $uploadPath,
				'original_name'	=> $file->getClientoriginalName(),
				'user_id'		=> $user_id,
				'media_type'	=> $type,
				'mime_type' 	=> $mime_type,
				'company_id' 	=> $COMPANY_ID)
			);
			$MEDIA_ID 		= ($mediaData) ? $mediaData->id : 0;
			prd($mediaData);
			if($MEDIA_ID > 0){
				MaterialReceiveMediaMaster::SaveMaterialMedia($payment_id,$MEDIA_ID);
			}*/
			return array('file_name' => $fileName,'file_path' => $uploadPath);
		}
	}

	public static function ViewTrasactionList($request){
		$payment_id 	= (isset($request->payment_id) && !empty($request->payment_id)) ? $request->payment_id : 0;
		$WHERE 			= ($payment_id > 0) ?  " AND invoice_payment_mapping.payment_id =".$payment_id : "";  
		$SQL 			= "SELECT
		        invoice_payment_mapping.id,
				invoice_payment_mapping.payment_id,
				invoice_payment_mapping.is_invoice,
				invoice_payment_mapping.invoice_id,
				invoice_payment_mapping.paid_amount,
		        date_format(invoice_payment_mapping.ons_paid_date,'%Y-%m-%d') as ons_paid_date,
		        invoice_payment_mapping.bank_no,
		        invoice_payment_mapping.ons_ref_id,
		        invoice_payment_mapping.remark,
		        invoice_payment_mapping.utr_ref,
		        invoice_payment_mapping.status,
		        invoice_payment_mapping.created_by,
		        invoice_payment_mapping.updated_by,
		        invoice_payment_mapping.created_at,
		        invoice_payment_mapping.updated_at,
		        VPIM.invoice_reference_no AS invoice_no,
		        VPIM.net_amount AS total_invoice_amt,
		        VM.name AS vendor_name,
				        CONCAT(
				            CREATER.firstname,
				            ' ',
				            CREATER.lastname
				        ) AS created_by_name
		    FROM
		        invoice_payment_master
		    INNER JOIN invoice_payment_mapping ON invoice_payment_master.id = invoice_payment_mapping.payment_id
		    LEFT JOIN company_user AS CREATER ON CREATER.companyuserid = invoice_payment_master.created_by
		    LEFT JOIN vendor_po_invoice_master AS VPIM ON invoice_payment_mapping.invoice_id = VPIM.id
		    LEFT JOIN vendor_master AS VM ON VPIM.vendor_id = VM.id
		    WHERE
		   is_invoice = 1 $WHERE
		UNION ALL
		    SELECT
		        invoice_payment_mapping.id,
				invoice_payment_mapping.payment_id,
				invoice_payment_mapping.is_invoice,
				invoice_payment_mapping.invoice_id,
				invoice_payment_mapping.paid_amount,
		        date_format(invoice_payment_mapping.ons_paid_date,'%Y-%m-%d') as ons_paid_date,
		        invoice_payment_mapping.bank_no,
		        invoice_payment_mapping.ons_ref_id,
		        invoice_payment_mapping.remark,
		        invoice_payment_mapping.utr_ref,
		        invoice_payment_mapping.status,
		        invoice_payment_mapping.created_by,
		        invoice_payment_mapping.updated_by,
		        invoice_payment_mapping.created_at,
		        invoice_payment_mapping.updated_at,
		        VPIM.po_number AS invoice_no,
		        VPIM.net_amount AS total_invoice_amt,
		        VM.name AS vendor_name,
		        CONCAT(
		            CREATER.firstname,
		            ' ',
		            CREATER.lastname
		        ) AS created_by_name
		    FROM
		        invoice_payment_master
		    INNER JOIN invoice_payment_mapping ON invoice_payment_master.id = invoice_payment_mapping.payment_id
		    LEFT JOIN company_user AS CREATER ON  CREATER.companyuserid = invoice_payment_master.created_by
		    LEFT JOIN vendor_po AS VPIM ON invoice_payment_mapping.invoice_id = VPIM.id
		    LEFT JOIN vendor_master AS VM ON VPIM.vendor_id = VM.id
		    WHERE is_invoice = 0 $WHERE";
		    // echo $SQL;
		    // exit;
		$DATA 	= \DB::select($SQL);
		
		RETURN $DATA;
	}
}
