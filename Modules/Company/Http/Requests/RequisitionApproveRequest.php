<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Entities\RequisitionItemDetail;

class RequisitionApproveRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'requisition_id' 	=> ['required'],
			'status' 			=> ['required'],
		];
	}

	public function attributes()
	{
		return [];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$requisition_id = (isset($this->requisition_id) && !empty($this->requisition_id)) ? $this->requisition_id : 0;
			$remark 		= (isset($this->remark) && !empty($this->remark)) ? $this->remark : "";
			$status 		= (isset($this->status) && !empty($this->status)) ? $this->status : 0;
			$approve_flag 	= (isset($this->approve_flag) && (!empty($this->approve_flag)) ? $this->approve_flag : 0);
			$verify_flag 	= (isset($this->verify_flag) && (!empty($this->verify_flag)) ? $this->verify_flag : 0);
			$checked_flag 	= (isset($this->checked_flag) && (!empty($this->checked_flag)) ? $this->checked_flag : 0);
			if($status == 2) {
				if(empty($remark)) {
					$validator->errors()->add('remark',"Please enter remark");
				}
			}
			if($status > 0) {
				$requisitionData 	= RequisitionMaster::find($requisition_id);
				if(($approve_flag && $requisitionData) && ($requisitionData->is_approve == 1 || $requisitionData->is_approve == 2)){
					$msg 			= ($requisitionData->is_approve == 1) ? 'Requisition already approved.' : 'Requisition already rejected.';
					$validator->errors()->add('requisition_id',$msg);
				}
				if(($verify_flag && $requisitionData) && ($requisitionData->is_verify == 1 || $requisitionData->is_verify == 2)){
					$msg 			= ($requisitionData->is_verify == 1) ? 'Requisition already verified.' : 'Requisition already rejected.';
					$validator->errors()->add('requisition_id',$msg);
				}
				if(($checked_flag && $requisitionData) && ($requisitionData->is_checked == 1 || $requisitionData->is_checked == 2)){
					$msg 			= ($requisitionData->is_checked == 1) ? 'Requisition already checked.' : 'Requisition already rejected.';
					$validator->errors()->add('requisition_id',$msg);
				}
			}

			$requisitionItem= RequisitionItemDetail::leftjoin('product_master as PM','PM.id','requisition_item_detail.item_id')
									->whereIn('PM.is_approve',[0,2])->where('requisition_id',$requisition_id)->count();
			if($requisitionItem > 0) {
				if($status != 2) {
					if($approve_flag){
						$validator->errors()->add('requisition_id', 'Requisition not approve because item is not approved');
					} else if($verify_flag){
						$validator->errors()->add('requisition_id', 'Requisition not verify because item is not approved');					
					} else if($checked_flag){
						$validator->errors()->add('requisition_id', 'Requisition not checked because item is not approved');					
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
