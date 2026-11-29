<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // JOUE : FILM 0,n — 0,n PERSONNE, porte perJou
        Schema::create('joue', function (Blueprint $table) {
            $table->unsignedInteger('idFil');
            $table->unsignedInteger('idPer');
            $table->string('perJou', 100)->nullable();            // personnage joué

            $table->primary(['idFil', 'idPer']);
            $table->foreign('idFil')->references('idFil')->on('film')->cascadeOnDelete();
            $table->foreign('idPer')->references('idPer')->on('personne')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('joue');
    }
};
