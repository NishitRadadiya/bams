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
use Modules\Company\Entities\VendorPOItem;
use DB;
use App\Facades\LiveServices;

class QuotationUserPORequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
		];
	}

	public function attributes()
	{
		return [
			//'post_arr' 	=> 'Vendor',
		];
	}

	public function withValidator($validator)
	{
		//dd($this->all());
		$validator->after(function ($validator) {
			$post_arr 		= (isset($this->post_arr) && !empty($this->post_arr)) ? $this->post_arr : "";
			$branch_id 		= (isset($this->branch_id) && !empty($this->branch_id)) ? $this->branch_id : "";
			$vendor_id 		= (isset($this->vendor_id) && !empty($this->vendor_id)) ? $this->vendor_id : "";
			$discount_amount= (isset($this->discount_amount) && !empty($this->discount_amount)) ? $this->discount_amount : "";

			if(empty($post_arr)) {
				$validator->errors()->add('post_arr', 'Please select atleast one item of vendor');
			}
			
			if(!empty($post_arr)){
				foreach($post_arr as $key=>$value) {				
					$vendor_id 			= (isset($value["vendor_id"]) && (!empty($value["vendor_id"])) ? $value["vendor_id"] : 0);
					$vendor_branch_id 	= (isset($value["vendor_branch_id"]) && (!empty($value["vendor_branch_id"])) ? $value["vendor_branch_id"] : 0);
					$quotation_id 		= (isset($value["quotation_id"]) && (!empty($value["quotation_id"])) ? $value["quotation_id"] : 0);
					$branch_id 			= (isset($value["branch_id"]) && (!empty($value["branch_id"])) ? $value["branch_id"] : 0);
					$item 				= (isset($value["item"]) && (!empty($value["item"])) ? $value["item"] : 0);
					if(empty($item)) {
						$validator->errors()->add('item', 'Please select atleast one item');
					}
					if(!empty($item)) {
						foreach($item as $i_key => $i_value) {
							$item_id 		= (isset($i_value["item_id"]) && (!empty($i_value["item_id"])) ? $i_value["item_id"] : 0);
							$vendor_po_item = VendorPOItem::select(DB::raw("count(vendor_po_item.item_id) as item_count"))
													->leftjoin('product_master as PM','PM.id','vendor_po_item.item_id')
													->leftjoin('vendor_po as VP','VP.id','vendor_po_item.po_id')
													->where('VP.quotation_id',$quotation_id)
													->where('vendor_po_item.item_id',$item_id)
													->first();
													//LiveServices::toSQlWithBinding($vendor_po_item);
							$item_count 		= (isset($vendor_po_item->item_count) && (!empty($vendor_po_item->item_count)) ? $vendor_po_item->item_count : 0);
							//dd($item_count);
							if($item_count == 1) {
								$validator->errors()->add('item_id', 'Item already added in PO');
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
				throw new HttpResponseException(response()->json(['code' => VALIDATION_ERROR, 'msg' => $e[0], "data" => []], VALIDATION_ERROR));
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
