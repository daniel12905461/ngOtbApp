<?php

namespace App\Http\Controllers;

use App\Models\ReunionControl;
use Illuminate\Http\Request;

class ReunionControlController extends Controller
{
    public function index()
    {
        return response()->json(ReunionControl::with('reunion')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reunion_id' => 'required|exists:reuniones,id',
            'numero_control' => 'required|integer|min:1',
            'fecha_hora' => 'required|date_format:Y-m-d H:i:s',
        ]);

        $control = ReunionControl::create($data);
        return response()->json($control, 201);
    }

    public function show(ReunionControl $reunionControl)
    {
        return response()->json($reunionControl->load('asistencias'));
    }

    public function update(Request $request, ReunionControl $reunionControl)
    {
        $data = $request->validate([
            'fecha_hora' => 'sometimes|date_format:Y-m-d H:i:s',
        ]);

        $reunionControl->update($data);
        return response()->json($reunionControl);
    }

    public function destroy(ReunionControl $reunionControl)
    {
        $reunionControl->delete();
        return response()->noContent();
    }
}
