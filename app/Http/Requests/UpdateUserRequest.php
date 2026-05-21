<?php

namespace App\Http\Requests;

use App\Models\DGroupUser;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

use Illuminate\Validation\Rule;
use Password;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * @throws HttpResponseException
     */
    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success'   => false,
            'message' => 'Vérifier les données saisies',
            'data'      => $validator->errors()
        ], 400));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 'required|string',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($this->segment(2)),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
            ],
            'auth' => 'nullable|in:0,1',
            'phone_number_1' => [
                'nullable',
                'string',
                'regex:/^\+?[0-9]{8,14}$/',
                Rule::unique('users', 'phone_number_1')->ignore($this->segment(2)),
                Rule::unique('users', 'phone_number_2')->ignore($this->segment(2))
            ],
            'phone_number_2' => [
                'nullable',
                'string',
                'regex:/^\+?[0-9]{8,14}$/',
                Rule::unique('users', 'phone_number_1')->ignore($this->segment(2)),
                Rule::unique('users', 'phone_number_2')->ignore($this->segment(2))
            ],
            "state" => 'nullable|integer',
            "role" => ['required', 'in:client,commercial,admin'],
            'address' => 'nullable|string',
            'city' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'phone_number_1.required' => 'Le champ numéro de téléphone est obligatoire.',
            'phone_number_1.regex' => 'Veuillez entrer un numéro de téléphone valide avec 8-14 chiffres.',
            'phone_number_1.unique' => "Le numéro de téléphone est déjà utilisée.",
            'phone_number_2.regex' => 'Veuillez entrer un numéro de téléphone valide avec 8-14 chiffres.',
            'phone_number_2.unique' => "Le numéro de téléphone est déjà utilisée.",
        ];
    }
}
