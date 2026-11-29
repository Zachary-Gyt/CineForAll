<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personne', function (Blueprint $table) {
            $table->increments('idPer');
            $table->string('nomPer', 100);
            $table->string('prePer', 100);
            $table->char('sexPer', 1);                            // 'H' ou 'F'
            $table->date('naiPer')->nullable();
            $table->string('phoPer', 255)->nullable();            // chemin de la photo
            $table->text('bioPer')->nullable();

            $table->index(['nomPer', 'prePer']);
        });

        // RG-PER-001 (contrainte CHECK appliquée à partir de MySQL 8.0.16)
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement("ALTER TABLE personne ADD CONSTRAINT chk_personne_sexPer CHECK (sexPer IN ('H', 'F'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('personne');
    }
};
