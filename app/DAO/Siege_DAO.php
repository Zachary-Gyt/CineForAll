<?php

namespace App\DAO;

use App\Models\Reservation;
use App\Models\Siege;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Siege_DAO
{
    /** CFA-RES-009 : identifiants des sièges pris par une réservation Confirmée de la séance */
    public function occupes(int $idSea): array
    {
        return DB::table('occupe')
            ->join('reservation', 'reservation.idRes', '=', 'occupe.idRes')
            ->where('reservation.idSea', $idSea)
            ->where('reservation.staRes', Reservation::CONFIRMEE)
            ->pluck('occupe.idSie')
            ->all();
    }

    /** Nombre de sièges actifs de chaque salle (idSal => nombre) */
    public function nbActifsParSalle(array $idSalles): array
    {
        return Siege::whereIn('idSal', $idSalles)->where('actSie', true)
            ->groupBy('idSal')->selectRaw('idSal, COUNT(*) AS nb')
            ->pluck('nb', 'idSal')->all();
    }

    /** Nombre de sièges occupés de chaque séance (idSea => nombre) */
    public function nbOccupesParSeance(array $idSeances): array
    {
        return DB::table('occupe')
            ->join('reservation', 'reservation.idRes', '=', 'occupe.idRes')
            ->whereIn('reservation.idSea', $idSeances)
            ->where('reservation.staRes', Reservation::CONFIRMEE)
            ->groupBy('reservation.idSea')
            ->selectRaw('reservation.idSea AS idSea, COUNT(*) AS nb')
            ->pluck('nb', 'idSea')->all();
    }

    /**
     * Plan de la salle pour l'écran Places : une entrée par rangée,
     * ['lettre' => 'A', 'cases' => [Siege|null, …]] ; null = colonne vide (allée).
     */
    public function planDeSalle(int $idSal): array
    {
        $sieges = Siege::where('idSal', $idSal)->orderBy('ordSie')->orderBy('absSie')->get();
        $nbColonnes = (int) $sieges->max('absSie');

        return $sieges->groupBy('ordSie')
            ->map(function ($rangee) use ($nbColonnes) {
                $parColonne = $rangee->keyBy('absSie');

                return [
                    'lettre' => $rangee->first()->ranSie,
                    'cases'  => array_map(fn ($c) => $parColonne[$c] ?? null, range(1, $nbColonnes)),
                ];
            })
            ->values()
            ->all();
    }

    /** Sièges choisis, dans l'ordre du plan */
    public function trouverPlusieurs(array $idSieges): Collection
    {
        return Siege::whereIn('idSie', $idSieges)->orderBy('ordSie')->orderBy('absSie')->get();
    }
}
