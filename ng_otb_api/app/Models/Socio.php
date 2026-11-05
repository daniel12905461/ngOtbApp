<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Socio extends Model
{
    use HasFactory;

    protected $table = 'socios';

    protected $fillable = [
        'persona_id',
        'numero_socio',
        'fecha_ingreso',
        'fecha_baja',
        'motivo_baja',
        'estado',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'fecha_baja' => 'date',
        'estado' => 'boolean',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function accionesTitularidad()
    {
        return $this->hasMany(AccionTitularidad::class);
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    public function multas()
    {
        return $this->hasMany(Multa::class);
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    public function cargosAgua()
    {
        return $this->hasMany(CargoAgua::class);
    }

    public function ingresos()
    {
        return $this->hasMany(Ingreso::class);
    }
}
