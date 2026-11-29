<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Cinémas (fictifs), leurs salles et le plan de sièges de chaque salle.
 */
class CinemaSeeder extends Seeder
{
    // Taille d'une salle selon son numéro : [nombre de rangées, sièges par rangée]
    private const TAILLES = [
        1 => [12, 18],
        2 => [10, 14],
        3 => [8, 12],
        4 => [6, 10],
    ];

    public function run(): void
    {
        $idVil = DB::table('ville')->pluck('idVil', 'cpoVil')->all();

        // [nom, adresse, code postal de la ville, nombre de salles]
        $cinemas = [
            ['Ciné Presqu\'île',  '12 rue de la République', '69001', 4],
            ['Écran Confluence',  '5 cours Charlemagne',     '69001', 3],
            ['Ciné Gratte-Ciel',  '20 avenue Henri Barbusse', '69100', 2],
            ['Ciné Bastille',     '8 place Grenette',        '38000', 3],
            ['Ciné Furan',        '15 rue de la Résistance', '42000', 2],
            ['Ciné du Lac',       '3 rue Royale',            '74000', 2],
            ['Ciné Volcans',      '10 place de Jaude',       '63000', 3],
            ['Ciné Seine',        '40 rue de Rivoli',        '75001', 3],
        ];

        foreach ($cinemas as [$nom, $adresse, $cp, $nbSalles]) {
            $idCin = DB::table('cinema')->insertGetId([
                'nomCin' => $nom,
                'adrCin' => $adresse,
                'idVil'  => $idVil[$cp],
            ], 'idCin');

            for ($num = 1; $num <= $nbSalles; $num++) {
                $idSal = DB::table('salle')->insertGetId([
                    'numSal' => $num,
                    'idCin'  => $idCin,
                ], 'idSal');

                DB::table('siege')->insert($this->planDeSalle($idSal, ...self::TAILLES[$num]));
            }
        }
    }

    /**
     * Génère les sièges d'une salle.
     * absSie / ordSie = position sur la grille du plan ; une colonne vide = une allée.
     *  - 14 sièges ou plus par rangée : deux allées (blocs 4 | centre | 4)
     *  - moins : une allée centrale
     * Rangée A : les 2 premières places sont PMR.
     * Salle 1 : le siège C7 est hors service (actSie = 0).
     */
    private function planDeSalle(int $idSal, int $nbRangees, int $parRangee): array
    {
        $sieges = [];
        for ($r = 0; $r < $nbRangees; $r++) {
            $rangee = chr(ord('A') + $r);
            for ($n = 1; $n <= $parRangee; $n++) {
                if ($parRangee >= 14) {
                    $col = $n + ($n > 4 ? 1 : 0) + ($n > $parRangee - 4 ? 1 : 0);
                } else {
                    $col = $n + ($n > intdiv($parRangee, 2) ? 1 : 0);
                }
                $sieges[] = [
                    'ranSie' => $rangee,
                    'numSie' => $n,
                    'absSie' => $col,
                    'ordSie' => $r + 1,
                    'typSie' => ($rangee === 'A' && $n <= 2) ? 'pmr' : 'standard',
                    'actSie' => !($parRangee === 18 && $rangee === 'C' && $n === 7),
                    'idSal'  => $idSal,
                ];
            }
        }

        return $sieges;
    }
}
