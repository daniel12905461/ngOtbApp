<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reunion;
use App\Models\ReunionControl;
use App\Models\AsistenciaConfiguracion;
use App\Models\AsistenciaConfiguracionControl;

class ReunionSeeder extends Seeder
{
    public function run()
    {
        Reunion::truncate();
        ReunionControl::truncate();

        $conf = AsistenciaConfiguracion::first();
        $control = AsistenciaConfiguracionControl::first();

        if (!$conf) {
            $conf = AsistenciaConfiguracion::create(['nombre' => 'Default']);
        }

        if (!$control) {
            $control = AsistenciaConfiguracionControl::create(['asistencia_configuracion_id' => $conf->id, 'nombre' => 'Default control']);
        }

        $reunion = Reunion::create([ 'asistencia_configuracion_id' => $conf->id, 'titulo' => 'Reunión inicial', 'fecha' => now() ]);

        ReunionControl::create([ 'reunion_id' => $reunion->id, 'asistencia_configuracion_control_id' => $control->id, 'notas' => 'Control para la primera reunión' ]);
    }
}
