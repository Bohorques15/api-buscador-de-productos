<?php

namespace App\Http\Requests\Api\Auth;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\FormRequestApi;
class LoginRequest extends FormRequestApi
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
            'email'    => 'required|email',
            'password' => ['required'],

        ];

    }//end rules()


    public function messages()
    {
        return [
            'email.required'    => 'Ingrese su correo electrónico',
            'email.email'       => 'El correo electrónico es inválido',
            'password.required' => 'Ingrese su contraseña',
            'password.min'      => 'La contraseña debe tener más de 8 caracteres',
            'password.max'      => 'La contraseña no debe ser mayor a 16 caracteres',
        ];

    }//end messages()


}//end class
