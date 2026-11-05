<?php

namespace Database\Seeders;

use App\Models\CategoriaEgreso;
use Illuminate\Database\Seeder;

class CategoriaEgresoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Sueldo de directiva', 'descripcion' => 'Sueldo de directiva', 'estado' => true],
            ['nombre' => 'Mantenimiento', 'descripcion' => 'Mantenimiento', 'estado' => true],
            ['nombre' => 'Materiales', 'descripcion' => 'Materiales', 'estado' => true],
            ['nombre' => 'Servicios básicos', 'descripcion' => 'Servicios básicos', 'estado' => true],
            ['nombre' => 'Actividades', 'descripcion' => 'Actividades', 'estado' => true],
            ['nombre' => 'Otros', 'descripcion' => 'Otros', 'estado' => true],
        ];

        foreach ($categorias as $cat) {
            CategoriaEgreso::firstOrCreate(['nombre' => $cat['nombre']], $cat);
        }
    }
}
