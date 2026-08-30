<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsistenciaConfiguracion extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    public function controles()
    {
        return $this->hasMany(AsistenciaConfiguracionControl::class);
    }

    public function reunions()
    {
        return $this->hasMany(Reunion::class);
    }
}
