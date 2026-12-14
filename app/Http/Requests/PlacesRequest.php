<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/** UC06 étape « Places » : sièges choisis et nombre de places au tarif réduit */
class PlacesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // un visiteur peut choisir ses places ; la connexion est demandée à l'étape suivante
    }

    public function rules(): array
    {
        return [
            'sieges'   => ['required', 'array', 'max:' . config('cineforall.places_max')],   // CFA-RES-004
            'sieges.*' => ['integer', 'distinct'],
            'reduit'   => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'sieges.required' => 'Choisis au moins un siège.',
            'sieges.max'      => config('cineforall.places_max') . ' places maximum par réservation.',
        ];
    }

    /** Pas plus de places au tarif réduit que de sièges choisis */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if (is_array($this->input('sieges')) && (int) $this->input('reduit') > count($this->input('sieges'))) {
                    $validator->errors()->add('reduit', 'Le nombre de places au tarif réduit dépasse le nombre de sièges choisis.');
                }
            },
        ];
    }
}
