<?php

namespace App\Http\Requests\Api\Auth\SignUp;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\FormRequestApi;
class VerifyEmailToSignUpRequest extends FormRequestApi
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
            'email'    => 'required|email|unique:users',

        ];

    }//end rules()


    public function messages()
    {
        return [
            'email.required'    => 'Ingrese su correo electrónico',
            'email.email'       => 'El correo electrónico es inválido',
            'email.unique'       => 'El correo electrónico ya ha sido registrado',
        ];

    }//end messages()


}//end class
