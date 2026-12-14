<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** BO Seance (table seance). */
class Seance extends Model
{
    protected $table = 'seance';
    protected $primaryKey = 'idSea';
    public $timestamps = false;

    protected function casts(): array
    {
        return ['datSea' => 'datetime'];
    }

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class, 'idFil', 'idFil');
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'idSal', 'idSal');
    }

    /** « 17 h 30 » */
    public function heureTexte(): string
    {
        return $this->datSea->format('G \h i');
    }

    // PORTE SUR : les réservations de la séance
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'idSea', 'idSea');
    }

    /** CFA-RES-002 : une séance commencée n'est plus réservable */
    public function estCommencee(): bool
    {
        return $this->datSea->lte(now());
    }

    /** « VF », « VOST · 3D » */
    public function versionTexte(): string
    {
        return $this->lanSea . ($this->forSea === '3D' ? ' · 3D' : '');
    }

    /** « samedi 19 décembre » */
    public function jourTexte(): string
    {
        return $this->datSea->translatedFormat('l j F');
    }

    /** CFA-RES-011 : plus aucun siège libre (attend Seance_DAO::completerPlacesLibres) */
    public function estComplete(): bool
    {
        return $this->places_libres !== null && $this->places_libres <= 0;
    }
}
