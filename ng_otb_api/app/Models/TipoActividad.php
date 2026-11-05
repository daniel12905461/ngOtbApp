<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoActividad extends Model
{
    use HasFactory;

    protected $table = 'tipos_actividad';

    protected $fillable = [
        'nombre',
        'descripcion',
        'requiere_control',
        'aplica_multa',
        'estado',
    ];

    protected $casts = [
        'requiere_control' => 'boolean',
        'aplica_multa' => 'boolean',
        'estado' => 'boolean',
    ];

    public function actividades()
    {
        return $this->hasMany(Actividad::class);
    }
}
