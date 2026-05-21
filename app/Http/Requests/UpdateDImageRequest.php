<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDImageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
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
            'imageable_type' => 'required|in:project,properties',
            'imageable_id' => [
                'required',
                // Rule::exists('projects', 'id')->when(
                //     'imageable_type',
                //     'project'
                // ),
                // Rule::exists('properties', 'id')->when(
                //     'imageable_type',
                //     'properties'
                // ),
            ],
        ];
    }
}
