<?php

namespace App\Http\Controllers;

use App\Models\Reunion;
use Illuminate\Http\Request;

class ReunionController extends Controller
{
    public function index()
    {
        return Reunion::with(['configuracion', 'reunionControls', 'multas'])->get();
    }

    public function show(Reunion $reunion)
    {
        return $reunion->load(['configuracion', 'reunionControls', 'multas']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'asistencia_configuracion_id' => 'required|exists:asistencia_configuracions,id',
            'titulo' => 'required|string',
            'fecha' => 'nullable|date'
        ]);

        return Reunion::create($data);
    }

    public function update(Request $request, Reunion $reunion)
    {
        $data = $request->validate([
            'titulo' => 'sometimes|required|string',
            'fecha' => 'nullable|date'
        ]);

        $reunion->update($data);

        return $reunion;
    }

    public function destroy(Reunion $reunion)
    {
        $reunion->delete();

        return response()->noContent();
    }
}
