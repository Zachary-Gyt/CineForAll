<?php

namespace App\DAO;

use App\Exceptions\ReservationImpossible;
use App\Models\Reservation;
use App\Models\Seance;
use App\Models\Siege;
use Illuminate\Support\Facades\DB;

class Reservation_DAO
{
    public function __construct(
        private Siege_DAO $siegeDao,
        private Tarif_DAO $tarifDao,
    ) {}

    /**
     * Les sièges appartiennent à la salle de la séance, sont réservables (actSie)
     * et ne sont pas occupés par une réservation Confirmée (CFA-RES-009).
     */
    public function siegesDisponibles(Seance $seance, array $idSieges): bool
    {
        $valides = Siege::whereIn('idSie', $idSieges)
            ->where('idSal', $seance->idSal)
            ->where('actSie', true)
            ->count();

        return $valides === count($idSieges)
            && array_intersect($idSieges, $this->siegeDao->occupes($seance->idSea)) === [];
    }

    /**
     * UC06 étape 8 : enregistre la réservation (statut Confirmée, date du jour) avec ses sièges et ses tarifs.
     * Tout se fait dans une transaction, après avoir verrouillé la séance (SELECT … FOR UPDATE) :
     * deux membres qui confirment en même temps sur la même séance passent l'un après l'autre,
     * et le second voit les sièges pris par le premier (CFA-RES-004, CFA-RES-009).
     * La clé primaire de occupe (idRes, idSie) ne suffirait pas : elle n'empêche pas deux
     * réservations différentes de prendre le même siège.
     *
     * @throws ReservationImpossible
     */
    public function enregistrer(int $userId, int $idSea, array $idSieges, int $nbReduit): Reservation
    {
        return DB::transaction(function () use ($userId, $idSea, $idSieges, $nbReduit) {
            $seance = Seance::whereKey($idSea)->lockForUpdate()->first();

            if (!$seance || $seance->estCommencee()) {
                throw ReservationImpossible::seanceCommencee();          // CFA-RES-002
            }
            if (!$this->siegesDisponibles($seance, $idSieges)) {
                throw ReservationImpossible::siegesPris();               // CFA-RES-009
            }

            // CFA-RES-005 : total recalculé ici et figé dans totRes
            $prix = $this->tarifDao->calculer(count($idSieges), $nbReduit);

            $reservation = new Reservation();
            $reservation->datRes = now();
            $reservation->staRes = Reservation::CONFIRMEE;
            $reservation->totRes = $prix['total'] / 100;
            $reservation->user_id = $userId;
            $reservation->idSea = $seance->idSea;
            $reservation->save();

            // CONCERNE : une ligne par tarif utilisé, avec sa quantité
            $concerne = [];
            foreach (['plein' => 'nbPlein', 'reduit' => 'nbReduit'] as $tarif => $quantite) {
                if ($prix[$quantite] > 0) {
                    $concerne[] = ['idRes' => $reservation->idRes, 'idTar' => $prix[$tarif]->idTar, 'qteCon' => $prix[$quantite]];
                }
            }
            DB::table('concerne')->insert($concerne);

            // OCCUPE : les sièges de la réservation
            DB::table('occupe')->insert(array_map(
                fn ($idSie) => ['idRes' => $reservation->idRes, 'idSie' => $idSie],
                $idSieges,
            ));

            return $reservation;
        });
    }

    /** Une réservation du membre connecté, avec tout ce qu'affiche son détail ; null si elle est à quelqu'un d'autre */
    public function trouverPourUtilisateur(int $idRes, int $userId): ?Reservation
    {
        return Reservation::with(['seance.film', 'seance.salle.cinema.ville', 'sieges', 'tarifs'])
            ->where('user_id', $userId)
            ->find($idRes);
    }

    /**
     * UC07 (CFA-RES-007) : réservations du membre, en deux listes :
     * à venir (date croissante), puis passées et annulées (date décroissante).
     */
    public function pourUtilisateur(int $userId): array
    {
        $reservations = Reservation::with(['seance.film', 'seance.salle.cinema.ville', 'sieges'])
            ->where('user_id', $userId)
            ->get();

        [$aVenir, $passees] = $reservations->partition(fn (Reservation $r) => $r->estAVenir());

        return [
            'aVenir'  => $aVenir->sortBy(fn ($r) => $r->seance->datSea)->values(),
            'passees' => $passees->sortByDesc(fn ($r) => $r->seance->datSea)->values(),
        ];
    }

    /** UC07 (CFA-ANN-003) : le statut passe à « annulee » ; les sièges ne comptent plus comme occupés */
    public function annuler(Reservation $reservation): void
    {
        $reservation->staRes = Reservation::ANNULEE;
        $reservation->save();
    }
}
