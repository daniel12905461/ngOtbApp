<?php

namespace App\Http\Controllers;

use App\Models\CategoriaEgreso;
use Illuminate\Http\Request;

class CategoriaEgresoController extends Controller
{
    public function index()
    {
        return response()->json(CategoriaEgreso::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|unique:categorias_egreso,nombre',
            'descripcion' => 'nullable|string',
            'estado' => 'sometimes|boolean',
        ]);
        $cat = CategoriaEgreso::create($data);
        return response()->json($cat, 201);
    }

    public function show(CategoriaEgreso $categoriaEgreso)
    {
        return response()->json($categoriaEgreso);
    }

    public function update(Request $request, CategoriaEgreso $categoriaEgreso)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string|unique:categorias_egreso,nombre,' . $categoriaEgreso->id,
            'descripcion' => 'nullable|string',
            'estado' => 'sometimes|boolean',
        ]);
        $categoriaEgreso->update($data);
        return response()->json($categoriaEgreso);
    }

    public function destroy(CategoriaEgreso $categoriaEgreso)
    {
        $categoriaEgreso->delete();
        return response()->noContent();
    }
}
