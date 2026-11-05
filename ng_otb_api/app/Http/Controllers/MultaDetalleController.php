<?php

namespace App\Http\Controllers;

use App\Models\MultaDetalle;
use Illuminate\Http\Request;

class MultaDetalleController extends Controller
{
    public function index()
    {
        return response()->json(MultaDetalle::with(['multa', 'actividadControl'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'multa_id' => 'required|exists:multas,id',
            'actividad_control_id' => 'nullable|exists:actividad_controles,id',
            'minutos_retraso' => 'nullable|integer|min:0',
            'monto' => 'required|numeric|min:0',
            'observacion' => 'nullable|string',
        ]);
        $detalle = MultaDetalle::create($data);
        return response()->json($detalle->load(['multa', 'actividadControl']), 201);
    }

    public function show(MultaDetalle $multaDetalle)
    {
        return response()->json($multaDetalle->load(['multa', 'actividadControl']));
    }

    public function update(Request $request, MultaDetalle $multaDetalle)
    {
        $data = $request->validate([
            'multa_id' => 'sometimes|exists:multas,id',
            'actividad_control_id' => 'nullable|exists:actividad_controles,id',
            'minutos_retraso' => 'nullable|integer|min:0',
            'monto' => 'sometimes|numeric|min:0',
            'observacion' => 'nullable|string',
        ]);
        $multaDetalle->update($data);
        return response()->json($multaDetalle->load(['multa', 'actividadControl']));
    }

    public function destroy(MultaDetalle $multaDetalle)
    {
        $multaDetalle->delete();
        return response()->noContent();
    }
}
