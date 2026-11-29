<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** BO Genre (table genre). */
class Genre extends Model
{
    protected $table = 'genre';
    protected $primaryKey = 'idGen';
    public $timestamps = false;

    public function films(): BelongsToMany
    {
        return $this->belongsToMany(Film::class, 'classer', 'idGen', 'idFil');
    }
}
