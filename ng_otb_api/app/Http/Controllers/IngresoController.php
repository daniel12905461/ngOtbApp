<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use Illuminate\Http\Request;

class IngresoController extends Controller
{
    public function index()
    {
        return response()->json(Ingreso::with(['gestion', 'categoriaIngreso', 'socio.persona', 'pago'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'gestion_id' => 'required|exists:gestiones,id',
            'categoria_ingreso_id' => 'required|exists:categorias_ingreso,id',
            'socio_id' => 'nullable|exists:socios,id',
            'pago_id' => 'nullable|exists:pagos,id|unique:ingresos,pago_id',
            'origen' => 'required|string',
            'concepto' => 'required|string',
            'fecha' => 'required|date',
            'monto' => 'required|numeric|min:0',
            'metodo_pago' => 'required|string',
            'numero_comprobante' => 'required|string|unique:ingresos,numero_comprobante',
            'estado' => 'nullable|string',
            'observacion' => 'nullable|string',
        ]);
        $ingreso = Ingreso::create($data);
        return response()->json($ingreso->load(['gestion', 'categoriaIngreso', 'socio.persona', 'pago']), 201);
    }

    public function show(Ingreso $ingreso)
    {
        return response()->json($ingreso->load(['gestion', 'categoriaIngreso', 'socio.persona', 'pago', 'anuladaPor']));
    }

    public function update(Request $request, Ingreso $ingreso)
    {
        if ($ingreso->origen === 'automatico') {
            return response()->json(['message' => 'No se puede editar un ingreso automático'], 422);
        }
        if ($ingreso->estado === 'anulado') {
            return response()->json(['message' => 'No se puede editar un ingreso anulado'], 422);
        }

        $data = $request->validate([
            'gestion_id' => 'sometimes|exists:gestiones,id',
            'categoria_ingreso_id' => 'sometimes|exists:categorias_ingreso,id',
            'socio_id' => 'nullable|exists:socios,id',
            'pago_id' => 'nullable|exists:pagos,id|unique:ingresos,pago_id,' . $ingreso->id,
            'origen' => 'sometimes|string',
            'concepto' => 'sometimes|string',
            'fecha' => 'sometimes|date',
            'monto' => 'sometimes|numeric|min:0',
            'metodo_pago' => 'sometimes|string',
            'numero_comprobante' => 'sometimes|string|unique:ingresos,numero_comprobante,' . $ingreso->id,
            'estado' => 'nullable|string',
            'observacion' => 'nullable|string',
        ]);
        $ingreso->update($data);
        return response()->json($ingreso->load(['gestion', 'categoriaIngreso', 'socio.persona', 'pago']));
    }

    public function destroy(Ingreso $ingreso)
    {
        $ingreso->delete();
        return response()->noContent();
    }
}
