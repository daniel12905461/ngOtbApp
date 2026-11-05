<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TarifaAgua extends Model
{
    use HasFactory;

    protected $table = 'tarifas_agua';

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio_m3',
        'estado',
    ];

    protected $casts = [
        'precio_m3' => 'decimal:2',
        'estado' => 'boolean',
    ];

    public function accionesAgua()
    {
        return $this->hasMany(AccionAgua::class);
    }

    public function cargosAgua()
    {
        return $this->hasMany(CargoAgua::class);
    }
}
