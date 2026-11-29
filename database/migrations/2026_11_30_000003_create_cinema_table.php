<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cinema', function (Blueprint $table) {
            $table->increments('idCin');
            $table->string('nomCin', 100);
            $table->string('adrCin', 255);
            $table->unsignedInteger('idVil');

            // SITUÉ : CINEMA 1,1 — 0,n VILLE
            $table->foreign('idVil')->references('idVil')->on('ville')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cinema');
    }
};
