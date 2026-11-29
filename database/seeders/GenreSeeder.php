<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Action', 'Animation', 'Aventure', 'Comédie', 'Comédie musicale', 'Drame', 'Familial',
            'Fantastique', 'Historique', 'Horreur', 'Policier', 'Romance', 'Science-fiction', 'Thriller',
        ];

        DB::table('genre')->insert(array_map(fn ($g) => ['libGen' => $g], $genres));
    }
}
