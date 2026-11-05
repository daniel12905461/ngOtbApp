<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActividadControl extends Model
{
    use HasFactory;

    protected $table = 'actividad_controles';

    protected $fillable = [
        'actividad_id',
        'numero_control',
        'fecha_hora',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'numero_control' => 'integer',
    ];

    public function actividad()
    {
        return $this->belongsTo(Actividad::class);
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    public function multaDetalles()
    {
        return $this->hasMany(MultaDetalle::class);
    }
}
