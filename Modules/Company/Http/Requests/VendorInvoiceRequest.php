<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorPOItem;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\VendorInvoiceItemDetail;
use App\Facades\LiveServices;
use App\Classes\SetuApi;
use DB;
use Redirect;

class VendorInvoiceRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */

	public function rules()
	{
		$validationRules = [
			'invoice_no' 	=> ['required'],
			'invoice_date' 	=> ['required'],
			'invoice_copy' 	=> ['mimes:pdf'],
		];
		
		if (null === $this->input('invoice_id')) {
			$validationRules['item'] = ['required'];
		} else {
			$validationRules['item'] = ['nullable'];
		}
		
		return $validationRules;

		// return [
		// 	'invoice_no' 	=> ['required'],
		// 	'invoice_date' 	=> ['required'],
		// 	'item' 			=> ['required'],
		// 	'invoice_copy' 	=> ['mimes:pdf'],
		// ];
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
				$grn_id 			= (isset($this->grn_id) && !empty($this->grn_id)) ? $this->grn_id : ""; 
				$invoice_id 		= (isset($this->invoice_id) && !empty($this->invoice_id)) ? $this->invoice_id : 0;
			} else {
				$po_id 				= (isset($this->po_id) && !empty($this->po_id)) ? decode($this->po_id) : "";
				$grn_id 			= (isset($this->grn_id) && !empty($this->grn_id)) ? $this->grn_id : "";
				$invoice_id 		= (isset($this->invoice_id) && !empty($this->invoice_id)) ? decode($this->invoice_id) : 0;
			}
			$invoice_no 			= (isset($this->invoice_no) && !empty($this->invoice_no)) ? $this->invoice_no : "";
			$web 					= (isset($this->web) && !empty($this->web)) ? $this->web : "";
			$advance_amount 		= (isset($this->advance_amount) && !empty($this->advance_amount)) ? $this->advance_amount : "";
			$invoice_date 			= (isset($this->invoice_date) && !empty($this->invoice_date) && ($this->invoice_date != "0000-00-00")) ? date('Y-m-d',strtotime($this->invoice_date)) : "";
			$vendor_branch_id 		= (isset($this->vendor_branch_id) && !empty($this->vendor_branch_id)) ? $this->vendor_branch_id : "";
			$item 					= (isset($this->item) && !empty($this->item)) ? $this->item : [];
			if(!is_array($item)) {
				$item 				= json_decode($item,true);
			}
			/*if (in_array($device, ['ANDROID', 'IOS'])) {
				if($lr_record_id > 0) {
					$validator->errors()->add('invoice_no', 'To Generate Transporter Invoice kindly use BAMS Web Portal.');
				}
			}*/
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
					$po_item_id		= (isset($value["id"]) && (!empty($value["id"])) ? $value["id"] : 0);
					$qty			= (isset($value["qty"]) && (!empty($value["qty"])) ? $value["qty"] : 0);
					$rate			= (isset($value["rate"]) && (!empty($value["rate"])) ? $value["rate"] : 0);
					$currentGrossAmount = $qty * $rate;
					if(!empty($invoice_id)) {
						$vendor_po_item = VendorInvoiceItemDetail::select(DB::raw("RemainInvoiceQty(vendor_invoice_item_detail.po_item_id,VPIM.po_id) as remain_qty"))
							->leftjoin('product_master as PM','PM.id','vendor_invoice_item_detail.item_id')
							->leftjoin('vendor_po_invoice_master as VPIM','VPIM.id','vendor_invoice_item_detail.invoice_id')
							->where('vendor_invoice_item_detail.invoice_id',$invoice_id)
							->where('vendor_invoice_item_detail.item_id',$item_id)
							->where('vendor_invoice_item_detail.po_item_id',$po_item_id)
							->first();
					} else {
						if (in_array($device, ['ANDROID', 'IOS'])) {
							$vendor_po_item = VendorPOItem::select(DB::raw("RemainInvoiceQty(vendor_po_item.id,vendor_po_item.po_id) as remain_qty"),'vendor_po_item.gross_amount')
							->leftjoin('product_master as PM', 'PM.id', 'vendor_po_item.item_id')
							->where('vendor_po_item.po_id', $po_id)
							->where('vendor_po_item.item_id', $item_id)
							->first();
						} else {
							$vendor_po_item = VendorPOItem::select(DB::raw("RemainInvoiceQty(vendor_po_item.id,vendor_po_item.po_id) as remain_qty"),'vendor_po_item.gross_amount')
							->leftjoin('product_master as PM', 'PM.id', 'vendor_po_item.item_id')
							->where('vendor_po_item.po_id', $po_id)
							->where('vendor_po_item.item_id', $item_id)
							->where('vendor_po_item.id', $po_item_id)
							->first();
						}
					}
					if(!empty($po_id) && $po_id > 0){
						$remain_qty			= (isset($vendor_po_item->remain_qty) && (!empty($vendor_po_item->remain_qty)) ? $vendor_po_item->remain_qty : 0);
						if (empty($qty)) {
							$validator->errors()->add('qty', 'Item Quantity should not be zero.');
						}	
						/*if(empty($grn_id) || $grn_id == 0){
							if($qty > $remain_qty) {
								$validator->errors()->add('qty', 'Item quantity should not be greater than Item remaining quantity.');
							}
						}*/
						// if(isset($vendor_po_item->gross_amount) && (round($vendor_po_item->gross_amount,1) < round($currentGrossAmount, 1))){
						// 	$validator->errors()->add('gross_amount', 'Gross Amount should not be greater than PO Gross Amount.');
						// }
					}
				}
			}
			$invoiceCount = 0;
			if (!empty($invoice_no) && !empty($invoice_id) && !empty($po_id)) {
				$vendor_id 		= VendorPO::where('id',$po_id)->value('vendor_id');
				$invoiceCount 	= VendorPOInvoiceMaster::leftjoin('vendor_po as VP','VP.id','vendor_po_invoice_master.po_id')
				->where('vendor_po_invoice_master.invoice_no',$invoice_no)
				->where('vendor_po_invoice_master.vendor_id',$vendor_id)
				//->whereYear('invoice_date', date('Y', strtotime($invoice_date)))
				->whereBetween('vendor_po_invoice_master.invoice_date', [$FIN_START_DATE, $FIN_END_DATE])
				->where('vendor_po_invoice_master.id','!=',$invoice_id)
				->where('vendor_po_invoice_master.status','!=',2)
				->count();
			} elseif (!empty($invoice_no) && !empty($invoice_id)) {
				$vendor_id 		= VendorPO::where('id',$po_id)->value('vendor_id');
				$invoiceCount 	= VendorPOInvoiceMaster::where('vendor_po_invoice_master.invoice_no',$invoice_no)
				->where('vendor_po_invoice_master.vendor_id',$vendor_id)
				->whereBetween('vendor_po_invoice_master.invoice_date', [$FIN_START_DATE, $FIN_END_DATE])
				->where('vendor_po_invoice_master.id','!=',$invoice_id)
				->where('vendor_po_invoice_master.status','!=',2)
				->count();
			} elseif (!empty($invoice_no) && !empty($po_id)) {
				$vendor_id 		= VendorPO::where('id',$po_id)->value('vendor_id');
				$invoiceCount 	= VendorPOInvoiceMaster::leftjoin('vendor_po as VP','VP.id','vendor_po_invoice_master.po_id')
				->where('vendor_po_invoice_master.invoice_no',$invoice_no)
				->where('vendor_po_invoice_master.vendor_id',$vendor_id)
				//->whereYear('invoice_date', date('Y', strtotime($invoice_date)))
				->whereBetween('vendor_po_invoice_master.invoice_date', [$FIN_START_DATE, $FIN_END_DATE])
				// ->where('vendor_po_invoice_master.id','!=',$invoice_id)
				->where('vendor_po_invoice_master.status','!=',2)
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
					// $validator->errors()->add("invoice_copy","Only PDF is allowed for Invoice copy.");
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
