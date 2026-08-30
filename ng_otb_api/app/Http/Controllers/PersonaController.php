<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    public function index()
    {
        return Persona::with(['asistencias', 'multas'])->get();
    }

    public function show(Persona $persona)
    {
        return $persona->load(['asistencias', 'multas']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'email' => 'nullable|email|unique:personas,email'
        ]);

        return Persona::create($data);
    }

    public function update(Request $request, Persona $persona)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|required|string',
            'email' => 'nullable|email|unique:personas,email,' . $persona->id
        ]);

        $persona->update($data);

        return $persona;
    }

    public function destroy(Persona $persona)
    {
        $persona->delete();

        return response()->noContent();
    }
}
