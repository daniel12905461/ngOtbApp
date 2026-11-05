<?php

namespace App\Http\Controllers;

use App\Models\Medidor;
use Illuminate\Http\Request;

class MedidorController extends Controller
{
    public function index()
    {
        return response()->json(Medidor::with(['accionAgua'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'accion_id' => 'required|exists:acciones_agua,id',
            'numero_medidor' => 'required|string|unique:medidores,numero_medidor',
            'fecha_instalacion' => 'required|date',
            'fecha_retiro' => 'nullable|date',
            'motivo_cambio' => 'nullable|string',
            'estado' => 'sometimes|boolean',
        ]);
        $medidor = Medidor::create($data);
        return response()->json($medidor->load(['accionAgua']), 201);
    }

    public function show(Medidor $medidor)
    {
        return response()->json($medidor->load(['accionAgua', 'lecturasAgua']));
    }

    public function update(Request $request, Medidor $medidor)
    {
        $data = $request->validate([
            'accion_id' => 'sometimes|exists:acciones_agua,id',
            'numero_medidor' => 'sometimes|string|unique:medidores,numero_medidor,' . $medidor->id,
            'fecha_instalacion' => 'sometimes|date',
            'fecha_retiro' => 'nullable|date',
            'motivo_cambio' => 'nullable|string',
            'estado' => 'sometimes|boolean',
        ]);
        $medidor->update($data);
        return response()->json($medidor->load(['accionAgua']));
    }

    public function destroy(Medidor $medidor)
    {
        $medidor->delete();
        return response()->noContent();
    }
}
