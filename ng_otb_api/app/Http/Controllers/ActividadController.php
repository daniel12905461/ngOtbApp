<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use Illuminate\Http\Request;

class ActividadController extends Controller
{
    public function index()
    {
        return response()->json(Actividad::with(['gestion', 'tipoActividad', 'configuracionActividad'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'gestion_id' => 'required|exists:gestiones,id',
            'tipo_actividad_id' => 'required|exists:tipos_actividad,id',
            'configuracion_actividad_id' => 'nullable|exists:configuraciones_actividad,id',
            'titulo' => 'required|string',
            'fecha' => 'required|date',
            'hora_inicio' => 'required',
            'hora_fin' => 'nullable',
            'lugar' => 'nullable|string',
            'estado' => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);
        $actividad = Actividad::create($data);
        return response()->json($actividad->load(['gestion', 'tipoActividad', 'configuracionActividad']), 201);
    }

    public function show(Actividad $actividad)
    {
        return response()->json($actividad->load(['gestion', 'tipoActividad', 'configuracionActividad', 'controles.asistencias.socio.persona']));
    }

    public function update(Request $request, Actividad $actividad)
    {
        $data = $request->validate([
            'gestion_id' => 'sometimes|exists:gestiones,id',
            'tipo_actividad_id' => 'sometimes|exists:tipos_actividad,id',
            'configuracion_actividad_id' => 'nullable|exists:configuraciones_actividad,id',
            'titulo' => 'sometimes|string',
            'fecha' => 'sometimes|date',
            'hora_inicio' => 'sometimes',
            'hora_fin' => 'nullable',
            'lugar' => 'nullable|string',
            'estado' => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);
        $actividad->update($data);
        return response()->json($actividad->load(['gestion', 'tipoActividad', 'configuracionActividad']));
    }

    public function destroy(Actividad $actividad)
    {
        $actividad->delete();
        return response()->noContent();
    }
}
