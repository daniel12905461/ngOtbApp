<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use Illuminate\Http\Request;

class CargoController extends Controller
{
    public function index()
    {
        return response()->json(Cargo::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|unique:cargos,nombre',
            'descripcion' => 'nullable|string',
            'estado' => 'sometimes|boolean',
        ]);
        $cargo = Cargo::create($data);
        return response()->json($cargo, 201);
    }

    public function show(Cargo $cargo)
    {
        return response()->json($cargo);
    }

    public function update(Request $request, Cargo $cargo)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string|unique:cargos,nombre,' . $cargo->id,
            'descripcion' => 'nullable|string',
            'estado' => 'sometimes|boolean',
        ]);
        $cargo->update($data);
        return response()->json($cargo);
    }

    public function destroy(Cargo $cargo)
    {
        $cargo->delete();
        return response()->noContent();
    }
}
