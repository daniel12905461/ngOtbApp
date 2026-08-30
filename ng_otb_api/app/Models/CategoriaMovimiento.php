<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaMovimiento extends Model
{
    use HasFactory;

    protected $table = 'categorias_movimiento';

    protected $fillable = [
        'nombre',
        'tipo',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }
}
