<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nombre' => 'Administrador', 'descripcion' => 'Acceso total al sistema', 'estado' => true],
            ['nombre' => 'Presidente', 'descripcion' => 'Dirección y supervisión general', 'estado' => true],
            ['nombre' => 'Secretario', 'descripcion' => 'Gestión administrativa', 'estado' => true],
            ['nombre' => 'Tesorero', 'descripcion' => 'Gestión económica', 'estado' => true],
            ['nombre' => 'Secretario de Hacienda', 'descripcion' => 'Apoyo y consulta económica', 'estado' => true],
            ['nombre' => 'Lector de medidores', 'descripcion' => 'Registro y consulta de medidores', 'estado' => true],
            ['nombre' => 'Vocal', 'descripcion' => 'Consulta general', 'estado' => true],
            ['nombre' => 'Socio', 'descripcion' => 'Acceso personal', 'estado' => true],
        ];

        foreach ($roles as $rol) {
            Rol::firstOrCreate(['nombre' => $rol['nombre']], $rol);
        }
    }
}
