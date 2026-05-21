<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDDocumentEcheanceRequest extends FormRequest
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
            'payment_lines.*.p_type_echeance_id' => 'required|exists:p_type_echeances,id',
            'payment_lines.*.amount' => 'nullable|numeric',
            'payment_lines.*.date_echeance' => 'required|date',
            'payment_lines.*.percentage' => 'required|numeric',
            'payment_lines.*.pre_contract' => 'nullable|integer',
            'payment_lines.*.bank' => 'nullable|string',
            'payment_lines.*.reference' => 'nullable|string',
        ];
    }
}
