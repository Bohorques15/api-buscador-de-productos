<?php

namespace App\Http\Requests\Api\Auth\SignUp;

use App\Http\Requests\FormRequestApi;
use Illuminate\Contracts\Encryption\DecryptException;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Foundation\Http\FormRequest;

class FinishSignUpRequest extends FormRequestApi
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
            'verificationToken' => 'required|exists:validation_code,id',
            'first_name' => 'required',
            'last_name' => 'required',
            'gender' => 'required',
        ];

    }//end rules()

    protected function prepareForValidation()
    {

        if (isset($this->verificationToken)) {
            try {
                $decrypt = Crypt::decryptString($this->verificationToken);
                $this->merge([
                    'verificationToken' => $decrypt
                ]);
            } catch (DecryptException $e) {
                $validator = $this->getValidatorInstance();
                $validator->errors()->add('verificationToken', 'Token Inválido');
                $this->failedValidation($validator);
            }
        }
    }




    public function messages()
    {
        return [
            'password_confirmation.required' => 'Confirmación de Contraseña Requerida',
            'password.required' => 'Contraseña Requerida',
            'verificationToken.required' => 'Token Requerido',
            'verificationToken.exists' => 'Token Inválido',
            'password.confirmed' => 'Contraseña no coincide',
            'first_name.required' => 'Nombre es Requerido',
            'last_name.required' => 'Apellido es Requerido',
            'gender.required' => 'Género es Requerido',
        ];

    }//end messages()


}//end class
