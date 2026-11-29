<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ville', function (Blueprint $table) {
            $table->increments('idVil');
            $table->string('nomVil', 100);
            $table->string('cpoVil', 5)->index();
            $table->decimal('latVil', 9, 6)->nullable();
            $table->decimal('lonVil', 9, 6)->nullable();
            $table->unsignedInteger('idReg');

            // PARTIE : VILLE 1,1 — 0,n REGION
            $table->foreign('idReg')->references('idReg')->on('region')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ville');
    }
};
