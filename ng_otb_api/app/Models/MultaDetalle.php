<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MultaDetalle extends Model
{
    use HasFactory;

    protected $table = 'multa_detalles';

    protected $fillable = [
        'multa_id',
        'actividad_control_id',
        'minutos_retraso',
        'monto',
        'observacion',
    ];

    protected $casts = [
        'minutos_retraso' => 'integer',
        'monto' => 'decimal:2',
    ];

    public function multa()
    {
        return $this->belongsTo(Multa::class);
    }

    public function actividadControl()
    {
        return $this->belongsTo(ActividadControl::class);
    }
}
