<?php

namespace App\Http\Controllers;

use App\Models\Egreso;
use Illuminate\Http\Request;

class EgresoController extends Controller
{
    public function index()
    {
        return response()->json(Egreso::with(['gestion', 'categoriaEgreso', 'anuladaPor'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'gestion_id' => 'required|exists:gestiones,id',
            'categoria_egreso_id' => 'required|exists:categorias_egreso,id',
            'beneficiario' => 'required|string',
            'concepto' => 'required|string',
            'fecha' => 'required|date',
            'monto' => 'required|numeric|min:0',
            'metodo_pago' => 'required|string',
            'numero_comprobante' => 'required|string|unique:egresos,numero_comprobante',
            'estado' => 'nullable|string',
            'observacion' => 'nullable|string',
        ]);
        $egreso = Egreso::create($data);
        return response()->json($egreso->load(['gestion', 'categoriaEgreso']), 201);
    }

    public function show(Egreso $egreso)
    {
        return response()->json($egreso->load(['gestion', 'categoriaEgreso', 'anuladaPor']));
    }

    public function update(Request $request, Egreso $egreso)
    {
        if ($egreso->estado === 'anulado') {
            return response()->json(['message' => 'No se puede editar un egreso anulado'], 422);
        }

        $data = $request->validate([
            'gestion_id' => 'sometimes|exists:gestiones,id',
            'categoria_egreso_id' => 'sometimes|exists:categorias_egreso,id',
            'beneficiario' => 'sometimes|string',
            'concepto' => 'sometimes|string',
            'fecha' => 'sometimes|date',
            'monto' => 'sometimes|numeric|min:0',
            'metodo_pago' => 'sometimes|string',
            'numero_comprobante' => 'sometimes|string|unique:egresos,numero_comprobante,' . $egreso->id,
            'estado' => 'nullable|string',
            'observacion' => 'nullable|string',
        ]);
        $egreso->update($data);
        return response()->json($egreso->load(['gestion', 'categoriaEgreso']));
    }

    public function destroy(Egreso $egreso)
    {
        $egreso->delete();
        return response()->noContent();
    }
}
