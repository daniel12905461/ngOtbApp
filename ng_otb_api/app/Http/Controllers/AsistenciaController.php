<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index()
    {
        return response()->json(Asistencia::with(['control.actividad', 'socio.persona'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'actividad_control_id' => 'required|exists:actividad_controles,id',
            'socio_id' => 'required|exists:socios,id',
            'estado' => 'required|string',
            'fecha_hora' => 'nullable|date',
            'minutos_retraso' => 'nullable|integer|min:0',
            'observacion' => 'nullable|string',
        ]);
        $asistencia = Asistencia::create($data);
        return response()->json($asistencia->load(['control.actividad', 'socio.persona']), 201);
    }

    public function show(Asistencia $asistencia)
    {
        return response()->json($asistencia->load(['control.actividad', 'socio.persona']));
    }

    public function update(Request $request, Asistencia $asistencia)
    {
        $data = $request->validate([
            'actividad_control_id' => 'sometimes|exists:actividad_controles,id',
            'socio_id' => 'sometimes|exists:socios,id',
            'estado' => 'sometimes|string',
            'fecha_hora' => 'nullable|date',
            'minutos_retraso' => 'nullable|integer|min:0',
            'observacion' => 'nullable|string',
        ]);
        $asistencia->update($data);
        return response()->json($asistencia->load(['control.actividad', 'socio.persona']));
    }

    public function destroy(Asistencia $asistencia)
    {
        $asistencia->delete();
        return response()->noContent();
    }
}
