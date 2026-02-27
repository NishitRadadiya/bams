<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\StateMaster;
use Modules\Company\Entities\VendorItem;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorBranches;
use Redirect;

class UserPORequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'vendor_id' 		=> ['required'],
			'branch_id' 		=> ['required'],
			'item' 				=> ['required'],
			'discount_amount'   => ['nullable'],
		];
	}

	public function attributes()
	{
		return [
			'branch_id' 	=> 'branch name',
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$item 				= (isset($this->item) && !empty($this->item)) ? $this->item : "";
			$po_id 				= (isset($this->id) && !empty($this->id)) ? $this->id : 0;
			$branch_id 			= (isset($this->branch_id) && !empty($this->branch_id)) ? $this->branch_id : "";
			$vendor_id 			= (isset($this->vendor_id) && !empty($this->vendor_id)) ? $this->vendor_id : "";
			$vendor_branch_id 	= (isset($this->vendor_branch_id) && !empty($this->vendor_branch_id)) ? $this->vendor_branch_id : "";
			$discount_amount	= (isset($this->discount_amount) && !empty($this->discount_amount)) ? $this->discount_amount : "";
			$file_count			= (isset($this->file_count) && !empty($this->file_count)) ? $this->file_count : "";

			if (!is_array($item)) {
				$item 		= json_decode($item,true);
			}
			if(empty($item)) {
				$validator->errors()->add('item', 'Please add at least one item');
			}
			if(!empty($po_id) && $po_id > 0){
				$VendorPO 	= self::find($po_id);
				if(isset($VendorPO->is_approve) && $VendorPO->is_approve != 0){
					$msg = ($VendorPO->is_approve == 1)?'Po is already approved.':'Po is already rejected.';
					$validator->errors()->add('po_id', $msg);
				}
			}
			if(!empty($item)) {
				$gross_amount	= 0;
				$gst_amount		= 0;
				$net_amount		= 0;
				$cgst 			= 0;
				$sgst 			= 0;
				$igst 			= 0;
				foreach ($item as $value) {
					$company_state_id	= CompanyBranch::where('id',$branch_id)->value('state');
					$com_state_code		= StateMaster::where('state_id',$company_state_id)->value('gst_state_code_id');
					$item_id 			= (isset($value["item_id"]) && !empty($value["item_id"])) ? $value["item_id"] : "";
					$vendor_state_id	= VendorBranches::where('id',$vendor_branch_id)->value('state');
					$qty 				= (isset($value["qty"]) && !empty($value["qty"])) ? $value["qty"] : 0;
					$rate 				= (isset($value["rate"]) && !empty($value["rate"])) ? $value["rate"] : 0;
					$ven_state_code		= StateMaster::where('state_id',$vendor_state_id)->value('gst_state_code_id');
					$VendorItem 		= VendorItem::where('id',$item_id)->first();
					$cgst_amount		= 0;
					$sgst_amount		= 0;
					$igst_amount		= 0;
					$sameState 			= ($com_state_code == $ven_state_code) ? true : false;
					if($com_state_code == $ven_state_code){
						$cgst 			= (isset($VendorItem->cgst) && (!empty($VendorItem->cgst)) ? (float)$VendorItem->cgst : 0);
						$sgst 			= (isset($VendorItem->sgst) && (!empty($VendorItem->sgst)) ? (float)$VendorItem->sgst : 0);
					} else {
						$igst 			= (isset($VendorItem->igst) && (!empty($VendorItem->igst)) ? (float)$VendorItem->igst : 0);
					}
					$gst_data 			= [];
					$gst_data 			= GetGSTCalculation($qty,$rate,$sgst,$cgst,$igst,$sameState);
					if(!empty($gst_data)) {
						$gross_amt 		= $gst_data["TOTAL_GR_AMT"];
						$gst_amt 		= $gst_data["TOTAL_GST_AMT"];
						$net_amt 		= $gst_data["TOTAL_NET_AMT"];
						$cgst_amount	= $gst_data["CGST_AMT"];
						$sgst_amount	= $gst_data["SGST_AMT"];
						$igst_amount	= $gst_data["IGST_AMT"];
						$cgst			= $gst_data["CGST_RATE"];
						$sgst			= $gst_data["SGST_RATE"];
						$igst			= $gst_data["IGST_RATE"];
					}
					$gross_amount 		+= $gross_amt;
					$gst_amount 		+= $gst_amt;
					$net_amount 		+= $net_amt;

					if($gross_amt > DECIMAL_LIMIT_VALUE || $net_amt > DECIMAL_LIMIT_VALUE || $gst_amt > DECIMAL_LIMIT_VALUE) {
						$validator->errors()->add('gross_amt', 'Please Enter valid qty and rate');
					}

					if($igst_amount > DECIMAL_LIMIT_VALUE || $cgst_amount > DECIMAL_LIMIT_VALUE || $sgst_amount > DECIMAL_LIMIT_VALUE) {
						$validator->errors()->add('gross_amt', 'Please Enter valid qty and rate');
					}

					if($qty > DECIMAL_LIMIT_VALUE) {
						$validator->errors()->add('qty', 'Please Enter valid qty and rate');
					}

					if($rate > DECIMAL_LIMIT_VALUE) {
						$validator->errors()->add('rate', 'Please Enter valid qty and rate');
					}
					
				}
				if($gross_amount < $discount_amount) {
					$validator->errors()->add('gross_amount', 'Please Enter less discount amount');
				}
				
				if($net_amount < $discount_amount) {
					$validator->errors()->add('net_amount', 'Please Enter less discount amount');
				}
			}
			if(!empty($file_count)) {
				for($i=0;$i<$file_count;$i++) {
					if($this->hasfile('file'.$i)) {
						//print_r($this->file('file'.$i))
						$file 				= $this->file('file'.$i);
						$extension 			= (!empty($file) ? $file->getClientOriginalExtension() : "");
						$valid_extension 	= PO_IMAGE_FORMAT;
						$fileSize 			= (!empty($file) ? $file->getSize() : "");
						$fileSize 			= (!empty($fileSize)? round(($fileSize / 1024)):0);
						$maxFileSize 		= 51200;
						if($fileSize > $maxFileSize){
							$validator->errors()->add('file'.$i, 'Maximum file'.$i.' size is 50mb or lower');
						}
						if(!in_array(strtolower($extension),$valid_extension)){
							$validator->errors()->add('file'.$i, 'Please upload file'.$i.' format of JPEG, PNG, JPG, PDF, xlsx, docx, pptx, dwg.');
						}
					}
				}
			} else {
				if(!empty($this->file)) {
					foreach($this->file as $file) {	
						$extension 			= (!empty($file) ? $file->getClientOriginalExtension() : "");
						$valid_extension 	= PO_IMAGE_FORMAT;
						$fileSize 			= (!empty($file) ? $file->getSize() : "");
						$fileSize 			= (!empty($fileSize)? round(($fileSize / 1024)):0);
						$maxFileSize 		= 51200;
						if($fileSize > $maxFileSize){
							$validator->errors()->add('file', 'Maximum file size is 5mb or lower');
						}
						if(!in_array(strtolower($extension),$valid_extension)) {
							$validator->errors()->add('file', 'Please upload file format of JPEG, PNG, JPG, PDF, xlsx, docx, pptx, dwg.');
						}
					}
				}
			}
		});
	}

	protected  function failedValidation(Validator $validator)
	{
		$errors = (new ValidationException($validator))->errors();
		foreach ($errors as $e) {
			throw new HttpResponseException(response()->json(['code' => VALIDATION_ERROR, 'msg' => $e[0], "data" => []], VALIDATION_ERROR));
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
