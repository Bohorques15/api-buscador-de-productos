<?php

namespace App\Http\Requests\Api\Auth\SignUp;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\FormRequestApi;
class VerifyTokenToSignUpRequest extends FormRequestApi
{


    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;

    }//end authorize()


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'token'    => 'required|exists:validation_code,token',
            'code'    => 'required|exists:validation_code,code|digits:4',

        ];

    }//end rules()


    public function messages()
    {
        return [
            'token.required'    => 'Token Requerido',
            'code.required'    => 'Código Requerido',
            'token.exists'    => 'Token Inválido',
            'code.exists'    => 'Código Inválido',
            'code.digits'    => 'Código debe tener 4 dígitos',
        ];

    }//end messages()


}//end class
