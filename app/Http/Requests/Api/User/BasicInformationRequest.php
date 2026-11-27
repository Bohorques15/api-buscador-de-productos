<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\FormRequestApi;
use App\Models\User;
use Illuminate\Validation\Rule;

class BasicInformationRequest extends FormRequestApi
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
        if ($this->has('profile_file')) {
            return [
                "profile_file" => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            ];
        } else {
            return [
                "first_name" => 'required|string',
                "last_name" => 'required|string',
                "gender" => 'required|string',
                "email" => ['string', 'email', Rule::unique(User::class)->ignore(\Auth::user()->id)],
            ];
        }
    } //end rules()


    public function messages()
    {
        return [
            "email.required" => 'Correo Electrónico es un campo requerido',
            "email.string" => 'Correo Electrónico debe ser tipo string',
            "email.email" => 'Correo Electrónico no cumple con el formato',
            "email.unique" => 'Correo Electrónico no disponible, ya ha sido registrado.',
            "phone.digits" => 'Teléfono deben ser 10 digitos.',
            "phone.numeric" => 'Teléfono debe ser numérico.',
            "phone.required" => 'Teléfono es un campo requerido.',
            "first_name.required" => 'Primer Nombre es un campo requerido',
            "last_name.required" => 'Apellido Paterno es un campo requerido',
            "second_last_name.required" => 'Apellido Materno es un campo requerido',
        ];
    } //end messages()


} //end class
