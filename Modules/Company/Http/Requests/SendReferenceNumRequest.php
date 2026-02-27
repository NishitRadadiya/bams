<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorMaster;
use App\Models\ReferenceVerificationMaster;

class SendReferenceNumRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'mobile' 			=> ['nullable','required_without:email','min:10','max:10'],
			'vendor_name' 		=> ['required','max:255'],
			'email' 			=> ['nullable','required_without:mobile'],
			'payment_terms' 	=> ['required'],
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
			'vendor_name.required'		=> 'The Vendor name is required.',
			'mobile.required_without' 	=> 'The Mobile number is required when Email is not present.',
			'email.required_without' 	=> 'The Email is required when Mobile number is not present.',
			'payment_terms.required' 	=> 'The Payment term is required.'
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$reference_no 		= (isset($this->reference_no) && !empty($this->reference_no)) ? $this->reference_no : "";
			$mobile 			= (isset($this->mobile) && !empty($this->mobile)) ? $this->mobile : "";
			$mobile_count		= ReferenceVerificationMaster::where('mobile',$mobile)->count();
			
			if($mobile_count > 0){
				$validator->errors()->add('mobile', 'Mobile No. is already exists.');
			}
		});
	}


	protected  function failedValidation(Validator $validator)
	{
		$device = Request::header('x-device-type');
		if (in_array($device, ['ANDROID', 'IOS'])) {
			$errors = (new ValidationException($validator))->errors();
			foreach ($errors as $e) {
				throw new HttpResponseException(response()->json(['code' => VALIDATION_ERROR, 'msg' => $e[0], "data" => ""], VALIDATION_ERROR));
			}
		} else {
			$errors = (new ValidationException($validator))->errors();
			throw new HttpResponseException(response()->json(['code' => VALIDATION_ERROR,'msg' => $errors,"data"=>""
			], VALIDATION_ERROR));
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
