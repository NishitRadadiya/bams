<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Redirect;

class RequisitionRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'company_id' 		=> ['required'],
			'company_branch_id'	=> ['required'],
			'item'				=> ['required'],
			'cost_type' 		=> ['required'],
			'title' 			=> ['required'],
			'vendor_data' 		=> ['required'],
		];
	}

	public function attributes()
	{
		return [
			'branch_id' 		=> 'branch name',
			'cost_type' 		=> 'Expense Type',
			'vendor_data' 		=> 'Vendor',
			'company_branch_id'	=> 'Company Branch',
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$item 			= (isset($this->item) && !empty($this->item)) ? $this->item : "";
			$falg 			= false;
			if(!is_array($item)){
				$item 		= json_decode($item,true);
			}
			// $item_id_data 	= array_column($item, 'item_id');
			// if($item_id_data != array_unique($item_id_data)) {
			// 	$validator->errors()->add('item_id', 'Duplicate item is coming. Please remove duplicate item');
			// }

			if(!empty($item)) {
				foreach ($item as $value) {
					$item_id  	= (isset($value["item_id"]) && (!empty($value["item_id"])) ? $value["item_id"] : 0);
					$qty  		= (isset($value["qty"]) && (!empty($value["qty"])) ? $value["qty"] : 0);
					$rate  		= (isset($value["unit_rate"]) && (!empty($value["unit_rate"])) ? $value["unit_rate"] : 0);
					
					if(empty($qty)){
						$validator->errors()->add('qty', 'Qty is required');
					}

					if(empty($rate)){
						$validator->errors()->add('unit_rate', 'Rate is required');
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
