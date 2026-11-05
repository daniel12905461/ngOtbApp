<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfiguracionActividad extends Model
{
    use HasFactory;

    protected $table = 'configuraciones_actividad';

    protected $fillable = [
        'nombre',
        'cantidad_controles',
        'tiempo_tolerancia',
        'multa_retraso',
        'tiempo_tolerancia_retraso',
        'multa_inasistencia',
        'estado',
    ];

    protected $casts = [
        'cantidad_controles' => 'integer',
        'tiempo_tolerancia' => 'integer',
        'tiempo_tolerancia_retraso' => 'integer',
        'multa_retraso' => 'decimal:2',
        'multa_inasistencia' => 'decimal:2',
        'estado' => 'boolean',
    ];

    public function actividades()
    {
        return $this->hasMany(Actividad::class);
    }
}
