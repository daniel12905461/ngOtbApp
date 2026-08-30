<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Movimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PagoController extends Controller
{
    public function index()
    {
        return response()->json(Pago::with(['socio','multas'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'socio_id' => 'required|exists:socios,id',
            'gestion_id' => 'required|exists:gestiones,id',
            'monto' => 'required|numeric',
            'fecha' => 'required|date',
            'metodo_pago' => 'required|string',
            'numero_comprobante' => 'nullable|string',
            'observacion' => 'nullable|string',
            'multas' => 'nullable|array', // [{multa_id, monto}, ...]
        ]);

        // Crear pago y movimientos atomically
        $pago = null;
        DB::transaction(function () use ($data, &$pago) {
            $pago = Pago::create(collect($data)->only(['socio_id','gestion_id','monto','fecha','metodo_pago','numero_comprobante','observacion'])->toArray());

            // Registrar relacion con multas si vienen
            if (!empty($data['multas'])) {
                foreach ($data['multas'] as $entry) {
                    if (!empty($entry['multa_id']) && !empty($entry['monto'])) {
                        $pago->multas()->attach($entry['multa_id'], ['monto' => $entry['monto']]);
                    }
                }
            }

            // Crear movimiento de ingreso asociado
            Movimiento::create([
                'gestion_id' => $pago->gestion_id,
                'categoria_movimiento_id' => DB::table('categorias_movimiento')->where('tipo','INGRESO')->value('id'),
                'socio_id' => $pago->socio_id,
                'pago_id' => $pago->id,
                'concepto' => 'Pago de socio ID ' . $pago->socio_id,
                'monto' => $pago->monto,
                'fecha' => $pago->fecha,
            ]);
        });

        return response()->json($pago->load('multas'), 201);
    }

    public function show(Pago $pago)
    {
        return response()->json($pago->load('multas'));
    }

    public function update(Request $request, Pago $pago)
    {
        $data = $request->validate([
            'monto' => 'sometimes|numeric',
            'fecha' => 'sometimes|date',
            'metodo_pago' => 'sometimes|string',
            'numero_comprobante' => 'nullable|string',
            'observacion' => 'nullable|string',
        ]);

        $pago->update($data);
        return response()->json($pago);
    }

    public function destroy(Pago $pago)
    {
        $pago->delete();
        return response()->noContent();
    }
}
