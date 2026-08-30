<?php

namespace Database\Seeders;

use App\Models\Gestion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GestionSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Gestion::create([
            'nombre' => 'Gestión 2026',
            'fecha_inicio' => '2026-01-01',
            'fecha_fin' => '2026-12-31',
            'estado' => true,
        ]);
    }
}
