<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorInvoiceItemDetail;
use Modules\Company\Entities\VendorPOInvoiceMaster;

class VendorInvoiceApproveRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'invoice_id' 	=> ['required'],
			'status' 		=> ['required'],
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
			if (in_array($device, ['ANDROID', 'IOS'])) {
				$invoice_id 	= (isset($this->invoice_id) && !empty($this->invoice_id)) ? $this->invoice_id : "";
			} else {
				$invoice_id 	= (isset($this->invoice_id) && !empty($this->invoice_id)) ? decode($this->invoice_id) : "";
			}
			$remark 		= (isset($this->remark) && !empty($this->remark)) ? $this->remark : "";
			$status 		= (isset($this->status) && !empty($this->status)) ? $this->status : "";
			$approve_flag 	= (isset($this->approve_flag) && (!empty($this->approve_flag)) ? $this->approve_flag : 0);
			$verify_flag 	= (isset($this->verify_flag) && (!empty($this->verify_flag)) ? $this->verify_flag : 0);
			$checked_flag 	= (isset($this->checked_flag) && (!empty($this->checked_flag)) ? $this->checked_flag : 0);
			if($status == 2) {
				$msmeData 	= VendorPOInvoiceMaster::select("VM.is_msme_act","vendor_po_invoice_master.invoice_date")
					->leftJoin("vendor_master as VM", "vendor_po_invoice_master.vendor_id", "=", "VM.id")
					->where('vendor_po_invoice_master.id',$invoice_id)
					->first();
				if (isset($msmeData->is_msme_act) && $msmeData->is_msme_act == 1) {
					$msmeValidDate = date('Y-m-d', strtotime($msmeData->invoice_date. ' + '.MSME_REJECTION_ALLOW));
					if($msmeValidDate <= date('Y-m-d')) {
						$validator->errors()->add('Reject',"Sorry! You can no longer reject the invoice as it has been more than ".MSME_REJECTION_ALLOW." since the invoice was received.");
					}
				}
				if(empty($remark)) {
					$validator->errors()->add('remark',"Please enter remark");
				}
			}
			if($status > 0){
				$invoiceData 	= VendorPOInvoiceMaster::find($invoice_id);
				if(($approve_flag && $invoiceData) && ($invoiceData->is_approve == 1 || $invoiceData->is_approve == 2)){
					$msg 		= ($invoiceData->is_approve == 1) ? 'Vendor Invoice already approved.' : 'Vendor Invoice already rejected.';
					$validator->errors()->add('invoice_id',$msg);
				}

				if(($verify_flag && $invoiceData) && ($invoiceData->is_verify == 1 || $invoiceData->is_verify == 2)){
					$msg 		= ($invoiceData->is_verify == 1) ? 'Vendor Invoice already verified.' : 'Vendor Invoice already rejected.';
					$validator->errors()->add('invoice_id',$msg);
				}
				if(($checked_flag && $invoiceData) && ($invoiceData->is_checked == 1 || $invoiceData->is_checked == 2)){
					$msg 		= ($invoiceData->is_checked == 1) ? 'Vendor Invoice already checked.' : 'Vendor Invoice already rejected.';
					$validator->errors()->add('invoice_id',$msg);
				}
			}

			// if($invoiceItem > 0){
			// 	$validator->errors()->add('invoice_id', 'Invoice not approve because item is not approved');
			// }
		});
	}


	protected  function failedValidation(Validator $validator)
	{
		$device = Request::header('x-device-type');
		if (in_array($device, ['ANDROID', 'IOS'])) {
			$errors = (new ValidationException($validator))->errors();
			foreach ($errors as $e) {
				throw new HttpResponseException(response()->json(['code' => VALIDATION_ERROR, 'msg' => $e[0], "data" => []], VALIDATION_ERROR));
			}
		} else {
			$errors = (new ValidationException($validator))->errors();
			throw new HttpResponseException(sendError('The given data was invalid.', $errors, VALIDATION_ERROR));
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
