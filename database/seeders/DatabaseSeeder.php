<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Appelle ton seeder pour créer l'administrateur
        $this->call([
            AdminUserSeeder::class,
        ]);
    }
}
