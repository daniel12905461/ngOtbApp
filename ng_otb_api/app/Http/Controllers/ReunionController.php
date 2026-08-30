<?php

namespace App\Http\Controllers;

use App\Models\Reunion;
use Illuminate\Http\Request;

class ReunionController extends Controller
{
    public function index()
    {
        return response()->json(Reunion::with('configuracion','controles')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'gestion_id' => 'required|exists:gestiones,id',
            'reunion_configuracion_id' => 'required|exists:reunion_configuraciones,id',
            'titulo' => 'required|string',
            'fecha' => 'required|date',
            'hora_inicio' => 'required',
            'hora_fin' => 'nullable',
            'lugar' => 'nullable|string',
            'estado' => 'required|string',
            'observacion' => 'nullable|string',
        ]);

        $reunion = Reunion::create($data);
        return response()->json($reunion, 201);
    }

    public function show(Reunion $reunion)
    {
        return response()->json($reunion->load('configuracion','controles'));
    }

    public function update(Request $request, Reunion $reunion)
    {
        $data = $request->validate([
            'titulo' => 'sometimes|string',
            'fecha' => 'sometimes|date',
            'hora_inicio' => 'sometimes',
            'hora_fin' => 'nullable',
            'lugar' => 'nullable|string',
            'estado' => 'sometimes|string',
            'observacion' => 'nullable|string',
        ]);

        $reunion->update($data);
        return response()->json($reunion);
    }

    public function destroy(Reunion $reunion)
    {
        $reunion->delete();
        return response()->noContent();
    }
}
