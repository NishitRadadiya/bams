<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Redirect;

class VendorUserLoginRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'username'  => ['required'],
            'password'  => ['required']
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
