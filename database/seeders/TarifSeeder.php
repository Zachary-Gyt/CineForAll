<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TarifSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tarif')->insert([
            ['libTar' => 'Plein',  'prxTar' => 11.50],
            ['libTar' => 'Réduit', 'prxTar' => 8.50],
        ]);
    }
}
