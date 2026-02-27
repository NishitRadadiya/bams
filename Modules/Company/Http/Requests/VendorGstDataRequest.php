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
use Modules\Admin\Entities\StateMaster;
use DB;

class VendorGstDataRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		// $rules['regional_segment']   = 'required';
		// if($this->has('regional_segment') && $this->regional_segment==2){
        // 	$rules['gst_registered'] = '';
        // 	$rules['gst_no']      	 = '';
        // 	$rules['gst_docs']       = '';
        // } else {
        	$rules['gst_registered'] = ['nullable','required'];
	        $rules['gst_no']      	 = ['nullable','regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/','min:15','max:15'];
	        $rules['gst_docs']       = ['nullable','mimes:png,jpg,jpeg,pdf','max:10120'];
        //}
        $rules['vendor_id']      = 'required';
        $rules['step'] 			 = 'required';
        $rules['address']        = 'required';
        $rules['nearest_landmark'] = 'required';
        $rules['city_id']        = 'required';
        $rules['state_id'] 		 = 'required';
        $rules['country_id']     = 'required';
        $rules['zipcode']   	 = ['required', 'max:10', 'min:2'];
        $rules['lat'] 			 = 'required';
	    $rules['lon']      		 = 'required';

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
			'gst_docs.max' => 'Please upload GST docs 10MB or less size.',
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$gst_no 		= (isset($this->gst_no) && !empty($this->gst_no)) ? $this->gst_no : "";
			$gst_registered = (isset($this->gst_registered) && !empty($this->gst_registered)) ? $this->gst_registered : "";
			$vendor_id 		= (isset($this->vendor_id) && !empty($this->vendor_id)) ? $this->vendor_id : "";
			$branch_id 		= (isset($this->branch_id) && !empty($this->branch_id)) ? $this->branch_id : "";
			$state_id 		= (isset($this->state_id) && !empty($this->state_id)) ? $this->state_id : "";
			$ven_gst_docs	= (!empty($branch_id) && (!empty($vendor_id))) ? VendorBranches::where('vendor_id',$vendor_id)->where('id',$branch_id)->value('gst_docs') : "";
			$gst_docs 		= ($this->hasFile("gst_docs")) ? $this->gst_docs : "";
			$state 			= StateMaster::where('state_id',$state_id)->count();
			if($state == 0) {
				$validator->errors()->add('state', 'Please enter valid state.');	
			}
			$vendorData = VendorMaster::find($vendor_id);
			$regional_segment = ($vendorData) ? $vendorData->regional_segment : 0;
			
			if(!empty($gst_registered) && $regional_segment == 1){
				if(empty($gst_no)){
					$validator->errors()->add('gst_no', 'GST No. is required');
				}

				if(empty($gst_docs) && (empty($ven_gst_docs)) && $regional_segment == 1){
					$validator->errors()->add('gst_docs', 'GST Document is required');
				}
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
