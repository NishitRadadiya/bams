<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorPOItem;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\VendorInvoiceItemDetail;
use App\Facades\LiveServices;
use App\Classes\SetuApi;
use DB;
use Redirect;

class VendorDirectInvoiceRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */

	public function rules()
	{
		return [
			'invoice_no' 	=> ['required'],
			'invoice_date' 	=> ['required'],
			'branch_id' 	=> ['required'],
			'shipping_address_id' => ['required'],
			'vendor_id' 	=> ['required'],
			'item' 			=> ['required'],
			'invoice_copy' 	=> ['required','mimes:pdf'],
		];
	}

	public function attributes()
	{
		return [];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$device 		= Request::header('x-device-type');
			$gross_amount	= 0;
			$gst_amount		= 0;
			$net_amount		= 0;
			$cgst 			= 0;
			$sgst 			= 0;	
			$igst 			= 0;
			$gross_amt		= 0;				
			$gst_amt		= 0;				
			$net_amt		= 0;	
			if (in_array($device, ['ANDROID', 'IOS'])) {
				$po_id 				= (isset($this->po_id) && !empty($this->po_id)) ? $this->po_id : "";
				$grn_id 				= (isset($this->grn_id) && !empty($this->grn_id)) ? $this->grn_id : ""; 
				$invoice_id 		= (isset($this->invoice_id) && !empty($this->invoice_id)) ? $this->invoice_id : 0;
			} else {
				$po_id 				= (isset($this->po_id) && !empty($this->po_id)) ? decode($this->po_id) : "";
				$grn_id 				= (isset($this->grn_id) && !empty($this->grn_id)) ? $this->grn_id : "";
				$invoice_id 		= (isset($this->invoice_id) && !empty($this->invoice_id)) ? decode($this->invoice_id) : 0;
			}
			$invoice_no 			= (isset($this->invoice_no) && !empty($this->invoice_no)) ? $this->invoice_no : "";
			$web 					= (isset($this->web) && !empty($this->web)) ? $this->web : "";
			$advance_amount 		= (isset($this->advance_amount) && !empty($this->advance_amount)) ? $this->advance_amount : "";
			$invoice_date 			= (isset($this->invoice_date) && !empty($this->invoice_date) && ($this->invoice_date != "0000-00-00")) ? date('Y-m-d',strtotime($this->invoice_date)) : "";
			$vendor_id 				= (isset($this->vendor_id) && !empty($this->vendor_id)) ? $this->vendor_id : "";
			$vendor_branch_id 		= (isset($this->vendor_branch_id) && !empty($this->vendor_branch_id)) ? $this->vendor_branch_id : "";
			$item 					= (isset($this->item) && !empty($this->item)) ? $this->item : [];
			if(!is_array($item)){
				$item 				= json_decode($item,true);
			}
			$can_invoice_generate 	= VendorMaster::where('id',$vendor_id)->value('can_invoice_generate');
			if (in_array($vendor_id, DIRECT_INVOICE_RESTRICTED_VENDOR)) {
				$validator->errors()->add('invoice_no',"Sorry! you cannot Generate Invoice without purchase order.");
			} else if(strtotime(DIRECT_INVOICE_VALIDATION_DATE) < strtotime(date("Y-m-d")) ){
				if (isset($can_invoice_generate) && $can_invoice_generate != 1) {
					$validator->errors()->add('invoice_no',"Sorry! you cannot Generate Invoice without purchase order.");
				}
			}
			$is_msme_act 		= VendorMaster::where('id',$vendor_id)->value('is_msme_act');
			if (isset($is_msme_act) && $is_msme_act == 1) {
				$msmeValidDate = date('Y-m-d', strtotime($invoice_date. ' + '.MSME_INVOICE_DATE_ALLOW));
				if($msmeValidDate <= date('Y-m-d')) {
					$validator->errors()->add('invoice_date',"Sorry! you cannot select invoice date more than ".MSME_INVOICE_DATE_ALLOW." before today");
				}
			}
			$FINANCIAL_DATE 	= getCurrentFinancialYear();
			$FIN_START_DATE 	= isset($FINANCIAL_DATE['start_date']) 	? $FINANCIAL_DATE['start_date'] : "";
			$FIN_END_DATE 		= isset($FINANCIAL_DATE['end_date']) 	? $FINANCIAL_DATE['end_date'] : "";
			### Flag base fincancial year Invoice generation - 01-04-2024
			if (DEACTIVATE_LAST_FINANCIAL_YEAR_INVOICE == true) {
				if(strtotime($invoice_date) < strtotime($FIN_START_DATE) ){
					$validator->errors()->add('invoice_date', __('company::locale.invoice_date_invalid'));
				}
			}
			/*--------------------- Check Gst Validation--------------------*/
			$branch_gst_no	= VendorBranches::where('id',$vendor_branch_id)->value('gst_no');
			if (!empty($branch_gst_no) && SETU_GST_VERIFY == true) {
				$gstData = SetuApi::getGSTData($branch_gst_no);
				if($gstData['status_code'] == 200) {
					if ($gstData['data']['gstnStatus'] == 'Active') {
						$status = $gstData['data']['gstnStatus'];
					} else {
						$validator->errors()->add('gst_no', 'GST No is not Active.');
					}
				} elseif ($gstData['status_code'] == 201) {
					$validator->errors()->add('gst_no', 'Invalid GSTIN / UID');
				}
			}
			/*----------------------------------------------------------------*/
			if (!empty($item)) {
				foreach ($item as $key=>$value) {
					$item_id		= (isset($value["item_id"]) && (!empty($value["item_id"])) ? $value["item_id"] : 0);
					$qty			= (isset($value["qty"]) && (!empty($value["qty"])) ? $value["qty"] : 0);
					$rate			= (isset($value["rate"]) && (!empty($value["rate"])) ? $value["rate"] : 0);
					$currentGrossAmount = $qty * $rate;
				}
			}
			$invoiceCount = 0;
			if (!empty($invoice_no) && !empty($invoice_id)) {
				$invoiceCount 	= VendorPOInvoiceMaster::where('invoice_no',$invoice_no)
				->where('vendor_id',$vendor_id)
				//->whereYear('invoice_date', date('Y', strtotime($invoice_date)))
				->whereBetween('vendor_po_invoice_master.invoice_date', [$FIN_START_DATE, $FIN_END_DATE])
				->where('id','!=',$invoice_id)
				->where('status','!=',2)
				->count();
			} elseif (!empty($invoice_no)) {
				$invoiceCount 	= VendorPOInvoiceMaster::where('invoice_no',$invoice_no)
				->where('vendor_id',$vendor_id)
				//->whereYear('invoice_date', date('Y', strtotime($invoice_date)))
				->whereBetween('vendor_po_invoice_master.invoice_date', [$FIN_START_DATE, $FIN_END_DATE])
				->where('status','!=',2)
				->count();
			}
			if($invoiceCount > 0){
				$validator->errors()->add('invoice_no', 'Similar Invoice no. already exist.');
			}
			if ($this->hasFile("invoice_copy") && !empty($this->file("invoice_copy"))) {
				$invoice_copy 	= $this->file("invoice_copy");
				$mimetype 		= $invoice_copy->getClientMimeType();
				$filesize 		= $invoice_copy->getSize();
				if (strtolower($mimetype) != "application/pdf") {
					$validator->errors()->add("invoice_copy","Only PDF is allowed for Invoice copy.");
				} else if ($filesize > 10485760) {
					$validator->errors()->add("invoice_copy","Please upload file upto 10MB in size.");
				}
			} else {
				if (empty($invoice_id)) {
					$validator->errors()->add("invoice_copy","Invoice copy is required field.");
				}
			}
			$created_date 			= (isset($poItem->created_at) && (!empty($poItem->created_at) && ($poItem->created_at != "0000-00-00")) ? date('Y-m-d',strtotime($poItem->created_at)) : "");

			if(isset($this->grn_to_invoice) && $this->grn_to_invoice == 1){
				if(empty($grn_id) || $grn_id == ''){
					$validator->errors()->add('grn_check', 'Please select atleast one GRN.');
				}
			}
			if(strtotime($created_date) > strtotime($invoice_date) ){
				$validator->errors()->add('invoice_date', 'Invoice date is not previous than po date');
			}

			$today = date('Y-m-d');
			$thirtyDaysAgo = date('Y-m-d', strtotime('-'.INVOICE_GENERATE_DAYS_LIMIT.' days', strtotime($today)));
			if(strtotime($thirtyDaysAgo) > strtotime($invoice_date) ){
				$validator->errors()->add('invoice_date', 'The invoice date cannot be more than 30 days in the past.');
			}

		});
	}


	protected  function failedValidation(Validator $validator)
	{
		$errors = (new ValidationException($validator))->errors();
		foreach ($errors as $e) {
			throw new HttpResponseException(response()->json(['code' => VALIDATION_ERROR, 'msg' => $e[0], "data" => []], VALIDATION_ERROR));
		}
	}

	/**
	 * Determine if the user is authorized to make this request.
	 *
	 * @return bool
	 */
	public function authorize()
	{
		return true;
	}
}
