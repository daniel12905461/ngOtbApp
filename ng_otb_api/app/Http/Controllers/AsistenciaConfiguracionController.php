<?php

namespace App\Http\Controllers;

use App\Models\AsistenciaConfiguracion;
use Illuminate\Http\Request;

class AsistenciaConfiguracionController extends Controller
{
    public function index()
    {
        return AsistenciaConfiguracion::with('controles')->get();
    }

    public function show(AsistenciaConfiguracion $asistenciaConfiguracion)
    {
        return $asistenciaConfiguracion->load(['controles', 'reunions']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'descripcion' => 'nullable|string'
        ]);

        return AsistenciaConfiguracion::create($data);
    }

    public function update(Request $request, AsistenciaConfiguracion $asistenciaConfiguracion)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|required|string',
            'descripcion' => 'nullable|string'
        ]);

        $asistenciaConfiguracion->update($data);

        return $asistenciaConfiguracion;
    }

    public function destroy(AsistenciaConfiguracion $asistenciaConfiguracion)
    {
        $asistenciaConfiguracion->delete();

        return response()->noContent();
    }
}
