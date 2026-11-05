<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsignacionCargo extends Model
{
    use HasFactory;

    protected $table = 'asignacion_cargos';

    protected $fillable = [
        'persona_id',
        'cargo_id',
        'gestion_id',
        'fecha_inicio',
        'fecha_fin',
        'estado',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'estado' => 'boolean',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function cargo()
    {
        return $this->belongsTo(Cargo::class);
    }

    public function gestion()
    {
        return $this->belongsTo(Gestion::class);
    }
}
