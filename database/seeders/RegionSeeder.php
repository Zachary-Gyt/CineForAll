<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Régions françaises (code INSEE) et villes de démonstration.
 * Seule l'Auvergne-Rhône-Alpes a plusieurs cinémas ; Paris en a un ;
 * Dijon n'en a aucun (pour tester le message « Pas encore de cinéma partenaire »).
 */
class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            ['84', 'Auvergne-Rhône-Alpes'],
            ['27', 'Bourgogne-Franche-Comté'],
            ['53', 'Bretagne'],
            ['24', 'Centre-Val de Loire'],
            ['94', 'Corse'],
            ['44', 'Grand Est'],
            ['32', 'Hauts-de-France'],
            ['11', 'Île-de-France'],
            ['28', 'Normandie'],
            ['75', 'Nouvelle-Aquitaine'],
            ['76', 'Occitanie'],
            ['52', 'Pays de la Loire'],
            ['93', 'Provence-Alpes-Côte d\'Azur'],
            ['01', 'Guadeloupe'],
            ['02', 'Martinique'],
            ['03', 'Guyane'],
            ['04', 'La Réunion'],
            ['06', 'Mayotte'],
        ];

        foreach ($regions as [$code, $nom]) {
            DB::table('region')->insert(['codReg' => $code, 'nomReg' => $nom]);
        }
        $idReg = DB::table('region')->pluck('idReg', 'codReg')->all();

        // [nom, code postal, latitude, longitude, code région]
        $villes = [
            ['Lyon',             '69001', 45.767299, 4.834329, '84'],
            ['Villeurbanne',     '69100', 45.771944, 4.890171, '84'],
            ['Grenoble',         '38000', 45.188529, 5.724524, '84'],
            ['Saint-Étienne',    '42000', 45.439695, 4.387178, '84'],
            ['Annecy',           '74000', 45.899247, 6.129384, '84'],
            ['Chambéry',         '73000', 45.564601, 5.917781, '84'],
            ['Valence',          '26000', 44.933393, 4.892360, '84'],
            ['Clermont-Ferrand', '63000', 45.777222, 3.087025, '84'],
            ['Paris',            '75001', 48.856614, 2.352222, '11'],
            ['Dijon',            '21000', 47.322047, 5.041480, '27'],
        ];

        foreach ($villes as [$nom, $cp, $lat, $lon, $reg]) {
            DB::table('ville')->insert([
                'nomVil' => $nom,
                'cpoVil' => $cp,
                'latVil' => $lat,
                'lonVil' => $lon,
                'idReg'  => $idReg[$reg],
            ]);
        }
    }
}
