<?php

namespace App\Http\Controllers;

use App\Models\TipoMulta;
use Illuminate\Http\Request;

class TipoMultaController extends Controller
{
    public function index()
    {
        return response()->json(TipoMulta::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|unique:tipos_multa,nombre',
            'descripcion' => 'nullable|string',
            'genera_automatico' => 'sometimes|boolean',
            'estado' => 'sometimes|boolean',
        ]);
        $tipo = TipoMulta::create($data);
        return response()->json($tipo, 201);
    }

    public function show(TipoMulta $tipoMulta)
    {
        return response()->json($tipoMulta);
    }

    public function update(Request $request, TipoMulta $tipoMulta)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string|unique:tipos_multa,nombre,' . $tipoMulta->id,
            'descripcion' => 'nullable|string',
            'genera_automatico' => 'sometimes|boolean',
            'estado' => 'sometimes|boolean',
        ]);
        $tipoMulta->update($data);
        return response()->json($tipoMulta);
    }

    public function destroy(TipoMulta $tipoMulta)
    {
        $tipoMulta->delete();
        return response()->noContent();
    }
}
