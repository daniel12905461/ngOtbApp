<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Persona;

class PersonaSeeder extends Seeder
{
    public function run()
    {
        Persona::truncate();

        Persona::create(['nombre' => 'Juan Perez', 'email' => 'juan@example.com']);
        Persona::create(['nombre' => 'María Gómez', 'email' => 'maria@example.com']);
        Persona::create(['nombre' => 'Luis Martínez', 'email' => 'luis@example.com']);
    }
}
