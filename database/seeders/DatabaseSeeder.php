<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            MediaSeeder::class,
            SettingsSeeder::class,
            PageSeeder::class,
            ProfileSeeder::class,
            ResearchSeeder::class,
            CvSeeder::class,
            TeachingSeeder::class,
            ActivitySeeder::class,
        ]);
    }
}
