<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Réservations de démonstration (UC06, UC07).
 *  - Des sièges déjà occupés sur les séances des 3 derniers et des 7 prochains jours.
 *  - Une séance complète demain à 20 h 30 (CFA-RES-011 : horaire barré).
 *  - Pour lea.martin@cineforall.test : deux réservations à venir, une passée et une annulée.
 * Les dates sont calculées à partir de now() : le jeu de données reste valable le jour de la démo.
 */
class ReservationSeeder extends Seeder
{
    private array $tarifs;          // libTar => [idTar, prix]
    private array $siegesParSalle;  // idSal => [idSie, …] (sièges actifs, dans l'ordre du plan)
    private array $rangeesParSalle; // idSal => [ranSie => [idSie, …]]
    private array $occupes = [];    // idSea => [idSie => true]

    public function run(): void
    {
        // Une seule transaction : des milliers d'insertions, beaucoup plus rapide sous MySQL
        DB::transaction(fn () => $this->remplir());
    }

    private function remplir(): void
    {
        mt_srand(2026);   // même jeu de données à chaque migrate:fresh --seed

        $this->tarifs = DB::table('tarif')->get()
            ->mapWithKeys(fn ($t) => [$t->libTar => [$t->idTar, (float) $t->prxTar]])->all();

        foreach (DB::table('siege')->where('actSie', true)->orderBy('ordSie')->orderBy('absSie')->get() as $s) {
            $this->siegesParSalle[$s->idSal][] = $s->idSie;
            $this->rangeesParSalle[$s->idSal][$s->ranSie][] = $s->idSie;
        }

        $membres = DB::table('users')->where('role', 'client')->pluck('id')->all();
        $lea = DB::table('users')->where('email', 'lea.martin@cineforall.test')->value('id');
        $autres = array_values(array_diff($membres, [$lea]));

        $demain = today()->addDay();

        // 1. Séance complète : demain, 20 h 30, dans une petite salle (salle n° 4)
        $complete = $this->seanceA($demain, '20:30', 4);
        if ($complete) {
            foreach (array_chunk($this->siegesParSalle[$complete->idSal], 4) as $i => $groupe) {
                $this->reserver($autres[$i % count($autres)], $complete, $groupe, $i % 3 === 0 ? 1 : 0);
            }
        }

        // 2. Réservations de Léa Martin (compte de démo pour « Mes réservations »)
        $this->reserverRangee($lea, $this->seanceA($demain->copy()->addDay(), '20:30', 1), 'F', 3, 1);
        $this->reserverRangee($lea, $this->seanceA(today()->addDays(4), '17:00', 2), 'D', 2, 0);
        $this->reserverRangee($lea, $this->seanceA(today()->subDays(2), '20:30', 1), 'E', 2, 1);
        $annulee = $this->reserverRangee($lea, $this->seanceA(today()->addDays(6), '13:30', 3), 'C', 2, 0);
        if ($annulee) {
            DB::table('reservation')->where('idRes', $annulee)->update(['staRes' => 'annulee']);
        }

        // 3. Remplissage aléatoire des autres séances (5 à 40 % des sièges)
        $seances = DB::table('seance')
            ->whereBetween('datSea', [today()->subDays(3), today()->addDays(8)])
            ->when($complete, fn ($q) => $q->where('idSea', '!=', $complete->idSea))
            ->get();

        foreach ($seances as $seance) {
            $rangees = $this->rangeesParSalle[$seance->idSal];
            $cible = (int) (count($this->siegesParSalle[$seance->idSal]) * mt_rand(5, 40) / 100);
            $places = 0;
            for ($essai = 0; $places < $cible && $essai < 200; $essai++) {
                // Un groupe de 1 à 4 sièges côte à côte, dans une rangée au hasard
                $rangee = $rangees[array_rand($rangees)];
                $taille = mt_rand(1, 4);
                $debut = mt_rand(0, max(0, count($rangee) - $taille));
                $groupe = array_slice($rangee, $debut, $taille);
                if ($this->sontLibres($seance->idSea, $groupe)) {
                    $this->reserver($autres[array_rand($autres)], $seance, $groupe, mt_rand(0, count($groupe)) >> 1);
                    $places += count($groupe);
                }
            }
        }
    }

    /** Séance d'un jour donné, à une heure donnée, dans une salle portant ce numéro */
    private function seanceA(Carbon $jour, string $heure, int $numSal): ?object
    {
        return DB::table('seance')
            ->join('salle', 'salle.idSal', '=', 'seance.idSal')
            ->where('seance.datSea', $jour->copy()->setTimeFromTimeString($heure))
            ->where('salle.numSal', $numSal)
            ->select('seance.*')
            ->orderBy('seance.idSea')
            ->first();
    }

    /** Réserve $nb sièges au milieu d'une rangée ; renvoie l'idRes */
    private function reserverRangee(int $user, ?object $seance, string $ranSie, int $nb, int $nbReduit): ?int
    {
        if (!$seance) {
            return null;
        }
        $rangee = $this->rangeesParSalle[$seance->idSal][$ranSie];
        $debut = intdiv(count($rangee) - $nb, 2);

        return $this->reserver($user, $seance, array_slice($rangee, $debut, $nb), $nbReduit);
    }

    private function sontLibres(int $idSea, array $sieges): bool
    {
        foreach ($sieges as $idSie) {
            if (isset($this->occupes[$idSea][$idSie])) {
                return false;
            }
        }

        return true;
    }

    /** Enregistre une réservation confirmée avec ses sièges (OCCUPE) et ses tarifs (CONCERNE) */
    private function reserver(int $user, object $seance, array $sieges, int $nbReduit): int
    {
        [$idPlein, $prixPlein] = $this->tarifs['Plein'];
        [$idReduit, $prixReduit] = $this->tarifs['Réduit'];
        $nbPlein = count($sieges) - $nbReduit;

        // Réservée 1 à 10 jours avant la séance, mais jamais dans le futur
        $datSea = Carbon::parse($seance->datSea);
        $datRes = $datSea->copy()->subDays(mt_rand(1, 10))->subMinutes(mt_rand(0, 600));
        if ($datRes->isFuture()) {
            $datRes = now()->subMinutes(mt_rand(5, 600));
        }

        $idRes = DB::table('reservation')->insertGetId([
            'datRes'  => $datRes,
            'staRes'  => 'confirmee',
            'totRes'  => $nbPlein * $prixPlein + $nbReduit * $prixReduit,
            'user_id' => $user,
            'idSea'   => $seance->idSea,
        ], 'idRes');

        $concerne = [];
        if ($nbPlein > 0) {
            $concerne[] = ['idRes' => $idRes, 'idTar' => $idPlein, 'qteCon' => $nbPlein];
        }
        if ($nbReduit > 0) {
            $concerne[] = ['idRes' => $idRes, 'idTar' => $idReduit, 'qteCon' => $nbReduit];
        }
        DB::table('concerne')->insert($concerne);
        DB::table('occupe')->insert(array_map(fn ($idSie) => ['idRes' => $idRes, 'idSie' => $idSie], $sieges));

        foreach ($sieges as $idSie) {
            $this->occupes[$seance->idSea][$idSie] = true;
        }

        return $idRes;
    }
}
