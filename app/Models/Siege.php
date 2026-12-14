<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** BO Siege (table siege). absSie / ordSie = colonne / ligne sur le plan de la salle. */
class Siege extends Model
{
    protected $table = 'siege';
    protected $primaryKey = 'idSie';
    public $timestamps = false;

    protected function casts(): array
    {
        return ['actSie' => 'boolean'];
    }

    // CONTIENT : un siège appartient à une salle
    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'idSal', 'idSal');
    }

    /** « B7 » */
    public function libelle(): string
    {
        return $this->ranSie . $this->numSie;
    }
}
