<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // CLASSER : FILM 1,n — 0,n GENRE
        Schema::create('classer', function (Blueprint $table) {
            $table->unsignedInteger('idFil');
            $table->unsignedInteger('idGen');

            $table->primary(['idFil', 'idGen']);
            $table->foreign('idFil')->references('idFil')->on('film')->cascadeOnDelete();
            $table->foreign('idGen')->references('idGen')->on('genre')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classer');
    }
};
