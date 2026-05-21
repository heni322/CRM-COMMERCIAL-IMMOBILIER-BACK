<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDOpointmentRequest extends FormRequest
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
            'entitled' => 'required|string',
            'description' => 'nullable|string',
            'p_appointment_type_id' => 'required|exists:p_appointment_types,id',
            'd_client_id' => 'required|exists:d_clients,id',
            'd_document_header_id' => 'nullable|exists:d_document_headers,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'background_color' => 'nullable|string',
            'list_properties' => 'nullable|array'
        ];
    }
}
