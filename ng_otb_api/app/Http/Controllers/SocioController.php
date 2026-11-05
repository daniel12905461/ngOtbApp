<?php

namespace App\Http\Controllers;

use App\Models\Socio;
use Illuminate\Http\Request;

class SocioController extends Controller
{
    public function index()
    {
        return response()->json(Socio::with(['persona'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'persona_id' => 'required|exists:personas,id|unique:socios,persona_id',
            'numero_socio' => 'required|string|unique:socios,numero_socio',
            'fecha_ingreso' => 'required|date',
            'fecha_baja' => 'nullable|date',
            'motivo_baja' => 'nullable|string',
            'estado' => 'sometimes|boolean',
        ]);

        $socio = Socio::create($data);
        return response()->json($socio->load('persona'), 201);
    }

    public function show(Socio $socio)
    {
        return response()->json($socio->load(['persona', 'accionesTitularidad.accionAgua', 'multas', 'pagos']));
    }

    public function update(Request $request, Socio $socio)
    {
        $data = $request->validate([
            'persona_id' => 'sometimes|required|exists:personas,id|unique:socios,persona_id,' . $socio->id,
            'numero_socio' => 'sometimes|required|string|unique:socios,numero_socio,' . $socio->id,
            'fecha_ingreso' => 'sometimes|date',
            'fecha_baja' => 'nullable|date',
            'motivo_baja' => 'nullable|string',
            'estado' => 'sometimes|boolean',
        ]);

        $socio->update($data);
        return response()->json($socio->load('persona'));
    }

    public function destroy(Socio $socio)
    {
        $socio->delete();
        return response()->noContent();
    }

    public function buscar(Request $request)
    {
        $q = $request->input('q');
        $ci = $request->input('ci');
        $numero_socio = $request->input('numero_socio');
        $estado = $request->input('estado');

        $query = Socio::with('persona');

        if (!is_null($estado)) {
            $query->where('estado', $estado);
        }

        if ($numero_socio) {
            $query->where('numero_socio', $numero_socio);
        }

        if ($ci) {
            $query->whereHas('persona', function ($w) use ($ci) {
                $w->where('ci', $ci);
            });
        }

        if ($q) {
            $query->whereHas('persona', function ($w) use ($q) {
                $w->where('nombres', 'like', "%$q%")
                    ->orWhere('apellido_paterno', 'like', "%$q%")
                    ->orWhere('apellido_materno', 'like', "%$q%");
            });
        }

        return response()->json($query->get());
    }

    public function darBaja(Request $request, Socio $socio)
    {
        $data = $request->validate([
            'fecha_baja' => 'required|date',
            'motivo_baja' => 'required|string',
        ]);

        $socio->update([
            'fecha_baja' => $data['fecha_baja'],
            'motivo_baja' => $data['motivo_baja'],
            'estado' => false,
        ]);

        return response()->json($socio->load('persona'));
    }

    public function reactivar(Socio $socio)
    {
        $socio->update([
            'fecha_baja' => null,
            'motivo_baja' => null,
            'estado' => true,
        ]);

        return response()->json($socio->load('persona'));
    }

    public function ficha(Socio $socio)
    {
        $socio->load([
            'persona',
            'accionesTitularidad.accionAgua',
            'asistencias',
            'multas',
            'pagos',
            'cargosAgua',
            'ingresos',
        ]);

        return response()->json($socio);
    }
}
