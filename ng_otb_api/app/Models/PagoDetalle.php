<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagoDetalle extends Model
{
    use HasFactory;

    protected $table = 'pago_detalles';

    protected $fillable = [
        'pago_id',
        'tipo',
        'multa_id',
        'cargo_agua_id',
        'accion_id',
        'periodo',
        'concepto',
        'monto',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
    ];

    public function pago()
    {
        return $this->belongsTo(Pago::class);
    }

    public function multa()
    {
        return $this->belongsTo(Multa::class);
    }

    public function cargoAgua()
    {
        return $this->belongsTo(CargoAgua::class);
    }

    public function accionAgua()
    {
        return $this->belongsTo(AccionAgua::class, 'accion_id');
    }
}
