<?php

namespace App\Http\Requests;

use App\Http\Requests\UpdateUserRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDClientRequest extends FormRequest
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
                'zip_code' => 'nullable|integer|max:999999',
                'p_client_category_id' => 'nullable|exists:p_client_categories,id',
                'p_client_type_id' => 'nullable|exists:p_client_types,id',
                "files.*" => 'nullable|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,image/jpeg,image/png,image/gif',
                'phone_number_1' => [
                    'required',
                    'string',
                    'regex:/^\+?[0-9]{8,14}$/',
                    Rule::unique('d_clients', 'phone_number_1')->ignore($this->segment(2)),
                    Rule::unique('d_clients', 'phone_number_2')->ignore($this->segment(2))
                ],
                'phone_number_2' => [
                    'nullable',
                    'string',
                    'regex:/^\+?[0-9]{8,14}$/',
                    Rule::unique('d_clients', 'phone_number_1')->ignore($this->segment(2)),
                    Rule::unique('d_clients', 'phone_number_2')->ignore($this->segment(2))
                ],
                'p_client_type_people_id' => 'nullable|exists:p_client_type_people,id',
                'identifier_number' => 'nullable|string',
                'identifier_date' => 'nullable|date',
                'contact_number' => [
                    'nullable',
                    'string',
                    'regex:/^\+?[0-9]{8,14}$/',
                ],
                'commercial_id' => 'nullable|exists:users,id',
            ];
    }
}
