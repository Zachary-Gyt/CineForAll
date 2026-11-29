<?php

namespace App\DAO;

use App\Models\Note;
use Illuminate\Support\Collection;

class Note_DAO
{
    /** Avis d'un film, les plus récents d'abord */
    public function pourFilm(int $idFil): Collection
    {
        return Note::with('user')
            ->where('idFil', $idFil)
            ->orderByDesc('datNot')
            ->get();
    }
}
