<?php

namespace App\DAO;

use App\Models\Seance;
use App\Models\Ville;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Seance_DAO
{
    public function __construct(private Siege_DAO $siegeDao) {}

    /** Séance avec tout ce qu'affiche le récapitulatif de la réservation */
    public function trouver(int $idSea): ?Seance
    {
        return Seance::with(['film', 'salle.cinema.ville'])->find($idSea);
    }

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

    /** UC03 : séances d'un cinéma pour un jour donné, encore à venir, triées par heure */
    public function pourCinema(int $idCin, Carbon $jour): Collection
    {
        return Seance::with(['film', 'salle'])
            ->whereHas('salle', fn ($q) => $q->where('idCin', $idCin))
            ->whereDate('datSea', $jour)
            ->where('datSea', '>=', now())
            ->orderBy('datSea')
            ->get();
    }

    /**
     * CFA-RES-003 : ajoute à chaque séance son nombre de places libres (places_libres)
     * = sièges actifs de la salle – sièges occupés par une réservation Confirmée.
     * Deux requêtes pour toute la liste, au lieu de deux par séance.
     */
    public function completerPlacesLibres(Collection $seances): Collection
    {
        if ($seances->isEmpty()) {
            return $seances;
        }
        $actifs = $this->siegeDao->nbActifsParSalle($seances->pluck('idSal')->unique()->all());
        $occupes = $this->siegeDao->nbOccupesParSeance($seances->pluck('idSea')->all());

        return $seances->each(function ($s) use ($actifs, $occupes) {
            $s->places_libres = ($actifs[$s->idSal] ?? 0) - ($occupes[$s->idSea] ?? 0);
        });
    }
}
