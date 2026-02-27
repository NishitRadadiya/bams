<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorPOItem;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Entities\VendorItem;
use Modules\Company\Entities\VendorBranches;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\StateMaster;
use Redirect;
class QuotationRequest extends FormRequest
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
			'vendor_id'			=> ['required'],
			'vendor_branch_id'	=> ['required'],
			'item'				=> ['required'],
			'quotation_expiry'	=> ['required'],
		];
	}

	public function attributes()
	{
		return [
			'vendor_branch_id' 	=> 'Vendor Branch',
			'vendor_id' 		=> 'Vendor',
			'requisition_id' 	=> 'Requisition',
		];
	}

	public function withValidator($validator)
	{
		$validator->after(function ($validator) {
			$item 			= (isset($this->item) && !empty($this->item)) ? $this->item : "";
			$quotation_id 	= (isset($this->quotation_id) && !empty($this->quotation_id)) ? $this->quotation_id : 0;
			$requisition_id = (isset($this->requisition_id) && !empty($this->requisition_id)) ? $this->requisition_id : 0;
			$vendor_branch_id= (isset($this->vendor_branch_id) && !empty($this->vendor_branch_id)) ? $this->vendor_branch_id : 0;
			$branch_id 		= RequisitionMaster::where('id',$requisition_id)->value('company_branch_id');
			if (!is_array($item)) {
				$item 		= json_decode($item,true);
			}
			$VendorPOItem 	= 0;
			if(!empty($item)){
				$gross_amount	= 0;
				$gst_amount		= 0;
				$net_amount		= 0;
				$cgst 			= 0;
				$sgst 			= 0;
				$igst 			= 0;

				foreach ($item as $value) {
					$company_state_id= CompanyBranch::where('id',$branch_id)->value('state');
					$com_state_code	= StateMaster::where('state_id',$company_state_id)->value('gst_state_code_id');
					$item_id 		= (isset($value["item_id"]) && !empty($value["item_id"])) ? $value["item_id"] : 0;
					$vendor_state_id= VendorBranches::where('id',$vendor_branch_id)->value('state');
					$qty 			= (isset($value["qty"]) && !empty($value["qty"])) ? $value["qty"] : 0;
					$rate 			= (isset($value["rate"]) && !empty($value["rate"])) ? $value["rate"] : 0;
					$ven_state_code	= StateMaster::where('state_id',$vendor_state_id)->value('gst_state_code_id');
					$VendorItem 	= VendorItem::where('id',$item_id)->first();
					
					/*if(empty($rate)) {
						$validator->errors()->add('rate', 'Please Enter rate');
					}*/
					
					$cgst_amount	= 0;
					$sgst_amount	= 0;
					$igst_amount	= 0;
					$sameState 		= ($com_state_code == $ven_state_code) ? true : false;
					if($com_state_code == $ven_state_code){
						$cgst 		= (isset($VendorItem->cgst) && (!empty($VendorItem->cgst)) ? (float)$VendorItem->cgst : 0);
						$sgst 		= (isset($VendorItem->sgst) && (!empty($VendorItem->sgst)) ? (float)$VendorItem->sgst : 0);
					} else {
						$igst 		= (isset($VendorItem->igst) && (!empty($VendorItem->igst)) ? (float)$VendorItem->igst : 0);
					}
					$gst_data 		= [];
					$gst_data 		= GetGSTCalculation($qty,$rate=0,$sgst,$cgst,$igst,$sameState);
					if(!empty($gst_data)) {
						$gross_amt 	= $gst_data["TOTAL_GR_AMT"];
						$gst_amt 	= $gst_data["TOTAL_GST_AMT"];
						$net_amt 	= $gst_data["TOTAL_NET_AMT"];
						$cgst_amount= $gst_data["CGST_AMT"];
						$sgst_amount= $gst_data["SGST_AMT"];
						$igst_amount= $gst_data["IGST_AMT"];
						$cgst		= $gst_data["CGST_RATE"];
						$sgst		= $gst_data["SGST_RATE"];
						$igst		= $gst_data["IGST_RATE"];
					}
					$gross_amount 		+= $gross_amt;
					$gst_amount 		+= $gst_amt;
					$net_amount 		+= $net_amt;

					if($gross_amt > DECIMAL_LIMIT_VALUE || $net_amt > DECIMAL_LIMIT_VALUE || $gst_amt > DECIMAL_LIMIT_VALUE){
						$validator->errors()->add('gross_amt', 'Please Enter valid qty and rate');
					}

					if($igst_amount > DECIMAL_LIMIT_VALUE || $cgst_amount > DECIMAL_LIMIT_VALUE || $sgst_amount > DECIMAL_LIMIT_VALUE){
						$validator->errors()->add('gross_amt', 'Please Enter valid qty and rate');
					}

					if($qty > DECIMAL_LIMIT_VALUE){
						$validator->errors()->add('qty', 'Please Enter valid qty and rate');
					}

					if($rate > DECIMAL_LIMIT_VALUE){
						$validator->errors()->add('rate', 'Please Enter valid qty and rate');
					}

					if($VendorPOItem == 1){
						$validator->errors()->add('item_id', 'Please add other item. this item po is already created.');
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
			$messages   = $validator->messages();
			throw new HttpResponseException(Redirect::back()->withInput($this->input())->withErrors($messages));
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
