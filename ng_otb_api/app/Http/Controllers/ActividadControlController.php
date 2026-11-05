<?php

namespace App\Http\Controllers;

use App\Models\ActividadControl;
use Illuminate\Http\Request;

class ActividadControlController extends Controller
{
    public function index()
    {
        return response()->json(ActividadControl::with(['actividad', 'asistencias.socio.persona'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'actividad_id' => 'required|exists:actividades,id',
            'numero_control' => 'required|integer',
            'fecha_hora' => 'required|date',
        ]);
        $control = ActividadControl::create($data);
        return response()->json($control->load(['actividad']), 201);
    }

    public function show(ActividadControl $actividadControl)
    {
        return response()->json($actividadControl->load(['actividad', 'asistencias.socio.persona']));
    }

    public function update(Request $request, ActividadControl $actividadControl)
    {
        $data = $request->validate([
            'actividad_id' => 'sometimes|exists:actividades,id',
            'numero_control' => 'sometimes|integer',
            'fecha_hora' => 'sometimes|date',
        ]);
        $actividadControl->update($data);
        return response()->json($actividadControl->load(['actividad']));
    }

    public function destroy(ActividadControl $actividadControl)
    {
        $actividadControl->delete();
        return response()->noContent();
    }
}
