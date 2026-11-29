<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // OCCUPE : RESERVATION 1,n — 0,n SIEGE
        // RG-RES-001 et RG-RES-002 (bonne salle, pas de double réservation) : à vérifier dans le contrôleur
        Schema::create('occupe', function (Blueprint $table) {
            $table->unsignedInteger('idRes');
            $table->unsignedInteger('idSie');

            $table->primary(['idRes', 'idSie']);
            $table->index('idSie');
            $table->foreign('idRes')->references('idRes')->on('reservation')->cascadeOnDelete();
            // restrict : on ne supprime pas un siège déjà réservé, on le désactive (actSie = 0)
            $table->foreign('idSie')->references('idSie')->on('siege')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('occupe');
    }
};
