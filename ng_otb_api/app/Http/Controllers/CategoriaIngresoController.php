<?php

namespace App\Http\Controllers;

use App\Models\CategoriaIngreso;
use Illuminate\Http\Request;

class CategoriaIngresoController extends Controller
{
    public function index()
    {
        return response()->json(CategoriaIngreso::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|unique:categorias_ingreso,nombre',
            'descripcion' => 'nullable|string',
            'es_sistema' => 'sometimes|boolean',
            'estado' => 'sometimes|boolean',
        ]);
        $cat = CategoriaIngreso::create($data);
        return response()->json($cat, 201);
    }

    public function show(CategoriaIngreso $categoriaIngreso)
    {
        return response()->json($categoriaIngreso);
    }

    public function update(Request $request, CategoriaIngreso $categoriaIngreso)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string|unique:categorias_ingreso,nombre,' . $categoriaIngreso->id,
            'descripcion' => 'nullable|string',
            'es_sistema' => 'sometimes|boolean',
            'estado' => 'sometimes|boolean',
        ]);
        $categoriaIngreso->update($data);
        return response()->json($categoriaIngreso);
    }

    public function destroy(CategoriaIngreso $categoriaIngreso)
    {
        $categoriaIngreso->delete();
        return response()->noContent();
    }
}
