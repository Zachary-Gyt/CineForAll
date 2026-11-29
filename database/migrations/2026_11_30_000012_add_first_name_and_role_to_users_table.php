<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * La table users est créée par la migration native de Laravel
     * (0001_01_01_000000_create_users_table.php), qu'on garde telle quelle.
     * On y ajoute seulement ce que le MCD demande en plus : prénom et rôle.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name', 255)->nullable()->after('name');   // prénom ; name = nom
            $table->string('role', 20)->default('client')->after('password'); // client / admin
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'role']);
        });
    }
};
