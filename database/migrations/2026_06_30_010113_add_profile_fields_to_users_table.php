<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('telefono')->nullable()->after('role');
            $table->date('fecha_nacimiento')->nullable()->after('telefono');
            $table->string('carrera')->nullable()->after('fecha_nacimiento');
            $table->unsignedTinyInteger('anio_cursado')->nullable()->after('carrera');
            $table->string('profile_photo_path')->nullable()->after('anio_cursado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'telefono',
                'fecha_nacimiento',
                'carrera',
                'anio_cursado',
                'profile_photo_path',
            ]);
        });
    }
};
