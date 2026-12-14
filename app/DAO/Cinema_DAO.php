<?php

namespace App\DAO;

use App\Models\Cinema;

class Cinema_DAO
{
    /** Fiche cinéma : sa ville, sa région et son nombre de salles */
    public function trouver(int $idCin): ?Cinema
    {
        return Cinema::with('ville.region')->withCount('salles')->find($idCin);
    }
}
