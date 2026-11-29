<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/** BO Region (table region). */
class Region extends Model
{
    protected $table = 'region';
    protected $primaryKey = 'idReg';
    public $timestamps = false;

    /** Codes INSEE des régions d'outre-mer (affichées à part sous la carte) */
    public const OUTRE_MER = ['01', '02', '03', '04', '06'];

    public function villes(): HasMany
    {
        return $this->hasMany(Ville::class, 'idReg', 'idReg');
    }

    // Cinémas de la région, en passant par les villes
    public function cinemas(): HasManyThrough
    {
        return $this->hasManyThrough(Cinema::class, Ville::class, 'idReg', 'idVil', 'idReg', 'idVil');
    }

    public function estOutreMer(): bool
    {
        return in_array($this->codReg, self::OUTRE_MER, true);
    }
}
