<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ContactSeeder::class,
            LeverancierSeeder::class,
            ProductSeeder::class,
            MagazijnSeeder::class,
            AllergeenSeeder::class,
            ProductPerAllergeenSeeder::class,
            ProductPerLeverancierSeeder::class,
        ]);
    }
}