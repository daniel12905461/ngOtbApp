<?php

namespace App\Http\Controllers;

use App\Models\LecturaAgua;
use Illuminate\Http\Request;

class LecturaAguaController extends Controller
{
    public function index()
    {
        return response()->json(LecturaAgua::with(['medidor.accionAgua', 'gestion', 'lector.persona'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'medidor_id' => 'required|exists:medidores,id',
            'gestion_id' => 'required|exists:gestiones,id',
            'periodo' => 'required|string',
            'lectura_anterior' => 'required|numeric',
            'lectura_actual' => 'required|numeric',
            'consumo' => 'required|numeric',
            'fecha_lectura' => 'required|date',
            'lector_id' => 'required|exists:users,id',
            'estado' => 'nullable|string',
            'observacion' => 'nullable|string',
        ]);
        $lectura = LecturaAgua::create($data);
        return response()->json($lectura->load(['medidor.accionAgua', 'gestion', 'lector.persona']), 201);
    }

    public function show(LecturaAgua $lecturaAgua)
    {
        return response()->json($lecturaAgua->load(['medidor.accionAgua', 'gestion', 'lector.persona', 'cargoAgua']));
    }

    public function update(Request $request, LecturaAgua $lecturaAgua)
    {
        $data = $request->validate([
            'medidor_id' => 'sometimes|exists:medidores,id',
            'gestion_id' => 'sometimes|exists:gestiones,id',
            'periodo' => 'sometimes|string',
            'lectura_anterior' => 'sometimes|numeric',
            'lectura_actual' => 'sometimes|numeric',
            'consumo' => 'sometimes|numeric',
            'fecha_lectura' => 'sometimes|date',
            'lector_id' => 'sometimes|exists:users,id',
            'estado' => 'nullable|string',
            'observacion' => 'nullable|string',
        ]);
        $lecturaAgua->update($data);
        return response()->json($lecturaAgua->load(['medidor.accionAgua', 'gestion', 'lector.persona']));
    }

    public function destroy(LecturaAgua $lecturaAgua)
    {
        $lecturaAgua->delete();
        return response()->noContent();
    }
}
