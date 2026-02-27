<?php

namespace Modules\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminUserRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'company_id'            => ['required', 'integer', 'exists:company_master,id'],
            'username'              => ['required'],
            'password'              => ['required'],
            'admin_email'           => ['required', 'email'],
            'firstname'             => ['required'],
            'lastname'              => ['required'],
            'mobile'                => ['required', 'numeric', 'min:10'],
            'user_type'             => ['required'],
            'is_active'             => ['nullable', 'boolean'],
            'is_default'            => ['nullable', 'boolean']
        ];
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
