<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Règles du formulaire d'inscription (UC04).
 * En cas d'erreur, Laravel revient sur le formulaire avec les messages sous chaque champ
 * et les saisies conservées, sauf les mots de passe (exception 3a/3b/3c du cas d'utilisation).
 */
class InscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'prenom'   => ['required', 'string', 'max:100'],
            'nom'      => ['required', 'string', 'max:100'],
            // CFA-UTI-001 : e-mail au bon format et unique
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            // CFA-UTI-002 : au moins 8 caractères avec une lettre et un chiffre, confirmé
            'password' => ['required', 'string', 'min:8', 'regex:/[A-Za-z]/', 'regex:/[0-9]/', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        $mdp = 'Au moins 8 caractères, avec une lettre et un chiffre.';

        return [
            'prenom.required'    => 'Indique ton prénom.',
            'prenom.max'         => 'Ton prénom est trop long (100 caractères maximum).',
            'nom.required'       => 'Indique ton nom.',
            'nom.max'            => 'Ton nom est trop long (100 caractères maximum).',
            'email.required'     => 'Indique ton adresse e-mail.',
            'email.email'        => 'Cette adresse e-mail n\'est pas valide.',
            'email.max'          => 'Cette adresse e-mail est trop longue.',
            'email.unique'       => 'Un compte existe déjà avec cette adresse e-mail.',
            'password.required'  => 'Choisis un mot de passe.',
            'password.min'       => $mdp,
            'password.regex'     => $mdp,
            'password.confirmed' => 'Les deux mots de passe ne sont pas identiques.',
        ];
    }

    /** Nettoie les saisies avant validation : espaces en trop, e-mail en minuscules */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'prenom' => trim((string) $this->input('prenom')),
            'nom'    => trim((string) $this->input('nom')),
            'email'  => mb_strtolower(trim((string) $this->input('email'))),
        ]);
    }
}
