<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\PersonneController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

// Toute requête passe par un contrôleur (architecture MVC imposée par le cahier des charges)

Route::get('/', [AccueilController::class, 'index'])->name('accueil');

// UC01 : catalogue et fiche film
Route::get('/films', [FilmController::class, 'index'])->name('films.index');
Route::get('/films/{id}', [FilmController::class, 'show'])->whereNumber('id')->name('films.show');

// UC02 : personnes et fiche acteur / réalisateur
Route::get('/personnes', [PersonneController::class, 'index'])->name('personnes.index');
Route::get('/personnes/{id}', [PersonneController::class, 'show'])->whereNumber('id')->name('personnes.show');

// UC03 : région → villes et cinémas, puis fiche cinéma et sa programmation
Route::get('/regions/{id}', [CinemaController::class, 'index'])->whereNumber('id')->name('cinemas.index');
Route::get('/cinemas/{id}', [CinemaController::class, 'show'])->whereNumber('id')->name('cinemas.show');

// UC06 étape 1 « Places » : ouverte aux visiteurs (la connexion est demandée pour continuer)
Route::get('/seances/{id}/places', [ReservationController::class, 'places'])->whereNumber('id')->name('reservations.places');
Route::post('/seances/{id}/places', [ReservationController::class, 'choisirPlaces'])->whereNumber('id');

// UC06 étapes suivantes : réservées aux membres connectés (CFA-RES-001)
Route::middleware('auth')->group(function () {
    Route::get('/reservation/verification', [ReservationController::class, 'verification'])->name('reservations.verification');
    Route::post('/reservation/abandonner', [ReservationController::class, 'abandonner'])->name('reservations.abandonner');
    Route::post('/reservation/confirmer', [ReservationController::class, 'confirmer'])->name('reservations.confirmer');

    // UC07 : mes réservations et annulation
    Route::get('/mes-reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations/{id}/annuler', [ReservationController::class, 'annuler'])->whereNumber('id')->name('reservations.annuler');
    Route::get('/reservations/{id}', [ReservationController::class, 'show'])->whereNumber('id')->name('reservations.show');
});

// UC04 et UC05 : réservés aux visiteurs non connectés
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'formulaireConnexion'])->name('connexion');
    // 5 tentatives par minute au maximum, contre les essais de mots de passe en série
    Route::post('/connexion', [AuthController::class, 'connexion'])->middleware('throttle:5,1');
    Route::get('/inscription', [AuthController::class, 'formulaireInscription'])->name('inscription');
    Route::post('/inscription', [AuthController::class, 'inscription']);
});

Route::post('/deconnexion', [AuthController::class, 'deconnexion'])->middleware('auth')->name('deconnexion');
