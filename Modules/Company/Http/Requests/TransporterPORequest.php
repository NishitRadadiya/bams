<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorPO;
use Redirect;

class TransporterPORequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'vendor_id' 		=> ['required'],
			'item' 				=> ['required'],
		];
	}

	public function attributes()
	{
		return [
			'branch_id' 	=> 'branch name',
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$item 				= (isset($this->item) && !empty($this->item)) ? $this->item : "";
			$po_id 				= (isset($this->id) && !empty($this->id)) ? $this->id : 0;
			$branch_id 			= (isset($this->branch_id) && !empty($this->branch_id)) ? $this->branch_id : "";
			$vendor_id 			= (isset($this->vendor_id) && !empty($this->vendor_id)) ? $this->vendor_id : "";
			$vendor_branch_id 	= (isset($this->vendor_branch_id) && !empty($this->vendor_branch_id)) ? $this->vendor_branch_id : "";
			$discount_amount	= (isset($this->discount_amount) && !empty($this->discount_amount)) ? $this->discount_amount : "";
			$file_count			= (isset($this->file_count) && !empty($this->file_count)) ? $this->file_count : "";

			if (!is_array($item)) {
				$item 		= json_decode($item,true);
			}
			if(empty($item)) {
				$validator->errors()->add('item', 'Please add at least one item');
			}

			/*if(!empty($po_id) && $po_id > 0){
				$VendorPO 	= VendorPO::find($po_id);
				if(isset($VendorPO->is_approve) && $VendorPO->is_approve != 0){
					$msg = ($VendorPO->is_approve == 1)?'Po is already approved.':'Po is already rejected.';
					$validator->errors()->add('po_id', $msg);
				}
			}*/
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
