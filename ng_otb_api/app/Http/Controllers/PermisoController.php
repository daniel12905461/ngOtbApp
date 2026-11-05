<?php

namespace App\Http\Controllers;

use App\Models\Permiso;
use Illuminate\Http\Request;

class PermisoController extends Controller
{
    public function index()
    {
        return response()->json(Permiso::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|unique:permisos,nombre',
            'descripcion' => 'nullable|string',
            'modulo' => 'required|string',
        ]);
        $permiso = Permiso::create($data);
        return response()->json($permiso, 201);
    }

    public function show(Permiso $permiso)
    {
        return response()->json($permiso);
    }

    public function update(Request $request, Permiso $permiso)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string|unique:permisos,nombre,' . $permiso->id,
            'descripcion' => 'nullable|string',
            'modulo' => 'sometimes|string',
        ]);
        $permiso->update($data);
        return response()->json($permiso);
    }

    public function destroy(Permiso $permiso)
    {
        $permiso->delete();
        return response()->noContent();
    }
}
