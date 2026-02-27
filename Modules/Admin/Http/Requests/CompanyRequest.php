<?php

namespace Modules\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompanyRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
        return [
			// Company Details
			'modules_ids'               => ['required','exists:module_master,module_id'],
			'company_name'              => ['required','unique:company_master,company_name,'.$this->company_id.'company_id,'],
			'merchant_key'              => ['required','unique:company_master,merchant_key,'.$this->company_id.'company_id,'],
			'company_owner_name'        => ['required'],
			'pan'                       => ['required','max:10','min:10'],
			// Branch details
			'is_head_qtr'               => ['nullable', 'boolean'],
			'ho_name'                   => ['required'],
			'address1'                    => ['required'],
			'address2'                    => ['required'],
			'city'                        => ['required'],
			'state'                        => ['required', 'integer', 'exists:state_master,state_id'],
			'country'                    => ['required', 'integer', 'exists:country_master,country_id'],
			'zipcode'                    => ['required', 'numeric', 'min:6'],
			'phone_office'                => ['required'],
			'fax'                        => ['nullable'],
			'company_email'                => ['required', 'email'],
			'company_mobile'            => ['required','numeric','min:10'],
			'gst_no'                    => ['nullable','max:15','min:10'],
			'pan'                        => ['nullable','max:10','min:10'],
			'cin_no'                    => ['nullable'],
			'is_active'                    => ['nullable', 'boolean'],
			'type '                        => ['nullable', 'boolean'],
			'certificate_logo'            => ['nullable', 'file', 'size:1024', 'mimes:png,jpg'],
			// User Details
			'username'                  => ['required','unique:company_user,username,'.$this->users_companyuserid.",companyuserid"],
			'password'                  => ['required_without:company_id'],
			'confirm_password'          => ['required_without:company_id'],
			'admin_email'               => ['required', 'email'],
			'firstname'                 => ['required'],
			'lastname'                  => ['required'],
			'mobile'                    => ['required','numeric' ,'min:10'],
			'user_type'                 => ['required','exists:company_groupmaster,group_id'],
			'is_active'                 => ['nullable', 'boolean'],
			'is_default'                => ['nullable', 'boolean']
		];
	}
    // 'unique:company_user,username,',$this->users_companyuserid.',companyuserid'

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
