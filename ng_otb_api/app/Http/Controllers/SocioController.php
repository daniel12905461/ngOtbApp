<?php

namespace App\Http\Controllers;

use App\Models\Socio;
use Illuminate\Http\Request;

class SocioController extends Controller
{
    public function index()
    {
        return response()->json(Socio::with('persona')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'persona_id' => 'required|exists:personas,id',
            'fecha_ingreso' => 'required|date',
            'fecha_salida' => 'nullable|date',
            'estado' => 'sometimes|boolean',
        ]);

        $socio = Socio::create($data);
        return response()->json($socio, 201);
    }

    public function show(Socio $socio)
    {
        return response()->json($socio->load('persona'));
    }

    public function update(Request $request, Socio $socio)
    {
        $data = $request->validate([
            'fecha_ingreso' => 'sometimes|date',
            'fecha_salida' => 'nullable|date',
            'estado' => 'sometimes|boolean',
        ]);

        $socio->update($data);
        return response()->json($socio);
    }

    public function destroy(Socio $socio)
    {
        $socio->delete();
        return response()->noContent();
    }
}
