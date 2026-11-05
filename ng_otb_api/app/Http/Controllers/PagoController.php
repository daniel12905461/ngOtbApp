<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index()
    {
        return response()->json(Pago::with(['socio.persona', 'gestion', 'detalles'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'socio_id' => 'required|exists:socios,id',
            'gestion_id' => 'required|exists:gestiones,id',
            'fecha' => 'required|date',
            'monto_total' => 'required|numeric|min:0',
            'metodo_pago' => 'required|string',
            'numero_comprobante' => 'required|string|unique:pagos,numero_comprobante',
            'estado' => 'nullable|string',
            'observacion' => 'nullable|string',
        ]);
        $pago = Pago::create($data);
        return response()->json($pago->load(['socio.persona', 'gestion', 'detalles']), 201);
    }

    public function show(Pago $pago)
    {
        return response()->json($pago->load(['socio.persona', 'gestion', 'detalles.multa', 'detalles.cargoAgua']));
    }

    public function update(Request $request, Pago $pago)
    {
        $data = $request->validate([
            'socio_id' => 'sometimes|exists:socios,id',
            'gestion_id' => 'sometimes|exists:gestiones,id',
            'fecha' => 'sometimes|date',
            'monto_total' => 'sometimes|numeric|min:0',
            'metodo_pago' => 'sometimes|string',
            'numero_comprobante' => 'sometimes|string|unique:pagos,numero_comprobante,' . $pago->id,
            'estado' => 'nullable|string',
            'observacion' => 'nullable|string',
            'motivo_anulacion' => 'nullable|string',
            'fecha_anulacion' => 'nullable|date',
            'anulado_por' => 'nullable|exists:users,id',
        ]);
        $pago->update($data);
        return response()->json($pago->load(['socio.persona', 'gestion', 'detalles']));
    }

    public function destroy(Pago $pago)
    {
        $pago->delete();
        return response()->noContent();
    }
}
