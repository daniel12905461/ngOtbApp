<?php

namespace App\Http\Controllers;

use App\Models\PagoDetalle;
use Illuminate\Http\Request;

class PagoDetalleController extends Controller
{
    public function index()
    {
        return response()->json(PagoDetalle::with(['pago', 'multa', 'cargoAgua', 'accionAgua'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pago_id' => 'required|exists:pagos,id',
            'tipo' => 'required|string',
            'multa_id' => 'nullable|exists:multas,id',
            'cargo_agua_id' => 'nullable|exists:cargos_agua,id',
            'accion_id' => 'nullable|exists:acciones_agua,id',
            'periodo' => 'nullable|string',
            'concepto' => 'nullable|string',
            'monto' => 'required|numeric|min:0',
        ]);
        $detalle = PagoDetalle::create($data);
        return response()->json($detalle->load(['pago', 'multa', 'cargoAgua', 'accionAgua']), 201);
    }

    public function show(PagoDetalle $pagoDetalle)
    {
        return response()->json($pagoDetalle->load(['pago', 'multa', 'cargoAgua', 'accionAgua']));
    }

    public function update(Request $request, PagoDetalle $pagoDetalle)
    {
        $data = $request->validate([
            'pago_id' => 'sometimes|exists:pagos,id',
            'tipo' => 'sometimes|string',
            'multa_id' => 'nullable|exists:multas,id',
            'cargo_agua_id' => 'nullable|exists:cargos_agua,id',
            'accion_id' => 'nullable|exists:acciones_agua,id',
            'periodo' => 'nullable|string',
            'concepto' => 'nullable|string',
            'monto' => 'sometimes|numeric|min:0',
        ]);
        $pagoDetalle->update($data);
        return response()->json($pagoDetalle->load(['pago', 'multa', 'cargoAgua', 'accionAgua']));
    }

    public function destroy(PagoDetalle $pagoDetalle)
    {
        $pagoDetalle->delete();
        return response()->noContent();
    }
}
