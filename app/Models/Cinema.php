<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** BO Cinema (table cinema). */
class Cinema extends Model
{
    protected $table = 'cinema';
    protected $primaryKey = 'idCin';
    public $timestamps = false;

    public function ville(): BelongsTo
    {
        return $this->belongsTo(Ville::class, 'idVil', 'idVil');
    }

    // COMPOSÉ DE : les salles du cinéma
    public function salles(): HasMany
    {
        return $this->hasMany(Salle::class, 'idCin', 'idCin')->orderBy('numSal');
    }

    /** « 1 salle », « 4 salles » (attend withCount('salles')) */
    public function sallesTexte(): string
    {
        return $this->salles_count . ' salle' . ($this->salles_count > 1 ? 's' : '');
    }
}
