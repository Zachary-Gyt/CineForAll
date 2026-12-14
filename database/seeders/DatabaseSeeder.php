<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RegionSeeder::class,     // region, ville
            CinemaSeeder::class,     // cinema, salle, siege
            TarifSeeder::class,      // tarif
            GenreSeeder::class,      // genre
            PersonneSeeder::class,   // personne
            FilmSeeder::class,       // film, classer, joue, realise
            UserSeeder::class,       // users
            SeanceSeeder::class,     // seance
            NoterSeeder::class,      // noter
            ReservationSeeder::class, // reservation, concerne, occupe
        ]);
    }
}
