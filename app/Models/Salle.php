<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
