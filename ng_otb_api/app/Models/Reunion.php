<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reunion extends Model
{
    use HasFactory;

    protected $fillable = [
        'asistencia_configuracion_id',
        'titulo',
        'fecha'
    ];

    public function configuracion()
    {
        return $this->belongsTo(AsistenciaConfiguracion::class, 'asistencia_configuracion_id');
    }

    public function reunionControls()
    {
        return $this->hasMany(ReunionControl::class);
    }

    public function multas()
    {
        return $this->hasMany(Multa::class);
    }
}
