<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorBanks;

class VendorApproveRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'vendor_id' 	=> ['required'],
			'status' 		=> ['required'],
			'remark' 		=> ['nullable'],
		];
	}

	public function attributes()
	{
		return [];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$device = Request::header('x-device-type');
			if (in_array($device, ['ANDROID', 'IOS'])) {
				$vendor_id 		= (isset($this->vendor_id) && !empty($this->vendor_id)) ? $this->vendor_id : "";
			} else {
				$vendor_id 		= (isset($this->vendor_id) && !empty($this->vendor_id)) ? decode($this->vendor_id) : "";
			}
			$status 			= (isset($this->status) && !empty($this->status)) ? $this->status : "";
			$gst_verify			= (isset($this->gst_verify) && !empty($this->gst_verify)) ? $this->gst_verify : 0;
			$pan_verify			= (isset($this->pan_verify) && !empty($this->pan_verify)) ? $this->pan_verify : 0;
			$bank_verify		= (isset($this->bank_verify) && !empty($this->bank_verify)) ? $this->bank_verify : 0;
			$payment_terms		= (isset($this->payment_terms) && !empty($this->payment_terms)) ? $this->payment_terms : 0;
			$ons_category		= (isset($this->ons_category) && !empty($this->ons_category)) ? $this->ons_category : 0;
			$expense_type		= (isset($this->expense_type) && !empty($this->expense_type)) ? $this->expense_type : 0;
			$msme_type			= (isset($this->msme_type) && !empty($this->msme_type)) ? $this->msme_type : 0;
			//$ons_code			= (isset($this->ons_code) && !empty($this->ons_code)) ? $this->ons_code : '';
			$remark				= (isset($this->remark) && !empty($this->remark)) ? $this->remark : 0;
			$gst_registred_flag	= (isset($this->gst_registred_flag) && !empty($this->gst_registred_flag)) ? $this->gst_registred_flag : 0;
			/*if(!empty($ons_code)){
				$ons_cnt 			= VendorMaster::where("id","<>",$vendor_id)->where("ons_code",$ons_code)->count();	
				if($ons_cnt > 0){
					$validator->errors()->add('ons_code',"ONS code already exits.Please enter unique ONS Code.");
				}
			}*/
			
			
			if($status > 0){
				$vendorData 	= VendorMaster::find($vendor_id);
				$vendorBankData = VendorBanks::where('vendor_id',$vendor_id)->count();
				if($vendorData && ($vendorData->is_approved == 1 || $vendorData->is_approved == 2)){
					$msg = ($vendorData->is_approved == 1) ? 'Vendor already approved.' : 'Vendor already rejected.';
					$validator->errors()->add('vendor_id',$msg);
				}
				if($status == 2) {
					if(empty($remark)) {
						$validator->errors()->add('remark',"Please enter remark");
					}
				}
				if(($status == 1 && $vendorData->status != 3)) {
					if($vendorBankData <= 0) {
 						$validator->errors()->add('bank',"Please enter bank details");
 					}
 					if($gst_registred_flag) {
						if(empty($gst_verify)) {
	 						$validator->errors()->add('gst_verify',"Please enter GST Verify");
	 					}
					}
					if(empty($pan_verify)) {
						$validator->errors()->add('pan_verify',"Please select PAN Verify");
					}
					if(empty($bank_verify)) {
						$validator->errors()->add('bank_verify',"Please select Bank Verify");
					}
					if(empty($payment_terms)) {
						$validator->errors()->add('payment_terms',"Please select Payment Term");
					}
					if(empty($ons_category)) {
						$validator->errors()->add('ons_category',"Please select ONS Category");
					}
					if(empty($expense_type)) {
						$validator->errors()->add('expense_type',"Please select Expense Type");
					}
					if(!empty($vendordata) && $vendordata->is_msme_act == 1){
						if(empty($msme_type)) {
							$validator->errors()->add('msme_type',"Please select MSME Type");
						}
					}
					/*if(empty($ons_code)){
						$validator->errors()->add('ons_code',"Please Enter ONS Code.");
					} else {
						if (strpos($ons_code, ' ') !== false) {
						    $validator->errors()->add('ons_code',"Space does not allow in ONS Code.");
						}
					}*/
				}elseif($status == 3){
					if($vendorBankData <= 0) {
 						$validator->errors()->add('bank',"Please enter bank details");
 					}
 					if($gst_registred_flag) {
						if(empty($gst_verify)) {
	 						$validator->errors()->add('gst_verify',"Please enter GST Verify");
	 					}
					}
					if(empty($pan_verify)) {
						$validator->errors()->add('pan_verify',"Please select PAN Verify");
					}
					if(empty($bank_verify)) {
						$validator->errors()->add('bank_verify',"Please select Bank Verify");
					}
					if(empty($payment_terms)) {
						$validator->errors()->add('payment_terms',"Please select Payment Term");
					}
					if(empty($ons_category)) {
						$validator->errors()->add('ons_category',"Please select ONS Category");
					}
					if(empty($expense_type)) {
						$validator->errors()->add('expense_type',"Please select Expense Type");
					}
					if(!empty($vendordata) && $vendordata->is_msme_act == 1){
						if(empty($msme_type)) {
							$validator->errors()->add('msme_type',"Please select MSME Type");
						}
					}
					/*if(empty($ons_code)){
						$validator->errors()->add('ons_code',"Please Enter ONS Code.");
					} else {
						if (strpos($ons_code, ' ') !== false) {
						    $validator->errors()->add('ons_code',"Space does not allow in ONS Code.");
						}
					}*/
				}
				if(($status == 1 && $vendorData->status != 3) || $status == 3) {
					if(!empty($vendorData) && $vendorData->is_msme_act == 1){
						if(!empty($payment_terms) && !in_array($payment_terms,MSME_ALLOW_PAYMENT)){
							$validator->errors()->add('payment_terms',"Payment term not more then 35 days if MSME Applicable." );
						}
					}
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
