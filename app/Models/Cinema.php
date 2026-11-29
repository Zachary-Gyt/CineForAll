<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
