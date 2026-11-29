<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salle', function (Blueprint $table) {
            $table->increments('idSal');
            $table->unsignedInteger('numSal');
            $table->unsignedInteger('idCin');

            // Deux salles d'un même cinéma ne peuvent pas avoir le même numéro
            $table->unique(['idCin', 'numSal']);

            // APPARTIENT : SALLE 1,1 — 0,n CINEMA
            $table->foreign('idCin')->references('idCin')->on('cinema')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salle');
    }
};
