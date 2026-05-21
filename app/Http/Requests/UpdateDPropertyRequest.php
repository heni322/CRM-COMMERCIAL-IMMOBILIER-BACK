<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDPropertyRequest extends FormRequest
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
            "description" => 'nullable|string',
            "d_project_id" => 'required|exists:d_projects,id',
            "d_bloc_id" => 'nullable|exists:d_blocs,id',
            "p_usage_type_id" => 'nullable|exists:p_usage_types,id',
            "p_property_type_id" => 'required|exists:p_property_types,id',
            "surface" => 'required|string',
            "covered_surface" => 'nullable|string',
            "selling_price" => 'required|numeric',
            "m_price" => 'nullable|numeric',
            "floor" => 'required|nullable',
            "piece_number" => 'nullable|string',
            // "number" => 'required|integer',
            "files.*" => 'nullable|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,image/jpeg,image/png,image/gif'
        ];
    }
}
