<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CargoAgua extends Model
{
    use HasFactory;

    protected $table = 'cargos_agua';

    protected $fillable = [
        'lectura_id',
        'accion_id',
        'socio_id',
        'gestion_id',
        'tarifa_agua_id',
        'periodo',
        'consumo',
        'precio_m3_aplicado',
        'monto',
        'estado',
        'fecha_emision',
        'fecha_vencimiento',
        'observacion',
        'motivo_anulacion',
        'fecha_anulacion',
        'anulada_por',
    ];

    protected $casts = [
        'consumo' => 'decimal:2',
        'precio_m3_aplicado' => 'decimal:2',
        'monto' => 'decimal:2',
        'fecha_emision' => 'date',
        'fecha_vencimiento' => 'date',
        'fecha_anulacion' => 'date',
    ];

    public function lecturaAgua()
    {
        return $this->belongsTo(LecturaAgua::class, 'lectura_id');
    }

    public function accionAgua()
    {
        return $this->belongsTo(AccionAgua::class, 'accion_id');
    }

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }

    public function gestion()
    {
        return $this->belongsTo(Gestion::class);
    }

    public function tarifaAgua()
    {
        return $this->belongsTo(TarifaAgua::class);
    }

    public function pagoDetalles()
    {
        return $this->hasMany(PagoDetalle::class);
    }

    public function anuladaPor()
    {
        return $this->belongsTo(User::class, 'anulada_por');
    }
}
