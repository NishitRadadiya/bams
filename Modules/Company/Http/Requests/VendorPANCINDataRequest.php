<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorBranches;

class VendorPANCINDataRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		$rules['vendor_id'] 	 = 'required';
		$vendorData = VendorMaster::find($this->vendor_id);
		$regional_segment = ($vendorData) ? $vendorData->regional_segment : 0;
		if($regional_segment==1) {
	    	$rules['pan_no']       	 = ['required','regex:/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/','min:10','max:10'];
	        $rules['cin_no'] 		 = ['nullable','regex:/[0-9A-Za-z]/','max:50'];
	        $rules['pan_docs']       = ['nullable','mimes:png,jpg,jpeg,pdf','max:10120'];
	        $rules['cin_docs']   	 = ['nullable','mimes:png,jpg,jpeg,pdf','max:10120'];
	    }
	    $rules['step']      	 = 'required';

        return $rules;
	}

	public function attributes()
	{
		return [
		];
	}

	public function messages()
	{
		return [
			'pan_docs.max' => 'Please upload PAN docs 10MB or less size.',
			'cin_docs.max' => 'Please upload CIN docs 10MB or less size.',
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$vendor_id 	= (isset($this->vendor_id) && !empty($this->vendor_id)) ? $this->vendor_id : "";			
			$pan_no 	= (isset($this->pan_no) && !empty($this->pan_no)) ? $this->pan_no : "";
			$pan_count 	= (!empty($pan_no) ? VendorMaster::where('id','!=',$vendor_id)->where('pan_no',$pan_no)->count() : 0);
			$vendorData = (!empty($vendor_id) ? VendorBranches::where('vendor_id',$vendor_id)->where('is_head_qtr',1)->first() : "");
			$gst_no 	= (isset($vendorData->gst_no) && (!empty($vendorData->gst_no)) ? $vendorData->gst_no : "");
			$gst_pan_no = substr($gst_no, 2, -3);
			if(!empty($pan_no) && (!empty($gst_pan_no))) {
				if(!str_contains($gst_pan_no,$pan_no)){
					$validator->errors()->add('pan_no', 'PAN details and GST details Mismatched.');
				}
			}
			if($pan_count > 0)		{
				$validator->errors()->add('pan_no', 'PAN card no. is already exists.');
			}
		});
	}


	protected  function failedValidation(Validator $validator)
	{
		$device = Request::header('x-device-type');
		$errors = (new ValidationException($validator))->errors();
		foreach ($errors as $e) {
			throw new HttpResponseException(response()->json(['code' => VALIDATION_ERROR, 'msg' => $e[0], "data" => ""], VALIDATION_ERROR));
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
