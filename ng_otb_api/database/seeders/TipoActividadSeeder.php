<?php

namespace Database\Seeders;

use App\Models\TipoActividad;
use Illuminate\Database\Seeder;

class TipoActividadSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            ['nombre' => 'Reunión ordinaria', 'descripcion' => 'Reunión ordinaria', 'requiere_control' => true, 'aplica_multa' => true, 'estado' => true],
            ['nombre' => 'Reunión extraordinaria', 'descripcion' => 'Reunión extraordinaria', 'requiere_control' => true, 'aplica_multa' => true, 'estado' => true],
            ['nombre' => 'Asamblea', 'descripcion' => 'Asamblea', 'requiere_control' => true, 'aplica_multa' => true, 'estado' => true],
            ['nombre' => 'Marcha', 'descripcion' => 'Marcha', 'requiere_control' => true, 'aplica_multa' => true, 'estado' => true],
            ['nombre' => 'Trabajo comunal', 'descripcion' => 'Trabajo comunal', 'requiere_control' => true, 'aplica_multa' => true, 'estado' => true],
            ['nombre' => 'Actividad cultural', 'descripcion' => 'Actividad cultural', 'requiere_control' => false, 'aplica_multa' => false, 'estado' => true],
            ['nombre' => 'Taller / capacitación', 'descripcion' => 'Taller o capacitación', 'requiere_control' => false, 'aplica_multa' => false, 'estado' => true],
        ];

        foreach ($tipos as $tipo) {
            TipoActividad::firstOrCreate(['nombre' => $tipo['nombre']], $tipo);
        }
    }
}
