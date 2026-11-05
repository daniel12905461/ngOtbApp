<?php

namespace App\Http\Controllers;

use App\Models\AccionAgua;
use App\Models\AccionTitularidad;
use App\Models\CargoAgua;
use App\Models\Multa;
use App\Models\Socio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccionTitularidadController extends Controller
{
    public function index()
    {
        return response()->json(AccionTitularidad::with(['accionAgua', 'socio.persona'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'accion_id' => 'required|exists:acciones_agua,id',
            'socio_id' => 'required|exists:socios,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date',
            'motivo' => 'nullable|string',
        ]);

        // Validar que no haya dos titularidades vigentes para la misma acción
        if (empty($data['fecha_fin'])) {
            $vigenteAccion = AccionTitularidad::where('accion_id', $data['accion_id'])->whereNull('fecha_fin')->exists();
            if ($vigenteAccion) {
                return response()->json(['message' => 'Ya existe un titular vigente para esta acción'], 422);
            }

            $vigenteSocio = AccionTitularidad::where('socio_id', $data['socio_id'])->whereNull('fecha_fin')->exists();
            if ($vigenteSocio) {
                return response()->json(['message' => 'El socio ya tiene una acción vigente como titular'], 422);
            }
        }

        $titularidad = AccionTitularidad::create($data);
        return response()->json($titularidad->load(['accionAgua', 'socio.persona']), 201);
    }

    public function show(AccionTitularidad $accionTitularidad)
    {
        return response()->json($accionTitularidad->load(['accionAgua', 'socio.persona']));
    }

    public function update(Request $request, AccionTitularidad $accionTitularidad)
    {
        $data = $request->validate([
            'accion_id' => 'sometimes|exists:acciones_agua,id',
            'socio_id' => 'sometimes|exists:socios,id',
            'fecha_inicio' => 'sometimes|date',
            'fecha_fin' => 'nullable|date',
            'motivo' => 'nullable|string',
        ]);

        if (array_key_exists('fecha_fin', $data) && empty($data['fecha_fin'])) {
            $vigenteAccion = AccionTitularidad::where('accion_id', $data['accion_id'] ?? $accionTitularidad->accion_id)
                ->whereNull('fecha_fin')
                ->where('id', '!=', $accionTitularidad->id)
                ->exists();
            if ($vigenteAccion) {
                return response()->json(['message' => 'Ya existe un titular vigente para esta acción'], 422);
            }

            $vigenteSocio = AccionTitularidad::where('socio_id', $data['socio_id'] ?? $accionTitularidad->socio_id)
                ->whereNull('fecha_fin')
                ->where('id', '!=', $accionTitularidad->id)
                ->exists();
            if ($vigenteSocio) {
                return response()->json(['message' => 'El socio ya tiene una acción vigente como titular'], 422);
            }
        }

        $accionTitularidad->update($data);
        return response()->json($accionTitularidad->load(['accionAgua', 'socio.persona']));
    }

    public function destroy(AccionTitularidad $accionTitularidad)
    {
        $accionTitularidad->delete();
        return response()->noContent();
    }

    public function historial(AccionAgua $accionAgua)
    {
        $historial = AccionTitularidad::where('accion_id', $accionAgua->id)
            ->with(['socio.persona'])
            ->orderBy('fecha_inicio', 'desc')
            ->get();

        return response()->json($historial);
    }

    public function transferir(Request $request)
    {
        $data = $request->validate([
            'accion_id' => 'required|exists:acciones_agua,id',
            'nuevo_socio_id' => 'required|exists:socios,id',
            'fecha_inicio' => 'required|date',
            'motivo' => 'nullable|string',
        ]);

        $accionId = $data['accion_id'];
        $nuevoSocioId = $data['nuevo_socio_id'];
        $fechaInicio = $data['fecha_inicio'];
        $motivo = $data['motivo'] ?? null;

        $titularVigente = AccionTitularidad::where('accion_id', $accionId)->whereNull('fecha_fin')->first();
        if (!$titularVigente) {
            return response()->json(['message' => 'No existe un titular vigente para esta acción'], 422);
        }

        $socioAnterior = $titularVigente->socio_id;

        // RN-001: verificar deudas del socio anterior
        $tieneMultasPendientes = Multa::where('socio_id', $socioAnterior)
            ->whereIn('estado', ['pendiente', 'parcial'])
            ->exists();

        $tieneCargosPendientes = CargoAgua::where('socio_id', $socioAnterior)
            ->whereIn('estado', ['pendiente', 'parcial'])
            ->exists();

        if ($tieneMultasPendientes || $tieneCargosPendientes) {
            return response()->json(['message' => 'No se puede transferir: el socio anterior tiene deudas pendientes'], 422);
        }

        // Validar nuevo socio
        $vigenteNuevoSocio = AccionTitularidad::where('socio_id', $nuevoSocioId)->whereNull('fecha_fin')->exists();
        if ($vigenteNuevoSocio) {
            return response()->json(['message' => 'El nuevo socio ya tiene una acción vigente como titular'], 422);
        }

        DB::beginTransaction();
        try {
            // Cerrar titularidad actual
            $titularVigente->update([
                'fecha_fin' => $fechaInicio,
                'motivo' => $motivo ?? $titularVigente->motivo,
            ]);

            // Crear nueva titularidad
            $nuevaTitularidad = AccionTitularidad::create([
                'accion_id' => $accionId,
                'socio_id' => $nuevoSocioId,
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => null,
                'motivo' => $motivo,
            ]);

            DB::commit();
            return response()->json($nuevaTitularidad->load(['accionAgua', 'socio.persona']), 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error al transferir titularidad', 'error' => $e->getMessage()], 500);
        }
    }
}
