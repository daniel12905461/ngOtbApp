<?php

namespace App\Http\Controllers;

use App\Models\AsistenciaConfiguracionControl;
use Illuminate\Http\Request;

class AsistenciaConfiguracionControlController extends Controller
{
    public function index()
    {
        return AsistenciaConfiguracionControl::with('configuracion')->get();
    }

    public function show(AsistenciaConfiguracionControl $asistenciaConfiguracionControl)
    {
        return $asistenciaConfiguracionControl->load('reunionControls');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'asistencia_configuracion_id' => 'required|exists:asistencia_configuracions,id',
            'nombre' => 'required|string'
        ]);

        return AsistenciaConfiguracionControl::create($data);
    }

    public function update(Request $request, AsistenciaConfiguracionControl $asistenciaConfiguracionControl)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|required|string'
        ]);

        $asistenciaConfiguracionControl->update($data);

        return $asistenciaConfiguracionControl;
    }

    public function destroy(AsistenciaConfiguracionControl $asistenciaConfiguracionControl)
    {
        $asistenciaConfiguracionControl->delete();

        return response()->noContent();
    }
}
