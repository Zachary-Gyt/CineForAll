<?php

namespace App\DAO;

use App\Models\Seance;
use App\Models\Ville;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Seance_DAO
{
    /**
     * Séances d'un film pour un jour donné, encore à venir, éventuellement dans une ville.
     * Triées par cinéma puis par heure (CFA-CAT-004).
     */
    public function pourFilm(int $idFil, Carbon $jour, ?int $idVil = null): Collection
    {
        return Seance::with('salle.cinema.ville')
            ->where('idFil', $idFil)
            ->whereDate('datSea', $jour)
            ->where('datSea', '>=', now())
            ->when($idVil, fn ($q, $id) => $q->whereHas('salle.cinema', fn ($c) => $c->where('idVil', $id)))
            ->orderBy('datSea')
            ->get();
    }

    /** Villes où le film passe entre aujourd'hui et $jusquA, pour le filtre de la fiche film */
    public function villesPourFilm(int $idFil, Carbon $jusquA): Collection
    {
        return Ville::whereIn('idVil', function ($q) use ($idFil, $jusquA) {
            $q->select('cinema.idVil')
                ->from('seance')
                ->join('salle', 'salle.idSal', '=', 'seance.idSal')
                ->join('cinema', 'cinema.idCin', '=', 'salle.idCin')
                ->where('seance.idFil', $idFil)
                ->whereBetween('seance.datSea', [now(), $jusquA]);
        })->orderBy('nomVil')->get();
    }
}
