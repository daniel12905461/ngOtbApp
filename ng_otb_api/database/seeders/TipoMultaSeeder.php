<?php

namespace Database\Seeders;

use App\Models\TipoMulta;
use Illuminate\Database\Seeder;

class TipoMultaSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            ['nombre' => 'Retraso', 'descripcion' => 'Retraso en asistencia', 'genera_automatico' => true, 'estado' => true],
            ['nombre' => 'Inasistencia', 'descripcion' => 'Inasistencia a actividad', 'genera_automatico' => true, 'estado' => true],
            ['nombre' => 'Retraso en pago de agua', 'descripcion' => 'Retraso en pago de agua', 'genera_automatico' => false, 'estado' => true],
            ['nombre' => 'Retraso en aporte/cuota', 'descripcion' => 'Retraso en aporte o cuota', 'genera_automatico' => false, 'estado' => true],
            ['nombre' => 'Otra', 'descripcion' => 'Otra multa', 'genera_automatico' => false, 'estado' => true],
        ];

        foreach ($tipos as $tipo) {
            TipoMulta::firstOrCreate(['nombre' => $tipo['nombre']], $tipo);
        }
    }
}
