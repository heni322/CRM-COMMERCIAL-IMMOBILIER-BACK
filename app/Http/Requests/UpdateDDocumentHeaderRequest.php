<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDDocumentHeaderRequest extends FormRequest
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
        // dd($this->all());
        $step = getStep($this->step)?->step;
        $general = ($step == 0) ? 'required' : 'nullable';
        $updateLines = ($step == 1 or $step == 2) ? 'required' : 'nullable';
        $skeleton = ($step == 3) ? 'required' : 'nullable';
        // $validationClient = ($step == 3) ? 'required' : 'nullable';
        return [
            'project_ids' => $general.'|array',
            // 'num_piece' => [$general, 'string'],
            'd_client_id' => $general.'|exists:d_clients,id',
            'document_parent_id' => 'nullable|exists:d_document_headers,id',
            'commercial_id' => 'nullable|exists:users,id',
            'date_document' =>  $general.'|date',
            'date_desistement' =>  'nullable|date',
            'file_path' => 'nullable|string',
            'comment' => 'nullable|string',
            'object' => 'nullable|string',
            'client_contact' => 'nullable|string',
            'date_echeance' => 'nullable|date',
            'nature' =>  $general.'|exists:p_natures,nature',
            'document_lines' => $updateLines.'|array',
            'step' => 'required|integer',
            'document_lines.*.d_property_id' => $updateLines.'|exists:d_properties,id',
            'document_lines.*.designation_article' => 'nullable|string',
            'document_lines.*.qte' => 'nullable|numeric',
            'document_lines.*.price_unitaire_HT' => $updateLines.'|numeric',
            'document_lines.*.discount' => 'nullable|numeric',
            'document_lines.*.price_unitaire_HTNet' => $updateLines.'|numeric',
            'document_lines.*.amount_TVA' => $updateLines.'|numeric',
            'document_lines.*.price_unitaire_TTC' => $updateLines.'|numeric',
            'document_lines.*.amount_HT' => 'nullable|numeric',
            'document_lines.*.amount_HTNet' => 'nullable|numeric',
            'document_lines.*.amount_TTC' => 'nullable|numeric',
            'document_lines.*.comment' => 'nullable|string',
            'document_lines.*.lotiss_fees' => 'nullable|numeric',
            'document_lines.*.trustee_fees' => 'nullable|numeric',
            'document_lines.*.folder_fees' => 'nullable|numeric',
            'document_lines.*.lawyer_fees' => 'nullable|numeric',
            'document_lines.*.others_fees' => 'nullable|numeric',
            'document_lines.*.cpf' => 'nullable|numeric',
            'document_lines.*.project_name' => 'nullable|string',
            'document_lines.*.reference_property' => 'nullable|string',
            'document_lines.*.entitled_property' => 'nullable|string',
            'document_lines.*.registration_fees' => 'nullable|numeric',
            'document_lines.*.registration_fees_compl' => 'nullable|numeric',
            'skeleton' => $skeleton . '|array',
            ];
    }
    public function messages()
    {
        return [
            'document_lines.*.amount_TVA.required' => 'Le montant de TVA est obligatoire.',
            'document_lines.*.price_unitaire_HT.required' => 'Le prix unitaire est obligatoire.',
            'document_lines.*.price_unitaire_HTNet.required' => 'Le prix unitaire NET  est obligatoire.',
            'document_lines.*.price_unitaire_TTC.required' => 'Le prix unitaire TTC  est obligatoire.',
            'd_property_id.required' => 'Le champ bien est obligatoire.',
            'skeleton.required' => 'Sequlette de document est obligatoire.',
        ];
    }

}
