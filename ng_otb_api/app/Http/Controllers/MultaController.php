<?php

namespace App\Http\Controllers;

use App\Models\Multa;
use Illuminate\Http\Request;

class MultaController extends Controller
{
    public function index()
    {
        return Multa::with(['persona', 'reunion', 'asistencia'])->get();
    }

    public function show(Multa $multa)
    {
        return $multa->load(['persona', 'reunion', 'asistencia']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'persona_id' => 'required|exists:personas,id',
            'reunion_id' => 'nullable|exists:reunions,id',
            'asistencia_id' => 'nullable|exists:asistencias,id',
            'monto' => 'required|numeric',
            'motivo' => 'nullable|string'
        ]);

        return Multa::create($data);
    }

    public function update(Request $request, Multa $multa)
    {
        $data = $request->validate([
            'monto' => 'nullable|numeric',
            'motivo' => 'nullable|string'
        ]);

        $multa->update($data);

        return $multa;
    }

    public function destroy(Multa $multa)
    {
        $multa->delete();

        return response()->noContent();
    }
}
