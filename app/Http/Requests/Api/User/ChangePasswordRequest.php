<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\FormRequestApi;
use App\Modesl\User;


class ChangePasswordRequest extends FormRequestApi
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;

    } //end authorize()


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'password_confirmation' => [
                'required',
            ],
            'newPassword' => [
                'required',
                // 'confirmed',
                'min:8',
                'max:16',
                'same:password_confirmation'
            ],
            'password' => [
                'required',
                'min:8',
                'max:16',
            ]
        ];

    } //end rules()


    public function messages()
    {
        return [

            'newPassword.min' => 'la nueva contraseña debe tener min 8 caracteres',
            'newPassword.max' => 'la nueva contraseña debe tener un max de 16 caracteres',
            'newPassword.same' => 'la nueva contraseña debe ser confirmada',
            'newPassword.required' => 'La nueva contraseña es requerida',
            'password.min' => 'la contraseña actual debe tener min 8 caracteres',
            'password.max' => 'la contraseña actual debe tener un max de 16 caracteres',
            'password.required' => 'La contraseña actual es requerida',
        ];

    } //end messages()


} //end class
