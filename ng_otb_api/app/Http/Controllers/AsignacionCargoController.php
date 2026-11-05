<?php

namespace App\Http\Controllers;

use App\Models\AsignacionCargo;
use Illuminate\Http\Request;

class AsignacionCargoController extends Controller
{
    public function index()
    {
        return response()->json(AsignacionCargo::with(['persona', 'cargo', 'gestion'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'persona_id' => 'required|exists:personas,id',
            'cargo_id' => 'required|exists:cargos,id',
            'gestion_id' => 'required|exists:gestiones,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date',
            'estado' => 'sometimes|boolean',
        ]);
        $asignacion = AsignacionCargo::create($data);
        return response()->json($asignacion->load(['persona', 'cargo', 'gestion']), 201);
    }

    public function show(AsignacionCargo $asignacionCargo)
    {
        return response()->json($asignacionCargo->load(['persona', 'cargo', 'gestion']));
    }

    public function update(Request $request, AsignacionCargo $asignacionCargo)
    {
        $data = $request->validate([
            'persona_id' => 'sometimes|exists:personas,id',
            'cargo_id' => 'sometimes|exists:cargos,id',
            'gestion_id' => 'sometimes|exists:gestiones,id',
            'fecha_inicio' => 'sometimes|date',
            'fecha_fin' => 'nullable|date',
            'estado' => 'sometimes|boolean',
        ]);
        $asignacionCargo->update($data);
        return response()->json($asignacionCargo->load(['persona', 'cargo', 'gestion']));
    }

    public function destroy(AsignacionCargo $asignacionCargo)
    {
        $asignacionCargo->delete();
        return response()->noContent();
    }
}
