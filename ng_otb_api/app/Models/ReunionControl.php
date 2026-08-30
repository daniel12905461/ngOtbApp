<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReunionControl extends Model
{
    use HasFactory;

    protected $fillable = [
        'reunion_id',
        'asistencia_configuracion_control_id',
        'notas'
    ];

    public function reunion()
    {
        return $this->belongsTo(Reunion::class);
    }

    public function asistenciaConfiguracionControl()
    {
        return $this->belongsTo(AsistenciaConfiguracionControl::class);
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }
}
