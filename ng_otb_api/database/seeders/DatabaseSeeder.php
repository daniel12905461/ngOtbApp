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
        // Mantener el usuario de prueba
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seedar gestiones, categorías y configuraciones de reunión
        $this->call([
            GestionSeeder::class,
            CategoriaMovimientoSeeder::class,
            ReunionConfiguracionSeeder::class,
        ]);
    }
}
