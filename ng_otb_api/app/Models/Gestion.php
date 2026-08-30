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

    public function reuniones()
    {
        return $this->hasMany(Reunion::class);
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
