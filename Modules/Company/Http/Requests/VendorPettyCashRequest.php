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
use Modules\Admin\Entities\CompanyUser;

class VendorPettyCashRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		$pettycash_enable 	= (isset($this->pettycash_enable) && !empty($this->pettycash_enable)) ? $this->pettycash_enable : "";
		if($pettycash_enable==1) {
			$rules['bank_name']  = 'required';
	    	$rules['account_no'] = 'required';
	    	$rules['ifsc_code']  = 'required';
	    } else {
	    	$rules['bank_name']  = '';
	    	$rules['account_no'] = '';
	    	$rules['ifsc_code']  = '';
	    }

    	return $rules;
	}

	public function attributes()
	{
		return [];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$pettycash_enable 	= (isset($this->pettycash_enable) && !empty($this->pettycash_enable)) ? $this->pettycash_enable : "";
			$account_no 	 	= (isset($this->account_no) && !empty($this->account_no)) ? $this->account_no : "";
			$id 	 			= (isset($this->id) && !empty($this->id)) ? $this->id : "";

			$bank_account_no_count 		= CompanyUser::where('companyuserid','!=',$id)->where('account_no',$account_no)->count();
			if($bank_account_no_count > 0 && $this->account_no!='' && $pettycash_enable==1){
				$validator->errors()->add('account_no', 'Bank Account No is already exists.');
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
