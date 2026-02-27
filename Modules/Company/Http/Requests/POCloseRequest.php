<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorPO;
use Auth;

class POCloseRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'po_id' 	=> ['required'],
			'status' 	=> ['required'],
			'remark' 	=> ['required'],
		];
	}

	public function attributes()
	{
		return [];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$po_id 			= (isset($this->po_id) && !empty($this->po_id)) ? decode($this->po_id) : "";
			$status 		= (isset($this->status) && !empty($this->status)) ? $this->status : "";
			$device 		= Request::header('x-device-type');
			if (in_array($device, ['ANDROID', 'IOS'])) {
				$user_id 	= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			} else {
				$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			}
			if($status > 0){
				$POData 	= VendorPO::find($po_id);
				$created_by = (isset($POData->created_by) && (!empty($POData->created_by)) ? $POData->created_by : 0);
				if($user_id != $created_by) {
					$validator->errors()->add('po_id',"Sorry! You don't have permission to close this PO.");
				}
				if($POData && ($POData->is_close == 1 || $POData->is_close == 2)){
					if($POData->is_close == 1) {
						$msg	=  'PO already closed.';
						$validator->errors()->add('po_id',$msg);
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
