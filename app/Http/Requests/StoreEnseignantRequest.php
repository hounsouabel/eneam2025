<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEnseignantRequest extends FormRequest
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
            'nom' => ['required', 'max:191', 'string'],
            'prenom' => ['required', 'max:191', 'string'],
            'adresse' => ['required', 'max:191', 'string'],
            'telephone' => ['required', 'max:191', 'string'],
            'civilite' => ['required', 'max:191', 'string'],
            'npi' => ['required', 'max:191', 'string', 'unique:users,npi'],
            'banque_id' => ['required', 'integer', 'exists:banques,id'],
            'compte' => ['required', 'max:191', 'string'],
            'ifu' => ['required', 'string', 'unique:users,ifu'],
            'nationalite' => ['required', 'max:191', 'string'],
            'sexe' => ['required', 'max:191', 'string'],
            'email' => ['required', 'max:191', 'string', 'email', 'unique:users,email'],
            'profession' => ['required', 'max:191', 'string'],
            'date_naissance' => ['required', 'date_format:d/m/Y', 'before:today'],
            'slug' => ['max:191', 'string'],
            'lieu_naissance' => ['required', 'max:191', 'string'],
            'structure_origine' => ['required', 'max:191', 'string'],
            'corps_cames' => ['max:191', 'string'],
            'annee_inscription_cames' => ['required', 'digits:4', 'integer', 'lt:' . now()->year],
            'premiere_annee_collaboration' => ['required', 'digits:4', 'integer', 'lte:' . date('Y')],
            'corps_fonction_publique' => ['required', 'max:191', 'string'],
            'grade_id' => ['required'],
            'status_id' => ['required'],
            'indice' => ['required', 'max:191', 'string'],
            'nb_enfants' => ['required', 'integer'],
            'poste_administratif' => ['max:191', 'string'],
            'date_prise_service' => ['date_format:d/m/Y', 'before:today'],
            'diplome_recrutement' => ['max:191', 'string'],
            'specialite_diplome_recrutement' => ['required', 'max:191', 'string'],
            'diplome_actuel' => ['required', 'max:191', 'string'],
            'specialite_diplome_actuel' => ['required', 'max:191', 'string'],
            /* 'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required'], */
            'ufr_id' => 'nullable|exists:ufrs,id',
            'departement_id' => 'nullable|exists:departements,id',
        ];

    }
}
