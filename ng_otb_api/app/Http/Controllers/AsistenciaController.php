<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index()
    {
        return response()->json(Asistencia::with(['control','socio'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reunion_control_id' => 'required|exists:reunion_controles,id',
            'socio_id' => 'required|exists:socios,id',
            'estado' => 'required|string',
            'fecha_hora' => 'nullable|date',
            'minutos_retraso' => 'nullable|integer|min:0',
            'observacion' => 'nullable|string',
        ]);

        $asistencia = Asistencia::create($data);
        return response()->json($asistencia, 201);
    }

    public function show(Asistencia $asistencia)
    {
        return response()->json($asistencia);
    }

    public function update(Request $request, Asistencia $asistencia)
    {
        $data = $request->validate([
            'estado' => 'sometimes|string',
            'fecha_hora' => 'nullable|date',
            'minutos_retraso' => 'nullable|integer|min:0',
            'observacion' => 'nullable|string',
        ]);

        $asistencia->update($data);
        return response()->json($asistencia);
    }

    public function destroy(Asistencia $asistencia)
    {
        $asistencia->delete();
        return response()->noContent();
    }
}
