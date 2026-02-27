<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\VendorItem;

class VendorItemRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'title' 		=> ['required','max:255'],
			'description'	=> ['nullable'],
			'hsn_code'		=> ['required', 'max:8', 'min:3'],
			'sgst'			=> ['required', 'numeric'],
			'cgst'			=> ['required', 'numeric'],
			'igst'			=> ['nullable', 'numeric'],
			'vat'			=> ['nullable', 'numeric'],
			'rate'			=> ['nullable', 'numeric']
		];
	}
	public function attributes()
	{
		return [
			'title'       => 'Product Title'      ,
			'description' => 'Product Description',
			'rate'        => 'Product Rate'       ,
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$id 			= (isset($this->id) && !empty($this->id)) ? $this->id : 0;
			$sgst 			= (isset($this->sgst) && !empty($this->sgst)) ? $this->sgst : 0;
			$cgst 			= (isset($this->cgst) && !empty($this->cgst)) ? $this->cgst : 0;
			$igst 			= (isset($this->igst) && !empty($this->igst)) ? $this->igst : 0;
			$hsn_code 		= (isset($this->hsn_code) && !empty($this->hsn_code)) ? $this->hsn_code : "";
			$hsn_code_count = VendorItem::where('hsn_code',$hsn_code)->count();
			if(!empty($id)){
				$hsn_code_count = VendorItem::where('id','!=',$id)->where('hsn_code',$hsn_code)->count();
			}
			if(($cgst + $sgst > GST_MAX_PERCENT) || $igst > GST_MAX_PERCENT){
				$validator->errors()->add('cgst', 'Please Enter Valid GST (%).');
			}
			if (($sgst + $cgst) != $igst) {
				$validator->errors()->add('cgst', 'CGST(%) & SGST(%) sum must be same as IGST(%)');
			}
			if($hsn_code_count > 0){
				$validator->errors()->add('hsn_code', 'HASN Code is already exists.');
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
