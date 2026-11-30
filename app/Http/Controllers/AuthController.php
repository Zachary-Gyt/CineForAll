<?php

namespace App\Http\Controllers;

use App\DAO\User_DAO;
use App\Http\Requests\ConnexionRequest;
use App\Http\Requests\InscriptionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * UC04 Créer un compte, UC05 Se connecter / se déconnecter.
 * Après connexion ou inscription, on revient sur la page d'où l'on venait
 * (paramètre ?retour=/films/12, ou page protégée demandée), sinon sur l'accueil.
 */
class AuthController extends Controller
{
    public function __construct(private User_DAO $userDao) {}

    public function formulaireConnexion(Request $request): View
    {
        $this->memoriserRetour($request);

        return view('auth.connexion', ['retour' => $request->query('retour')]);
    }

    public function connexion(ConnexionRequest $request): RedirectResponse
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            // CFA-UTI-004 : message générique, sans dire si c'est l'e-mail ou le mot de passe
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['connexion' => 'E-mail ou mot de passe incorrect.']);
        }

        $request->session()->regenerate();   // protège contre la fixation de session

        return redirect()->intended(route('accueil'));
    }

    public function formulaireInscription(Request $request): View
    {
        $this->memoriserRetour($request);

        return view('auth.inscription', ['retour' => $request->query('retour')]);
    }

    public function inscription(InscriptionRequest $request): RedirectResponse
    {
        $user = $this->userDao->creer(
            $request->validated('prenom'),
            $request->validated('nom'),
            $request->validated('email'),
            $request->validated('password'),
        );

        // UC04 : le compte est créé ET connecté
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('accueil'))
            ->with('succes', 'Bienvenue ' . $user->first_name . ', ton compte est créé.');
    }

    public function deconnexion(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('accueil');
    }

    /**
     * Retient la page de retour, uniquement si c'est un chemin du site
     * (« /films/12 »), jamais une adresse externe (« //site-pirate.com »).
     */
    private function memoriserRetour(Request $request): void
    {
        $retour = $request->query('retour');
        if (is_string($retour) && str_starts_with($retour, '/') && !str_starts_with($retour, '//')) {
            $request->session()->put('url.intended', url($retour));
        }
    }
}
