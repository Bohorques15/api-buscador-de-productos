<?php

namespace App\Http\Requests\Api\Favorite;

use App\Http\Requests\FormRequestApi;
use Illuminate\Validation\Rule;

class ToggleFavoriteRequest extends FormRequestApi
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
            "enterprise_id" => 'required|exists:enterprises,id',
        ];
    } //end rules()


    public function messages()
    {
        return [
            "enterprise_id.required" => 'Id de la empresa es un campo requerido',
            "enterprise_id.exists" => 'Empresa no existe',
        ];
    } //end messages()


} //end class
