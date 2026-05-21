<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePStateRequest extends FormRequest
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
            "model" => 'required|string',
            "state" => 'required|integer',
            "status" => 'nullable|integer',
            "description" => 'nullable|string',
            "color" => 'nullable|string',
            "icon" => 'nullable|string',
            "nature" => 'nullable|integer',
            "entitled" => 'required|string'
        ];
    }
}
