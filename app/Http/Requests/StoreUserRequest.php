<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;


class StoreUserRequest extends FormRequest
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
            'success' => false,
            'message' => 'Vérifier les données saisies',
            'data' => $validator->errors()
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
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                'min:8',
            ],
            'phone_number_1' => [
                'nullable',
                'string',
                'regex:/^\+?[0-9]{8,14}$/',
                Rule::unique('users', 'phone_number_1'),
                Rule::unique('users', 'phone_number_2'),
            ],
            'phone_number_2' => [
                'nullable',
                'string',
                'regex:/^\+?[0-9]{8,14}$/',
                Rule::unique('users', 'phone_number_1'),
                Rule::unique('users', 'phone_number_2'),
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
            'phone_number_1.required' => 'Le champ numéro de téléphone 1 est obligatoire.',
            'phone_number_1.regex' => 'Veuillez entrer un numéro de téléphone valide avec 8-14 chiffres.',
            'phone_number_1.unique' => "Le numéro de téléphone est déjà utilisée.",
            'phone_number_2.regex' => 'Veuillez entrer un numéro de téléphone valide avec 8-14 chiffres.',
            'phone_number_2.unique' => "Le numéro de téléphone 2 est déjà utilisée.",
        ];
    }
}
