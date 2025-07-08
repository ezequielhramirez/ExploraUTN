<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Database\Seeders\TallerSeeder;
use Database\Seeders\InscripcionSeeder;
use Database\Seeders\AsistenciaSeeder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            TallerSeeder::class,
            InscripcionSeeder::class,
            AsistenciaSeeder::class,
        ]);
    }
}
