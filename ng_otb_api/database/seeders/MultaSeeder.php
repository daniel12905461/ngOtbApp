<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Multa;
use App\Models\Persona;
use App\Models\Reunion;
use App\Models\Asistencia;

class MultaSeeder extends Seeder
{
    public function run()
    {
        Multa::truncate();

        $persona = Persona::first();
        $reunion = Reunion::first();
        $asistencia = Asistencia::first();

        if ($persona) {
            Multa::create([ 'persona_id' => $persona->id, 'reunion_id' => $reunion?->id, 'asistencia_id' => $asistencia?->id, 'monto' => 10.00, 'motivo' => 'Falta' ]);
        }
    }
}
