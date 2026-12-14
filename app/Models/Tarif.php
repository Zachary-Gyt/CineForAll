<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** BO Tarif (table tarif) : Plein, Réduit… */
class Tarif extends Model
{
    protected $table = 'tarif';
    protected $primaryKey = 'idTar';
    public $timestamps = false;

    // Libellés utilisés par l'écran de réservation (B.11)
    public const PLEIN = 'Plein';
    public const REDUIT = 'Réduit';

    protected function casts(): array
    {
        return ['prxTar' => 'decimal:2'];
    }

    /** Prix en centimes, pour calculer sans erreur d'arrondi */
    public function centimes(): int
    {
        return (int) round($this->prxTar * 100);
    }

    /** 1150 → « 11,50 € » */
    public static function euros(int $centimes): string
    {
        return number_format($centimes / 100, 2, ',', "\u{202F}") . "\u{00A0}€";
    }
}
