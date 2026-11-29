<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * BO Film (table film).
 * Les méthodes *Texte() préparent l'affichage pour garder les vues légères.
 */
class Film extends Model
{
    protected $table = 'film';
    protected $primaryKey = 'idFil';
    public $timestamps = false;

    protected function casts(): array
    {
        return ['datFil' => 'date'];
    }

    // CLASSER : un film a 1,n genres
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'classer', 'idFil', 'idGen')->orderBy('libGen');
    }

    // REALISE : ordre de saisie = ordre des idPer (CFA-CAT-002)
    public function realisateurs(): BelongsToMany
    {
        return $this->belongsToMany(Personne::class, 'realise', 'idFil', 'idPer')->orderBy('personne.idPer');
    }

    // JOUE : avec le personnage (perJou)
    public function acteurs(): BelongsToMany
    {
        return $this->belongsToMany(Personne::class, 'joue', 'idFil', 'idPer')
            ->withPivot('perJou')
            ->orderBy('personne.idPer');
    }

    // DIFFUSER : un film a 0,n séances
    public function seances(): HasMany
    {
        return $this->hasMany(Seance::class, 'idFil', 'idFil');
    }

    // NOTER : un film a 0,n notes
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'idFil', 'idFil');
    }

    /** « 2 h 05 », « 2 h » */
    public function dureeTexte(): string
    {
        $h = intdiv($this->durFil, 60);
        $min = $this->durFil % 60;

        return $min === 0 ? "$h h" : sprintf('%d h %02d', $h, $min);
    }

    /** « Comédie · Drame » */
    public function genresTexte(): string
    {
        return $this->genres->pluck('libGen')->implode(' · ');
    }

    /** Premier genre, pour les cartes (« Drame · 1 h 52 ») */
    public function genrePrincipal(): string
    {
        return $this->genres->first()?->libGen ?? '';
    }

    /** « 14 octobre 2026 » */
    public function dateSortieTexte(): string
    {
        return $this->datFil?->translatedFormat('j F Y') ?? '';
    }

    public function estSorti(): bool
    {
        return $this->datFil !== null && $this->datFil->lte(today());
    }

    /** « Sorti le 14 octobre 2026 » ou « Sortie le 16 décembre 2026 » */
    public function sortieTexte(): string
    {
        return ($this->estSorti() ? 'Sorti le ' : 'Sortie le ') . $this->dateSortieTexte();
    }

    /** Moyenne avec une décimale, à la française : « 4,2 » (CFA-NOT-003) */
    public function moyenneTexte(): string
    {
        return number_format((float) $this->moyenne, 1, ',', '');
    }
}
