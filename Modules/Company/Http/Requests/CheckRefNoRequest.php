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

class CheckRefNoRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'reference_no' 		=> ['required','min:10','max:10'],
		];
	}

	public function attributes()
	{
		return [
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {

			$reference_no 		= (isset($this->reference_no) && !empty($this->reference_no)) ? $this->reference_no : "";
			
			$referenc_count		= VendorMaster::where('reference_no',$reference_no)->whereNotNull('reference_no')->where('step_no',6)->count();
			if($referenc_count > 0){
				$validator->errors()->add('reference_no', 'Reference No. is already exists.');
			}
		});
	}


	protected  function failedValidation(Validator $validator)
	{
		$device = Request::header('x-device-type');
		$errors = (new ValidationException($validator))->errors();
		foreach ($errors as $e) {
			throw new HttpResponseException(response()->json(['code' => VALIDATION_ERROR, 'msg' => $e[0], "data" => ""], VALIDATION_ERROR));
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
