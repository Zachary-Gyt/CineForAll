<?php

namespace App\DAO;

use App\Models\Seance;
use App\Models\Siege;

class Reservation_DAO
{
    public function __construct(private Siege_DAO $siegeDao) {}

    /**
     * Les sièges appartiennent à la salle de la séance, sont réservables (actSie)
     * et ne sont pas occupés par une réservation Confirmée (CFA-RES-009).
     */
    public function siegesDisponibles(Seance $seance, array $idSieges): bool
    {
        $valides = Siege::whereIn('idSie', $idSieges)
            ->where('idSal', $seance->idSal)
            ->where('actSie', true)
            ->count();

        return $valides === count($idSieges)
            && array_intersect($idSieges, $this->siegeDao->occupes($seance->idSea)) === [];
    }
}
