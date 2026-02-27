<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorMaster;
use App\Models\ReferenceVerificationMaster;
use Illuminate\Support\Facades\Log;

class ExpenseRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			//'mobile' 			=> ['nullable','required_without:email','min:10','max:10'],
			//'amount' 			=> [['nullable','required'],
			//'email' 			=> ['nullable','required_without:mobile'],
			//'payment_terms' 	=> ['required'],
		];
	}

	public function attributes()
	{
		return [
		];
	}
	public function messages()
	{
		return [
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$items 		= (isset($this->item) && !empty($this->item)) ? $this->item : "";
			if(!empty($items)){
				if(count($items)>0){
					foreach ($items as $key=>$item) {
						if(!empty($item['expense_docs'])) {
							$totalFileSize = 0;
							foreach ($item['expense_docs'] as $k=>$v) {
								$fileSize 			= $v->getSize();
								$totalFileSize 		+= $fileSize;
							}
							if($totalFileSize > TOTAL_FILE_SIZE_EXPENSE) {
								$validator->errors()->add('expense_docs', 'Maximum file size is 50mb or lower for each Expense');
							}
						}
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
				throw new HttpResponseException(response()->json(['code' => VALIDATION_ERROR, 'msg' => $e[0], "data" => ""], VALIDATION_ERROR));
			}
		} else {
			$errors = (new ValidationException($validator))->errors();
			throw new HttpResponseException(response()->json(['code' => VALIDATION_ERROR,'msg' => $errors,"data"=>""
			], VALIDATION_ERROR));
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
