<?php

namespace App\Http\Requests\Api\Auth;

use App\Http\Requests\FormRequestApi;
use Illuminate\Contracts\Encryption\DecryptException;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Foundation\Http\FormRequest;

class PasswordResetRequest extends FormRequestApi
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
            'password' => 'required|min:8|confirmed',
            'token' => 'required|exists:validation_code,token',
            'code' => 'required|exists:validation_code,code|digits:4',

        ];

    }//end rules()




    public function messages()
    {
        return [
            'password_confirmation.required' => 'Confirmación de Contraseña Requerida',
            'password.required' => 'Contraseña Requerida',
            'password.confirmed' => 'Contraseña no coincide',
            'token.required' => 'Token Requerido',
            'code.required' => 'Código Requerido',
            'token.exists' => 'Token Inválido',
            'code.exists' => 'Código Inválido',
            'code.digits' => 'Código debe tener 4 dígitos',
        ];

    }//end messages()


}//end class
