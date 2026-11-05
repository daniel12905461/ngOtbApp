<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccionAgua extends Model
{
    use HasFactory;

    protected $table = 'acciones_agua';

    protected $fillable = [
        'tarifa_agua_id',
        'estado',
        'observaciones',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    public function tarifaAgua()
    {
        return $this->belongsTo(TarifaAgua::class);
    }

    public function titularidades()
    {
        return $this->hasMany(AccionTitularidad::class, 'accion_id');
    }

    public function medidores()
    {
        return $this->hasMany(Medidor::class, 'accion_id');
    }

    public function cargosAgua()
    {
        return $this->hasMany(CargoAgua::class, 'accion_id');
    }

    public function multas()
    {
        return $this->hasMany(Multa::class, 'accion_id');
    }
}
