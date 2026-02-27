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

class POMaterialReceivedRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'po_id' 			=> ['required'],
			'status' 			=> ['required'],
			'quality_checked' 		=> ['required'],
			'remark' 			=> ['nullable'],
		];
	}

	public function attributes()
	{
		return [];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$item_check 		= (isset($this->item_check) && !empty($this->item_check)) ? $this->item_check : "";
			$grn_items 			= (isset($this->grn_items) && !empty($this->grn_items)) ? $this->grn_items : "";
			$qty 				= (isset($this->qty) && !empty($this->qty)) ? $this->qty : "";
			$old_qty 			= (isset($this->old_qty) && !empty($this->old_qty)) ? $this->old_qty : "";
			$status 			= (isset($this->status) && !empty($this->status)) ? $this->status : "";
			
			foreach (array_combine($qty, $old_qty) as $code => $name) {
    			if($code > $name){
    				$validator->errors()->add('qty', 'Quantity must be less than or equal remaining quantity');
    			}
			}
			
			$device 		= Request::header('x-device-type');
			if (in_array($device, ['ANDROID', 'IOS'])) {
				$user_id 	= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
				$po_id 		= (isset($this->po_id) && !empty($this->po_id)) ? $this->po_id : "";
			} else {
				$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
				$po_id 		= (isset($this->po_id) && !empty($this->po_id)) ? decode($this->po_id) : "";
			}
			
			if(empty($item_check) || $item_check = '') {
				$validator->errors()->add('item_check', 'Please select Item.');
			}
			if(!is_array($grn_items)){
				$grn_items 		= json_decode($grn_items,true);
			}
			if(!empty($grn_items) && count($grn_items) > 0){
				foreach ($grn_items as $item) {
					if($item['qty'] == 0 || $item['qty'] == ''){
						$validator->errors()->add('qty', 'Quantity Should not be zero.');
					}
				}
			}
			
			if($status > 0) {
				$POData 			= VendorPO::select('material_received')->where('id',$po_id)->first();
				$material_received 	= (isset($POData->material_received) && (!empty($POData->material_received)) ? $POData->material_received : 0);
				
				if($POData && ($POData->material_received == 1)) {
					if($POData->material_received == 1) {
						$msg	=  "This PO's Material Received.";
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
