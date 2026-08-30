<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seed domain data
        $this->call([
            \Database\Seeders\PersonaSeeder::class,
            \Database\Seeders\AsistenciaConfiguracionSeeder::class,
            \Database\Seeders\ReunionSeeder::class,
            \Database\Seeders\AsistenciaSeeder::class,
            \Database\Seeders\MultaSeeder::class,
        ]);
    }
}
