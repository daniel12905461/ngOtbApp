<?php

namespace Database\Seeders;

use App\Models\CategoriaIngreso;
use Illuminate\Database\Seeder;

class CategoriaIngresoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Pago de socio', 'descripcion' => 'Pago de socio (automático)', 'es_sistema' => true, 'estado' => true],
            ['nombre' => 'Donación', 'descripcion' => 'Donación', 'es_sistema' => false, 'estado' => true],
            ['nombre' => 'Aporte extraordinario', 'descripcion' => 'Aporte extraordinario', 'es_sistema' => false, 'estado' => true],
            ['nombre' => 'Otro ingreso', 'descripcion' => 'Otro ingreso', 'es_sistema' => false, 'estado' => true],
        ];

        foreach ($categorias as $cat) {
            CategoriaIngreso::firstOrCreate(['nombre' => $cat['nombre']], $cat);
        }
    }
}
