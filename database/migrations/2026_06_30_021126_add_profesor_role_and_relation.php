<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * El "role" original es un ENUM nativo de MySQL ('admin','estudiante').
     * Los ENUM de base de datos no son portables (la suite de tests corre
     * sobre SQLite) y son incómodos de ampliar, así que en vez de agregar
     * 'profesor' al ENUM se reemplaza por un string simple, validado a nivel
     * de aplicación. Se preserva el valor de cada usuario en el proceso.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role_tmp', 20)->nullable()->after('role');
        });

        DB::statement('UPDATE users SET role_tmp = role');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('estudiante')->after('password');
        });

        DB::statement('UPDATE users SET role = role_tmp');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role_tmp');
        });

        Schema::table('talleres', function (Blueprint $table) {
            $table->foreignId('profesor_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('talleres', function (Blueprint $table) {
            $table->dropConstrainedForeignId('profesor_id');
        });
    }
};
