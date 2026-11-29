<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarif', function (Blueprint $table) {
            $table->increments('idTar');
            $table->string('libTar', 50)->unique();               // plein, étudiant, -14 ans…
            $table->decimal('prxTar', 5, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif');
    }
};
