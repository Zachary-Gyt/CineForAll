<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
