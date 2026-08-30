<?php

namespace App\Http\Controllers;

use App\Models\ReunionConfiguracion;
use Illuminate\Http\Request;

class ReunionConfiguracionController extends Controller
{
    public function index()
    {
        return response()->json(ReunionConfiguracion::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'cantidad_controles' => 'required|integer|min:1',
            'tiempo_tolerancia' => 'nullable|integer|min:0',
            'multa_retraso' => 'nullable|numeric|min:0',
            'tiempo_tolerancia_retraso' => 'nullable|integer|min:0',
            'multa_inasistencia' => 'nullable|numeric|min:0',
            'estado' => 'sometimes|boolean',
        ]);

        $conf = ReunionConfiguracion::create($data);
        return response()->json($conf, 201);
    }

    public function show(ReunionConfiguracion $reunionConfiguracion)
    {
        return response()->json($reunionConfiguracion);
    }

    public function update(Request $request, ReunionConfiguracion $reunionConfiguracion)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string',
            'cantidad_controles' => 'sometimes|integer|min:1',
            'tiempo_tolerancia' => 'nullable|integer|min:0',
            'multa_retraso' => 'nullable|numeric|min:0',
            'tiempo_tolerancia_retraso' => 'nullable|integer|min:0',
            'multa_inasistencia' => 'nullable|numeric|min:0',
            'estado' => 'sometimes|boolean',
        ]);

        $reunionConfiguracion->update($data);
        return response()->json($reunionConfiguracion);
    }

    public function destroy(ReunionConfiguracion $reunionConfiguracion)
    {
        $reunionConfiguracion->delete();
        return response()->noContent();
    }
}
