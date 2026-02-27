<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorBanks;

class VendorBankDataRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'banks'			=> ['required'],
			'vendor_id' 	=> ['required'],
			'step' 			=> ['required'],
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
			$banks 		= (isset($this->banks) && !empty($this->banks)) ? $this->banks : "";
			if (!is_array($banks)) {
				$banks     = json_decode($banks, true);
			}

			if(!empty($banks)){
				if(count($banks)>0){
					foreach ($banks as $key=>$bank) {
						$bank_account_no_count 		= VendorBanks::where('branch_account_no',$bank["account_no"])->count();
						
						if(!empty($bank['id'])){
							$bank_account_no_count 	= VendorBanks::where('id','!=',$bank['id'])->where('branch_account_no',$bank["account_no"])->count();	
						}

						if (empty($bank["name"])) {
							$validator->errors()->add('name_of_bank', 'Bank Name Is Required.');
						}
						if (empty($bank["branch"])) {
							$validator->errors()->add('bank_branch', 'Branch Name Is Required.');
						}
						if (empty($bank["address"])) {
							$validator->errors()->add('branch_address', 'Branch address Is Required.');
						}
						if (empty($bank["account_type"])) {
							$validator->errors()->add('account_type', 'Please Select Bank Account Type.');
						}
						if (empty($bank["account_no"])) {
							$validator->errors()->add('branch_account_no', 'Bank Account No Is Required.');
						}
						if(strlen($bank["account_no"]) <= 9 && strlen($bank["account_no"]) >= 20) {
							$validator->errors()->add('branch_account_no', 'Please enter valid Bank Account No .');
						}
						if (empty($bank["ifsc_code"])) {
							$validator->errors()->add('ifsc_code', 'Branch IFSC Code Is Required.');
						}
						if($bank_account_no_count > 0){
							$validator->errors()->add('branch_account_no', 'Bank Account No is already exists.');
						}
						if(empty($bank["id"])){
							if(!$this->hasFile('bank_docs_'.$key)) {
								$validator->errors()->add('bank_docs', 'Please Upload Bank Docuemnt');
							} else{
								$allowedfileExtension=['pdf','jpg','png'];
								$files = $this->file('bank_docs_'.$key);
								$extension = $files->getClientOriginalExtension();
								if(!in_array($extension,$allowedfileExtension)) {
									$validator->errors()->add('bank_docs', 'Bank Document File Is Not Valid Upload Only JPG,PNG,PDF.');
								}
							}
						}
					}
				}
			}else {
				$validator->errors()->add('banks', 'Banks Details Is Required.');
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
