<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDPropertyPriceRequest extends FormRequest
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
            "entitled" => 'nullable|string',
            "selling_price" => 'required|numeric',
            "various_price" => 'nullable|numeric',
            "p_client_category_id" => 'required|exists:p_client_categories,id',
            "d_property_id" => 'required|exists:d_properties,id',
        ];
    }
}
