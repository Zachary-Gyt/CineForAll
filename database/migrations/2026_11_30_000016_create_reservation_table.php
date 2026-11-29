<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservation', function (Blueprint $table) {
            $table->increments('idRes');
            $table->dateTime('datRes')->useCurrent();
            $table->string('staRes', 20)->default('en_attente');  // en_attente, confirmee, annulee, utilisee
            $table->decimal('totRes', 7, 2)->default(0);          // RG-RES-004 : figé à la réservation
            // EFFECTUE : RESERVATION 1,1 — 0,n USERS
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->unsignedInteger('idSea');

            // Accélère la recherche des sièges occupés d'une séance
            $table->index(['idSea', 'staRes']);

            // PORTE SUR : RESERVATION 1,1 — 0,n SEANCE
            $table->foreign('idSea')->references('idSea')->on('seance')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservation');
    }
};
