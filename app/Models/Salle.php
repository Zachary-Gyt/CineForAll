<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** BO Salle (table salle). */
class Salle extends Model
{
    protected $table = 'salle';
    protected $primaryKey = 'idSal';
    public $timestamps = false;

    public function cinema(): BelongsTo
    {
        return $this->belongsTo(Cinema::class, 'idCin', 'idCin');
    }

    // CONTIENT : les sièges de la salle, dans l'ordre du plan (ligne puis colonne)
    public function sieges(): HasMany
    {
        return $this->hasMany(Siege::class, 'idSal', 'idSal')->orderBy('ordSie')->orderBy('absSie');
    }
}
