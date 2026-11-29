<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
