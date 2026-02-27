<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorMaster;

class VendorBasicDetailRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'mobile' 			=> ($this->regional_segment == "1") ? ['required','min:10','max:10'] : ['required','min:6','max:16'],
			'username' 			=> ['required','regex:/^\S*$/u','max:30'],
			'password' 			=> ['nullable'],
			'confirm_password' 	=> ['nullable'],
		];
	}

	public function attributes()
	{
		return [
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {

			$reference_no 		= (isset($this->reference_no) && !empty($this->reference_no)) ? $this->reference_no : "";
			$vendor_id 			= (isset($this->vendor_id) && !empty($this->vendor_id)) ? $this->vendor_id : "";
			$mobile 			= (isset($this->mobile) && !empty($this->mobile)) ? $this->mobile : "";
			$username 			= (isset($this->username) && !empty($this->username)) ? $this->username : "";
			$password 			= (isset($this->password) && !empty($this->password)) ? $this->password : "";
			$confirm_password 	= (isset($this->confirm_password) && !empty($this->confirm_password)) ? $this->confirm_password : "";
			$mobile_count		= VendorMaster::where('mobile',$mobile)->count();
			$username_count		= VendorMaster::where('username',$username)->count();
			if(!empty($reference_no)){
				$mobile_count		= VendorMaster::where('reference_no','!=',$reference_no)->where('mobile',$mobile)->count();
				$username_count		= VendorMaster::where('reference_no','!=',$reference_no)->where('username',$username)->count();	
				
			} else {
				$mobile_count		= VendorMaster::where('id','!=',$vendor_id)->where('mobile',$mobile)->count();
				$username_count		= VendorMaster::where('id','!=',$vendor_id)->where('username',$username)->count();	
			}
			
			if($mobile_count > 0){
				$validator->errors()->add('mobile', 'Mobile No. is already exists.');
			}
			if($username_count > 0){
				$validator->errors()->add('username', 'Username is already exists.');
			}
			if($password != $confirm_password){
				$validator->errors()->add('confirm_password', 'Password and Confirm Password does not match.');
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
