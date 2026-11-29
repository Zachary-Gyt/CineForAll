<?php

namespace App\DAO;

use App\Models\Film;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * DAO des films : toutes les requêtes sur FILM passent par ici,
 * les contrôleurs n'écrivent jamais de requête eux-mêmes.
 */
class Film_DAO
{
    public const PAR_PAGE = 12;   // CFA-CAT-003

    /** CFA-CAT-001 : à l'affiche = au moins une séance dans les 7 prochains jours */
    private function filtreALAffiche(Builder $requete): Builder
    {
        return $requete->whereHas('seances', fn ($s) => $s->whereBetween('datSea', [now(), now()->addDays(7)]));
    }

    /** Films à l'affiche, les plus récents d'abord */
    public function aLAffiche(?int $limite = null): Collection
    {
        return $this->filtreALAffiche(Film::with('genres'))
            ->orderByDesc('datFil')
            ->when($limite, fn ($q) => $q->limit($limite))
            ->get();
    }

    /** Les 5 films les mieux notés (CFA-NOT-003 : moyenne puis nombre d'avis) */
    public function mieuxNotes(int $limite = 5): Collection
    {
        return Film::withAvg('notes as moyenne', 'valNot')
            ->withCount('notes as nb_avis')
            ->whereHas('notes')
            ->orderByDesc('moyenne')
            ->orderByDesc('nb_avis')
            ->limit($limite)
            ->get();
    }

    /** Films dont la date de sortie est après aujourd'hui */
    public function prochainesSorties(): Collection
    {
        return Film::with('genres')
            ->whereDate('datFil', '>', today())
            ->orderBy('datFil')
            ->get();
    }

    /**
     * Catalogue filtré et paginé (CFA-CAT-003).
     * $filtres : q (titre), genre (idGen), annee, affiche (1), tri ('titre' ou vide = plus récents)
     */
    public function rechercher(array $filtres): LengthAwarePaginator
    {
        $requete = Film::with('genres')
            ->when($filtres['q'] ?? null, fn ($q, $titre) => $q->where('titFil', 'like', '%' . $titre . '%'))
            ->when($filtres['genre'] ?? null, fn ($q, $idGen) => $q->whereHas('genres', fn ($g) => $g->where('genre.idGen', $idGen)))
            ->when($filtres['annee'] ?? null, fn ($q, $annee) => $q->whereYear('datFil', $annee));

        if (!empty($filtres['affiche'])) {
            $this->filtreALAffiche($requete);
        }

        if (($filtres['tri'] ?? '') === 'titre') {
            $requete->orderBy('titFil');
        } else {
            $requete->orderByDesc('datFil')->orderBy('titFil');
        }

        return $requete->paginate(self::PAR_PAGE)->withQueryString();
    }

    /** Années de sortie présentes au catalogue, pour le filtre */
    public function annees(): Collection
    {
        return Film::whereNotNull('datFil')
            ->pluck('datFil')
            ->map(fn ($date) => $date->year)
            ->unique()
            ->sortDesc()
            ->values();
    }

    /** Un film avec tout ce que la fiche affiche, ou null s'il n'existe pas */
    public function trouver(int $idFil): ?Film
    {
        return Film::with(['genres', 'realisateurs', 'acteurs'])
            ->withAvg('notes as moyenne', 'valNot')
            ->withCount('notes as nb_avis')
            ->find($idFil);
    }
}
