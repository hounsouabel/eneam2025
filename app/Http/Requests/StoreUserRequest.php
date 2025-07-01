<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
            'nom' => ['required', 'string'],
            'prenom' => ['required', 'string'],
            'telephone' => ['required'],
            'sexe' => ['required',],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:1024'],
            /* 'ufr_id' => ['exists:ufrs,id', 'required'], */
            'departement_id' => ['nullable', 'exists:departements,id'],
            'classe_id' => ['exists:classes'],
            'role_id' => ['required', 'array'],
            'role_id.*' => ['exists:roles,id'],
        ];
    }
}
