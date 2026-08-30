<?php

namespace App\Http\Controllers;

use App\Models\CategoriaMovimiento;
use Illuminate\Http\Request;

class CategoriaMovimientoController extends Controller
{
    public function index()
    {
        return response()->json(CategoriaMovimiento::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'tipo' => 'required|in:INGRESO,EGRESO',
            'estado' => 'sometimes|boolean',
        ]);

        $cat = CategoriaMovimiento::create($data);
        return response()->json($cat, 201);
    }

    public function show(CategoriaMovimiento $categoriaMovimiento)
    {
        return response()->json($categoriaMovimiento);
    }

    public function update(Request $request, CategoriaMovimiento $categoriaMovimiento)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string',
            'estado' => 'sometimes|boolean',
        ]);

        $categoriaMovimiento->update($data);
        return response()->json($categoriaMovimiento);
    }

    public function destroy(CategoriaMovimiento $categoriaMovimiento)
    {
        $categoriaMovimiento->delete();
        return response()->noContent();
    }
}
