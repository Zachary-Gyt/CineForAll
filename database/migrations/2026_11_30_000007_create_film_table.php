<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('film', function (Blueprint $table) {
            $table->increments('idFil');
            $table->string('titFil', 255)->index();
            $table->text('synFil')->nullable();
            $table->unsignedInteger('durFil');                    // en minutes
            $table->date('datFil')->nullable();                   // date de sortie
            $table->string('affFil', 255)->nullable();            // chemin de l'affiche
            $table->unsignedInteger('ageFil')->default(0);        // âge minimum
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('film');
    }
};
