<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;

class RolController extends Controller
{
    public function index()
    {
        return response()->json(Rol::with('permisos')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|unique:roles,nombre',
            'descripcion' => 'nullable|string',
            'estado' => 'sometimes|boolean',
        ]);
        $rol = Rol::create($data);
        return response()->json($rol, 201);
    }

    public function show(Rol $rol)
    {
        return response()->json($rol->load('permisos'));
    }

    public function update(Request $request, Rol $rol)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string|unique:roles,nombre,' . $rol->id,
            'descripcion' => 'nullable|string',
            'estado' => 'sometimes|boolean',
        ]);
        $rol->update($data);
        return response()->json($rol);
    }

    public function destroy(Rol $rol)
    {
        $rol->delete();
        return response()->noContent();
    }
}
