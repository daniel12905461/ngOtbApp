<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $table = 'asistencias';

    protected $fillable = [
        'actividad_control_id',
        'socio_id',
        'estado',
        'fecha_hora',
        'minutos_retraso',
        'observacion',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'minutos_retraso' => 'integer',
    ];

    public function control()
    {
        return $this->belongsTo(ActividadControl::class, 'actividad_control_id');
    }

    public function socio()
    {
        return $this->belongsTo(Socio::class);
    }
}
