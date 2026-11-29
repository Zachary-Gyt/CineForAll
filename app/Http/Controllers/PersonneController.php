<?php

namespace App\Http\Controllers;

use App\DAO\Personne_DAO;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersonneController extends Controller
{
    public function __construct(private Personne_DAO $personneDao) {}

    /** UC02 : liste des personnes (VIS-PER) */
    public function index(Request $request): View
    {
        $filtres = $request->validate([
            'q'      => ['nullable', 'string', 'max:100'],
            'metier' => ['nullable', 'in:acteur,realisateur'],
        ]);

        return view('personnes.index', [
            'personnes' => $this->personneDao->rechercher($filtres),
            'filtres'   => $filtres,
            'filtre'    => array_filter($filtres) !== [],
        ]);
    }

    /** UC02 : fiche acteur / réalisateur */
    public function show(int $id): View
    {
        return view('personnes.show', [
            'personne' => $this->personneDao->trouver($id) ?? abort(404),
        ]);
    }
}
