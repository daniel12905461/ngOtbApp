<?php

namespace App\Http\Controllers;

use App\Models\Gestion;
use Illuminate\Http\Request;

class GestionController extends Controller
{
    public function index()
    {
        return response()->json(Gestion::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'estado' => 'sometimes|boolean',
        ]);

        $gestion = Gestion::create($data);
        return response()->json($gestion, 201);
    }

    public function show(Gestion $gestion)
    {
        return response()->json($gestion);
    }

    public function update(Request $request, Gestion $gestion)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string|max:255',
            'fecha_inicio' => 'sometimes|date',
            'fecha_fin' => 'sometimes|date|after_or_equal:fecha_inicio',
            'estado' => 'sometimes|boolean',
        ]);

        $gestion->update($data);
        return response()->json($gestion);
    }

    public function destroy(Gestion $gestion)
    {
        $gestion->delete();
        return response()->noContent();
    }
}
