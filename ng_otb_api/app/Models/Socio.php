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
        'fecha_ingreso',
        'fecha_salida',
        'estado',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'fecha_salida' => 'date',
        'estado' => 'boolean',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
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

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }
}
