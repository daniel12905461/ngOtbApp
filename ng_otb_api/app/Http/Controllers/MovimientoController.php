<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovimientoController extends Controller
{
    public function index()
    {
        return response()->json(Movimiento::with(['categoria','gestion','socio','pago'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'gestion_id' => 'required|exists:gestiones,id',
            'categoria_movimiento_id' => 'required|exists:categorias_movimiento,id',
            'socio_id' => 'nullable|exists:socios,id',
            'pago_id' => 'nullable|exists:pagos,id',
            'concepto' => 'required|string',
            'monto' => 'required|numeric',
            'fecha' => 'required|date',
            'observacion' => 'nullable|string',
        ]);

        $mov = Movimiento::create($data);
        return response()->json($mov, 201);
    }

    public function show(Movimiento $movimiento)
    {
        return response()->json($movimiento);
    }

    public function update(Request $request, Movimiento $movimiento)
    {
        $data = $request->validate([
            'concepto' => 'sometimes|string',
            'monto' => 'sometimes|numeric',
            'fecha' => 'sometimes|date',
            'observacion' => 'nullable|string',
        ]);

        $movimiento->update($data);
        return response()->json($movimiento);
    }

    public function destroy(Movimiento $movimiento)
    {
        $movimiento->delete();
        return response()->noContent();
    }

    // Reportes básicos
    public function ingresosPorMes($gestionId = null)
    {
        $query = DB::table('movimientos')
            ->join('categorias_movimiento', 'movimientos.categoria_movimiento_id', '=', 'categorias_movimiento.id')
            ->selectRaw('MONTH(fecha) as mes, SUM(movimientos.monto) as ingresos')
            ->where('categorias_movimiento.tipo', 'INGRESO')
            ->groupByRaw('MONTH(fecha)')
            ->orderByRaw('MONTH(fecha)');

        if ($gestionId) {
            $query->where('movimientos.gestion_id', $gestionId);
        }

        return response()->json($query->get());
    }

    public function egresosPorMes($gestionId = null)
    {
        $query = DB::table('movimientos')
            ->join('categorias_movimiento', 'movimientos.categoria_movimiento_id', '=', 'categorias_movimiento.id')
            ->selectRaw('MONTH(fecha) as mes, SUM(movimientos.monto) as egresos')
            ->where('categorias_movimiento.tipo', 'EGRESO')
            ->groupByRaw('MONTH(fecha)')
            ->orderByRaw('MONTH(fecha)');

        if ($gestionId) {
            $query->where('movimientos.gestion_id', $gestionId);
        }

        return response()->json($query->get());
    }

    public function saldoPorMes($gestionId = null)
    {
        $ingresos = collect($this->ingresosPorMes($gestionId)->getData());
        $egresos = collect($this->egresosPorMes($gestionId)->getData());

        $meses = $ingresos->pluck('mes')->merge($egresos->pluck('mes'))->unique()->sort()->values();

        $result = $meses->map(function ($mes) use ($ingresos, $egresos) {
            $ing = $ingresos->firstWhere('mes', $mes)->ingresos ?? 0;
            $eg = $egresos->firstWhere('mes', $mes)->egresos ?? 0;
            return ['mes' => (int)$mes, 'ingresos' => (float)$ing, 'egresos' => (float)$eg, 'saldo' => (float)($ing - $eg)];
        });

        return response()->json($result->values());
    }

    public function ingresosPorCategoria($gestionId = null)
    {
        $query = DB::table('movimientos')
            ->join('categorias_movimiento', 'movimientos.categoria_movimiento_id', '=', 'categorias_movimiento.id')
            ->selectRaw('categorias_movimiento.nombre, SUM(movimientos.monto) as total')
            ->where('categorias_movimiento.tipo', 'INGRESO')
            ->groupBy('categorias_movimiento.nombre')
            ->orderBy('categorias_movimiento.nombre');

        if ($gestionId) {
            $query->where('movimientos.gestion_id', $gestionId);
        }

        return response()->json($query->get());
    }

    public function egresosPorCategoria($gestionId = null)
    {
        $query = DB::table('movimientos')
            ->join('categorias_movimiento', 'movimientos.categoria_movimiento_id', '=', 'categorias_movimiento.id')
            ->selectRaw('categorias_movimiento.nombre, SUM(movimientos.monto) as total')
            ->where('categorias_movimiento.tipo', 'EGRESO')
            ->groupBy('categorias_movimiento.nombre')
            ->orderBy('categorias_movimiento.nombre');

        if ($gestionId) {
            $query->where('movimientos.gestion_id', $gestionId);
        }

        return response()->json($query->get());
    }
}
