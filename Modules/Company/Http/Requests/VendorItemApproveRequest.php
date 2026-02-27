<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorItem;

class VendorItemApproveRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'item_id' 	=> ['required'],
			'status' 	=> ['required'],
			'remark' 	=> ['nullable'],
		];
	}

	public function attributes()
	{
		return [];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$item_id 	= (isset($this->item_id) && !empty($this->item_id)) ? $this->item_id : "";
			$status 	= (isset($this->status) && !empty($this->status)) ? $this->status : "";
			$remark 	= (isset($this->remark) && !empty($this->remark)) ? $this->remark : "";
			if($status > 0){
				if($status == 2) {
					if(empty($remark)) {
						$validator->errors()->add('remark',"Please enter remark");
					}
				}
				$itemData = VendorItem::find($item_id);
				if($itemData && ($itemData->is_approve == 1 || $itemData->is_approve == 2)){
					$msg = ($itemData->is_approve == 1) ? 'Item already approved.' : 'Item already rejected.';
					$validator->errors()->add('item_id',$msg);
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
