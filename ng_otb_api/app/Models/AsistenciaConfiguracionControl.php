<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsistenciaConfiguracionControl extends Model
{
    use HasFactory;

    protected $fillable = [
        'asistencia_configuracion_id',
        'nombre',
    ];

    public function configuracion()
    {
        return $this->belongsTo(AsistenciaConfiguracion::class);
    }

    public function reunionControls()
    {
        return $this->hasMany(ReunionControl::class);
    }
}
