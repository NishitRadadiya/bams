<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Illuminate\Support\Facades\Auth;

class InvoiceAccountingRequest extends FormRequest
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

			$invoice_id 	= (isset($this->invoice_id) && !empty($this->invoice_id)) ? $this->invoice_id : "";
			$remark 		= (isset($this->remark) && !empty($this->remark)) ? $this->remark : "";
			$status 		= (isset($this->status) && !empty($this->status)) ? $this->status : "";
			if($status == 2) {
				$msmeData 	= VendorPOInvoiceMaster::select("VM.is_msme_act","vendor_po_invoice_master.approve_at")
					->leftJoin("vendor_master as VM", "vendor_po_invoice_master.vendor_id", "=", "VM.id")
					->where('vendor_po_invoice_master.id',$invoice_id)
					->first();

				if (isset($msmeData->is_msme_act) && $msmeData->is_msme_act == 1) {
					$reject_till	= (Auth::user()->companyuserid == 1) ? MSME_ACCOUNTING_REJECTION_ALLOW_ADMIN : MSME_ACCOUNTING_REJECTION_ALLOW;
					$msmeValidDate = date('Y-m-d', strtotime($msmeData->approve_at. ' + '.$reject_till));
					if($msmeValidDate <= date('Y-m-d')) {
						$validator->errors()->add('Reject',"Sorry! You can no longer reject the invoice as it has been more than ".$reject_till." since the invoice was approved.");
					}
				}
				if(empty($remark)) {
					$validator->errors()->add('remark',"Please enter remark");
				}
			}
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
