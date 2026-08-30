<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AsistenciaConfiguracion;
use App\Models\AsistenciaConfiguracionControl;

class AsistenciaConfiguracionSeeder extends Seeder
{
    public function run()
    {
        AsistenciaConfiguracion::truncate();
        AsistenciaConfiguracionControl::truncate();

        $conf = AsistenciaConfiguracion::create([ 'nombre' => 'Configuración estándar', 'descripcion' => 'Control por filas' ]);

        AsistenciaConfiguracionControl::create([ 'asistencia_configuracion_id' => $conf->id, 'nombre' => 'Control principal' ]);
        AsistenciaConfiguracionControl::create([ 'asistencia_configuracion_id' => $conf->id, 'nombre' => 'Control secundario' ]);
    }
}
