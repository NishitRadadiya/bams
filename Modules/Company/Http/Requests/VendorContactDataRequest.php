<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorMaster;

class VendorContactDataRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'contact'	=> ['nullable']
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

			$contact 	= (isset($this->contact) && !empty($this->contact)) ? $this->contact : "";
			if(!is_array($contact)){
				$contact = json_decode($contact,true);
			}
			if(count($contact) > 0){
				foreach ($contact as $person) {
					$mobileno  	= (isset($person["mobile"]) && (!empty($person["mobile"])) ? $person["mobile"] : "");
					$email  	= (isset($person["email"]) && (!empty($person["email"])) ? $person["email"] : "");
					if(!empty($mobileno)){
						if (strlen($mobileno) != 10) {
							$validator->errors()->add('person_mobile', 'Please Enter Valid Mobile Number');
						}
					}
					
					if (!empty($email)) {
						$email = filter_var($person["email"],FILTER_VALIDATE_EMAIL) ? true: false;
						if (!$email) {
							$validator->errors()->add('person_email', 'Please Enter Valid Email Address');
						}
					}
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
