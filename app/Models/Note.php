<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * BO Note (table noter, association porteuse USERS — FILM).
 * Clé primaire composée (user_id, idFil) : Eloquent ne sait pas la gérer pour
 * l'enregistrement ; au lot 4 (UC08), la sauvegarde passera par Note_DAO
 * avec updateOrInsert(). En lecture, le modèle fonctionne normalement.
 */
class Note extends Model
{
    protected $table = 'noter';
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    public $timestamps = false;

    protected function casts(): array
    {
        return ['datNot' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class, 'idFil', 'idFil');
    }

    /** « Lucas B. » : prénom et initiale du nom, pour ne pas afficher le nom complet */
    public function auteurTexte(): string
    {
        return trim($this->user->first_name . ' ' . mb_substr($this->user->name, 0, 1) . '.');
    }

    public function dateTexte(): string
    {
        return $this->datNot->translatedFormat('j F Y');
    }
}
