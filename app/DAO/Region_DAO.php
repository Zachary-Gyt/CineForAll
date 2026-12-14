<?php

namespace App\DAO;

use App\Models\Region;
use Illuminate\Support\Collection;

class Region_DAO
{
    /** Régions avec leur nombre de cinémas, métropole puis outre-mer */
    public function avecNombreCinemas(): Collection
    {
        return Region::withCount('cinemas')->orderBy('nomReg')->get();
    }

    public function trouver(int $idReg): ?Region
    {
        return Region::withCount('cinemas')->find($idReg);
    }
}
