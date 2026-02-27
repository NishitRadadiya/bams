<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\VendorBanks;
use App\Models\ReferenceVerificationMaster;
use App\Facades\LiveServices;
use App\Classes\SetuApi;

class VendorRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		$regional_segment   = (isset($this->regional_segment) && !empty($this->regional_segment)) ? $this->regional_segment : "";
		$hidden_gst_docs 	= (isset($this->hidden_gst_docs) && !empty($this->hidden_gst_docs)) ? $this->hidden_gst_docs : "";
		$hidden_pan_docs 	= (isset($this->hidden_pan_docs) && !empty($this->hidden_pan_docs)) ? $this->hidden_pan_docs : "";
		$hidden_aadhar_docs = (isset($this->hidden_aadhar_docs) && !empty($this->hidden_aadhar_docs)) ? $this->hidden_aadhar_docs : "";

		$rules['name']  	 = 'required';
		$rules['organization_type']   = ['required', 'exists:organization_type_master,id'];
    	$rules['address']    = 'required';
    	$rules['country_id'] = 'required';
    	$rules['state_id']   = 'required';
    	$rules['city_id'] 	 = 'required';
    	$rules['zipcode']    = ['required', 'max:10', 'min:2'];
		$rules['nearest_landmark'] 	 = 'required';
    	$rules['mobile']     = 'required';
    	$rules['email']  	 = ['required', 'email'];
    	$rules['username']   = 'required';
		if($regional_segment==1) {
			$rules['is_msme_act']= ['nullable', 'required'];
	    	$rules['msme_docs']  = ['nullable','file', 'mimes:png,jpg,pdf'];
	    	$rules['msme_no']    = ['nullable', 'min:3', 'max:30','regex:/[0-9A-Za-z]/'];
	    	if(!empty($hidden_gst_docs)) {
	    		$rules['gst_no']     = ['nullable', 'min:15', 'max:15','regex:/[0-9A-Za-z]/'];
	    		$rules['gst_docs']   = ['nullable', 'file', 'mimes:png,jpg,pdf'];
	    	} else {
	    		$rules['gst_no']     = ['nullable', 'min:15', 'max:15','regex:/[0-9A-Za-z]/','required_with:gst_docs'];
	    		$rules['gst_docs']   = ['nullable', 'file', 'mimes:png,jpg,pdf','required_with:gst_no'];
	    	}
	    	if(!empty($hidden_pan_docs)) {
	    		$rules['pan_no']     = ['nullable', 'min:10', 'max:10','regex:/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/'];
	    		$rules['pan_docs']   = ['nullable', 'file', 'mimes:png,jpg,pdf'];
	    	} else {
	    		$rules['pan_no']     = ['nullable', 'min:10', 'max:10','regex:/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/','required_with:pan_docs'];
	    		$rules['pan_docs']   = ['nullable', 'file', 'mimes:png,jpg,pdf','required_with:pan_no'];
	    	}
	    	if(!empty($hidden_aadhar_docs)) {
	    		$rules['aadhar_docs']= ['nullable', 'file', 'mimes:png,jpg,pdf'];
	    		$rules['aadhar_no']  = ['nullable','min:12', 'max:12','regex:/[0-9]/'];
	    	} else {
	    		$rules['aadhar_docs']= ['nullable', 'file', 'mimes:png,jpg,pdf','required_with:aadhar_no|integer'];
	    		$rules['aadhar_no']  = ['nullable','min:12', 'max:12','regex:/[0-9]/','required_with:aadhar_docs'];
	    	}
		} else {
			$rules['is_msme_act']= '';
	    	$rules['msme_docs']  = '';
	    	$rules['gst_no']     = '';
	    	$rules['msme_no']    = '';
	    	$rules['gst_docs']   = '';
	    	$rules['pan_no']     = '';
	    	$rules['pan_docs']   = '';
	    	$rules['aadhar_docs']= '';
		}
    	$rules['banks']      = ['required'];

	 	return $rules;
	}

	public function attributes()
	{
		return [
			'company'			=> 'Company name',
			'email'				=> 'email address',
			'nearest_landmark'		=> 'Nearest Landmark',
			'gst_no'			=> 'GST Number',
			'gst_docs'			=> 'GST Document',
			'pan_no'			=> 'PAN Number',
			'pan_docs'			=> 'PAN Document',
			'is_msme_act'			=> 'Weather Registered Under MSME Act',
			'msme_docs'			=> 'MSME Docuemnt',
			'country_id'			=> 'Country',
			'state_id' 			=> 'State',
			'city_id' 			=> 'City',
			'aadhar_docs'			=> 'Aadhar Document',
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$ref_num_count 	= 0;
			$contact 		= (isset($this->contact) && !empty($this->contact)) ? $this->contact : "";
			$gst_registered 	= (isset($this->gst_registered) && !empty($this->gst_registered)) ? $this->gst_registered : "0";
			$aadhar_no 		= (isset($this->aadhar_no) && !empty($this->aadhar_no)) ? $this->aadhar_no : "";
			$organization_type 	= (isset($this->organization_type) && !empty($this->organization_type)) ? $this->organization_type : "";
			$reference_no 	= (isset($this->reference_no) && !empty($this->reference_no)) ? $this->reference_no : "";
			$id 			= (isset($this->id) && !empty($this->id)) ? decode($this->id) : "";
			$password 		= (isset($this->password) && !empty($this->password)) ? $this->password : "";
			$aadhar_docs 		= ($this->hasFile("aadhar_docs") ? $this->file('aadhar_docs') : "");
			$gst_docs 		= ($this->hasFile("gst_docs") ? $this->file('gst_docs') : "");
			$msme_docs 		= ($this->hasFile("msme_docs") ? $this->file('msme_docs') : "");
			$pan_docs 		= ($this->hasFile("pan_docs") ? $this->file('pan_docs') : "");
			$certificate_docs  	= ($this->hasFile("certificate_docs") ? $this->file('certificate_docs') : "");
			$certificate_number 	= (isset($this->certificate_number) && !empty($this->certificate_number)) ? $this->certificate_number : "";
			$certificate_expiry 	= (isset($this->certificate_expiry) && !empty($this->certificate_expiry)) ? $this->certificate_expiry : "";
			$regional_segment   	= (isset($this->regional_segment) && !empty($this->regional_segment)) ? $this->regional_segment : "";
			$pan_no 		= (isset($this->pan_no) && !empty($this->pan_no)) ? $this->pan_no : "";
			$gst_no 		= (isset($this->gst_no) && !empty($this->gst_no)) ? $this->gst_no : "";
			$mobile 		= (isset($this->mobile) && !empty($this->mobile)) ? $this->mobile : "";
			$username 		= (isset($this->username) && !empty($this->username)) ? $this->username : "";
			$email 			= (isset($this->email) && !empty($this->email)) ? $this->email : "";
			$pan_count 		= (!empty($pan_no) ? VendorMaster::where('id','!=',$id)->where('status',1)->where('pan_no',$pan_no)->count() : 0);
			$is_msme_act		= (isset($this->is_msme_act) && !empty($this->is_msme_act)) ? $this->is_msme_act : 0;
			$msme_type 		= (isset($this->msme_type) && !empty($this->msme_type)) ? $this->msme_type : "";
			$payment_terms 		= (isset($this->payment_terms) && !empty($this->payment_terms)) ? $this->payment_terms : "";
			$mobile_count		= VendorMaster::where('mobile',$mobile)->count();
			$username_count		= VendorMaster::where('username',$username)->count();
			$email_count		= VendorMaster::where('email',$email)->count();
			/*if($is_msme_act == 1){
				if(!empty($payment_terms) && !in_array($payment_terms,MSME_ALLOW_PAYMENT)){
					$validator->errors()->add('payment_terms',"Payment term not more then 35 days if MSME Applicable." );
				}
			}*/
			if($gst_registered == 0 && (empty($aadhar_no)) && $regional_segment==1 && $organization_type != NGO_TRUST_ORG_TYPE){
				$validator->errors()->add('aadhar_no', 'Aadhar No. & Aadhar Document Required.');
			}
			if(!empty($reference_no)){
				$ref_num_count	= VendorMaster::where('reference_no',$reference_no)->whereNotNull('reference_no')->count();
			}	
			if(!empty($id)) {
				$old_aadhar_no 	= VendorMaster::where('id',$id)->value("aadhar_no");
				if(!empty($aadhar_no) && $aadhar_no != $old_aadhar_no && empty($aadhar_docs)){
					$validator->errors()->add('aadhar_no', 'Aadhar Document Required.');
				}
				$pan_count 		= (!empty($pan_no) ? VendorMaster::where('id','!=',$id)->where('pan_no',$pan_no)->where('status',1)->count() : 0);
				$mobile_count	= VendorMaster::where('id','!=',$id)->where('mobile',$mobile)->count();
				$username_count	= VendorMaster::where('id','!=',$id)->where('username',$username)->count();
				$email_count	= VendorMaster::where('id','!=',$id)->where('email',$email)->count();
				if(!empty($reference_no)){
					$ref_num_count	= VendorMaster::where('vendor_id','!=',$id)->where('reference_no',$reference_no)->whereNotNull('reference_no')->count();
				}
			} else {

				if(!empty($reference_no)){
					$cnt = ReferenceVerificationMaster::where("reference_no",$reference_no)->count();
					if($cnt == 0){
						$validator->errors()->add('reference_no', 'Enter Reference No. does not match with our data.Please Enter Valid Reference No.');
					}
				}


				if (!preg_match('/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/',
                $password))
				{
				 	$validator->errors()->add('password', 'Your password must be more than 6 characters long, should contain at-least 1 Uppercase, 1 Lowercase, 1 Numeric and 1 special character.');
				}
			}
			$vendorData = (!empty($id) ? VendorBranches::where('id',$id)->where('is_head_qtr',1)->first() : "");
			$gst_pan_no = substr($gst_no, 2, -3);
			if(!empty($pan_no) && (!empty($gst_pan_no)) && ($pan_no != $gst_pan_no)) {
				$validator->errors()->add('pan_no', 'Invalid PAN no. and GST no.');
			}
			if($pan_count > 0)		{
				$validator->errors()->add('pan_no', 'PAN card no. is already exists.');
			}
			if($mobile_count > 0){
				$validator->errors()->add('mobile', 'Mobile No. is already exists.');
			}
			if($email_count > 0){
				$validator->errors()->add('email', 'Email is already exists.');
			}
			if($username_count > 0){
				$validator->errors()->add('username', 'Username is already exists.');
			}
			if($ref_num_count > 0){
				$validator->errors()->add('reference_no', 'Reference No. is already used.');
			}

			if($is_msme_act && $regional_segment==1){
				if(empty($msme_type)) {
					$validator->errors()->add('msme_type', 'MSME type is required.');
				}
			}
			if(!empty($gst_no) && SETU_GST_VERIFY == true) {
				$gstData = SetuApi::getGSTData($gst_no);
				if($gstData['status_code'] == 200) {
					if ($gstData['data']['gstnStatus'] == 'Active') {
						$status = $gstData['data']['gstnStatus'];
					} else {
						$validator->errors()->add('gst_no', 'GST No is not Active.');
					}
				} elseif ($gstData['status_code'] == 201) {
					$validator->errors()->add('gst_no', 'Invalid GSTIN / UID');
				}
			}
			if(!empty($gst_docs)){
				$extension 			= (!empty($gst_docs) ? $gst_docs->getClientOriginalExtension() : "");
				$fileSize 			= (!empty($gst_docs) ? $gst_docs->getSize() : "");
				$fileSize 			= (!empty($fileSize)? round(($fileSize / 1024)):0);
				$maxFileSize 		= 51200;
				if($fileSize > $maxFileSize){
					$validator->errors()->add('gst_docs', 'Maximum file size is 50mb or lower');
				}
			}
			if(!empty($msme_docs)){
				$extension 			= (!empty($msme_docs) ? $msme_docs->getClientOriginalExtension() : "");
				$fileSize 			= (!empty($msme_docs) ? $msme_docs->getSize() : "");
				$fileSize 			= (!empty($fileSize)? round(($fileSize / 1024)):0);
				$maxFileSize 		= 51200;
				if($fileSize > $maxFileSize){
					$validator->errors()->add('msme_docs', 'Maximum file size is 50mb or lower');
				}
			}
			if(!empty($pan_docs)){
				$extension 			= (!empty($pan_docs) ? $pan_docs->getClientOriginalExtension() : "");
				$fileSize 			= (!empty($pan_docs) ? $pan_docs->getSize() : "");
				$fileSize 			= (!empty($fileSize)? round(($fileSize / 1024)):0);
				$maxFileSize 		= 51200;
				if($fileSize > $maxFileSize){
					$validator->errors()->add('pan_docs', 'Maximum file size is 50mb or lower');
				}
			}
			if(!empty($certificate_docs)){
				$extension 			= (!empty($certificate_docs) ? $certificate_docs->getClientOriginalExtension() : "");
				$fileSize 			= (!empty($certificate_docs) ? $certificate_docs->getSize() : "");
				$fileSize 			= (!empty($fileSize)? round(($fileSize / 1024)):0);
				$maxFileSize 		= 51200;
				if($fileSize > $maxFileSize){
					$validator->errors()->add('certificate_docs', 'Maximum file size is 50mb or lower');
				}
			}
			$banks 		= (isset($this->banks) && !empty($this->banks)) ? $this->banks : "";
			if (!is_array($banks)) {
				$banks     = json_decode($banks, true);
			}

			if($regional_segment==1) {
				unset($banks[1]);
			} else if($regional_segment==2) {
				unset($banks[0]);
			}

			$iban_no_count = '';
			$shift_code_count = '';
			
			if(!empty($banks)){
				if(count($banks)>0){
					foreach ($banks as $key=>$bank) {
						if($regional_segment==2) {
							if(!empty($bank["iban_no"])) {
								$iban_no_count 		= VendorBanks::where('iban_no',$bank["iban_no"])->where('status',1)->count();
								if(!empty($bank['id'])){
									$iban_no_count 	= VendorBanks::where('id','!=',$bank['id'])->where('iban_no',$bank["iban_no"])->where('status',1)->count();	
								}
							}
						}
						/** Changed By Jaimin @since 19-11-2024 */
						$bank_account_no_count 		= VendorBanks::where('branch_account_no',$bank["account_no"])
															->leftJoin("vendor_master","vendor_banks.vendor_id","=","vendor_master.id")
															->where('vendor_master.status',1)->count();
						if(!empty($id)){
							$bank_account_no_count 	= VendorBanks::where('vendor_id','!=',$id)->where('branch_account_no',$bank["account_no"])
															->leftJoin("vendor_master","vendor_banks.vendor_id","=","vendor_master.id")
															->where('vendor_master.status',1)->count();
						}
						/** Changed By Jaimin @since 19-11-2024 */
						if (empty($bank["name"]) && $regional_segment==1) {
							$validator->errors()->add('name_of_bank', 'Bank Name Is Required.');
						}
						if (empty($bank["branch"]) && $regional_segment==1) {
							$validator->errors()->add('bank_branch', 'Branch Name Is Required.');
						}
						if (empty($bank["address"]) && $regional_segment==1) {
							$validator->errors()->add('branch_address', 'Branch address Is Required.');
						}
						if (empty($bank["account_type"]) && $regional_segment==1) {
							$validator->errors()->add('account_type', 'Please Select Bank Account Type.');
						}
						if (empty($bank["account_no"])) {
							$validator->errors()->add('branch_account_no', 'Bank Account No Is Required.');
						}
						if($iban_no_count > 0 && $regional_segment==2){
							$validator->errors()->add('iban_no', 'IBAN No. is already exists.');
						}
						if($bank_account_no_count > 0) {
							$validator->errors()->add('branch_account_no', 'Bank Account No Is already exists.');
						}
						if (empty($bank["ifsc_code"]) && $regional_segment==1) {
							$validator->errors()->add('ifsc_code', 'Branch IFSC Code Is Required.');
						}
						if(empty($id)){
							if(!$this->hasFile('bank_docs_'.$key) && $regional_segment==1) {
								$validator->errors()->add('bank_docs', 'Please Upload Bank Document');
							} else{
								if($this->hasFile('bank_docs_'.$key)) {
									$allowedfileExtension=['pdf','jpg','png','jpeg'];
									$files = $this->file('bank_docs_'.$key);
									$extension = $files->getClientOriginalExtension();
									if(!in_array($extension,$allowedfileExtension)) {
										$validator->errors()->add('bank_docs', 'Bank Document File Is Not Valid Upload Only JPG,PNG,PDF,JPEG.');
									}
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
