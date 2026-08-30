<?php

namespace App\Http\Controllers;

use App\Models\ReunionControl;
use Illuminate\Http\Request;

class ReunionControlController extends Controller
{
    public function index()
    {
        return ReunionControl::with(['reunion', 'asistenciaConfiguracionControl', 'asistencias'])->get();
    }

    public function show(ReunionControl $reunionControl)
    {
        return $reunionControl->load(['reunion', 'asistenciaConfiguracionControl', 'asistencias']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reunion_id' => 'required|exists:reunions,id',
            'asistencia_configuracion_control_id' => 'required|exists:asistencia_configuracion_controls,id',
            'notas' => 'nullable|string'
        ]);

        return ReunionControl::create($data);
    }

    public function update(Request $request, ReunionControl $reunionControl)
    {
        $data = $request->validate([
            'notas' => 'nullable|string'
        ]);

        $reunionControl->update($data);

        return $reunionControl;
    }

    public function destroy(ReunionControl $reunionControl)
    {
        $reunionControl->delete();

        return response()->noContent();
    }
}
