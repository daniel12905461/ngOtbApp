<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asistencia;
use App\Models\ReunionControl;
use App\Models\Persona;

class AsistenciaSeeder extends Seeder
{
    public function run()
    {
        Asistencia::truncate();

        $persona = Persona::first();
        $rc = ReunionControl::first();

        if ($persona && $rc) {
            Asistencia::create([ 'reunion_control_id' => $rc->id, 'persona_id' => $persona->id, 'estado' => 'present' ]);
        }
    }
}
