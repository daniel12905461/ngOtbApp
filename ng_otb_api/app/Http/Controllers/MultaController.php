<?php

namespace App\Http\Controllers;

use App\Models\Multa;
use Illuminate\Http\Request;

class MultaController extends Controller
{
    public function index()
    {
        return response()->json(Multa::with(['socio.persona', 'gestion', 'tipoMulta', 'actividad'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'socio_id' => 'required|exists:socios,id',
            'accion_id' => 'nullable|exists:acciones_agua,id',
            'gestion_id' => 'required|exists:gestiones,id',
            'tipo_multa_id' => 'required|exists:tipos_multa,id',
            'actividad_id' => 'nullable|exists:actividades,id',
            'monto' => 'required|numeric|min:0',
            'fecha' => 'required|date',
            'estado' => 'nullable|string',
            'observacion' => 'nullable|string',
        ]);
        $multa = Multa::create($data);
        return response()->json($multa->load(['socio.persona', 'gestion', 'tipoMulta', 'actividad']), 201);
    }

    public function show(Multa $multa)
    {
        return response()->json($multa->load(['socio.persona', 'gestion', 'tipoMulta', 'actividad', 'detalles.actividadControl']));
    }

    public function update(Request $request, Multa $multa)
    {
        if (in_array($multa->estado, ['pagada', 'anulada'])) {
            return response()->json(['message' => 'No se puede editar una multa pagada o anulada'], 422);
        }

        $data = $request->validate([
            'socio_id' => 'sometimes|exists:socios,id',
            'accion_id' => 'nullable|exists:acciones_agua,id',
            'gestion_id' => 'sometimes|exists:gestiones,id',
            'tipo_multa_id' => 'sometimes|exists:tipos_multa,id',
            'actividad_id' => 'nullable|exists:actividades,id',
            'monto' => 'sometimes|numeric|min:0',
            'fecha' => 'sometimes|date',
            'estado' => 'nullable|string',
            'observacion' => 'nullable|string',
        ]);
        $multa->update($data);
        return response()->json($multa->load(['socio.persona', 'gestion', 'tipoMulta', 'actividad']));
    }

    public function destroy(Multa $multa)
    {
        $multa->delete();
        return response()->noContent();
    }
}
