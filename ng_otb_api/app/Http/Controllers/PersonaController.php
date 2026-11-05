<?php

namespace App\Http\Controllers;

use App\Http\Requests\PersonaRequest;
use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    public function index()
    {
        return response()->json(Persona::with(['socio', 'user'])->get());
    }

    public function store(PersonaRequest $request)
    {
        $persona = Persona::create($request->validated());
        return response()->json($persona->load(['socio', 'user']), 201);
    }

    public function show(Persona $persona)
    {
        return response()->json($persona->load(['socio', 'user', 'asignacionesCargo']));
    }

    public function update(PersonaRequest $request, Persona $persona)
    {
        $persona->update($request->validated());
        return response()->json($persona->load(['socio', 'user']));
    }

    public function destroy(Persona $persona)
    {
        $persona->delete();
        return response()->noContent();
    }

    public function buscar(Request $request)
    {
        $q = $request->input('q');
        $ci = $request->input('ci');

        $query = Persona::query();

        if ($ci) {
            $query->where('ci', $ci);
        }

        if ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('nombres', 'like', "%$q%")
                    ->orWhere('apellido_paterno', 'like', "%$q%")
                    ->orWhere('apellido_materno', 'like', "%$q%");
            });
        }

        return response()->json($query->with(['socio', 'user'])->get());
    }
}
