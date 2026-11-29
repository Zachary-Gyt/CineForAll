<?php

namespace App\DAO;

use App\Models\Personne;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class Personne_DAO
{
    public const PAR_PAGE = 24;

    /**
     * Liste filtrée et triée par nom (CFA-PER-001).
     * $filtres : q (nom ou prénom), metier ('acteur' ou 'realisateur')
     */
    public function rechercher(array $filtres): LengthAwarePaginator
    {
        return Personne::withCount(['filmsJoues', 'filmsRealises'])
            ->when($filtres['q'] ?? null, function ($q, $texte) {
                $q->where(fn ($w) => $w->where('nomPer', 'like', "%$texte%")->orWhere('prePer', 'like', "%$texte%"));
            })
            ->when(($filtres['metier'] ?? '') === 'acteur', fn ($q) => $q->has('filmsJoues'))
            ->when(($filtres['metier'] ?? '') === 'realisateur', fn ($q) => $q->has('filmsRealises'))
            ->orderBy('nomPer')
            ->orderBy('prePer')
            ->paginate(self::PAR_PAGE)
            ->withQueryString();
    }

    /** Une personne avec sa filmographie (plus récent d'abord), ou null */
    public function trouver(int $idPer): ?Personne
    {
        return Personne::with(['filmsJoues', 'filmsRealises'])
            ->withCount(['filmsJoues', 'filmsRealises'])
            ->find($idPer);
    }
}
