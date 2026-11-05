<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actividad extends Model
{
    use HasFactory;

    protected $table = 'actividades';

    protected $fillable = [
        'gestion_id',
        'tipo_actividad_id',
        'configuracion_actividad_id',
        'titulo',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'lugar',
        'estado',
        'observaciones',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function gestion()
    {
        return $this->belongsTo(Gestion::class);
    }

    public function tipoActividad()
    {
        return $this->belongsTo(TipoActividad::class);
    }

    public function configuracionActividad()
    {
        return $this->belongsTo(ConfiguracionActividad::class);
    }

    public function controles()
    {
        return $this->hasMany(ActividadControl::class);
    }

    public function multas()
    {
        return $this->hasMany(Multa::class);
    }
}
