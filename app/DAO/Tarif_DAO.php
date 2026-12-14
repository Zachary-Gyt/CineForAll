<?php

namespace App\DAO;

use App\Models\Tarif;

class Tarif_DAO
{
    /** Tarifs Plein et Réduit de l'écran de réservation (B.11) */
    public function pleinEtReduit(): array
    {
        $tarifs = Tarif::whereIn('libTar', [Tarif::PLEIN, Tarif::REDUIT])->get()->keyBy('libTar');

        return [$tarifs[Tarif::PLEIN], $tarifs[Tarif::REDUIT]];
    }

    /**
     * CFA-RES-005 : détail du prix, en centimes, toujours calculé côté serveur.
     * Les places qui ne sont pas au tarif réduit sont au plein tarif.
     */
    public function calculer(int $nbPlaces, int $nbReduit): array
    {
        [$plein, $reduit] = $this->pleinEtReduit();
        $nbPlein = $nbPlaces - $nbReduit;

        return [
            'plein'           => $plein,
            'reduit'          => $reduit,
            'nbPlein'         => $nbPlein,
            'nbReduit'        => $nbReduit,
            'sousTotalPlein'  => $nbPlein * $plein->centimes(),
            'sousTotalReduit' => $nbReduit * $reduit->centimes(),
            'total'           => $nbPlein * $plein->centimes() + $nbReduit * $reduit->centimes(),
        ];
    }
}
