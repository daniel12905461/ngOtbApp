<?php

namespace App\Http\Controllers;

use App\Models\AccionAgua;
use Illuminate\Http\Request;

class AccionAguaController extends Controller
{
    public function index()
    {
        return response()->json(AccionAgua::with(['tarifaAgua', 'titularidades.socio.persona', 'medidores'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tarifa_agua_id' => 'nullable|exists:tarifas_agua,id',
            'estado' => 'sometimes|boolean',
            'observaciones' => 'nullable|string',
        ]);
        $accion = AccionAgua::create($data);
        return response()->json($accion->load(['tarifaAgua']), 201);
    }

    public function show(AccionAgua $accionAgua)
    {
        return response()->json($accionAgua->load(['tarifaAgua', 'titularidades.socio.persona', 'medidores']));
    }

    public function update(Request $request, AccionAgua $accionAgua)
    {
        $data = $request->validate([
            'tarifa_agua_id' => 'nullable|exists:tarifas_agua,id',
            'estado' => 'sometimes|boolean',
            'observaciones' => 'nullable|string',
        ]);
        $accionAgua->update($data);
        return response()->json($accionAgua->load(['tarifaAgua']));
    }

    public function destroy(AccionAgua $accionAgua)
    {
        $accionAgua->delete();
        return response()->noContent();
    }

    public function buscar(Request $request)
    {
        $socio = $request->input('socio');
        $estado = $request->input('estado');
        $numero_medidor = $request->input('numero_medidor');

        $query = AccionAgua::with(['tarifaAgua', 'titularidades.socio.persona', 'medidores']);

        if (!is_null($estado)) {
            $query->where('estado', $estado);
        }

        if ($numero_medidor) {
            $query->whereHas('medidores', function ($w) use ($numero_medidor) {
                $w->where('numero_medidor', $numero_medidor);
            });
        }

        if ($socio) {
            $query->whereHas('titularidades', function ($w) use ($socio) {
                $w->whereNull('fecha_fin')->whereHas('socio', function ($s) use ($socio) {
                    $s->whereHas('persona', function ($p) use ($socio) {
                        $p->where('nombres', 'like', "%$socio%")
                            ->orWhere('apellido_paterno', 'like', "%$socio%")
                            ->orWhere('apellido_materno', 'like', "%$socio%")
                            ->orWhere('ci', $socio);
                    })->orWhere('numero_socio', $socio);
                });
            });
        }

        return response()->json($query->get());
    }

    public function ficha(AccionAgua $accionAgua)
    {
        $accionAgua->load([
            'tarifaAgua',
            'titularidades' => function ($q) {
                $q->with(['socio.persona'])->orderBy('fecha_inicio', 'desc');
            },
            'medidores' => function ($q) {
                $q->orderBy('fecha_instalacion', 'desc');
            },
            'cargosAgua',
            'multas',
        ]);

        $titularVigente = $accionAgua->titularidades()->whereNull('fecha_fin')->with('socio.persona')->first();
        $medidorVigente = $accionAgua->medidores()->whereNull('fecha_retiro')->first();

        return response()->json([
            'accion' => $accionAgua,
            'titular_vigente' => $titularVigente,
            'medidor_vigente' => $medidorVigente,
            'historial_titularidades' => $accionAgua->titularidades,
            'historial_medidores' => $accionAgua->medidores,
        ]);
    }

    public function activar(AccionAgua $accionAgua)
    {
        $accionAgua->update(['estado' => true]);
        return response()->json($accionAgua);
    }

    public function desactivar(AccionAgua $accionAgua)
    {
        $accionAgua->update(['estado' => false]);
        return response()->json($accionAgua);
    }
}
