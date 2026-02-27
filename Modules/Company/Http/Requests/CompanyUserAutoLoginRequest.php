<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Redirect;
use Modules\Admin\Entities\CompanyUser;

class CompanyUserAutoLoginRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'employee_code' => ['required'],
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$employee_code 	= (isset($this->employee_code) && !empty($this->employee_code)) ? $this->employee_code : "";
			$user 			= CompanyUser::where('orange_hrms_code',$employee_code)->first();
			if(!empty($user->is_active) && $user->is_active != 1){
				$validator->errors()->add('employee_code', 'User not active');
			}
		});
	}

	protected  function failedValidation(Validator $validator)
	{
		$device = Request::header('x-device-type');
		if(in_array($device,['ANDROID','IOS'])) {
			$errors = (new ValidationException($validator))->errors();
			foreach ($errors as $e) {
				throw new HttpResponseException(response()->json([ 'code' => VALIDATION_ERROR, 'msg' => $e[0], "data" => [] ], VALIDATION_ERROR));
			}
		}
		else{
			$errors = (new ValidationException($validator))->errors();
			$messages   = $validator->messages();
			throw new HttpResponseException(Redirect::back()->withInput($this->input())->withErrors($messages));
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
