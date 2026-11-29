<?php

use App\Http\Controllers\AccueilController;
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
