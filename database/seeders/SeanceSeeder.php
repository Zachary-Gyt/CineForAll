<?php

namespace Database\Seeders;

use DateTimeImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeanceSeeder extends Seeder
{
    // Films programmés (titres de FilmSeeder) ; les 2 sorties du 16/12 entrent seules à leur date.
    private const PROGRAMME = [
        'Le Comte de Monte-Cristo', 'Dune : Deuxième partie', 'L\'Amour ouf', 'Vice-versa 2',
        'Anatomie d\'une chute', 'Oppenheimer', 'Barbie', 'Top Gun : Maverick',
        'Intouchables', 'Interstellar', 'Le Voyage de Chihiro', 'Joker',
        'Avengers : Doomsday', 'Dune : Troisième partie',
    ];
    private const FILMS_FRANCAIS = ['Le Comte de Monte-Cristo', 'L\'Amour ouf', 'Anatomie d\'une chute', 'Intouchables'];
    private const FILMS_3D = ['Dune : Deuxième partie', 'Avengers : Doomsday', 'Dune : Troisième partie'];

    public function run(): void
    {
        $films = [];
        foreach (DB::table('film')->whereIn('titFil', self::PROGRAMME)->get()->all() as $f) {
            $films[$f->titFil] = $f;
        }
        $salles = DB::table('salle')->orderBy('idSal')->get()->all();

        $aujourdhui = new DateTimeImmutable('today');
        $seances = [];

        for ($j = -3; $j <= 13; $j++) {
            $jour = $aujourdhui->modify(($j >= 0 ? '+' : '') . $j . ' days');
            $horaires = ['13:30', '17:00', '20:30'];
            if ((int) $jour->format('N') >= 6) {          // samedi, dimanche
                array_unshift($horaires, '10:30');
            }

            // Films sortis à cette date, dans l'ordre du programme
            $dispo = array_values(array_filter(
                self::PROGRAMME,
                fn ($t) => isset($films[$t]) && $films[$t]->datFil <= $jour->format('Y-m-d')
            ));
            $nb = count($dispo);

            foreach ($salles as $s => $salle) {
                foreach ($horaires as $h => $heure) {
                    // Rotation déterministe : chaque salle et chaque horaire varient d'un jour à l'autre
                    $titre = $dispo[($s * 3 + $h + $j + 3) % $nb];
                    $vost = !in_array($titre, self::FILMS_FRANCAIS) && $heure === '20:30' && $s % 2 === 0;

                    $seances[] = [
                        'datSea' => $jour->format('Y-m-d') . ' ' . $heure . ':00',
                        'lanSea' => $vost ? 'VOST' : 'VF',
                        'forSea' => (in_array($titre, self::FILMS_3D) && $salle->numSal == 1) ? '3D' : '2D',
                        'idFil'  => $films[$titre]->idFil,
                        'idSal'  => $salle->idSal,
                    ];
                }
            }
        }

        foreach (array_chunk($seances, 500) as $lot) {
            DB::table('seance')->insert($lot);
        }
    }
}
