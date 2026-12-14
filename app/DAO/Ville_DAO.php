<?php

namespace App\DAO;

use App\Models\Ville;
use Illuminate\Support\Collection;

class Ville_DAO
{
    /**
     * UC03 : villes d'une région qui ont au moins un cinéma, avec leurs cinémas,
     * groupées par département (code => ['nom' => …, 'villes' => …]), triées par code.
     */
    public function parDepartementPourRegion(int $idReg): Collection
    {
        return Ville::where('idReg', $idReg)
            ->has('cinemas')
            ->with(['cinemas' => fn ($q) => $q->withCount('salles')->orderBy('nomCin')])
            ->orderBy('nomVil')
            ->get()
            ->groupBy(fn (Ville $v) => $v->codeDepartement())
            ->sortKeys()
            ->map(fn ($villes) => ['nom' => $villes->first()->nomDepartement(), 'villes' => $villes]);
    }
}
