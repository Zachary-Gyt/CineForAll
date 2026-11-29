<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Notes et avis des membres (moyenne sur la fiche film, podium « Mieux notés »).
 * Uniquement sur les films déjà sortis (précondition d'UC08), une note par membre et par film.
 * mt_srand() fixe le hasard : chaque seed produit exactement les mêmes notes.
 */
class NoterSeeder extends Seeder
{
    private const COMMENTAIRES = [
        5 => ['Un chef-d\'œuvre, je le reverrai sans hésiter.', 'Magnifique du début à la fin.', 'Coup de cœur absolu !', 'Mise en scène impressionnante, à voir sur grand écran.'],
        4 => ['Très bon film, quelques longueurs mais on ne s\'ennuie pas.', 'Les acteurs sont excellents.', 'Belle surprise, je recommande.'],
        3 => ['Correct, sans plus.', 'Un bon moment, mais je m\'attendais à mieux.', 'La fin m\'a laissé sur ma faim.'],
        2 => ['Trop long à mon goût.', 'Je n\'ai pas accroché à l\'histoire.'],
        1 => ['Déçu, je ne le conseille pas.'],
    ];

    public function run(): void
    {
        mt_srand(2026);

        $aujourdhui = date('Y-m-d');
        $films = DB::table('film')->where('datFil', '<=', $aujourdhui)->orderBy('idFil')->get()->all();
        $membres = DB::table('users')->where('role', 'client')->orderBy('id')->pluck('id')->all();

        $notes = [];
        foreach ($films as $film) {
            $base = mt_rand(30, 48) / 10;   // « qualité » du film entre 3,0 et 4,8
            foreach ($membres as $idUser) {
                if (mt_rand(1, 100) > 55) {    // environ 55 % des membres notent chaque film
                    continue;
                }
                $valeur = max(1, min(5, (int) round($base + mt_rand(-15, 15) / 10)));
                $commentaire = mt_rand(1, 100) <= 60
                    ? self::COMMENTAIRES[$valeur][mt_rand(0, count(self::COMMENTAIRES[$valeur]) - 1)]
                    : null;

                $notes[] = [
                    'user_id' => $idUser,
                    'idFil'   => $film->idFil,
                    'valNot'  => $valeur,
                    'comNot'  => $commentaire,
                    'datNot'  => date('Y-m-d H:i:s', strtotime('-' . mt_rand(1, 60) . ' days -' . mt_rand(0, 1439) . ' minutes')),
                ];
            }
        }

        foreach (array_chunk($notes, 500) as $lot) {
            DB::table('noter')->insert($lot);
        }
    }
}
