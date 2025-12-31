<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\KriteriaSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            // PeriodeSeeder::class,
            KriteriaSeeder::class,
            CalonPenerimaSeeder::class,
            PenilaianSeeder::class,
            // KriteriaUtamaSeeder::class,
            // SubKriteriaSeeder::class,
            // ParameterNilaiSeeder::class,
        ]);
    }
}
