<?php


namespace Modules\Company\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Admin\Entities\CompanyUser;

class CompanyUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'first_name'        => ['required'],
            'last_name'         => ['required'],
            'hrms_code'         => ['required'],
            'mobile'            => ['required'],
            'address'           => ['required'],
            'country_id'        => ['required'],
            'state_id'          => ['required'],
            'city_id'           => ['required'],
            'zipcode'           => ['required'],
            'status'            => ['required'],
            'department'        => ['required'],
            'designation'       => ['required'],
            'profile_photo'     => ['mimes:png,jpg,jpeg'],
            'username'          => ['required'],
            'email'             => ['required']
        ];
    }

    public function withValidator($validator)
	{
		$validator->after(function ($validator) {
            $id 			= (isset($this->id) && !empty($this->id)) ? $this->id : "";
            $username 		= (isset($this->username) && !empty($this->username)) ? $this->username : "";
			$hrms_code 	    = (isset($this->hrms_code) && !empty($this->hrms_code)) ? $this->hrms_code : "";
			$email 		    = (isset($this->email) && !empty($this->email)) ? $this->email : "";
			$first_name 	= (isset($this->first_name) && !empty($this->first_name)) ? $this->first_name : "";
			$last_name 		= (isset($this->last_name) && !empty($this->last_name)) ? $this->last_name : "";
			$address 		= (isset($this->address) && !empty($this->address)) ? $this->address : "";
			$country_id 	= (isset($this->country_id) && !empty($this->country_id)) ? $this->country_id : "";
            $password 	    = (isset($this->password) && !empty($this->password)) ? $this->password : "";
			$state_id 		= (isset($this->state_id) && !empty($this->state_id)) ? $this->state_id : "";
			$city_id	    = (isset($this->city_id) && !empty($this->city_id)) ? $this->city_id : 0;
			$zipcode 		= (isset($this->zipcode) && !empty($this->zipcode)) ? $this->zipcode : "";
            $mobile 		= (isset($this->mobile) && !empty($this->mobile)) ? $this->mobile : "";
            $status 		= (isset($this->status) && !empty($this->status)) ? $this->status : "";
            $department 	= (isset($this->department) && !empty($this->department)) ? $this->department : "";
            $designation 	= (isset($this->designation) && !empty($this->designation)) ? $this->designation : "";
			
			if(!empty($id)) {
                $username_count	= CompanyUser::where('companyuserid','!=',$id)->where('username',$username)->count();
                $hrms_code_count 	=  CompanyUser::where('companyuserid','!=',$id)->where('orange_hrms_code',$hrms_code)->count();
                $email_count 	=  CompanyUser::where('companyuserid','!=',$id)->where('email',$email)->count() ;
				$mobile_count	= CompanyUser::where('companyuserid','!=',$id)->where('mobile',$mobile)->count();
			} else if(empty($id)){ 
                $username_count = CompanyUser::where('username',$username)->count();
                $hrms_code_count        = CompanyUser::where('orange_hrms_code',$hrms_code)->count();
                $email_count    = CompanyUser::where('email',$email)->count();
                $mobile_count   = CompanyUser::where('mobile',$mobile)->count();
                if (!preg_match('/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/',
                    $password))
				{
				 	$validator->errors()->add('password', 'Your password must be more than 6 characters long, should contain at-least 1 Uppercase, 1 Lowercase, 1 Numeric and 1 special character.');
				}
            }
            if($hrms_code_count > 0){
				$validator->errors()->add('hrms_code', 'Hrms Code is already exists.');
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
        });
    }
}
