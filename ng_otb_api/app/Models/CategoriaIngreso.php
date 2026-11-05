<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaIngreso extends Model
{
    use HasFactory;

    protected $table = 'categorias_ingreso';

    protected $fillable = [
        'nombre',
        'descripcion',
        'es_sistema',
        'estado',
    ];

    protected $casts = [
        'es_sistema' => 'boolean',
        'estado' => 'boolean',
    ];

    public function ingresos()
    {
        return $this->hasMany(Ingreso::class);
    }
}
