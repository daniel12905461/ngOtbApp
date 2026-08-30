<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index()
    {
        return Asistencia::with(['reunionControl', 'persona', 'multas'])->get();
    }

    public function show(Asistencia $asistencia)
    {
        return $asistencia->load(['reunionControl', 'persona', 'multas']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reunion_control_id' => 'required|exists:reunion_controls,id',
            'persona_id' => 'required|exists:personas,id',
            'estado' => 'nullable|string'
        ]);

        return Asistencia::create($data);
    }

    public function update(Request $request, Asistencia $asistencia)
    {
        $data = $request->validate([
            'estado' => 'nullable|string'
        ]);

        $asistencia->update($data);

        return $asistencia;
    }

    public function destroy(Asistencia $asistencia)
    {
        $asistencia->delete();

        return response()->noContent();
    }
}
