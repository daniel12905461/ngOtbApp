<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medidor extends Model
{
    use HasFactory;

    protected $table = 'medidores';

    protected $fillable = [
        'accion_id',
        'numero_medidor',
        'fecha_instalacion',
        'fecha_retiro',
        'motivo_cambio',
        'estado',
    ];

    protected $casts = [
        'fecha_instalacion' => 'date',
        'fecha_retiro' => 'date',
        'estado' => 'boolean',
    ];

    public function accionAgua()
    {
        return $this->belongsTo(AccionAgua::class, 'accion_id');
    }

    public function lecturasAgua()
    {
        return $this->hasMany(LecturaAgua::class);
    }
}
