<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gestion extends Model
{
    use HasFactory;

    protected $table = 'gestiones';

    protected $fillable = [
        'nombre',
        'fecha_inicio',
        'fecha_fin',
        'estado',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'estado' => 'boolean',
    ];

    public function asignacionesCargo()
    {
        return $this->hasMany(AsignacionCargo::class);
    }

    public function actividades()
    {
        return $this->hasMany(Actividad::class);
    }

    public function multas()
    {
        return $this->hasMany(Multa::class);
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    public function lecturasAgua()
    {
        return $this->hasMany(LecturaAgua::class);
    }

    public function cargosAgua()
    {
        return $this->hasMany(CargoAgua::class);
    }

    public function ingresos()
    {
        return $this->hasMany(Ingreso::class);
    }

    public function egresos()
    {
        return $this->hasMany(Egreso::class);
    }
}
