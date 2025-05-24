<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProgrammationUpdateRequest extends FormRequest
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
            'cours' => 'required|exists:programmations,id',
            'enseignants' => 'array',
            'enseignants.*' => 'nullable|exists:enseignants,id',
            'date_debut.*' => 'nullable|date_format:d/m/Y',
            'date_fin.*' => 'nullable|date_format:d/m/Y',
            'heure_debut.*' => 'nullable',
            'heure_fin.*' => 'nullable',
            'composition.*' => 'nullable|date_format:d/m/Y H:i',
            'salle.*' => 'nullable|string',
        ];
    }
}
