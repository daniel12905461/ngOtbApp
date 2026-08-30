<?php

namespace Database\Seeders;

use App\Models\CategoriaMovimiento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaMovimientoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $ingresos = [
            'Cuotas',
            'Multa por retraso',
            'Multa por inasistencia',
            'Donaciones',
            'Otros ingresos',
        ];

        foreach ($ingresos as $nombre) {
            CategoriaMovimiento::create(['nombre' => $nombre, 'tipo' => 'INGRESO', 'estado' => true]);
        }

        $egresos = [
            'Materiales',
            'Servicios básicos',
            'Mantenimiento',
            'Transporte',
            'Otros egresos',
        ];

        foreach ($egresos as $nombre) {
            CategoriaMovimiento::create(['nombre' => $nombre, 'tipo' => 'EGRESO', 'estado' => true]);
        }
    }
}
