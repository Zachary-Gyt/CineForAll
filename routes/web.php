<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\PersonneController;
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

// UC04 et UC05 : réservés aux visiteurs non connectés
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'formulaireConnexion'])->name('connexion');
    // 5 tentatives par minute au maximum, contre les essais de mots de passe en série
    Route::post('/connexion', [AuthController::class, 'connexion'])->middleware('throttle:5,1');
    Route::get('/inscription', [AuthController::class, 'formulaireInscription'])->name('inscription');
    Route::post('/inscription', [AuthController::class, 'inscription']);
});

Route::post('/deconnexion', [AuthController::class, 'deconnexion'])->middleware('auth')->name('deconnexion');
