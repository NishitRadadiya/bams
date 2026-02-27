<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorPOItem;
use Modules\Company\Entities\VendorPO;

class VendorPOApproveRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'po_id' 		=> ['required'],
			'status' 		=> ['required'],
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
			$remark 		= (isset($this->remark) && !empty($this->remark)) ? $this->remark : "";
			$status 		= (isset($this->status) && !empty($this->status)) ? $this->status : "";
			$approve_flag 	= (isset($this->approve_flag) && (!empty($this->approve_flag)) ? $this->approve_flag : 0);
			$verify_flag 	= (isset($this->verify_flag) && (!empty($this->verify_flag)) ? $this->verify_flag : 0);
			$checked_flag 	= (isset($this->checked_flag) && (!empty($this->checked_flag)) ? $this->checked_flag : 0);
			if($status == 2) {
				if(empty($remark)) {
					$validator->errors()->add('remark',"Please enter remark");
				}
			}
			if($status > 0){
				$poData 	= VendorPO::find($po_id);
				$cost_type 	= (isset($poData->cost_type) && (!empty($poData->cost_type)) ? $poData->cost_type : 0);
				if($cost_type == CAPEX_PARAMETER) {
					if(($approve_flag && $poData) && ($poData->is_capex_approve == 1 || $poData->is_capex_approve == 2)){
						$msg 			= ($poData->is_capex_approve == 1) ? 'PO already approved.' : 'PO already rejected.';
						$validator->errors()->add('po_id',$msg);
					}
				} else {
					if(($approve_flag && $poData) && ($poData->is_approve == 1 || $poData->is_approve == 2)){
						$msg 			= ($poData->is_approve == 1) ? 'PO already approved.' : 'PO already rejected.';
						$validator->errors()->add('po_id',$msg);
					}
				}
				
				if(($verify_flag && $poData) && ($poData->is_verify == 1 || $poData->is_verify == 2)){
					$msg 			= ($poData->is_verify == 1) ? 'PO already verified.' : 'PO already rejected.';
					$validator->errors()->add('po_id',$msg);
				}
				if(($checked_flag && $poData) && ($poData->is_checked == 1 || $poData->is_checked == 2)){
					$msg 			= ($poData->is_checked == 1) ? 'PO already checked.' : 'PO already rejected.';
					$validator->errors()->add('po_id',$msg);
				}
			}

			$poItems = VendorPOItem::where('po_id',$po_id)->get()->toArray();
			if(!empty($poItems)){
				$hsnempty = 0;
				foreach ($poItems as $item) {
					if(empty($item['hsn_code_id']) || $item['hsn_code_id'] == ''){
						$hsnempty = 1;
					}
				}
				if($hsnempty == 1){
					$validator->errors()->add('po_id', 'Po could not be approve due to empty HSN/SAC CODE in Item.');
				}
			}
			$poItem = VendorPOItem::leftjoin('product_master as PM','PM.id','vendor_po_item.item_id')
									->whereIn('PM.is_approve',[0,2])->where('po_id',$po_id)->count();
			if($poItem > 0){
				$validator->errors()->add('po_id', 'PO not approve because item is not approved');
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
