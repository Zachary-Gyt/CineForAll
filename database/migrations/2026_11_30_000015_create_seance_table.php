<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seance', function (Blueprint $table) {
            $table->increments('idSea');
            $table->dateTime('datSea')->index();                  // date et heure
            $table->string('lanSea', 20);                         // VF, VOST…
            $table->string('forSea', 10);                         // 2D, 3D…
            $table->unsignedInteger('idFil');
            $table->unsignedInteger('idSal');

            // Une salle ne peut pas avoir deux séances qui commencent à la même heure
            $table->unique(['idSal', 'datSea']);

            // DIFFUSER : SEANCE 1,1 — 0,n FILM
            $table->foreign('idFil')->references('idFil')->on('film')->restrictOnDelete();
            // SE DÉROULE : SEANCE 1,1 — 0,n SALLE
            $table->foreign('idSal')->references('idSal')->on('salle')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seance');
    }
};
