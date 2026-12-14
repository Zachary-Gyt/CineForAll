<?php

namespace App\Exceptions;

use RuntimeException;

/** Levée par Reservation_DAO::enregistrer() quand la réservation ne peut plus être faite (UC06 8a, 8b) */
class ReservationImpossible extends RuntimeException
{
    public const SIEGES_PRIS = 1;
    public const SEANCE_COMMENCEE = 2;

    public static function siegesPris(): self
    {
        return new self('Un siège choisi vient d\'être réservé par quelqu\'un d\'autre. Choisis d\'autres places.', self::SIEGES_PRIS);
    }

    public static function seanceCommencee(): self
    {
        return new self('Cette séance a commencé : elle n\'est plus réservable.', self::SEANCE_COMMENCEE);
    }

    public function estSiegesPris(): bool
    {
        return $this->getCode() === self::SIEGES_PRIS;
    }
}
