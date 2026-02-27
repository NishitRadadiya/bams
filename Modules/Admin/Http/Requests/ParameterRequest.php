<?php

namespace Modules\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ParameterRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'para_parent_id'    => 'nullable',
            'para_value'        => 'required',
            'para_sort_order'   => 'required|numeric',
            'para_desc'         => 'required',
            'para_tech_desc'    => 'required',
            'status'            => 'required'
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
