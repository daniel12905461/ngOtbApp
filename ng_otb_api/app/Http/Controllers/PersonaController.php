<?php

namespace App\Http\Controllers;

use App\Http\Requests\PersonaRequest;
use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    public function index()
    {
        return response()->json(Persona::all());
    }

    public function store(PersonaRequest $request)
    {
        $persona = Persona::create($request->validated());
        return response()->json($persona, 201);
    }

    public function show(Persona $persona)
    {
        return response()->json($persona);
    }

    public function update(PersonaRequest $request, Persona $persona)
    {
        $persona->update($request->validated());
        return response()->json($persona);
    }

    public function destroy(Persona $persona)
    {
        $persona->delete();
        return response()->noContent();
    }
}
