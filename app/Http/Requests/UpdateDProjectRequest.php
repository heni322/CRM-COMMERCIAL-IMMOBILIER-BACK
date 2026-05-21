<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDProjectRequest extends FormRequest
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
        return [
            "entitled" => 'required|string',
            "floors_number" => 'nullable|integer',
            "description" => 'nullable|string',
            "city" => 'required|string',
            "zip_code" => 'required|integer',
            "address" => 'required|string',
            "files.*" => 'nullable|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,image/jpeg,image/png,image/gif',
            "lotiss_fees" => 'nullable|numeric',
            "trustee_fees" => 'nullable|numeric',
            "folder_fees" => 'nullable|numeric',
            "lawyer_fees" => 'nullable|numeric',
            "others_fees" => 'nullable|numeric',
            "tf_number" => 'nullable|string',
        ];
    }
}
