<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorMaster;

class VendorMSMEDataRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'is_msme_act'	=> ['required'],
			'msme_docs'		=> ['nullable','mimes:png,jpg,jpeg,pdf','max:10120'],
			'msme_type'		=> ['nullable'],
			'vendor_id' 	=> ['required'],
			'step' 			=> ['required'],
		];
	}

	public function attributes()
	{
		return [
		];
	}

	public function messages()
	{
		return [
			'msme_docs.max' => 'Please upload MSME docs 10MB or less size.',
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$is_msme_act 	= (isset($this->is_msme_act) && !empty($this->is_msme_act)) ? $this->is_msme_act : 0;
			$msme_type 		= (isset($this->msme_type) && !empty($this->msme_type)) ? $this->msme_type : "";
			if($is_msme_act){
				if(empty($msme_type)) {
					$validator->errors()->add('msme_type', 'MSME type is required.');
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
