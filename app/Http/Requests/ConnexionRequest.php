<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Règles du formulaire de connexion (UC05). */
class ConnexionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'    => 'Indique ton adresse e-mail.',
            'email.email'       => 'Cette adresse e-mail n\'est pas valide.',
            'password.required' => 'Indique ton mot de passe.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => mb_strtolower(trim((string) $this->input('email')))]);
    }
}
