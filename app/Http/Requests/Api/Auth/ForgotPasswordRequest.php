<?php

namespace App\Http\Requests\Api\Auth;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\FormRequestApi;
class ForgotPasswordRequest extends FormRequestApi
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
            'email'    => 'required|email|exists:users',

        ];

    }//end rules()


    public function messages()
    {
        return [
            'email.required'    => 'Ingrese su correo electrónico',
            'email.email'       => 'El correo electrónico es inválido',
            'email.exists'       => 'El correo electrónico no existe',
        ];

    }//end messages()


}//end class
