<?php

namespace Modules\Admin\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CompanyBranchRequest extends FormRequest
{
	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules()
	{
		return [
			'company_id'                => ['required', 'exists:company_master,id'],
			'is_head_qtr'               => ['nullable', 'boolean'],
			'ho_name'                   => ['required'],
			'address1'                  => ['required'],
			'address2'                  => ['required'],
			'city'                      => ['required'],
			'state'                     => ['required'],
			'country'                   => ['required'],
			'zipcode'                   => ['required', 'max:6', 'min:6'],
			'phone_office'              => ['required'],
			'fax'                       => ['nullable'],
			'mobile'                    => ['required', 'max:10', 'min:10'],
			'gst_no'                    => ['nullable', 'max:15', 'min:10'],
			'pan'                       => ['nullable', 'max:10', 'min:10'],
			'cin_no'                    => ['nullable'],
			'is_active'                 => ['nullable', 'boolean'],
			'type '                     => ['nullable', 'boolean'],
			'certificate_logo'          => ['nullable', 'file', 'size:1024', 'mimes:png,jpg'],
		];
	}

	public function attributes()
	{
		return [
			'is_head_qtr'   => 'is Head Quiter',
			'ho_name'       => 'Head Officer Name',
			'address1'      => 'Address Line 1',
			'address2'      => 'Address Line 2',
			'gst_no'        => 'GST No.',
			'pan'           => 'PAN No.',
			'cin_no'        => 'CIN No.'
		];
	}

    protected  function failedValidation(Validator $validator)
    {
        $device = Request::header('x-device-type');
        if(in_array($device,['ANDROID','IOS'])) {
            $errors = (new ValidationException($validator))->errors();
            foreach ($errors as $e) {
                throw new HttpResponseException(response()->json([ 'code' => VALIDATION_ERROR, 'msg' => $e[0], "data" => [] ], VALIDATION_ERROR));
            }
        }
        else{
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
