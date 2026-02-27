<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\CompanyDepartment;
use Modules\Company\Entities\VendorBanks;

class DepartmentRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'name' 			=> ['required'],
			'status' 		=> ['required'],
			'ho_approval' 	=> ['required'],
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
				$id 			= (isset($this->id) && !empty($this->id)) ? $this->id : "";
			} else {
				$id 			= (isset($this->id) && !empty($this->id)) ? decode($this->id) : "";
			}
			$name 				= (isset($this->name) && !empty($this->name)) ? $this->name : "";
			$status 			= (isset($this->status) && !empty($this->status)) ? $this->status : "";
			$ho_approval 		= (isset($this->ho_approval) && !empty($this->ho_approval)) ? $this->ho_approval : "";
			
			
			if(empty($name)) {
				$validator->errors()->add('name',"Please enter Name");
			}
			if($status!=0 && $status!=1) {
				$validator->errors()->add('status',"Please select Status");
			}
			if($ho_approval!=0 && $ho_approval!=1) {
				$validator->errors()->add('ho_approval',"Please select HO Approval");
			}
		});
	}

	protected  function failedValidation(Validator $validator)
	{
		$device = Request::header('x-device-type');
		if (in_array($device, ['ANDROID', 'IOS'])) {
			$errors = (new ValidationException($validator))->errors();
			foreach ($errors as $e) {
				throw new HttpResponseException(response()->json(['code' => VALIDATION_ERROR, 'msg' => $e[0], "data" => []], 422));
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
