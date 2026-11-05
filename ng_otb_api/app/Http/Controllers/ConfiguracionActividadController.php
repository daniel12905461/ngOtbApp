<?php

namespace App\Http\Controllers;

use App\Models\ConfiguracionActividad;
use Illuminate\Http\Request;

class ConfiguracionActividadController extends Controller
{
    public function index()
    {
        return response()->json(ConfiguracionActividad::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|unique:configuraciones_actividad,nombre',
            'cantidad_controles' => 'required|integer|min:1',
            'tiempo_tolerancia' => 'nullable|integer|min:0',
            'multa_retraso' => 'required|numeric|min:0',
            'tiempo_tolerancia_retraso' => 'nullable|integer|min:0',
            'multa_inasistencia' => 'required|numeric|min:0',
            'estado' => 'sometimes|boolean',
        ]);
        $config = ConfiguracionActividad::create($data);
        return response()->json($config, 201);
    }

    public function show(ConfiguracionActividad $configuracionActividad)
    {
        return response()->json($configuracionActividad);
    }

    public function update(Request $request, ConfiguracionActividad $configuracionActividad)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string|unique:configuraciones_actividad,nombre,' . $configuracionActividad->id,
            'cantidad_controles' => 'sometimes|integer|min:1',
            'tiempo_tolerancia' => 'nullable|integer|min:0',
            'multa_retraso' => 'sometimes|numeric|min:0',
            'tiempo_tolerancia_retraso' => 'nullable|integer|min:0',
            'multa_inasistencia' => 'sometimes|numeric|min:0',
            'estado' => 'sometimes|boolean',
        ]);
        $configuracionActividad->update($data);
        return response()->json($configuracionActividad);
    }

    public function destroy(ConfiguracionActividad $configuracionActividad)
    {
        $configuracionActividad->delete();
        return response()->noContent();
    }
}
