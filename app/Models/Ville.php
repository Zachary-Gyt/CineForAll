<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** BO Ville (table ville). */
class Ville extends Model
{
    protected $table = 'ville';
    protected $primaryKey = 'idVil';
    public $timestamps = false;

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'idReg', 'idReg');
    }

    // SITUÉ : les cinémas de la ville
    public function cinemas(): HasMany
    {
        return $this->hasMany(Cinema::class, 'idVil', 'idVil');
    }

    /** Code du département, déduit du code postal : « 69 », « 2A », « 974 » */
    public function codeDepartement(): string
    {
        if (str_starts_with($this->cpoVil, '97')) {
            return substr($this->cpoVil, 0, 3);
        }
        if (str_starts_with($this->cpoVil, '20')) {
            return (int) $this->cpoVil < 20200 ? '2A' : '2B';
        }

        return substr($this->cpoVil, 0, 2);
    }

    /** « Rhône » (liste dans config/departements.php) */
    public function nomDepartement(): string
    {
        return config('departements.' . $this->codeDepartement(), '');
    }
}
