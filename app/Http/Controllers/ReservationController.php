<?php

namespace App\Http\Controllers;

use App\DAO\Reservation_DAO;
use App\DAO\Seance_DAO;
use App\DAO\Siege_DAO;
use App\DAO\Tarif_DAO;
use App\Http\Requests\PlacesRequest;
use App\Models\Seance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * UC06 : réserver une séance en trois étapes (Places, Vérification, Confirmation).
 * Entre les étapes, la sélection est gardée en session (clé « reservation ») :
 * ['idSea' => …, 'sieges' => [idSie, …], 'reduit' => nombre de places au tarif réduit].
 */
class ReservationController extends Controller
{
    public function __construct(
        private Reservation_DAO $reservationDao,
        private Seance_DAO $seanceDao,
        private Siege_DAO $siegeDao,
        private Tarif_DAO $tarifDao,
    ) {}

    /** Étape 1 « Places » : plan de la salle et tarifs (accessible aux visiteurs) */
    public function places(int $id): View|RedirectResponse
    {
        $seance = $this->seanceDao->trouver($id) ?? abort(404);
        if ($refus = $this->refuser($seance)) {
            return $refus;
        }

        $occupes = $this->siegeDao->occupes($seance->idSea);
        $plan = $this->siegeDao->planDeSalle($seance->idSal);

        // Sélection gardée en session pour cette séance (bouton « Modifier », retour après une erreur)
        $selection = session('reservation');
        $choisis = (int) ($selection['idSea'] ?? 0) === (int) $seance->idSea ? array_diff($selection['sieges'], $occupes) : [];
        $reduit = min($selection['reduit'] ?? 0, count($choisis));

        return view('reservations.places', [
            'seance'     => $seance,
            'plan'       => $plan,
            'compact'    => count($plan[0]['cases'] ?? []) > 16,   // grande salle : sièges plus petits
            'occupes'    => array_flip($occupes),
            'choisis'    => array_flip($choisis),
            'nbLibres'   => $seance->places_libres,
            'prix'       => $this->tarifDao->calculer(count($choisis), $reduit),
            'placesMax'  => config('cineforall.places_max'),
        ]);
    }

    /** Étape 1 → 2 : contrôle des sièges, mise en session, puis vérification (connexion demandée si besoin) */
    public function choisirPlaces(PlacesRequest $request, int $id): RedirectResponse
    {
        $seance = $this->seanceDao->trouver($id) ?? abort(404);
        if ($refus = $this->refuser($seance)) {
            return $refus;
        }

        $sieges = array_map('intval', $request->validated('sieges'));
        if (!$this->reservationDao->siegesDisponibles($seance, $sieges)) {
            return redirect()->route('reservations.places', $seance->idSea)
                ->withErrors(['sieges' => 'Un siège choisi vient d\'être réservé. Choisis-en un autre.']);
        }

        session(['reservation' => [
            'idSea'  => $seance->idSea,
            'sieges' => $sieges,
            'reduit' => (int) $request->validated('reduit'),
        ]]);

        // Route protégée par « auth » : un visiteur passe par la connexion, puis revient ici (UC06 5a)
        return redirect()->route('reservations.verification');
    }

    /** Étape 2 « Vérification » : sièges, détail des tarifs, total, paiement sur place */
    public function verification(): View|RedirectResponse
    {
        $selection = session('reservation');
        $seance = $selection ? $this->seanceDao->trouver($selection['idSea']) : null;
        if (!$seance) {
            return redirect()->route('films.index')->with('erreur', 'Ta sélection de places a expiré. Choisis une séance.');
        }
        if ($seance->estCommencee()) {
            session()->forget('reservation');

            return redirect()->route('films.show', $seance->idFil)->with('erreur', 'Cette séance a commencé : elle n\'est plus réservable.');
        }

        return view('reservations.verification', [
            'seance' => $seance,
            'sieges' => $this->siegeDao->trouverPlusieurs($selection['sieges']),
            'prix'   => $this->tarifDao->calculer(count($selection['sieges']), $selection['reduit']),
        ]);
    }

    /** UC06 6b : « Annuler » abandonne la sélection et revient aux séances du film */
    public function abandonner(Request $request): RedirectResponse
    {
        $seance = $this->seanceDao->trouver(session('reservation.idSea', 0));
        $request->session()->forget('reservation');

        return $seance
            ? redirect()->to(route('films.show', $seance->idFil) . '#seances')
            : redirect()->route('accueil');
    }

    /**
     * Séance non réservable : commencée (CFA-RES-002) ou complète (CFA-RES-011).
     * Renvoie la redirection vers la fiche film, ou null si la séance est réservable.
     */
    private function refuser(Seance $seance): ?RedirectResponse
    {
        $this->seanceDao->completerPlacesLibres(collect([$seance]));

        $message = match (true) {
            $seance->estCommencee() => 'Cette séance a commencé : elle n\'est plus réservable.',
            $seance->estComplete()  => 'Cette séance est complète.',
            default                 => null,
        };

        return $message
            ? redirect()->to(route('films.show', $seance->idFil) . '#seances')->with('erreur', $message)
            : null;
    }
}
