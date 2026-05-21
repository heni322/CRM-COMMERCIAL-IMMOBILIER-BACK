<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class StoreDClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return
            [
                'name' => 'required|string',
                'email' => [
                    'nullable',
                    'email',
                ],
                'contact' => 'nullable|string',
                'address' => 'nullable|string',
                'city' => 'nullable|string',
                'zip_code' => 'nullable|integer',
                "files.*" => 'nullable|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,image/jpeg,image/png,image/gif',
                'p_client_category_id' => 'required|exists:p_client_categories,id',
                'p_client_type_id' => 'nullable|exists:p_client_types,id',
                'p_client_type_people_id' => 'nullable|exists:p_client_type_people,id',
                'identifier_number' => [
                    'nullable',
                    'string',
                    'required_if:p_client_type_people_id,2',
                ],
                'identifier_date' => 'nullable|date',
                'contact_number' => [
                    'nullable',
                    'string',
                    'regex:/^\+?[0-9]{8,14}$/',
                    Rule::unique('d_clients', 'phone_number_1'),
                    Rule::unique('d_clients', 'phone_number_2'),
                ],
                'phone_number_1' => [
                    'required',
                    'string',
                    'regex:/^\+?[0-9]{8,14}$/',
                    Rule::unique('d_clients', 'phone_number_1'),
                    Rule::unique('d_clients', 'phone_number_2'),
                ],
                'phone_number_2' => [
                    'nullable',
                    'string',
                    'regex:/^\+?[0-9]{8,14}$/',
                    Rule::unique('d_clients', 'phone_number_1'),
                    Rule::unique('d_clients', 'phone_number_2'),
                ],
                'commercial_id' => 'nullable|exists:users,id',
            ];
    }

    /**
     * Get the custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'identifier_number.required_if' => __('validation.custom.required_if_custom'),
        ];
    }
}
