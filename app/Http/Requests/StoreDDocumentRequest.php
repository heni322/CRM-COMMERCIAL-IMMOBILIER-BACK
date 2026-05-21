<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDDocumentRequest extends FormRequest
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
            'path' => [
                'required',
                'file',
                'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,image/jpeg,image/png,image/gif',
            ],
            // 'documentable_type' => 'required|in:DProject,DProperty',
            // 'documentable_id' => [
            //     'required',
                // Rule::exists('projects', 'id')->when(
                //     'documentable_type',
                //     'project'
                // ),
                // Rule::exists('properties', 'id')->when(
                //     'documentable_type',
                //     'properties'
                // ),
            // ],
        ];
    }
}
