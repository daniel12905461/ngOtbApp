<?php

namespace Database\Seeders;

use App\Models\ReunionConfiguracion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReunionConfiguracionSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        ReunionConfiguracion::create([
            'nombre' => 'Asamblea Ordinaria',
            'cantidad_controles' => 2,
            'tiempo_tolerancia' => 15,
            'multa_retraso' => 10.00,
            'tiempo_tolerancia_retraso' => 30,
            'multa_inasistencia' => 50.00,
            'estado' => true,
        ]);
    }
}
