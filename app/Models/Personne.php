<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** BO Personne (table personne) : acteur, réalisateur, ou les deux. */
class Personne extends Model
{
    protected $table = 'personne';
    protected $primaryKey = 'idPer';
    public $timestamps = false;

    protected function casts(): array
    {
        return ['naiPer' => 'date'];
    }

    public function filmsJoues(): BelongsToMany
    {
        return $this->belongsToMany(Film::class, 'joue', 'idPer', 'idFil')
            ->withPivot('perJou')
            ->orderByDesc('datFil');
    }

    public function filmsRealises(): BelongsToMany
    {
        return $this->belongsToMany(Film::class, 'realise', 'idPer', 'idFil')->orderByDesc('datFil');
    }

    public function nomComplet(): string
    {
        return trim($this->prePer . ' ' . $this->nomPer);
    }

    /** « CA » pour Claire Aubanel : affiché tant qu'il n'y a pas de photo */
    public function initiales(): string
    {
        $mots = array_filter([$this->prePer, $this->nomPer]);

        return mb_strtoupper(implode('', array_map(fn ($m) => mb_substr($m, 0, 1), $mots)));
    }

    public function estFemme(): bool
    {
        return $this->sexPer === 'F';
    }

    public function libelleActeur(): string
    {
        return $this->estFemme() ? 'Actrice' : 'Acteur';
    }

    public function libelleRealisateur(): string
    {
        return $this->estFemme() ? 'Réalisatrice' : 'Réalisateur';
    }

    /**
     * « Actrice · Réalisatrice » (CFA-PER-001 : métier déduit des films).
     * Utilise les compteurs films_joues_count / films_realises_count chargés par le DAO.
     */
    public function metiersTexte(): string
    {
        $metiers = [];
        if ($this->films_joues_count > 0) {
            $metiers[] = $this->libelleActeur();
        }
        if ($this->films_realises_count > 0) {
            $metiers[] = $this->libelleRealisateur();
        }

        return implode(' · ', $metiers);
    }

    /** « Né le 3 mars 1958 » : null si la date est inconnue */
    public function naissanceTexte(): ?string
    {
        return $this->naiPer?->translatedFormat('j F Y');
    }
}
