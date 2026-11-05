<?php

namespace App\Http\Controllers;

use App\Models\TarifaAgua;
use Illuminate\Http\Request;

class TarifaAguaController extends Controller
{
    public function index()
    {
        return response()->json(TarifaAgua::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'descripcion' => 'nullable|string',
            'precio_m3' => 'required|numeric|min:0',
            'estado' => 'sometimes|boolean',
        ]);
        $tarifa = TarifaAgua::create($data);
        return response()->json($tarifa, 201);
    }

    public function show(TarifaAgua $tarifaAgua)
    {
        return response()->json($tarifaAgua);
    }

    public function update(Request $request, TarifaAgua $tarifaAgua)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string',
            'descripcion' => 'nullable|string',
            'precio_m3' => 'sometimes|numeric|min:0',
            'estado' => 'sometimes|boolean',
        ]);
        $tarifaAgua->update($data);
        return response()->json($tarifaAgua);
    }

    public function destroy(TarifaAgua $tarifaAgua)
    {
        $tarifaAgua->delete();
        return response()->noContent();
    }
}
