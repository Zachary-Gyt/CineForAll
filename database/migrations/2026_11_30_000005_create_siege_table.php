<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siege', function (Blueprint $table) {
            $table->increments('idSie');
            $table->string('ranSie', 2);                          // lettre de rangée (A, B…)
            $table->unsignedInteger('numSie');                    // numéro affiché
            $table->unsignedInteger('absSie');                    // colonne sur le plan
            $table->unsignedInteger('ordSie');                    // ligne sur le plan
            $table->string('typSie', 20)->default('standard');    // standard, PMR, VIP…
            $table->boolean('actSie')->default(true);             // 1 = réservable
            $table->unsignedInteger('idSal');

            // Un siège est unique dans sa salle, par son nom et par sa position
            $table->unique(['idSal', 'ranSie', 'numSie']);
            $table->unique(['idSal', 'absSie', 'ordSie']);

            // CONTIENT : SIEGE 1,1 — 1,n SALLE
            $table->foreign('idSal')->references('idSal')->on('salle')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siege');
    }
};
