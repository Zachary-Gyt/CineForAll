<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // CONCERNE : RESERVATION 1,n — 0,n TARIF, porte qteCon
        Schema::create('concerne', function (Blueprint $table) {
            $table->unsignedInteger('idRes');
            $table->unsignedInteger('idTar');
            $table->unsignedTinyInteger('qteCon');

            $table->primary(['idRes', 'idTar']);
            $table->foreign('idRes')->references('idRes')->on('reservation')->cascadeOnDelete();
            $table->foreign('idTar')->references('idTar')->on('tarif')->restrictOnDelete();
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement('ALTER TABLE concerne ADD CONSTRAINT chk_concerne_qteCon CHECK (qteCon >= 1)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('concerne');
    }
};
