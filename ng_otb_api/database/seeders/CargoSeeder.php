<?php

namespace Database\Seeders;

use App\Models\Cargo;
use Illuminate\Database\Seeder;

class CargoSeeder extends Seeder
{
    public function run(): void
    {
        $cargos = [
            ['nombre' => 'Presidente', 'descripcion' => 'Presidente de la OTB', 'estado' => true],
            ['nombre' => 'Secretario', 'descripcion' => 'Secretario de la OTB', 'estado' => true],
            ['nombre' => 'Tesorero', 'descripcion' => 'Tesorero de la OTB', 'estado' => true],
            ['nombre' => 'Secretario de Hacienda', 'descripcion' => 'Secretario de Hacienda de la OTB', 'estado' => true],
            ['nombre' => 'Lector de medidores', 'descripcion' => 'Lector de medidores', 'estado' => true],
            ['nombre' => 'Vocal', 'descripcion' => 'Vocal de la OTB', 'estado' => true],
        ];

        foreach ($cargos as $cargo) {
            Cargo::firstOrCreate(['nombre' => $cargo['nombre']], $cargo);
        }
    }
}
