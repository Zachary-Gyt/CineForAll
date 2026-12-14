<?php

namespace App\Http\Controllers;

use App\DAO\Cinema_DAO;
use App\DAO\Region_DAO;
use App\DAO\Seance_DAO;
use App\DAO\Ville_DAO;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** UC03 : rechercher un cinéma (région → ville → cinéma) et consulter sa programmation */
class CinemaController extends Controller
{
    private const JOURS_DE_PROGRAMMATION = 7;   // VIS-CIN : programmation de la semaine

    public function __construct(
        private Region_DAO $regionDao,
        private Ville_DAO $villeDao,
        private Cinema_DAO $cinemaDao,
        private Seance_DAO $seanceDao,
    ) {}

    /** Villes de la région, groupées par département, avec leurs cinémas */
    public function index(int $id): View
    {
        $region = $this->regionDao->trouver($id) ?? abort(404);

        return view('cinemas.index', [
            'region'       => $region,
            'departements' => $this->villeDao->parDepartementPourRegion($region->idReg),
        ]);
    }

    /** Fiche cinéma : adresse, salles et programmation du jour choisi, groupée par film */
    public function show(Request $request, int $id): View
    {
        $cinema = $this->cinemaDao->trouver($id) ?? abort(404);

        // Onglets des 7 prochains jours ; le jour choisi arrive dans ?jour=AAAA-MM-JJ
        $jours = collect(range(0, self::JOURS_DE_PROGRAMMATION - 1))->map(fn ($n) => today()->addDays($n));
        $jour = $jours->first(fn ($j) => $j->toDateString() === $request->query('jour')) ?? $jours->first();

        // Séances triées par heure, regroupées par film (dans l'ordre de leur première séance)
        $parFilm = $this->seanceDao->completerPlacesLibres($this->seanceDao->pourCinema($cinema->idCin, $jour))
            ->groupBy('idFil')
            ->map(fn ($seances) => ['film' => $seances->first()->film, 'seances' => $seances]);

        return view('cinemas.show', [
            'cinema'  => $cinema,
            'jours'   => $jours,
            'jour'    => $jour,
            'parFilm' => $parFilm,
        ]);
    }
}
