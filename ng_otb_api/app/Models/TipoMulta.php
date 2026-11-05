<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoMulta extends Model
{
    use HasFactory;

    protected $table = 'tipos_multa';

    protected $fillable = [
        'nombre',
        'descripcion',
        'genera_automatico',
        'estado',
    ];

    protected $casts = [
        'genera_automatico' => 'boolean',
        'estado' => 'boolean',
    ];

    public function multas()
    {
        return $this->hasMany(Multa::class);
    }
}
