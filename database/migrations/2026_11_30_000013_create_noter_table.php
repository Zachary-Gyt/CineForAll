<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // NOTER : USERS 0,n — 0,n FILM
        // RG-NOT-001 : la clé primaire (user_id, idFil) empêche de noter deux fois le même film
        Schema::create('noter', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('idFil');
            $table->unsignedTinyInteger('valNot');
            $table->text('comNot')->nullable();
            $table->dateTime('datNot')->useCurrent();

            $table->primary(['user_id', 'idFil']);
            $table->foreign('idFil')->references('idFil')->on('film')->cascadeOnDelete();
        });

        // RG-NOT-002 : échelle de 1 à 5 (à adapter si vous choisissez une autre échelle)
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement('ALTER TABLE noter ADD CONSTRAINT chk_noter_valNot CHECK (valNot BETWEEN 1 AND 5)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('noter');
    }
};
