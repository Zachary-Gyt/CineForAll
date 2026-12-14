<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * BO Reservation (table reservation).
 * staRes ne stocke que « confirmee » ou « annulee » : « Passée » se calcule
 * à l'affichage à partir de la date de la séance (CFA-RES-008).
 */
class Reservation extends Model
{
    protected $table = 'reservation';
    protected $primaryKey = 'idRes';
    public $timestamps = false;

    public const CONFIRMEE = 'confirmee';
    public const ANNULEE = 'annulee';

    protected function casts(): array
    {
        return ['datRes' => 'datetime', 'totRes' => 'decimal:2'];
    }

    // EFFECTUE : une réservation est faite par un utilisateur
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // PORTE SUR : une réservation concerne une séance
    public function seance(): BelongsTo
    {
        return $this->belongsTo(Seance::class, 'idSea', 'idSea');
    }

    // OCCUPE : les sièges de la réservation, dans l'ordre du plan
    public function sieges(): BelongsToMany
    {
        return $this->belongsToMany(Siege::class, 'occupe', 'idRes', 'idSie')
            ->orderBy('siege.ordSie')->orderBy('siege.absSie');
    }

    // CONCERNE : les tarifs choisis, avec leur quantité (qteCon)
    public function tarifs(): BelongsToMany
    {
        return $this->belongsToMany(Tarif::class, 'concerne', 'idRes', 'idTar')
            ->withPivot('qteCon')
            ->orderBy('tarif.idTar');
    }

    /** CFA-RES-010 : « CFA-2026-00042 » (année et idRes sur 5 chiffres) */
    public function numero(): string
    {
        return sprintf('CFA-%s-%05d', $this->datRes->format('Y'), $this->idRes);
    }

    /** « Confirmée », « Annulée » ou « Passée » (CFA-RES-008) */
    public function statutTexte(): string
    {
        if ($this->staRes === self::ANNULEE) {
            return 'Annulée';
        }

        return $this->seance->estCommencee() ? 'Passée' : 'Confirmée';
    }

    /** Valeur de data-etat pour la pastille de statut de la maquette */
    public function statutClasse(): string
    {
        return ['Confirmée' => 'confirmee', 'Annulée' => 'annulee', 'Passée' => 'passee'][$this->statutTexte()];
    }

    public function estAVenir(): bool
    {
        return $this->statutTexte() === 'Confirmée';
    }

    /** CFA-ANN-001 : confirmée et séance dans plus de 1 h */
    public function estAnnulable(): bool
    {
        return $this->estAVenir()
            && now()->addMinutes(config('cineforall.delai_annulation'))->lte($this->seance->datSea);
    }

    /** « samedi 19 décembre 2026 à 20 h 30 » */
    public function quandTexte(): string
    {
        return $this->seance->datSea->translatedFormat('l j F Y') . ' à ' . $this->seance->heureTexte();
    }

    /** « 3 places (A7, B7, B8) · 31,50 € » */
    public function placesTexte(): string
    {
        $nb = $this->nbPlaces();

        return $nb . ' place' . ($nb > 1 ? 's' : '') . ' (' . $this->siegesTexte() . ') · '
            . Tarif::euros((int) round($this->totRes * 100));
    }

    /** « A7, B7, B8 » */
    public function siegesTexte(): string
    {
        return $this->sieges->map->libelle()->implode(', ');
    }

    public function nbPlaces(): int
    {
        return $this->sieges->count();
    }

    /**
     * Détail du prix tel qu'il a été enregistré (CONCERNE et totRes figés), au même format
     * que Tarif_DAO::calculer() pour réutiliser la vue. Attend la relation tarifs chargée.
     */
    public function detailPrix(): array
    {
        $quantite = fn (string $libelle) => (int) ($this->tarifs->firstWhere('libTar', $libelle)?->pivot->qteCon ?? 0);
        $prix = fn (string $libelle) => $this->tarifs->firstWhere('libTar', $libelle)?->centimes() ?? 0;

        return [
            'nbPlein'         => $quantite(Tarif::PLEIN),
            'nbReduit'        => $quantite(Tarif::REDUIT),
            'sousTotalPlein'  => $quantite(Tarif::PLEIN) * $prix(Tarif::PLEIN),
            'sousTotalReduit' => $quantite(Tarif::REDUIT) * $prix(Tarif::REDUIT),
            'total'           => (int) round($this->totRes * 100),
        ];
    }
}
