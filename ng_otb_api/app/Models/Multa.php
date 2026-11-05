<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Multa extends Model
{
    use HasFactory;

    protected $table = 'multas';

    protected $fillable = [
        'socio_id',
        'accion_id',
        'gestion_id',
        'tipo_multa_id',
        'actividad_id',
        'monto',
        'fecha',
        'estado',
        'observacion',
        'motivo_anulacion',
        'fecha_anulacion',
        'anulada_por',
    ];

    protected $casts = [
        'fecha' => 'date',
        'fecha_anulacion' => 'date',
        'monto' => 'decimal:2',
    ];

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }

    public function accionAgua()
    {
        return $this->belongsTo(AccionAgua::class, 'accion_id');
    }

    public function gestion()
    {
        return $this->belongsTo(Gestion::class);
    }

    public function tipoMulta()
    {
        return $this->belongsTo(TipoMulta::class);
    }

    public function actividad()
    {
        return $this->belongsTo(Actividad::class);
    }

    public function detalles()
    {
        return $this->hasMany(MultaDetalle::class);
    }

    public function anuladaPor()
    {
        return $this->belongsTo(User::class, 'anulada_por');
    }
}
