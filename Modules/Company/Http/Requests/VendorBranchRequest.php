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
use Modules\Admin\Entities\StateMaster;
use Modules\Company\Entities\VendorBanks;
use Redirect;
use Auth;
use DB;

class VendorBranchRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'ho_name'			=> ['required'],
			'address'			=> ['required'],
			'country_id'		=> ['required'],
			'state_id'			=> ['required'],
			'city_id'			=> ['required'],
			'zipcode'			=> ['required', 'max:7', 'min:6'],
			'nearest_landmark'  => ['required'],
			'mobile'			=> ['required', 'max:10', 'min:10'],
			//'gst_registered'	=> ['required'],
			'phone_office'		=> ['required'],
			'gst_no'			=> ['nullable', 'min:15', 'max:15','regex:/[0-9A-Za-z]/'],
			'gst_docs'			=> ['nullable', 'file', 'mimes:png,jpg,pdf'],
		];
	}

	public function attributes()
	{
		return [
			'ho_name'			=> 'Heod Office name',
			'phone_office'		=> 'Office Phone',
			'nearest_landmark'	=> 'Nearest Landmark',
			'gst_no'			=> 'GST Number',
			'gst_docs'			=> 'GST Document',
			'country_id'		=> 'Country',
			'state_id' 			=> 'State',
			'city_id' 			=> 'City'
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$device = Request::header('x-device-type');
			if (in_array($device, ['ANDROID', 'IOS'])) {
				$id 		= (isset($this->branch_id) && !empty($this->branch_id)) ? ($this->branch_id) : "";
			} else {
				$id 		= (isset($this->id) && !empty($this->id)) ? ($this->id) : "";
			}
			$gst_registered = (isset($this->gst_registered) && !empty($this->gst_registered)) ? $this->gst_registered : "";
			$gst_docs 		= ($this->hasFile("gst_docs") ? $this->file('gst_docs') : "");
			$gst_no 		= (isset($this->gst_no) && !empty($this->gst_no)) ? $this->gst_no : "";
			$state 			= (isset($this->state) && !empty($this->state)) ? $this->state : "";
			$state_id 		= (isset($this->state_id) && !empty($this->state_id)) ? $this->state_id : 0;
			$ho_name 		= (isset($this->ho_name) && !empty($this->ho_name)) ? $this->ho_name : "";
			if(Auth::guard(VENDOR_GUARD_WEB)->check()){
				$vendor_id 	= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
			} elseif (Auth::guard(VENDOR_GUARD_API)->check()) {
				$vendor_id 	=Auth::guard(VENDOR_GUARD_API)->user()->id;
			} else {
				$vendor_id 	= (isset($this->vendor_id) && !empty($this->vendor_id)) ? $this->vendor_id : "";
			}
			if(!empty($id)){
				$branch 	= VendorBranches::where('vendor_id',$vendor_id)->where('ho_name',$ho_name)->where('id','!=',$id)->value('id');
			}else{
				$branch 	= VendorBranches::where('vendor_id',$vendor_id)->where('ho_name',$ho_name)->value('id');
			}
			if($state_id == 0){
				$state 		= StateMaster::where(DB::raw('LOWER(state_name)'),strtolower($state))->count();
			}else{
				$state = $state_id;	
			}
			if($gst_registered == 1){
				if(!empty($vendor_id)){
					$gst 	= VendorMaster::where('id',$vendor_id)->value('gst_registerd');
				}
				
				if($gst == 0){
					$validator->errors()->add('gst_no','Please update GSTN in profile first');
				}
			}
			if(!empty($branch)){
				$validator->errors()->add('ho_name', 'Branch Name already exist! Try another.');
			}
			
			if($state == 0) {
				$validator->errors()->add('state', 'Please enter valid state.');	
			}
			
			if(!empty($gst_docs)){
				$extension 			= (!empty($gst_docs) ? $gst_docs->getClientOriginalExtension() : "");
				$fileSize 			= (!empty($gst_docs) ? $gst_docs->getSize() : "");
				$fileSize 			= (!empty($fileSize)? round(($fileSize / 1024)):0);
				$maxFileSize 		= 5120;
				if($fileSize > $maxFileSize){
					$validator->errors()->add('gst_docs', 'Maximum file size is 5mb or lower');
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
