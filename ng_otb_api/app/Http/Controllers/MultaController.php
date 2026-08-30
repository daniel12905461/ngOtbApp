<?php

namespace App\Http\Controllers;

use App\Models\Multa;
use Illuminate\Http\Request;

class MultaController extends Controller
{
    public function index()
    {
        return response()->json(Multa::with(['socio','asistencia','gestion'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'socio_id' => 'required|exists:socios,id',
            'asistencia_id' => 'nullable|exists:asistencias,id',
            'gestion_id' => 'required|exists:gestiones,id',
            'tipo' => 'required|string',
            'monto' => 'required|numeric',
            'fecha' => 'required|date',
            'estado' => 'required|string',
            'observacion' => 'nullable|string',
        ]);

        $multa = Multa::create($data);
        return response()->json($multa, 201);
    }

    public function show(Multa $multa)
    {
        return response()->json($multa);
    }

    public function update(Request $request, Multa $multa)
    {
        $data = $request->validate([
            'tipo' => 'sometimes|string',
            'monto' => 'sometimes|numeric',
            'fecha' => 'sometimes|date',
            'estado' => 'sometimes|string',
            'observacion' => 'nullable|string',
        ]);

        $multa->update($data);
        return response()->json($multa);
    }

    public function destroy(Multa $multa)
    {
        $multa->delete();
        return response()->noContent();
    }

    // Reportes de multas
    public function multasGeneradas($gestionId = null)
    {
        $query = Multa::selectRaw('MONTH(fecha) as mes, COUNT(*) as total, SUM(monto) as monto_total')
            ->groupByRaw('MONTH(fecha)')
            ->orderByRaw('MONTH(fecha)');

        if ($gestionId) {
            $query->where('gestion_id', $gestionId);
        }

        return response()->json($query->get());
    }

    public function multasCobradas($gestionId = null)
    {
        // Multas con estado PAGADA y sumadas por mes
        $query = Multa::selectRaw('MONTH(fecha) as mes, COUNT(*) as total, SUM(monto) as monto_total')
            ->where('estado', 'PAGADA')
            ->groupByRaw('MONTH(fecha)')
            ->orderByRaw('MONTH(fecha)');

        if ($gestionId) {
            $query->where('gestion_id', $gestionId);
        }

        return response()->json($query->get());
    }

    public function multasPendientes($gestionId = null)
    {
        $query = Multa::selectRaw('MONTH(fecha) as mes, COUNT(*) as total, SUM(monto) as monto_total')
            ->where('estado', 'PENDIENTE')
            ->groupByRaw('MONTH(fecha)')
            ->orderByRaw('MONTH(fecha)');

        if ($gestionId) {
            $query->where('gestion_id', $gestionId);
        }

        return response()->json($query->get());
    }
}
