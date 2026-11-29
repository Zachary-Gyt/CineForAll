<?php

namespace App\DAO;

use App\Models\Genre;
use Illuminate\Support\Collection;

class Genre_DAO
{
    public function tous(): Collection
    {
        return Genre::orderBy('libGen')->get();
    }
}
