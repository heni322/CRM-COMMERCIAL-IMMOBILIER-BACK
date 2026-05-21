<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDDocumentRequest extends FormRequest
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
            'name' => 'required|string',
            'path' => 'required|file|mimes:pdf',
            'documentable_type' => 'required|in:project,properties',
            'documentable_id' => [
                'required',
                Rule::exists('projects', 'id')->when(
                    'documentable_type',
                    'project'
                ),
                Rule::exists('properties', 'id')->when(
                    'documentable_type',
                    'properties'
                ),
            ],
        ];
    }
}
