<?php

namespace App\Http\Controllers;

use App\DAO\Film_DAO;
use App\DAO\Genre_DAO;
use App\DAO\Note_DAO;
use App\DAO\Seance_DAO;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class FilmController extends Controller
{
    private const JOURS_DE_SEANCES = 3;   // CFA-CAT-004 : séances des 3 prochains jours

    public function __construct(
        private Film_DAO $filmDao,
        private Genre_DAO $genreDao,
        private Seance_DAO $seanceDao,
        private Note_DAO $noteDao,
    ) {}

    /** UC01 : catalogue filtré (VIS-CAT) */
    public function index(Request $request): View
    {
        $filtres = $request->validate([
            'q'       => ['nullable', 'string', 'max:100'],
            'genre'   => ['nullable', 'integer'],
            'annee'   => ['nullable', 'integer'],
            'affiche' => ['nullable', 'boolean'],
            'tri'     => ['nullable', 'in:titre'],
        ]);

        return view('films.index', [
            'films'   => $this->filmDao->rechercher($filtres),
            'genres'  => $this->genreDao->tous(),
            'annees'  => $this->filmDao->annees(),
            'filtres' => $filtres,
            'filtre'  => array_filter($filtres) !== [],   // au moins un filtre actif ?
        ]);
    }

    /** UC01 : fiche film (VIS-FIL) */
    public function show(Request $request, int $id): View
    {
        $film = $this->filmDao->trouver($id) ?? abort(404);

        // Onglets des 3 prochains jours ; le jour choisi arrive dans ?jour=AAAA-MM-JJ
        $jours = collect(range(0, self::JOURS_DE_SEANCES - 1))->map(fn ($n) => today()->addDays($n));
        $jour = $jours->first(fn ($j) => $j->toDateString() === $request->query('jour')) ?? $jours->first();
        $idVil = $request->integer('ville') ?: null;

        // Séances regroupées par cinéma pour la vue, avec leurs places libres (CFA-RES-011)
        $parCinema = $this->seanceDao->completerPlacesLibres($this->seanceDao->pourFilm($film->idFil, $jour, $idVil))
            ->groupBy(fn ($s) => $s->salle->idCin)
            ->map(fn ($seances) => ['cinema' => $seances->first()->salle->cinema, 'seances' => $seances]);

        return view('films.show', [
            'film'      => $film,
            'jours'     => $jours,
            'jour'      => $jour,
            'villes'    => $this->seanceDao->villesPourFilm($film->idFil, $jours->last()->copy()->endOfDay()),
            'idVil'     => $idVil,
            'parCinema' => $parCinema,
            'avis'      => $this->noteDao->pourFilm($film->idFil),
        ]);
    }
}
