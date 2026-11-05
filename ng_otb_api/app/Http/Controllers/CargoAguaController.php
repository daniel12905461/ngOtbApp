<?php

namespace App\Http\Controllers;

use App\Models\CargoAgua;
use Illuminate\Http\Request;

class CargoAguaController extends Controller
{
    public function index()
    {
        return response()->json(CargoAgua::with(['lecturaAgua', 'accionAgua', 'socio.persona', 'gestion', 'tarifaAgua'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lectura_id' => 'required|exists:lecturas_agua,id',
            'accion_id' => 'required|exists:acciones_agua,id',
            'socio_id' => 'required|exists:socios,id',
            'gestion_id' => 'required|exists:gestiones,id',
            'tarifa_agua_id' => 'required|exists:tarifas_agua,id',
            'periodo' => 'required|string',
            'consumo' => 'required|numeric',
            'precio_m3_aplicado' => 'required|numeric',
            'monto' => 'required|numeric',
            'estado' => 'nullable|string',
            'fecha_emision' => 'required|date',
            'fecha_vencimiento' => 'required|date',
            'observacion' => 'nullable|string',
        ]);
        $cargo = CargoAgua::create($data);
        return response()->json($cargo->load(['lecturaAgua', 'accionAgua', 'socio.persona', 'gestion', 'tarifaAgua']), 201);
    }

    public function show(CargoAgua $cargoAgua)
    {
        return response()->json($cargoAgua->load(['lecturaAgua', 'accionAgua', 'socio.persona', 'gestion', 'tarifaAgua', 'pagoDetalles']));
    }

    public function update(Request $request, CargoAgua $cargoAgua)
    {
        $data = $request->validate([
            'lectura_id' => 'sometimes|exists:lecturas_agua,id',
            'accion_id' => 'sometimes|exists:acciones_agua,id',
            'socio_id' => 'sometimes|exists:socios,id',
            'gestion_id' => 'sometimes|exists:gestiones,id',
            'tarifa_agua_id' => 'sometimes|exists:tarifas_agua,id',
            'periodo' => 'sometimes|string',
            'consumo' => 'sometimes|numeric',
            'precio_m3_aplicado' => 'sometimes|numeric',
            'monto' => 'sometimes|numeric',
            'estado' => 'nullable|string',
            'fecha_emision' => 'sometimes|date',
            'fecha_vencimiento' => 'sometimes|date',
            'observacion' => 'nullable|string',
            'motivo_anulacion' => 'nullable|string',
            'fecha_anulacion' => 'nullable|date',
            'anulada_por' => 'nullable|exists:users,id',
        ]);
        $cargoAgua->update($data);
        return response()->json($cargoAgua->load(['lecturaAgua', 'accionAgua', 'socio.persona', 'gestion', 'tarifaAgua']));
    }

    public function destroy(CargoAgua $cargoAgua)
    {
        $cargoAgua->delete();
        return response()->noContent();
    }
}
