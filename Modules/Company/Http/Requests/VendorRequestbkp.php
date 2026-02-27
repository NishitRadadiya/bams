<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;

class VendorRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'name'              => ['required'],
			'organization_type' => ['required', 'exists:organization_type_master,id'],
			'address'           => ['required'],
			// 'country'           => ['required'],
			// 'state'             => ['required'],
			// 'city'              => ['required'],
			'zipcode'           => ['required', 'max:7', 'min:6'],
			'nearest_landmark'  => ['required'],
			'mobile'            => ['required', 'max:10', 'min:10'],
			'email'             => ['required', 'email'],
			'username'          => ['required'],
			//'password'          => ['required_without:id', 'min:8', 'max:15'],
			'is_msme_act'       => ['required'],
			'msme_docs'         => ['nullable','file', 'mimes:png,jpg,pdf', 'max:20480'],
			'gst_no'            => ['nullable', 'min:15', 'max:15','regex:/[0-9A-Za-z]/'],
			'gst_docs'          => ['nullable', 'file', 'mimes:png,jpg,pdf', 'max:20480'],
			'pan_no'            => ['nullable', 'min:10', 'max:10','regex:/[0-9A-Za-z]/'],
			'pan_docs'          => ['nullable', 'file', 'mimes:png,jpg,pdf', 'max:20480'],
		];
	}

	public function attributes()
	{
		return [
			'company'   		=> 'Company name',
			'email'     		=> 'email address',
			'nearest_landmark'  => 'Nearest Landmark',
			'gst_no'    		=> 'GST Number',
			'gst_docs'  		=> 'GST Document',
			'pan_no'    		=> 'PAN Number',
			'pan_docs'  		=> 'PAN Document',
			'is_msme_act' 		=> 'Weather Registered Under MSME Act',
			'msme_docs' 		=> 'MSME Docuemnt',
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {

			$contact 	= (isset($this->contact) && !empty($this->contact)) ? $this->contact : "";
			$id 		= (isset($this->id) && !empty($this->id)) ? $this->id : "";
			$password 	= (isset($this->password) && !empty($this->password)) ? $this->password : "";
			
			$banks 		= (isset($this->banks) && !empty($this->banks)) ? $this->banks : "";
			if (!is_array($banks)) {
				$banks     = json_decode($banks, true);
			}
			
			if(!empty($banks)){
				if(count($banks)>0){
					foreach ($banks as $key=>$bank) {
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
						if (empty($bank["ifsc_code"])) {
							$validator->errors()->add('ifsc_code', 'Branch IFSC Code Is Required.');
						}
						if(empty($id)){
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


			//Bank File Upload
			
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
