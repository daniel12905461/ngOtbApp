<?php

namespace App\Http\Controllers;

use App\Models\TipoActividad;
use Illuminate\Http\Request;

class TipoActividadController extends Controller
{
    public function index()
    {
        return response()->json(TipoActividad::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|unique:tipos_actividad,nombre',
            'descripcion' => 'nullable|string',
            'requiere_control' => 'sometimes|boolean',
            'aplica_multa' => 'sometimes|boolean',
            'estado' => 'sometimes|boolean',
        ]);
        $tipo = TipoActividad::create($data);
        return response()->json($tipo, 201);
    }

    public function show(TipoActividad $tipoActividad)
    {
        return response()->json($tipoActividad);
    }

    public function update(Request $request, TipoActividad $tipoActividad)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string|unique:tipos_actividad,nombre,' . $tipoActividad->id,
            'descripcion' => 'nullable|string',
            'requiere_control' => 'sometimes|boolean',
            'aplica_multa' => 'sometimes|boolean',
            'estado' => 'sometimes|boolean',
        ]);
        $tipoActividad->update($data);
        return response()->json($tipoActividad);
    }

    public function destroy(TipoActividad $tipoActividad)
    {
        $tipoActividad->delete();
        return response()->noContent();
    }
}
