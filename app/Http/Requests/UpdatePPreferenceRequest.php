<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePPreferenceRequest extends FormRequest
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
            'pagination' => 'required|integer',
            'smtp' => 'nullable|string',
            'warning_notification' => 'required|integer',
            'tva' => 'required|integer',
            'devise' => 'required|string',
            'sigle_devise' => 'required|string',
            'round' => 'required|integer',
        ];
    }
}
